{{-- resources/views/Admin/AdminControl/customer-services/lectures/show.blade.php --}}
@extends('layouts.Dashboard')

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('admin.profile.show') }}">{{ __('HR.HRDashboard') }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('course-instances.index') }}">{{ __('Admin.CourseInstances') }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('lectures.index', ['courseInstanceId' => $lecture->course_instance_id]) }}">{{ __('Admin.Lectures') }}</a></li>
<li class="breadcrumb-item active">{{ __('Admin.LectureDetails') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- رأس الصفحة -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4>
                        <i class="fas fa-chalkboard-teacher text-primary"></i>
                        {{ $lecture->title }}
                    </h4>
                    <p class="text-muted mb-0">
                        <i class="fas fa-book me-1"></i>
                        {{ $lecture->courseInstance->course->title ?? 'N/A' }}
                        @if($lecture->courseInstance->course->title_ar)
                            <span class="text-secondary mx-2">|</span>
                            <span dir="rtl">{{ $lecture->courseInstance->course->title_ar }}</span>
                        @endif
                    </p>
                </div>
                <div class="d-flex gap-2 mt-2 mt-md-0">
                    <a href="{{ route('lectures.index', ['courseInstanceId' => $lecture->course_instance_id]) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> {{ __('عودة للقائمة') }}
                    </a>
                    @can('edit_lectures')
                    <a href="{{ route('lectures.edit', $lecture->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> {{ __('تعديل') }}
                    </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <!-- إحصائيات سريعة -->
    <div class="row mb-4">
        <div class="col-md-3 col-6">
            <div class="card bg-primary text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h5 class="mb-1">{{ $stats['total_students'] ?? 0 }}</h5>
                    <small>{{ __('إجمالي الطلاب') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h5 class="mb-1">{{ $stats['attended'] ?? 0 }}</h5>
                    <small>{{ __('حضور') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <i class="fas fa-file-alt fa-2x mb-2"></i>
                    <h5 class="mb-1">{{ $stats['assignments_submitted'] ?? 0 }}</h5>
                    <small>{{ __('واجبات مُسلمة') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <i class="fas fa-star fa-2x mb-2"></i>
                    <h5 class="mb-1">
                        {{ number_format($stats['average_grade'] ?? 0, 1) }}
                        @if($lecture->assignment_max_grade)
                            <small class="d-block fs-6">/ {{ $lecture->assignment_max_grade }}</small>
                        @endif
                    </h5>
                    <small>{{ __('متوسط الدرجات') }}</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- معلومات المحاضرة -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> {{ __('معلومات المحاضرة') }}</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5">{{ __('العنوان') }}:</dt>
                        <dd class="col-7">{{ $lecture->title }}</dd>
                        
                        @if($lecture->programStage)
                        <dt class="col-5">{{ __('مرحلة البرنامج') }}:</dt>
                        <dd class="col-7">
                            <span class="badge bg-info text-dark">
                                {{ $lecture->programStage->order }} - {{ $lecture->programStage->title }}
                            </span>
                        </dd>
                        @endif
                        
                        <dt class="col-5">{{ __('البداية') }}:</dt>
                        <dd class="col-7">
                            <i class="far fa-calendar me-1"></i> {{ $lecture->start_time->format('Y-m-d') }}<br>
                            <i class="far fa-clock me-1"></i> {{ $lecture->start_time->format('h:i A') }}
                        </dd>
                        <dt class="col-5">{{ __('النهاية') }}:</dt>
                        <dd class="col-7">{{ $lecture->end_time->format('Y-m-d h:i A') }}</dd>
                        <dt class="col-5">{{ __('المدة') }}:</dt>
                        <dd class="col-7">
                            <span class="badge bg-secondary">{{ $lecture->start_time->diffInMinutes($lecture->end_time) }} {{ __('دقيقة') }}</span>
                        </dd>
                        <dt class="col-5">{{ __('القاعة') }}:</dt>
                        <dd class="col-7">{{ $lecture->room?->name ?? '—' }}</dd>
                        <dt class="col-5">{{ __('المدرب') }}:</dt>
                        <dd class="col-7">{{ $lecture->instructor?->name ?? '—' }}</dd>
                        
                        @if($lecture->assignment_description)
                        <dt class="col-12 mt-3">{{ __('وصف الواجب') }}:</dt>
                        <dd class="col-12">
                            <div class="alert alert-light border small">{{ Str::limit($lecture->assignment_description, 200) }}</div>
                        </dd>
                        @if($lecture->assignment_due_date)
                        <dt class="col-5">{{ __('موعد التسليم') }}:</dt>
                        <dd class="col-7">{{ $lecture->assignment_due_date->format('Y-m-d h:i A') }}</dd>
                        @endif
                        @if($lecture->assignment_max_grade)
                        <dt class="col-5">{{ __('الدرجة الكلية') }}:</dt>
                        <dd class="col-7">
                            <span class="badge bg-warning text-dark">{{ $lecture->assignment_max_grade }} {{ __('درجة') }}</span>
                        </dd>
                        @endif
                        @endif
                        
                        @if($lecture->notes)
                        <dt class="col-12 mt-3">{{ __('ملاحظات') }}:</dt>
                        <dd class="col-12"><p class="text-muted small mb-0">{{ $lecture->notes }}</p></dd>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- إجراءات سريعة -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> {{ __('إجراءات سريعة') }}</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @can('manage_attendance')
                        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#bulkAttendanceModal">
                            <i class="fas fa-users me-1"></i> {{ __('تسجيل حضور وواجبات جماعي') }}
                        </button>
                        @endcan
                        @if($lecture->assignment_description)
                        <a href="{{ route('lectures.report', $lecture->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-chart-bar me-1"></i> {{ __('عرض التقرير') }}
                        </a>
                        @endif
                        <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                            <i class="fas fa-print me-1"></i> {{ __('طباعة') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- قائمة الطلاب -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user-graduate"></i> {{ __('قائمة الطلاب') }}</h5>
                    <span class="badge bg-light text-dark">{{ $lecture->studentTracking->count() }} {{ __('طالب') }}</span>
                </div>
                <div class="card-body">
                    @if($lecture->studentTracking->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <p class="text-muted">{{ __('لا يوجد طلاب مسجلين لهذه المحاضرة') }}</p>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th><th>{{ __('الطالب') }}</th><th>{{ __('البريد') }}</th>
                                    <th class="text-center">{{ __('الحضور') }}</th>
                                    <th class="text-center">{{ __('الواجب') }}</th>
                                    <th class="text-center">{{ __('الدرجة') }}</th>
                                    <th class="text-center">{{ __('الإجراءات') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lecture->studentTracking as $index => $tracking)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $tracking->student?->full_name ?? 'Unknown' }}</strong>
                                        @if($tracking->student?->lead?->phone)
                                        <br><small class="text-muted"><i class="fas fa-phone"></i> {{ $tracking->student->lead->phone }}</small>
                                        @endif
                                    </td>
                                    <td><small>{{ $tracking->student?->lead?->email ?? '—' }}</small></td>
                                    <td class="text-center">
                                        @if($tracking->is_attended)
                                            <span class="badge bg-success"><i class="fas fa-check"></i> {{ __('حاضر') }}</span>
                                            <br><small class="text-muted">{{ $tracking->attended_at?->format('h:i A') }}</small>
                                        @else
                                            <span class="badge bg-danger"><i class="fas fa-times"></i> {{ __('غائب') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if(!empty($tracking->assignment_submission))
                                            <span class="badge bg-info"><i class="fas fa-file-upload"></i> {{ __('مُسلم') }}</span>
                                            <br><small class="text-muted">{{ $tracking->submitted_at?->format('M d') }}</small>
                                        @else
                                            <span class="badge bg-secondary"><i class="fas fa-hourglass"></i> {{ __('قيد الانتظار') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($tracking->assignment_grade !== null)
                                            @php
                                                $maxGrade = $lecture->assignment_max_grade ?? 100;
                                                $percentage = $maxGrade ? round(($tracking->assignment_grade / $maxGrade) * 100, 1) : 0;
                                                $gradeColor = $percentage >= 85 ? 'success' : ($percentage >= 70 ? 'primary' : ($percentage >= 50 ? 'warning' : 'danger'));
                                            @endphp
                                            <span class="badge bg-{{ $gradeColor }} text-white">{{ number_format($tracking->assignment_grade, 1) }} / {{ $maxGrade }}</span>
                                            <br><small class="text-muted">{{ $percentage }}%</small>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#studentModal{{ $tracking->id }}" title="{{ __('التفاصيل') }}"><i class="fas fa-eye"></i></button>
                                            @can('manage_attendance')
                                            <button type="button" class="btn btn-outline-success" onclick="toggleAttendance('{{ $tracking->id }}', {{ $tracking->is_attended ? 'false' : 'true' }})" title="{{ $tracking->is_attended ? __('إلغاء الحضور') : __('تأكيد الحضور') }}"><i class="fas {{ $tracking->is_attended ? 'fa-undo' : 'fa-check' }}"></i></button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                <!-- Modal تفاصيل الطالب -->
                                <div class="modal fade" id="studentModal{{ $tracking->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg"><div class="modal-content">
                                        <div class="modal-header"><h5 class="modal-title">{{ $tracking->student?->full_name ?? 'Unknown' }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6 class="text-primary">{{ __('معلومات الطالب') }}</h6>
                                                    <dl class="row small">
                                                        <dt class="col-4">{{ __('الاسم') }}:</dt><dd class="col-8">{{ $tracking->student?->full_name }}</dd>
                                                        <dt class="col-4">{{ __('البريد') }}:</dt><dd class="col-8">{{ $tracking->student?->lead?->email ?? '—' }}</dd>
                                                        <dt class="col-4">{{ __('الهاتف') }}:</dt><dd class="col-8">{{ $tracking->student?->lead?->phone ?? '—' }}</dd>
                                                    </dl>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6 class="text-primary">{{ __('بيانات المحاضرة') }}</h6>
                                                    <dl class="row small">
                                                        <dt class="col-5">{{ __('الحضور') }}:</dt>
                                                        <dd class="col-7">@if($tracking->is_attended)<span class="text-success">✓ {{ __('حاضر') }}</span>@else<span class="text-danger">✗ {{ __('غائب') }}</span>@endif</dd>
                                                        <dt class="col-5">{{ __('الواجب') }}:</dt>
                                                        <dd class="col-7">@if(!empty($tracking->assignment_submission))<span class="text-success">✓ {{ __('مُسلم') }}</span>@else<span class="text-muted">—</span>@endif</dd>
                                                        @if($tracking->assignment_grade !== null)
                                                            @php $maxGrade = $lecture->assignment_max_grade ?? 100; $percentage = $maxGrade ? round(($tracking->assignment_grade / $maxGrade) * 100, 1) : 0; @endphp
                                                            <dt class="col-5">{{ __('الدرجة') }}:</dt>
                                                            <dd class="col-7"><strong class="text-warning">{{ $tracking->assignment_grade }} / {{ $maxGrade }}</strong><br><small class="text-muted">{{ $percentage }}%</small></dd>
                                                        @endif
                                                    </dl>
                                                </div>
                                            </div>
                                            @if($tracking->instructor_feedback)<hr><h6 class="text-primary">{{ __('ملاحظات المدرب') }}</h6><p class="small text-muted">{{ $tracking->instructor_feedback }}</p>@endif
                                            @if($tracking->attachments->isNotEmpty())<hr><h6 class="text-primary">{{ __('المرفقات') }}</h6>
                                                <div class="list-group list-group-flush small">
                                                    @foreach($tracking->attachments as $attachment)
                                                    <a href="{{ $attachment->file_url }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" download>
                                                        <div><i class="fas fa-file me-2 text-primary"></i>{{ $attachment->file_name }}</div>
                                                        <span class="badge bg-secondary rounded-pill">{{ round($attachment->file_size / 1024, 1) }} KB</span>
                                                    </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('إغلاق') }}</button>
                                            @can('grade_assignments')
                                            @if(!empty($tracking->assignment_submission) && $tracking->assignment_grade === null)
                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#gradeModal{{ $tracking->id }}"><i class="fas fa-star me-1"></i> {{ __('تقييم الواجب') }}</button>
                                            @endif
                                            @endcan
                                        </div>
                                    </div></div>
                                </div>
                                <!-- Modal تقييم الواجب -->
                                @if(!empty($tracking->assignment_submission) && $tracking->assignment_grade === null)
                                <div class="modal fade" id="gradeModal{{ $tracking->id }}" tabindex="-1">
                                    <div class="modal-dialog"><div class="modal-content">
                                        <form action="{{ route('lectures.assignments.grade', [$lecture->id, $tracking->id]) }}" method="POST" id="gradeForm{{ $tracking->id }}">
                                            @csrf @method('PUT')
                                            <div class="modal-header"><h5 class="modal-title">{{ __('تقييم الواجب') }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">{{ __('الدرجة') }} <span class="text-muted">(0 - {{ $lecture->assignment_max_grade ?? 100 }})</span></label>
                                                    <input type="number" name="grade" class="form-control" min="0" max="{{ $lecture->assignment_max_grade ?? 100 }}" step="0.01" placeholder="أدخل الدرجة من {{ $lecture->assignment_max_grade ?? 100 }}" required>
                                                    <small class="text-muted">{{ __('الدرجة الكلية للواجب:') }} <strong>{{ $lecture->assignment_max_grade ?? 100 }}</strong></small>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">{{ __('ملاحظات') }}</label>
                                                    <textarea name="feedback" class="form-control" rows="3" placeholder="{{ __('أضف ملاحظاتك هنا') }}"></textarea>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="notify_student" id="notifyStudent{{ $tracking->id }}" checked>
                                                    <label class="form-check-label" for="notifyStudent{{ $tracking->id }}">{{ __('إشعار الطالب بالتقييم') }}</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('إلغاء') }}</button>
                                                <button type="submit" class="btn btn-warning"><i class="fas fa-save me-1"></i> {{ __('حفظ التقييم') }}</button>
                                            </div>
                                        </form>
                                    </div></div>
                                </div>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ✅ ==================== Modal الحضور والواجبات الجماعي ==================== -->
@can('manage_attendance')
<div class="modal fade" id="bulkAttendanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <form action="{{ route('lectures.attendance.bulk', $lecture->id) }}" 
                  method="POST" 
                  id="bulkAttendanceForm"
                  onsubmit="return validateBulkGrades()">
                @csrf
                
                <!-- Header -->
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-users me-2"></i>
                        {{ __('تسجيل حضور وواجبات جماعي') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                
                <!-- Body -->
                <div class="modal-body">
                    <!-- معلومات سريعة -->
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>{{ $lecture->title }}</strong> | 
                        {{ $lecture->start_time->format('Y-m-d h:i A') }}
                        @if($lecture->assignment_max_grade)
                            | <span class="badge bg-warning text-dark">
                                {{ __('الدرجة الكلية:') }} {{ $lecture->assignment_max_grade }}
                              </span>
                        @endif
                    </div>
                    
                    <!-- أزرار التحكم السريع -->
                    <div class="d-flex flex-wrap gap-2 mb-3 no-print">
                        <button type="button" class="btn btn-sm btn-success" onclick="toggleAllAttendance(true)">
                            <i class="fas fa-check-double"></i> {{ __('الكل حاضر') }}
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="toggleAllAttendance(false)">
                            <i class="fas fa-times-circle"></i> {{ __('الكل غائب') }}
                        </button>
                        @if($lecture->assignment_description)
                        <button type="button" class="btn btn-sm btn-info" onclick="toggleAllSubmissions(true)">
                            <i class="fas fa-file-upload"></i> {{ __('الكل مُسلم') }}
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="toggleAllSubmissions(false)">
                            <i class="fas fa-file"></i> {{ __('الكل غير مُسلم') }}
                        </button>
                        <button type="button" class="btn btn-sm btn-warning" onclick="fillAllGrades()">
                            <i class="fas fa-star"></i> {{ __('ملء الدرجات') }}
                        </button>
                        @endif
                    </div>
                    
                    <!-- جدول الطلاب -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">#</th>
                                    <th>{{ __('الطالب') }}</th>
                                    <th class="text-center" width="8%">
                                        <input type="checkbox" id="checkAllAttendance" 
                                               onchange="toggleAllAttendance(this.checked)" 
                                               title="{{ __('تحديد الكل') }}">
                                        <br><small>{{ __('حضور') }}</small>
                                    </th>
                                    @if($lecture->assignment_description)
                                    <th class="text-center" width="10%">
                                        <input type="checkbox" id="checkAllSubmission" 
                                               onchange="toggleAllSubmissions(this.checked)" 
                                               title="{{ __('تحديد الكل') }}">
                                        <br><small>{{ __('تسليم') }}</small>
                                    </th>
                                    <th class="text-center" width="12%">
                                        {{ __('الدرجة') }} 
                                        <br><small class="text-muted">
                                            (0-{{ $lecture->assignment_max_grade ?? 100 }})
                                        </small>
                                    </th>
                                    <th class="text-center" width="15%">{{ __('ملاحظات المدرب') }}</th>
                                    @endif
                                    <th class="text-center" width="10%">{{ __('آخر تحديث') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lecture->studentTracking as $index => $tracking)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $tracking->student?->full_name ?? 'Unknown' }}</strong>
                                        @if($tracking->student?->lead?->phone)
                                            <br><small class="text-muted">
                                                <i class="fas fa-phone"></i> {{ $tracking->student->lead->phone }}
                                            </small>
                                        @endif
                                    </td>
                                    <!-- ✅ خانة الحضور -->
                                    <td class="text-center">
                                        <input type="checkbox" 
                                               name="attendance[{{ $tracking->id }}]" 
                                               value="1" 
                                               class="form-check-input attendance-checkbox"
                                               {{ $tracking->is_attended ? 'checked' : '' }}
                                               id="att_{{ $tracking->id }}">
                                    </td>
                                    
                                    @if($lecture->assignment_description)
                                    <!-- ✅ خانة تسليم الواجب (يمكن تعديلها في أي وقت) -->
                                    <td class="text-center">
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input type="checkbox" 
                                                   class="form-check-input submission-checkbox"
                                                   name="submission[{{ $tracking->id }}]"
                                                   value="1"
                                                   {{ !empty($tracking->assignment_submission) ? 'checked' : '' }}
                                                   id="sub_{{ $tracking->id }}"
                                                   onchange="toggleGradeField('{{ $tracking->id }}', this.checked)">
                                        </div>
                                    </td>
                                    
                                    <!-- ✅ حقل الدرجة (مفعل دائماً للتحرير) -->
                                    <td class="text-center">
                                        <input type="number" 
                                               name="grades[{{ $tracking->id }}]" 
                                               class="form-control form-control-sm grade-input text-center"
                                               min="0" 
                                               max="{{ $lecture->assignment_max_grade ?? 100 }}"
                                               step="0.01"
                                               placeholder="0"
                                               value="{{ $tracking->assignment_grade ?? '' }}"
                                               title="{{ __('أدخل الدرجة - يمكن التعديل في أي وقت') }}">
                                        @if($tracking->assignment_grade !== null)
                                            <small class="text-success d-block" style="font-size: 10px;">
                                                <i class="fas fa-check"></i> {{ __('مُقيّم') }}
                                            </small>
                                        @endif
                                    </td>
                                    
                                    <!-- ✅ ملاحظات المدرب -->
                                    <td class="text-center">
                                        <input type="text" 
                                               name="feedback[{{ $tracking->id }}]" 
                                               class="form-control form-control-sm"
                                               placeholder="{{ __('ملاحظات...') }}"
                                               value="{{ $tracking->instructor_feedback ?? '' }}"
                                               maxlength="100">
                                    </td>
                                    @endif
                                    
                                    <!-- ✅ آخر تحديث -->
                                    <td class="text-center">
                                        <small class="text-muted">
                                            @if($tracking->updated_at)
                                                {{ \Carbon\Carbon::parse($tracking->updated_at)->format('d/m H:i') }}
                                            @else
                                                -
                                            @endif
                                        </small>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ $lecture->assignment_description ? 6 : 4 }}" 
                                        class="text-center py-4 text-muted">
                                        {{ __('لا يوجد طلاب مسجلين') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- ملاحظات عامة -->
                    <div class="mt-3">
                        <label class="form-label">{{ __('ملاحظات عامة للجلسة') }}</label>
                        <textarea name="bulk_notes" class="form-control" rows="2" 
                                  placeholder="{{ __('أضف ملاحظات عامة لهذه الجلسة') }}"></textarea>
                    </div>
                    
                    <!-- تنبيه هام -->
                    <div class="alert alert-warning mt-3 mb-0 small">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        {{ __('يمكن تعديل الحضور، تسليم الواجب، والدرجات في أي وقت. سيتم حفظ جميع التغييرات عند الضغط على حفظ.') }}
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> {{ __('إلغاء') }}
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> {{ __('حفظ جميع التغييرات') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan
<!-- ✅ ==================== نهاية المودال ==================== -->

@endsection

@push('scripts')
<script>
/**
 * تحديد/إلغاء تحديد جميع خانات الحضور
 */
function toggleAllAttendance(state) {
    document.querySelectorAll('.attendance-checkbox').forEach(checkbox => {
        checkbox.checked = state;
    });
    const checkAll = document.getElementById('checkAllAttendance');
    if(checkAll) checkAll.checked = state;
}

/**
 * تحديد/إلغاء تحديد جميع خانات تسليم الواجب
 */
function toggleAllSubmissions(state) {
    document.querySelectorAll('.submission-checkbox').forEach(checkbox => {
        checkbox.checked = state;
        // تحديث حالة حقل الدرجة المرتبط
        const trackingId = checkbox.id.replace('sub_', '');
        toggleGradeField(trackingId, state);
    });
    const checkAll = document.getElementById('checkAllSubmission');
    if(checkAll) checkAll.checked = state;
}

/**
 * تفعيل/تعطيل حقل الدرجة بناءً على حالة التسليم
 * ✅ ملاحظة: الحقل يبقى مفعلاً دائماً للتحرير حسب الطلب
 */
function toggleGradeField(trackingId, isSubmitted) {
    const gradeInput = document.querySelector(`.grade-input[name="grades[${trackingId}]"]`);
    if(gradeInput) {
        // ✅ نترك الحقل مفعلاً دائماً للسماح بالتعديل في أي وقت
        // إذا أردت تعطيله عند عدم التسليم، ألغِ التعليق التالي:
        // gradeInput.disabled = !isSubmitted;
        gradeInput.classList.toggle('bg-light', !isSubmitted);
    }
}

/**
 * ملء حقل الدرجة بالقيمة القصوى
 */
function fillAllGrades() {
    const maxGrade = {{ $lecture->assignment_max_grade ?? 100 }};
    if(!confirm(`{{ __('هل تريد ملء جميع الدرجات بالقيمة القصوى') }} (${maxGrade})؟`)) {
        return;
    }
    document.querySelectorAll('.grade-input').forEach(input => {
        input.value = maxGrade;
        input.classList.remove('is-invalid');
    });
    showToast(`{{ __('تم ملء الدرجات بالقيمة') }} ${maxGrade}`, 'success');
}

/**
 * التحقق من أن الدرجات لا تتجاوز الدرجة الكلية
 */
function validateBulkGrades() {
    const maxGrade = {{ $lecture->assignment_max_grade ?? 100 }};
    let isValid = true;
    let errorCount = 0;
    
    document.querySelectorAll('.grade-input').forEach(input => {
        if(input.value !== '') {
            const grade = parseFloat(input.value);
            if(grade < 0 || grade > maxGrade) {
                input.classList.add('is-invalid');
                isValid = false;
                errorCount++;
            } else {
                input.classList.remove('is-invalid');
            }
        }
    });
    
    if(!isValid) {
        showToast(`{{ __('يوجد') }} ${errorCount} {{ __('درجة غير صحيحة، يجب أن تكون بين 0 و') }} ${maxGrade}`, 'danger');
        return false;
    }
    
    // تأكيد قبل الإرسال
    const attendedCount = document.querySelectorAll('.attendance-checkbox:checked').length;
    const submittedCount = document.querySelectorAll('.submission-checkbox:checked').length;
    const gradedCount = document.querySelectorAll('.grade-input').filter(input => input.value !== '').length;
    
    if(!confirm(`{{ __('تأكيد الحفظ:') }}\n• ${attendedCount} {{ __('طالب حاضر') }}\n• ${submittedCount} {{ __('واجب مُسلم') }}\n• ${gradedCount} {{ __('درجة مسجلة') }}\n{{ __('هل تريد المتابعة؟') }}`)) {
        return false;
    }
    
    return true;
}

/**
 * عرض رسالة تنبيه صغيرة
 */
function showToast(message, type = 'info') {
    const toastId = 'toast-' + Date.now();
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    let container = document.querySelector('.toast-container');
    if(!container) {
        container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
    }
    
    container.insertAdjacentHTML('beforeend', toastHTML);
    const toastEl = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

/**
 * تفعيل التحقق من الحقول عند الكتابة
 */
document.addEventListener('DOMContentLoaded', function() {
    // التحقق الفوري من الدرجات
    document.querySelectorAll('.grade-input').forEach(input => {
        input.addEventListener('input', function() {
            const maxGrade = {{ $lecture->assignment_max_grade ?? 100 }};
            const value = parseFloat(this.value);
            if(!isNaN(value) && (value < 0 || value > maxGrade)) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    });
    
    // تحديث حالة "تحديد الكل" عند تغيير أي خانة حضور
    document.querySelectorAll('.attendance-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkAll = document.getElementById('checkAllAttendance');
            if(checkAll) {
                const allChecked = Array.from(document.querySelectorAll('.attendance-checkbox')).every(cb => cb.checked);
                checkAll.checked = allChecked;
            }
        });
    });
    
    // تحديث حالة "تحديد الكل" عند تغيير أي خانة تسليم
    document.querySelectorAll('.submission-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkAll = document.getElementById('checkAllSubmission');
            if(checkAll) {
                const allChecked = Array.from(document.querySelectorAll('.submission-checkbox')).every(cb => cb.checked);
                checkAll.checked = allChecked;
            }
        });
    });
    
    // تهيئة حقول الدرجة عند تحميل الصفحة
    document.querySelectorAll('.submission-checkbox').forEach(checkbox => {
        const trackingId = checkbox.id.replace('sub_', '');
        toggleGradeField(trackingId, checkbox.checked);
    });
});

/**
 * تبديل حضور طالب فردي (لزر الإجراءات في الجدول)
 */
function toggleAttendance(trackingId, newStatus) {
    if(!confirm(`{{ __('هل تريد') }} ${newStatus === 'true' ? __('تأكيد الحضور') : __('إلغاء الحضور')}؟`)) {
        return;
    }
    
    fetch(`/admin/lectures/${trackingId}/toggle-attendance`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        },
        body: JSON.stringify({ is_attended: newStatus === 'true' })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message || '{{ __('حدث خطأ') }}', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('{{ __('فشل في تحديث الحالة') }}', 'danger');
    });
}
</script>
@endpush

@push('styles')
<style>
[dir="rtl"] .breadcrumb-item::before { float: right; padding-right: 0.5rem; padding-left: 0; }
.card-header h5 { font-size: 1rem; font-weight: 600; }
dt { font-weight: 600; color: #495057; }
dd { margin-bottom: 0.5rem; }
.badge { font-weight: 500; }
.table td, .table th { vertical-align: middle; }
.modal-content { border-radius: 1rem; }
.toast-container { z-index: 9999; }
.badge.bg-success { background-color: #198754 !important; }
.badge.bg-primary { background-color: #0d6efd !important; }
.badge.bg-warning { background-color: #ffc107 !important; color: #000 !important; }
.badge.bg-danger { background-color: #dc3545 !important; }
.form-switch .form-check-input { width: 2.5em; margin-left: 0; }
.grade-input:disabled { background-color: #f8f9fa !important; cursor: not-allowed; }
@media print { .no-print { display: none !important; } .card { border: none !important; box-shadow: none !important; } }
</style>
@endpush