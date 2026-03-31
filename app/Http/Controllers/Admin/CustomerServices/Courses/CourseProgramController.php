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
use App\Models\ProgramStage;

class CourseProgramController extends Controller
{
    /**
     * عرض جميع البرامج لكورس معين
     */
    public function index($courseInstanceId)
    {
        $courseInstance = CourseInstance::with([
            'stages' => function($query) {
                $query->with('course');
            },
            'course'
        ])->findOrFail($courseInstanceId);

        $availableStages = ProgramStage::where('course_id', $courseInstance->course_id)
            ->active()
            ->whereDoesntHave('courseInstances', function($query) use ($courseInstanceId) {
                $query->where('course_instance_id', $courseInstanceId);
            })
            ->get();

        return view('admin.AdminControl.customer-services.course-programs.index', compact('courseInstance', 'availableStages'));
    }

    /**
     * إنشاء برنامج جديد
     */
    public function createStage(Request $request, $courseInstanceId)
{
    $request->validate([
        'title_ar' => 'required|string|max:255',
        'title_en' => 'required|string|max:255',
        'description_ar' => 'nullable|string',
        'description_en' => 'nullable|string',
        'order' => 'nullable|integer|min:1',
        'scheduled_start_date' => 'required|date', // ✅ جعله إلزامي
        'scheduled_end_date' => 'required|date|after_or_equal:scheduled_start_date', // ✅ جعله إلزامي
    ]);

    $courseInstance = CourseInstance::findOrFail($courseInstanceId);

    $stage = ProgramStage::create([
        'course_id' => $courseInstance->course_id,
        'title_ar' => $request->title_ar,
        'title_en' => $request->title_en,
        'description_ar' => $request->description_ar,
        'description_en' => $request->description_en,
        'order' => $request->order ?? (ProgramStage::where('course_id', $courseInstance->course_id)->max('order') ?? 0) + 1,
        'is_active' => true,
    ]);

    // ✅ تمرير التواريخ الإلزامية
    $courseInstance->addStage($stage->id, [
        'order' => $stage->order,
        'status' => 'not_started',
        'scheduled_start_date' => $request->scheduled_start_date,
        'scheduled_end_date' => $request->scheduled_end_date,
    ]);

    return redirect()->back()->with('success', 'تم إنشاء البرنامج وإضافته للكورس بنجاح');
}

    /**
     * إضافة برنامج إلى الكورس
     */
    public function store(Request $request, $courseInstanceId)
    {
        $request->validate([
            'stage_id' => 'required|exists:program_stages,id',
            'scheduled_start_date' => 'nullable|date',
            'scheduled_end_date' => 'nullable|date|after_or_equal:scheduled_start_date',
            'order' => 'nullable|integer|min:1',
        ]);

        $courseInstance = CourseInstance::findOrFail($courseInstanceId);
        
        $pivotData = $request->only(['scheduled_start_date', 'scheduled_end_date', 'order', 'status']);
        
        if (!isset($pivotData['order'])) {
            $pivotData['order'] = $courseInstance->stages()->count() + 1;
        }

        $courseInstance->addStage($request->stage_id, $pivotData);

        return redirect()->back()->with('success', 'تم إضافة البرنامج بنجاح');
    }

    /**
     * تحديث برنامج في الكورس
     */
    public function update(Request $request, $courseInstanceId, $stageId)
    {
        $request->validate([
            'scheduled_start_date' => 'nullable|date',
            'scheduled_end_date' => 'nullable|date|after_or_equal:scheduled_start_date',
            'status' => 'nullable|in:not_started,in_progress,completed,delayed',
            'order' => 'nullable|integer|min:1',
        ]);

        $courseInstance = CourseInstance::findOrFail($courseInstanceId);
        $courseInstance->updateStage($stageId, $request->all());

        return redirect()->back()->with('success', 'تم تحديث البرنامج بنجاح');
    }

    /**
     * حذف برنامج من الكورس
     */
    public function destroy($courseInstanceId, $stageId)
    {
        $courseInstance = CourseInstance::findOrFail($courseInstanceId);
        $courseInstance->removeStage($stageId);

        return redirect()->back()->with('success', 'تم حذف البرنامج بنجاح');
    }

    /**
     * ترتيب البرامج
     */
    public function reorder(Request $request, $courseInstanceId)
    {
        $request->validate([
            'stage_order' => 'required|array',
            'stage_order.*' => 'required|exists:program_stages,id',
        ]);

        $courseInstance = CourseInstance::findOrFail($courseInstanceId);
        $courseInstance->reorderStages($request->stage_order);

        return response()->json(['success' => true]);
    }

    /**
     * بدء برنامج
     */
    public function startStage($courseInstanceId, $stageId)
    {
        $courseInstance = CourseInstance::findOrFail($courseInstanceId);
        $courseInstance->startStage($stageId);

        return redirect()->back()->with('success', 'تم بدء البرنامج بنجاح');
    }

    /**
     * إكمال برنامج
     */
    public function completeStage($courseInstanceId, $stageId)
    {
        $courseInstance = CourseInstance::findOrFail($courseInstanceId);
        $courseInstance->completeStage($stageId);

        return redirect()->back()->with('success', 'تم إكمال البرنامج بنجاح');
    }

    /**
     * تعليم برنامج كمؤجل
     */
    public function markAsDelayed($courseInstanceId, $stageId)
    {
        $courseInstance = CourseInstance::findOrFail($courseInstanceId);
        $courseInstance->markStageAsDelayed($stageId);

        return redirect()->back()->with('warning', 'تم تعليم البرنامج كمؤجل');
    }

    /**
     * إعادة تعيين برنامج
     */
    public function resetStage($courseInstanceId, $stageId)
    {
        $courseInstance = CourseInstance::findOrFail($courseInstanceId);
        $courseInstance->resetStage($stageId);

        return redirect()->back()->with('success', 'تم إعادة تعيين البرنامج');
    }

    /**
     * إضافة جميع البرامج المتاحة
     */
    public function addAllStages($courseInstanceId)
    {
        $courseInstance = CourseInstance::findOrFail($courseInstanceId);
        
        $availableStages = ProgramStage::where('course_id', $courseInstance->course_id)
            ->active()
            ->whereDoesntHave('courseInstances', function($query) use ($courseInstanceId) {
                $query->where('course_instance_id', $courseInstanceId);
            })
            ->orderBy('order')
            ->get();

        foreach ($availableStages as $stage) {
            $courseInstance->addStage($stage->id, [
                'order' => $stage->order,
                'scheduled_start_date' => null,
                'scheduled_end_date' => null,
            ]);
        }

        return redirect()->back()->with('success', 'تم إضافة جميع البرامج المتاحة بنجاح');
    }
}