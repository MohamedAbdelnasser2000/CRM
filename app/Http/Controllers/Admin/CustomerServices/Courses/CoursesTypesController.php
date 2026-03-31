<?php

namespace App\Http\Controllers\Admin\CustomerServices\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage; // ← لا تنسَ إضافته في أعلى الملف

use Illuminate\Support\Facades\Cache;
use App\Models\CourseType;

class CoursesTypesController extends Controller
{
    // في CoursesTypesController.php
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        $query = CourseType::query();
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $courseTypes = $query->orderBy('order')->paginate(15); // ← هنا التغيير
        return view('Admin.AdminControl.customer-services.CourseTypes.index', compact('admin', 'courseTypes', 'settings'));
    }

    public function create()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.CourseTypes.create', compact('admin', 'settings'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'slug' => 'required|string|max:255|unique:course_types,slug',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp', // ✅ أضف max:2048 لحد 2MB
            'is_active' => 'required|boolean',
            'order' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only([
            'name_en', 'name_ar', 'description_en', 'description_ar',
            'slug', 'is_active', 'order'
        ]);

        // ✅ معالجة رفع الصورة
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('coursesTypes', 'public');
            $data['image'] = $imagePath;
        }

        try {
            CourseType::create($data); // ← استخدم $data وليس $request->only مباشرة
            return redirect()->route('CourseType.index')->with('success', __('Admin.CourseTypeAddedSuccessfully'));
        } catch (\Exception $e) {
            \Log::error('CourseType store failed', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', __('Admin.ErrorOccurred') . ': ' . $e->getMessage());
        }
    }
        

    // في CoursesTypesController.php
    public function edit($id)
    {
        $courseType = CourseType::findOrFail($id);
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        return view('Admin.AdminControl.customer-services.CourseTypes.edit', compact('courseType', 'admin', 'settings'));
    }
 

    public function update(Request $request, $id)
    {
        $courseType = CourseType::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'slug' => 'required|string|max:255|unique:course_types,slug,' . $courseType->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'delete_image' => 'nullable|boolean',
            'is_active' => 'required|boolean',
            'order' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // ✅ ابدأ ببيانات النموذج الأساسية
        $data = $request->only([
            'name_en', 'name_ar', 'description_en', 'description_ar',
            'slug', 'is_active', 'order'
        ]);

        // ✅ معالجة حذف أو استبدال الصورة
        if ($request->boolean('delete_image') && $courseType->image) {
            Storage::disk('public')->delete($courseType->image);
            $data['image'] = null;
        } elseif ($request->hasFile('image')) {
            // حذف الصورة القديمة أولًا
            if ($courseType->image) {
                Storage::disk('public')->delete($courseType->image);
            }
            // رفع الجديدة
            $imagePath = $request->file('image')->store('coursesTypes', 'public');
            $data['image'] = $imagePath;
        }
        // إذا لم يُطلب حذف ولا رُفعت صورة جديدة → $data['image'] لا تُغيّر (أي تبقى كما هي)

        try {
            $courseType->update($data); // ← الآن يتم تمرير $data (التي قد تحتوي على image)
            return redirect()->route('CourseType.index')
                            ->with('success', __('Admin.CourseTypeUpdatedSuccessfully'));
        } catch (\Exception $e) {
            \Log::error('CourseType update failed for ID: ' . $id, ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', __('Admin.ErrorOccurred'));
        }
    }

    
    public function showCoursesForRegisteration( string $slug)
    {
        $settings = Cache::remember('company_info', 86400, fn() => settings::first());
        $courseType = CourseType::with([
            'courses' => function ($q) {
                $q->where('is_active', true)
                  ->withCount(['instances as upcoming_instances_count' => function ($q2) {
                      $q2->where('status', 'open')
                         ->where('start_date', '>=', now()->toDateString());
                  }]);
            },
            'courses.instances' => function ($q) {
                $q->where('is_active', true)
                  ->where('status', 'open')
                  ->where('start_date', '>=', now()->toDateString())
                  ->orderBy('start_date');
            },
            'courses.instances.instructor',
            'courses.instances.room',
        ])->where('slug', $slug)->firstOrFail();

        return view('CoursesRegisteration.showCourses', compact('courseType', 'settings'));
    }

    public function destroy($id)
    {
        try {
            $courseType = CourseType::findOrFail($id); // ← جلب السجل أولًا
            $courseType->delete();
            return redirect()->route('CourseType.index')->with('success', 'تم الحذف بنجاح.');
        } catch (\Exception $e) {
            \Log::error('Delete failed for CourseType ID: ' . $id, ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحذف.');
        }
    }
}