<?php

namespace App\Http\Controllers\Admin\CustomerServices\PaymentReceiptEmail;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentReceiptEmail;
use App\Models\Student;
use App\Models\PaymentInstallment;
use App\Models\Enrollment;
use App\Models\TransferredFund;
use App\Models\CourseInstanceAgent;
use App\Mail\PaymentReceiptMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PaymentReceiptEmailController extends Controller
{
    /**
     * ✅ الحصول على معرفات الـ Course Instances المعين عليها المشرف الحالي
     */
    private function getAssignedCourseInstanceIds()
    {
        $currentUser = Auth::guard('admin')->user();
        
        return CourseInstanceAgent::where('agent_id', $currentUser->uuid)
            ->where('is_active', true)
            ->pluck('course_instance_id')
            ->toArray();
    }

    /**
     * ✅ عرض قائمة الطلاب لإرسال إيصال دفع (فقط الطلاب في الكورسات المعين عليها)
     */
    public function studentsList(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $assignedCourseIds = $this->getAssignedCourseInstanceIds();

        if (empty($assignedCourseIds)) {
            return view('Admin.AdminControl.customer-services.PaymentReceiptEmails.students-list', [
                'students' => collect(),
                'message' => __('You are not assigned to any course instances.')
            ]);
        }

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

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('lead', function($q) use ($searchTerm) {
                $q->where('full_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('phone', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email', 'LIKE', "%{$searchTerm}%");
            });
        }

        if ($request->filled('course_instance_id')) {
            $query->whereHas('enrollments', function($q) use ($request) {
                $q->where('course_instance_id', $request->course_instance_id);
            });
        }

        if ($request->boolean('with_payments')) {
            $query->whereHas('enrollments.transferredFunds', function($q) {
                $q->where('status', 'completed')
                  ->where('entered_treasury', true);
            });
        }

        $students = $query->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 15)
            ->withQueryString();

        $assignedCourses = \App\Models\CourseInstance::whereIn('id', $assignedCourseIds)
            ->with('course:id,title_ar,title_en')
            ->get();

        return view('Admin.AdminControl.customer-services.PaymentReceiptEmails.students-list', 
            compact('students', 'assignedCourses', 'assignedCourseIds'));
    }

    /**
     * ✅ عرض نموذج إرسال إيصال دفع مخصص
     */
    public function createReceipt($studentId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $student = Student::with([
            'lead:id,full_name,phone,email',
            'enrollments' => function($q) {
                $q->with([
                    'courseInstance.course:id,title_ar,title_en',
                    'transferredFunds' => function($q2) {
                        $q2->where('status', 'completed')
                           ->where('entered_treasury', true)
                           ->orderBy('transferred_at', 'desc');
                    },
                    'financialPlan.installments' => function($q3) {
                        $q3->where('status', 'paid')
                           ->orderBy('paid_at', 'desc');
                    }
                ]);
            }
        ])->findOrFail($studentId);

        $assignedCourseIds = $this->getAssignedCourseInstanceIds();
        if (!empty($assignedCourseIds)) {
            $isEnrolled = Enrollment::where('student_id', $studentId)
                ->whereIn('course_instance_id', $assignedCourseIds)
                ->exists();
            if (!$isEnrolled) {
                return back()->with('error', __('You are not authorized to send receipts to this student.'));
            }
        }

        // ✅ جلب جميع المدفوعات المكتملة للطالب
        $allPayments = TransferredFund::where('payer_id', $studentId)
            ->where('payer_type', Student::class)
            ->where('status', 'completed')
            ->where('entered_treasury', true)
            ->with(['toWallet:id,name_ar', 'paymentInstallment:id,amount,installment_number'])
            ->orderBy('transferred_at', 'desc')
            ->get();

        $totalPaid = $allPayments->sum('amount');
        $totalPaidCount = $allPayments->count();
        $recentPayments = $allPayments->take(5);

        return view('Admin.AdminControl.customer-services.PaymentReceiptEmails.create', 
            compact('student', 'allPayments', 'totalPaid', 'totalPaidCount', 'recentPayments'));
    }

    /**
     * ✅ إرسال إيصال دفع للطالب مباشرة
     */
    public function sendReceipt($studentId, $installmentId = null, Request $request = null)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $currentUser = Auth::guard('admin')->user();
        $student = Student::with(['lead:id,full_name,phone,email'])->findOrFail($studentId);
        
        $assignedCourseIds = $this->getAssignedCourseInstanceIds();
        if (!empty($assignedCourseIds)) {
            $isEnrolled = Enrollment::where('student_id', $studentId)
                ->whereIn('course_instance_id', $assignedCourseIds)
                ->exists();
            if (!$isEnrolled) {
                return back()->with('error', __('You are not authorized to send receipts to this student.'));
            }
        }

        if (empty($student->lead->email)) {
            return back()->with('error', __('Student does not have an email address.'));
        }

        $receiptType = $request?->input('receipt_type', 'installment');
        $amount = 0;
        $paymentDetails = [];
        
        if ($receiptType === 'installment' && $installmentId) {
            // ✅ إيصال لقسط محدد
            $installment = PaymentInstallment::with([
                'financialPlan.enrollment.courseInstance.course'
            ])->findOrFail($installmentId);
            $amount = $installment->amount;
            $paymentDetails = [
                'type' => 'installment',
                'installment_id' => $installmentId,
                'installment_number' => $installment->installment_number,
                'course_name' => $installment->financialPlan?->enrollment?->courseInstance?->course?->title_ar,
            ];
        } elseif ($receiptType === 'general') {
            // ✅ إيصال عام - جميع مدفوعات الطالب
            $allPayments = TransferredFund::where('payer_id', $studentId)
                ->where('payer_type', Student::class)
                ->where('status', 'completed')
                ->where('entered_treasury', true)
                ->get();
            
            $amount = $allPayments->sum('amount');
            $paymentDetails = [
                'type' => 'general',
                'payments_count' => $allPayments->count(),
                'payments' => $allPayments->map(fn($p) => [
                    'id' => $p->id,
                    'amount' => $p->amount,
                    'date' => $p->transferred_at,
                    'method' => $p->payment_method,
                    'wallet' => $p->toWallet?->name_ar,
                ])->toArray(),
            ];
        }

        // ✅ إنشاء سجل الإيصال
        $receipt = PaymentReceiptEmail::create([
            'id' => Str::uuid()->toString(),
            'student_id' => $studentId,
            'installment_id' => $installmentId,
            'recipient_email' => $student->lead->email,
            'subject' => __('إيصال دفع - :student', [
                'student' => $student->lead->full_name ?? config('app.name', 'إنسكيبا')
            ]),
            'message_body' => __('تم استلام دفعتك/دفوعاتك بنجاح. رقم الإيصال: :number', [
                'number' => 'RCPT-' . strtoupper(Str::random(8)) . '-' . now()->format('Ymd')
            ]),
            'template_used' => $receiptType === 'installment' ? 'payment-receipt-installment' : 'payment-receipt-general',
            'receipt_amount' => $amount,
            'receipt_number' => 'RCPT-' . strtoupper(Str::random(8)) . '-' . now()->format('Ymd'),
            'status' => 'sent',
            'sent_by' => $currentUser->uuid,
            'meta_data' => [
                'student_name' => $student->lead->full_name,
                'student_phone' => $student->lead->phone,
                'receipt_type' => $receiptType,
                'payment_details' => $paymentDetails,
                'total_payments' => $receiptType === 'general' ? count($paymentDetails['payments'] ?? []) : 1,
            ],
            'admin_notes' => $request?->input('admin_notes'),
        ]);

        // ✅ إرسال الإيميل
        try {
            Mail::to($student->lead->email)
                ->send(new PaymentReceiptMail($receipt));
            
            $receipt->update([
                'status' => 'sent', 
                'sent_at' => now(),
                'message_id' => 'email_' . Str::random(16)
            ]);
            
            Log::channel('receipts')->info('✅ Payment Receipt Sent', [
                'receipt_id' => $receipt->id,
                'student_id' => $studentId,
                'email' => $student->lead->email,
                'amount' => $amount,
                'type' => $receiptType,
            ]);
            
            return back()->with('success', __('Payment receipt sent successfully to :email!', [
                'email' => $student->lead->email
            ]));
            
        } catch (\Exception $e) {
            Log::channel('receipts')->error('❌ Failed to send payment receipt', [
                'receipt_id' => $receipt->id,
                'student_id' => $studentId,
                'error' => $e->getMessage(),
            ]);
            
            $receipt->update([
                'status' => 'failed', 
                'error_message' => $e->getMessage()
            ]);
            
            return back()->with('error', __('Failed to send receipt: :error', [
                'error' => $e->getMessage()
            ]));
        }
    }

    /**
     * ✅ عرض سجل إيصالات الدفع لطالب معين
     */
    public function receiptHistory($studentId, Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $student = Student::with(['lead:id,full_name,phone,email'])->findOrFail($studentId);
        
        $assignedCourseIds = $this->getAssignedCourseInstanceIds();
        $query = PaymentReceiptEmail::with([
            'installment.financialPlan.enrollment.courseInstance.course',
            'sender:id,name,email',
        ])->where('student_id', $studentId);
        
        if (!empty($assignedCourseIds)) {
            $query->whereHas('enrollment', function($q) use ($assignedCourseIds) {
                $q->whereIn('course_instance_id', $assignedCourseIds);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('sent_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sent_at', '<=', $request->date_to);
        }

        if ($request->filled('receipt_number')) {
            $query->where('receipt_number', 'LIKE', "%{$request->receipt_number}%");
        }

        $receipts = $query->orderBy('sent_at', 'desc')
            ->paginate($request->per_page ?? 15)
            ->withQueryString();

        $stats = [
            'total' => $query->count(),
            'sent' => (clone $query)->where('status', 'sent')->count(),
            'delivered' => (clone $query)->where('status', 'delivered')->count(),
            'opened' => (clone $query)->where('status', 'opened')->count(),
            'failed' => (clone $query)->where('status', 'failed')->count(),
            'total_amount' => (clone $query)->sum('receipt_amount'),
        ];

        return view('Admin.AdminControl.customer-services.PaymentReceiptEmails.history', 
            compact('student', 'receipts', 'stats'));
    }

    /**
     * ✅ عرض جميع إيصالات الدفع (للمشرفين)
     */
    public function index(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $query = PaymentReceiptEmail::with([
            'student.lead:id,full_name,email,phone',
            'installment.financialPlan.enrollment.courseInstance.course',
            'sender:id,name,email',
        ]);

        $assignedCourseIds = $this->getAssignedCourseInstanceIds();
        if (!empty($assignedCourseIds)) {
            $query->whereHas('enrollment', function($q) use ($assignedCourseIds) {
                $q->whereIn('course_instance_id', $assignedCourseIds);
            });
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('sent_by')) {
            $query->where('sent_by', $request->sent_by);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('sent_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sent_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('receipt_number', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('recipient_email', 'LIKE', "%{$searchTerm}%");
            });
        }

        $receipts = $query->orderBy('sent_at', 'desc')
            ->paginate($request->per_page ?? 15)
            ->withQueryString();

        $stats = [
            'total' => $query->count(),
            'sent' => (clone $query)->where('status', 'sent')->count(),
            'delivered' => (clone $query)->where('status', 'delivered')->count(),
            'opened' => (clone $query)->where('status', 'opened')->count(),
            'failed' => (clone $query)->where('status', 'failed')->count(),
            'total_amount' => (clone $query)->sum('receipt_amount'),
        ];

        $senders = \App\Models\Admin::whereHas('sentReceipts')
            ->select('uuid', 'name', 'email')
            ->get();

        return view('Admin.AdminControl.customer-services.PaymentReceiptEmails.index', 
            compact('receipts', 'stats', 'senders'));
    }

    /**
     * ✅ عرض تفاصيل إيصال دفع
     */
    public function show($receiptId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $receipt = PaymentReceiptEmail::with([
            'student.lead:id,full_name,phone,email,university,faculty',
            'installment' => function($q) {
                $q->with([
                    'financialPlan.policy:id,name_ar,policy_type',
                    'financialPlan.enrollment.courseInstance.course:id,title_ar,title_en'
                ]);
            },
            'sender:id,name,email,position',
        ])->findOrFail($receiptId);

        $assignedCourseIds = $this->getAssignedCourseInstanceIds();
        if (!empty($assignedCourseIds)) {
            $isAuthorized = \App\Models\Enrollment::where('student_id', $receipt->student_id)
                ->whereIn('course_instance_id', $assignedCourseIds)
                ->exists();
            if (!$isAuthorized) {
                abort(403, __('You are not authorized to view this receipt.'));
            }
        }

        return view('Admin.AdminControl.customer-services.PaymentReceiptEmails.show', 
            compact('receipt'));
    }

    /**
     * ✅ إعادة إرسال إيصال دفع
     */
    public function resend($receiptId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $receipt = PaymentReceiptEmail::findOrFail($receiptId);

        $assignedCourseIds = $this->getAssignedCourseInstanceIds();
        if (!empty($assignedCourseIds)) {
            $isAuthorized = \App\Models\Enrollment::where('student_id', $receipt->student_id)
                ->whereIn('course_instance_id', $assignedCourseIds)
                ->exists();
            if (!$isAuthorized) {
                return back()->with('error', __('You are not authorized to resend this receipt.'));
            }
        }

        try {
            Mail::to($receipt->recipient_email)
                ->send(new PaymentReceiptMail($receipt));
            
            $receipt->update([
                'status' => 'sent',
                'sent_at' => now(),
                'message_id' => 'email_' . Str::random(16),
            ]);
            
            Log::channel('receipts')->info('✅ Payment Receipt Re-sent', [
                'receipt_id' => $receipt->id,
                'email' => $receipt->recipient_email,
            ]);
            
            return back()->with('success', __('Receipt re-sent successfully to :email!', [
                'email' => $receipt->recipient_email
            ]));
            
        } catch (\Exception $e) {
            Log::channel('receipts')->error('❌ Failed to re-send receipt', [
                'receipt_id' => $receipt->id,
                'error' => $e->getMessage(),
            ]);
            
            return back()->with('error', __('Failed to re-send receipt: :error', [
                'error' => $e->getMessage()
            ]));
        }
    }

    /**
     * ✅ تحديث حالة الإيصال (للتتبع التلقائي)
     */
    public function updateStatus(Request $request, $receiptId)
    {
        $receipt = PaymentReceiptEmail::findOrFail($receiptId);
        
        $status = $request->status;
        
        if ($status === 'delivered') {
            $receipt->update([
                'status' => 'delivered',
                'delivered_at' => now(),
                'response_data' => $request->response_data ?? null,
            ]);
        } elseif ($status === 'opened') {
            $receipt->update([
                'status' => 'opened',
                'opened_at' => now(),
            ]);
        } elseif ($status === 'failed') {
            $receipt->update([
                'status' => 'failed',
                'error_message' => $request->error_message ?? 'Unknown error',
            ]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * ✅ تصدير سجل الإيصالات (CSV)
     */
    public function export(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $query = PaymentReceiptEmail::with([
            'student.lead:id,full_name,email',
            'installment.financialPlan.enrollment.courseInstance.course',
            'sender:id,name',
        ]);

        $assignedCourseIds = $this->getAssignedCourseInstanceIds();
        if (!empty($assignedCourseIds)) {
            $query->whereHas('enrollment', function($q) use ($assignedCourseIds) {
                $q->whereIn('course_instance_id', $assignedCourseIds);
            });
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('sent_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sent_at', '<=', $request->date_to);
        }

        $receipts = $query->orderBy('sent_at', 'desc')->get();

        if ($request->format === 'csv') {
            return $this->exportToCsv($receipts);
        }

        return back()->with('error', __('Export format not supported.'));
    }

    /**
     * ✅ تصدير إلى CSV
     */
    private function exportToCsv($receipts)
    {
        $filename = 'payment_receipts_' . date('Y-m-d_H-i') . '.csv';
        
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($receipts) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for UTF-8

            fputcsv($file, [
                __('رقم الإيصال'),
                __('الطالب'),
                __('البريد الإلكتروني'),
                __('الكورس'),
                __('رقم القسط'),
                __('المبلغ'),
                __('طريقة الدفع'),
                __('تاريخ الإرسال'),
                __('أرسل بواسطة'),
                __('الحالة'),
            ]);

            foreach ($receipts as $receipt) {
                fputcsv($file, [
                    $receipt->receipt_number,
                    $receipt->student->lead->full_name ?? '-',
                    $receipt->recipient_email,
                    $receipt->installment?->financialPlan?->enrollment?->courseInstance?->course?->title_ar ?? '-',
                    $receipt->installment?->installment_number ?? '-',
                    number_format($receipt->receipt_amount, 2),
                    $receipt->meta_data['payment_method'] ?? '-',
                    $receipt->sent_at?->format('Y-m-d H:i'),
                    $receipt->sender?->name ?? '-',
                    __($receipt->status),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}