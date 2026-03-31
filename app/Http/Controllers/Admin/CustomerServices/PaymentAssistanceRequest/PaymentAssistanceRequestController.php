<?php

namespace App\Http\Controllers\Admin\CustomerServices\PaymentAssistanceRequest;

use App\Http\Controllers\Controller;
use App\Models\Settings; // ← اسم الموديل بالحروف الكبيرة (PSR-4)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

use App\Models\PaymentAssistanceRequest;
use App\Models\PaymentAssistanceRequestDocument;
use App\Models\Student;
use App\Models\CourseInstance;
use App\Models\PaymentPolicy;
use App\Models\ScholarshipProgram;
use App\Models\Enrollment;
use App\Models\EnrollmentFinancialPlan;
use App\Models\PaymentInstallment;
use App\Models\CourseInstanceAgent;
use App\Models\Admin;
use Illuminate\Support\Carbon;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
class PaymentAssistanceRequestController extends Controller
{
    
    /**
     * ✅ عرض جميع الطلبات (للإدارة والمحاسبة)
     */
    public function index(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $currentUser = Auth::guard('admin')->user();

        $query = PaymentAssistanceRequest::with([
            'student.lead:id,full_name,phone,email',
            'courseInstance.course:id,title_ar,title_en',
            'agent:id,name,email',
            'proposedPolicy:id,name_ar,policy_type',
            'proposedScholarshipProgram:id,name_ar',
            'reviewer:id,name',
        ]);

        // ✅ إذا لم يكن مدير محاسبة، عرض طلبات الكورسات المعين عليها فقط
        if (!$currentUser->can('manage_payment_assistance_requests')) {
            $assignedCourseIds = \App\Models\CourseInstanceAgent::where('agent_id', $currentUser->uuid)
                ->where('is_active', true)
                ->pluck('course_instance_id');
            
            $query->whereIn('course_instance_id', $assignedCourseIds);
        }

        // 🔍 فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 🔍 فلترة حسب نوع المساعدة
        if ($request->filled('assistance_type')) {
            $query->where('assistance_type', $request->assistance_type);
        }

        // 🔍 فلترة حسب الكورس
        if ($request->filled('course_instance_id')) {
            $query->where('course_instance_id', $request->course_instance_id);
        }

        // 🔍 بحث باسم الطالب
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('student.lead', function($q) use ($searchTerm) {
                $q->where('full_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('phone', 'LIKE', "%{$searchTerm}%");
            });
        }

        // 🔍 فلترة حسب التاريخ
        if ($request->filled('date_from')) {
            $query->whereDate('submitted_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('submitted_at', '<=', $request->date_to);
        }

        $requests = $query->orderBy('submitted_at', 'desc')
            ->paginate($request->per_page ?? 15)
            ->withQueryString();

        // 📊 الإحصائيات
        $stats = [
            'total' => $query->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
            'implemented' => (clone $query)->where('status', 'implemented')->count(),
        ];

        return view('Admin.AdminControl.customer-services.PaymentAssistanceRequests.index', 
            compact('requests', 'stats'));
    }

    /**
     * ✅ عرض نموذج تقديم طلب جديد (للمشرفين)
     */
    public function create($studentId)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
        abort(403, __('Unauthorized access'));
    }

    $student = Student::with([
        'lead:id,full_name,phone,email,university,faculty',
        'enrollments' => function($q) {
            $q->with([
                // ✅ ✅ ✅ تصحيح: جلب start_date و end_date من course_instance مش course
                'courseInstance:id,course_id,start_date,end_date',
                'courseInstance.course:id,title_ar,title_en,image',
                'financialPlan' => function($q2) {
                    $q2->with([
                        'policy:id,name_ar,policy_type,initial_payment_percent',
                        'installments'
                    ]);
                }
            ]);
        }
    ])->findOrFail($studentId);

    $currentUser = Auth::guard('admin')->user();

    // ✅ التحقق من أن المشرف معين على كورس الطالب
    $studentCourseIds = $student->enrollments->pluck('course_instance_id');
    $assignedCourses = \App\Models\CourseInstanceAgent::where('agent_id', $currentUser->uuid)
        ->where('is_active', true)
        ->whereIn('course_instance_id', $studentCourseIds)
        ->get();

    if ($assignedCourses->isEmpty()) {
        return back()->with('error', __('You are not assigned to any of this student\'s courses.'));
    }

    // ✅ جلب سياسات الدفع وبرامج المنح
    $paymentPolicies = PaymentPolicy::active()->get();
    $scholarshipPrograms = \App\Models\ScholarshipProgram::where('is_active', true)->get();

    // ✅ حساب البيانات المالية للطالب
    $financialData = $this->calculateStudentFinancialData($student);

    return view('Admin.AdminControl.customer-services.PaymentAssistanceRequests.create', 
        compact('student', 'assignedCourses', 'paymentPolicies', 'scholarshipPrograms', 'financialData'));
}

    /**
     * ✅ تقديم طلب جديد
     */
    public function store(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $currentUser = Auth::guard('admin')->user();

        $validator = Validator::make($request->all(), [
            'student_id' => 'required|uuid|exists:students,id',
            'course_instance_id' => 'required|uuid|exists:course_instances,id',
            'assistance_type' => 'required|in:payment_plan_change,scholarship_request,payment_deferral,installment_reduction,full_waiver',
            'proposed_policy_id' => 'nullable|uuid|exists:payment_policies,id',
            'proposed_scholarship_program_id' => 'nullable|exists:scholarship_programs,id',
            'reason' => 'required|string|max:2000',
            'student_financial_situation' => 'nullable|string|max:2000',
            'agent_notes' => 'nullable|string|max:2000',
            'proposed_discount_percent' => 'nullable|numeric|min:0|max:100',
            'proposed_new_amount' => 'nullable|numeric|min:0',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ], [
            'student_id.required' => __('يرجى اختيار الطالب.'),
            'course_instance_id.required' => __('يرجى اختيار الكورس.'),
            'assistance_type.required' => __('يرجى اختيار نوع المساعدة.'),
            'reason.required' => __('يرجى ذكر سبب الطلب.'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // ✅ التحقق من أن المشرف معين على الكورس
        $isAssigned = \App\Models\CourseInstanceAgent::where('agent_id', $currentUser->uuid)
            ->where('course_instance_id', $request->course_instance_id)
            ->where('is_active', true)
            ->exists();

        if (!$isAssigned) {
            return back()->with('error', __('You are not assigned to this course.'));
        }

        DB::beginTransaction();
        try {
            $student = Student::findOrFail($request->student_id);
            $financialData = $this->calculateStudentFinancialData($student);

            // ✅ إنشاء الطلب
            $assistanceRequest = PaymentAssistanceRequest::create([
                'id' => Str::uuid()->toString(),
                'student_id' => $request->student_id,
                'course_instance_id' => $request->course_instance_id,
                'agent_id' => $currentUser->uuid,
                'proposed_policy_id' => $request->proposed_policy_id,
                'proposed_scholarship_program_id' => $request->proposed_scholarship_program_id,
                'status' => 'pending',
                'assistance_type' => $request->assistance_type,
                'reason' => $request->reason,
                'student_financial_situation' => $request->student_financial_situation,
                'agent_notes' => $request->agent_notes,
                'current_paid_amount' => $financialData['total_paid'],
                'current_pending_amount' => $financialData['total_pending'],
                'proposed_discount_percent' => $request->proposed_discount_percent,
                'proposed_new_amount' => $request->proposed_new_amount,
                'submitted_at' => now(),
            ]);

            // ✅ رفع المستندات
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $fileName = $file->getClientOriginalName();
                    $fileMime = $file->getMimeType();
                    $fileSize = $file->getSize();
                    $filePath = $file->store('payment-assistance-requests/' . $assistanceRequest->id, 'public');

                    
                    // ✅ استبدل 'supporting_document' بـ 'other' أو أي قيمة من الـ ENUM
                    PaymentAssistanceRequestDocument::create([
                        'id' => Str::uuid()->toString(),
                        'request_id' => $assistanceRequest->id,
                        
                        // ✅ ✅ ✅ استخدم قيمة من قائمة الـ ENUM
                        'document_type' => 'other',  // أو 'financial_proof' أو 'id_document'
                        
                        'file_path' => $filePath,
                        'file_name' => $fileName,
                        'mime_type' => $fileMime,
                        'size' => $fileSize,
                        'uploaded_by' => $currentUser->uuid,
                    ]);
                }
            }

            DB::commit();

            Log::info('Payment assistance request submitted', [
                'request_id' => $assistanceRequest->id,
                'student_id' => $request->student_id,
                'agent_id' => $currentUser->uuid,
                'assistance_type' => $request->assistance_type,
            ]);

            return redirect()->route('customer-services.payment-assistance.index')
                ->with('success', __('Payment assistance request submitted successfully! Request ID: :id', [
                    'id' => Str::limit($assistanceRequest->id, 8)
                ]));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to submit payment assistance request', [
                'error' => $e->getMessage(),
                'student_id' => $request->student_id,
            ]);

            return back()->with('error', __('Failed to submit request: :error', [
                'error' => $e->getMessage()
            ]))->withInput();
        }
    }

    /**
     * ✅ عرض تفاصيل الطلب
     */
    public function show($requestId)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
        abort(403, __('Unauthorized access'));
    }

    $assistanceRequest = PaymentAssistanceRequest::with([
        'student.lead:id,full_name,phone,email,university,faculty,academic_year',
        
        // ✅ ✅ ✅ تصحيح: جلب start_date و end_date من course_instance
        'courseInstance:id,course_id,start_date,end_date,status',
        
        // ✅ course بدون start_date/end_date
        'courseInstance.course:id,title_ar,title_en,image',
        
        'courseInstance.instructor:id,first_name,last_name',
        'agent:id,name,email,position',
        'proposedPolicy:id,name_ar,name_en,policy_type,initial_payment_percent,number_of_installments,scholarship_percent',
        'proposedScholarshipProgram:id,name_ar,name_en,max_discount_percent',
        'reviewer:id,name,email',
        'implementer:id,name,email',
        'requestDocuments' => function($q) {
            $q->with('uploader:id,name');
        }
    ])->findOrFail($requestId);

    // ✅ حساب البيانات المالية المحدثة
    $financialData = $this->calculateStudentFinancialData($assistanceRequest->student);

    // ✅ التحقق من الصلاحية للعرض
    $currentUser = Auth::guard('admin')->user();
    $canView = $currentUser->can('manage_payment_assistance_requests') || 
               $assistanceRequest->agent_id === $currentUser->uuid;

    if (!$canView) {
        abort(403, __('Unauthorized access'));
    }

    return view('Admin.AdminControl.customer-services.PaymentAssistanceRequests.show', 
        compact('assistanceRequest', 'financialData'));
}
    /**
     * ✅ مراجعة الطلب (للمحاسبة)
     */
    public function review(Request $request, $requestId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $currentUser = Auth::guard('admin')->user();

        // ✅ التحقق من الصلاحية
        if (!$currentUser->can('manage_payment_assistance_requests')) {
            return back()->with('error', __('You are not authorized to review this request.'));
        }

        $validator = Validator::make($request->all(), [
            'action' => 'required|in:approve,reject,under_review',
            'review_notes' => 'nullable|string|max:2000',
            'rejection_reason' => 'nullable|required_if:action,reject|string|max:2000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $assistanceRequest = PaymentAssistanceRequest::lockForUpdate()->findOrFail($requestId);

            if (!$assistanceRequest->canBeReviewed()) {
                throw new \Exception(__('This request cannot be reviewed in its current status.'));
            }

            $action = $request->action;

            if ($action === 'under_review') {
                $assistanceRequest->update([
                    'status' => 'under_review',
                    'review_notes' => $request->review_notes,
                ]);
                $message = __('Request marked as under review.');
            } elseif ($action === 'approve') {
                $assistanceRequest->update([
                    'status' => 'approved',
                    'review_notes' => $request->review_notes,
                    'reviewed_at' => now(),
                    'reviewed_by' => $currentUser->uuid,
                ]);
                $message = __('Request approved successfully!');
            } elseif ($action === 'reject') {
                $assistanceRequest->update([
                    'status' => 'rejected',
                    'review_notes' => $request->review_notes,
                    'rejection_reason' => $request->rejection_reason,
                    'reviewed_at' => now(),
                    'reviewed_by' => $currentUser->uuid,
                ]);
                $message = __('Request rejected.');
            }

            DB::commit();

            Log::info('Payment assistance request reviewed', [
                'request_id' => $assistanceRequest->id,
                'action' => $action,
                'reviewer_id' => $currentUser->uuid,
            ]);

            return back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to review payment assistance request', [
                'request_id' => $requestId,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', __('Failed to review request: :error', [
                'error' => $e->getMessage()
            ]))->withInput();
        }
    }

    /**
     * ✅ تنفيذ الطلب المعتمد
     */
    public function implement(Request $request, $requestId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $currentUser = Auth::guard('admin')->user();

        if (!$currentUser->can('manage_payment_assistance_requests')) {
            return back()->with('error', __('You are not authorized to implement this request.'));
        }

        DB::beginTransaction();
        try {
            $assistanceRequest = PaymentAssistanceRequest::lockForUpdate()->findOrFail($requestId);

            if (!$assistanceRequest->canBeImplemented()) {
                throw new \Exception(__('Only approved requests can be implemented.'));
            }

            $student = $assistanceRequest->student;
            $enrollment = Enrollment::where('student_id', $student->id)
                ->where('course_instance_id', $assistanceRequest->course_instance_id)
                ->first();

            if (!$enrollment) {
                throw new \Exception(__('Enrollment not found for this student and course.'));
            }

            // ✅ تنفيذ التغييرات حسب نوع المساعدة
            if ($assistanceRequest->assistance_type === 'scholarship_request' && $assistanceRequest->proposedScholarshipProgram) {
                // تحديث سياسة الدفع بالمنحة
                if ($enrollment->financialPlan) {
                    $enrollment->financialPlan->update([
                        'policy_id' => $assistanceRequest->proposed_policy_id ?? $enrollment->financialPlan->policy_id,
                        'total_amount_after_discount' => $assistanceRequest->proposed_new_amount ?? $enrollment->financialPlan->total_amount_after_discount,
                    ]);
                }
            } elseif ($assistanceRequest->assistance_type === 'payment_plan_change' && $assistanceRequest->proposedPolicy) {
                // تغيير خطة الدفع
                if ($enrollment->financialPlan) {
                    $enrollment->financialPlan->update([
                        'policy_id' => $assistanceRequest->proposedPolicy->id,
                        'total_amount_after_discount' => $assistanceRequest->proposed_new_amount ?? $enrollment->financialPlan->total_amount_after_discount,
                    ]);

                    // إعادة توليد الأقساط إذا لزم الأمر
                    if ($assistanceRequest->proposedPolicy->policy_type === 'installment_plan') {
                        $this->regenerateInstallments($enrollment->financialPlan, $assistanceRequest->proposedPolicy);
                    }
                }
            }

            // ✅ تحديث حالة الطلب
            $assistanceRequest->update([
                'status' => 'implemented',
                'implemented_at' => now(),
                'implemented_by' => $currentUser->uuid,
            ]);

            DB::commit();

            Log::info('Payment assistance request implemented', [
                'request_id' => $assistanceRequest->id,
                'student_id' => $student->id,
                'implementer_id' => $currentUser->uuid,
            ]);

            return back()->with('success', __('Request implemented successfully!'));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to implement payment assistance request', [
                'request_id' => $requestId,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', __('Failed to implement request: :error', [
                'error' => $e->getMessage()
            ]));
        }
    }

    /**
     * ✅ حساب البيانات المالية للطالب
     */
    private function calculateStudentFinancialData($student)
    {
        $totalPaid = 0;
        $totalPending = 0;
        $totalOverdue = 0;
        $installmentsCount = 0;

        foreach ($student->enrollments as $enrollment) {
            if ($enrollment->financialPlan && $enrollment->financialPlan->installments) {
                foreach ($enrollment->financialPlan->installments as $installment) {
                    $installmentsCount++;
                    if ($installment->status === 'paid') {
                        $totalPaid += $installment->amount;
                    } elseif ($installment->status === 'pending') {
                        $totalPending += $installment->amount;
                        if (Carbon::parse($installment->due_date)->isPast()) {
                            $totalOverdue++;
                        }
                    }
                }
            }
        }

        return [
            'total_paid' => $totalPaid,
            'total_pending' => $totalPending,
            'total_overdue' => $totalOverdue,
            'installments_count' => $installmentsCount,
            'completion_rate' => $installmentsCount > 0 
                ? round(($totalPaid / ($totalPaid + $totalPending)) * 100, 2) 
                : 0,
        ];
    }

    /**
     * ✅ إعادة توليد الأقساط
     */
    private function regenerateInstallments($financialPlan, $paymentPolicy)
    {
        // حذف الأقساط القديمة
        $financialPlan->installments()->delete();

        // توليد أقساط جديدة (نفس منطق generateInstallments في CallRecordController)
        $numInstallments = $paymentPolicy->number_of_installments;
        $initialPercent = $paymentPolicy->initial_payment_percent ?? 0;
        $totalAmount = $financialPlan->total_amount_after_discount;

        if ($numInstallments > 0 && $numInstallments <= 24) {
            $initialAmount = round($totalAmount * ($initialPercent / 100), 2);
            $remaining = round($totalAmount - $initialAmount, 2);

            PaymentInstallment::create([
                'id' => Str::uuid()->toString(),
                'financial_plan_id' => $financialPlan->id,
                'amount' => $initialAmount,
                'due_date' => now()->toDateString(),
                'status' => 'pending',
                'installment_number' => 1,
                'total_installments' => $numInstallments + 1,
                'is_initial' => true,
            ]);

            $installments = [];
            if ($numInstallments > 0) {
                $perInstallment = round($remaining / $numInstallments, 2);
                for ($i = 1; $i < $numInstallments; $i++) {
                    $installments[] = $perInstallment;
                }
                $lastAmount = round($remaining - array_sum($installments), 2);
                $installments[] = $lastAmount;
            }

            foreach ($installments as $index => $amount) {
                PaymentInstallment::create([
                    'id' => Str::uuid()->toString(),
                    'financial_plan_id' => $financialPlan->id,
                    'amount' => $amount,
                    'due_date' => now()->addMonths($index + 1)->toDateString(),
                    'status' => 'pending',
                    'installment_number' => $index + 2,
                    'total_installments' => $numInstallments + 1,
                    'is_initial' => false,
                ]);
            }
        }
    }

}