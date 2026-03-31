<?php
namespace App\Http\Controllers\Admin\CustomerServices\Courses;
 

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;

// ✅ الاستيرادات المطلوبة
use App\Models\CourseInstance;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Notifications\NewEnrollmentNotification;
use App\Models\Admin;

class EnrollmentController extends Controller
{
    public function StudentRegisteration($courseInstanceId)
    {
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        $courseInstance = CourseInstance::with('course')->findOrFail($courseInstanceId);
        return view('CoursesRegisteration.CourseRegisteration', compact('courseInstance', 'settings'));
    }
    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'course_instance_id' => 'required|exists:course_instances,id',
        'name'  => 'required|string|max:100',
        'phone' => 'required|string|max:15',
        'email' => 'required|email|max:100',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $student = Student::firstOrCreate(
        ['email' => $request->email],
        [
            'name' => $request->name,
            'phone' => $request->phone,
            'is_active' => true,
            'created_by' => null,
        ]
    );

    if ($student->enrollments()->where('course_instance_id', $request->course_instance_id)->exists()) {
        return response()->json([
            'success' => false,
            'errors' => [
                'course_instance_id' => [__('You are already enrolled in this course.')]
            ]
        ], 422);
    }

    $enrollment = $student->enrollments()->create([
        'course_instance_id' => $request->course_instance_id,
        'status' => 'registered',
        'is_paid' => false,
        'created_by' => null,
    ]);

    // ✅ ✅ ✅ أضف هذين السطرين هنا — بعد إنشاء $enrollment بنجاح
    $this->notifyAdminsAboutNewEnrollment($enrollment);
    // ✅ يمكنك أيضًا إرسال بريد للطالب (اختياري)
    // $student->notify(new \App\Notifications\EnrollmentConfirmation($enrollment));

    return response()->json([
        'success' => true,
        'message' => __('Thank you! Your enrollment has been received.'),
        'student_id' => $student->id,
        'enrollment_id' => $enrollment->id,
    ]);
}

// ...

/**
 * إرسال إشعار فوري للمديرين عند تسجيل طالب جديد
 */
protected function notifyAdminsAboutNewEnrollment($enrollment)
{
    // ✅ حسب ذاكرتك: "إشعارات تُرسل إلى sales employee و admin"
    // نستهدف:
    // - السوبر أدمن
    // - أي مدير لديه دور يحتوي على صلاحية 'view_enrollments' أو 'receive_enrollment_notifications'
    // - أو مَن وظيفته تحتوي على كلمة "sales"

    $admins = Admin::where('is_active', true)
        ->where(function ($query) {
            $query->where('is_super_admin', true)
                  ->orWhere('position', 'LIKE', '%sales%')
                  ->orWhereHas('roles.permissions', function ($q) {
                      $q->where('slug', 'view_enrollments')
                        ->orWhere('slug', 'receive_enrollment_notifications');
                  });
        })
        ->get();

    // ⚠️ تأكد من وجود Admins (لتجنب errors فارغة)
    if ($admins->isNotEmpty()) {
        foreach ($admins as $admin) {
            $admin->notify(new NewEnrollmentNotification($enrollment));
        }
    }

    // ✅ سجل في Log لأغراض التدقيق
    \Log::info('New enrollment notification sent', [
        'enrollment_id' => $enrollment->id,
        'student_email' => $enrollment->student->email,
        'notified_admins_count' => $admins->count(),
        'admin_emails' => $admins->pluck('email')->toArray(),
    ]);
}
}