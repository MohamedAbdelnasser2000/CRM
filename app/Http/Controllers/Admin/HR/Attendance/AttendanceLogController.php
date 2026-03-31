<?php

namespace App\Http\Controllers\Admin\HR\Attendance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StaffAttendance;
use App\Models\Staff;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceLogController extends Controller
{
    /**
     * عرض قائمة الأيام مع إحصائيات الحضور
     */
    public function index(Request $request)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('view_attendance_logs')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        // استعلام مجمع للإحصائيات اليومية
        $query = StaffAttendance::selectRaw('
            attendance_date,
            COUNT(*) as total_records,
            SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present_count,
            SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late_count,
            SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent_count,
            SUM(CASE WHEN status = "on_leave" THEN 1 ELSE 0 END) as leave_count,
            SUM(CASE WHEN status = "holiday" THEN 1 ELSE 0 END) as holiday_count
        ')
        ->groupBy('attendance_date')
        ->orderBy('attendance_date', 'desc');

        // فلترة حسب الموظف
        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }

        // فلترة حسب التاريخ
        if ($request->filled('date_from')) {
            $query->whereDate('attendance_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('attendance_date', '<=', $request->date_to);
        }

        $dailyStats = $query->paginate(20);
        $staff = Staff::active()->orderBy('first_name')->get();

        return view('Admin.AdminControl.HR.MasterData.Attendance.Logs.index', compact('dailyStats', 'staff'));
    }

    /**
     * عرض تفاصيل الحضور ليوم معين
     */
    /**
 * عرض تفاصيل الحضور ليوم معين مع جميع الموظفين
 */
public function showDay(Request $request, $date)
{
    $user = Auth::guard('admin')->user();
    
    if (!$user || !$user->hasPermission('view_attendance_logs')) {
        abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
    }

    // 🔹 1. التحقق من صحة التاريخ
    $attendanceDate = \Carbon\Carbon::parse($date)->toDateString();
    $todayDayCode = $this->getDayCode(\Carbon\Carbon::parse($date));

    // 🔹 2. جلب جميع الموظفين النشطين مع العلاقات الضرورية فقط
    // ✅ نزيل department.policyAssignments لأن Department لا يملك هذه العلاقة
    // 🔹 2. جلب جميع الموظفين النشطين مع العلاقات الضرورية
$allStaff = Staff::active()
    ->with([
        'department',
        'policyAssignment.policy'  // ✅ نستخدم العلاقة البسيطة بدون assignable_type
    ])
    ->orderBy('first_name')
    ->get();

    // 🔹 3. جلب سجلات الحضور الموجودة لهذا اليوم
    $existingAttendances = StaffAttendance::where('attendance_date', $attendanceDate)
        ->pluck('status', 'staff_id')
        ->toArray();

    // 🔹 4. جلب الإجازات المعتمدة لهذا اليوم
    $approvedLeaves = \App\Models\LeaveRequest::whereDate('start_date', '<=', $attendanceDate)
        ->whereDate('end_date', '>=', $attendanceDate)
        ->where('status', 'approved')
        ->pluck('staff_id')
        ->toArray();

    // 🔹 5. التحقق من العطلة الرسمية
    $isHoliday = \App\Models\Holiday::whereDate('date', $attendanceDate)->exists();

    // 🔹 6. بناء قائمة شاملة لجميع الموظفين مع حالتهم
    $attendances = $allStaff->map(function($staff) use (
        $attendanceDate, $existingAttendances, $approvedLeaves, $isHoliday, $todayDayCode
    ) {
        // أ) جلب سياسة الحضور للموظف (شخصي ← قسم ← افتراضي)
        $policy = $this->getPolicyForStaff($staff);
        $scheduledStart = $policy ? \Carbon\Carbon::parse($policy->work_start_time)->format('H:i') : '--:--';
        $scheduledEnd = $policy ? \Carbon\Carbon::parse($policy->work_end_time)->format('H:i') : '--:--';
        $workingDays = $policy ? $policy->working_days : [];
        $graceMinutes = $policy ? ($policy->grace_minutes ?? 15) : 15;

        // ب) تحديد الحالة والأولويات
        $status = 'absent';
        $notes = null;
        $isPaid = false;
        $reason = null;
        $lateByMinutes = 0;

        // الأولوية 1: عطلة رسمية
        if ($isHoliday) {
            $status = 'holiday';
            $notes = 'عطلة رسمية';
            $isPaid = true;
            $reason = 'official_holiday';
        }
        // الأولوية 2: إجازة معتمدة
        elseif (in_array($staff->id, $approvedLeaves)) {
            $leave = \App\Models\LeaveRequest::where('staff_id', $staff->id)
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $attendanceDate)
                ->whereDate('end_date', '>=', $attendanceDate)
                ->with('leaveType')
                ->first();
            
            $status = 'on_leave';
            $notes = 'إجازة: ' . ($leave?->leaveType?->name_ar ?? 'غير محدد');
            $isPaid = $leave?->leaveType?->is_paid ?? false;
            $reason = 'approved_leave';
        }
        // الأولوية 3: اليوم ليس من أيام العمل حسب السياسة
        elseif (!empty($workingDays) && !in_array($todayDayCode, $workingDays)) {
            $status = 'day_off';
            $notes = 'يوم راحة حسب السياسة';
            $isPaid = false;
            $reason = 'policy_day_off';
        }
        // الأولوية 4: سجل حضور موجود
        elseif (isset($existingAttendances[$staff->id])) {
            $attendanceRecord = StaffAttendance::where('staff_id', $staff->id)
                ->where('attendance_date', $attendanceDate)
                ->first();
            
            $status = $attendanceRecord->status;
            $notes = $attendanceRecord->notes;
            $isPaid = $attendanceRecord->is_paid ?? ($status !== 'absent');
            $reason = 'attendance_record';
            
            // حساب التأخير
            if ($status === 'late' && $attendanceRecord->check_in_time && $policy) {
                $workStart = \Carbon\Carbon::parse($policy->work_start_time);
                $graceEnd = $workStart->copy()->addMinutes($graceMinutes);
                $actualIn = \Carbon\Carbon::parse($attendanceRecord->check_in_time);
                
                if ($actualIn->gt($graceEnd)) {
                    $lateByMinutes = $actualIn->diffInMinutes($graceEnd);
                }
            }
        }
        // الأولوية 5: غياب
        else {
            $status = 'absent';
            $notes = 'لم يسجل حضور';
            $isPaid = false;
            $reason = 'no_record';
        }

        // ج) جلب بيانات الحضور الفعلية إذا وجدت
        $attendanceRecord = StaffAttendance::where('staff_id', $staff->id)
            ->where('attendance_date', $attendanceDate)
            ->first();

        return (object)[
            'id' => $attendanceRecord?->id ?? 'temp_' . $staff->id,
            'staff' => $staff,
            'attendance_date' => $attendanceDate,
            'check_in_time' => $attendanceRecord?->check_in_time,
            'check_out_time' => $attendanceRecord?->check_out_time,
            'status' => $status,
            'notes' => $notes,
            'is_paid' => $isPaid,
            'reason' => $reason,
            'scheduled_start' => $scheduledStart,
            'scheduled_end' => $scheduledEnd,
            'grace_minutes' => $graceMinutes,
            'late_by_minutes' => $lateByMinutes,
            'policy_name' => $policy?->name ?? __('HR.DefaultPolicy'),
            'working_days' => $this->getDayNames($workingDays),
            'is_holiday' => $isHoliday,
            'is_on_leave' => in_array($staff->id, $approvedLeaves),
        ];
    });

    // 🔹 7. فلترة حسب الحالة (اختياري)
    if ($request->filled('status')) {
        $attendances = $attendances->filter(fn($a) => $a->status === $request->status);
    }

    // 🔹 8. تحويل للـ Paginator
    $perPage = 50;
    $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage();
    $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
        $attendances->forPage($currentPage, $perPage),
        $attendances->count(),
        $perPage,
        $currentPage,
        ['path' => request()->url(), 'query' => request()->query()]
    );

    // 🔹 9. إحصائيات سريعة
    $stats = (object)[
        'total' => $attendances->count(),
        'present' => $attendances->where('status', 'present')->count(),
        'late' => $attendances->where('status', 'late')->count(),
        'absent' => $attendances->where('status', 'absent')->count(),
        'on_leave' => $attendances->where('status', 'on_leave')->count(),
        'holiday' => $attendances->where('status', 'holiday')->count(),
        'day_off' => $attendances->where('status', 'day_off')->count(),
    ];

    // 🔹 10. جلب قائمة الموظفين للفلترة
    $staffList = Staff::active()->orderBy('first_name')->get();

    return view('Admin.AdminControl.HR.MasterData.Attendance.Logs.day-details', 
        compact('paginated', 'attendances', 'date', 'stats', 'staffList', 'attendanceDate'));
}
/**
 * 🔹 جلب سياسة الحضور للموظف (شخصي ← قسم ← افتراضي)
 */
/**
 * 🔹 جلب سياسة الحضور للموظف (شخصي ← قسم ← افتراضي)
 * ✅ تم التعديل لعدم استخدام assignable_type
 */
private function getPolicyForStaff(Staff $staff): ?\App\Models\AttendancePolicy
{
    // 1. سياسة شخصية (الاستعلام مباشر بدون assignable_type)
    $assignment = \App\Models\PolicyAssignment::where('assignable_id', $staff->id)
        ->with('policy')
        ->first();
    
    if ($assignment?->policy) {
        return $assignment->policy;
    }

    // 2. سياسة القسم (نستعلم عن طريق assignable_id = department_id)
    if ($staff->department_id) {
        $deptAssignment = \App\Models\PolicyAssignment::where('assignable_id', $staff->department_id)
            ->with('policy')
            ->first();
        
        if ($deptAssignment?->policy) {
            return $deptAssignment->policy;
        }
    }

    // 3. السياسة الافتراضية
    return \App\Models\AttendancePolicy::where('is_default', true)->first();
}
/**
 * 🔹 Helper: تحويل كود اليوم إلى اسم
 */
private function getDayCode(\Carbon\Carbon $date): string
{
    $map = [0=>'U', 1=>'M', 2=>'T', 3=>'W', 4=>'R', 5=>'F', 6=>'A'];
    return $map[$date->dayOfWeek] ?? 'M';
}

/**
 * 🔹 Helper: تحويل أكواد الأيام إلى أسماء عربية
 */
private function getDayNames(array $codes): array
{
    $names = ['A'=>'السبت','U'=>'الأحد','M'=>'الاثنين','T'=>'الثلاثاء','W'=>'الأربعاء','R'=>'الخميس','F'=>'الجمعة'];
    return array_map(fn($c) => $names[$c] ?? $c, $codes);
}

    /**
     * عرض تفاصيل سجل حضور موظف معين
     */
    public function show(string $id)
    {
        $user = Auth::guard('admin')->user();
        
        if (!$user || !$user->hasPermission('show_attendance_logs')) {
            abort(403, __('HR.YouDoNotHavePermissionToViewDepartments'));
        }

        $log = StaffAttendance::with(['staff'])->findOrFail($id);

        return view('Admin.AdminControl.HR.MasterData.Attendance.Logs.show', compact('log'));
    }
}