@extends('layouts.Dashboard')

@section('title', '🎓 بروفايل الطالب: ' . ($student->lead->full_name ?? 'غير محدد'))

@section('styles')
<style>
    /* 🔹 تنسيقات خاصة بالبروفايل */
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 1.5rem;
    }
    
    .stat-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.12);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .progress-custom {
        height: 8px;
        border-radius: 4px;
        background-color: #e9ecef;
    }
    
    .timeline-item {
        border-right: 3px solid #667eea;
        padding-right: 1.5rem;
        padding-bottom: 1.5rem;
        position: relative;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        right: -8px;
        top: 0;
        width: 13px;
        height: 13px;
        border-radius: 50%;
        background: #667eea;
        border: 3px solid white;
        box-shadow: 0 0 0 2px #667eea;
    }
    
    .timeline-item.completed::before {
        background: #28a745;
        border-color: white;
        box-shadow: 0 0 0 2px #28a745;
    }
    
    .timeline-item.missed::before {
        background: #dc3545;
        border-color: white;
        box-shadow: 0 0 0 2px #dc3545;
    }
    
    .lecture-card {
        border-radius: 10px;
        border-left: 4px solid #667eea;
        transition: all 0.2s;
    }
    
    .lecture-card:hover {
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-left-color: #764ba2;
    }
    
    .badge-attendance {
        padding: 0.4em 0.8em;
        font-weight: 500;
    }
    
    .grade-badge {
        font-size: 1.1rem;
        font-weight: bold;
        padding: 0.5em 1em;
    }
    
    @media print {
        .no-print { display: none !important; }
        .card { break-inside: avoid; }
        body { background: white; }
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-3 px-md-4">
    
    <!-- 🔹 زر العودة + طباعة -->
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="">الرئيسية</a></li>
                <li class="breadcrumb-item"><a href="{{ route('customer-services.studentsrate.index') }}">الطلاب</a></li>
                <li class="breadcrumb-item active">بروفايل الطالب</li>
            </ol>
        </nav>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-print"></i> طباعة
            </button>
            <a href="{{ route('customer-services.studentsrate.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-right"></i> عودة
            </a>
        </div>
    </div>

    <!-- 🔹 رأس البروفايل -->
    <div class="profile-header">
        <div class="row align-items-center">
            <div class="col-md-3 text-center text-md-end">
                <div class="position-relative d-inline-block">
                    <img src="{{ $student->lead->avatar ?? asset('avatars/default-student.png') }}" 
                         class="rounded-circle border border-4 border-white shadow" 
                         width="120" height="120" 
                         style="object-fit: cover;"
                         alt="{{ $student->lead->full_name ?? 'طالب' }}">
                    @if($student->is_active)
                        <span class="position-absolute bottom-0 end-0 badge bg-success rounded-circle p-2" 
                              title="طالب نشط" style="width:20px;height:20px;"></span>
                    @endif
                </div>
            </div>
            <div class="col-md-6 text-center text-md-start mt-3 mt-md-0">
                <h3 class="mb-1 fw-bold">{{ $student->lead->full_name ?? 'غير محدد' }}</h3>
                <p class="mb-2 opacity-75">
                    <i class="fas fa-hashtag"></i> رقم الطالب: 
                    <code class="bg-white bg-opacity-20 px-2 py-1 rounded">{{ $student->student_id_number ?? 'N/A' }}</code>
                </p>
                <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-3 small">
                    <span><i class="fas fa-envelope"></i> {{ $student->lead->email ?? '-' }}</span>
                    <span><i class="fas fa-phone"></i> {{ $student->lead->phone ?? '-' }}</span>
                    <span><i class="fas fa-university"></i> {{ $student->lead->university ?? '-' }}</span>
                </div>
            </div>
            <div class="col-md-3 text-center text-md-end mt-3 mt-md-0">
                <div class="bg-white bg-opacity-20 rounded p-3">
                    <div class="small opacity-75">حالة الحساب</div>
                    <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-secondary' }} fs-6">
                        {{ $student->is_active ? '✓ نشط' : '✗ غير نشط' }}
                    </span>
                    <div class="mt-2 small">
                        <i class="fas fa-calendar"></i> منذ: 
                        {{ \Carbon\Carbon::parse($student->created_at)->format('Y/m/d') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 📊 بطاقات الإحصائيات الرئيسية -->
    <div class="row g-3 mb-4">
        <!-- نسبة الحضور -->
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body text-center">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h6 class="text-muted mb-2">نسبة الحضور</h6>
                    <h2 class="fw-bold mb-0 {{ $attendancePercentage >= 75 ? 'text-success' : ($attendancePercentage >= 50 ? 'text-warning' : 'text-danger') }}">
                        {{ $attendancePercentage }}%
                    </h2>
                    <small class="text-muted">{{ $attendedLectures }} / {{ $totalLectures }} محاضرة</small>
                    <div class="progress progress-custom mt-2">
                        <div class="progress-bar {{ $attendancePercentage >= 75 ? 'bg-success' : ($attendancePercentage >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                             role="progressbar" 
                             style="width: {{ $attendancePercentage }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- إنجاز الواجبات -->
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body text-center">
                    <div class="stat-icon bg-info bg-opacity-10 text-info mx-auto mb-3">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h6 class="text-muted mb-2">إنجاز الواجبات</h6>
                    <h2 class="fw-bold mb-0 {{ $assignmentCompletionRate >= 80 ? 'text-success' : ($assignmentCompletionRate >= 50 ? 'text-warning' : 'text-danger') }}">
                        {{ $assignmentCompletionRate }}%
                    </h2>
                    <small class="text-muted">واجب مُسلم من الإجمالي</small>
                    <div class="progress progress-custom mt-2">
                        <div class="progress-bar {{ $assignmentCompletionRate >= 80 ? 'bg-success' : ($assignmentCompletionRate >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                             role="progressbar" 
                             style="width: {{ $assignmentCompletionRate }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- متوسط الدرجات -->
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body text-center">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto mb-3">
                        <i class="fas fa-star"></i>
                    </div>
                    <h6 class="text-muted mb-2">متوسط التقييم</h6>
                    <h2 class="fw-bold mb-0 {{ $averageGrade >= 85 ? 'text-success' : ($averageGrade >= 70 ? 'text-warning' : 'text-danger') }}">
                        {{ $averageGrade ?? 'N/A' }}
                    </h2>
                    <small class="text-muted">من 100 درجة</small>
                    @if($averageGrade)
                        <div class="progress progress-custom mt-2">
                            <div class="progress-bar {{ $averageGrade >= 85 ? 'bg-success' : ($averageGrade >= 70 ? 'bg-warning' : 'bg-danger') }}" 
                                 role="progressbar" 
                                 style="width: {{ $averageGrade }}%">
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- إجمالي المحاضرات -->
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body text-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-3">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h6 class="text-muted mb-2">إجمالي المحاضرات</h6>
                    <h2 class="fw-bold mb-0 text-primary">{{ $totalLectures }}</h2>
                    <small class="text-muted">
                        <span class="text-success">{{ $attendedLectures }} حاضر</span> • 
                        <span class="text-danger">{{ $totalLectures - $attendedLectures }} غائب</span>
                    </small>
                    <div class="mt-2">
                        <span class="badge bg-light text-dark border">
                            {{ $lecturesTimeline->where('assignment_submitted', true)->count() }} واجب مُسلم
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 📚 معلومات الكورسات والدبلومة -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="fas fa-book-open text-primary"></i> الكورسات المسجل بها</h5>
            <span class="badge bg-primary rounded-pill">{{ $coursesData->count() }} كورس</span>
        </div>
        <div class="card-body">
            @if($coursesData->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>اسم الكورس</th>
                                <th>الدبلومة</th>
                                <th>تاريخ البداية</th>
                                <th>تاريخ النهاية</th>
                                <th>المحاضرات</th>
                                <th>الحضور</th>
                                <th>الواجبات</th>
                                <th>المتوسط</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($coursesData as $course)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $course['course_name'] }}</div>
                                    <small class="text-muted">ID: {{ substr($course['course_instance_id'], 0, 8) }}...</small>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $course['diploma_name'] }}
                                    </span>
                                </td>
                                <td>
                                    <i class="far fa-calendar text-muted"></i> 
                                    {{ \Carbon\Carbon::parse($course['start_date'])->format('Y/m/d') }}
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($course['end_date'])->format('Y/m/d') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $course['total_lectures'] }}</span>
                                </td>
                                <td>
                                    @php
                                        $attendance = $course['total_lectures'] > 0 
                                            ? round(($course['attended'] / $course['total_lectures']) * 100) 
                                            : 0;
                                    @endphp
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge {{ $attendance >= 75 ? 'bg-success' : ($attendance >= 50 ? 'bg-warning' : 'bg-danger') }}">
                                            {{ $attendance }}%
                                        </span>
                                        <small class="text-muted">{{ $course['attended'] }}/{{ $course['total_lectures'] }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $course['assignments_submitted'] == $course['total_lectures'] ? 'bg-success' : 'bg-warning' }}">
                                        {{ $course['assignments_submitted'] }}/{{ $course['total_lectures'] }}
                                    </span>
                                </td>
                                <td>
                                    @if($course['average_grade'])
                                        <span class="grade-badge {{ $course['average_grade'] >= 85 ? 'text-success' : ($course['average_grade'] >= 70 ? 'text-warning' : 'text-danger') }}">
                                            {{ $course['average_grade'] }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-book fa-3x mb-3 opacity-25"></i>
                    <p class="mb-0">لا يوجد كورسات مسجل بها هذا الطالب حتى الآن</p>
                </div>
            @endif
        </div>
    </div>

    <!-- 📅 الجدول الزمني للمحاضرات -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="fas fa-calendar-alt text-primary"></i> سجل المحاضرات والواجبات</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-secondary" onclick="filterTimeline('all')">
                    <i class="fas fa-list"></i> الكل
                </button>
                <button class="btn btn-sm btn-outline-success" onclick="filterTimeline('attended')">
                    <i class="fas fa-check"></i> حاضر
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="filterTimeline('absent')">
                    <i class="fas fa-times"></i> غائب
                </button>
            </div>
        </div>
        <div class="card-body">
            @if($lecturesTimeline->count() > 0)
                <div class="timeline">
                    @foreach($lecturesTimeline as $lecture)
                    <div class="timeline-item {{ $lecture['is_attended'] ? 'completed' : ($lecture['assignment_due_date'] && \Carbon\Carbon::parse($lecture['assignment_due_date'])->isPast() && !$lecture['assignment_submitted'] ? 'missed' : '') }}"
                         data-status="{{ $lecture['is_attended'] ? 'attended' : 'absent' }}">
                        
                        <div class="lecture-card bg-light p-3">
                            <div class="row align-items-start">
                                <!-- التاريخ والعنوان -->
                                <div class="col-lg-4 mb-3 mb-lg-0">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge {{ $lecture['is_attended'] ? 'bg-success' : 'bg-danger' }} badge-attendance">
                                            {{ $lecture['is_attended'] ? '✓ حاضر' : '✗ غائب' }}
                                        </span>
                                        @if($lecture['attendance_method'])
                                            <small class="text-muted">({{ $lecture['attendance_method'] }})</small>
                                        @endif
                                    </div>
                                    <h6 class="fw-bold mb-1">{{ $lecture['title'] }}</h6>
                                    <div class="small text-muted">
                                        <i class="far fa-clock"></i> 
                                        {{ \Carbon\Carbon::parse($lecture['date'])->format('d/m/Y H:i') }}
                                    </div>
                                    @if($lecture['attended_at'] && $lecture['is_attended'])
                                        <div class="small text-success">
                                            <i class="fas fa-sign-in-alt"></i> سجل الحضور: 
                                            {{ \Carbon\Carbon::parse($lecture['attended_at'])->format('H:i') }}
                                        </div>
                                    @endif
                                </div>

                                <!-- المحاضر -->
                                <div class="col-lg-2 mb-3 mb-lg-0">
                                    <div class="small text-muted mb-1">المحاضر</div>
                                    <div class="fw-medium">
                                        <i class="fas fa-chalkboard-teacher text-primary"></i>
                                        {{ $lecture['instructor'] }}
                                    </div>
                                </div>

                                <!-- الواجب -->
                                <div class="col-lg-3 mb-3 mb-lg-0">
                                    <div class="small text-muted mb-1">حالة الواجب</div>
                                    @if($lecture['assignment_due_date'])
                                        <div class="d-flex align-items-center gap-2">
                                            @if($lecture['assignment_submitted'])
                                                <span class="badge bg-success">✓ مُسلم</span>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($lecture['submitted_at'])->format('d/m') }}
                                                </small>
                                            @else
                                                <span class="badge {{ \Carbon\Carbon::parse($lecture['assignment_due_date'])->isPast() ? 'bg-danger' : 'bg-warning' }}">
                                                    {{ \Carbon\Carbon::parse($lecture['assignment_due_date'])->isPast() ? '✗ متأخر' : '⏳ قيد الانتظار' }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="small {{ \Carbon\Carbon::parse($lecture['assignment_due_date'])->isPast() && !$lecture['assignment_submitted'] ? 'text-danger fw-bold' : 'text-muted' }}">
                                            الموعد: {{ \Carbon\Carbon::parse($lecture['assignment_due_date'])->format('d/m/Y') }}
                                        </div>
                                    @else
                                        <span class="text-muted small">لا يوجد واجب</span>
                                    @endif
                                </div>

                                <!-- الدرجة والملاحظات -->
                                <div class="col-lg-3">
                                    <div class="small text-muted mb-1">التقييم</div>
                                    @if($lecture['grade'] !== null)
                                        <span class="grade-badge {{ $lecture['grade'] >= 85 ? 'text-success' : ($lecture['grade'] >= 70 ? 'text-warning' : 'text-danger') }} bg-light border">
                                            {{ $lecture['grade'] }}/100
                                        </span>
                                    @else
                                        <span class="text-muted small">لم يُقيّم بعد</span>
                                    @endif
                                    
                                    @if($lecture['feedback'])
                                        <div class="mt-2">
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#feedbackModal{{ $lecture['lecture_id'] }}">
                                                <i class="fas fa-comment"></i> عرض الملاحظات
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal ملاحظات المحاضر -->
                    @if($lecture['feedback'])
                    <div class="modal fade" id="feedbackModal{{ $lecture['lecture_id'] }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">📝 ملاحظات المحاضر</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <strong>المحاضرة:</strong> {{ $lecture['title'] }}
                                    </div>
                                    <div class="mb-3">
                                        <strong>التاريخ:</strong> {{ \Carbon\Carbon::parse($lecture['date'])->format('d/m/Y H:i') }}
                                    </div>
                                    <hr>
                                    <p class="mb-0">{{ $lecture['feedback'] }}</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-calendar-times fa-3x mb-3 opacity-25"></i>
                    <p class="mb-0">لا توجد محاضرات مسجلة لهذا الطالب حتى الآن</p>
                </div>
            @endif
        </div>
    </div>

    <!-- 📎 المرفقات (إذا وجدت) -->
    @if($student->attachments?->count() > 0)
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold"><i class="fas fa-paperclip text-primary"></i> المرفقات</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($student->attachments as $attachment)
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-file-alt text-primary fa-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-medium small">{{ $attachment->file_name ?? 'ملف' }}</div>
                                <small class="text-muted">{{ $attachment->file_type ?? 'unknown' }}</small>
                            </div>
                            <a href="{{ $attachment->file_path ?? '#' }}" class="btn btn-sm btn-outline-primary" download>
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
    // 🔹 فلترة الجدول الزمني
    function filterTimeline(status) {
        document.querySelectorAll('.timeline-item').forEach(item => {
            if (status === 'all' || item.dataset.status === status) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
        
        // تحديث حالة الأزرار
        document.querySelectorAll('[onclick^="filterTimeline"]').forEach(btn => {
            btn.classList.remove('btn-primary', 'text-white');
            btn.classList.add('btn-outline-secondary');
        });
        event.currentTarget.classList.remove('btn-outline-secondary');
        event.currentTarget.classList.add('btn-primary', 'text-white');
    }

    // 🔹 تهيئة Bootstrap Tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // 🔹 تفعيل DataTables إذا كان متاحاً
        if (typeof $.fn.DataTable === 'function') {
            // يمكن تفعيله هنا إذا أردت بحث/فرز في الجداول
        }

        // 🔹 تأكيد قبل الحذف (إذا أضفت زر حذف لاحقاً)
        window.confirmDelete = function(id, name) {
            return confirm(`⚠️ هل أنت متأكد من حذف بيانات "${name}"؟\n\nلا يمكن التراجع عن هذا الإجراء!`);
        };
    });

    // 🔹 دالة الطباعة المخصصة
    window.printProfile = function() {
        // إخفاء العناصر غير المرغوب طباعتها
        document.querySelectorAll('.no-print').forEach(el => el.style.display = 'none');
        window.print();
        // إعادتها بعد الطباعة
        setTimeout(() => {
            document.querySelectorAll('.no-print').forEach(el => el.style.display = '');
        }, 500);
    };
</script>
@endpush