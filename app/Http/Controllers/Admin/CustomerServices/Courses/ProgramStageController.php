<?php

namespace App\Http\Controllers\Admin\CustomerServices\Courses;

use App\Http\Controllers\Controller;
use App\Models\ProgramStage;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProgramStageController extends Controller
{
    public function __construct()
    {
        // يمكنك إضافة middleware للصلاحيات لاحقًا إذا لزم
    }

    public function indexView()
    {
        $admin = Auth::guard('admin')->user();
        $courses = Course::select('id', 'title_ar', 'title_en')
            ->where('is_active', true)
            ->get();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());

        return view('program-stages.index', compact('admin', 'courses', 'settings'));
    }

    public function createView()
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        $courses = Course::select('id', 'title_ar', 'title_en')
            ->where('is_active', true)
            ->orderBy('title_ar')
            ->get();

        return view('program-stages.create', compact('courses', 'admin', 'settings'));
    }

    public function editView(ProgramStage $programStage)
    {
        $admin = Auth::guard('admin')->user();
        $settings = Cache::remember('company_info', 86400, fn() => \App\Models\Settings::first());
        $courses = Course::select('id', 'title_ar', 'title_en')
            ->where('is_active', true)
            ->orderBy('title_ar')
            ->get();

        return view('program-stages.edit', compact('programStage', 'courses', 'admin', 'settings'));
    }

    public function index(Request $request)
    {
        $courseId = $request->query('course_id');

        $query = ProgramStage::active();

        if ($courseId) {
            $query->forCourse($courseId);
        }

        $stages = $query->with([
            'course:id,title_ar,title_en',
            'creator:uuid,name,email' // ← مهم: استخدم uuid لأن العلاقة على uuid
        ])->get();

        return $this->respond($stages);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'title_ar'  => 'required|string|max:255',
            'title_en'  => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'order'     => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return $this->respondError($validator->errors(), 422);
        }

        $data = $validator->validated();
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return $this->respondError(['auth' => 'Unauthorized'], 403);
        }

        $data['created_by'] = $admin->uuid; // ← تأكد من استخدام uuid

        $stage = ProgramStage::create($data);

        return $this->respond($stage->load('course:id,title_ar,title_en', 'creator:uuid,name'), 201);
    }

    public function show(ProgramStage $programStage)
    {
        $programStage->load([
            'course:id,title_ar,title_en',
            'creator:uuid,name,email'
        ]);

        return $this->respond($programStage);
    }

    public function update(Request $request, ProgramStage $programStage)
    {
        $validator = Validator::make($request->all(), [
            'title_ar'  => 'sometimes|required|string|max:255',
            'title_en'  => 'sometimes|required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'order'     => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return $this->respondError($validator->errors(), 422);
        }

        $programStage->update($validator->validated());

        return $this->respond($programStage->load('course:id,title_ar,title_en', 'creator:uuid,name'));
    }

    public function destroy(ProgramStage $programStage)
    {
        $programStage->delete();
        return $this->respond(null, 204);
    }

    protected function respond($data = null, $status = 200)
    {
        return response()->json($data, $status);
    }

    protected function respondError($errors, $status = 422)
    {
        return response()->json(['errors' => $errors], $status);
    }
}