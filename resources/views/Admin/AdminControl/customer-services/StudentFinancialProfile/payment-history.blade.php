@extends('layouts.Dashboard')

@section('title', __('سجل مدفوعات الطالب'))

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
            <li class="breadcrumb-item">
                <a href="{{ route('customer-services.student-financial-profile.studentsIndex') }}">
                    {{ __('الطلاب') }}
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('customer-services.student-financial-profile.show', $student->id) }}">
                    {{ __('الملف المالي') }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ __('سجل المدفوعات') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة وأزرار الإجراءات --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-history text-primary me-2"></i>
                {{ __('سجل مدفوعات الطالب') }}
            </h4>
            <p class="text-muted mb-0">{{ $student->lead->full_name ?? __('غير متوفر') }}</p>
        </div>
        <div class="btn-group" role="group">
            <a href="{{ route('customer-services.student-financial-profile.show', $student->id) }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i>
                {{ __('الملف المالي') }}
            </a>
            <a href="{{ route('customer-services.students.show', $student->id) }}" 
               class="btn btn-outline-info">
                <i class="fas fa-user-graduate me-1"></i>
                {{ __('ملف الطالب') }}
            </a>
            <a href="{{ route('customer-services.student-installments.export', ['student_id' => $student->id, 'format' => 'csv']) }}" 
               class="btn btn-outline-success">
                <i class="fas fa-file-export me-1"></i>
                {{ __('تصدير CSV') }}
            </a>
            <button class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i>
                {{ __('طباعة') }}
            </button>
        </div>
    </div>

    {{-- ✅ معلومات الطالب --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0">
                <i class="fas fa-user me-2"></i>
                {{ __('بيانات الطالب') }}
            </h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="text-muted small">{{ __('الاسم الكامل') }}</label>
                    <p class="fw-bold mb-0">{{ $student->lead->full_name ?? '-' }}</p>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">{{ __('البريد الإلكتروني') }}</label>
                    <p class="mb-0">{{ $student->lead->email ?? '-' }}</p>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">{{ __('رقم الهاتف') }}</label>
                    <p class="mb-0">{{ $student->lead->phone ?? '-' }}</p>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">{{ __('الجامعة') }}</label>
                    <p class="mb-0">{{ $student->lead->university ?? '-' }}</p>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">{{ __('الكلية') }}</label>
                    <p class="mb-0">{{ $student->lead->faculty ?? '-' }}</p>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">{{ __('السنة الدراسية') }}</label>
                    <p class="mb-0">{{ $student->lead->academic_year ?? '-' }}</p>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">{{ __('إجمالي المدفوعات') }}</label>
                    <p class="fw-bold text-success mb-0">{{ number_format($totalPaid, 2) }} ج.م</p>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">{{ __('عدد التحويلات') }}</label>
                    <p class="fw-bold text-primary mb-0">{{ $totalPaymentsCount }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ بطاقات الإحصائيات --}}
    <div class="row mb-4">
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
                            <h6 class="mb-0 text-muted">{{ __('الأقساط المسددة') }}</h6>
                            <h3 class="mb-0 fw-bold text-success">{{ $paidInstallments }}</h3>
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
                            <h6 class="mb-0 text-muted">{{ __('الأقساط المعلقة') }}</h6>
                            <h3 class="mb-0 fw-bold text-warning">{{ $pendingInstallments }}</h3>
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
                            <h3 class="mb-0 fw-bold text-danger">{{ $overdueInstallments }}</h3>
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
                            <div class="avatar avatar-xl bg-primary bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-money-bill-wave"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('إجمالي المدفوعات') }}</h6>
                            <h3 class="mb-0 fw-bold text-primary">{{ number_format($totalPaid, 2) }} ج.م</h3>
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
                {{ __('تصفية المدفوعات') }}
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('customer-services.student-financial-profile.payment-history', $student->id) }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">{{ __('من تاريخ') }}</label>
                        <input type="date" name="date_from" class="form-control"
                               value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('إلى تاريخ') }}</label>
                        <input type="date" name="date_to" class="form-control"
                               value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('حالة التحويل') }}</label>
                        <select name="status" class="form-select">
                            <option value="">{{ __('الكل') }}</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('قيد الانتظار') }}</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('مكتمل') }}</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('ملغي') }}</option>
                            <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>{{ __('مسترد') }}</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>{{ __('فشل') }}</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('طريقة الدفع') }}</label>
                        <select name="payment_method" class="form-select">
                            <option value="">{{ __('الكل') }}</option>
                            <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>{{ __('كاش') }}</option>
                            <option value="vodafone_cash" {{ request('payment_method') == 'vodafone_cash' ? 'selected' : '' }}>{{ __('فودافون كاش') }}</option>
                            <option value="instapay" {{ request('payment_method') == 'instapay' ? 'selected' : '' }}>{{ __('إنستا باي') }}</option>
                            <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>{{ __('تحويل بنكي') }}</option>
                            <option value="visa" {{ request('payment_method') == 'visa' ? 'selected' : '' }}>{{ __('فيزا') }}</option>
                            <option value="mastercard" {{ request('payment_method') == 'mastercard' ? 'selected' : '' }}>{{ __('ماستركارد') }}</option>
                        </select>
                    </div>
                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>
                            {{ __('بحث') }}
                        </button>
                        <a href="{{ route('customer-services.student-financial-profile.payment-history', $student->id) }}" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>
                            {{ __('إعادة تعيين') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ✅ جدول المدفوعات --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-list me-2"></i>
                    {{ __('سجل المدفوعات') }}
                    <span class="badge bg-primary ms-2">{{ $payments->total() }}</span>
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
                            <th>{{ __('رقم التحويل') }}</th>
                            <th>{{ __('المبلغ') }}</th>
                            <th>{{ __('طريقة الدفع') }}</th>
                            <th>{{ __('المحفظة المستلمة') }}</th>
                            <th>{{ __('تاريخ التحويل') }}</th>
                            <th>{{ __('الحالة') }}</th>
                            <th>{{ __('الإيصال') }}</th>
                            <th>{{ __('القسط المرتبط') }}</th>
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $index => $payment)
                        <tr class="{{ $payment->status == 'completed' ? 'table-success' : '' }}
                                    {{ $payment->status == 'cancelled' ? 'table-danger' : '' }}">
                            <td class="ps-4">{{ $payments->firstItem() + $index }}</td>
                            <td>
                                <small class="text-muted" title="{{ $payment->id }}">
                                    {{ \Str::limit($payment->id, 12) }}
                                </small>
                                @if($payment->transaction_reference)
                                <br>
                                <small class="text-primary">
                                    <i class="fas fa-hashtag me-1"></i>
                                    {{ $payment->transaction_reference }}
                                </small>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-success">
                                    {{ number_format($payment->amount, 2) }} ج.م
                                </span>
                            </td>
                            <td>
                                @php
                                    $methodIcons = [
                                        'cash' => ['icon' => 'fa-money-bill-wave', 'label' => __('كاش'), 'class' => 'text-success'],
                                        'vodafone_cash' => ['icon' => 'fa-mobile-alt', 'label' => __('فودافون كاش'), 'class' => 'text-info'],
                                        'instapay' => ['icon' => 'fa-university', 'label' => __('إنستا باي'), 'class' => 'text-primary'],
                                        'bank_transfer' => ['icon' => 'fa-building', 'label' => __('تحويل بنكي'), 'class' => 'text-secondary'],
                                        'visa' => ['icon' => 'fa-credit-card', 'label' => __('فيزا'), 'class' => 'text-warning'],
                                        'mastercard' => ['icon' => 'fa-credit-card', 'label' => __('ماستركارد'), 'class' => 'text-warning'],
                                    ];
                                    $method = $methodIcons[$payment->payment_method] ?? ['icon' => 'fa-question', 'label' => $payment->payment_method, 'class' => 'text-muted'];
                                @endphp
                                <span class="{{ $method['class'] }}">
                                    <i class="fas {{ $method['icon'] }} me-1"></i>
                                    {{ $method['label'] }}
                                </span>
                            </td>
                            <td>
                                {{ $payment->toWallet?->name_ar ?? '-' }}
                                @if($payment->toWallet)
                                <br>
                                <small class="text-muted">
                                    {{ number_format($payment->toWallet->current_balance, 2) }} ج.م
                                </small>
                                @endif
                            </td>
                            <td>
                                <div dir="ltr">
                                    {{ $payment->transferred_at ? \Carbon\Carbon::parse($payment->transferred_at)->format('Y-m-d H:i') : '-' }}
                                </div>
                                @if($payment->transferred_at)
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($payment->transferred_at)->diffForHumans() }}
                                </small>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusBadges = [
                                        'pending' => ['class' => 'bg-warning text-dark', 'label' => __('قيد الانتظار')],
                                        'completed' => ['class' => 'bg-success', 'label' => __('مكتمل')],
                                        'cancelled' => ['class' => 'bg-danger', 'label' => __('ملغي')],
                                        'refunded' => ['class' => 'bg-info', 'label' => __('مسترد')],
                                        'failed' => ['class' => 'bg-secondary', 'label' => __('فشل')],
                                    ];
                                    $badge = $statusBadges[$payment->status] ?? $statusBadges['pending'];
                                @endphp
                                <span class="badge {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                                @if($payment->entered_treasury)
                                <br>
                                <small class="text-success">
                                    <i class="fas fa-check-circle me-1"></i>
                                    {{ __('دخل الخزنة') }}
                                </small>
                                @endif
                            </td>
                            <td>
                                @if($payment->receipt_image_path)
                                    <a href="{{ asset('storage/' . $payment->receipt_image_path) }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-primary"
                                       title="{{ __('عرض الإيصال') }}">
                                        <i class="fas fa-image"></i>
                                    </a>
                                @else
                                    <span class="text-muted" title="{{ __('لا يوجد إيصال') }}">
                                        <i class="fas fa-file-slash"></i>
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($payment->paymentInstallment)
                                    <a href="{{ route('customer-services.student-installments.show', $payment->paymentInstallment->id) }}" 
                                       class="btn btn-sm btn-outline-info"
                                       title="{{ __('تفاصيل القسط') }}">
                                        <i class="fas fa-receipt me-1"></i>
                                        {{ __('قسط') }} #{{ $payment->paymentInstallment->installment_number ?? '?' }}
                                    </a>
                                @else
                                    <span class="text-muted" title="{{ __('غير مرتبط بقسط') }}">
                                        <i class="fas fa-ban me-1"></i>
                                        {{ __('دفعة عامة') }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('customer-services.student-financial-profile.show-transfer', [$student->id, $payment->id]) }}" 
                                       class="btn btn-outline-info"
                                       title="{{ __('التفاصيل') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($payment->receipt_image_path)
                                    <a href="{{ asset('storage/' . $payment->receipt_image_path) }}" 
                                       target="_blank" 
                                       class="btn btn-outline-primary"
                                       title="{{ __('تحميل الإيصال') }}">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('لا توجد مدفوعات مسجلة') }}</h5>
                                <p class="text-muted">{{ __('هذا الطالب لم يقم بأي مدفوعات بعد') }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($payments->hasPages())
        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    {{ __('عرض') }}
                    <strong>{{ $payments->firstItem() }}</strong>
                    {{ __('إلى') }}
                    <strong>{{ $payments->lastItem() }}</strong>
                    {{ __('من أصل') }}
                    <strong>{{ $payments->total() }}</strong>
                </div>
                <div>
                    {{ $payments->links('pagination::bootstrap-5') }}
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

// ==================== تأكيد قبل الطباعة ====================
function beforePrint() {
    document.querySelectorAll('.no-print, .btn, .dropdown, nav, .breadcrumb').forEach(el => el.style.display = 'none');
}

function afterPrint() {
    document.querySelectorAll('.no-print, .btn, .dropdown, nav, .breadcrumb').forEach(el => el.style.display = '');
}

window.onbeforeprint = beforePrint;
window.onafterprint = afterPrint;
</script>
@endsection

@section('styles')
<style>
.avatar {
    width: 48px;
    height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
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
/* تحسينات للطباعة */
@media print {
    .no-print, .btn, .dropdown, nav, .breadcrumb, .card-header .btn-group {
        display: none !important;
    }
    .card {
        break-inside: avoid;
        box-shadow: none !important;
        border: 1px solid #dee2e6 !important;
    }
    body {
        font-size: 12pt;
    }
    .table {
        font-size: 10pt;
    }
}
</style>
@endsection