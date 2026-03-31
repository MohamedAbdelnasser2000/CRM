@extends('layouts.Dashboard')

@section('title', __('أقساط الطلاب'))

@section('content')
<div class="container-fluid py-4">
    
    {{-- ==================== عنوان الصفحة ==================== --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">
                        <i class="fas fa-receipt text-primary me-2"></i>
                        {{ __('أقساط الطلاب') }}
                    </h4>
                    <p class="text-muted mb-0">{{ __('إدارة ومتابعة أقساط الطلاب المستحقة') }}</p>
                </div>
                <div>
                    <a href="{{ route('customer-services.student-installments.export') }}" 
                       class="btn btn-outline-success me-2"
                       title="{{ __('تصدير CSV') }}">
                        <i class="fas fa-file-export"></i>
                        <span class="d-none d-md-inline">{{ __('تصدير') }}</span>
                    </a>
                    <button class="btn btn-outline-primary" onclick="location.reload()">
                        <i class="fas fa-sync-alt"></i>
                        <span class="d-none d-md-inline">{{ __('تحديث') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== بطاقات الإحصائيات ==================== --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-primary bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-list"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('إجمالي الأقساط') }}</h6>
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
                            <h6 class="mb-0 text-muted">{{ __('قيد الانتظار') }}</h6>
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
                            <h6 class="mb-0 text-muted">{{ __('تم السداد') }}</h6>
                            <h3 class="mb-0 fw-bold text-success">{{ number_format($stats['paid']) }}</h3>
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
                            <h6 class="mb-0 text-muted">{{ __('متأخرة') }}</h6>
                            <h3 class="mb-0 fw-bold text-danger">{{ number_format($stats['overdue']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== فلتر البحث ==================== --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0">
                <i class="fas fa-filter me-2"></i>
                {{ __('تصفية الأقساط') }}
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('customer-services.student-installments.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">{{ __('حالة القسط') }}</label>
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('الكل') }}</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('قيد الانتظار') }}</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>{{ __('تم السداد') }}</option>
                            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>{{ __('متأخر') }}</option>
                            <option value="waived" {{ request('status') == 'waived' ? 'selected' : '' }}>{{ __('معفى') }}</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('ملغي') }}</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">{{ __('نوع الخطة') }}</label>
                        <select name="plan_type" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('الكل') }}</option>
                            <option value="full_payment" {{ request('plan_type') == 'full_payment' ? 'selected' : '' }}>{{ __('دفع كامل') }}</option>
                            <option value="installment_plan" {{ request('plan_type') == 'installment_plan' ? 'selected' : '' }}>{{ __('تقسيط') }}</option>
                            <option value="scholarship" {{ request('plan_type') == 'scholarship' ? 'selected' : '' }}>{{ __('منحة') }}</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">{{ __('من تاريخ') }}</label>
                        <input type="date" name="due_date_from" class="form-control" 
                               value="{{ request('due_date_from') }}" 
                               onchange="this.form.submit()">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">{{ __('إلى تاريخ') }}</label>
                        <input type="date" name="due_date_to" class="form-control" 
                               value="{{ request('due_date_to') }}" 
                               onchange="this.form.submit()">
                    </div>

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

                    <div class="col-md-4">
                        <label class="form-label">{{ __('خيارات سريعة') }}</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="overdue_only" 
                                   id="overdue_only" value="1" {{ request('overdue_only') ? 'checked' : '' }}
                                   onchange="this.form.submit()">
                            <label class="form-check-label" for="overdue_only">
                                {{ __('الأقساط المتأخرة فقط') }}
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="due_soon" 
                                   id="due_soon" value="1" {{ request('due_soon') ? 'checked' : '' }}
                                   onchange="this.form.submit()">
                            <label class="form-check-label" for="due_soon">
                                {{ __('تستحق خلال 7 أيام') }}
                            </label>
                        </div>
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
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

    {{-- ==================== جدول الأقساط ==================== --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-table me-2"></i>
                    {{ __('قائمة الأقساط') }}
                    <span class="badge bg-primary ms-2">{{ $installments->total() }}</span>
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
                            <th>{{ __('المبلغ') }}</th>
                            <th>{{ __('تاريخ الاستحقاق') }}</th>
                            <th>{{ __('تاريخ السداد') }}</th>
                            <th>{{ __('الحالة') }}</th>
                            <th>{{ __('طريقة الدفع') }}</th>
                            <th>{{ __('سياسة الدفع') }}</th>
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($installments as $index => $installment)
                        <tr class="{{ $installment->status == 'overdue' ? 'table-danger' : '' }} 
                                   {{ $installment->status == 'paid' ? 'table-success' : '' }}">
                            <td class="ps-4">
                                {{ $installments->firstItem() + $index }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-secondary bg-gradient rounded-circle me-2">
                                        <span class="avatar-initial text-white">
                                            {{ substr($installment->financialPlan->enrollment->student->lead->full_name ?? 'N/A', 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">
                                            {{ $installment->financialPlan->enrollment->student->lead->full_name ?? __('غير متوفر') }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-phone me-1"></i>
                                            {{ $installment->financialPlan->enrollment->student->lead->phone ?? '-' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 200px;" 
                                     title="{{ $installment->financialPlan->enrollment->courseInstance->course->title_ar ?? 'N/A' }}">
                                    {{ $installment->financialPlan->enrollment->courseInstance->course->title_ar ?? __('غير متوفر') }}
                                </div>
                                @if($installment->financialPlan->policy)
                                    <span class="badge bg-info-subtle text-info">
                                        {{ $installment->financialPlan->policy->name_ar }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-primary">
                                    {{ number_format($installment->amount, 2) }} 
                                    <small>{{ $installment->financialPlan->currency ?? 'EGP' }}</small>
                                </span>
                                @if($installment->is_initial)
                                    <br>
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-star me-1"></i>
                                        {{ __('مقدم') }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div dir="ltr">
                                    {{ \Carbon\Carbon::parse($installment->due_date)->format('Y-m-d') }}
                                </div>
                                @if(\Carbon\Carbon::parse($installment->due_date)->isPast() && $installment->status != 'paid')
                                    <span class="badge bg-danger">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ __('متأخر') }}
                                    </span>
                                @elseif(\Carbon\Carbon::parse($installment->due_date)->between(now(), now()->addDays(7)) && $installment->status != 'paid')
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-bell me-1"></i>
                                        {{ __('قريب') }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($installment->paid_at)
                                    <div dir="ltr">
                                        {{ \Carbon\Carbon::parse($installment->paid_at)->format('Y-m-d') }}
                                    </div>
                                    <small class="text-success">
                                        <i class="fas fa-check-circle"></i>
                                    </small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusBadges = [
                                        'pending' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-clock', 'label' => __('قيد الانتظار')],
                                        'paid' => ['class' => 'bg-success', 'icon' => 'fa-check-circle', 'label' => __('تم السداد')],
                                        'overdue' => ['class' => 'bg-danger', 'icon' => 'fa-exclamation-triangle', 'label' => __('متأخر')],
                                        'waived' => ['class' => 'bg-info', 'icon' => 'fa-hand-holding-heart', 'label' => __('معفى')],
                                        'cancelled' => ['class' => 'bg-secondary', 'icon' => 'fa-times-circle', 'label' => __('ملغي')],
                                    ];
                                    $badge = $statusBadges[$installment->status] ?? $statusBadges['pending'];
                                @endphp
                                <span class="badge {{ $badge['class'] }}">
                                    <i class="fas {{ $badge['icon'] }} me-1"></i>
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td>
                                @if($installment->payment_method)
                                    @php
                                        $methodIcons = [
                                            'cash' => ['icon' => 'fa-money-bill-wave', 'label' => __('كاش')],
                                            'vodafone_cash' => ['icon' => 'fa-mobile-alt', 'label' => __('فودافون كاش')],
                                            'instapay' => ['icon' => 'fa-university', 'label' => __('إنستا باي')],
                                            'bank_transfer' => ['icon' => 'fa-building', 'label' => __('تحويل بنكي')],
                                            'visa' => ['icon' => 'fa-credit-card', 'label' => __('فيزا')],
                                            'mastercard' => ['icon' => 'fa-credit-card', 'label' => __('ماستركارد')],
                                        ];
                                        $method = $methodIcons[$installment->payment_method] ?? ['icon' => 'fa-question', 'label' => $installment->payment_method];
                                    @endphp
                                    <span class="text-muted">
                                        <i class="fas {{ $method['icon'] }} me-1"></i>
                                        {{ $method['label'] }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($installment->financialPlan->policy)
                                    <span class="badge bg-light text-dark border">
                                        {{ __($installment->financialPlan->policy->policy_type) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('customer-services.student-installments.show', $installment->id) }}" 
                                       class="btn btn-outline-info" 
                                       title="{{ __('التفاصيل') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($installment->status == 'pending')
                                        <a href="{{ route('customer-services.student-installments.pay', $installment->id) }}" 
                                           class="btn btn-outline-success" 
                                           title="{{ __('تسديد') }}">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </a>
                                    @endif
                                    
                                    <button type="button" class="btn btn-outline-secondary dropdown-toggle" 
                                            data-bs-toggle="dropdown" aria-expanded="false"
                                            title="{{ __('المزيد') }}">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('customer-services.student-installments.student-payments', $installment->financialPlan->enrollment->student_id) }}">
                                                <i class="fas fa-receipt me-2"></i>
                                                {{ __('سجل المدفوعات') }}
                                            </a>
                                        </li>
                                        @if($installment->status != 'paid')
                                        <li>
                                            <button class="dropdown-item" onclick="updateStatus('{{ $installment->id }}', 'paid')">
                                                <i class="fas fa-check me-2"></i>
                                                {{ __('تحديد كمدفوع') }}
                                            </button>
                                        </li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button class="dropdown-item text-danger" onclick="updateStatus('{{ $installment->id }}', 'cancelled')">
                                                <i class="fas fa-times me-2"></i>
                                                {{ __('إلغاء') }}
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('لا توجد أقساط لعرضها') }}</h5>
                                <p class="text-muted">{{ __('جرب تغيير معايير التصفية') }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    {{ __('عرض') }} 
                    <strong>{{ $installments->firstItem() }}</strong> 
                    {{ __('إلى') }} 
                    <strong>{{ $installments->lastItem() }}</strong> 
                    {{ __('من أصل') }} 
                    <strong>{{ $installments->total() }}</strong>
                </div>
                <div>
                    {{ $installments->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
// ==================== تحديث حالة القسط ====================
function updateStatus(installmentId, newStatus) {
    if (!confirm('{{ __('هل أنت متأكد من تغيير حالة هذا القسط؟') }}')) {
        return;
    }

    fetch(`{{ route('customer-services.student-installments.index') }}/${installmentId}/status`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            status: newStatus,
            _method: 'PUT'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('{{ __('فشل تحديث الحالة') }}: ' + (data.message || '{{ __('حدث خطأ غير متوقع') }}'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('{{ __('حدث خطأ أثناء تحديث الحالة') }}');
    });
}

// ==================== تلميحات Bootstrap ====================
document.addEventListener('DOMContentLoaded', function() {
    // تفعيل Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // تفعيل Popovers إذا لزم الأمر
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
});

// ==================== تأكيد قبل الإلغاء ====================
function confirmCancel(installmentId) {
    if (confirm('{{ __('هل أنت متأكد من إلغاء هذا القسط؟ هذا الإجراء لا يمكن التراجع عنه.') }}')) {
        updateStatus(installmentId, 'cancelled');
    }
}
</script>
@endsection

@section('styles')
<style>
    /* ==================== تخصيصات إضافية ==================== */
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
        font-size: 18px;
    }
    
    .table > :not(caption) > * > * {
        padding: 0.75rem 1rem;
        vertical-align: middle;
    }
    
    .card {
        border-radius: 12px;
    }
    
    .btn-group-sm > .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    /* تحسينات للوضع الليلي إذا كان مفعلاً */
    @media (prefers-color-scheme: dark) {
        .card {
            background-color: #2d3748;
            border-color: #4a5568;
        }
        .table {
            color: #e2e8f0;
        }
    }
</style>
@endsection