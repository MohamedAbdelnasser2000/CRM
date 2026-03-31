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

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        $query = Course::with('courseType'); // لعرض نوع الدورة في القائمة
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $courses = $query->latest()->paginate(10);
        return view('Admin.AdminControl.customer-services.courses.index', compact('admin', 'courses', 'settings'));
    }

    public function showCoursesDetailsForRegisteration(string $typeSlug, string $courseSlug)
{
    // التحقق من وجود نوع الدورة (اختياري — لتحسين SEO و404 دقيق)
    $courseType = CourseType::where('slug', $typeSlug)->firstOrFail();
    $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());


    // جلب الدورة + التأكد أنها تنتمي للنوع
    $course = Course::with([
        'courseType',
        'availableInstances.instructor', // ← العلاقة الجديدة
        'availableInstances.room',
        'availableInstances' => function ($q) {
            $q->orderBy('start_date');
        }
    ])
    ->where('slug', $courseSlug)
    ->where('course_type_id', $courseType->id)
    ->firstOrFail();

    return view('CoursesRegisteration.showSpicailCourses', compact('course', 'settings'));
}

    public function create()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        $courseTypes = CourseType::where('is_active', true)->get(); // لأنك تحتاج اختيار نوع الدورة
        return view('Admin.AdminControl.customer-services.courses.create', compact('admin', 'settings', 'courseTypes'));
    }

    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title_ar' => 'required|string|max:255',
        'title_en' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:courses,slug',
        'description_ar' => 'required|string',
        'description_en' => 'required|string',
        'course_type_id' => 'nullable|exists:course_types,id',
        'is_certified' => 'required|boolean',
        'is_active' => 'required|boolean',
        // ✅ إضافة التحقق من الصورة
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp', 
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $data = $request->only([
        'title_ar', 'title_en', 'slug', 'description_ar', 'description_en',
        'objectives_ar', 'objectives_en', 'requirements_ar', 'requirements_en',
        'outcomes_ar', 'outcomes_en', 'course_type_id', 'is_certified', 'is_active'
    ]);

    $data['created_by'] = Auth::guard('admin')->user()->uuid;

    // ✅ معالجة رفع الصورة
    if ($request->hasFile('image')) {
        // حفظ الصورة في مجلد 'public/courses' (يجب أن يكون مرتبطًا بـ storage/app/public/courses)
        $imagePath = $request->file('image')->store('courses', 'public');
        $data['image'] = $imagePath; // سيتم حفظ المسار النسبي مثل: courses/abc123.jpg
    }

    Course::create($data);

    return redirect()->route('courses.index')->with('success', 'تمت إضافة الدورة بنجاح.');
}

    public function edit($id)
    {
        $admin = Auth::guard('admin')->user();
        $course = Course::findOrFail($id);
        $courseTypes = CourseType::where('is_active', true)->get();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.courses.edit', compact('admin', 'course', 'settings', 'courseTypes'));
    }


    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses,slug,' . $course->id,
            'description_ar' => 'required|string',
            'description_en' => 'required|string',
            'course_type_id' => 'nullable|exists:course_types,id',
            'is_certified' => 'required|boolean',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
            'delete_image' => 'nullable|boolean', // لدعم حذف الصورة يدويًا
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only([
            'title_ar', 'title_en', 'slug', 'description_ar', 'description_en',
            'objectives_ar', 'objectives_en', 'requirements_ar', 'requirements_en',
            'outcomes_ar', 'outcomes_en', 'course_type_id', 'is_certified', 'is_active'
        ]);

        // ✅ معالجة الصورة
        if ($request->has('delete_image') && $request->boolean('delete_image') && $course->image) {
            // حذف الصورة القديمة من التخزين
            Storage::disk('public')->delete($course->image);
            $data['image'] = null;
        } elseif ($request->hasFile('image')) {
            // حذف الصورة القديمة أولًا إن وُجدت
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            // رفع الصورة الجديدة
            $imagePath = $request->file('image')->store('courses', 'public');
            $data['image'] = $imagePath;
        }
        // إذا لم تُرفع صورة جديدة ولم يُطلب حذفها → لا تغيّر حقل `image`

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'تم التحديث بنجاح.');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        // حذف الصورة إذا وُجدت
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }

        $course->delete(); // soft delete

        return redirect()->route('courses.index')->with('success', 'تم الحذف بنجاح.');
    }
}