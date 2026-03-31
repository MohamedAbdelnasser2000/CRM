@extends('layouts.Dashboard')

@section('title', __('الطلاب - الملف المالي'))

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
                {{ __('الطلاب') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة وأزرار الإجراءات --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-user-graduate text-primary me-2"></i>
                {{ __('قائمة الطلاب') }}
            </h4>
            <p class="text-muted mb-0">{{ __('إدارة ومتابعة الطلاب وملفاتهم المالية') }}</p>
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
                            <h6 class="mb-0 text-muted">{{ __('الطلاب النشطين') }}</h6>
                            <h3 class="mb-0 fw-bold text-success">{{ number_format($stats['active_students']) }}</h3>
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
                                    <i class="fas fa-money-bill-wave"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('إجمالي المدفوعات') }}</h6>
                            <h3 class="mb-0 fw-bold text-info">{{ number_format($stats['total_paid'], 2) }} ج.م</h3>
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
                            <div class="avatar avatar-xl bg-warning bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-clock"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('إجمالي المتبقي') }}</h6>
                            <h3 class="mb-0 fw-bold text-warning">{{ number_format($stats['total_pending'], 2) }} ج.م</h3>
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
                {{ __('تصفية الطلاب') }}
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('customer-services.student-financial-profile.studentsIndex') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('بحث') }}</label>
                        <div class="input-group">
                            <input type="text" name="search" class="form-control"
                                   placeholder="{{ __('اسم الطالب، الهاتف، البريد') }}"
                                   value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('الجامعة') }}</label>
                        <input type="text" name="university" class="form-control"
                               placeholder="{{ __('اسم الجامعة') }}"
                               value="{{ request('university') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('الكلية') }}</label>
                        <input type="text" name="faculty" class="form-control"
                               placeholder="{{ __('اسم الكلية') }}"
                               value="{{ request('faculty') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="active_only"
                                   id="active_only" value="1" {{ request('active_only') ? 'checked' : '' }}>
                            <label class="form-check-label" for="active_only">
                                {{ __('النشطين فقط') }}
                            </label>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i>
                            {{ __('بحث') }}
                        </button>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('customer-services.student-financial-profile.studentsIndex') }}"
                           class="btn btn-outline-secondary w-100">
                            <i class="fas fa-times me-1"></i>
                            {{ __('إعادة تعيين') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ✅ جدول الطلاب --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-table me-2"></i>
                    {{ __('قائمة الطلاب') }}
                    <span class="badge bg-primary ms-2">{{ count($studentsData) }}</span>
                </h6>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">{{ __('#') }}</th>
                            <th>{{ __('الطالب') }}</th>
                            <th>{{ __('معلومات الاتصال') }}</th>
                            <th>{{ __('الجامعة') }}</th>
                            <th>{{ __('الكلية') }}</th>
                            <th>{{ __('التسجيلات') }}</th>
                            <th>{{ __('المدفوع') }}</th>
                            <th>{{ __('المتبقي') }}</th>
                            <th>{{ __('نسبة الإنجاز') }}</th>
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($studentsData as $index => $data)
                        <tr class="{{ !$data['student']->is_active ? 'table-secondary' : '' }}">
                            <td class="ps-4">{{ $students->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-{{ $data['student']->is_active ? 'primary' : 'secondary' }} bg-gradient rounded-circle me-2">
                                        <span class="avatar-initial text-white">
                                            {{ substr($data['lead']->full_name ?? 'N/A', 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">
                                            {{ $data['lead']->full_name ?? __('غير متوفر') }}
                                        </div>
                                        @if(!$data['student']->is_active)
                                            <span class="badge bg-secondary">{{ __('غير نشط') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <div><i class="fas fa-phone me-1 text-muted"></i>{{ $data['lead']->phone ?? '-' }}</div>
                                    <div><i class="fas fa-envelope me-1 text-muted"></i>{{ $data['lead']->email ?? '-' }}</div>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted">{{ $data['lead']->university ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="text-muted">{{ $data['lead']->faculty ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $data['total_enrollments'] }}</span>
                                <small class="text-muted d-block">
                                    {{ __('نشط') }}: {{ $data['active_enrollments'] }}
                                </small>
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
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    {{-- ✅ زر عرض الملف المالي --}}
                                    <a href="{{ route('customer-services.student-financial-profile.show', $data['student']->id) }}"
                                       class="btn btn-outline-primary"
                                       title="{{ __('الملف المالي') }}">
                                        <i class="fas fa-file-invoice-dollar"></i>
                                        <span class="d-none d-lg-inline">{{ __('الملف المالي') }}</span>
                                    </a>
                                    
                                    {{-- زر سجل المدفوعات --}}
                                    <a href="{{ route('customer-services.student-installments.student-payments', $data['student']->id) }}"
                                       class="btn btn-outline-secondary"
                                       title="{{ __('سجل المدفوعات') }}">
                                        <i class="fas fa-receipt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('لا يوجد طلاب لعرضهم') }}</h5>
                                <p class="text-muted">{{ __('جرب تغيير معايير التصفية') }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($students->hasPages())
        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    {{ __('عرض') }}
                    <strong>{{ $students->firstItem() }}</strong>
                    {{ __('إلى') }}
                    <strong>{{ $students->lastItem() }}</strong>
                    {{ __('من أصل') }}
                    <strong>{{ $students->total() }}</strong>
                </div>
                <div>
                    {{ $students->links('pagination::bootstrap-5') }}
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