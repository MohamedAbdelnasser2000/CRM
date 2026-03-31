<?php

namespace App\Http\Controllers\Admin\Accounting\leadsEnrollment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentPolicy;
use App\Models\ScholarshipProgram;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str; // ✅ إضافة مهمة

class PaymentPolicyController extends Controller
{
    /**
     * عرض جميع السياسات
     */
    public function index(Request $request)
    {
        $query = PaymentPolicy::orderBy('created_at', 'desc');

        if ($request->filled('policy_type')) {
            $query->where('policy_type', $request->policy_type);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $policies = $query->paginate(15);
        $stats = $this->getPolicyStats();

        return view('Admin.AdminControl.Accounting.Finance.PaymentPolicies.index', compact('policies', 'stats'));
    }

    /**
     * عرض نموذج إنشاء سياسة جديدة
     */
    public function create()
    {
        $scholarshipPrograms = ScholarshipProgram::active()->get();
        return view('Admin.AdminControl.Accounting.Finance.PaymentPolicies.create', compact('scholarshipPrograms'));
    }
/**
 * حفظ سياسة جديدة
 */ 
public function store(Request $request)
{
    // ✅ أولاً: Validation مع إضافة is_default
    $rules = [
        'name_ar' => 'required|string',
        'name_en' => 'required|string',
        'policy_type' => 'required|in:full_payment,installment_plan,scholarship',
        'is_active' => 'boolean',
        'is_default' => 'nullable|boolean', // ✅ إضافة is_default
    ];
    
    if ($request->policy_type === 'full_payment') {
        $rules['initial_payment_percent'] = 'nullable|numeric';
    }
    
    if ($request->policy_type === 'installment_plan') {
        $rules['number_of_installments'] = 'required|integer';
        $rules['initial_payment_percent'] = 'nullable|numeric';
        $rules['initial_payment_percent_installment'] = 'nullable|numeric';
    }
    
    if ($request->policy_type === 'scholarship') {
        $rules['scholarship_percent'] = 'required|numeric';
        $rules['scholarship_program_id'] = 'nullable|exists:scholarship_programs,id';
    }
    
    $validated = $request->validate($rules);
    
    // ✅ ثانياً: التحقق من scholarship_percent
    if ($request->policy_type === 'scholarship' && $request->filled('scholarship_program_id')) {
        $program = \App\Models\ScholarshipProgram::find($request->scholarship_program_id);
        if ($program && $request->scholarship_percent > $program->max_discount_percent) {
            return back()->with('error', __('Discount percent (:percent) cannot exceed the maximum allowed for this program (:max%).', [
                'percent' => $request->scholarship_percent,
                'max' => $program->max_discount_percent
            ]))->withInput();
        }
    }

    DB::beginTransaction();
    
    try {
        // ✅ ثالثاً: منطق is_default - إلغاء الافتراضي عن السياسات الأخرى من نفس النوع
        if ($request->boolean('is_default')) {
            PaymentPolicy::where('policy_type', $request->policy_type)
                ->update(['is_default' => false]);
        }
        
        // معالجة initial_payment_percent
        $initialPaymentPercent = $request->initial_payment_percent;
        if ($request->policy_type === 'installment_plan' && $request->filled('initial_payment_percent_installment')) {
            $initialPaymentPercent = $request->initial_payment_percent_installment;
        }
        
        // ✅ رابعاً: إنشاء السياسة مع إضافة is_default
        $policy = PaymentPolicy::create([
            'id' => Str::uuid(),
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'policy_type' => $request->policy_type,
            'initial_payment_percent' => $initialPaymentPercent,
            'number_of_installments' => $request->policy_type === 'installment_plan' ? $request->number_of_installments : null,
            'scholarship_percent' => $request->policy_type === 'scholarship' ? $request->scholarship_percent : null,
            'scholarship_program_id' => $request->policy_type === 'scholarship' ? $request->scholarship_program_id : null,
            'is_active' => $request->boolean('is_active'),
            'is_default' => $request->boolean('is_default'), // ✅ إضافة is_default
        ]);

        DB::commit();
        Log::info('Payment policy created', ['policy_id' => $policy->id]);

        return redirect()->route('accounting.finance.payment-policies.index')
            ->with('success', __('Payment policy created successfully!'));

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error creating payment policy', [
            'error' => $e->getMessage(),
            'input' => $request->all()
        ]);
        return back()->with('error', $e->getMessage())->withInput();
    }
}

/**
 * تحديث سياسة
 */
public function update(Request $request, $id)
{
    $policy = PaymentPolicy::findOrFail($id);
    
    // ✅ أولاً: Validation مع إضافة is_default
    $rules = [
        'name_ar' => 'required|string',
        'name_en' => 'required|string',
        'policy_type' => 'required|in:full_payment,installment_plan,scholarship',
        'is_active' => 'boolean',
        'is_default' => 'nullable|boolean', // ✅ إضافة is_default
    ];
    
    if ($request->policy_type === 'full_payment') {
        $rules['initial_payment_percent'] = 'nullable|numeric';
    }
    
    if ($request->policy_type === 'installment_plan') {
        $rules['number_of_installments'] = 'required|integer';
        $rules['initial_payment_percent'] = 'nullable|numeric';
        $rules['initial_payment_percent_installment'] = 'nullable|numeric';
    }
    
    if ($request->policy_type === 'scholarship') {
        $rules['scholarship_percent'] = 'required|numeric';
        $rules['scholarship_program_id'] = 'nullable|exists:scholarship_programs,id';
    }
    
    $validated = $request->validate($rules);
    
    // ✅ ثانياً: التحقق من scholarship_percent
    if ($request->policy_type === 'scholarship' && $request->filled('scholarship_program_id')) {
        $program = \App\Models\ScholarshipProgram::find($request->scholarship_program_id);
        if ($program && $request->scholarship_percent > $program->max_discount_percent) {
            return back()->with('error', __('Discount percent (:percent) cannot exceed the maximum allowed for this program (:max%).', [
                'percent' => $request->scholarship_percent,
                'max' => $program->max_discount_percent
            ]))->withInput();
        }
    }

    DB::beginTransaction();
    
    try {
        // ✅ ثالثاً: منطق is_default - إلغاء الافتراضي عن السياسات الأخرى من نفس النوع (باستثناء الحالية)
        if ($request->boolean('is_default')) {
            PaymentPolicy::where('policy_type', $request->policy_type)
                ->where('id', '!=', $policy->id) // ✅ استثناء السياسة الحالية
                ->update(['is_default' => false]);
        }
        
        // معالجة initial_payment_percent
        $initialPaymentPercent = $request->initial_payment_percent;
        if ($request->policy_type === 'installment_plan' && $request->filled('initial_payment_percent_installment')) {
            $initialPaymentPercent = $request->initial_payment_percent_installment;
        }
        
        // ✅ رابعاً: تحديث البيانات مع إضافة is_default
        $policy->update([
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'policy_type' => $request->policy_type,
            'initial_payment_percent' => $initialPaymentPercent,
            'number_of_installments' => $request->policy_type === 'installment_plan' ? $request->number_of_installments : null,
            'scholarship_percent' => $request->policy_type === 'scholarship' ? $request->scholarship_percent : null,
            'scholarship_program_id' => $request->policy_type === 'scholarship' ? $request->scholarship_program_id : null,
            'is_active' => $request->boolean('is_active'),
            'is_default' => $request->boolean('is_default'), // ✅ إضافة is_default
        ]);

        DB::commit();
        Log::info('Payment policy updated', ['policy_id' => $id]);

        return redirect()->route('accounting.finance.payment-policies.index')
            ->with('success', __('Payment policy updated successfully!'));

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error updating payment policy', ['error' => $e->getMessage()]);
        return back()->with('error', $e->getMessage())->withInput();
    }
}
 public function show($id)
    {
        $policy = PaymentPolicy::with('scholarshipProgram')->findOrFail($id);
        return view('Admin.AdminControl.Accounting.Finance.PaymentPolicies.show', compact('policy'));
    }

    /**
     * عرض نموذج تعديل سياسة
     */
    public function edit($id)
    {
        $policy = PaymentPolicy::findOrFail($id);
        $scholarshipPrograms = ScholarshipProgram::active()->get();
        return view('Admin.AdminControl.Accounting.Finance.PaymentPolicies.edit', compact('policy', 'scholarshipPrograms'));
    }
 

    /**
     * تفعيل/إيقاف سياسة
     */
    public function toggleStatus($id)
    {
        $policy = PaymentPolicy::findOrFail($id);
        $policy->update(['is_active' => !$policy->is_active]);

        return back()->with('success', __('Policy status updated successfully!'));
    }

    /**
     * حذف سياسة
     */
    public function destroy($id)
    {
        $policy = PaymentPolicy::findOrFail($id);

        // التحقق من عدم استخدام السياسة في خطط مالية
        if ($policy->financialPlans()->count() > 0) {
            return back()->with('error', __('Cannot delete policy that is being used in financial plans.'));
        }

        $policy->delete();
        Log::info('Payment policy deleted', ['policy_id' => $id]);

        return redirect()->route('accounting.finance.payment-policies.index')
            ->with('success', __('Payment policy deleted successfully!'));
    }

    /**
     * الحصول على إحصائيات السياسات
     */
    private function getPolicyStats()
    {
        return [
            'total' => PaymentPolicy::count(),
            'active' => PaymentPolicy::where('is_active', true)->count(),
            'inactive' => PaymentPolicy::where('is_active', false)->count(),
            'full_payment' => PaymentPolicy::where('policy_type', 'full_payment')->count(),
            'installment_plan' => PaymentPolicy::where('policy_type', 'installment_plan')->count(),
            'scholarship' => PaymentPolicy::where('policy_type', 'scholarship')->count(),
        ];
    }
}