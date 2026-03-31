<?php

namespace App\Http\Controllers\Admin\CustomerServices\StudentInstallmentPayment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\CourseInstance;
use App\Models\PaymentInstallment;
use App\Models\Student;
use App\Models\TransferredFund;
use App\Models\TreasuryEntry;
use App\Models\Wallet;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class StudentInstallmentPaymentController extends Controller
{
    /**
     * ✅ عرض جميع الكورسات مع إحصائيات الطلاب والمدفوعات (من جدول enrollments)
     */
    
    /**
* ✅ عرض جميع الـ Course Instances مع إحصائيات المدفوعات
*/
/**
* ✅ عرض جميع الـ Course Instances مع إحصائيات المدفوعات
*/
public function index(Request $request)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
        abort(403, __('Unauthorized access'));
    }

    // ✅ جلب جميع الـ Course Instances اللي فيها طلاب مسجلين
    $query = CourseInstance::with([
        'course:id,title_ar,title_en,image',
        'instructor:id,first_name,last_name,phone,email',
        'enrollments' => function($q) {
            $q->with([
                'student.lead:id,full_name,phone,email',
                'financialPlan' => function($q2) {
                    $q2->with([
                        'policy:id,name_ar,name_en,policy_type,scholarship_percent,initial_payment_percent',
                        'installments'
                    ]);
                },
                'transferredFunds' => function($q2) {
                    $q2->where('status', 'completed')
                       ->where('entered_treasury', true);
                }
            ]);
        }
    ])
    ->whereHas('enrollments') // فقط الكورسات اللي فيها تسجيلات
    ->orderBy('start_date', 'desc');

    // 🔍 فلترة حسب حالة الكورس
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // 🔍 فلترة حسب تاريخ البدء
    if ($request->filled('start_date_from')) {
        $query->where('start_date', '>=', $request->start_date_from);
    }
    if ($request->filled('start_date_to')) {
        $query->where('start_date', '<=', $request->start_date_to);
    }

    // 🔍 بحث باسم الكورس
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->whereHas('course', function($q) use ($searchTerm) {
            $q->where('title_ar', 'LIKE', "%{$searchTerm}%")
              ->orWhere('title_en', 'LIKE', "%{$searchTerm}%");
        });
    }

    // 🔍 فلترة حسب المدرب
    if ($request->filled('instructor_id')) {
        $query->where('instructor_id', $request->instructor_id);
    }

    $courseInstances = $query->paginate($request->per_page ?? 15)->withQueryString();

    // ✅ معالجة البيانات وحساب الإحصائيات لكل كورس
    $coursesData = $courseInstances->map(function($courseInstance) {
        $allInstallments = collect();
        $allTransfers = collect();
        $studentsCount = 0;
        $totalPaidFromInstallments = 0;
        $totalPaidFromTransfers = 0;
        $totalPending = 0;
        $overdueCount = 0;
        $fullyPaidStudents = 0;
        $totalExpectedFromPlans = 0; // ✅ إجمالي المبلغ المتوقع من الخطط المالية
        $totalPaidFromEnrollments = 0; // ✅ إجمالي المدفوع من جدول enrollments

        foreach ($courseInstance->enrollments as $enrollment) {
            $studentsCount++;

            // ✅ جمع الأقساط (لو موجودة)
            if ($enrollment->financialPlan && $enrollment->financialPlan->installments) {
                $installments = $enrollment->financialPlan->installments;
                $allInstallments = $allInstallments->merge($installments);

                foreach ($installments as $inst) {
                    if ($inst->status === 'paid') {
                        $totalPaidFromInstallments += $inst->amount;
                    } elseif ($inst->status === 'pending') {
                        $totalPending += $inst->amount;
                        if (Carbon::parse($inst->due_date)->isPast()) {
                            $overdueCount++;
                        }
                    }
                }

                // ✅ حساب نسبة إنجاز الطالب من الأقساط
                $planTotal = $enrollment->financialPlan->total_amount_after_discount ?? 0;
                $planPaid = $installments->where('status', 'paid')->sum('amount');
                if ($planTotal > 0 && $planPaid >= $planTotal) {
                    $fullyPaidStudents++;
                }

                // ✅ جمع المبلغ المتوقع من الخطة المالية
                $totalExpectedFromPlans += $planTotal;
            }

            // ✅ ✅ ✅ جمع المدفوعات من جدول enrollments (للدفع الكامل بدون أقساط)
            $totalPaidFromEnrollments += $enrollment->paid_amount ?? 0;

            // ✅ جمع التحويلات المالية
            if ($enrollment->transferredFunds) {
                $allTransfers = $allTransfers->merge($enrollment->transferredFunds);
                $totalPaidFromTransfers += $enrollment->transferredFunds->sum('amount');
            }
        }

        // ✅ ✅ ✅ استخدام أكبر قيمة بين مصادر الدفع المختلفة
        $totalPaid = max(
            $totalPaidFromInstallments,
            $totalPaidFromTransfers,
            $totalPaidFromEnrollments
        );

        // ✅ ✅ ✅ استخدام المبلغ المتوقع من الخطط المالية، أو من enrollments إذا لم توجد خطط
        $totalExpected = max($totalExpectedFromPlans, $totalPaidFromEnrollments);

        // ✅ ✅ ✅ حماية من القسمة على صفر
        $completionRate = $totalExpected > 0
            ? round(($totalPaid / $totalExpected) * 100, 2)
            : ($totalPaid > 0 ? 100 : 0);

        return [
            'course_instance' => $courseInstance,
            'course' => $courseInstance->course,
            'instructor' => $courseInstance->instructor,
            'students_count' => $studentsCount,
            'total_installments' => $allInstallments->count(),
            'total_paid' => $totalPaid,
            'total_pending' => $totalPending,
            'total_expected' => $totalExpected,
            'overdue_count' => $overdueCount,
            'fully_paid_students' => $fullyPaidStudents,
            'total_transfers' => $allTransfers->count(),
            'completion_rate' => $completionRate,
        ];
    });

    // 📊 الإحصائيات العامة
    $stats = [
        'total_courses' => $coursesData->count(),
        'total_students' => $coursesData->sum('students_count'),
        'total_paid' => $coursesData->sum('total_paid'),
        'total_pending' => $coursesData->sum('total_pending'),
        'total_overdue' => $coursesData->sum('overdue_count'),
        'total_revenue' => $coursesData->sum('total_paid'),
    ];

    // ✅ جلب المدربين للفلتر
    $instructors = \App\Models\Staff::whereHas('courseInstances')
        ->select('id', 'first_name', 'last_name')
        ->get();

    return view('Admin.AdminControl.customer-services.StudentInstallments.index',
        compact('coursesData', 'courseInstances', 'stats', 'instructors'));
}

    /**
     * ✅ عرض طلاب كورس معين مع حالة السداد
     */
    /**
* ✅ عرض طلاب كورس معين مع حالة السداد
*/
public function courseStudents($courseInstanceId)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
        abort(403, __('Unauthorized access'));
    }

    $courseInstance = CourseInstance::with([
        'course:id,title_ar,title_en,description_ar,image',
        'instructor:id,first_name,last_name,phone,email',
        'enrollments' => function($q) {
            $q->with([
                'student.lead:id,full_name,phone,email',
                'financialPlan' => function($q2) {
                    $q2->with([
                        'policy:id,name_ar,name_en,policy_type',
                        'installments'
                    ]);
                }
            ]);
        }
    ])->findOrFail($courseInstanceId);

    // ✅ معالجة بيانات كل طالب
    $studentsData = $courseInstance->enrollments->map(function($enrollment) {
        $allInstallments = collect();

        if ($enrollment->financialPlan && $enrollment->financialPlan->installments) {
            $allInstallments = $enrollment->financialPlan->installments;
        }

        $paidInstallments = $allInstallments->filter(fn($i) => $i->status === 'paid');
        $pendingInstallments = $allInstallments->filter(fn($i) => $i->status === 'pending');
        $overdueInstallments = $pendingInstallments->filter(fn($i) =>
            Carbon::parse($i->due_date)->isPast()
        );

        // ✅ حساب المبالغ من الأقساط
        $totalPaidFromInstallments = $paidInstallments->sum('amount');
        $totalPendingFromInstallments = $pendingInstallments->sum('amount');
        $totalAmountFromInstallments = $allInstallments->sum('amount');

        // ✅ ✅ ✅ حساب المبلغ المدفوع من enrollments (للدفع الكامل)
        $totalPaidFromEnrollment = $enrollment->paid_amount ?? 0;

        // ✅ ✅ ✅ استخدام أكبر قيمة بين الأقساط و enrollments
        $totalPaid = max($totalPaidFromInstallments, $totalPaidFromEnrollment);

        // ✅ ✅ ✅ استخدام المبلغ المتوقع من الخطة أو من المدفوع إذا لم توجد أقساط
        $totalAmount = max($totalAmountFromInstallments, $totalPaidFromEnrollment);
        $totalPending = max(0, $totalAmount - $totalPaid);

        // ✅ حساب عدد الأقساط المسددة فعلياً
        $paidCount = $totalAmount > 0
            ? ceil(($totalPaid / $totalAmount) * $allInstallments->count())
            : ($totalPaid > 0 ? $allInstallments->count() : 0);

        $pendingCount = $allInstallments->count() - $paidCount;

        // ✅ ✅ ✅ حماية من القسمة على صفر
        $completionRate = $totalAmount > 0
            ? round(($totalPaid / $totalAmount) * 100, 2)
            : ($totalPaid > 0 ? 100 : 0);

        return [
            'enrollment' => $enrollment,
            'student' => $enrollment->student,
            'lead' => $enrollment->student->lead,
            'total_installments' => $allInstallments->count(),
            'paid_count' => $paidCount,
            'pending_count' => $pendingCount,
            'overdue_count' => $overdueInstallments->count(),
            'total_paid' => $totalPaid,
            'total_pending' => $totalPending,
            'total_amount' => $totalAmount,
            'completion_rate' => $completionRate,
            'all_installments' => $allInstallments->sortBy('due_date'),
        ];
    });

    $stats = [
        'total_students' => $studentsData->count(),
        'total_paid' => $studentsData->sum('total_paid'),
        'total_pending' => $studentsData->sum('total_pending'),
        'students_with_overdue' => $studentsData->filter(fn($s) => $s['overdue_count'] > 0)->count(),
        'fully_paid_students' => $studentsData->filter(fn($s) =>
            $s['pending_count'] === 0 && $s['total_installments'] > 0
        )->count(),
    ];

    return view('Admin.AdminControl.customer-services.StudentInstallments.course-students',
        compact('courseInstance', 'studentsData', 'stats'));
}

    // ==================== باقي الدوال (pay, processPayment, show, etc.) ====================
    // ... (نفس الكود السابق)

    /**
     * ✅ الحصول على إحصائيات الأقساط
     */
    private function getInstallmentStats()
    {
        return [
            'total' => PaymentInstallment::count(),
            'pending' => PaymentInstallment::where('status', 'pending')->count(),
            'paid' => PaymentInstallment::where('status', 'paid')->count(),
            'overdue' => PaymentInstallment::where('status', 'pending')
                ->where('due_date', '<', now()->toDateString())->count(),
            'due_soon' => PaymentInstallment::where('status', 'pending')
                ->whereBetween('due_date', [now()->toDateString(), now()->addDays(7)->toDateString()])->count(),
            'total_pending_amount' => PaymentInstallment::where('status', 'pending')->sum('amount'),
            'total_paid_amount' => PaymentInstallment::where('status', 'paid')->sum('amount'),
        ];
    }

    /**
     * ✅ حساب المبلغ بعد تطبيق خصم المنحة
     */
    private function calculateAmountAfterScholarship($coursePrice, $paymentPolicy)
    {
        $discountPercent = $paymentPolicy->scholarship_percent ?? 0;
        if ($discountPercent > 0) {
            return round($coursePrice * (1 - $discountPercent / 100), 2);
        }
        return round($coursePrice, 2);
    }

    /**
     * ✅ حساب مبلغ الدفعة الابتدائية المطلوب
     */
    private function calculateInitialPaymentAmount($coursePrice, $paymentPolicy)
    {
        $priceAfterScholarship = $this->calculateAmountAfterScholarship($coursePrice, $paymentPolicy);
        $initialPercent = $paymentPolicy->initial_payment_percent ?? 0;
        return round($priceAfterScholarship * ($initialPercent / 100), 2);
    }

    /**
     * ✅ عرض نموذج تسديد قسط
     */
    public function pay($installmentId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $installment = PaymentInstallment::with([
            'financialPlan.enrollment.student.lead',
            'financialPlan.enrollment.courseInstance.course',
            'financialPlan.policy'
        ])->findOrFail($installmentId);

        if (!$installment->financialPlan || !$installment->financialPlan->policy ||
            !$installment->financialPlan->enrollment || !$installment->financialPlan->enrollment->student) {
            return back()->with('error', __('Required data not found for this installment.'));
        }

        if ($installment->status === 'paid') {
            return back()->with('error', __('This installment has already been paid.'));
        }

        $courseInstance = $installment->financialPlan->enrollment->courseInstance;
        $paymentPolicy = $installment->financialPlan->policy;
        $coursePrice = $courseInstance?->final_price ?? 0;

        $priceAfterScholarship = $this->calculateAmountAfterScholarship($coursePrice, $paymentPolicy);
        $requiredInitialAmount = $this->calculateInitialPaymentAmount($coursePrice, $paymentPolicy);

        $wallets = Wallet::where('is_active', true)
            ->orderBy('is_default', 'desc')
            ->orderBy('name_ar')
            ->get();

        return view('Admin.AdminControl.customer-services.StudentInstallments.pay',
            compact('installment', 'wallets', 'priceAfterScholarship', 'requiredInitialAmount', 'paymentPolicy'));
    }

    /**
     * ✅ معالجة تسديد القسط
     */
    public function processPayment(Request $request, $installmentId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|in:cash,vodafone_cash,instapay,bank_transfer,visa,mastercard',
            'to_wallet_id' => 'required|uuid|exists:wallets,id',
            'transaction_reference' => 'nullable|string|max:255',
            'receipt_image' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:10240',
            'payment_notes' => 'nullable|string|max:1000',
        ], [
            'payment_method.required' => __('يرجى اختيار طريقة الدفع.'),
            'to_wallet_id.required' => __('يرجى اختيار المحفظة المستلمة.'),
            'to_wallet_id.exists' => __('المحفظة المختارة غير صحيحة.'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $installment = PaymentInstallment::lockForUpdate()->findOrFail($installmentId);

            if (!$installment->financialPlan || !$installment->financialPlan->policy ||
                !$installment->financialPlan->enrollment || !$installment->financialPlan->enrollment->student) {
                throw new \Exception(__('Required data not found for this installment.'));
            }

            if ($installment->status === 'paid') {
                throw new \Exception(__('This installment has already been paid.'));
            }

            if (abs($request->paid_amount - $installment->amount) > 0.01) {
                throw new \Exception(__('Payment amount (:paid) does not match installment amount (:required).', [
                    'paid' => number_format($request->paid_amount, 2),
                    'required' => number_format($installment->amount, 2)
                ]));
            }

            $currentUser = Auth::guard('admin')->user();
            $student = $installment->financialPlan->enrollment->student;
            $lead = $student->lead;
            $enrollment = $installment->financialPlan->enrollment;

            $receiptPath = $receiptName = $receiptMime = $receiptSize = null;
            if ($request->hasFile('receipt_image')) {
                $file = $request->file('receipt_image');
                $receiptName = $file->getClientOriginalName();
                $receiptMime = $file->getMimeType();
                $receiptSize = $file->getSize();
                $receiptPath = $file->store('transfers/receipts', 'public');
            }

            $transfer = TransferredFund::create([
                'id' => (string) Str::uuid(),
                'from_wallet_id' => null,
                'to_wallet_id' => $request->to_wallet_id,
                'payer_id' => $student->id,
                'payer_type' => get_class($student),
                'receiver_id' => $currentUser->uuid,
                'payment_id' => $installment->id,
                'enrollment_id' => $enrollment->id,
                'treasury_entry_id' => null,
                'amount' => $installment->amount,
                'currency' => 'EGP',
                'payment_method' => $request->payment_method,
                'transaction_reference' => $request->transaction_reference ?? null,
                'transaction_id' => $request->transaction_reference ?? null,
                'receipt_image' => $receiptName,
                'receipt_image_path' => $receiptPath,
                'receipt_mime_type' => $receiptMime,
                'receipt_size' => $receiptSize,
                'status' => 'completed',
                'entered_treasury' => true,
                'treasury_confirmed_at' => now(),
                'treasury_notes' => "تسديد قسط رقم #{$installment->installment_number} - الطالب: {$lead->full_name}",
                'transferred_at' => now(),
                'notes' => $request->payment_notes ?? "تسديد قسط عبر لوحة التحكم",
                'transfer_notes' => "تسديد قسط - {$installment->financialPlan->policy->name_ar}",
                'created_by' => $currentUser->uuid,
            ]);

            $installment->update([
                'status' => 'paid',
                'paid_at' => now(),
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_reference,
                'notes' => $request->payment_notes ?? $installment->notes,
            ]);

            $toWallet = Wallet::lockForUpdate()->find($request->to_wallet_id);
            if ($toWallet && $toWallet->is_active) {
                $toWallet->increment('current_balance', $installment->amount);
            }

            $treasuryEntry = $this->createTreasuryEntry($transfer, $currentUser->uuid);
            if ($treasuryEntry) {
                $transfer->update(['treasury_entry_id' => $treasuryEntry->id]);
            }

            // ✅ تحديث enrollment.paid_amount
            $totalPaid = PaymentInstallment::where('financial_plan_id', $installment->financial_plan_id)
                ->where('status', 'paid')
                ->sum('amount');
            
            $enrollment->update([
                'paid_amount' => $totalPaid,
                'payment_status' => $totalPaid >= $installment->financialPlan->total_amount_after_discount ? 'paid' : 'partial',
            ]);

            $allPaid = $installment->financialPlan->installments()
                ->where('status', '!=', 'paid')
                ->exists() === false;
            
            if ($allPaid) {
                $enrollment->update(['enrollment_status' => 'active']);
            }

            DB::commit();

            Log::info('Installment paid successfully', [
                'installment_id' => $installment->id,
                'student_id' => $student->id,
                'amount' => $installment->amount,
                'transfer_id' => $transfer->id,
                'treasury_entry_id' => $treasuryEntry?->id,
            ]);

            return redirect()->route('customer-services.student-installments.course-students',
                $installment->financialPlan->enrollment->course_instance_id)
                ->with('success', __('Installment paid successfully! Amount: :amount EGP', [
                    'amount' => number_format($installment->amount, 2)
                ]));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to process installment payment', [
                'installment_id' => $installmentId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', __('Failed to process payment: :error', [
                'error' => $e->getMessage()
            ]))->withInput();
        }
    }

    /**
     * ✅ إنشاء قيد خزينة تلقائي
     */
    private function createTreasuryEntry(TransferredFund $transfer, $createdBy)
    {
        try {
            return TreasuryEntry::create([
                'id' => (string) Str::uuid(),
                'treasury_id' => config('finance.default_treasury_id', 'main-treasury-uuid'),
                'reference_id' => $transfer->id,
                'reference_type' => TransferredFund::class,
                'amount' => $transfer->amount,
                'entry_type' => 'incoming',
                'currency' => $transfer->currency,
                'entry_date' => $transfer->transferred_at ?? now(),
                'notes' => "استلام تسديد قسط من {$transfer->payer_type}: {$transfer->payer_id} - {$transfer->payment_method}",
                'status' => 'posted',
                'is_reconciled' => true,
                'created_by' => $createdBy,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create TreasuryEntry', [
                'transfer_id' => $transfer->id,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * ✅ عرض سجل مدفوعات طالب معين
     */
    public function studentPayments($studentId)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $student = Student::with([
            'lead:id,full_name,phone,email,university,faculty,academic_year',
            'enrollments' => function($q) {
                $q->with([
                    'courseInstance.course:id,title_ar,title_en',
                    'financialPlan.installments'
                ]);
            }
        ])->findOrFail($studentId);

        $payments = TransferredFund::where('payer_id', $student->id)
            ->where('payer_type', Student::class)
            ->with(['toWallet:id,name_ar,name_en,type'])
            ->orderBy('transferred_at', 'desc')
            ->paginate(15);

        $totalPaid = $payments->sum('amount');
        $totalPaymentsCount = $payments->total();
        
        $pendingInstallments = PaymentInstallment::whereHas('financialPlan.enrollment', function($q) use ($studentId) {
            $q->where('student_id', $studentId);
        })
        ->where('status', 'pending')
        ->count();

        $paidInstallments = PaymentInstallment::whereHas('financialPlan.enrollment', function($q) use ($studentId) {
            $q->where('student_id', $studentId);
        })
        ->where('status', 'paid')
        ->count();

        $overdueInstallments = PaymentInstallment::whereHas('financialPlan.enrollment', function($q) use ($studentId) {
            $q->where('student_id', $studentId);
        })
        ->where('status', 'pending')
        ->where('due_date', '<', now()->toDateString())
        ->count();

        return view('Admin.AdminControl.customer-services.StudentInstallments.student-payments',
            compact('student', 'payments', 'totalPaid', 'totalPaymentsCount',
                'pendingInstallments', 'paidInstallments', 'overdueInstallments'));
    }

    /**
     * ✅ عرض تفاصيل قسط معين
     */
    public function show(PaymentInstallment $installment)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()) {
            abort(403, __('Unauthorized access'));
        }

        $installment->load([
            'financialPlan.enrollment.student.lead',
            'financialPlan.enrollment.courseInstance.course',
            'financialPlan.policy',
            'financialPlan.assessment',
            'transferredFund'
        ]);

        if (!$installment->financialPlan || !$installment->financialPlan->enrollment ||
            !$installment->financialPlan->enrollment->student) {
            return back()->with('error', __('Related data not found for this installment.'));
        }

        $student = $installment->financialPlan->enrollment->student;
        $lead = $student->lead;
        $totalPlanAmount = $installment->financialPlan->total_amount_after_discount;
        $paidAmount = $installment->financialPlan->installments()
            ->where('status', 'paid')
            ->sum('amount');
        $remainingAmount = $totalPlanAmount - $paidAmount;

        return view('Admin.AdminControl.customer-services.StudentInstallments.show',
            compact('installment', 'student', 'lead', 'totalPlanAmount', 'paidAmount', 'remainingAmount'));
    }

    /**
     * ✅ عرض أقساط طالب معين (API للـ AJAX)
     */
    public function getStudentInstallments($studentId)
    {
        if (!Auth::guard('admin')->check()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $student = Student::with([
            'lead:id,full_name,phone,email',
            'enrollments.financialPlan.installments' => function($q) {
                $q->with('financialPlan.policy', 'financialPlan.enrollment.courseInstance.course')
                  ->orderBy('due_date', 'asc');
            }
        ])->findOrFail($studentId);

        $allInstallments = collect();
        
        foreach ($student->enrollments as $enrollment) {
            if ($enrollment->financialPlan && $enrollment->financialPlan->installments) {
                $allInstallments = $allInstallments->merge($enrollment->financialPlan->installments);
            }
        }

        $installments = $allInstallments->sortBy('due_date')->values();

        return response()->json([
            'success' => true,
            'student' => [
                'id' => $student->id,
                'name' => $student->lead->full_name ?? 'N/A',
                'phone' => $student->lead->phone ?? 'N/A',
                'email' => $student->lead->email ?? 'N/A',
            ],
            'installments' => $installments->map(function($inst) {
                return [
                    'id' => $inst->id,
                    'amount' => number_format($inst->amount, 2),
                    'due_date' => \Carbon\Carbon::parse($inst->due_date)->format('Y-m-d'),
                    'paid_at' => $inst->paid_at ? \Carbon\Carbon::parse($inst->paid_at)->format('Y-m-d') : null,
                    'status' => $inst->status,
                    'status_label' => __($inst->status),
                    'payment_method' => $inst->payment_method,
                    'is_initial' => $inst->is_initial ?? false,
                    'installment_number' => $inst->installment_number ?? null,
                    'total_installments' => $inst->total_installments ?? null,
                    'policy_name' => $inst->financialPlan->policy->name_ar ?? 'N/A',
                    'course_name' => $inst->financialPlan->enrollment->courseInstance->course->title_ar ?? 'N/A',
                    'can_pay' => $inst->status === 'pending',
                ];
            }),
        ]);
    }
}