<?php

namespace App\Http\Controllers\Admin\Accounting\leadsEnrollment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EnrollmentFinancialPlan;
use App\Models\Enrollment;
use App\Models\PaymentPolicy;
use App\Models\FinancialAssessment;
use App\Models\PaymentInstallment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnrollmentFinancialPlanController extends Controller
{
    /**
     * عرض جميع الخطط
     */
    public function index(Request $request)
    {
        $query = EnrollmentFinancialPlan::with([
            'enrollment.student.lead',
            'policy',
            'assessment'
        ])->orderBy('created_at', 'desc');

        if ($request->filled('plan_type')) {
            $query->where('plan_type', $request->plan_type);
        }

        if ($request->filled('enrollment_id')) {
            $query->where('enrollment_id', $request->enrollment_id);
        }

        $plans = $query->paginate(15);
        $stats = $this->getPlanStats();

        return view('Admin.AdminControl.Finance.EnrollmentFinancialPlans.index', compact('plans', 'stats'));
    }

    /**
     * إنشاء خطة جديدة
     */
    public function create($enrollmentId)
    {
        $enrollment = Enrollment::with(['student.lead', 'courseInstance'])->findOrFail($enrollmentId);
        
        // التحقق من عدم وجود خطة مسبقة
        $existing = EnrollmentFinancialPlan::where('enrollment_id', $enrollmentId)->first();
        if ($existing) {
            return back()->with('error', __('This enrollment already has a financial plan.'));
        }

        $policies = PaymentPolicy::active()->get();
        $assessments = FinancialAssessment::where('lead_id', $enrollment->student->lead_id)
            ->where('status', 'approved')
            ->get();

        return view('Admin.AdminControl.Finance.EnrollmentFinancialPlans.create', 
            compact('enrollment', 'policies', 'assessments'));
    }

    /**
     * حفظ الخطة الجديدة
     */
    public function store(Request $request, $enrollmentId)
{
    $request->validate([
        'policy_id' => 'required|exists:payment_policies,id',
        'assessment_id' => 'nullable|exists:financial_assessments,id',
        'total_amount_after_discount' => 'required|numeric|min:0',
        'plan_type' => 'required|in:full_payment,installment_plan,scholarship',
        'installments.*.amount' => 'required_with:installments|numeric|min:0',
        'installments.*.due_date' => 'required_with:installments|date|after:today',
    ]);

    DB::beginTransaction();
    
    try {
        $enrollment = Enrollment::with(['student.lead', 'courseInstance'])->findOrFail($enrollmentId);
        $policy = PaymentPolicy::findOrFail($request->policy_id);

        // ✅ إنشاء/الحصول على تقييم مالي (لضمان عدم بقاء assessment_id = NULL)
        $assessment = null;
        
        // أولاً: البحث عن تقييم معتمد إذا تم إرساله
        if ($request->assessment_id) {
            $assessment = \App\Models\FinancialAssessment::where('id', $request->assessment_id)
                ->where('status', 'approved')
                ->first();
        }
        
        // ثانياً: إذا لم يوجد، أنشئ تقييمًا تلقائيًا (لن يبقى الجدول فارغًا أبدًا)
        if (!$assessment) {
            $assessment = \App\Models\FinancialAssessment::firstOrNew(['lead_id' => $enrollment->student->lead_id]);
            if (!$assessment->exists) {
                $assessment->status = 'approved';
                $assessment->notes = 'تم الاعتماد التلقائي مع سياسة: '.$policy->name_ar;
                $assessment->reviewed_by = auth()->guard('admin')->user()->uuid ?? null;
                $assessment->save();
            }
        }

        // ✅ إنشاء الخطة المالية مع ربطها بالتقييم (assessment_id لن يكون NULL بعد الآن)
        $plan = \App\Models\EnrollmentFinancialPlan::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'enrollment_id' => $enrollmentId,
            'assessment_id' => $assessment->id, // ✅ دائماً مرتبط الآن
            'policy_id' => $policy->id,
            'total_amount_after_discount' => $request->total_amount_after_discount,
            'plan_type' => $request->plan_type,
        ]);

        // ✅ إنشاء الأقساط إذا كانت خطة تقسيط (مع الحقول الجديدة ودقة الحساب)
        if ($request->plan_type === 'installment_plan' && $request->has('installments')) {
            $installments = $request->installments;
            $totalAmount = $request->total_amount_after_discount;
            $numInstallments = count($installments);
            
            // ✅ حساب دقيق لتجنب أخطاء التقريب
            $calculatedTotal = 0;
            
            foreach ($installments as $index => $installmentData) {
                $amount = round($installmentData['amount'], 2);
                $calculatedTotal += $amount;
                
                // ✅ آخر قسط = الفرق لضمان تطابق المجموع تمامًا
                if ($index === $numInstallments - 1) {
                    $amount = round($totalAmount - ($calculatedTotal - $amount), 2);
                }

                \App\Models\PaymentInstallment::create([
                    'id' => \Illuminate\Support\Str::uuid(),
                    'financial_plan_id' => $plan->id,
                    'amount' => $amount,
                    'due_date' => $installmentData['due_date'],
                    'status' => 'pending',
                    // ✅ الحقول الجديدة
                    'installment_number' => $index + 1,
                    'total_installments' => $numInstallments,
                    'is_initial' => ($index === 0), // القسط الأول فقط
                ]);
            }

            // ✅ التحقق النهائي من تطابق المبالغ (مع هامش 0.01)
            if (abs($calculatedTotal - $totalAmount) > 0.01) {
                throw new \Exception(__('Total installments amount must equal the total amount after discount. Difference: :diff', [
                    'diff' => number_format(abs($calculatedTotal - $totalAmount), 2)
                ]));
            }
        }

        // ✅ إذا كانت خطة دفع كامل، أنشئ قسطًا واحدًا فقط
        if ($request->plan_type === 'full_payment' && !$plan->installments()->exists()) {
            \App\Models\PaymentInstallment::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'financial_plan_id' => $plan->id,
                'amount' => $request->total_amount_after_discount,
                'due_date' => now()->toDateString(),
                'status' => 'pending',
                'installment_number' => 1,
                'total_installments' => 1,
                'is_initial' => true,
            ]);
        }

        // ✅ إذا كانت منحة، أنشئ قسطًا واحدًا بالمبلغ بعد الخصم
        if ($request->plan_type === 'scholarship' && !$plan->installments()->exists()) {
            \App\Models\PaymentInstallment::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'financial_plan_id' => $plan->id,
                'amount' => $request->total_amount_after_discount,
                'due_date' => now()->toDateString(),
                'status' => 'pending',
                'installment_number' => 1,
                'total_installments' => 1,
                'is_initial' => true,
            ]);
        }

        DB::commit();

        Log::info('Financial plan created with full linkage', [
            'plan_id' => $plan->id,
            'enrollment_id' => $enrollmentId,
            'policy_id' => $policy->id,
            'assessment_id' => $assessment->id, // ✅ للتأكد من الربط
            'installments_count' => $plan->installments()->count(),
        ]);

        return redirect()->route('admin.finance.financial-plans.index')
            ->with('success', __('Financial plan created successfully!'));

    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('Failed to create financial plan', [
            'enrollment_id' => $enrollmentId,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        
        return back()->with('error', $e->getMessage())->withInput();
    }
}

    /**
     * عرض تفاصيل الخطة
     */
    public function show($id)
    {
        $plan = EnrollmentFinancialPlan::with([
            'enrollment.student.lead',
            'policy',
            'assessment',
            'installments'
        ])->findOrFail($id);

        return view('Admin.AdminControl.Finance.EnrollmentFinancialPlans.show', compact('plan'));
    }

    /**
     * تحديث حالة القسط
     */
    public function updateInstallmentStatus(Request $request, $installmentId)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,overdue,waived',
            'payment_method' => 'nullable|string|max:100',
            'transaction_id' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        
        try {
            $installment = PaymentInstallment::findOrFail($installmentId);
            $oldStatus = $installment->status;

            $installment->update([
                'status' => $request->status,
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id,
                'paid_at' => $request->status === 'paid' ? now() : null,
            ]);

            // تحديث حالة التسجيل إذا تم دفع جميع الأقساط
            if ($request->status === 'paid' && $installment->financialPlan->is_paid) {
                $installment->financialPlan->enrollment->update([
                    'payment_status' => 'paid',
                    'enrollment_status' => 'active',
                ]);
            }

            DB::commit();

            Log::info('Installment status updated', [
                'installment_id' => $installmentId,
                'old_status' => $oldStatus,
                'new_status' => $request->status
            ]);

            return back()->with('success', __('Installment status updated successfully!'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * حذف الخطة
     */
    public function destroy($id)
    {
        $plan = EnrollmentFinancialPlan::findOrFail($id);

        // التحقق من عدم دفع أي أقساط
        $paidInstallments = $plan->installments()->where('status', 'paid')->count();
        if ($paidInstallments > 0) {
            return back()->with('error', __('Cannot delete plan with paid installments.'));
        }

        // حذف الأقساط أولاً
        $plan->installments()->delete();
        $plan->delete();

        Log::info('Financial plan deleted', ['plan_id' => $id]);

        return redirect()->route('admin.finance.financial-plans.index')
            ->with('success', __('Financial plan deleted successfully!'));
    }

    /**
     * الحصول على إحصائيات الخطط
     */
    private function getPlanStats()
    {
        return [
            'total' => EnrollmentFinancialPlan::count(),
            'full_payment' => EnrollmentFinancialPlan::where('plan_type', 'full_payment')->count(),
            'installment_plan' => EnrollmentFinancialPlan::where('plan_type', 'installment_plan')->count(),
            'scholarship' => EnrollmentFinancialPlan::where('plan_type', 'scholarship')->count(),
            'paid' => EnrollmentFinancialPlan::whereHas('installments', function($q) {
                $q->where('status', 'paid');
            })->count(),
        ];
    }
}