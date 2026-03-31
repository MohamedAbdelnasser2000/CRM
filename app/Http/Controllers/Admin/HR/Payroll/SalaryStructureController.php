<?php

namespace App\Http\Controllers\Admin\HR\Payroll;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\SalaryStructure;
use App\Models\Staff;

class SalaryStructureController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_salary_structures')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $query = SalaryStructure::with(['staff', 'creator', 'updater'])->latest();

        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active === 'active');
        }

        if ($request->filled('payment_frequency')) {
            $query->where('payment_frequency', $request->payment_frequency);
        }

        $structures = $query->paginate(20);
        $staff = Staff::active()->orderBy('first_name')->get();

        return view('Admin.AdminControl.HR.Payroll.Structures.index', compact('structures', 'staff'));
    }

    public function create()
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('create_salary_structures')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $staff = Staff::active()->orderBy('first_name')->get();
        return view('Admin.AdminControl.HR.Payroll.Structures.create', compact('staff'));
    }

    public function store(Request $request)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('create_salary_structures')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
        
        $validated = $request->validate([
            'staff_id' => ['required', 'unique:salary_structures,staff_id', 'exists:staff,id'],
            'payment_frequency' => ['required', 'in:monthly,weekly,daily,hourly'],
            'basic_salary' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'expected_days_per_period' => ['nullable', 'integer', 'min:1', 'max:31'],
            'housing_allowance' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'transport_allowance' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'other_allowances' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'fixed_deductions' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $user = Auth::guard('admin')->user();

            // تحديد القيمة الافتراضية لـ expected_days_per_period حسب التردد
            $defaultDays = match($validated['payment_frequency']) {
                'weekly' => 6,
                'daily' => 1,
                'hourly' => 8,
                default => 30,
            };

            SalaryStructure::create([
                'staff_id' => $validated['staff_id'],
                'payment_frequency' => $validated['payment_frequency'],
                'basic_salary' => $validated['basic_salary'],
                'hourly_rate' => $validated['hourly_rate'] ?? null,
                'expected_days_per_period' => $validated['expected_days_per_period'] ?? $defaultDays,
                'housing_allowance' => $validated['housing_allowance'] ?? 0,
                'transport_allowance' => $validated['transport_allowance'] ?? 0,
                'other_allowances' => $validated['other_allowances'] ?? 0,
                'fixed_deductions' => $validated['fixed_deductions'] ?? 0,
                'notes' => $validated['notes'] ?? null,
                'is_active' => $request->filled('is_active'),
                'created_by' => $user?->uuid,
                'updated_by' => $user?->uuid,
            ]);
        });

        return redirect()
            ->route('HR.manager.payroll.structures.index')
            ->with('success', __('HR.SalaryStructureCreatedSuccessfully'));
    }

    public function show(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_salary_structures')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $structure = SalaryStructure::with(['staff', 'creator', 'updater', 'payslips'])->findOrFail($id);
        return view('Admin.AdminControl.HR.Payroll.Structures.show', compact('structure'));
    }

    public function edit(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_salary_structures')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $structure = SalaryStructure::findOrFail($id);
        $staff = Staff::active()->orderBy('first_name')->get();
        return view('Admin.AdminControl.HR.Payroll.Structures.edit', compact('structure', 'staff'));
    }

    public function update(Request $request, string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_salary_structures')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $structure = SalaryStructure::findOrFail($id);

        $validated = $request->validate([
            'payment_frequency' => ['required', 'in:monthly,weekly,daily,hourly'],
            'basic_salary' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'expected_days_per_period' => ['nullable', 'integer', 'min:1', 'max:31'],
            'housing_allowance' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'transport_allowance' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'other_allowances' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'fixed_deductions' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user = Auth::guard('admin')->user();

        // تحديد القيمة الافتراضية لـ expected_days_per_period حسب التردد
        $defaultDays = match($validated['payment_frequency']) {
            'weekly' => 6,
            'daily' => 1,
            'hourly' => 8,
            default => 30,
        };

        $structure->update([
            'payment_frequency' => $validated['payment_frequency'],
            'basic_salary' => $validated['basic_salary'],
            'hourly_rate' => $validated['hourly_rate'] ?? null,
            'expected_days_per_period' => $validated['expected_days_per_period'] ?? $defaultDays,
            'housing_allowance' => $validated['housing_allowance'] ?? 0,
            'transport_allowance' => $validated['transport_allowance'] ?? 0,
            'other_allowances' => $validated['other_allowances'] ?? 0,
            'fixed_deductions' => $validated['fixed_deductions'] ?? 0,
            'notes' => $validated['notes'] ?? null,
            'is_active' => $request->filled('is_active'),
            'updated_by' => $user?->uuid,
        ]);

        return redirect()
            ->route('HR.manager.payroll.structures.index')
            ->with('success', __('HR.SalaryStructureUpdatedSuccessfully'));
    }

    public function destroy(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('delete_salary_structures')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $structure = SalaryStructure::findOrFail($id);

        // 🚫 منع الحذف إذا كان مرتبط بقسائم راتب
        if ($structure->payslips()->exists()) {
            $structure->update(['is_active' => false]);
            return redirect()
                ->route('HR.manager.payroll.structures.index')
                ->with('success', __('HR.SalaryStructureDeactivatedSuccessfully'));
        }

        $structure->delete();

        return redirect()
            ->route('HR.manager.payroll.structures.index')
            ->with('success', __('HR.SalaryStructureDeletedSuccessfully'));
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