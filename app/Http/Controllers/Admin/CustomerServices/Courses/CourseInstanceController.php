<?php

namespace App\Http\Controllers\Admin\CustomerServices\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;

    use Illuminate\Support\Facades\Storage;
use App\Models\Course; // ← اسم النموذج مفرد
use App\Models\CourseType;
use App\Models\CourseInstance;
use App\Models\Instructor;
use App\Models\Room;
use App\Models\Settings;
use App\Models\staff;


class CourseInstanceController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $query = CourseInstance::with(['course', 'instructor', 'room']);

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $instances = $query->latest()->paginate(10);
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view('Admin.AdminControl.customer-services.course-instances.index', compact('admin', 'instances', 'settings'));
    }
    public function showCoursescoDetailz($courseSlug, $instanceId)
{
    $instance = CourseInstance::query()
        ->where('id', $instanceId)
        ->where('is_active', true)
        ->whereHas('course', fn($q) => $q->where('slug', $courseSlug))
        ->with([
            // ✅ تم إضافة الأعمدة الناقصة هنا
            'course:id,title_en,title_ar,description_en,description_ar,objectives_en,objectives_ar,requirements_en,requirements_ar,outcomes_en,outcomes_ar,slug,image',
            'instructor:id,first_name,last_name',
            'room:id,name',
            'lectures:id,course_instance_id,start_time,end_time,title_ar,title_en',
        ])
        ->firstOrFail();

    $settings = Settings::first();
    return view('CoursesRegisteration.CoursescoDetailz', compact('instance', 'settings'));
}

    public function create()
    {
        $admin = Auth::guard('admin')->user();

        $courses = Course::where('is_active', true)->get();

        $instructors = Staff::whereHas('department', function ($query) {
            $query->where('name_en', 'Instructors Department');
        })->get();

        $rooms = Room::where('is_active', true)->get();

        $settings = Cache::remember('company_info', 86400, fn () =>
            \App\Models\Settings::first()
        );

        return view(
            'Admin.AdminControl.customer-services.course-instances.create',
            compact('admin', 'courses', 'instructors', 'rooms', 'settings')
        );
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'instructor_id' => 'nullable|exists:staff,id', // ✏️ تم التعديل هنا
            'room_id' => 'nullable|exists:rooms,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'price' => 'required|numeric|min:0',
            'discounted_price' => 'nullable|numeric|min:0|lt:price',
            'delivery_mode' => 'required|in:online,offline,hybrid',
            'max_students' => [
                'required',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) use ($request) {
                    $roomId = $request->input('room_id');
                    if ($roomId) {
                        $room = Room::find($roomId);
                        if ($room && $value > $room->capacity) {
                            $fail(__('Admin.MaxStudentsCannotExceedRoomCapacity', [
                                'capacity' => $room->capacity
                            ]));
                        }
                    }
                },
            ],
            'min_students' => 'required|integer|min:1',
            'status' => 'required|in:scheduled,open,full,in_progress,completed,cancelled,on_hold',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($validator->passes()) {
            $max = $request->input('max_students');
            $min = $request->input('min_students');

            if ($min > $max) {
                $validator->errors()->add('min_students', __('Admin.MinStudentsCannotExceedMax'));
            }
        }

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only([
            'course_id', 'instructor_id', 'room_id',
            'start_date', 'end_date',
            'price', 'discounted_price',
            'delivery_mode',
            'max_students', 'min_students',
            'status', 'is_featured', 'is_active'
        ]);
    
        $data['created_by'] = Auth::guard('admin')->user()->uuid; // ← لأننا نربط بـ uuid
        $data['enrolled_count'] = 0;

        $courseInstance = CourseInstance::create($data);

        // إرسال إشعار إلى جميع المدراء النشطين
        $admins = \App\Models\Admin::active()->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\NewCourseInstanceCreated($courseInstance));
        }

        return redirect()->route('course-instances.index')
                        ->with('success', __('Admin.CourseInstanceAddedSuccessfully'));
    }

    public function edit($id)
    {
        $admin = Auth::guard('admin')->user();
        $instance = CourseInstance::findOrFail($id);
        $courses = Course::where('is_active', true)->get();
        $instructors = Instructor::where('is_active', true)->get();
        $rooms = Room::where('is_active', true)->get();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view('Admin.AdminControl.customer-services.course-instances.edit', compact('admin', 'instance', 'courses', 'instructors', 'rooms', 'settings'));
    }


    public function update(Request $request, $id)
{
    $instance = CourseInstance::findOrFail($id);

    $validator = Validator::make($request->all(), [
        'course_id' => 'required|exists:courses,id',
        'instructor_id' => 'nullable|exists:staff,id', // ✏️ تم التعديل هنا
        'room_id' => 'nullable|exists:rooms,id',
        'start_date' => 'required|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'price' => 'required|numeric|min:0',
        'discounted_price' => 'nullable|numeric|min:0|lt:price',
        'delivery_mode' => 'required|in:online,offline,hybrid',
        'max_students' => [
            'required',
            'integer',
            'min:1',
            function ($attribute, $value, $fail) use ($request) {
                $roomId = $request->input('room_id');
                if ($roomId) {
                    $room = Room::find($roomId);
                    if ($room && $value > $room->capacity) {
                        $fail(__('Admin.MaxStudentsCannotExceedRoomCapacity', [
                            'capacity' => $room->capacity
                        ]));
                    }
                }
            },
        ],
        'min_students' => 'required|integer|min:1',
        'status' => 'required|in:scheduled,open,full,in_progress,completed,cancelled,on_hold',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ]);

    if ($validator->passes()) {
        $max = $request->input('max_students');
        $min = $request->input('min_students');

        if ($min > $max) {
            $validator->errors()->add('min_students', __('Admin.MinStudentsCannotExceedMax'));
        }
    }

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $data = $request->only([
        'course_id', 'instructor_id', 'room_id',
        'start_date', 'end_date',
        'price', 'discounted_price',
        'delivery_mode',
        'max_students', 'min_students',
        'status', 'is_featured', 'is_active'
        // ⚠️ تم حذف duration_days و duration_hours لأنها غير موجودة في الجدول
    ]);

    $instance->update($data);

    return redirect()->route('course-instances.index')
                     ->with('success', __('Admin.CourseInstanceUpdatedSuccessfully'));
}

    public function destroy($id)
    {
        $instance = CourseInstance::findOrFail($id);
        $instance->delete(); // soft delete

        return redirect()->route('course-instances.index')
                         ->with('success', __('Admin.CourseInstanceDeletedSuccessfully'));
    }
    /**
     * عرض تفاصيل Course Instance
     */
    public function show(CourseInstance $instance)
    {
        // تحميل العلاقات المطلوبة
        $instance->load([
            'course:id,title_ar,title_en,description_ar,description_en,objectives_ar,objectives_en,requirements_ar,requirements_en,outcomes_ar,outcomes_en,course_type_id,is_certified,is_featured,image',
            'course.courseType:id,name',
            'instructor:id,name',
            'room:id,name',
            'stages' => function($q) {
                $q->with('programStage:id,name_ar,name_en')
                  ->orderBy('order');
            }
        ]);

        return view('Admin.AdminControl.Course.course-instances.show', compact('instance'));
    }
}