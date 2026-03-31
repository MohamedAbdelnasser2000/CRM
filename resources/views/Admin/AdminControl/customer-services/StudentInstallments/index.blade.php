@extends('layouts.Dashboard')

@section('title', __('أقساط الطلاب - الكورسات'))

@section('content')
<div class="container-fluid py-4">

    {{-- ✅ رسائل النجاح والخطأ --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ✅ شريط التنقل --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('customer-services.dashboard') }}">
                    <i class="fas fa-home me-1"></i>
                    {{ __('HR.HRDashboard') }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ __('أقساط الطلاب - الكورسات') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة وأزرار الإجراءات --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-graduation-cap text-primary me-2"></i>
                {{ __('الكورسات النشطة') }}
            </h4>
            <p class="text-muted mb-0">{{ __('إدارة ومتابعة أقساط الطلاب حسب الكورسات') }}</p>
        </div>
        <div>
            <button class="btn btn-outline-primary" onclick="location.reload()">
                <i class="fas fa-sync-alt"></i>
                <span class="d-none d-md-inline">{{ __('تحديث') }}</span>
            </button>
        </div>
    </div>

    {{-- ✅ بطاقات الإحصائيات --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-primary bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-book"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('إجمالي الكورسات') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ number_format($stats['total_courses']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-info bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-users"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('إجمالي الطلاب') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ number_format($stats['total_students']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-success bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('إجمالي المدفوعات') }}</h6>
                            <h3 class="mb-0 fw-bold text-success">{{ number_format($stats['total_paid'], 2) }} ج.م</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-danger bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('الأقساط المتأخرة') }}</h6>
                            <h3 class="mb-0 fw-bold text-danger">{{ number_format($stats['total_overdue']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ فلتر البحث --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0">
                <i class="fas fa-filter me-2"></i>
                {{ __('تصفية الكورسات') }}
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('customer-services.student-installments.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('بحث') }}</label>
                        <div class="input-group">
                            <input type="text" name="search" class="form-control"
                                   placeholder="{{ __('اسم الكورس') }}"
                                   value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('حالة الكورس') }}</label>
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('الكل') }}</option>
                            <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>{{ __('مجدول') }}</option>
                            <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>{{ __('مفتوح') }}</option>
                            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>{{ __('قيد التنفيذ') }}</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('مكتمل') }}</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('ملغي') }}</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('المدرب') }}</label>
                        <select name="instructor_id" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('الكل') }}</option>
                            @foreach($instructors ?? [] as $instructor)
                                <option value="{{ $instructor->id }}" {{ request('instructor_id') == $instructor->id ? 'selected' : '' }}>
                                    {{ $instructor->first_name }} {{ $instructor->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('customer-services.student-installments.index') }}"
                           class="btn btn-outline-secondary w-100">
                            <i class="fas fa-times me-1"></i>
                            {{ __('إعادة تعيين') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ✅ جدول الكورسات --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-table me-2"></i>
                    {{ __('قائمة الكورسات') }}
                    <span class="badge bg-primary ms-2">{{ count($coursesData) }}</span>
                </h6>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">{{ __('#') }}</th>
                            <th>{{ __('الكورس') }}</th>
                            <th>{{ __('المدرب') }}</th>
                            <th>{{ __('تاريخ البدء') }}</th>
                            <th>{{ __('عدد الطلاب') }}</th>
                            <th>{{ __('إجمالي الأقساط') }}</th>
                            <th>{{ __('المدفوع') }}</th>
                            <th>{{ __('المتبقي') }}</th>
                            <th>{{ __('المتأخر') }}</th>
                            <th>{{ __('نسبة الإنجاز') }}</th>
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coursesData as $index => $data)
                        <tr class="{{ $data['overdue_count'] > 0 ? 'table-danger' : '' }}">
                            <td class="ps-4">{{ $courseInstances->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($data['course']?->image)
                                        <img src="{{ asset('storage/' . $data['course']->image) }}"
                                             alt="{{ $data['course']->title_ar }}"
                                             class="rounded me-3"
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="avatar avatar-sm bg-secondary bg-gradient rounded-circle me-3">
                                            <span class="avatar-initial text-white">
                                                {{ substr($data['course']->title_ar ?? 'C', 0, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">
                                            {{ $data['course']->title_ar ?? $data['course']->title_en ?? __('غير متوفر') }}
                                        </div>
                                        <span class="badge bg-{{ $data['course_instance']->status == 'open' ? 'success' : 'secondary' }} mt-1">
                                            {{ __($data['course_instance']->status) }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($data['instructor'])
                                    <div>
                                        <div class="fw-semibold">
                                            {{ $data['instructor']->first_name }} {{ $data['instructor']->last_name }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-phone me-1"></i>
                                            {{ $data['instructor']->phone ?? '-' }}
                                        </small>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div dir="ltr">
                                    {{ $data['course_instance']->start_date ? \Carbon\Carbon::parse($data['course_instance']->start_date)->format('Y-m-d') : '-' }}
                                </div>
                                @if($data['course_instance']->start_date && \Carbon\Carbon::parse($data['course_instance']->start_date)->isPast())
                                    <span class="badge bg-success">{{ __('بدأ') }}</span>
                                @elseif($data['course_instance']->start_date)
                                    <span class="badge bg-warning text-dark">{{ __('قريب') }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $data['students_count'] }}</span>
                            </td>
                            <td>
                                <span class="fw-bold">{{ number_format($data['total_installments']) }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-success">
                                    {{ number_format($data['total_paid'], 2) }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-warning">
                                    {{ number_format($data['total_pending'], 2) }}
                                </span>
                            </td>
                            <td>
                                @if($data['overdue_count'] > 0)
                                    <span class="badge bg-danger">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        {{ $data['overdue_count'] }}
                                    </span>
                                @else
                                    <span class="text-muted">0</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar"
                                             style="width: {{ $data['completion_rate'] }}%"
                                             aria-valuenow="{{ $data['completion_rate'] }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <span class="small fw-bold">{{ $data['completion_rate'] }}%</span>
                                </div>
                            </td>
                            {{-- ✅ الإجراءات - تم التصحيح --}}
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    {{-- ✅ زر عرض طلاب الكورس (يستخدم course_instance_id) --}}
                                    <a href="{{ route('customer-services.student-installments.course-students', $data['course_instance']->id) }}"
                                       class="btn btn-outline-primary"
                                       title="{{ __('عرض طلاب الكورس') }}">
                                        <i class="fas fa-users"></i>
                                    </a>
                                    
                                    {{-- زر تفاصيل الكورس --}}
                                    <a href=" "
                                       class="btn btn-outline-info"
                                       title="{{ __('تفاصيل الكورس') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('لا توجد كورسات لعرضها') }}</h5>
                                <p class="text-muted">{{ __('جرب تغيير معايير التصفية') }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($courseInstances->hasPages())
        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    {{ __('عرض') }}
                    <strong>{{ $courseInstances->firstItem() }}</strong>
                    {{ __('إلى') }}
                    <strong>{{ $courseInstances->lastItem() }}</strong>
                    {{ __('من أصل') }}
                    <strong>{{ $courseInstances->total() }}</strong>
                </div>
                <div>
                    {{ $courseInstances->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
        @endif
    </div>

</div>
@endsection

@section('scripts')
<script>
// ==================== تفعيل Tooltips ====================
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection

@section('styles')
<style>
.avatar {
    width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 14px;
}
.avatar-xl {
    width: 64px;
    height: 64px;
    font-size: 24px;
}
.card {
    border-radius: 12px;
}
.progress {
    border-radius: 4px;
}
</style>
@endsection