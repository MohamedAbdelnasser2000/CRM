<?php

namespace App\Http\Controllers\Admin\HR\Payroll;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\SalaryPayment;
use App\Models\Payslip;
  
use App\Models\SalaryBonus;
use App\Models\SalaryDeduction;
use App\Models\SalaryStructure;

class SalaryPaymentController extends Controller
{
    
    public function show(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_salary_payments')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewSalaryPayments'));
        }

        // ✅ جلب الدفع مع العلاقات المطلوبة
        $payment = SalaryPayment::with([
            'payslip.staff',
            'payslip.cycle',
            'payslip.salaryStructure',
            'payslip.payslipItems.reference',
            'processor'
        ])->findOrFail($id);

        // ✅ تعريف متغيرات الفترة من الدورة
        $cycle = $payment->payslip->cycle;
        $startDate = $cycle?->start_date ?? now()->startOfMonth();
        $endDate = $cycle?->end_date ?? now()->endOfMonth();
        $staffId = $payment->payslip->staff_id;
        $payslipId = $payment->payslip->id;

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
                'approver' => $payment->processor,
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
            ->map(function ($deduction) use ($startDate, $endDate, $payment) {
                
                // 🔹 تهيئة متغيرات القسط
                $deduction->installment_paid = false;
                $deduction->installment_paid_amount = 0;
                $deduction->installment_paid_date = null;
                $deduction->current_installment = null;
                $deduction->amount_this_period = 0;
                
                // 🔹 الحالة 1: البحث عن قسط مدفوع فعلياً ضمن فترة الدورة (الأهم ✅)
                if ($deduction->is_installment && $deduction->installments->isNotEmpty()) {
                    
                    // ✅ أولاً: البحث عن قسط مدفوع (status = paid) ضمن الفترة
                    $paidInstallment = $deduction->installments
                        ->whereIn('status', ['paid', 'completed'])
                        ->whereBetween('due_date', [$startDate, $endDate])
                        ->sortByDesc('paid_date') // الأحدث أولاً
                        ->first();
                    
                    if ($paidInstallment) {
                        // ✅ تم العثور على قسط مدفوع في هذه الفترة
                        $deduction->installment_paid = true;
                        $deduction->installment_paid_amount = $paidInstallment->amount;
                        $deduction->installment_paid_date = $paidInstallment->paid_date ?? $payment->payment_date;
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
                            // قسط مستحق لكن لم يُدفع بعد
                            $deduction->amount_this_period = $pendingInstallment->amount ?? 0;
                            $deduction->current_installment = $pendingInstallment;
                            $deduction->display_type = 'installment_pending';
                        } else {
                            // لا يوجد قسط مستحق في هذه الفترة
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
                
                // 🔹 التحقق الإضافي: هل يوجد هذا الخصم في بنود القسيمة؟ (للتأكد)
                $payslipDeductionItem = $payment->payslip->payslipItems()
                    ->where('type', 'deduction')
                    ->where(function($q) {
                        $q->where('reference_type', 'App\\Models\\SalaryDeduction')
                        ->orWhere('reference_type', 'App\Models\SalaryDeduction');
                    })
                    ->where('reference_id', $deduction->id)
                    ->first();
                
                if ($payslipDeductionItem && !$deduction->installment_paid) {
                    // إذا وجد في بنود القسيمة ولم نعتبره مدفوعاً بعد
                    $deduction->installment_paid = true;
                    $deduction->installment_paid_amount = $payslipDeductionItem->amount;
                    $deduction->installment_paid_date = $payment->payment_date;
                    // تحديث المبلغ إذا كان مختلفاً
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
        // ✅ 4️⃣ جلب بنود قسيمة الراتب
        // ============================================
        $payslipItems = $payment->payslip->payslipItems()
            ->with(['reference'])
            ->get()
            ->groupBy('type');

        // ============================================
        // ✅ 5️⃣ الحسابات النهائية
        // ============================================
        $totalAllowances = ($salaryStructure?->housing_allowance ?? 0) + 
                        ($salaryStructure?->transport_allowance ?? 0) + 
                        ($salaryStructure?->other_allowances ?? 0);

        // ✅ Debug Logging (للتطوير - يمكن إزالته في الإنتاج)
        if (app()->environment('local')) {
            \Log::info('Payment Show Debug - Installments', [
                'payment_id' => $payment->id,
                'payslip_id' => $payslipId,
                'staff_id' => $staffId,
                'cycle_period' => [$startDate, $endDate],
                'deductions_count' => $deductions->count(),
                'total_deductions_period' => $totalDeductionsThisPeriod,
                'total_installments_paid' => $totalInstallmentsPaid,
                'paid_installments_details' => $deductions->filter(fn($d) => $d->installment_paid)->map(fn($d) => [
                    'title' => $d->title,
                    'deduction_id' => $d->id,
                    'paid_amount' => $d->installment_paid_amount,
                    'paid_date' => $d->installment_paid_date,
                    'display_type' => $d->display_type,
                    'installments_in_db' => $d->installments->map(fn($inst) => [
                        'id' => $inst->id,
                        'amount' => $inst->amount,
                        'due_date' => $inst->due_date,
                        'status' => $inst->status,
                        'paid_date' => $inst->paid_date,
                    ]),
                ]),
            ]);
        }

        // ✅ إرجاع الـ View مع جميع المتغيرات
        return view('Admin.AdminControl.HR.Payroll.Payments.show', compact(
            'payment',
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
    public function index(Request $request)
    {

        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_salary_payments')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewSalaryPayments'));
        }
        $query = SalaryPayment::with(['payslip.staff', 'processor'])->latest();

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        $payments = $query->paginate(20);
        $approvedPayslips = \App\Models\Payslip::with(['staff', 'cycle'])
            ->where('status', 'approved')
            ->whereDoesntHave('payment')
            ->orderBy('net_salary', 'desc')
            ->get();

        return view('Admin.AdminControl.HR.Payroll.Payments.index', compact('payments', 'approvedPayslips'));
    } 
    public function store(Request $request)
{
    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('create_salary_payments')) {
        abort(403, __('HR.YouDoNotHavePermissionToViewSalaryPayments'));
    }

    // ✅ إزالة paid_amount من التحقق (لأننا نحسبه من السيستم)
    $validated = $request->validate([
        'payslip_id' => ['required', 'exists:payslips,id'],
        'payment_method' => ['required', 'in:bank_transfer,cash,cheque,wallet,other'],
        'reference_number' => ['nullable', 'string', 'max:255'],
        'bank_name' => ['nullable', 'string', 'max:255'],
        'account_number' => ['nullable', 'string', 'max:255'],
        'payment_date' => ['required', 'date', 'before_or_equal:today'],
        'notes' => ['nullable', 'string', 'max:1000'],
    ]);

    DB::transaction(function () use ($validated, $user) {
        $payslip = Payslip::findOrFail($validated['payslip_id']);

        // 🚫 التأكد أن القسيمة معتمدة وقابلة للدفع
        if ($payslip->status !== 'approved') {
            abort(403, __('HR.CannotPayUnapprovedPayslip'));
        }

        // 🚫 منع الدفع لو بالفعل مدفوع
        if ($payslip->payment) {
            abort(403, __('HR.PayslipAlreadyPaid'));
        }

        // ✅ القيمة الحقيقية من السيستم (ليس من الـ Request)
        $paidAmount = $payslip->net_salary;

        // إنشاء سجل الدفع
        SalaryPayment::create([
            'payslip_id' => $payslip->id,
            'paid_amount' => $paidAmount, // 👈 من الـ Model مش من الـ Request
            'payment_method' => $validated['payment_method'],
            'reference_number' => $validated['reference_number'] ?? null,
            'bank_name' => $validated['bank_name'] ?? null,
            'account_number' => $validated['account_number'] ?? null,
            'payment_date' => $validated['payment_date'],
            'notes' => $validated['notes'] ?? null,
            'processed_by' => $user->uuid,
        ]);

        // تحديث حالة القسيمة
        $payslip->update(['status' => 'paid']);
    });

    return redirect()
        ->route('HR.manager.payroll.payments.index')
        ->with('success', __('HR.PaymentRecordedSuccessfully'));
}
}