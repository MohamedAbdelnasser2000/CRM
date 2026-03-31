{{-- resources/views/Admin/AdminControl/customer-services/lectures/index.blade.php --}}
@extends('layouts.Dashboard')

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('admin.profile.show') }}">{{ __('HR.HRDashboard') }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('course-instances.index') }}">{{ __('Admin.CourseInstances') }}</a></li>
<li class="breadcrumb-item active">{{ __('Admin.Lectures') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- رأس الصفحة -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h4>
                <i class="fas fa-chalkboard-teacher text-info"></i>
                {{ __('Admin.LecturesFor') }}:
                <span class="text-primary">{{ $courseInstance->course->title ?? 'N/A' }}</span>
            </h4>
            <p class="text-muted">{{ $courseInstance->course->title_ar ?? '' }}</p>
        </div>
        <div class="col-md-4 text-end">
            @can('create_lectures')
            <a href="{{ route('lectures.create', $courseInstance->id) }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> {{ __('Admin.AddNewLecture') }}
            </a>
            @endcan
            <a href="{{ route('course-instances.edit', $courseInstance->id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> {{ __('عودة للكورس') }}
            </a>
        </div>
    </div>

    <!-- فلاتر البحث -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="{{ __('بحث...') }}" value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="program_stage_id" class="form-select form-select-sm">
                        <option value="">{{ __('كل المراحل') }}</option>
                        @foreach($programStages ?? [] as $stage)
                            <option value="{{ $stage->id }}" {{ request('program_stage_id') == $stage->id ? 'selected' : '' }}>
                                {{ $stage->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}" placeholder="{{ __('من') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}" placeholder="{{ __('إلى') }}">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary">{{ __('بحث') }}</button>
                    <a href="{{ route('lectures.index', ['courseInstanceId' => $courseInstance->id]) }}" class="btn btn-sm btn-secondary">{{ __('إعادة تعيين') }}</a>
                </div>
            </form>
        </div>
    </div>

    <!-- إحصائيات سريعة -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3>{{ $lectures->total() }}</h3>
                    <small>{{ __('إجمالي المحاضرات') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['attended_count'] ?? 0 }}</h3>
                    <small>{{ __('حضور مكتمل') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h3>{{ $stats['pending_assignments'] ?? 0 }}</h3>
                    <small>{{ __('واجبات قيد التسليم') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ $totalEnrolled ?? 0 }}</h3>
                    <small>{{ __('الطلاب المسجلين') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- جدول المحاضرات -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('قائمة المحاضرات') }}</h5>
        </div>
        <div class="card-body">
            @if($lectures->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-chalkboard fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">{{ __('Admin.NoLecturesFound') }}</h5>
                <p class="text-muted">{{ __('لا توجد محاضرات مضافة لهذا الكورس بعد') }}</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th><th>{{ __('عنوان المحاضرة') }}</th><th>{{ __('التاريخ والوقت') }}</th>
                            <th>{{ __('المرحلة') }}</th> {{-- ✅ عمود جديد --}}
                            <th>{{ __('المدة') }}</th><th>{{ __('القاعة') }}</th><th>{{ __('المدرب') }}</th>
                            <th>{{ __('الطلاب') }}</th><th>{{ __('الحضور') }}</th><th>{{ __('الواجبات') }}</th>
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lectures as $index => $lecture)
                        <tr class="{{ $lecture->trashed() ? 'table-danger' : '' }}">
                            <td>{{ $lectures->firstItem() + $index }}</td>
                            <td><strong>{{ $lecture->title }}</strong></td>
                            <td>
                                <div><i class="far fa-calendar"></i> {{ $lecture->start_time->format('Y-m-d') }}</div>
                                <small class="text-primary">{{ $lecture->start_time->format('h:i A') }} - {{ $lecture->end_time->format('h:i A') }}</small>
                            </td>
                            <!-- ✅ عمود المرحلة - جديد -->
                            <td>
                                @if($lecture->programStage)
                                    <span class="badge bg-info text-dark">{{ $lecture->programStage->order }} - {{ $lecture->programStage->title }}</span>
                                @else
                                    <span class="text-muted small">{{ __('عامة') }}</span>
                                @endif
                            </td>
                            <td><span class="badge bg-secondary">{{ $lecture->start_time->diffInMinutes($lecture->end_time) }} {{ __('دقيقة') }}</span></td>
                            <td>{{ $lecture->room?->name ?? '—' }}</td>
                            <td>{{ $lecture->instructor?->name ?? '—' }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill">{{ $totalEnrolled ?? 0 }}</span>
                                <br><small class="text-muted">{{ __('مسجل') }}</small>
                            </td>
                            <td>
                                @php $attended = $lecture->studentTracking->where('is_attended', true)->count(); $total = $lecture->studentTracking->count(); $rate = $total > 0 ? round(($attended / $total) * 100) : 0; @endphp
                                <div class="progress" style="height: 6px; width: 100px;"><div class="progress-bar bg-success" style="width: {{ $rate }}%"></div></div>
                                <small>{{ $attended }}/{{ $total }}</small>
                            </td>
                            <td><span class="badge bg-info">{{ $lecture->studentTracking->whereNotNull('assignment_submission')->count() }} {{ __('مُسلم') }}</span></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('lectures.show', $lecture->id) }}" class="btn btn-info" title="{{ __('التفاصيل') }}"><i class="fas fa-eye"></i></a>
                                    @can('edit_lectures')
                                    <a href="{{ route('lectures.edit', $lecture->id) }}" class="btn btn-warning" title="{{ __('تعديل') }}"><i class="fas fa-edit"></i></a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $lectures->appends(request()->query())->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// [كود الجافاسكريبت الخاص بالمزامنة والإشعارات كما هو]
</script>
@endpush

@push('styles')
<style>
[dir="rtl"] .breadcrumb-item::before { float: right; padding-right: 0.5rem; padding-left: 0; }
.progress { background-color: #e9ecef; border-radius: 0.25rem; }
.btn-group-sm > .btn { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
.toast-container { z-index: 9999; }
</style>
@endpush