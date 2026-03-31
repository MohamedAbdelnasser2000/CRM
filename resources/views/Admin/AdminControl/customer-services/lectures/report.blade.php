{{-- resources/views/Admin/AdminControl/customer-services/lectures/report.blade.php --}}
@extends('layouts.Dashboard')

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('admin.profile.show') }}">{{ __('HR.HRDashboard') }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('course-instances.index') }}">{{ __('Admin.CourseInstances') }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('lectures.index', ['courseInstanceId' => $lecture->course_instance_id]) }}">{{ __('Admin.Lectures') }}</a></li>
<li class="breadcrumb-item active">{{ __('Admin.LectureReport') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- رأس الصفحة -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4><i class="fas fa-chart-bar text-primary"></i> {{ __('Admin.LectureReport') }}</h4>
                    <p class="text-muted mb-0"><i class="fas fa-chalkboard-teacher me-1"></i> {{ $lecture->title }}</p>
                </div>
                <div class="d-flex gap-2 mt-2 mt-md-0">
                    <a href="{{ route('lectures.show', $lecture->id) }}" class="btn btn-info"><i class="fas fa-eye"></i> {{ __('عرض التفاصيل') }}</a>
                    <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> {{ __('طباعة') }}</button>
                    <a href="{{ route('lectures.index', ['courseInstanceId' => $lecture->course_instance_id]) }}" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> {{ __('عودة للقائمة') }}</a>
                </div>
            </div>
        </div>
    </div>

    <!-- معلومات المحاضرة -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-info-circle"></i> {{ __('معلومات المحاضرة') }}</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3"><strong>{{ __('العنوان') }}:</strong><p class="text-muted">{{ $lecture->title }}</p></div>
                <div class="col-md-3"><strong>{{ __('الكورس') }}:</strong><p class="text-muted">{{ $lecture->courseInstance?->course?->title ?? 'N/A' }}</p></div>
                
                <!-- ✅ مرحلة البرنامج - جديد -->
                @if($lecture->programStage)
                <div class="col-md-3"><strong>{{ __('مرحلة البرنامج') }}:</strong><p class="text-muted">{{ $lecture->programStage->title }}</p></div>
                @endif
                
                <div class="col-md-3"><strong>{{ __('المدرب') }}:</strong><p class="text-muted">{{ $lecture->instructor?->name ?? '—' }}</p></div>
                <div class="col-md-3"><strong>{{ __('البداية') }}:</strong><p class="text-muted">{{ $lecture->start_time?->format('Y-m-d H:i') }}</p></div>
                <div class="col-md-3"><strong>{{ __('النهاية') }}:</strong><p class="text-muted">{{ $lecture->end_time?->format('Y-m-d H:i') }}</p></div>
                <div class="col-md-3"><strong>{{ __('المدة') }}:</strong><p class="text-muted">{{ $lecture->start_time?->diffInMinutes($lecture->end_time) }} {{ __('دقيقة') }}</p></div>
            </div>
        </div>
    </div>

    <!-- الإحصائيات -->
    <div class="row mb-4">
        <div class="col-md-3 col-6">
            <div class="card bg-primary text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h5 class="mb-1">{{ $stats['total_enrolled'] }}</h5>
                    <small>{{ __('إجمالي الطلاب') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h5 class="mb-1">{{ $stats['attended'] }}</h5>
                    <small>{{ __('حضور') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <i class="fas fa-file-alt fa-2x mb-2"></i>
                    <h5 class="mb-1">{{ $stats['submitted'] }}</h5>
                    <small>{{ __('واجبات مُسلمة') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <i class="fas fa-star fa-2x mb-2"></i>
                    <h5 class="mb-1">
                        {{ number_format($stats['average_grade'], 1) }}
                        @if($lecture->assignment_max_grade)
                            <small class="d-block fs-6">/ {{ $lecture->assignment_max_grade }}</small>
                        @endif
                    </h5>
                    <small>{{ __('متوسط الدرجات') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- جدول الطلاب -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="fas fa-user-graduate"></i> {{ __('تفاصيل الطلاب') }}</h5>
        </div>
        <div class="card-body">
            @if($trackingData->isEmpty())
            <div class="text-center py-4">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <p class="text-muted">{{ __('لا يوجد طلاب مسجلين لهذه المحاضرة') }}</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th><th>{{ __('الطالب') }}</th><th>{{ __('البريد') }}</th><th>{{ __('الهاتف') }}</th>
                            <th class="text-center">{{ __('الحضور') }}</th><th class="text-center">{{ __('الواجب') }}</th>
                            <th class="text-center">{{ __('الدرجة') }}</th><th class="text-center">{{ __('المرفقات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trackingData as $index => $tracking)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $tracking->student?->full_name ?? 'Unknown' }}</strong></td>
                            <td><small>{{ $tracking->student?->lead?->email ?? '—' }}</small></td>
                            <td><small>{{ $tracking->student?->lead?->phone ?? '—' }}</small></td>
                            <td class="text-center">
                                @if($tracking->is_attended)
                                    <span class="badge bg-success"><i class="fas fa-check"></i> {{ __('حاضر') }}</span>
                                @else
                                    <span class="badge bg-danger"><i class="fas fa-times"></i> {{ __('غائب') }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if(!empty($tracking->assignment_submission))
                                    <span class="badge bg-info"><i class="fas fa-file-upload"></i> {{ __('مُسلم') }}</span>
                                @else
                                    <span class="badge bg-secondary"><i class="fas fa-hourglass"></i> {{ __('قيد الانتظار') }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($tracking->assignment_grade !== null)
                                    @php $maxGrade = $lecture->assignment_max_grade ?? 100; $percentage = $maxGrade ? round(($tracking->assignment_grade / $maxGrade) * 100, 1) : 0; @endphp
                                    <span class="badge bg-warning text-dark">{{ number_format($tracking->assignment_grade, 1) }} / {{ $maxGrade }}</span>
                                    <br><small class="text-muted">{{ $percentage }}%</small>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($tracking->attachments->isNotEmpty())
                                    <span class="badge bg-primary"><i class="fas fa-paperclip"></i> {{ $tracking->attachments->count() }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
@media print { .btn, .breadcrumb, .sidebar, .navbar { display: none !important; } .card { border: 1px solid #dee2e6 !important; box-shadow: none !important; } }
</style>
@endpush