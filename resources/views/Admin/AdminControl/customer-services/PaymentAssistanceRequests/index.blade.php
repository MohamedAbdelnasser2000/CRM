@extends('layouts.Dashboard')

@section('title', __('طلبات المساعدة المالية'))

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
                {{ __('طلبات المساعدة المالية') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة وأزرار الإجراءات --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-hand-holding-heart text-primary me-2"></i>
                {{ __('طلبات المساعدة المالية') }}
            </h4>
            <p class="text-muted mb-0">{{ __('إدارة طلبات الطلاب المتعثرين في السداد') }}</p>
        </div>
        <div class="btn-group" role="group">
            <button class="btn btn-outline-primary" onclick="location.reload()">
                <i class="fas fa-sync-alt me-1"></i>
                {{ __('تحديث') }}
            </button>
            <a href="{{ route('customer-services.student-financial-profile.studentsIndex') }}" 
               class="btn btn-outline-info">
                <i class="fas fa-users me-1"></i>
                {{ __('قائمة الطلاب') }}
            </a>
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
                                    <i class="fas fa-file-alt"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('إجمالي الطلبات') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ number_format($stats['total']) }}</h3>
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
                            <h6 class="mb-0 text-muted">{{ __('قيد المراجعة') }}</h6>
                            <h3 class="mb-0 fw-bold text-warning">{{ number_format($stats['pending']) }}</h3>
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
                            <h6 class="mb-0 text-muted">{{ __('موافق عليه') }}</h6>
                            <h3 class="mb-0 fw-bold text-success">{{ number_format($stats['approved']) }}</h3>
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
                                    <i class="fas fa-times-circle"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('مرفوض') }}</h6>
                            <h3 class="mb-0 fw-bold text-danger">{{ number_format($stats['rejected']) }}</h3>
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
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('تحت المراجعة') }}</h6>
                            <h3 class="mb-0 fw-bold text-info">{{ number_format($requests->where('status', 'under_review')->count()) }}</h3>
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
                            <div class="avatar avatar-xl bg-secondary bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-cogs"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('تم التنفيذ') }}</h6>
                            <h3 class="mb-0 fw-bold text-secondary">{{ number_format($stats['implemented']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ فلتر البحث المتقدم --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0">
                <i class="fas fa-filter me-2"></i>
                {{ __('تصفية الطلبات') }}
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('customer-services.payment-assistance.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('بحث') }}</label>
                        <div class="input-group">
                            <input type="text" name="search" class="form-control"
                                   placeholder="{{ __('اسم الطالب أو الهاتف') }}"
                                   value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('حالة الطلب') }}</label>
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('الكل') }}</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('قيد المراجعة') }}</option>
                            <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>{{ __('تحت المراجعة') }}</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('موافق عليه') }}</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('مرفوض') }}</option>
                            <option value="implemented" {{ request('status') == 'implemented' ? 'selected' : '' }}>{{ __('تم التنفيذ') }}</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('ملغي') }}</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('نوع المساعدة') }}</label>
                        <select name="assistance_type" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('الكل') }}</option>
                            <option value="payment_plan_change" {{ request('assistance_type') == 'payment_plan_change' ? 'selected' : '' }}>{{ __('تغيير خطة الدفع') }}</option>
                            <option value="scholarship_request" {{ request('assistance_type') == 'scholarship_request' ? 'selected' : '' }}>{{ __('طلب منحة') }}</option>
                            <option value="payment_deferral" {{ request('assistance_type') == 'payment_deferral' ? 'selected' : '' }}>{{ __('تأجيل دفع') }}</option>
                            <option value="installment_reduction" {{ request('assistance_type') == 'installment_reduction' ? 'selected' : '' }}>{{ __('تقليل قيمة القسط') }}</option>
                            <option value="full_waiver" {{ request('assistance_type') == 'full_waiver' ? 'selected' : '' }}>{{ __('إعفاء كامل') }}</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ __('من تاريخ') }}</label>
                        <input type="date" name="date_from" class="form-control"
                               value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ __('إلى تاريخ') }}</label>
                        <input type="date" name="date_to" class="form-control"
                               value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-12 text-end">
                        <a href="{{ route('customer-services.payment-assistance.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>
                            {{ __('إعادة تعيين') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ✅ جدول الطلبات --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-list me-2"></i>
                    {{ __('قائمة الطلبات') }}
                    <span class="badge bg-primary ms-2">{{ $requests->total() }}</span>
                </h6>
                <div>
                    <select class="form-select form-select-sm d-inline-block w-auto"
                            onchange="window.location.href='?per_page='+this.value+'&{{ http_build_query(request()->except('per_page')) }}'">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">{{ __('#') }}</th>
                            <th>{{ __('الطالب') }}</th>
                            <th>{{ __('الكورس') }}</th>
                            <th>{{ __('نوع المساعدة') }}</th>
                            <th>{{ __('السياسة/المنحة') }}</th>
                            <th>{{ __('المبلغ الحالي') }}</th>
                            <th>{{ __('المبلغ المقترح') }}</th>
                            <th>{{ __('الحالة') }}</th>
                            <th>{{ __('تاريخ التقديم') }}</th>
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $index => $request)
                        <tr class="{{ $request->status === 'pending' ? 'table-warning' : '' }}
                                    {{ $request->status === 'approved' ? 'table-success' : '' }}
                                    {{ $request->status === 'rejected' ? 'table-danger' : '' }}">
                            <td class="ps-4">{{ $requests->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-secondary bg-gradient rounded-circle me-2">
                                        <span class="avatar-initial text-white">
                                            {{ substr($request->student->lead->full_name ?? 'N/A', 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">
                                            {{ $request->student->lead->full_name ?? __('غير متوفر') }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-phone me-1"></i>
                                            {{ $request->student->lead->phone ?? '-' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">
                                    {{ $request->courseInstance->course->title_ar ?? $request->courseInstance->course->title_en ?? '-' }}
                                </div>
                                <small class="text-muted">
                                    {{ $request->courseInstance->start_date ? \Carbon\Carbon::parse($request->courseInstance->start_date)->format('Y-m-d') : '-' }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $request->getAssistanceTypeLabel() }}
                                </span>
                            </td>
                            <td>
                                @if($request->proposedPolicy)
                                    <small class="d-block">
                                        <i class="fas fa-file-contract me-1"></i>
                                        {{ $request->proposedPolicy->name_ar }}
                                    </small>
                                    <small class="text-muted">
                                        {{ __($request->proposedPolicy->policy_type) }}
                                    </small>
                                @elseif($request->proposedScholarshipProgram)
                                    <small class="d-block">
                                        <i class="fas fa-graduation-cap me-1"></i>
                                        {{ $request->proposedScholarshipProgram->name_ar }}
                                    </small>
                                    <small class="text-success">
                                        -{{ $request->proposedScholarshipProgram->max_discount_percent }}%
                                    </small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold">
                                    {{ number_format($request->current_paid_amount, 2) }} ج.م
                                </span>
                                <br>
                                <small class="text-warning">
                                    {{ __('متبقي') }}: {{ number_format($request->current_pending_amount, 2) }} ج.م
                                </small>
                            </td>
                            <td>
                                @if($request->proposed_new_amount)
                                    <span class="fw-bold text-success">
                                        {{ number_format($request->proposed_new_amount, 2) }} ج.م
                                    </span>
                                    @if($request->proposed_discount_percent)
                                    <br>
                                    <small class="text-info">
                                        خصم: {{ $request->proposed_discount_percent }}%
                                    </small>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $badge = $request->getStatusBadge();
                                @endphp
                                <span class="badge {{ $badge['class'] }} px-3 py-2">
                                    {{ $badge['label'] }}
                                </span>
                                @if($request->reviewed_at)
                                <br>
                                <small class="text-muted" title="{{ $request->reviewed_at }}">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($request->reviewed_at)->diffForHumans() }}
                                </small>
                                @endif
                            </td>
                            <td>
                                <div dir="ltr">
                                    {{ $request->submitted_at ? \Carbon\Carbon::parse($request->submitted_at)->format('Y-m-d') : '-' }}
                                </div>
                                <small class="text-muted">
                                    {{ $request->submitted_at ? \Carbon\Carbon::parse($request->submitted_at)->diffForHumans() : '-' }}
                                </small>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    {{-- زر عرض التفاصيل --}}
                                    <a href="{{ route('customer-services.payment-assistance.show', $request->id) }}"
                                       class="btn btn-outline-info"
                                       title="{{ __('التفاصيل') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    {{-- زر المراجعة (للمحاسبة) --}}
                                    @if($request->canBeReviewed() && Auth::guard('admin')->user()->can('manage_payment_assistance_requests'))
                                        <a href="{{ route('customer-services.payment-assistance.show', $request->id) }}#review-section"
                                           class="btn btn-outline-primary"
                                           title="{{ __('مراجعة') }}">
                                            <i class="fas fa-clipboard-check"></i>
                                        </a>
                                    @endif
                                    
                                    {{-- زر التنفيذ (للمعتمد فقط) --}}
                                    @if($request->canBeImplemented() && Auth::guard('admin')->user()->can('manage_payment_assistance_requests'))
                                        <form action="{{ route('customer-services.payment-assistance.implement', $request->id) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('{{ __('هل أنت متأكد من تنفيذ هذا الطلب؟') }}')">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success"
                                                    title="{{ __('تنفيذ') }}">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    {{-- زر المستندات --}}
                                    @if($request->requestDocuments->count() > 0)
                                        <a href="{{ route('customer-services.payment-assistance.show', $request->id) }}#documents-section"
                                           class="btn btn-outline-secondary"
                                           title="{{ __('المستندات') }} ({{ $request->requestDocuments->count() }})">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('لا توجد طلبات لعرضها') }}</h5>
                                <p class="text-muted">{{ __('جرب تغيير معايير التصفية أو قدم طلب جديد') }}</p>
                                @can('submit_payment_assistance_request')
                                    <a href="{{ route('customer-services.student-financial-profile.studentsIndex') }}" 
                                       class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>
                                        {{ __('تقديم طلب جديد') }}
                                    </a>
                                @endcan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($requests->hasPages())
        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    {{ __('عرض') }}
                    <strong>{{ $requests->firstItem() }}</strong>
                    {{ __('إلى') }}
                    <strong>{{ $requests->lastItem() }}</strong>
                    {{ __('من أصل') }}
                    <strong>{{ $requests->total() }}</strong>
                </div>
                <div>
                    {{ $requests->links('pagination::bootstrap-5') }}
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

// ==================== تأكيد قبل التنفيذ ====================
document.querySelectorAll('form[action*="implement"]').forEach(form => {
    form.addEventListener('submit', function(e) {
        if (!confirm('{{ __('هل أنت متأكد من تنفيذ هذا الطلب؟ لا يمكن التراجع عن هذا الإجراء.') }}')) {
            e.preventDefault();
        }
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
    width: 48px;
    height: 48px;
    font-size: 20px;
}
.card {
    border-radius: 12px;
}
.progress {
    border-radius: 4px;
}
.badge {
    font-weight: 500;
}
.table-hover tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.05);
}
</style>
@endsection