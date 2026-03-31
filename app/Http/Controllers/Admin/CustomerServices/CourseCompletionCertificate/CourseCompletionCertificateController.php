<?php

namespace App\Http\Controllers\Admin\CustomerServices\CourseCompletionCertificate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Course;
use App\Models\CourseType;
use App\Models\CourseInstance;
use App\Models\LectureStudentTracking;
use App\Models\Staff;
use App\Models\Room;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CourseInstanceExport;
use App\Imports\CourseInstanceImport;
use Barryvdh\DomPDF\Facade\Pdf;

class CourseCompletionCertificateController extends Controller
{
    /**
     * Display a listing of course instances for certificates
     */
    public function index(Request $request)
    {
        // التحقق من الصلاحية
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $query = CourseInstance::with(['course', 'instructor', 'room', 'course.courseType']);

        // 🔍 فلاتر البحث
        if ($request->filled('course_search')) {
            $query->whereHas('course', function($q) use ($request) {
                $q->where(function($sub) use ($request) {
                    $sub->where('title_ar', 'like', '%'.$request->course_search.'%')
                        ->orWhere('title_en', 'like', '%'.$request->course_search.'%');
                });
            });
        }

        if ($request->filled('course_type')) {
            $query->whereHas('course', function($q) use ($request) {
                $q->where('course_type_id', $request->course_type);
            });
        }

        if ($request->filled('instructor_search')) {
            $query->whereHas('instructor', function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->instructor_search.'%');
            });
        }

        if ($request->filled('start_date')) {
            $query->where('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->where('end_date', '<=', $request->end_date);
        }

        // 📊 الترتيب الافتراضي
        $query->orderBy('start_date', 'desc');

        // 📄 التقسيم للصفحات
        $AllCourseInstance = $query->paginate(15)->withQueryString();

        return view('Admin.AdminControl.customer-services.CourseCompletionCertificate.index', compact('AllCourseInstance'));
    }
/**
 * 📊 Export student grades to Excel for a course instance
 */
public function exportStudentGrades($id)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('export_course_instances_assigned_agents')) {
        abort(403, __('Unauthorized access'));
    }

    try {
        $courseInstance = CourseInstance::findOrFail($id);
        $courseTitle = $courseInstance->course->title_ar ?? $courseInstance->course->title_en ?? 'Course';
        $filename = 'Grades_'.Str::slug($courseTitle).'_'.date('Y-m-d').'.xlsx';

        return Excel::download(
            new \App\Exports\StudentGradesExport($id),
            $filename
        );
    } catch (\Exception $e) {
        \Log::error('Student Grades Export Error: '.$e->getMessage());
        return redirect()->back()->with('error', '❌ حدث خطأ أثناء تصدير الملف: '.$e->getMessage());
    }
}
    /**
     * Show the form for creating a new course instance
     */
    public function create()
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('create_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $courses = Course::with('courseType')->orderBy('title_ar')->get();
        $instructors = Staff::where('is_active', 1)->orderBy('name')->get();
        $rooms = Room::where('is_active', 1)->orderBy('name')->get();
        $courseTypes = CourseType::orderBy('name_ar')->get();

        return view('Admin.AdminControl.customer-services.CourseCompletionCertificate.create', compact(
            'courses', 'instructors', 'rooms', 'courseTypes'
        ));
    }

    /**
     * Store a newly created course instance
     */
    public function store(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('create_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'instructor_id' => 'nullable|exists:staff,id',
            'room_id' => 'nullable|exists:rooms,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'max_students' => 'nullable|integer|min:1',
            'status' => 'required|in:scheduled,ongoing,completed,cancelled',
            'notes' => 'nullable|string|max:1000',
        ], [
            'course_id.required' => 'حقل الدورة مطلوب',
            'start_date.after_or_equal' => 'تاريخ البدء يجب أن يكون اليوم أو بعده',
            'end_date.after' => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ البدء',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'يرجى تصحيح الأخطاء أدناه');
        }

        try {
            DB::beginTransaction();

            $courseInstance = CourseInstance::create([
                'course_id' => $request->course_id,
                'instructor_id' => $request->instructor_id,
                'room_id' => $request->room_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'max_students' => $request->max_students,
                'status' => $request->status,
                'notes' => $request->notes,
                'created_by' => Auth::guard('admin')->id(),
            ]);

            DB::commit();

            return redirect()->route('admin.course-completion-certificates.index')
                ->with('success', '✅ تم إضافة دورة بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('CourseInstance Store Error: '.$e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', '❌ حدث خطأ أثناء الحفظ: '.$e->getMessage());
        }
    }

    /**
     * Display the specified course instance
     */
    public function show($id)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('view_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $courseInstance = CourseInstance::with([
            'course', 
            'instructor', 
            'room', 
            'course.courseType',
            'enrollments.student'
        ])->findOrFail($id);

        return view('Admin.AdminControl.customer-services.CourseCompletionCertificate.show', compact('courseInstance'));
    }

    /**
     * Show the form for editing the specified course instance
     */
    public function edit($id)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('edit_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $courseInstance = CourseInstance::findOrFail($id);
        $courses = Course::with('courseType')->orderBy('title_ar')->get();
        $instructors = Staff::where('is_active', 1)->orderBy('name')->get();
        $rooms = Room::where('is_active', 1)->orderBy('name')->get();

        return view('Admin.AdminControl.customer-services.CourseCompletionCertificate.edit', compact(
            'courseInstance', 'courses', 'instructors', 'rooms'
        ));
    }

    /**
     * Update the specified course instance
     */
    public function update(Request $request, $id)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('edit_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $courseInstance = CourseInstance::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'instructor_id' => 'nullable|exists:staff,id',
            'room_id' => 'nullable|exists:rooms,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_students' => 'nullable|integer|min:1',
            'status' => 'required|in:scheduled,ongoing,completed,cancelled',
            'notes' => 'nullable|string|max:1000',
        ], [
            'end_date.after' => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ البدء',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'يرجى تصحيح الأخطاء أدناه');
        }

        try {
            DB::beginTransaction();

            $courseInstance->update([
                'course_id' => $request->course_id,
                'instructor_id' => $request->instructor_id,
                'room_id' => $request->room_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'max_students' => $request->max_students,
                'status' => $request->status,
                'notes' => $request->notes,
                'updated_by' => Auth::guard('admin')->id(),
            ]);

            DB::commit();

            return redirect()->route('admin.course-completion-certificates.index')
                ->with('success', '✅ تم تحديث الدورة بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('CourseInstance Update Error: '.$e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', '❌ حدث خطأ أثناء التحديث: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified course instance
     */
    public function destroy($id)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('delete_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        try {
            $courseInstance = CourseInstance::findOrFail($id);
            
            // ⚠️ تحقق من وجود طلاب مسجلين قبل الحذف
            if ($courseInstance->enrollments && $courseInstance->enrollments->count() > 0) {
                return redirect()->back()->with('error', '❌ لا يمكن حذف الدورة لوجود طلاب مسجلين بها');
            }

            $courseInstance->delete();

            return redirect()->route('admin.course-completion-certificates.index')
                ->with('success', '✅ تم حذف الدورة بنجاح');

        } catch (\Exception $e) {
            \Log::error('CourseInstance Delete Error: '.$e->getMessage());
            
            return redirect()->back()
                ->with('error', '❌ حدث خطأ أثناء الحذف: '.$e->getMessage());
        }
    }

    /**
     * 📤 Export course instances to Excel
     */
    public function export(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('export_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        return Excel::download(
            new CourseInstanceExport($request->all()),
            'course_instances_'.date('Y-m-d').'.xlsx'
        );
    }

    /**
     * 📥 Import course instances from Excel
     */
    public function import(Request $request)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('import_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ], [
            'file.mimes' => 'يرجى رفع ملف Excel صالح (.xlsx أو .xls)',
            'file.max' => 'حجم الملف كبير جداً، الحد الأقصى 10 ميجابايت',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'خطأ في الملف المرفوع');
        }

        try {
            DB::beginTransaction();

            $import = new CourseInstanceImport();
            Excel::import($import, $request->file('file'));

            if ($import->getErrors()->isNotEmpty()) {
                DB::rollBack();
                return redirect()->back()
                    ->with('error', '❌ فشل الاستيراد: '.$import->getErrors()->first());
            }

            DB::commit();

            return redirect()->route('admin.course-completion-certificates.index')
                ->with('success', '✅ تم استيراد '. $import->getSuccessCount() .' سجل بنجاح');

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            DB::rollBack();
            $failures = $e->failures();
            $errors = collect($failures)->map(function($failure) {
                return "الصف {$failure->row()}: ".implode(', ', $failure->errors());
            })->take(5);
            
            return redirect()->back()
                ->with('error', '❌ أخطاء في الملف: '.implode(' | ', $errors->toArray()));
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('CourseInstance Import Error: '.$e->getMessage());
            
            return redirect()->back()
                ->with('error', '❌ حدث خطأ أثناء الاستيراد: '.$e->getMessage());
        }
    }

    /**
     * 🎓 Preview certificate before download
     */
    public function previewCertificate($id)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('generate_course_completion_certificate')) {
            abort(403, __('Unauthorized access'));
        }

        $courseInstance = CourseInstance::with([
            'course', 
            'instructor',
            'course.courseType'
        ])->findOrFail($id);

        $now = \Carbon\Carbon::now();
        $endDate = $courseInstance->end_date ? \Carbon\Carbon::parse($courseInstance->end_date) : null;
        
        if (!$endDate || $now->lt($endDate)) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن إصدار الشهادة قبل انتهاء الدورة'
            ], 400);
        }

        $certificateData = [
            'course_name' => $courseInstance->course ? $courseInstance->course->title : 'غير محدد',
            'course_type' => ($courseInstance->course && $courseInstance->course->courseType) 
                ? $courseInstance->course->courseType->name 
                : 'عام',
            'instructor_name' => $courseInstance->instructor ? $courseInstance->instructor->name : 'غير محدد',
            'start_date' => $courseInstance->start_date ? \Carbon\Carbon::parse($courseInstance->start_date)->format('Y-m-d') : '',
            'end_date' => $courseInstance->end_date ? \Carbon\Carbon::parse($courseInstance->end_date)->format('Y-m-d') : '',
            'completion_date' => $now->format('Y-m-d'),
            'certificate_number' => 'CERT-'.strtoupper(Str::random(8)).'-'.date('Y'),
            'issue_date' => $now->format('d/m/Y'),
        ];

        return response()->json([
            'success' => true,
            'data' => $certificateData
        ]);
    }
 
    /**
     * ✅ دالة مساعدة: حساب أداء الطالب بناءً على تسليم الواجبات
     * 
     * @param CourseInstance $courseInstance
     * @param string $studentId
     * @return array
     */
    /**
 * حساب أداء الطالب في الواجبات بناءً على الدرجة الكلية لكل محاضرة
 * ✅ الآن: يحسب جميع الواجبات حتى لو لم يُسلمها الطالب (تُحسب كـ 0 نقطة)
 */
private function calculateStudentAssignmentPerformance(CourseInstance $courseInstance, $studentId)
{
    $lectures = $courseInstance->lectures()
        ->whereHas('studentTracking', function($q) use ($studentId) {
            $q->where('student_id', $studentId);
        })
        ->with(['studentTracking' => function($q) use ($studentId) {
            $q->where('student_id', $studentId);
        }])
        ->get();

    $totalPoints = 0;      // مجموع النقاط التي حصل عليها الطالب
    $maxPoints = 0;        // مجموع الدرجات الكلية لجميع الواجبات
    $submittedCount = 0;   // عدد الواجبات المُسلمة
    $totalCount = 0;       // إجمالي عدد الواجبات
    $attendedCount = 0;    // عدد المحاضرات التي حضرها الطالب

    foreach ($lectures as $lecture) {
        $tracking = $lecture->studentTracking->first();
        
        if (!$tracking) continue;
        
        // ✅ عدّ المحاضرة في الإجمالي إذا كان لها واجب
        if (!empty($lecture->assignment_description)) {
            $totalCount++;
            
            // ✅ جلب الدرجة الكلية من المحاضرة (الافتراضي 100 إذا لم توجد)
            $maxGrade = $lecture->assignment_max_grade ?? 100;
            $maxPoints += $maxGrade;  // ✅ نضيف الدرجة الكلية دائماً
            
            // ✅ إذا سُلم الواجب وتم تقييمه
            if (!empty($tracking->assignment_submission) && $tracking->assignment_grade !== null) {
                $submittedCount++;
                $totalPoints += $tracking->assignment_grade;  // ✅ نضيف درجة الطالب
            }
            // ✅ إذا سُلم الواجب لكن لم يُقيّم بعد → يُحسب كـ 0 نقطة مؤقتاً
            elseif (!empty($tracking->assignment_submission) && $tracking->assignment_grade === null) {
                $submittedCount++;
                // totalPoints += 0;  // لا نضيف شيئاً (الدرجة 0)
            }
            // ✅ إذا لم يُسلم الواجب → يُحسب كـ 0 نقطة
            else {
                // totalPoints += 0;  // لا نضيف شيئاً (الدرجة 0)
            }
        }
        
        // ✅ حساب الحضور بشكل منفصل
        if ($tracking->is_attended) {
            $attendedCount++;
        }
    }

    // ✅ حساب النسبة المئوية للإنجاز (بناءً على النقاط)
    // إذا كانت maxPoints = 0 (لا توجد واجبات) نرجع 100% أو 0% حسب الرغبة
    $completionPercentage = $maxPoints > 0 
        ? round(($totalPoints / $maxPoints) * 100, 2) 
        : ($totalCount > 0 ? 0 : 100);  // إذا كانت هناك واجبات لكن لم تُقيّم → 0%

    // ✅ حساب متوسط الدرجة كنسبة مئوية (للعرض فقط)
    $averageGrade = $submittedCount > 0 && $maxPoints > 0
        ? round(($totalPoints / $maxPoints) * 100, 2)
        : 0;

    // ✅ نسبة الحضور
    $attendancePercentage = $lectures->count() > 0
        ? round(($attendedCount / $lectures->count()) * 100, 2)
        : 100;

    return [
        'total_points' => $totalPoints,                    // مجموع درجات الطالب
        'max_points' => $maxPoints,                        // مجموع الدرجات الكلية
        'completion_percentage' => $completionPercentage,  // النسبة المئوية للإنجاز
        'average_grade' => $averageGrade,                  // متوسط الدرجة كنسبة مئوية
        'submitted_count' => $submittedCount,              // واجبات مُسلمة
        'total_count' => $totalCount,                      // إجمالي الواجبات
        'attended_count' => $attendedCount,                // محاضرات مُحضرة
        'total_lectures' => $lectures->count(),            // إجمالي المحاضرات
        'attendance_percentage' => $attendancePercentage,  // نسبة الحضور
        'grade_display' => $maxPoints > 0 
            ? "{$totalPoints} / {$maxPoints}" 
            : ($totalCount > 0 ? "0 / {$maxPoints}" : 'N/A'),  // عرض بصيغة "10 / 45"
    ];
}

    /**
     * 📄 Download certificates for ALL enrolled students as single PDF
     */
    /**
 * Download certificates for ALL students in a course instance (Bulk PDF)
 */
public function downloadCertificatesForAllStudents($id)
{
    // ✅ التحقق من الصلاحية
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('generate_course_completion_certificate')) {
        abort(403, __('Unauthorized access'));
    }

    // ✅ تحميل البيانات مع العلاقات
    $courseInstance = CourseInstance::with([
        'course', 
        'instructor',
        'course.courseType',
        'enrollments.student.lead',
        'stages',
        'lectures.studentTracking'  // ✅ إضافة علاقة التتبع
    ])->findOrFail($id);

    $now = \Carbon\Carbon::now();
    $endDate = $courseInstance->end_date ? \Carbon\Carbon::parse($courseInstance->end_date) : null;
    
    // ✅ التحقق من انتهاء الدورة
    if (!$endDate || $now->lt($endDate)) {
        return redirect()->back()->with('error', 'لا يمكن إصدار الشهادات قبل انتهاء الدورة');
    }

    // ✅ تجهيز بيانات البرامج (مرحلة واحدة لجميع الطلاب)
    $programStages = $courseInstance->stages->map(function($stage) {
        return [
            'id' => $stage->id,
            'title' => $stage->title,
            'order' => $stage->pivot->order ?? null,
            'status' => $stage->pivot->status ?? 'not_started',
            'scheduled_start' => $stage->pivot->scheduled_start_date 
                ? \Carbon\Carbon::parse($stage->pivot->scheduled_start_date)->format('d/m/Y') 
                : '',
            'scheduled_end' => $stage->pivot->scheduled_end_date 
                ? \Carbon\Carbon::parse($stage->pivot->scheduled_end_date)->format('d/m/Y') 
                : '',
            'duration_hours' => $stage->pivot->duration_hours ?? 0,
            'completion_percentage' => $stage->pivot->completion_percentage ?? 0,
        ];
    });

    // ✅ جمع جميع الطلاب المسجلين
    $studentsData = [];
    
    foreach ($courseInstance->enrollments as $enrollment) {
        if (!$enrollment->student) continue;

        $student = $enrollment->student;
        $studentName = $student->full_name ?? ($student->lead ? $student->lead->full_name : 'غير محدد');
        $studentId = $student->id;

        // ✅ حساب أداء الطالب (مُحدَّث ليعتمد على assignment_max_grade)
        $studentPerformance = $this->calculateStudentAssignmentPerformance($courseInstance, $studentId);

        // ✅ بيانات الشهادة لكل طالب
        $studentsData[] = [
            'student_name' => $studentName,
            'student_id' => $studentId,
            'total_hours' => $courseInstance->lectures->sum('duration_hours'),
            'course_name' => $courseInstance->course?->title ?? 'غير محدد',
            'instructor_name' => $courseInstance->instructor?->name ?? 'غير محدد',
            'start_date' => $courseInstance->start_date?->format('d/m/Y') ?? '',
            'end_date' => $courseInstance->end_date?->format('d/m/Y') ?? '',
            'certificate_number' => 'CERT-'.strtoupper(Str::random(8)).'-'.date('Y').'-'.$studentId,
            'issue_date' => $now->format('d/m/Y'),
            
            // ✅ بيانات الدرجات المُحدثة
            'total_points' => $studentPerformance['total_points'],
            'max_points' => $studentPerformance['max_points'],
            'grade_display' => $studentPerformance['grade_display'],  // "10 / 45"
            'average_grade' => $studentPerformance['average_grade'],  // 22.22%
            'completion_percentage' => $studentPerformance['completion_percentage'],
            
            // ✅ بيانات الحضور
            'attended_lectures' => $studentPerformance['attended_count'],
            'total_lectures' => $studentPerformance['total_lectures'],
            'attendance_percentage' => $studentPerformance['attendance_percentage'],
            
            // ✅ بيانات المراحل (نفسها لجميع الطلاب)
            'program_stages' => $programStages,
            'total_stages' => $programStages->count(),
            'completed_stages' => $programStages->where('status', 'completed')->count(),
            
            'submitted_assignments' => $studentPerformance['submitted_count'],
            'total_assignments' => $studentPerformance['total_count'],
            
            'company_logo' => Storage::exists('public/logo.png') ? public_path('storage/logo.png') : null,
            'signature_image' => Storage::exists('public/signature.png') ? public_path('storage/signature.png') : null,
        ];
    }

    if (empty($studentsData)) {
        return redirect()->back()->with('error', 'لا يوجد طلاب مسجلين في هذه الدورة');
    }

    // ✅ توليد PDF متعدد الصفحات
    $pdf = Pdf::loadView('Admin.AdminControl.customer-services.CourseCompletionCertificate.certificate_template_bulk', [
        'students_data' => $studentsData,
        'course_instance' => $courseInstance,
    ])
    ->setPaper('A4', 'portrait')
    ->setOption('isRemoteEnabled', true)
    ->setOption('defaultFont', 'Arial');

    $filename = 'Certificates_'.Str::slug($courseInstance->course->title ?? 'course').'_'.date('Y-m-d').'.pdf';

    return $pdf->download($filename);
}
   /**
     * 📄 Download certificate as PDF
     */
    /**
 * 📄 Download certificate as PDF - لطالب واحد
 */
public function downloadCertificate($id, $studentId = null)
{
    if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('generate_course_completion_certificate')) {
        abort(403, __('Unauthorized access'));
    }

    $courseInstance = CourseInstance::with([
        'course', 
        'instructor',
        'course.courseType',
        'enrollments.student.lead',  // ✅ إضافة lead
        'lectures.studentTracking'    // ✅ إضافة التتبع
    ])->findOrFail($id);

    $now = \Carbon\Carbon::now();
    $endDate = $courseInstance->end_date ? \Carbon\Carbon::parse($courseInstance->end_date) : null;
    
    if (!$endDate || $now->lt($endDate)) {
        return redirect()->back()->with('error', 'لا يمكن تحميل الشهادة قبل انتهاء الدورة');
    }

    // ✅ تحديد الطالب (من البارامتر أو أول تسجيل)
    $enrollment = null;
    if ($studentId) {
        $enrollment = $courseInstance->enrollments->firstWhere('student_id', $studentId);
    } else {
        $enrollment = $courseInstance->enrollments->first();
    }

    if (!$enrollment || !$enrollment->student) {
        return redirect()->back()->with('error', 'الطالب غير موجود في هذه الدورة');
    }

    $student = $enrollment->student;
    $studentName = $student->full_name ?? ($student->lead ? $student->lead->full_name : 'غير محدد');

    // ✅ حساب إجمالي الساعات
    $totalHours = $courseInstance->lectures->sum('duration_hours');

    // ✅ حساب أداء الطالب بناءً على الدرجة الكلية
    $studentPerformance = $this->calculateStudentAssignmentPerformance($courseInstance, $student->id);

    // ✅ تجهيز بيانات الشهادة
    $data = [
        'course' => $courseInstance,
        'student_name' => $studentName,
        'student_id' => $student->id,
        'course_name' => $courseInstance->course ? $courseInstance->course->title : 'غير محدد',
        'instructor_name' => $courseInstance->instructor ? $courseInstance->instructor->name : 'غير محدد',
        'start_date' => $courseInstance->start_date ? \Carbon\Carbon::parse($courseInstance->start_date)->format('d/m/Y') : '',
        'end_date' => $courseInstance->end_date ? \Carbon\Carbon::parse($courseInstance->end_date)->format('d/m/Y') : '',
        'total_hours' => $totalHours,
        
        // ✅ بيانات الدرجات المُحدثة
        'total_points' => $studentPerformance['total_points'],
        'max_points' => $studentPerformance['max_points'],
        'grade_display' => $studentPerformance['grade_display'],  // "10 / 15"
        'average_grade' => $studentPerformance['average_grade'],  // النسبة المئوية
        'completion_percentage' => $studentPerformance['completion_percentage'],
        
        'certificate_number' => 'CERT-'.strtoupper(Str::random(8)).'-'.date('Y').'-'.$student->id,
        'issue_date' => $now->format('d/m/Y'),
        'company_logo' => Storage::exists('public/logo.png') ? public_path('storage/logo.png') : null,
        'signature_image' => Storage::exists('public/signature.png') ? public_path('storage/signature.png') : null,
    ];

    \Log::info('Certificate Generation', [
        'course_instance_id' => $id,
        'student_id' => $student->id,
        'grade_display' => $data['grade_display'],
        'average_grade' => $data['average_grade'],
    ]);

    $pdf = Pdf::loadView('Admin.AdminControl.customer-services.CourseCompletionCertificate.certificate_template', $data)
        ->setPaper('A4', 'portrait')
        ->setOption('isRemoteEnabled', true)
        ->setOption('defaultFont', 'Arial');

    $filename = 'Certificate_'.Str::slug($data['course_name']).'_'.$data['certificate_number'].'.pdf';

    return $pdf->download($filename);
}
    /**
     * 🔄 Restore soft-deleted course instance
     */
    public function restore($id)
    {
        if (!Auth::guard('admin')->check() || !Auth::guard('admin')->user()->can('delete_course_instances_assigned_agents')) {
            abort(403, __('Unauthorized access'));
        }

        try {
            $courseInstance = CourseInstance::withTrashed()->findOrFail($id);
            $courseInstance->restore();

            return redirect()->route('admin.course-completion-certificates.index')
                ->with('success', '✅ تم استعادة الدورة بنجاح');

        } catch (\Exception $e) {
            \Log::error('CourseInstance Restore Error: '.$e->getMessage());
            
            return redirect()->back()
                ->with('error', '❌ حدث خطأ أثناء الاستعادة: '.$e->getMessage());
        }
    }

    /**
     * 📋 Get course instances for AJAX/DataTable
     */
    public function getData(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $query = CourseInstance::with(['course', 'instructor', 'room']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('course', function($sub) use ($search) {
                    $sub->where('title_ar', 'like', '%'.$search.'%')
                        ->orWhere('title_en', 'like', '%'.$search.'%');
                })
                ->orWhereHas('instructor', function($sub) use ($search) {
                    $sub->where('name', 'like', '%'.$search.'%');
                });
            });
        }

        $instances = $query->orderBy('start_date', 'desc')->get();

        return response()->json([
            'data' => $instances->map(function($instance) {
                return [
                    'id' => $instance->id,
                    'course_name' => $instance->course ? $instance->course->title : 'غير محدد',
                    'instructor_name' => $instance->instructor ? $instance->instructor->name : 'غير محدد',
                    'room_name' => $instance->room ? $instance->room->name : 'غير محدد',
                    'start_date' => $instance->start_date ? \Carbon\Carbon::parse($instance->start_date)->format('Y-m-d') : '-',
                    'end_date' => $instance->end_date ? \Carbon\Carbon::parse($instance->end_date)->format('Y-m-d') : '-',
                    'status' => $instance->status,
                    'status_label' => $this->getStatusLabel($instance),
                ];
            })
        ]);
    }

    /**
     * Helper: Get status label with badge class
     */
    private function getStatusLabel($instance)
    {
        $now = \Carbon\Carbon::now();
        $startDate = $instance->start_date ? \Carbon\Carbon::parse($instance->start_date) : null;
        $endDate = $instance->end_date ? \Carbon\Carbon::parse($instance->end_date) : null;

        if (!$startDate) {
            return ['text' => 'مجدول', 'class' => 'bg-secondary'];
        } elseif ($now->lt($startDate)) {
            return ['text' => 'قريباً', 'class' => 'bg-warning text-dark'];
        } elseif ($endDate && $now->between($startDate, $endDate)) {
            return ['text' => 'جاري التنفيذ', 'class' => 'bg-primary'];
        } elseif ($endDate && $now->gt($endDate)) {
            return ['text' => 'مكتمل', 'class' => 'bg-success'];
        } else {
            return ['text' => 'معلق', 'class' => 'bg-secondary'];
        }
    }
}