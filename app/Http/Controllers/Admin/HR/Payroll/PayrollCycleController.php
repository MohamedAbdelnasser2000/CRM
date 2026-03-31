<?php

namespace App\Http\Controllers\Admin\HR\Payroll;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PayrollCycle;

class PayrollCycleController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $query = PayrollCycle::with('creator')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('year')) {
            $query->whereYear('start_date', $request->year);
        }

        $cycles = $query->paginate(20);

        return view('Admin.AdminControl.HR.Payroll.Cycles.index', compact('cycles'));
    }

    public function create()
    {

        $user = Auth::guard('admin')->user();
        
        if (!$user) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
                return view('Admin.AdminControl.HR.Payroll.Cycles.create');
    }

    public function store(Request $request)
    {

        $user = Auth::guard('admin')->user();
        
        if (!$user) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'period_type' => ['required', 'in:monthly,weekly,bi-weekly'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'payment_due_date' => ['nullable', 'date', 'after:end_date'],
        ], [
            'end_date.after' => __('HR.CycleEndDateMustBeAfterStartDate'),
        ]);

        PayrollCycle::create([
            ...$validated,
            'status' => 'draft',
            'created_by' => Auth::guard('admin')->user()->uuid,
        ]);

        return redirect()
            ->route('HR.manager.payroll.cycles.index')
            ->with('success', __('HR.PayrollCycleCreatedSuccessfully'));
    }

    public function show(string $id)
{
    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('view_payroll_cycles')) {
        abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
    }        
    
    $cycle = PayrollCycle::with([
        'creator',
        'payslips' => function ($q) { 
            $q->with(['staff', 'structure'])  // ✅ إضافة العلاقة مع structure
              ->orderBy('net_salary', 'desc'); // ✅ ترتيب حسب صافي الراتب
        }
    ])->findOrFail($id);

    // ✅ حساب الإحصائيات للدورة
    $stats = [
        'total_employees' => $cycle->payslips->count(),
        'total_gross' => $cycle->payslips->sum('gross_salary'),
        'total_deductions' => $cycle->payslips->sum('total_deductions'),
        'total_net' => $cycle->payslips->sum('net_salary'),
        'paid_count' => $cycle->payslips->where('status', 'paid')->count(),
        'draft_count' => $cycle->payslips->where('status', 'draft')->count(),
    ];

    return view('Admin.AdminControl.HR.Payroll.Cycles.show', compact('cycle', 'stats'));
}

    public function edit(string $id)
    {

        $user = Auth::guard('admin')->user();
        
        if (!$user) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }        
        $cycle = PayrollCycle::findOrFail($id);
        
        // فقط الـ draft يمكن تعديلها
        if ($cycle->status !== 'draft') {
            abort(403, __('HR.CannotEditProcessedCycle'));
        }
        
        return view('Admin.AdminControl.HR.Payroll.Cycles.edit', compact('cycle'));
    }

    public function update(Request $request, string $id)
    {

        $user = Auth::guard('admin')->user();
        
        if (!$user) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
        $cycle = PayrollCycle::findOrFail($id);

        if ($cycle->status !== 'draft') {
            abort(403, __('HR.CannotEditProcessedCycle'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'period_type' => ['required', 'in:monthly,weekly,bi-weekly'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'payment_due_date' => ['nullable', 'date', 'after:end_date'],
        ]);

        $cycle->update($validated);

        return redirect()
            ->route('HR.manager.payroll.cycles.index')
            ->with('success', __('HR.PayrollCycleUpdatedSuccessfully'));
    }

    public function destroy(string $id)
    {

        $user = Auth::guard('admin')->user();
        
        if (!$user) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
        $cycle = PayrollCycle::findOrFail($id);

        if (!in_array($cycle->status, ['draft'])) {
            abort(403, __('HR.CannotDeleteProcessedCycle'));
        }

        $cycle->delete();

        return redirect()
            ->route('HR.manager.payroll.cycles.index')
            ->with('success', __('HR.PayrollCycleDeletedSuccessfully'));
    }

    /**
     * توليد قسائم الرواتب لجميع الموظفين في الدورة
     */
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
        
        // التحقق من وجود خطأ فادح
        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }
        
        // ✅ معالجة التحذيرات (الراتب غير كافي)
        if (!empty($result['warnings'])) {
            // إعادة الحالة إلى draft لأن التوليد لم يكتمل بالكامل
            $cycle->update(['status' => 'draft']);
            
            // بناء رسالة التحذير
            $warningMessages = collect($result['warnings'])->map(function($w) {
                return "• {$w['staff_name']}: {$w['message']}";
            })->implode("\n");
            
            return back()->with('warning', 
                __('HR.PayslipGenerationSkippedInsufficientSalary') . "\n\n" . $warningMessages
            );
        }
        
        // إذا لم يُولد أي قسيمة
        if ($result['generated'] === 0) {
            $cycle->update(['status' => 'draft']);
            return back()->with('error', __(
                'HR.NoPayslipsGenerated',
                ['reason' => 'لا توجد هياكل رواتب نشطة أو لا توجد سجلات حضور في هذه الفترة']
            ));
        }
        
        // تحديث حالة الدورة بناءً على النتائج
        if ($result['failed'] > 0) {
            $cycle->update(['status' => 'processing']);
            return back()->with('warning', __(
                'HR.PayslipsGeneratedWithErrors',
                ['count' => $result['generated'], 'total' => $result['total'], 'failed' => $result['failed']]
            ));
        } else {
            $cycle->update(['status' => 'completed']);
            return back()->with('success', __(
                'HR.PayslipsGeneratedSuccessfully',
                ['count' => $result['generated'], 'total' => $result['total']]
            ));
        }
        
    } catch (\Exception $e) {
        $cycle->update(['status' => 'draft']);
        \Log::error('Payslip generation failed: ' . $e->getMessage());
        return back()->with('error', __('HR.PayslipGenerationFailed') . ': ' . $e->getMessage());
    }
}
}