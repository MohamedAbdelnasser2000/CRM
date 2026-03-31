<?php

namespace App\Http\Controllers\Admin\HR\AttendancePolicies;

use App\Http\Controllers\Controller;
use App\Models\AttendancePolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AttendancePoliciesController extends Controller
{
    /**
     * Display a listing of the attendance policies.
     */
    public function index()
    {
        $policies = AttendancePolicy::latest()->get();
        $defaultPolicy = AttendancePolicy::where('is_default', true)->first();

        return view('Admin.AdminControl.HR.AttendancePolicies.index', compact('policies', 'defaultPolicy'));
    }

    /**
     * Show the form for creating a new attendance policy.
     */
    public function create()
    {
        return view('Admin.AdminControl.HR.AttendancePolicies.create');
    }

    /**
     * Store a newly created attendance policy in storage.
    */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:attendance_policies,name',
            'work_start_time' => 'required|date_format:H:i',
            'work_end_time' => 'required|date_format:H:i|after:work_start_time',
            'grace_minutes' => 'nullable|integer|min:0',
            'enable_breaks' => 'nullable|boolean',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i|after:break_start',
            'description' => 'nullable|string',
            'is_default' => 'nullable|boolean',
            'working_days' => 'required|array|min:1',
            'working_days.*' => 'in:A,U,M,T,W,R,F',
        ], [
            'work_end_time.after' => 'وقت نهاية الدوام يجب أن يكون بعد وقت البدء.',
            'break_end.after' => 'وقت نهاية الاستراحة يجب أن يكون بعد وقت بدايتها.',
            'working_days.*.in' => 'يوم عمل غير صالح.',
            'working_days.required' => 'يرجى تحديد أيام العمل.',
            'working_days.min' => 'يجب تحديد يوم عمل واحد على الأقل.',
        ]);

        // جعل حقول الاستراحة مطلوبة فقط إذا تم تفعيلها
        $validator->sometimes('break_start', 'required', fn($input) => boolval($input->enable_breaks));
        $validator->sometimes('break_end', 'required', fn($input) => boolval($input->enable_breaks));

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // إذا تم تحديد is_default = true، فنلغي الوضع الافتراضي عن غيره
        if ($request->boolean('is_default')) {
            AttendancePolicy::where('is_default', true)->update(['is_default' => false]);
        }

        $enableBreaks = $request->boolean('enable_breaks');

        AttendancePolicy::create([
            'name' => $request->name,
            'work_start_time' => $request->work_start_time . ':00',
            'work_end_time' => $request->work_end_time . ':00',
            'grace_minutes' => $request->grace_minutes ?? 15,
            'enable_breaks' => $enableBreaks,
            'break_start' => $enableBreaks && $request->filled('break_start') ? $request->break_start . ':00' : null,
            'break_end' => $enableBreaks && $request->filled('break_end') ? $request->break_end . ':00' : null,
            'description' => $request->description,
            'is_default' => $request->boolean('is_default'),
            'working_days' => $request->working_days,
        ]);

        return redirect()->route('HR.manager.attendance-policies.index')
                        ->with('success', 'تم إنشاء سياسة الحضور بنجاح.');
    }

    /**
     * Display the specified attendance policy.
     */
    public function show(AttendancePolicy $attendancePolicy)
    {
        return view('Admin.AdminControl.HR.AttendancePolicies.show', compact('attendancePolicy'));
    }

    /**
     * Show the form for editing the specified attendance policy.
     */
    public function edit(AttendancePolicy $attendancePolicy)
    {
        return view('Admin.AdminControl.HR.AttendancePolicies.edit', compact('attendancePolicy'));
    }

    /**
     * Update the specified attendance policy in storage.
     */
    public function update(Request $request, AttendancePolicy $attendancePolicy)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:attendance_policies,name,' . $attendancePolicy->id . ',id',
            'work_start_time' => 'required|date_format:H:i',
            'work_end_time' => 'required|date_format:H:i|after:work_start_time',
            'grace_minutes' => 'nullable|integer|min:0',
            'enable_breaks' => 'nullable|boolean',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i|after:break_start',
            'description' => 'nullable|string',
            'is_default' => 'nullable|boolean',
            'working_days' => 'required|array|min:1',
            'working_days.*' => 'in:A,U,M,T,W,R,F',
        ], [
            'work_end_time.after' => 'وقت نهاية الدوام يجب أن يكون بعد وقت البدء.',
            'break_end.after' => 'وقت نهاية الاستراحة يجب أن يكون بعد وقت بدايتها.',
            'working_days.*.in' => 'يوم عمل غير صالح.',
            'working_days.required' => 'يرجى تحديد أيام العمل.',
            'working_days.min' => 'يجب تحديد يوم عمل واحد على الأقل.',
        ]);

        $validator->sometimes('break_start', 'required', fn($input) => boolval($input->enable_breaks));
        $validator->sometimes('break_end', 'required', fn($input) => boolval($input->enable_breaks));

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($request->boolean('is_default')) {
            AttendancePolicy::where('is_default', true)
                            ->where('id', '!=', $attendancePolicy->id)
                            ->update(['is_default' => false]);
        }

        $enableBreaks = $request->boolean('enable_breaks');

        $attendancePolicy->update([
            'name' => $request->name,
            'work_start_time' => $request->work_start_time . ':00',
            'work_end_time' => $request->work_end_time . ':00',
            'grace_minutes' => $request->grace_minutes ?? 15,
            'enable_breaks' => $enableBreaks,
            'break_start' => $enableBreaks && $request->filled('break_start') ? $request->break_start . ':00' : null,
            'break_end' => $enableBreaks && $request->filled('break_end') ? $request->break_end . ':00' : null,
            'description' => $request->description,
            'is_default' => $request->boolean('is_default'),
            'working_days' => $request->working_days,
        ]);

        return redirect()->route('HR.manager.attendance-policies.index')
                        ->with('success', 'تم تحديث سياسة الحضور بنجاح.');
    }

    /**
     * Remove the specified attendance policy from storage.
     */
    public function destroy(AttendancePolicy $attendancePolicy)
    {
        if ($attendancePolicy->is_default) {
            return redirect()->back()->withErrors(['error' => 'لا يمكن حذف سياسة الحضور الافتراضية.']);
        }

        $attendancePolicy->delete();

        return redirect()->route('HR.manager.attendance-policies.index')
                         ->with('success', 'تم حذف سياسة الحضور بنجاح.');
    }
}