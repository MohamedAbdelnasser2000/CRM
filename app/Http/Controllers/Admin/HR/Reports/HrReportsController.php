<?php

namespace App\Http\Controllers\Admin\HR\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\HrReportsExport;
use App\Models\Staff;
use App\Models\Department;
use App\Models\Attendance\StaffAttendance;
use App\Models\Leave\LeaveRequest;
use App\Models\Payslip;

class HrReportsController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', 'reports');

        // 📊 إحصائيات سريعة للوحة التقارير
        $stats = [
            'total_staff' => Staff::active()->count(),
            'total_departments' => Department::active()->count(),
            'present_today' => StaffAttendance::where('attendance_date', today())
                ->where('status', 'present')->count(),
            'pending_leaves' => LeaveRequest::where('status', 'pending')->count(),
            'pending_payslips' => Payslip::where('status', 'draft')->count(),
        ];

        return view('Admin.AdminControl.HR.Reports.index', compact('stats'));
    }

    public function attendance(Request $request)
    {
        $this->authorize('viewAny', 'reports');

        $query = StaffAttendance::with('staff')->whereDate('attendance_date', '>=', now()->subMonth());

        if ($request->filled('department_id')) {
            $query->whereHas('staff', fn($q) => $q->where('department_id', $request->department_id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $records = $query->latest()->paginate(50);
        $departments = Department::active()->orderBy('name_ar')->get();

        return view('Admin.AdminControl.HR.Reports.attendance', compact('records', 'departments'));
    }

    public function leaves(Request $request)
    {
        $this->authorize('viewAny', 'reports');

        $query = LeaveRequest::with(['staff', 'leaveType', 'approver']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->leave_type_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('start_date', '>=', $request->date_from);
        }

        $requests = $query->latest()->paginate(20);

        return view('Admin.AdminControl.HR.Reports.leaves', compact('requests'));
    }

    public function payroll(Request $request)
    {
        $this->authorize('viewAny', 'reports');

        $query = Payslip::with(['staff', 'cycle']);

        if ($request->filled('cycle_id')) {
            $query->where('payroll_cycle_id', $request->cycle_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('department_id')) {
            $query->whereHas('staff', fn($q) => $q->where('department_id', $request->department_id));
        }

        $payslips = $query->latest()->paginate(20);

        // 📈 ملخص مالي
        $summary = [
            'total_gross' => Payslip::sum('gross_salary'),
            'total_net' => Payslip::sum('net_salary'),
            'total_deductions' => Payslip::sum('total_deductions'),
            'total_bonuses' => Payslip::sum('total_bonuses'),
        ];

        return view('Admin.AdminControl.HR.Reports.payroll', compact('payslips', 'summary'));
    }

    public function departments()
    {
        $this->authorize('viewAny', 'reports');

        $departments = Department::with([
            'head',
            'children',
            'staff' => fn($q) => $q->select('id', 'department_id', 'salary_amount')
        ])->whereNull('parent_id')->get();

        return view('Admin.AdminControl.HR.Reports.departments', compact('departments'));
    }

    public function export(string $type)
    {
        $this->authorize('export', 'reports');

        return Excel::download(new HrReportsExport($type), "hr_report_{$type}_" . date('Y-m-d') . '.xlsx');
    }
}