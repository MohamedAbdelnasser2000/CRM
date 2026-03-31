<?php

namespace App\Http\Controllers\Admin\HR\Attendance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\AttendancePermission;
use App\Models\Staff;

class AttendancePermissionController extends Controller
{
    public function index(Request $request)
    {

        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_attendance_permissions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
        $query = AttendancePermission::with(['staff', 'approver'])->latest();

        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $permissions = $query->paginate(20);
        $staff = Staff::active()->orderBy('first_name')->get();

        return view('Admin.AdminControl.HR.Attendance.Permissions.index', compact('permissions', 'staff'));
    }

    public function create()
    {

        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('create_attendance_permissions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }
                $staff = Staff::active()->orderBy('first_name')->get();
        return view('Admin.AdminControl.HR.Attendance.Permissions.create', compact('staff'));
    }

    public function store(Request $request)
    {

        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('create_attendance_permissions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $validated = $request->validate([
            'staff_id' => ['required', 'exists:staff,id'],
            'permission_date' => ['required', 'date', 'before_or_equal:today'],
            'from_time' => ['required', 'date_format:H:i'],
            'to_time' => ['required', 'date_format:H:i', 'after:from_time'],
            'type' => ['required', 'in:early_departure,late_arrival,break_outside'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        AttendancePermission::create([
            ...$validated,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('HR.manager.attendance-permissions.index')
            ->with('success', __('HR.PermissionSubmittedSuccessfully'));
    }

    public function edit(string $id)
    {
        
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_attendance_permissions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }        
        $permission = AttendancePermission::with('staff')->findOrFail($id);
        
        if ($permission->status !== 'pending') {
            abort(403, __('HR.CannotEditProcessedPermission'));
        }
        
        $staff = Staff::active()->orderBy('first_name')->get();
        return view('Admin.AdminControl.HR.Attendance.Permissions.edit', compact('permission', 'staff'));
    }

    public function update(Request $request, string $id)
    {

        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_attendance_permissions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }        
        $permission = AttendancePermission::findOrFail($id);

        if ($permission->status !== 'pending') {
            abort(403, __('HR.CannotEditProcessedPermission'));
        }

        $validated = $request->validate([
            'staff_id' => ['required', 'exists:staff,id'],
            'permission_date' => ['required', 'date', 'before_or_equal:today'],
            'from_time' => ['required', 'date_format:H:i'],
            'to_time' => ['required', 'date_format:H:i', 'after:from_time'],
            'type' => ['required', 'in:early_departure,late_arrival,break_outside'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $permission->update($validated);

        return redirect()
            ->route('HR.manager.attendance-permissions.index')
            ->with('success', __('HR.PermissionUpdatedSuccessfully'));
    }

    public function approve(string $id)
    {

        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_attendance_permissions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }        

        $permission = AttendancePermission::findOrFail($id);

        if ($permission->status !== 'pending') {
            return back()->with('error', __('HR.PermissionAlreadyProcessed'));
        }

        $permission->update([
            'status' => 'approved',
            'approved_by' => Auth::guard('admin')->user()->uuid,
            'approved_at' => now(),
        ]);

        return back()->with('success', __('HR.PermissionApprovedSuccessfully'));
    }

    public function reject(string $id, Request $request)
    {
        
        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('edit_attendance_permissions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }        

        $permission = AttendancePermission::findOrFail($id);

        if ($permission->status !== 'pending') {
            return back()->with('error', __('HR.PermissionAlreadyProcessed'));
        }

        $permission->update([
            'status' => 'rejected',
            'approved_by' => Auth::guard('admin')->user()->uuid,
            'approved_at' => now(),
        ]);

        return back()->with('success', __('HR.PermissionRejectedSuccessfully'));
    }

    public function destroy(string $id)
    {

        
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('delete_attendance_permissions')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }        

        $permission = AttendancePermission::findOrFail($id);

        if ($permission->status !== 'pending') {
            abort(403, __('HR.CannotDeleteProcessedPermission'));
        }

        $permission->delete();

        return redirect()
            ->route('HR.manager.attendance-permissions.index')
            ->with('success', __('HR.PermissionDeletedSuccessfully'));
    }
}