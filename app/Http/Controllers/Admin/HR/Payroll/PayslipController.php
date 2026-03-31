<?php

namespace App\Http\Controllers\Admin\HR\Payroll;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Payslip;
use App\Models\PayrollCycle;
use App\Models\SalaryBonus;
use App\Models\SalaryDeduction;
use App\Models\SalaryStructure;


use App\Models\Staff;
use Barryvdh\DomPDF\Facade\Pdf;

class PayslipController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_payslips')) {
            abort(403, __('HR.YouDoNotHavePermissionToGeneratePayslips'));
        }

        $query = Payslip::with(['staff', 'cycle', 'structure'])->latest();

        // ❌ حذف فلترة الموظف
        // if ($request->filled('staff_id')) {
        //     $query->where('staff_id', $request->staff_id);
        // }

        // ✅ فلترة بالـ cycle فقط
        if ($request->filled('cycle_id')) {
            $query->where('payroll_cycle_id', $request->cycle_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payslips = $query->paginate(20);

        // ممكن تشيل staff لو مش محتاجه في الفيو
        $cycles = PayrollCycle::orderBy('start_date', 'desc')->get();

        return view('Admin.AdminControl.HR.Payroll.Payslips.index', compact('payslips', 'cycles'));
    }

    public function show(string $id)
{
    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('view_payslips')) {
        abort(403, __('HR.YouDoNotHavePermissionToViewPayslips'));
    }

    // ✅ جلب القسيمة مع العلاقات الأساسية
    $payslip = Payslip::with([
        'staff', 
        'cycle', 
        'structure', 
        'approver', 
        'payslipItems.reference',
        'payment'
    ])->findOrFail($id);

    // ✅ تعريف متغيرات الفترة من الدورة
    $cycle = $payslip->cycle;
    $startDate = $cycle?->start_date ?? now()->startOfMonth();
    $endDate = $cycle?->end_date ?? now()->endOfMonth();
    $staffId = $payslip->staff_id;
    $payslipId = $payslip->id;

    // ============================================
    // ✅ 1️⃣ جلب المكافآت (Bonuses) - طريقة شاملة
    // ============================================
    $bonuses = SalaryBonus::with(['approver', 'creator', 'payslipItems'])
        ->where('staff_id', $staffId)
        ->whereIn('status', ['approved', 'paid'])
        ->where(function($query) use ($startDate, $endDate, $payslipId) {
            $query->whereBetween('bonus_date', [$startDate, $endDate])
                ->orWhereNull('bonus_date')
                ->orWhereHas('payslipItems', function($q) use ($payslipId) {
                    $q->where('payslip_id', $payslipId);
                });
        })
        ->get()
        ->map(fn($b) => tap($b, function($bonus) {
            $bonus->source = 'linked';
        }));

    // ✅ جلب بنود المكافآت المباشرة من القسيمة (بدون مرجع خارجي)
    $directBonusItems = \App\Models\PayslipItem::where('payslip_id', $payslipId)
        ->where('type', 'bonus')
        ->where(function($q) {
            $q->whereNull('reference_id')
                ->orWhere('reference_type', '!=', 'App\\Models\\SalaryBonus')
                ->orWhere('reference_type', '!=', 'App\Models\SalaryBonus');
        })
        ->get();

    // ✅ دمج المكافآت المباشرة مع المرتبطة
    foreach($directBonusItems as $item) {
        $bonuses->push((object)[
            'id' => 'direct_'.$item->id,
            'title' => $item->description ?? __('HR.PayslipBonus'),
            'amount' => $item->amount,
            'bonus_date' => $startDate,
            'type_label' => __('HR.Bonus'),
            'status_label' => __('HR.Paid'),
            'approver' => $payslip->approver,
            'source' => 'direct',
            'payslip_item_id' => $item->id,
        ]);
    }

    // ✅ حساب إجمالي المكافآت
    $totalBonuses = $bonuses->sum('amount');

    // ============================================
    // ✅ 2️⃣ جلب الخصومات مع تتبع الأقساط المدفوعة (الحل الرئيسي)
    // ============================================
    $deductions = SalaryDeduction::with(['approver', 'creator', 'installments'])
        ->where('staff_id', $staffId)
        ->whereIn('status', ['active', 'completed', 'pending'])
        ->where(function($query) use ($startDate, $endDate, $payslipId) {
            $query->whereBetween('created_at', [$startDate, $endDate])
                ->orWhereBetween('start_date', [$startDate, $endDate])
                ->orWhereHas('payslipItems', function($q) use ($payslipId) {
                    $q->where('payslip_id', $payslipId);
                });
        })
        ->get()
        ->map(function ($deduction) use ($startDate, $endDate, $payslip) {
            // 🔹 تهيئة متغيرات القسط
            $deduction->installment_paid = false;
            $deduction->installment_paid_amount = 0;
            $deduction->installment_paid_date = null;
            $deduction->current_installment = null;
            $deduction->amount_this_period = 0;

            // 🔹 الحالة 1: البحث عن قسط مدفوع فعلياً ضمن فترة الدورة
            if ($deduction->is_installment && $deduction->installments->isNotEmpty()) {
                // ✅ أولاً: البحث عن قسط مدفوع (status = paid) ضمن الفترة
                $paidInstallment = $deduction->installments
                    ->whereIn('status', ['paid', 'completed'])
                    ->whereBetween('due_date', [$startDate, $endDate])
                    ->sortByDesc('paid_date')
                    ->first();
                
                if ($paidInstallment) {
                    $deduction->installment_paid = true;
                    $deduction->installment_paid_amount = $paidInstallment->amount;
                    $deduction->installment_paid_date = $paidInstallment->paid_date ?? $payslip->payment?->payment_date;
                    $deduction->amount_this_period = $paidInstallment->amount;
                    $deduction->current_installment = $paidInstallment;
                    $deduction->display_type = 'installment_paid';
                }
                // ✅ ثانياً: البحث عن قسط معلق (لم يُدفع بعد) ضمن الفترة
                else {
                    $pendingInstallment = $deduction->installments
                        ->where('status', 'pending')
                        ->whereBetween('due_date', [$startDate, $endDate])
                        ->sortBy('due_date')
                        ->first();
                    
                    if ($pendingInstallment) {
                        $deduction->amount_this_period = $pendingInstallment->amount ?? 0;
                        $deduction->current_installment = $pendingInstallment;
                        $deduction->display_type = 'installment_pending';
                    } else {
                        $deduction->amount_this_period = 0;
                        $deduction->display_type = 'installment_no_due';
                    }
                }
            }
            // 🔹 الحالة 2: خصم لمرة واحدة (ليس مقسطاً)
            else {
                $deduction->amount_this_period = $deduction->total_amount ?? 0;
                $deduction->display_type = 'one_time';
            }

            // 🔹 التحقق الإضافي: هل يوجد هذا الخصم في بنود القسيمة؟
            $payslipDeductionItem = $payslip->payslipItems()
                ->where('type', 'deduction')
                ->where(function($q) {
                    $q->where('reference_type', 'App\\Models\\SalaryDeduction')
                        ->orWhere('reference_type', 'App\Models\SalaryDeduction');
                })
                ->where('reference_id', $deduction->id)
                ->first();
            
            if ($payslipDeductionItem && !$deduction->installment_paid) {
                $deduction->installment_paid = true;
                $deduction->installment_paid_amount = $payslipDeductionItem->amount;
                $deduction->installment_paid_date = $payslip->payment?->payment_date;
                if ($deduction->display_type !== 'one_time') {
                    $deduction->amount_this_period = $payslipDeductionItem->amount;
                }
            }

            // 🔹 حساب نسبة الإنجاز
            $deduction->progress_percentage = $deduction->total_amount > 0
                ? round(($deduction->deducted_amount / $deduction->total_amount) * 100, 1)
                : 0;
            
            $deduction->is_within_period = $deduction->created_at >= $startDate && $deduction->created_at <= $endDate;
            $deduction->source = 'deduction_model';
            
            return $deduction;
        });

    // ✅ حساب إجمالي المبالغ المخصومة فعلياً في هذه الفترة
    $totalDeductionsThisPeriod = $deductions->sum('amount_this_period');
    
    // ✅ حساب إجمالي الأقساط التي تم سدادها في هذا الدفع تحديداً
    $totalInstallmentsPaid = $deductions->filter(fn($d) => $d->installment_paid)->sum('installment_paid_amount');

    // ============================================
    // ✅ 3️⃣ جلب الهيكل الراتبي النشط
    // ============================================
    $salaryStructure = SalaryStructure::with(['creator', 'updater'])
        ->where('staff_id', $staffId)
        ->where('is_active', true)
        ->latest()
        ->first();

    // ============================================
    // ✅ 4️⃣ جلب بنود قسيمة الراتب (مجمعة حسب النوع)
    // ============================================
    $payslipItems = $payslip->payslipItems()
        ->with(['reference'])
        ->get()
        ->groupBy('type');

    // ============================================
    // ✅ 5️⃣ الحسابات النهائية للعرض
    // ============================================
    $totalAllowances = ($salaryStructure?->housing_allowance ?? 0) +
                       ($salaryStructure?->transport_allowance ?? 0) +
                       ($salaryStructure?->other_allowances ?? 0);

    // ✅ إرجاع الـ View مع جميع المتغيرات المطلوبة
    return view('Admin.AdminControl.HR.Payroll.Payslips.show', compact(
        'payslip',
        'bonuses',
        'deductions',
        'salaryStructure',
        'payslipItems',
        'totalBonuses',
        'totalDeductionsThisPeriod',
        'totalInstallmentsPaid',
        'totalAllowances',
        'startDate',
        'endDate'
    ));
}

    public function edit(string $id)
    {

    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('view_payslips')) {
        abort(403, __('HR.YouDoNotHavePermissionToGeneratePayslips'));
    }
        $payslip = Payslip::findOrFail($id);

        if (!in_array($payslip->status, ['draft', 'approved'])) {
            abort(403, __('HR.CannotEditPaidPayslip'));
        }

        return view('Admin.AdminControl.HR.Payroll.Payslips.edit', compact('payslip'));
    }

    public function update(Request $request, string $id)
    {

    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('view_payslips')) {
        abort(403, __('HR.YouDoNotHavePermissionToGeneratePayslips'));
    }
        $payslip = Payslip::findOrFail($id);

        if (!in_array($payslip->status, ['draft', 'approved'])) {
            abort(403, __('HR.CannotEditPaidPayslip'));
        }

        $validated = $request->validate([
            'gross_salary' => ['nullable', 'numeric', 'min:0'],
            'total_allowances' => ['nullable', 'numeric', 'min:0'],
            'total_deductions' => ['nullable', 'numeric', 'min:0'],
            'total_bonuses' => ['nullable', 'numeric', 'min:0'],
            'net_salary' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $payslip->update($validated);

        return redirect()
            ->route('HR.manager.payroll.payslips.show', $payslip)
            ->with('success', __('HR.PayslipUpdatedSuccessfully'));
    }
public function approveCycle(string $cycleId)
{
    $user = Auth::guard('admin')->user();

    if (!$user || !$user->hasPermission('approve_payslip')) {
        abort(403, __('HR.YouDoNotHavePermissionToApprovePayslips'));
    }

    $cycle = PayrollCycle::with('payslips')->findOrFail($cycleId);

    DB::transaction(function () use ($cycle, $user) {

        // تحديث كل payslips اللي حالتها draft فقط
        $cycle->payslips()
            ->where('status', 'draft')
            ->update([
                'status' => 'approved',
                'approved_by' => $user->uuid,
                'approved_at' => now(),
            ]);

    });

    return back()->with('success', __('HR.AllPayslipsApprovedSuccessfully'));
}
    // في PayslipController.php

public function generateForCycle(string $cycleId)
{
    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('generate_payslips')) {
        abort(403, __('HR.YouDoNotHavePermissionToGeneratePayslips'));
    }

    $cycle = PayrollCycle::findOrFail($cycleId);

    if ($cycle->status !== 'draft') {
        return back()->with('error', __('HR.CannotGeneratePayslipsForProcessedCycle'));
    }

    try {
        $generator = new \App\Services\Payroll\PayslipGenerator();
        $result = $generator->generateForCycle($cycle);

        // تحديث حالة الدورة
        $cycle->update(['status' => 'processing']);

        return back()->with('success', __(
            'HR.PayslipsGeneratedSuccessfully', 
            ['count' => $result['generated'], 'total' => $result['total']]
        ));

    } catch (\Exception $e) {
        \Log::error('Payslip generation failed: ' . $e->getMessage());
        return back()->with('error', __('HR.PayslipGenerationFailed') . ': ' . $e->getMessage());
    }
}
}