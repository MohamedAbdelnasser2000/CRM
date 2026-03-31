<?php

namespace App\Http\Controllers\Admin\HR\Payroll;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\SalaryDeduction;
use App\Models\Staff;

class SalaryDeductionController extends Controller
{
    public function index(Request $request)
    {

    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('view_salary_deductions')) {
        abort(403, __('HR.YouDoNotHavePermissionToGeneratePayslips'));
    }
        $query = SalaryDeduction::with(['staff', 'approver', 'creator'])->latest();

        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $deductions = $query->paginate(20);
        $staff = Staff::active()->orderBy('first_name')->get();

        return view('Admin.AdminControl.HR.Payroll.Deductions.index', compact('deductions', 'staff'));
    }

    public function create()
    {

    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('view_salary_deductions')) {
        abort(403, __('HR.YouDoNotHavePermissionToGeneratePayslips'));
    }
            $staff = Staff::active()->orderBy('first_name')->get();
        return view('Admin.AdminControl.HR.Payroll.Deductions.create', compact('staff'));
    }
public function store(Request $request)
{
    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('create_salary_deductions')) {
        abort(403, __('HR.YouDoNotHavePermissionToGeneratePayslips'));
    }
    
    $validated = $request->validate([
        'staff_id' => ['required', 'exists:staff,id'],
        'title' => ['required', 'string', 'max:255'],
        'type' => ['required', 'in:loan,absence,late_arrival,penalty,advance,other'],
        'total_amount' => ['required', 'numeric', 'min:0.01', 'max:999999999.99'],
        'is_installment' => ['nullable', 'boolean'],
        'installments_count' => ['nullable', 'integer', 'min:1', 'max:120'],
        'installment_value' => ['nullable', 'numeric', 'min:0.01'],
        'start_date' => ['nullable', 'date'],
        'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        'reason' => ['required', 'string', 'max:1000'],
    ]);

    DB::transaction(function () use ($validated, $request) {
        $user = Auth::guard('admin')->user();
        $isInstallment = $request->filled('is_installment');
        
        // ✅ 1️⃣ إنشاء الخصم الرئيسي
        $deduction = SalaryDeduction::create([
            ...$validated,
            'deducted_amount' => 0,
            'remaining_amount' => $validated['total_amount'],
            'is_installment' => $isInstallment,
            'installment_value' => $isInstallment ? ($validated['installment_value'] ?? ($validated['total_amount'] / ($validated['installments_count'] ?? 1))) : null,
            'status' => 'active',
            'created_by' => $user?->uuid,
        ]);

        // ✅ 2️⃣ إنشاء سجلات الأقساط تلقائياً (لو النظام مقسط)
        if ($isInstallment && $validated['installments_count'] > 0) {
            $this->createInstallmentRecords($deduction, $validated);
        }
    });

    return redirect()
        ->route('HR.manager.payroll.deductions.index')
        ->with('success', __('HR.DeductionCreatedSuccessfully'));
}

/**
 * ✅ دالة مساعدة لإنشاء سجلات الأقساط
 */
private function createInstallmentRecords(SalaryDeduction $deduction, array $validated): void
{
    $count = $validated['installments_count'] ?? 1;
    $value = $validated['installment_value'] ?? ($validated['total_amount'] / $count);
    $startDate = $validated['start_date'] ? \Carbon\Carbon::parse($validated['start_date']) : now();
    
    for ($i = 1; $i <= $count; $i++) {
        \App\Models\SalaryDeductionInstallment::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'deduction_id' => $deduction->id,
            'installment_number' => $i,
            'amount' => $value,
            'due_date' => $startDate->copy()->addMonths($i - 1)->format('Y-m-d'),
            'paid_date' => null,
            'status' => 'pending',
            'notes' => "القسط رقم {$i} من {$count}",
        ]);
    }
}

    public function edit(string $id)
    {

    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('view_salary_deductions')) {
        abort(403, __('HR.YouDoNotHavePermissionToGeneratePayslips'));
    }        $deduction = SalaryDeduction::with('staff')->findOrFail($id);
        
        if ($deduction->status !== 'active') {
            abort(403, __('HR.CannotEditCompletedDeduction'));
        }
        
        $staff = Staff::active()->orderBy('first_name')->get();
        return view('Admin.AdminControl.HR.Payroll.Deductions.edit', compact('deduction', 'staff'));
    }

    public function update(Request $request, string $id)
    {

    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('view_salary_deductions')) {
        abort(403, __('HR.YouDoNotHavePermissionToGeneratePayslips'));
    }
        $deduction = SalaryDeduction::findOrFail($id);

        if ($deduction->status !== 'active') {
            abort(403, __('HR.CannotEditCompletedDeduction'));
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:loan,absence,late_arrival,penalty,advance,other'],
            'total_amount' => ['required', 'numeric', 'min:0.01', 'max:999999999.99'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $deduction->update($validated);

        return redirect()
            ->route('HR.manager.payroll.deductions.index')
            ->with('success', __('HR.DeductionUpdatedSuccessfully'));
    }

    public function destroy(string $id)
    {

    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('view_salary_deductions')) {
        abort(403, __('HR.YouDoNotHavePermissionToGeneratePayslips'));
    }
        $deduction = SalaryDeduction::findOrFail($id);

        if ($deduction->status !== 'active') {
            abort(403, __('HR.CannotDeleteCompletedDeduction'));
        }

        $deduction->delete();

        return redirect()
            ->route('HR.manager.payroll.deductions.index')
            ->with('success', __('HR.DeductionDeletedSuccessfully'));
    }
    public function show(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_salary_deductions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewSalaryDeductions'));
        }
        
        $deduction = SalaryDeduction::with([
            'staff',
            'approver',
            'creator',
            'installments' // لو عندك جدول للأقساط
        ])->findOrFail($id);

        return view('Admin.AdminControl.HR.Payroll.Deductions.show', compact('deduction'));
    }
}