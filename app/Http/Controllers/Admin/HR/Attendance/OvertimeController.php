<?php

namespace App\Http\Controllers\Admin\HR\Attendance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\OvertimeRecord;
use App\Models\Staff;
use App\Models\Admin;

class OvertimeController extends Controller
{
    public function index(Request $request)
    {
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_overtime')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $query = OvertimeRecord::with(['staff', 'approver'])->latest();

        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('overtime_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('overtime_date', '<=', $request->date_to);
        }

        $overtime = $query->paginate(20);
        $staff = Staff::active()->orderBy('first_name')->get();

        return view('Admin.AdminControl.HR.MasterData.Attendance.Overtime.index', compact('overtime', 'staff'));
    }

    public function create()
    {
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_overtime')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
        $staff = Staff::active()->orderBy('first_name')->get();
        return view('Admin.AdminControl.HR.MasterData.Attendance.Overtime.create', compact('staff'));
    }

    public function store(Request $request)
    {
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_overtime')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
        $validated = $request->validate([
            'staff_id' => ['required', 'exists:staff,id'],
            'overtime_date' => ['required', 'date', 'before_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        // حساب عدد الساعات تلقائياً
        $start = \Carbon\Carbon::parse($validated['start_time']);
        $end = \Carbon\Carbon::parse($validated['end_time']);
        $hours = round($start->diffInRealMinutes($end) / 60, 2);

        DB::transaction(function () use ($validated, $hours) {
            OvertimeRecord::create([
                'staff_id' => $validated['staff_id'],
                'overtime_date' => $validated['overtime_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'hours' => $hours,
                'reason' => $validated['reason'],
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('HR.manager.overtime.index')
            ->with('success', __('HR.OvertimeSubmittedSuccessfully'));
    }

    public function edit(string $id)
    {
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_overtime')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }        
        $overtime = OvertimeRecord::with('staff')->findOrFail($id);
        
        // فقط الـ pending يمكن تعديلها
        if ($overtime->status !== 'pending') {
            abort(403, __('HR.CannotEditApprovedOvertime'));
        }
        
        $staff = Staff::active()->orderBy('first_name')->get();
        return view('Admin.AdminControl.HR.MasterData.Attendance.Overtime.edit', compact('overtime', 'staff'));
    }

    public function update(Request $request, string $id)
    {
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_overtime')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
        $overtime = OvertimeRecord::findOrFail($id);

        if ($overtime->status !== 'pending') {
            abort(403, __('HR.CannotEditApprovedOvertime'));
        }

        $validated = $request->validate([
            'staff_id' => ['required', 'exists:staff,id'],
            'overtime_date' => ['required', 'date', 'before_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $start = \Carbon\Carbon::parse($validated['start_time']);
        $end = \Carbon\Carbon::parse($validated['end_time']);
        $hours = round($start->diffInRealMinutes($end) / 60, 2);

        $overtime->update([
            'staff_id' => $validated['staff_id'],
            'overtime_date' => $validated['overtime_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'hours' => $hours,
            'reason' => $validated['reason'],
        ]);

        return redirect()
            ->route('HR.manager.overtime.index')
            ->with('success', __('HR.OvertimeUpdatedSuccessfully'));
    }

   public function approve(Request $request, string $overtime)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('approve_overtime')) {
            abort(403, __('HR.YouDoNotHavePermissionToApproveOvertime'));
        }

        // استخدام Model Binding أو البحث اليدوي
        $overtimeRecord = \App\Models\OvertimeRecord::findOrFail($overtime);

        if ($overtimeRecord->status !== 'pending') {
            return back()->with('error', __('HR.OvertimeAlreadyProcessed'));
        }

        DB::transaction(function () use ($overtimeRecord, $request, $user) {
            // 1️⃣ Approve the overtime record
            $overtimeRecord->update([
                'status' => 'approved',
                'approved_by' => $user->uuid,
                'approved_at' => now(),
            ]);

            // 2️⃣ Create bonus if amount is provided
            if ($request->filled('bonus_amount') && $request->bonus_amount > 0) {
                \App\Models\SalaryBonus::create([
                    'staff_id' => $request->input('staff_id') ?? $overtimeRecord->staff_id,
                    'title' => $request->input('bonus_title', __('HR.OvertimeBonus')),
                    'type' => $request->input('bonus_type', 'other'),
                    'amount' => round($request->bonus_amount, 2),
                    'is_taxable' => $request->boolean('is_taxable'),
                    'bonus_date' => $request->input('bonus_date', now()),
                    'status' => 'approved',
                    'description' => $request->input('bonus_description', __('HR.BonusForOvertime') . ': ' . $overtimeRecord->reason),
                    'approved_by' => $user->uuid,
                    'created_by' => $user->uuid,
                ]);
            }
        });

        return redirect()
            ->route('HR.manager.overtime.index')
            ->with('success', __('HR.OvertimeApprovedWithBonusSuccessfully'));
    }
    
    public function destroy(string $id)
    {
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_overtime')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
        $overtime = OvertimeRecord::findOrFail($id);

        if ($overtime->status !== 'pending') {
            abort(403, __('HR.CannotDeleteApprovedOvertime'));
        }

        $overtime->delete();

        return redirect()
            ->route('HR.manager.overtime.index')
            ->with('success', __('HR.OvertimeDeletedSuccessfully'));
    }
}