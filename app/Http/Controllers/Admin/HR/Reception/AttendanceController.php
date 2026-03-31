<?php

namespace App\Http\Controllers\Admin\HR\Reception;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

use App\Models\PolicyAssignment;
use App\Models\AttendancePolicy;
use App\Models\LeaveRequest;
use App\Models\Holiday; // ← تأكد من وجود هذا الموديل أو احذف السطر إذا غير مستخدم
use Illuminate\Support\Facades\Log; // ← مهم للتسجيل
use Exception; // ← مهم لالتقاط الأخطاء العامة

class AttendanceController extends Controller
{
    /**
     * عرض صفحة مسح QR Code
     */
    public function scan()
    {
        return view('Admin.AdminControl.HR.EnskipaReception.scan');
    }
/**
 * ✅ تسجيل دخول الموظف مع تطبيق سياسة الحضور والعطلات الرسمية
 */
public function checkIn(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|uuid|exists:staff,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صالحة',
                'errors' => $validator->errors()
            ], 400);
        }

        $staff = Staff::findOrFail($request->staff_id);
        $today = now()->toDateString();
        $todayCarbon = now();
        $currentTime = $todayCarbon->format('H:i:s');

        // 🔹 1. ✅ التحقق من العطلات الرسمية (أولوية قصوى)
        $holiday = \App\Models\Holiday::whereDate('date', $today)->first();

        if ($holiday) {
            // إنشاء/تحديث سجل الحضور كـ "holiday" مدفوع الأجر
            $attendance = StaffAttendance::updateOrCreate(
                ['staff_id' => $staff->id, 'attendance_date' => $today],
                [
                    'status' => 'holiday',
                    'notes' => 'عطلة رسمية: ' . ($holiday->name_ar ?? $holiday->name_en ?? 'عطلة رسمية'),
                    'check_in_time' => null,
                    'check_out_time' => null,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => '🎉 اليوم عطلة رسمية مدفوعة الأجر',
                'data' => [
                    'status' => 'holiday',
                    'holiday' => [
                        'name' => $holiday->name_ar ?? $holiday->name_en,
                        'date' => $holiday->date,
                        'description' => $holiday->description ?? null
                    ],
                    'attendance' => [
                        'id' => $attendance->id,
                        'date' => $attendance->attendance_date,
                        'status' => 'holiday'
                    ]
                ]
            ]);
        }

        // 🔹 2. التحقق من الإجازة المعتمدة (ثاني أولوية)
        $leaveRequest = \App\Models\LeaveRequest::where('staff_id', $staff->id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->with('leaveType')
            ->first();

        if ($leaveRequest) {
            // تحديد إذا كانت الإجازة مدفوعة بناءً على نوع الإجازة
            
            StaffAttendance::updateOrCreate(
                ['staff_id' => $staff->id, 'attendance_date' => $today],
                [
                    'status' => 'on_leave',
                    'notes' => 'إجازة معتمدة: ' . ($leaveRequest->leaveType?->name_ar ?? $leaveRequest->leaveType?->name_en ?? 'غير محدد'),
                    'check_in_time' => null,
                    'check_out_time' => null,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => '📅 الموظف في إجازة مدفوعة الأجر اليوم و 📅 الموظف في إجازة غير مدفوعة اليوم',
                'data' => [
                    'status' => 'on_leave',
                    'leave_type' => [
                        'name' => $leaveRequest->leaveType?->name_ar ?? $leaveRequest->leaveType?->name_en,
                        'code' => $leaveRequest->leaveType?->code,
                    ],
                    'leave_request' => [
                        'reason' => $leaveRequest->reason,
                        'start_date' => $leaveRequest->start_date,
                        'end_date' => $leaveRequest->end_date
                    ]
                ]
            ]);
        }

        // 🔹 3. جلب سياسة الحضور للموظف (شخصي ← قسم ← افتراضي)
        $policy = $this->getPolicyForStaff($staff);
        
        if (!$policy) {
            \Log::warning('لا توجد سياسة حضور للموظف', ['staff_id' => $staff->id]);
            return response()->json([
                'success' => false,
                'message' => 'لم يتم العثور على سياسة حضور لهذا الموظف'
            ], 500);
        }

        // 🔹 4. التحقق من أيام العمل في السياسة
        $todayDayCode = $this->getDayCode($todayCarbon);
        $workingDays = $policy->working_days;

        if (!empty($workingDays) && !in_array($todayDayCode, $workingDays)) {
            return response()->json([
                'success' => false,
                'message' => 'اليوم ليس من أيام العمل المحددة في سياسة الحضور',
                'data' => [
                    'today' => $todayCarbon->format('Y-m-d l'),
                    'day_code' => $todayDayCode,
                    'working_days' => $this->getDayNames($workingDays)
                ]
            ], 400);
        }

        // 🔹 5. حساب وقت السماح (Grace Period)
        $workStartTime = \Carbon\Carbon::parse($policy->work_start_time);
        $graceMinutes = $policy->grace_minutes ?? 15;
        $graceEndTime = $workStartTime->copy()->addMinutes($graceMinutes);

        // 🔹 6. إنشاء أو جلب سجل الحضور
        $attendance = StaffAttendance::firstOrCreate(
            ['staff_id' => $staff->id, 'attendance_date' => $today],
            ['status' => 'absent']
        );

        // 🔹 7. التحقق من تسجيل الدخول مسبقاً
        if ($attendance->check_in_time) {
            return response()->json([
                'success' => false,
                'message' => 'تم تسجيل دخول هذا الموظف مسبقًا',
                'data' => [
                    'check_in_time' => $attendance->check_in_time,
                    'status' => $attendance->status
                ]
            ], 400);
        }

        // 🔹 8. تحديد الحالة (present/late) بناءً على وقت الوصول
        $status = 'present';
        $lateByMinutes = 0;
        
        if ($todayCarbon->gt($graceEndTime)) {
            $status = 'late';
            $lateByMinutes = $todayCarbon->diffInMinutes($graceEndTime);
        }

        // 🔹 9. تحديث سجل الحضور
        $attendance->update([
            'check_in_time' => $currentTime,
            'status' => $status,
            'notes' => $status === 'late' ? "تأخير: {$lateByMinutes} دقيقة" : null,
        ]);

        // 🔹 10. الاستجابة النهائية
        $message = $status === 'present' 
            ? '✅ تم تسجيل الدخول بنجاح - حاضر في الوقت' 
            : "⚠️ تم تسجيل الدخول بنجاح - متأخر بـ {$lateByMinutes} دقيقة";

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'staff' => [
                    'id' => $staff->id,
                    'name' => $staff->full_name,
                    'employee_number' => $staff->employee_number,
                    'department' => $staff->department?->name ?? 'غير محدد'
                ],
                'attendance' => [
                    'id' => $attendance->id,
                    'date' => $attendance->attendance_date,
                    'check_in_time' => $currentTime,
                    'status' => $status,
                ],
                'policy' => [
                    'name' => $policy->name,
                    'work_start_time' => $workStartTime->format('H:i'),
                    'grace_end_time' => $graceEndTime->format('H:i'),
                    'grace_minutes' => $graceMinutes
                ],
                'timing' => [
                    'arrived_at' => $currentTime,
                    'is_late' => $status === 'late',
                    'late_by_minutes' => $lateByMinutes
                ]
            ]
        ]);

    } catch (\Illuminate\Database\QueryException $e) {
        \Log::error('Database error in checkIn', [
            'error' => $e->getMessage(),
            'staff_id' => $request->staff_id ?? null
        ]);
        return response()->json([
            'success' => false,
            'message' => 'خطأ في قاعدة البيانات: ' . ($e->errorInfo[2] ?? $e->getMessage())
        ], 500);
        
    } catch (\Exception $e) {
        \Log::error('Unexpected error in checkIn', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'staff_id' => $request->staff_id ?? null
        ]);
        return response()->json([
            'success' => false,
            'message' => 'خطأ غير متوقع: ' . $e->getMessage()
        ], 500);
    }
}
    /**
     * معالجة مسح QR Code (التحقق من الموظف وعرض حالته)
     */
    public function verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_number' => 'required|string|exists:staff,employee_number'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'رقم وظيفي غير صحيح أو غير موجود',
                'errors' => $validator->errors()
            ], 400);
        }

        $staff = Staff::where('employee_number', $request->employee_number)
            ->with('department')
            ->first();

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم العثور على موظف بهذا الرقم'
            ], 404);
        }

        // التحقق من حالة اليوم
        $today = now()->toDateString();
        $attendance = StaffAttendance::where('staff_id', $staff->id)
            ->where('attendance_date', $today)
            ->first();

        return response()->json([
            'success' => true,
            'staff' => [
                'id' => $staff->id,
                'name' => $staff->full_name,
                'employee_number' => $staff->employee_number,
                'department' => $staff->department?->name ?? 'غير محدد',
                'position' => $staff->position ?? 'غير محدد'
            ],
            'attendance' => [
                'check_in_time' => $attendance?->check_in_time,
                'check_out_time' => $attendance?->check_out_time,
                'status' => $attendance?->status ?? 'absent',
                'hours_worked' => $attendance?->hours_worked
            ]
        ]);
    }

   
/**
 * 🔹 جلب سياسة الحضور للموظف (شخصي ← قسم ← افتراضي)
 */
private function getPolicyForStaff(Staff $staff): ?AttendancePolicy
{
    // 1. سياسة شخصية
    $assignment = PolicyAssignment::where('assignable_type', Staff::class)
        ->where('assignable_id', $staff->id)
        ->with('policy')
        ->first();
    
    if ($assignment?->policy) {
        return $assignment->policy;
    }

    // 2. سياسة القسم
    if ($staff->department_id) {
        $assignment = PolicyAssignment::where('assignable_type', \App\Models\Department::class)
            ->where('assignable_id', $staff->department_id)
            ->with('policy')
            ->first();
        
        if ($assignment?->policy) {
            return $assignment->policy;
        }
    }

    // 3. السياسة الافتراضية
    return AttendancePolicy::where('is_default', true)->first();
}
/**
 * 🔹 تحويل التاريخ إلى كود اليوم
 */
private function getDayCode(Carbon $date): string
{
    $map = [0=>'U', 1=>'M', 2=>'T', 3=>'W', 4=>'R', 5=>'F', 6=>'A'];
    return $map[$date->dayOfWeek] ?? 'M';
}

/**
 * 🔹 تحويل أكواد الأيام إلى أسماء عربية
 */
private function getDayNames(array $codes): array
{
    $names = ['A'=>'السبت','U'=>'الأحد','M'=>'الاثنين','T'=>'الثلاثاء','W'=>'الأربعاء','R'=>'الخميس','F'=>'الجمعة'];
    return array_map(fn($c) => $names[$c] ?? $c, $codes);
}

    /**
     * تسجيل خروج الموظف
     */
    public function checkOut(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|uuid|exists:staff,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صالحة',
                'errors' => $validator->errors()
            ], 400);
        }

        $today = now()->toDateString();
        $currentTime = now()->format('H:i:s');

        $attendance = StaffAttendance::where('staff_id', $request->staff_id)
            ->where('attendance_date', $today)
            ->first();

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ], 400);
        }

        if ($attendance->check_out_time) {
            return response()->json([
                'success' => false,
                'message' => 'تم تسجيل خروج هذا الموظف مسبقًا'
            ], 400);
        }

        // تحديث وقت الخروج وحساب الساعات
        $attendance->update([
            'check_out_time' => $currentTime
        ]);

        // حساب الساعات تلقائياً سيتم عبر Model boot()
        $hoursWorked = $attendance->calculateDailyHours();

        return response()->json([
            'success' => true,
            'message' => '✅ تم تسجيل الخروج بنجاح',
            'data' => [
                'check_out_time' => $currentTime,
                'hours_worked' => $hoursWorked
            ]
        ]);
    }
 

    /**
     * 🔹 Job/Command مقترح: تحديث حالة الغياب في نهاية اليوم
     * يمكن تشغيله عبر Scheduler في الساعة 11:59 مساءً
     * 
     * مثال للاستخدام في routes/console.php:
     * Schedule::call([AttendanceController::class, 'markAbsentForToday'])->dailyAt('23:59');
     */
    /**
 * 🔹 Job/Command: تحديث حالة الغياب في نهاية اليوم
 */
public function markAbsentForToday()
{
    $today = now()->toDateString();
    $todayCarbon = now();
    $todayDayCode = $this->getDayCode($todayCarbon);
    $updatedCount = 0;

    // جلب جميع الموظفين النشطين
    $staff = Staff::active()->with('department')->get();

    foreach ($staff as $employee) {
        // 1. تخطي من هم في إجازة معتمدة
        $onLeave = \App\Models\LeaveRequest::where('staff_id', $employee->id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->exists();

        if ($onLeave) {
            // تحديث السجل كـ on_leave لو مش موجود
            StaffAttendance::updateOrCreate(
                ['staff_id' => $employee->id, 'attendance_date' => $today],
                ['status' => 'on_leave', 'notes' => 'إجازة معتمدة (تحديث تلقائي)']
            );
            continue;
        }

        // 2. تخطي العطلات الرسمية
        $isHoliday = \App\Models\Holiday::whereDate('date', $today)->exists();

        if ($isHoliday) {
            StaffAttendance::updateOrCreate(
                ['staff_id' => $employee->id, 'attendance_date' => $today],
                ['status' => 'holiday', 'notes' => 'عطلة رسمية (تحديث تلقائي)']
            );
            continue;
        }

        // 3. جلب سياسة الحضور
        $policyAssignment = PolicyAssignment::where('assignable_type', Staff::class)
            ->where('assignable_id', $employee->id)
            ->with('policy')
            ->first();

        if (!$policyAssignment && $employee->department_id) {
            $policyAssignment = PolicyAssignment::where('assignable_type', \App\Models\Department::class)
                ->where('assignable_id', $employee->department_id)
                ->with('policy')
                ->first();
        }

        if (!$policyAssignment) {
            $policy = AttendancePolicy::where('is_default', true)->first();
        } else {
            $policy = $policyAssignment->policy;
        }

        // إذا مفيش سياسة، نتخطى
        if (!$policy) {
            continue;
        }

        // 4. التحقق من أيام العمل
        $workingDays = $policy->working_days;
        if (!empty($workingDays) && !in_array($todayDayCode, $workingDays)) {
            // اليوم مش يوم عمل لهذا الموظف
            continue;
        }

        // 5. تحديث/إنشاء سجل كـ absent (لأنه مش مسجل حضور)
        $attendance = StaffAttendance::updateOrCreate(
            ['staff_id' => $employee->id, 'attendance_date' => $today],
            [
                'status' => 'absent',
                'notes' => 'غياب تلقائي - لم يسجل حضور حتى نهاية اليوم',
                'check_in_time' => null,
                'check_out_time' => null
            ]
        );

        if ($attendance->wasRecentlyCreated || $attendance->wasChanged('status')) {
            $updatedCount++;
        }
    }

    return response()->json([
        'success' => true,
        'message' => "✅ تم تحديث حالة الغياب لـ {$updatedCount} موظف",
        'data' => [
            'date' => $today,
            'updated_count' => $updatedCount
        ]
    ]);
}
}