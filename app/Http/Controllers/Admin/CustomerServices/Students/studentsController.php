<?php

namespace App\Http\Controllers\Admin\CustomerServices\Students;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Lead;
use App\Models\Enrollment;
use App\Models\CourseInstance;
use App\Models\LectureStudentTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class studentsController extends Controller
{
    /**
     * عرض قائمة جميع الطلاب (Index)
     */
    public function index(Request $request)
    {
        $query = Student::with(['lead', 'enrollments.courseInstance.course.courseType']);

        // 🔍 فلاتر البحث
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('lead', function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('university')) {
            $query->whereHas('lead', fn($q) => $q->where('university', $request->university));
        }

        if ($request->filled('faculty')) {
            $query->whereHas('lead', fn($q) => $q->where('faculty', $request->faculty));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // 📊 إحصائيات سريعة للـ Dashboard
        $stats = [
            'total' => Student::count(),
            'active' => Student::where('is_active', true)->count(),
            'with_enrollments' => Student::has('enrollments')->count(),
        ];

        $students = $query->latest()->paginate(15)->withQueryString();

        return view('Admin.AdminControl.customer-services.StudentsProfile.index', compact('students', 'stats'));
    }

    /**
     * عرض بروفايل طالب معين
     */
    public function show($studentId)
    {
        $student = Student::with(['lead', 'enrollments.courseInstance.course.courseType'])->findOrFail($studentId);

        $trackings = LectureStudentTracking::with(['lecture.courseInstance.course.courseType', 'lecture.instructor'])
            ->where('student_id', $studentId)
            ->get();

        // 📊 الحسابات
        $totalLectures = $trackings->count();
        $attendedLectures = $trackings->where('is_attended', true)->count();
        $attendancePercentage = $totalLectures > 0 ? round(($attendedLectures / $totalLectures) * 100, 2) : 0;

        $assignmentsWithDueDate = $trackings->filter(fn($t) => $t->lecture->assignment_due_date !== null);
        $submittedAssignments = $assignmentsWithDueDate->filter(fn($t) => $t->submitted_at !== null);
        $assignmentCompletionRate = $assignmentsWithDueDate->count() > 0 
            ? round(($submittedAssignments->count() / $assignmentsWithDueDate->count()) * 100, 2) 
            : 0;

        $gradedAssignments = $trackings->whereNotNull('assignment_grade');
        $averageGrade = $gradedAssignments->count() > 0 
            ? round($gradedAssignments->avg('assignment_grade'), 2) 
            : null;

        // 📚 تجميع حسب الكورس
        $coursesData = $trackings->groupBy('lecture.course_instance_id')->map(function ($items, $courseInstanceId) {
            $first = $items->first();
            return [
                'course_instance_id' => $courseInstanceId,
                'course_name' => $first->lecture->courseInstance->course->title_ar ?? $first->lecture->courseInstance->course->title_en,
                'diploma_name' => $first->lecture->courseInstance->course->diploma?->title_ar ?? $first->lecture->courseInstance->course->diploma?->title_en ?? 'N/A',
                'start_date' => $first->lecture->courseInstance->start_date,
                'end_date' => $first->lecture->courseInstance->end_date,
                'total_lectures' => $items->count(),
                'attended' => $items->where('is_attended', true)->count(),
                'assignments_submitted' => $items->filter(fn($t) => $t->submitted_at !== null)->count(),
                'average_grade' => $items->whereNotNull('assignment_grade')->avg('assignment_grade') 
                    ? round($items->whereNotNull('assignment_grade')->avg('assignment_grade'), 2) : null,
            ];
        });

        // 📅 الجدول الزمني
        $lecturesTimeline = $trackings->sortBy('lecture.start_time')->map(function ($tracking) {
            return [
                'lecture_id' => $tracking->lecture_id,
                'title' => $tracking->lecture->title,
                'date' => $tracking->lecture->start_time,
                'instructor' => $tracking->lecture->instructor?->name ?? 'غير محدد',
                'is_attended' => $tracking->is_attended,
                'attended_at' => $tracking->attended_at,
                'attendance_method' => $tracking->attendance_method,
                'assignment_submitted' => $tracking->submitted_at !== null,
                'submitted_at' => $tracking->submitted_at,
                'grade' => $tracking->assignment_grade,
                'feedback' => $tracking->instructor_feedback,
                'assignment_due_date' => $tracking->lecture->assignment_due_date,
            ];
        });

        return view('Admin.AdminControl.customer-services.StudentsProfile.profile', compact(
            'student', 'attendancePercentage', 'assignmentCompletionRate', 
            'averageGrade', 'totalLectures', 'attendedLectures', 
            'coursesData', 'lecturesTimeline'
        ));
    }
}