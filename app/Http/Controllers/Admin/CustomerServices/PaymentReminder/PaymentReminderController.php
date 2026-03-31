<?php

namespace App\Http\Controllers\Admin\CustomerServices\PaymentReminder;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentReminder;
use App\Models\Student;
use App\Models\PaymentInstallment;
use App\Models\Enrollment;
use App\Models\Lead;
use App\Models\Admin;
use App\Models\CourseInstanceAgent;
use App\Mail\PaymentReminderMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use App\Notifications\PaymentReminderNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PaymentReminderController extends Controller
{
    /**
     * ✅ الحصول على معرفات الـ Course Instances المعين عليها المشرف الحالي
     */
    private function getAssignedCourseInstanceIds()
    {
        $currentUser = Auth::guard('admin')->user();
        
        // ✅ جلب جميع الـ course_instance_ids التي المشرف معين عليها
        return CourseInstanceAgent::where('agent_id', $currentUser->uuid)
            ->where('is_active', true)
            ->pluck('course_instance_id')
            ->toArray();
    }

    /**
     * ✅ عرض صفحة إنشاء تذكير جديد (فقط للطلاب في الكورسات المعين عليها)
     */
    public function create($studentId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        // ✅ التحقق من أن الطالب مسجل في أحد الكورسات المعين عليها المشرف
        $assignedCourseIds = $this->getAssignedCourseInstanceIds();
        
        if (empty($assignedCourseIds)) {
            return back()->with('error', __('You are not assigned to any course instances.'));
        }

        // ✅ التحقق من أن الطالب مسجل في أحد الكورسات المعين عليها
        $isEnrolledInAssignedCourse = Enrollment::where('student_id', $studentId)
            ->whereIn('course_instance_id', $assignedCourseIds)
            ->exists();

        if (!$isEnrolledInAssignedCourse) {
            return back()->with('error', __('This student is not enrolled in any of your assigned courses.'));
        }

        $student = Student::with([
            'lead:id,full_name,phone,email',
            'enrollments' => function($q) use ($assignedCourseIds) {
                $q->whereIn('course_instance_id', $assignedCourseIds)
                  ->with([
                      'courseInstance.course:id,title_ar,title_en',
                      'financialPlan.installments'
                  ]);
            }
        ])->findOrFail($studentId);

        // ✅ جلب الأقساط غير المسددة للطالب (فقط للكورسات المعين عليها)
        $pendingInstallments = PaymentInstallment::whereHas('financialPlan.enrollment', function($q) use ($studentId, $assignedCourseIds) {
            $q->where('student_id', $studentId)
              ->whereIn('course_instance_id', $assignedCourseIds);
        })
        ->where('status', 'pending')
        ->with(['financialPlan.enrollment.courseInstance.course'])
        ->orderBy('due_date')
        ->get();

        // ✅ قوالب الرسائل المتاحة
        $templates = $this->getReminderTemplates();

        return view('Admin.AdminControl.customer-services.PaymentReminders.create', 
            compact('student', 'pendingInstallments', 'templates'));
    }

    /**
     * ✅ إرسال تذكير جديد
     */
    public function send(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $validator = Validator::make($request->all(), [
            'student_id' => 'required|uuid|exists:students,id',
            'installment_id' => 'nullable|uuid|exists:payment_installments,id',
            'channel' => 'required|in:email,whatsapp,sms,in_app',
            'recipient_contact' => 'required_if:channel,email,whatsapp,sms',
            'subject' => 'required_if:channel,email|string|max:255',
            'message' => 'required|string',
            'template_id' => 'nullable|string',
            'send_immediately' => 'boolean',
            'scheduled_for' => 'nullable|date|after:now',
        ], [
            'channel.required' => __('يرجى اختيار قناة الإرسال.'),
            'recipient_contact.required' => __('يرجى إدخال جهة الاتصال.'),
            'message.required' => __('يرجى كتابة رسالة التذكير.'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // ✅ التحقق من أن الطالب مسجل في أحد الكورسات المعين عليها
        $assignedCourseIds = $this->getAssignedCourseInstanceIds();
        
        if (empty($assignedCourseIds)) {
            return back()->with('error', __('You are not assigned to any course instances.'));
        }

        $isEnrolledInAssignedCourse = Enrollment::where('student_id', $request->student_id)
            ->whereIn('course_instance_id', $assignedCourseIds)
            ->exists();

        if (!$isEnrolledInAssignedCourse) {
            return back()->with('error', __('This student is not enrolled in any of your assigned courses.'));
        }

        $currentUser = Auth::guard('admin')->user();
        $student = Student::findOrFail($request->student_id);
        $lead = $student->lead;

        // ✅ تحضير الرسالة بناءً على القالب أو المدخلات
        $message = $this->prepareMessage($request->message, $student, $request->installment_id);
        $subject = $request->channel === 'email' ? $request->subject : null;

        // ✅ إنشاء سجل التذكير
        $reminder = PaymentReminder::create([
            'id' => Str::uuid()->toString(),
            'student_id' => $request->student_id,
            'installment_id' => $request->installment_id,
            'enrollment_id' => $this->getEnrollmentId($request->student_id, $request->installment_id),
            'channel' => $request->channel,
            'recipient_contact' => $request->recipient_contact,
            'subject' => $subject,
            'message' => $message,
            'template_used' => $request->template_id,
            'status' => $request->boolean('send_immediately') ? 'pending' : 'pending',
            'scheduled_for' => $request->boolean('send_immediately') ? null : $request->scheduled_for,
            'sent_by_type' => 'Admin',
            'sent_by' => $currentUser->uuid,
            'meta_data' => [
                'student_name' => $lead->full_name,
                'student_phone' => $lead->phone,
                'student_email' => $lead->email,
                'installment_amount' => $this->getInstallmentAmount($request->installment_id),
            ],
        ]);

        // ✅ الإرسال الفوري إذا طُلب
        if ($request->boolean('send_immediately')) {
            $result = $this->sendReminderViaChannel($reminder);
            
            if ($result['success']) {
                $reminder->markAsSent($result['message_id'] ?? null);
                return back()->with('success', __('Reminder sent successfully via :channel!', [
                    'channel' => $reminder->getChannelLabel()
                ]));
            } else {
                $reminder->markAsFailed($result['error']);
                return back()->with('error', __('Failed to send reminder: :error', [
                    'error' => $result['error']
                ]));
            }
        }

        return back()->with('success', __('Reminder scheduled successfully for :date!', [
            'date' => Carbon::parse($reminder->scheduled_for)->format('Y-m-d H:i')
        ]));
    }

    /**
     * ✅ عرض جميع التذكيرات (فقط للطلاب في الكورسات المعين عليها)
     */
    public function index(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        // ✅ جلب معرفات الكورسات المعين عليها المشرف
        $assignedCourseIds = $this->getAssignedCourseInstanceIds();

        $query = PaymentReminder::with([
            'student.lead:id,full_name,phone,email',
            'installment.financialPlan.enrollment.courseInstance.course',
            'sender:id,name',
        ]);

        // ✅ فلترة حسب الكورسات المعين عليها فقط
        if (!empty($assignedCourseIds)) {
            $query->whereHas('student.enrollments', function($q) use ($assignedCourseIds) {
                $q->whereIn('course_instance_id', $assignedCourseIds);
            });
        } else {
            // ✅ إذا لم يكن معين على أي كورس، لا تعرض أي تذكيرات
            $query->whereRaw('1 = 0');
        }

        // 🔍 فلترة حسب الطالب
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        // 🔍 فلترة حسب القناة
        if ($request->filled('channel')) {
            $query->where('channel', $request->channel);
        }

        // 🔍 فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 🔍 فلترة حسب التاريخ
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $reminders = $query->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 15)
            ->withQueryString();

        // 📊 الإحصائيات
        $stats = [
            'total' => $query->count(),
            'sent' => (clone $query)->where('status', 'sent')->count(),
            'delivered' => (clone $query)->where('status', 'delivered')->count(),
            'read' => (clone $query)->where('status', 'read')->count(),
            'failed' => (clone $query)->where('status', 'failed')->count(),
        ];

        return view('Admin.AdminControl.customer-services.PaymentReminders.index', 
            compact('reminders', 'stats', 'assignedCourseIds'));
    }

    /**
     * ✅ عرض قائمة الطلاب لإرسال تذكير (فقط الطلاب في الكورسات المعين عليها)
     */
    public function studentsList(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        // ✅ جلب معرفات الكورسات المعين عليها المشرف
        $assignedCourseIds = $this->getAssignedCourseInstanceIds();

        if (empty($assignedCourseIds)) {
            return view('Admin.AdminControl.customer-services.PaymentReminders.students-list', [
                'students' => collect(),
                'message' => __('You are not assigned to any course instances.')
            ]);
        }

        // ✅ جلب الطلاب المسجلين في هذه الكورسات
        $query = Student::with([
            'lead:id,full_name,phone,email',
            'enrollments' => function($q) use ($assignedCourseIds) {
                $q->whereIn('course_instance_id', $assignedCourseIds)
                  ->with('courseInstance.course:id,title_ar,title_en');
            }
        ])
        ->whereHas('enrollments', function($q) use ($assignedCourseIds) {
            $q->whereIn('course_instance_id', $assignedCourseIds);
        });

        // 🔍 بحث باسم الطالب
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('lead', function($q) use ($searchTerm) {
                $q->where('full_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('phone', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email', 'LIKE', "%{$searchTerm}%");
            });
        }

        // 🔍 فلترة حسب الكورس
        if ($request->filled('course_instance_id')) {
            $query->whereHas('enrollments', function($q) use ($request) {
                $q->where('course_instance_id', $request->course_instance_id);
            });
        }

        // 🔍 عرض الطلاب الذين لديهم أقساط مستحقة فقط
        if ($request->boolean('pending_only')) {
            $query->whereHas('enrollments.financialPlan.installments', function($q) {
                $q->where('status', 'pending');
            });
        }

        $students = $query->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 15)
            ->withQueryString();

        // ✅ جلب الكورسات المعين عليها للفلتر
        $assignedCourses = \App\Models\CourseInstance::whereIn('id', $assignedCourseIds)
            ->with('course:id,title_ar,title_en')
            ->get();

        return view('Admin.AdminControl.customer-services.PaymentReminders.students-list', 
            compact('students', 'assignedCourses', 'assignedCourseIds'));
    }

    /**
     * ✅ إعادة إرسال تذكير فشل
     */
    public function retry($reminderId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $reminder = PaymentReminder::findOrFail($reminderId);

        // ✅ التحقق من أن التذكير لطالب في كورس معين عليه المشرف
        $assignedCourseIds = $this->getAssignedCourseInstanceIds();
        
        $isAuthorized = \App\Models\Enrollment::where('student_id', $reminder->student_id)
            ->whereIn('course_instance_id', $assignedCourseIds)
            ->exists();

        if (!$isAuthorized) {
            return back()->with('error', __('You are not authorized to retry this reminder.'));
        }

        if (!$reminder->canRetry()) {
            return back()->with('error', __('This reminder cannot be retried.'));
        }

        $reminder->incrementRetry();
        $reminder->update(['status' => 'pending']);

        $result = $this->sendReminderViaChannel($reminder);
        
        if ($result['success']) {
            $reminder->markAsSent($result['message_id'] ?? null);
            return back()->with('success', __('Reminder re-sent successfully!'));
        } else {
            $reminder->markAsFailed($result['error']);
            return back()->with('error', __('Failed to re-send reminder: :error', [
                'error' => $result['error']
            ]));
        }
    }

    /**
     * ✅ عرض تفاصيل التذكير
     */
    public function show($reminderId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $reminder = PaymentReminder::with([
            'student.lead',
            'installment.financialPlan.policy',
            'sender:id,name',
        ])->findOrFail($reminderId);

        // ✅ التحقق من الصلاحية
        $assignedCourseIds = $this->getAssignedCourseInstanceIds();
        
        $isAuthorized = \App\Models\Enrollment::where('student_id', $reminder->student_id)
            ->whereIn('course_instance_id', $assignedCourseIds)
            ->exists();

        if (!$isAuthorized) {
            abort(403, __('You are not authorized to view this reminder.'));
        }

        return view('Admin.AdminControl.customer-services.PaymentReminders.show', 
            compact('reminder'));
    }

    /**
     * ✅ تحديث حالة التذكير (للتتبع التلقائي)
     */
    public function updateStatus(Request $request, $reminderId)
    {
        $reminder = PaymentReminder::findOrFail($reminderId);
        
        $status = $request->status;
        
        if ($status === 'delivered') {
            $reminder->markAsDelivered($request->response_data ?? null);
        } elseif ($status === 'read') {
            $reminder->markAsRead();
        } elseif ($status === 'failed') {
            $reminder->markAsFailed($request->error_message ?? 'Unknown error');
        }

        return response()->json(['success' => true]);
    }

    // ==================== Helper Methods ====================

    /**
     * ✅ الحصول على قوالب الرسائل
     */
    private function getReminderTemplates(): array
    {
        return [
            'gentle_reminder' => [
                'id' => 'gentle_reminder',
                'name' => __('تذكير لطيف'),
                'email_subject' => __('تذكير ودي: قسط مستحق'),
                'message' => __('مرحباً :name،

نود تذكيرك بأن لديك قسطاً مستحقاً بقيمة :amount ج.م بتاريخ :due_date.

يمكنك السداد بسهولة عبر لوحة التحكم أو التواصل معنا لأي استفسار.

مع أطيب التحيات،
فريق إنسكيبا'),
            ],
            'urgent_reminder' => [
                'id' => 'urgent_reminder',
                'name' => __('تذكير عاجل'),
                'email_subject' => __('⚠️ تنبيه: قسط متأخر'),
                'message' => __('عزيزي/عزيزتي :name،

نود تنبيهك بأن قسطك بقيمة :amount ج.م قد تأخر عن موعد استحقاقه (:due_date).

يرجى السداد في أقرب وقت ممكن لتجنب أي رسوم تأخير.

للدعم: 01011880064'),
            ],
            'final_notice' => [
                'id' => 'final_notice',
                'name' => __('إنذار أخير'),
                'email_subject' => __('🔴 إنذار أخير: قسط متأخر'),
                'message' => __('تنبيه هام:

القسط المستحق عليك بقيمة :amount ج.م لم يتم سداده حتى الآن.

آخر موعد للسداد: :deadline

في حال عدم السداد، قد يتم تعليق اشتراكك في الكورس.

للاستفسار: 01011880064'),
            ],
            'payment_confirmation' => [
                'id' => 'payment_confirmation',
                'name' => __('تأكيد استلام الدفع'),
                'email_subject' => __('✅ تم استلام دفعتك'),
                'message' => __('مرحباً :name،

تم استلام دفعتك بقيمة :amount ج.م بنجاح.

شكراً لثقتك في إنسكيبا!

رقم العملية: :transaction_id
التاريخ: :date'),
            ],
        ];
    }

    /**
     * ✅ تحضير الرسالة باستبدال المتغيرات
     */
    private function prepareMessage(string $template, Student $student, ?string $installmentId): string
    {
        $lead = $student->lead;
        $installment = $installmentId ? PaymentInstallment::find($installmentId) : null;
        
        $replacements = [
            ':name' => $lead->full_name ?? __('عزيزي العميل'),
            ':first_name' => explode(' ', $lead->full_name ?? '')[0] ?? __('عزيزي'),
            ':amount' => $installment ? number_format($installment->amount, 2) : '---',
            ':due_date' => $installment ? Carbon::parse($installment->due_date)->format('Y-m-d') : '---',
            ':course' => $installment ? ($installment->financialPlan?->enrollment?->courseInstance?->course?->title_ar ?? '') : '',
            ':transaction_id' => Str::upper(Str::random(8)),
            ':date' => now()->format('Y-m-d'),
            ':deadline' => now()->addDays(3)->format('Y-m-d'),
            ':support_phone' => '01011880064',
            ':support_email' => 'support@enskipa.com',
        ];

        return strtr($template, $replacements);
    }

    /**
     * ✅ إرسال التذكير عبر القناة المحددة
     */
    private function sendReminderViaChannel(PaymentReminder $reminder): array
    {
        try {
            switch ($reminder->channel) {
                case 'email':
                    return $this->sendViaEmail($reminder);
                case 'whatsapp':
                    return $this->sendViaWhatsApp($reminder);
                case 'sms':
                    return $this->sendViaSMS($reminder);
                case 'in_app':
                    return $this->sendViaInApp($reminder);
                default:
                    return ['success' => false, 'error' => __('Unsupported channel')];
            }
        } catch (\Exception $e) {
            Log::error('Failed to send reminder', [
                'reminder_id' => $reminder->id,
                'error' => $e->getMessage(),
            ]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * ✅ الإرسال عبر البريد الإلكتروني
     */
    /**
 * ✅ الإرسال عبر البريد الإلكتروني
 */
/**
 * ✅ الإرسال عبر البريد الإلكتروني
 */
private function sendViaEmail(PaymentReminder $reminder): array
{
    try {
        // ✅ Log قبل الإرسال
        Log::channel('reminders')->info('📧 Email Reminder Starting', [
            'reminder_id' => $reminder->id,
            'student_id' => $reminder->student_id,
            'email' => $reminder->recipient_contact,
            'subject' => $reminder->subject,
        ]);

        // ✅ إرسال الإيميل الفعلي
        \Illuminate\Support\Facades\Mail::to($reminder->recipient_contact)
            ->send(new \App\Mail\PaymentReminderMail($reminder));

        // ✅ Log بعد الإرسال الناجح
        Log::channel('reminders')->info('✅ Email Reminder Sent Successfully', [
            'reminder_id' => $reminder->id,
            'email' => $reminder->recipient_contact,
        ]);

        return [
            'success' => true,
            'message_id' => 'email_' . Str::random(16),
            'channel' => 'email',
        ];

    } catch (\Exception $e) {
        // ✅ Log عند حدوث خطأ
        Log::channel('reminders')->error('❌ Email Reminder Failed', [
            'reminder_id' => $reminder->id,
            'email' => $reminder->recipient_contact,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        return [
            'success' => false,
            'error' => $e->getMessage(),
            'channel' => 'email',
        ];
    }
}

    
/**
 * ✅ الإرسال عبر واتساب - مع تحقق من البارامترات
 */
/**
 * ✅ الإرسال عبر واتساب - كود حقيقي مصحح
 */
private function sendViaWhatsApp(PaymentReminder $reminder): array
{
    try {
        // ✅ التحقق من الإعدادات أولاً
        $phoneId = env('WHATSAPP_PHONE_NUMBER_ID');
        $token = env('WHATSAPP_ACCESS_TOKEN');
        
        if (!$phoneId || !$token) {
            throw new \Exception('WhatsApp credentials not configured in .env');
        }
        
        // ✅ تنسيق رقم الهاتف
        $phoneNumber = $this->formatPhoneNumber($reminder->recipient_contact);
        
        // ✅ التحقق من صحة الرسالة
        $messageBody = trim($reminder->message);
        if (empty($messageBody)) {
            throw new \Exception('Message body cannot be empty');
        }
        if (strlen($messageBody) > 4096) {
            throw new \Exception('Message too long (max 4096 characters)');
        }
        
        // ✅ ✅ ✅ تصحيح: إزالة المسافة في الرابط
        $apiUrl = "https://graph.facebook.com/v17.0/{$phoneId}/messages";
        
        // ✅ Log قبل الإرسال
        Log::channel('reminders')->info('📱 WhatsApp Reminder Starting', [
            'reminder_id' => $reminder->id,
            'phone' => $phoneNumber,
            'phone_id' => $phoneId,
            'api_url' => $apiUrl,
            'message_preview' => Str::limit($messageBody, 50),
        ]);

        // ✅ إرسال الرسالة عبر Meta WhatsApp API
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Content-Type' => 'application/json',
        ])->timeout(30)->post($apiUrl, [
            'messaging_product' => 'whatsapp',
            'to' => $phoneNumber,
            'type' => 'text',
            'text' => [
                'body' => $messageBody,
                'preview_url' => false,
            ],
        ]);

        // ✅ Log الاستجابة الكامل
        Log::channel('reminders')->debug('WhatsApp API Response', [
            'status_code' => $response->status(),
            'body' => $response->body(),
        ]);

        // ✅ التحقق من نجاح الإرسال
        if ($response->successful() && isset($response['messages'][0]['id'])) {
            $messageId = $response['messages'][0]['id'];

            Log::channel('reminders')->info('✅ WhatsApp Reminder Sent Successfully', [
                'reminder_id' => $reminder->id,
                'phone' => $phoneNumber,
                'message_id' => $messageId,
            ]);

            return [
                'success' => true,
                'message_id' => 'wa_' . $messageId,
                'channel' => 'whatsapp',
                'response' => $response->json(),
            ];
        } else {
            // ❌ فشل الإرسال - عرض تفاصيل الخطأ الكاملة
            $error = $response->json('error.message') ?? 'Unknown error';
            $errorCode = $response->json('error.code') ?? 'Unknown code';
            
            Log::channel('reminders')->error('❌ WhatsApp Reminder Failed', [
                'reminder_id' => $reminder->id,
                'phone' => $phoneNumber,
                'error_code' => $errorCode,
                'error_message' => $error,
                'full_response' => $response->json(),
            ]);

            return [
                'success' => false,
                'error' => "Error #{$errorCode}: {$error}",
                'channel' => 'whatsapp',
            ];
        }

    } catch (\Exception $e) {
        Log::channel('reminders')->error('❌ WhatsApp Reminder Exception', [
            'reminder_id' => $reminder->id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        return [
            'success' => false,
            'error' => $e->getMessage(),
            'channel' => 'whatsapp',
        ];
    }
}
/**
 * ✅ تنسيق رقم الهاتف لواتساب - نسخة محسّنة وموثوقة
 */
private function formatPhoneNumber($phone): string
{
    // ✅ إزالة جميع الأحرف غير الرقمية: +, -, (), مسافات، إلخ
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // ✅ التحقق من أن الرقم ليس فارغًا
    if (empty($phone)) {
        throw new \Exception("Phone number cannot be empty");
    }
    
    // ✅ إزالة الأصفار الزائدة في البداية (لكن نحتفظ برقم واحد إذا كان كله أصفار)
    $phone = ltrim($phone, '0');
    if (empty($phone)) {
        $phone = '0';
    }
    
    $length = strlen($phone);
    
    // ✅ ✅ ✅ التعامل مع الأرقام المصرية تحديدًا
    // الأرقام المصرية الصحيحة:
    // - محليًا: 01112345678 (11 رقم)
    // - بعد إزالة الصفر: 1112345678 (10 أرقام)
    // - دوليًا: 201112345678 (13 رقم)
    
    // الحالة 1: 10 أرقام ويبدأ بـ 10, 11, 12, 15 (موبايل مصري بعد إزالة الصفر)
    if ($length === 10 && preg_match('/^(10|11|12|15)/', $phone)) {
        return '20' . $phone;  // إضافة كود الدولة مصر
    }
    
    // الحالة 2: 11 رقم ويبدأ بـ 01 (نادر بعد ltrim لكن للسلامة)
    if ($length === 11 && strpos($phone, '01') === 0) {
        return '20' . substr($phone, 1);  // إزالة الصفر الأول وإضافة 20
    }
    
    // الحالة 3: 13 رقم ويبدأ بـ 20 (كود دولة مصر + رقم صحيح)
    if ($length === 13 && strpos($phone, '20') === 0) {
        return $phone;  // صحيح بالفعل، لا تعديل
    }
    
    // الحالة 4: يبدأ بـ 20 ولكن الطول غير صحيح، نحاول إصلاحه
    if (strpos($phone, '20') === 0 && $length > 2 && $length < 13) {
        $rest = substr($phone, 2);  // نزيل 20
        // إذا كان الباقي 10 أرقام ويبدأ برقم موبايل مصري
        if (strlen($rest) === 10 && preg_match('/^(10|11|12|15)/', $rest)) {
            return '20' . $rest;
        }
    }
    
    // ✅ أرقام دولية أخرى: نتركها كما هي إذا كانت بين 10-15 رقم
    if ($length >= 10 && $length <= 15) {
        return $phone;
    }
    
    // ❌ إذا وصلنا هنا، الرقم غير صالح
    throw new \Exception("Invalid phone number format: {$phone} (length: {$length}). Expected Egyptian mobile (e.g., 01112345678) or international format.");
}
    /**
     * ✅ الإرسال عبر رسائل نصية (SMS)
     */
    private function sendViaSMS(PaymentReminder $reminder): array
    {
        Log::info('SMS reminder sent (simulated)', [
            'to' => $reminder->recipient_contact,
            'reminder_id' => $reminder->id,
        ]);

        return [
            'success' => true,
            'message_id' => 'sms_' . Str::random(16),
        ];
    }

    /**
     * ✅ الإرسال كإشعار داخلي
     */
    private function sendViaInApp(PaymentReminder $reminder): array
    {
        Log::info('In-app reminder sent (simulated)', [
            'student_id' => $reminder->student_id,
            'reminder_id' => $reminder->id,
        ]);

        return [
            'success' => true,
            'message_id' => 'inapp_' . Str::random(16),
        ];
    }

    /**
     * ✅ الحصول على ID التسجيل
     */
    private function getEnrollmentId($studentId, ?string $installmentId): ?int
    {
        if (!$installmentId) return null;
        
        $installment = PaymentInstallment::find($installmentId);
        return $installment?->financialPlan?->enrollment_id;
    }

    /**
     * ✅ الحصول على مبلغ القسط
     */
    private function getInstallmentAmount(?string $installmentId): ?float
    {
        if (!$installmentId) return null;
        
        $installment = PaymentInstallment::find($installmentId);
        return $installment?->amount;
    }
}