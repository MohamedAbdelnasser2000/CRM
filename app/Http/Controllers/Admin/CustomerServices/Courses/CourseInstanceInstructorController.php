<?php

namespace App\Http\Controllers\Admin\CustomerServices\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage; // ← لا تنسَ إضافته في أعلى الملف


use App\Models\CourseInstance;
use App\Models\CourseInstanceInstructor;
use App\Models\Instructor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Models\CourseType;

class CourseInstanceInstructorController extends Controller
{
    /**
     * إضافة مدرب داعم لمثيل مقرر
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $courseInstanceId
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, int $courseInstanceId)
    {
        // التحقق من صحة المدخلات
        $validated = $request->validate([
            'instructor_id' => [
                'required',
                'exists:instructors,id',
                function ($attribute, $value, $fail) use ($courseInstanceId) {
                    // تحقق من عدم التكرار
                    if (CourseInstanceInstructor::where('course_instance_id', $courseInstanceId)
                        ->where('instructor_id', $value)
                        ->exists()) {
                        $fail(__('This instructor is already assigned to this course instance.'));
                    }
                }
            ],
        ]);

        DB::transaction(function () use ($courseInstanceId, $validated) {
            CourseInstanceInstructor::create([
                'course_instance_id' => $courseInstanceId,
                'instructor_id' => $validated['instructor_id'],
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => __('Support instructor added successfully.'),
        ]);
    }

    /**
     * حذف مدرب داعم من مثيل المقرر
     *
     * @param  int  $courseInstanceId
     * @param  int  $instructorId
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(int $courseInstanceId, int $instructorId)
    {
        $record = CourseInstanceInstructor::where('course_instance_id', $courseInstanceId)
            ->where('instructor_id', $instructorId)
            ->firstOrFail();

        $record->delete();

        return response()->json([
            'success' => true,
            'message' => __('Support instructor removed successfully.'),
        ]);
    }

    /**
     * عرض قائمة المدربين الداعمين لمثيل مقرر (للواجهة الإدارية)
     *
     * @param  int  $courseInstanceId
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(int $courseInstanceId)
    {
        $instructors = CourseInstance::findOrFail($courseInstanceId)
            ->supportInstructors()
            ->select('instructors.id', 'instructors.name', 'instructors.image')
            ->get();

        return response()->json($instructors);
    }
}