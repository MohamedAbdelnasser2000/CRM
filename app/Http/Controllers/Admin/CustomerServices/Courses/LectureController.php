<?php

namespace App\Http\Controllers\Admin\CustomerServices\Courses;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\CourseInstance;
use App\Models\ProgramStage;
use App\Models\Student;
use App\Models\Enrollment;
use App\Models\LectureStudentTracking;
use App\Models\Attachment;
use App\Models\Notification;
use App\Models\Room;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LectureController extends Controller
{
    /**
     * عرض قائمة محاضرات كورس معين (يدعم JSON و View)
     */
    public function index(Request $request, $courseInstanceId, $asView = true)
    {
        $courseInstance = CourseInstance::with('course')->findOrFail($courseInstanceId);
        
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'program_stage_id' => 'nullable|uuid|exists:program_stages,id', // ✅ فلتر المرحلة
            'per_page' => 'nullable|integer|min:1|max:100',
            'format' => 'nullable|in:json,view'
        ]);

        $query = Lecture::with(['instructor', 'room', 'studentTracking', 'programStage'])
            ->where('course_instance_id', $courseInstanceId)
            ->withTrashed();

        if (!empty($validated['search'])) {
            $query->where(function($q) use ($validated) {
                $q->where('title_ar', 'like', "%{$validated['search']}%")
                  ->orWhere('title_en', 'like', "%{$validated['search']}%")
                  ->orWhere('notes', 'like', "%{$validated['search']}%");
            });
        }

        if (!empty($validated['date_from'])) {
            $query->whereDate('start_time', '>=', $validated['date_from']);
        }
        if (!empty($validated['date_to'])) {
            $query->whereDate('start_time', '<=', $validated['date_to']);
        }

        // ✅ فلترة حسب مرحلة البرنامج
        if (!empty($validated['program_stage_id'])) {
            $query->where('program_stage_id', $validated['program_stage_id']);
        }

        $perPage = $validated['per_page'] ?? 15;
        $lectures = $query->orderBy('start_time', 'asc')->paginate($perPage);

        // جلب الطلاب المسجلين في الكورس
        $enrolledStudents = Student::join('leads', 'students.lead_id', '=', 'leads.id')
            ->where('leads.preferred_instance_id', $courseInstanceId)
            ->select('students.*')
            ->get();

        $totalEnrolled = $enrolledStudents->count();

        // ✅ جلب مراحل البرنامج للفلتر
        $programStages = ProgramStage::where('course_id', $courseInstance->course_id)
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $stats = [
            'total_lectures' => $lectures->total(),
            'upcoming_lectures' => $lectures->filter(fn($l) => $l->start_time >= now())->count(),
            'attended_count' => LectureStudentTracking::whereHas('lecture', function($q) use ($courseInstanceId) {
                $q->where('course_instance_id', $courseInstanceId);
            })->where('is_attended', true)->count(),
            'pending_assignments' => LectureStudentTracking::whereHas('lecture', function($q) use ($courseInstanceId) {
                $q->where('course_instance_id', $courseInstanceId);
            })->whereNull('assignment_submission')->count(),
            'total_enrolled' => $totalEnrolled,
        ];

        $format = $validated['format'] ?? null;
        $returnJson = !$asView || $format === 'json' || $request->expectsJson() || $request->ajax();

        if ($returnJson) {
            return response()->json([
                'success' => true,
                'data' => $lectures->map(function($lecture) use ($totalEnrolled) {
                    $trackingData = $lecture->studentTracking;
                    return [
                        'id' => $lecture->id,
                        'title' => $lecture->title,
                        'program_stage' => $lecture->programStage?->title, // ✅ إضافة المرحلة
                        'start_time' => $lecture->start_time?->format('Y-m-d H:i'),
                        'end_time' => $lecture->end_time?->format('Y-m-d H:i'),
                        'duration_minutes' => $lecture->start_time && $lecture->end_time
                            ? $lecture->start_time->diffInMinutes($lecture->end_time)
                            : 0,
                        'room' => $lecture->room?->name,
                        'instructor' => $lecture->instructor?->name,
                        'enrolled_students' => $totalEnrolled,
                        'tracked_students' => $trackingData->count(),
                        'attended_count' => $trackingData->where('is_attended', true)->count(),
                        'submitted_assignments' => $trackingData->whereNotNull('assignment_submission')->count(),
                        'is_deleted' => $lecture->trashed(),
                    ];
                }),
                'stats' => $stats,
                'program_stages' => $programStages, // ✅ إرسال المراحل للفلتر
                'pagination' => [
                    'current_page' => $lectures->currentPage(),
                    'last_page' => $lectures->lastPage(),
                    'total' => $lectures->total(),
                    'per_page' => $lectures->perPage(),
                ]
            ]);
        }

        return view('admin.AdminControl.customer-services.lectures.index', compact(
            'lectures', 'courseInstance', 'stats', 'enrolledStudents', 'totalEnrolled', 'programStages'
        ));
    }

    /**
     * عرض صفحة إنشاء محاضرة جديدة
     */
   public function create(Request $request, $courseInstanceId)
    {
        $courseInstance = CourseInstance::with('course')->findOrFail($courseInstanceId);
        $rooms = Room::where('is_active', true)->get();
        $instructors = Staff::where('deleted_at', null)->get();
        
        $programStages = ProgramStage::where('course_id', $courseInstance->course_id)
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        // ✅ تمرير delivery_mode للـ View
        return view('admin.AdminControl.customer-services.lectures.create', compact(
            'courseInstance', 'rooms', 'instructors', 'programStages'
        ));
    }

    /**
     * إنشاء محاضرة جديدة للكورس
     */
    public function store(Request $request, $courseInstanceId)
    {
        $courseInstance = CourseInstance::with('course')->findOrFail($courseInstanceId);
        
        // ✅ التحقق من delivery_mode لتحديد إذا كانت room_id مطلوبة
        $isOnline = in_array($courseInstance->delivery_mode ?? 'offline', ['online', 'hybrid']);
        $roomRequired = !$isOnline ? 'required|exists:rooms,id' : 'nullable|exists:rooms,id';

        $validator = Validator::make($request->all(), [
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'room_id' => $roomRequired, // ✅ ديناميكي بناءً على delivery_mode
            'instructor_id' => 'nullable|uuid|exists:staff,id', // ✅ مطلوب دائماً
            'program_stage_id' => 'nullable|uuid|exists:program_stages,id', // ✅ اختياري
            'notes' => 'nullable|string',
            'has_assignment' => 'nullable|boolean',
            'assignment_description_ar' => 'nullable|required_if:has_assignment,true|string|max:1000',
            'assignment_description_en' => 'nullable|required_if:has_assignment,true|string|max:1000',
            'assignment_due_date' => 'nullable|required_if:has_assignment,true|date|after:start_time',
            'assignment_max_grade' => 'nullable|required_if:has_assignment,true|numeric|min:0|max:999.99',
            'notify_students' => 'nullable|boolean',
            'custom_notification' => 'nullable|string|max:500'
        ], [
            'room_id.required' => $isOnline 
                ? 'القاعة اختيارية للدورات الأونلاين' 
                : 'يرجى اختيار القاعة للمحاضرة',
            'instructor_id.required' => 'يرجى اختيار المدرب',
            'instructor_id.exists' => 'المدرب المختار غير موجود',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $validated = $validator->validated();
            $admin = Auth::user();

            $lecture = Lecture::create([
                'id' => Str::uuid()->toString(),
                'course_instance_id' => $courseInstanceId,
                'program_stage_id' => $validated['program_stage_id'] ?? null,
                'instructor_id' => $validated['instructor_id'],
                'room_id' => $validated['room_id'] ?? null,
                'title_ar' => $validated['title_ar'],
                'title_en' => $validated['title_en'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'duration_hours' => round(\Carbon\Carbon::parse($validated['start_time'])->diffInMinutes($validated['end_time']) / 60, 2),
                'notes' => $validated['notes'] ?? null,
                'created_by' => $admin->id, // ✅ مطلوب دائماً
            ]);

            if ($validated['has_assignment'] ?? false) {
                $lecture->assignment_description_ar = $validated['assignment_description_ar'];
                $lecture->assignment_description_en = $validated['assignment_description_en'];
                $lecture->assignment_due_date = $validated['assignment_due_date'];
                $lecture->assignment_max_grade = $validated['assignment_max_grade'] ?? 100;
                $lecture->save();
                
                $this->createTrackingRecords($lecture, $courseInstance);
            }

            if ($validated['notify_students'] ?? false) {
                $this->notifyStudentsAboutLecture($lecture, $courseInstance, $validated['custom_notification'] ?? null);
            }

            Cache::forget("course_instance_{$courseInstanceId}_lectures");
            DB::commit();

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lecture created successfully',
                    'data' => $this->formatLectureResponse($lecture),
                    'redirect' => route('lectures.index', ['courseInstanceId' => $courseInstanceId])
                ], 201);
            }

            return redirect()
                ->route('lectures.index', ['courseInstanceId' => $courseInstanceId])
                ->with('success', 'تم إنشاء المحاضرة بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Lecture Store Error: ' . $e->getMessage(), [
                'course_instance_id' => $courseInstanceId,
                'user_id' => Auth::id(),
            ]);

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to create lecture'], 500);
            }
            return back()->with('error', 'فشل إنشاء المحاضرة')->withInput();
        }
    }

    /**
     * عرض تفاصيل محاضرة
     */
    public function show($lectureId, $asView = true)
    {
        $lecture = Lecture::with([
            'courseInstance.course',
            'instructor',
            'room',
            'programStage', // ✅ إضافة علاقة المرحلة
            'studentTracking.student.lead',
            'studentTracking.attachments'
        ])->findOrFail($lectureId);

        $stats = [
            'total_students' => $lecture->studentTracking()->count(),
            'attended' => $lecture->studentTracking()->where('is_attended', true)->count(),
            'not_attended' => $lecture->studentTracking()->where('is_attended', false)->count(),
            'assignments_submitted' => $lecture->studentTracking()
                ->whereNotNull('assignment_submission')->count(),
            'assignments_pending' => $lecture->studentTracking()
                ->whereNull('assignment_submission')->count(),
            'average_grade' => $lecture->studentTracking()
                ->whereNotNull('assignment_grade')->avg('assignment_grade'),
        ];

        $returnJson = !$asView || request()->expectsJson() || request()->ajax();

        if ($returnJson) {
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $lecture->id,
                    'title' => $lecture->title,
                    'program_stage' => $lecture->programStage?->title, // ✅ إضافة المرحلة
                    'start_time' => $lecture->start_time?->format('Y-m-d H:i'),
                    'end_time' => $lecture->end_time?->format('Y-m-d H:i'),
                    'room' => $lecture->room?->name,
                    'instructor' => $lecture->instructor?->name,
                    'notes' => $lecture->notes,
                    'assignment_description' => $lecture->assignment_description,
                    'assignment_due_date' => $lecture->assignment_due_date?->format('Y-m-d H:i'),
                    'assignment_max_grade' => $lecture->assignment_max_grade, // ✅ إضافة الدرجة الكلية
                    'stats' => $stats,
                    'students' => $lecture->studentTracking->map(function($tracking) {
                        return [
                            'tracking_id' => $tracking->id,
                            'student_id' => $tracking->student_id,
                            'student_name' => $tracking->student?->full_name ?? 'Unknown',
                            'email' => $tracking->student?->lead?->email,
                            'phone' => $tracking->student?->lead?->phone,
                            'is_attended' => $tracking->is_attended,
                            'attended_at' => $tracking->attended_at?->format('Y-m-d H:i'),
                            'attendance_method' => $tracking->attendance_method,
                            'assignment_submitted' => !empty($tracking->assignment_submission),
                            'submitted_at' => $tracking->submitted_at?->format('Y-m-d H:i'),
                            'grade' => $tracking->assignment_grade,
                            'max_grade' => $tracking->lecture->assignment_max_grade ?? 100, // ✅ الدرجة الكلية
                            'grade_display' => $tracking->assignment_grade . ' / ' . ($tracking->lecture->assignment_max_grade ?? 100),
                            'feedback' => $tracking->instructor_feedback,
                            'attachments' => $tracking->attachments->map(fn($att) => [
                                'id' => $att->id,
                                'file_name' => $att->file_name,
                                'file_url' => $att->file_url,
                                'uploaded_at' => $att->created_at?->format('Y-m-d H:i'),
                            ]),
                        ];
                    }),
                ]
            ]);
        }

        return view('admin.AdminControl.customer-services.lectures.show', compact('lecture', 'stats'));
    }

    /**
     * عرض صفحة تعديل محاضرة
     */
    public function edit($lectureId)
    {
        $lecture = Lecture::with('courseInstance.course')->findOrFail($lectureId);
        $rooms = Room::where('is_active', true)->get();
        $instructors = Staff::where('deleted_at', null)->get();
        
        // ✅ جلب مراحل البرنامج
        $programStages = ProgramStage::where('course_id', $lecture->courseInstance->course_id)
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('admin.AdminControl.customer-services.lectures.edit', compact(
            'lecture', 'rooms', 'instructors', 'programStages'
        ));
    }

    /**
     * تحديث بيانات المحاضرة
     */
    public function update(Request $request, $lectureId)
    {
        $lecture = Lecture::findOrFail($lectureId);
        $courseInstance = $lecture->courseInstance;
        
        // ✅ التحقق من delivery_mode لتحديد إذا كانت room_id مطلوبة
        $isOnline = in_array($courseInstance->delivery_mode ?? 'offline', ['online', 'hybrid']);
        $roomRequired = !$isOnline ? 'required|exists:rooms,id' : 'nullable|exists:rooms,id';

        $validator = Validator::make($request->all(), [
            'title_ar' => 'sometimes|required|string|max:255',
            'title_en' => 'sometimes|required|string|max:255',
            'start_time' => 'sometimes|required|date',
            'end_time' => 'sometimes|required|date|after:start_time',
            'room_id' => $roomRequired,
            'instructor_id' => 'required|uuid|exists:staff,id',
            'program_stage_id' => 'nullable|uuid|exists:program_stages,id',
            'notes' => 'nullable|string',
            'has_assignment' => 'nullable|boolean',
            'assignment_description_ar' => 'nullable|required_if:has_assignment,true|string|max:1000',
            'assignment_description_en' => 'nullable|required_if:has_assignment,true|string|max:1000',
            'assignment_due_date' => 'nullable|required_if:has_assignment,true|date',
            'assignment_max_grade' => 'nullable|required_if:has_assignment,true|numeric|min:0|max:999.99',
            'notify_changes' => 'nullable|boolean',
        ], [
            'room_id.required' => $isOnline 
                ? 'القاعة اختيارية للدورات الأونلاين' 
                : 'يرجى اختيار القاعة للمحاضرة',
            'instructor_id.required' => 'يرجى اختيار المدرب',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $validated = $validator->validated();
            
            $updateData = array_filter($validated, fn($key) => 
                !in_array($key, ['has_assignment', 'notify_changes']), ARRAY_FILTER_USE_KEY
            );
            
            // ✅ حساب duration_hours
            if (isset($validated['start_time']) || isset($validated['end_time'])) {
                $startTime = $validated['start_time'] ?? $lecture->start_time;
                $endTime = $validated['end_time'] ?? $lecture->end_time;
                $updateData['duration_hours'] = round(\Carbon\Carbon::parse($startTime)->diffInMinutes($endTime) / 60, 2);
            }
            
            $lecture->update($updateData);

            if (isset($validated['assignment_max_grade'])) {
                $lecture->assignment_max_grade = $validated['assignment_max_grade'];
                $lecture->save();
            }

            if (($validated['notify_changes'] ?? false) && !empty($validated['assignment_due_date'])) {
                $this->notifyStudentsAboutUpdate($lecture, 'assignment_due_date_changed');
            }

            Cache::forget("lecture_{$lectureId}_details");
            Cache::forget("course_instance_{$lecture->course_instance_id}_lectures");
            
            DB::commit();

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lecture updated successfully',
                    'data' => $this->formatLectureResponse($lecture)
                ]);
            }

            return redirect()
                ->route('lectures.index', ['courseInstanceId' => $lecture->course_instance_id])
                ->with('success', 'تم تحديث المحاضرة بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Lecture Update Error: ' . $e->getMessage());

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to update lecture'], 500);
            }
            return back()->with('error', 'فشل تحديث المحاضرة')->withInput();
        }
    }

    /**
     * حذف محاضرة (Soft Delete)
     */
    public function destroy($lectureId)
    {
        $lecture = Lecture::findOrFail($lectureId);
        $courseInstanceId = $lecture->course_instance_id;

        try {
            Notification::where('related_type', Lecture::class)
                ->where('related_id', $lectureId)
                ->where('status', 'pending')
                ->update(['status' => 'cancelled']);

            $lecture->delete();

            Cache::forget("course_instance_{$courseInstanceId}_lectures");

            if (request()->ajax() || request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lecture deleted successfully'
                ]);
            }

            return redirect()
                ->route('lectures.index', ['courseInstanceId' => $courseInstanceId])
                ->with('success', 'تم حذف المحاضرة بنجاح');

        } catch (\Exception $e) {
            Log::error('Lecture Delete Error: ' . $e->getMessage());

            if (request()->ajax() || request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to delete lecture'], 500);
            }
            return back()->with('error', 'فشل حذف المحاضرة');
        }
    }

    /**
     * استعادة محاضرة محذوفة
     */
    public function restore($lectureId)
    {
        $lecture = Lecture::withTrashed()->findOrFail($lectureId);
        $courseInstanceId = $lecture->course_instance_id;

        try {
            $lecture->restore();
            Cache::forget("course_instance_{$courseInstanceId}_lectures");

            if (request()->ajax() || request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lecture restored successfully'
                ]);
            }

            return redirect()
                ->route('lectures.index', ['courseInstanceId' => $courseInstanceId])
                ->with('success', 'تم استعادة المحاضرة بنجاح');

        } catch (\Exception $e) {
            if (request()->ajax() || request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to restore lecture'], 500);
            }
            return back()->with('error', 'فشل استعادة المحاضرة');
        }
    }

    // ==================== إدارة الحضور ====================

    /**
     * تأكيد حضور طالب
     */
    public function confirmAttendance(Request $request, $lectureId)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|uuid|exists:students,id',
            'token' => 'nullable|string',
            'method' => 'nullable|in:email_link,manual,qr_code,admin'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        if (!empty($validated['token'])) {
            $expectedToken = md5($validated['student_id'] . $lectureId . config('app.key'));
            if ($validated['token'] !== $expectedToken) {
                return response()->json(['success' => false, 'message' => 'Invalid token'], 403);
            }
        }

        $tracking = LectureStudentTracking::firstOrCreate(
            ['lecture_id' => $lectureId, 'student_id' => $validated['student_id']],
            ['id' => Str::uuid()->toString()]
        );

        $tracking->update([
            'is_attended' => true,
            'attended_at' => now(),
            'attendance_method' => $validated['method'] ?? 'manual',
        ]);

        \App\Models\AttendanceLog::create([
            'id' => Str::uuid()->toString(),
            'student_id' => $validated['student_id'],
            'lecture_id' => $lectureId,
            'action' => 'attended',
            'method' => $tracking->attendance_method,
            'recorded_by' => Auth::user()?->uuid,
            'recorded_at' => now(),
        ]);

        Cache::forget("lecture_{$lectureId}_attendance_stats");

        return response()->json([
            'success' => true,
            'message' => 'Attendance confirmed successfully',
            'data' => [
                'attended_at' => $tracking->attended_at->format('Y-m-d H:i'),
                'method' => $tracking->attendance_method
            ]
        ]);
    }

    /**
     * تحديث حالة الحضور
     */
    public function updateAttendance(Request $request, $lectureId, $trackingId)
    {
        $validator = Validator::make($request->all(), [
            'is_attended' => 'required|boolean',
            'attendance_method' => 'nullable|in:manual,qr_code,admin_override',
            'notes' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $tracking = LectureStudentTracking::with('lecture')
            ->where('id', $trackingId)
            ->where('lecture_id', $lectureId)
            ->firstOrFail();

        $validated = $validator->validated();

        $tracking->update([
            'is_attended' => $validated['is_attended'],
            'attended_at' => $validated['is_attended'] ? now() : null,
            'attendance_method' => $validated['attendance_method'] ?? 'admin_override',
            'admin_notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Attendance status updated',
            'data' => $tracking
        ]);
    }

    // ==================== إدارة الواجبات ====================

    /**
     * تسليم واجب من قبل طالب
     */
    public function submitAssignment(Request $request, $lectureId)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|uuid|exists:students,id',
            'submission_text' => 'nullable|string|max:10000',
            'assignment_file' => 'nullable|file|mimes:pdf,doc,docx,txt,ppt,pptx|max:20480',
            'additional_files' => 'nullable|array',
            'additional_files.*' => 'file|mimes:pdf,doc,docx,txt,ppt,pptx,jpg,png|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();
            $validated = $validator->validated();

            $tracking = LectureStudentTracking::where('lecture_id', $lectureId)
                ->where('student_id', $validated['student_id'])
                ->first();

            if (!$tracking) {
                $tracking = LectureStudentTracking::create([
                    'id' => Str::uuid()->toString(),
                    'lecture_id' => $lectureId,
                    'student_id' => $validated['student_id'],
                    'assignment_status' => 'submitted',
                ]);
            }

            $updateData = [
                'submitted_at' => now(),
                'assignment_status' => 'submitted',
            ];

            if (!empty($validated['submission_text'])) {
                $updateData['assignment_submission'] = $validated['submission_text'];
            }

            if ($request->hasFile('assignment_file')) {
                $file = $request->file('assignment_file');
                $path = $file->store("assignments/{$lectureId}", 'public');
                
                Attachment::create([
                    'id' => Str::uuid()->toString(),
                    'attachable_type' => LectureStudentTracking::class,
                    'attachable_id' => $tracking->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'uploaded_by' => Auth::user()?->uuid,
                ]);

                $updateData['assignment_submission'] = $path;
            }

            if (!empty($validated['additional_files'])) {
                foreach ($validated['additional_files'] as $file) {
                    $path = $file->store("assignments/{$lectureId}/extras", 'public');
                    Attachment::create([
                        'id' => Str::uuid()->toString(),
                        'attachable_type' => LectureStudentTracking::class,
                        'attachable_id' => $tracking->id,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                        'uploaded_by' => Auth::user()?->uuid,
                        'note' => 'additional_file',
                    ]);
                }
            }

            $tracking->update($updateData);
            $this->notifyInstructorAboutSubmission($tracking);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Assignment submitted successfully',
                'data' => [
                    'tracking_id' => $tracking->id,
                    'submitted_at' => $tracking->submitted_at->format('Y-m-d H:i'),
                    'submission_url' => $tracking->assignment_submission,
                    'attachments_count' => $tracking->attachments()->count(),
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Assignment Submit Error: ' . $e->getMessage(), [
                'lecture_id' => $lectureId,
                'student_id' => $request->student_id ?? null
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to submit assignment'], 500);
        }
    }

    /**
     * تقييم واجب الطالب
     */
    public function gradeAssignment(Request $request, $lectureId, $trackingId)
    {
        $validator = Validator::make($request->all(), [
            'grade' => 'nullable|numeric|min:0',
            'feedback' => 'nullable|string|max:2000',
            'status' => 'nullable|in:pending,graded,needs_revision,approved',
            'notify_student' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $tracking = LectureStudentTracking::with(['lecture', 'student.lead'])
            ->where('id', $trackingId)
            ->where('lecture_id', $lectureId)
            ->firstOrFail();

        $validated = $validator->validated();

        // جلب الدرجة الكلية من المحاضرة
        $maxGrade = $tracking->lecture->assignment_max_grade ?? 100;

        // التحقق أن الدرجة المدخلة لا تتجاوز الكلية
        if (!empty($validated['grade']) && $validated['grade'] > $maxGrade) {
            return response()->json([
                'success' => false,
                'message' => "الدرجة المدخلة ({$validated['grade']}) لا يمكن أن تتجاوز الدرجة الكلية ($maxGrade)"
            ], 422);
        }

        $tracking->update([
            'assignment_grade' => $validated['grade'] ?? $tracking->assignment_grade,
            'instructor_feedback' => $validated['feedback'] ?? $tracking->instructor_feedback,
            'assignment_status' => $validated['status'] ?? $tracking->assignment_status,
            'graded_at' => now(),
            'graded_by' => Auth::user()?->uuid,
        ]);

        if ($validated['notify_student'] ?? true) {
            $this->notifyStudentAboutGrade($tracking);
        }

        return response()->json([
            'success' => true,
            'message' => 'Assignment graded successfully',
            'data' => [
                'grade' => $tracking->assignment_grade,
                'max_grade' => $maxGrade,
                'percentage' => $maxGrade ? round(($tracking->assignment_grade / $maxGrade) * 100, 2) : null,
                'grade_display' => "{$tracking->assignment_grade} / {$maxGrade}",
                'feedback' => $tracking->instructor_feedback,
                'status' => $tracking->assignment_status,
                'graded_at' => $tracking->graded_at?->format('Y-m-d H:i'),
            ]
        ]);
    }

    /**
     * تنزيل واجب طالب
     */
    public function downloadAssignment($lectureId, $trackingId)
    {
        $tracking = LectureStudentTracking::with('attachments')
            ->where('id', $trackingId)
            ->where('lecture_id', $lectureId)
            ->firstOrFail();

        if (empty($tracking->assignment_submission) && $tracking->attachments->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No assignment file found'], 404);
        }

        if (filter_var($tracking->assignment_submission, FILTER_VALIDATE_URL)) {
            return response()->json([
                'success' => true,
                'download_url' => $tracking->assignment_submission,
                'file_name' => $tracking->student?->full_name . '_assignment.pdf'
            ]);
        }

        $path = $tracking->assignment_submission;
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download($path,
                $tracking->student?->full_name . '_assignment.pdf');
        }

        return response()->json(['success' => false, 'message' => 'File not found'], 404);
    }

    // ==================== تقارير وإحصائيات ====================

    /**
     * تقرير محاضرة شامل (View)
     */
    public function getLectureReport($lectureId)
    {
        $lecture = Lecture::with([
            'courseInstance.course.courseType',
            'instructor',
            'room',
            'programStage', // ✅ إضافة المرحلة
            'studentTracking.student.lead',
            'studentTracking.attachments'
        ])->findOrFail($lectureId);

        $trackingData = $lecture->studentTracking;

        $stats = [
            'total_enrolled' => $trackingData->count(),
            'attended' => $trackingData->where('is_attended', true)->count(),
            'not_attended' => $trackingData->where('is_attended', false)->count(),
            'attendance_rate' => $trackingData->count() > 0
                ? round(($trackingData->where('is_attended', true)->count() / $trackingData->count()) * 100, 2)
                : 0,
            'submitted' => $trackingData->whereNotNull('assignment_submission')->count(),
            'pending' => $trackingData->whereNull('assignment_submission')->count(),
            'graded' => $trackingData->whereNotNull('assignment_grade')->count(),
            'average_grade' => $trackingData->whereNotNull('assignment_grade')->avg('assignment_grade') ?? 0,
            'submission_rate' => $trackingData->count() > 0
                ? round(($trackingData->whereNotNull('assignment_submission')->count() / $trackingData->count()) * 100, 2)
                : 0,
        ];

        return view('admin.AdminControl.customer-services.lectures.report', compact('lecture', 'trackingData', 'stats'));
    }

    /**
     * تسجيل حضور جماعي + تحديث الواجبات
     */
    public function bulkAttendance(Request $request, $lectureId)
    {
        $validator = Validator::make($request->all(), [
            'students' => 'required|array',
            'students.*.tracking_id' => 'required|uuid|exists:lecture_student_tracking,id',
            'students.*.is_attended' => 'required|boolean',
            'students.*.assignment_submitted' => 'nullable|boolean',
            'students.*.assignment_grade' => 'nullable|numeric|min:0|max:999.99', // ✅ تعديل للحد الأقصى
            'students.*.instructor_feedback' => 'nullable|string|max:1000',
            'method' => 'nullable|in:manual,qr_code,admin_bulk',
            'update_assignments' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();
            $validated = $validator->validated();
            $updateAssignments = $validated['update_assignments'] ?? false;
            
            $results = [];
            $summary = ['attended' => 0, 'graded' => 0];

            foreach ($validated['students'] as $studentData) {
                $tracking = LectureStudentTracking::findOrFail($studentData['tracking_id']);

                // تحديث بيانات الحضور
                $tracking->update([
                    'is_attended' => $studentData['is_attended'],
                    'attended_at' => $studentData['is_attended'] ? now() : $tracking->attended_at,
                    'attendance_method' => $validated['method'] ?? 'admin_bulk',
                ]);

                // تحديث بيانات الواجب (إذا تم تفعيل الخيار)
                if ($updateAssignments) {
                    $updateData = [];
                    
                    if ($studentData['assignment_submitted'] ?? false) {
                        $updateData['assignment_submission'] = $tracking->assignment_submission ?? 'admin_marked';
                        $updateData['submitted_at'] = $tracking->submitted_at ?? now();
                        $updateData['assignment_status'] = 'submitted';
                    } else {
                        $updateData['assignment_submission'] = null;
                        $updateData['submitted_at'] = null;
                        $updateData['assignment_status'] = 'pending';
                    }

                    if (!empty($studentData['assignment_grade'])) {
                        // ✅ التحقق من عدم تجاوز الدرجة الكلية
                        $maxGrade = $tracking->lecture->assignment_max_grade ?? 100;
                        $grade = min($studentData['assignment_grade'], $maxGrade);
                        
                        $updateData['assignment_grade'] = $grade;
                        $updateData['graded_at'] = now();
                        $updateData['graded_by'] = Auth::user()?->uuid;
                        $summary['graded']++;
                    }

                    if (!empty($studentData['instructor_feedback'])) {
                        $updateData['instructor_feedback'] = $studentData['instructor_feedback'];
                    }

                    if (!empty($updateData)) {
                        $tracking->update($updateData);
                    }
                }

                if ($tracking->is_attended) {
                    $summary['attended']++;
                }

                $results[] = [
                    'tracking_id' => $tracking->id,
                    'student_name' => $tracking->student?->full_name,
                    'status' => 'updated',
                ];
            }

            DB::commit();
            Cache::forget("lecture_{$lectureId}_attendance_stats");

            return response()->json([
                'success' => true,
                'message' => 'Bulk attendance and assignments updated successfully',
                'data' => $results,
                'summary' => $summary,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk Attendance Error: ' . $e->getMessage(), [
                'lecture_id' => $lectureId,
                'user_id' => Auth::id(),
            ]);

            return response()->json(['success' => false, 'message' => 'Failed to update attendance'], 500);
        }
    }

    /**
     * تقرير محاضرة شامل (JSON API)
     */
    public function getLectureReportApi($lectureId)
    {
        $lecture = Lecture::with([
            'courseInstance.course.courseType',
            'instructor',
            'room',
            'programStage' // ✅ إضافة المرحلة
        ])->findOrFail($lectureId);

        $trackingData = LectureStudentTracking::with(['student.lead', 'attachments'])
            ->where('lecture_id', $lectureId)
            ->get();

        $report = [
            'lecture_info' => [
                'id' => $lecture->id,
                'title' => $lecture->title,
                'program_stage' => $lecture->programStage?->title, // ✅ إضافة المرحلة
                'course' => $lecture->courseInstance?->course?->title,
                'course_type' => $lecture->courseInstance?->course?->courseType?->name,
                'instructor' => $lecture->instructor?->name,
                'schedule' => $lecture->start_time?->format('Y-m-d H:i') . ' - ' . $lecture->end_time?->format('H:i'),
                'room' => $lecture->room?->name,
            ],
            'attendance_summary' => [
                'total_enrolled' => $trackingData->count(),
                'attended' => $trackingData->where('is_attended', true)->count(),
                'not_attended' => $trackingData->where('is_attended', false)->count(),
                'attendance_rate' => $trackingData->count() > 0
                    ? round(($trackingData->where('is_attended', true)->count() / $trackingData->count()) * 100, 2)
                    : 0,
            ],
            'assignments_summary' => [
                'submitted' => $trackingData->whereNotNull('assignment_submission')->count(),
                'pending' => $trackingData->whereNull('assignment_submission')->count(),
                'graded' => $trackingData->whereNotNull('assignment_grade')->count(),
                'average_grade' => $trackingData->whereNotNull('assignment_grade')->avg('assignment_grade') ?? 0,
                'submission_rate' => $trackingData->count() > 0
                    ? round(($trackingData->whereNotNull('assignment_submission')->count() / $trackingData->count()) * 100, 2)
                    : 0,
                'max_grade' => $lecture->assignment_max_grade, // ✅ إضافة الدرجة الكلية
            ],
            'students_details' => $trackingData->map(function($t) use ($lecture) {
                $maxGrade = $lecture->assignment_max_grade ?? 100;
                return [
                    'student_id' => $t->student_id,
                    'name' => $t->student?->full_name ?? 'Unknown',
                    'email' => $t->student?->lead?->email,
                    'phone' => $t->student?->lead?->phone,
                    'attended' => $t->is_attended,
                    'attended_at' => $t->attended_at?->format('Y-m-d H:i'),
                    'assignment_status' => $t->assignment_status,
                    'submitted_at' => $t->submitted_at?->format('Y-m-d H:i'),
                    'grade' => $t->assignment_grade,
                    'max_grade' => $maxGrade,
                    'grade_display' => "{$t->assignment_grade} / {$maxGrade}",
                    'feedback' => $t->instructor_feedback,
                    'attachments' => $t->attachments->map(fn($a) => [
                        'name' => $a->file_name,
                        'url' => $a->file_url,
                        'size' => $a->file_size,
                    ]),
                ];
            }),
        ];

        return response()->json(['success' => true, 'data' => $report]);
    }

    /**
     * تصدير تقرير المحاضرة إلى Excel
     */
    public function exportLectureReport($lectureId, $format = 'excel')
    {
        $lecture = Lecture::with('courseInstance.course')->findOrFail($lectureId);
        $trackingData = LectureStudentTracking::with(['student.lead'])
            ->where('lecture_id', $lectureId)
            ->get();

        if ($format === 'excel') {
            return $this->exportToExcel($lecture, $trackingData);
        }

        return response()->json(['success' => false, 'message' => 'Format not supported'], 400);
    }

    // ==================== دوال مساعدة ====================

    private function formatLectureResponse(Lecture $lecture)
    {
        return [
            'id' => $lecture->id,
            'title' => $lecture->title,
            'program_stage' => $lecture->programStage?->title, // ✅ إضافة المرحلة
            'start_time' => $lecture->start_time?->format('Y-m-d H:i'),
            'end_time' => $lecture->end_time?->format('Y-m-d H:i'),
            'duration_minutes' => $lecture->start_time && $lecture->end_time
                ? $lecture->start_time->diffInMinutes($lecture->end_time)
                : 0,
            'room' => $lecture->room?->name,
            'instructor' => $lecture->instructor?->name,
            'notes' => $lecture->notes,
            'has_assignment' => !empty($lecture->assignment_description),
            'assignment_due_date' => $lecture->assignment_due_date?->format('Y-m-d H:i'),
            'assignment_max_grade' => $lecture->assignment_max_grade, // ✅ إضافة الدرجة الكلية
            'course_instance_id' => $lecture->course_instance_id,
            'program_stage_id' => $lecture->program_stage_id, // ✅ إضافة ID المرحلة
            'created_at' => $lecture->created_at?->format('Y-m-d H:i'),
            'updated_at' => $lecture->updated_at?->format('Y-m-d H:i'),
        ];
    }

    private function createTrackingRecords(Lecture $lecture, CourseInstance $courseInstance)
    {
        $enrollments = Enrollment::where('course_instance_id', $courseInstance->id)
            ->where('enrollment_status', 'active')
            ->with('student')
            ->get();

        foreach ($enrollments as $enrollment) {
            if ($enrollment->student) {
                LectureStudentTracking::firstOrCreate(
                    [
                        'lecture_id' => $lecture->id,
                        'student_id' => $enrollment->student_id,
                    ],
                    [
                        'id' => Str::uuid()->toString(),
                        'is_attended' => false,
                        'assignment_status' => 'pending',
                    ]
                );
            }
        }
    }

    private function notifyStudentsAboutLecture(Lecture $lecture, CourseInstance $courseInstance, $customMessage = null)
    {
        if (!class_exists(\App\Mail\LectureNotification::class)) {
            Log::warning('LectureNotification Mailable does not exist. Skipping email notification.');
            return;
        }

        $enrollments = Enrollment::where('course_instance_id', $courseInstance->id)
            ->where('enrollment_status', 'active')
            ->with(['student.lead'])
            ->get();

        foreach ($enrollments as $enrollment) {
            if ($enrollment->student && $enrollment->student->lead && $enrollment->student->lead->email) {
                $lead = $enrollment->student->lead;
                try {
                    Mail::to($lead->email)
                        ->queue(new \App\Mail\LectureNotification(
                            $lead,
                            $lecture,
                            $courseInstance,
                            $customMessage
                        ));
                    
                    \App\Models\NotificationLog::create([
                        'id' => Str::uuid()->toString(),
                        'recipient_type' => get_class($lead),
                        'recipient_id' => $lead->id,
                        'type' => 'lecture_created',
                        'channel' => 'email',
                        'related_type' => get_class($lecture),
                        'related_id' => $lecture->id,
                        'sent_at' => now(),
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to send lecture notification to ' . $lead->email . ': ' . $e->getMessage());
                }
            }
        }
    }

    private function notifyInstructorAboutSubmission(LectureStudentTracking $tracking)
    {
        if (!class_exists(\App\Mail\AssignmentSubmitted::class)) {
            return;
        }

        $instructor = $tracking->lecture->instructor;
        if ($instructor && $instructor->email) {
            try {
                Mail::to($instructor->email)
                    ->queue(new \App\Mail\AssignmentSubmitted(
                        $instructor,
                        $tracking,
                        $tracking->lecture
                    ));
            } catch (\Exception $e) {
                Log::error('Failed to send assignment submission notification: ' . $e->getMessage());
            }
        }
    }

    private function notifyStudentAboutGrade(LectureStudentTracking $tracking)
    {
        if (!class_exists(\App\Mail\AssignmentGraded::class)) {
            return;
        }

        $student = $tracking->student;
        if ($student && $student->lead && $student->lead->email) {
            try {
                Mail::to($student->lead->email)
                    ->queue(new \App\Mail\AssignmentGraded(
                        $student->lead,
                        $tracking,
                        $tracking->lecture
                    ));
            } catch (\Exception $e) {
                Log::error('Failed to send assignment grade notification: ' . $e->getMessage());
            }
        }
    }

    private function notifyStudentsAboutUpdate(Lecture $lecture, $updateType)
    {
        if (!class_exists(\App\Mail\LectureUpdated::class)) {
            return;
        }

        $enrollments = Enrollment::where('course_instance_id', $lecture->course_instance_id)
            ->where('enrollment_status', 'active')
            ->with('student.lead')
            ->get();

        foreach ($enrollments as $enrollment) {
            if ($enrollment->student?->lead?->email) {
                try {
                    Mail::to($enrollment->student->lead->email)
                        ->queue(new \App\Mail\LectureUpdated(
                            $enrollment->student->lead,
                            $lecture,
                            $updateType
                        ));
                } catch (\Exception $e) {
                    Log::error('Failed to send lecture update notification: ' . $e->getMessage());
                }
            }
        }
    }

    private function exportToExcel($lecture, $trackingData)
    {
        $data = $trackingData->map(function($t) use ($lecture) {
            $maxGrade = $lecture->assignment_max_grade ?? 100;
            return [
                'Student Name' => $t->student?->full_name ?? 'Unknown',
                'Email' => $t->student?->lead?->email,
                'Phone' => $t->student?->lead?->phone,
                'Attended' => $t->is_attended ? 'Yes' : 'No',
                'Attended At' => $t->attended_at?->format('Y-m-d H:i'),
                'Assignment Submitted' => !empty($t->assignment_submission) ? 'Yes' : 'No',
                'Submitted At' => $t->submitted_at?->format('Y-m-d H:i'),
                'Grade' => $t->assignment_grade,
                'Max Grade' => $maxGrade,
                'Grade Display' => "{$t->assignment_grade} / {$maxGrade}",
                'Feedback' => $t->instructor_feedback,
            ];
        });

        $fileName = "Lecture_{$lecture->id}_Report_" . now()->format('Y-m-d') . '.xlsx';

        return response()->json([
            'success' => true,
            'message' => 'Export feature requires Laravel-Excel package',
            'file_name' => $fileName,
            'preview' => $data->take(5)
        ]);
    }

    // ==================== Aliases ====================

    public function indexView(Request $request, $courseInstanceId)
    {
        return $this->index($request, $courseInstanceId, true);
    }

    public function indexApi(Request $request, $courseInstanceId)
    {
        return $this->index($request, $courseInstanceId, false);
    }

    public function showView($lectureId)
    {
        return $this->show($lectureId, true);
    }

    public function showApi($lectureId)
    {
        return $this->show($lectureId, false);
    }

    /**
     * مزامنة الطلاب المسجلين مع جدول تتبع المحاضرة
     */
    public function syncStudents(Request $request, $lectureId)
    {
        $lecture = Lecture::with('courseInstance')->findOrFail($lectureId);
        
        DB::beginTransaction();
        try {
            $syncedCount = 0;
            
            $enrolledStudents = Student::join('leads', 'students.lead_id', '=', 'leads.id')
                ->where('leads.preferred_instance_id', $lecture->course_instance_id)
                ->select('students.id as student_id')
                ->get();

            foreach ($enrolledStudents as $studentData) {
                $created = LectureStudentTracking::firstOrCreate(
                    ['lecture_id' => $lecture->id, 'student_id' => $studentData->student_id],
                    ['id' => Str::uuid()->toString(), 'is_attended' => false, 'assignment_status' => 'pending']
                );
                if ($created->wasRecentlyCreated) {
                    $syncedCount++;
                }
            }

            DB::commit();
            Cache::forget("lecture_{$lectureId}_attendance_stats");

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Students synced successfully',
                    'new_records' => $syncedCount,
                    'total_tracked' => $lecture->studentTracking()->count()
                ]);
            }

            return back()->with('success', "تمت مزامنة {$syncedCount} طالب جديد");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Sync Students Error: ' . $e->getMessage());
            
            return response()->json(['success' => false, 'message' => 'Failed to sync students'], 500);
        }
    }
}