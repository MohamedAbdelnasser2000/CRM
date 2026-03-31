@extends('layouts.Dashboard')

@section('title', __('تفاصيل التحويل المالي'))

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
                {{ __('تفاصيل التحويل') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة وأزرار الإجراءات --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-exchange-alt text-primary me-2"></i>
                {{ __('تفاصيل التحويل المالي') }}
            </h4>
            <p class="text-muted mb-0">
                {{ $student->lead->full_name ?? __('غير متوفر') }}
            </p>
        </div>
        <div class="btn-group" role="group">
            <a href="{{ route('customer-services.student-financial-profile.show', $student->id) }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i>
                {{ __('الملف المالي') }}
            </a>
            <a href="{{ route('customer-services.student-financial-profile.payment-history', $student->id) }}" 
               class="btn btn-outline-info">
                <i class="fas fa-history me-1"></i>
                {{ __('سجل المدفوعات') }}
            </a>
            <button class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i>
                {{ __('طباعة') }}
            </button>
        </div>
    </div>

    <div class="row">
        {{-- ✅ العمود الأيمن: معلومات التحويل --}}
        <div class="col-lg-8">
            
            {{-- بطاقة معلومات التحويل الأساسية --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        {{ __('معلومات التحويل') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('رقم التحويل') }}</label>
                            <p class="fw-bold mb-0">
                                <small class="text-muted">{{ Str::limit($transfer->id, 20) }}</small>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('المبلغ') }}</label>
                            <p class="fw-bold text-success mb-0">{{ number_format($transfer->amount, 2) }} ج.م</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('العملة') }}</label>
                            <p class="fw-bold mb-0">{{ $transfer->currency ?? 'EGP' }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('طريقة الدفع') }}</label>
                            <p class="fw-bold mb-0">
                                @php
                                    $methodLabels = [
                                        'cash' => __('كاش'),
                                        'vodafone_cash' => __('فودافون كاش'),
                                        'instapay' => __('إنستا باي'),
                                        'bank_transfer' => __('تحويل بنكي'),
                                        'visa' => __('فيزا'),
                                        'mastercard' => __('ماستركارد'),
                                    ];
                                @endphp
                                {{ $methodLabels[$transfer->payment_method] ?? $transfer->payment_method }}
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('الحالة') }}</label>
                            <p class="mb-0">
                                @php
                                    $statusBadges = [
                                        'pending' => ['class' => 'bg-warning text-dark', 'label' => __('قيد الانتظار')],
                                        'completed' => ['class' => 'bg-success', 'label' => __('مكتمل')],
                                        'cancelled' => ['class' => 'bg-danger', 'label' => __('ملغي')],
                                        'refunded' => ['class' => 'bg-info', 'label' => __('مسترد')],
                                        'failed' => ['class' => 'bg-secondary', 'label' => __('فشل')],
                                    ];
                                    $badge = $statusBadges[$transfer->status] ?? $statusBadges['pending'];
                                @endphp
                                <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('تاريخ التحويل') }}</label>
                            <p class="fw-bold mb-0">
                                {{ $transfer->transferred_at ? \Carbon\Carbon::parse($transfer->transferred_at)->format('Y-m-d H:i') : '-' }}
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('رقم المعاملة') }}</label>
                            <p class="fw-bold mb-0">{{ $transfer->transaction_reference ?? '-' }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('دخل الخزنة') }}</label>
                            <p class="mb-0">
                                @if($transfer->entered_treasury)
                                    <span class="badge bg-success">{{ __('نعم') }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ __('لا') }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('ملاحظات التحويل') }}</label>
                            <p class="fw-bold mb-0">{{ $transfer->transfer_notes ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- بطاقة المحفظة المستلمة --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-wallet me-2"></i>
                        {{ __('المحفظة المستلمة') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('اسم المحفظة') }}</label>
                            <p class="fw-bold mb-0">{{ $transfer->toWallet?->name_ar ?? '-' }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('نوع المحفظة') }}</label>
                            <p class="mb-0">
                                @php
                                    $typeLabels = [
                                        'bank' => __('بنك'),
                                        'wallet' => __('محفظة إلكترونية'),
                                        'cash' => __('كاش'),
                                        'credit_card' => __('بطاقة ائتمان'),
                                    ];
                                @endphp
                                {{ $typeLabels[$transfer->toWallet?->type] ?? $transfer->toWallet?->type ?? '-' }}
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('الرصيد الحالي') }}</label>
                            <p class="fw-bold text-primary mb-0">{{ number_format($transfer->toWallet?->current_balance ?? 0, 2) }} ج.م</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- بطاقة القسط المرتبط (إن وجد) --}}
            @if($transfer->paymentInstallment)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>
                        {{ __('القسط المرتبط') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('رقم القسط') }}</label>
                            <p class="fw-bold mb-0">
                                <a href="{{ route('customer-services.student-installments.show', $transfer->paymentInstallment->id) }}">
                                    #{{ Str::limit($transfer->paymentInstallment->id, 12) }}
                                </a>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('مبلغ القسط') }}</label>
                            <p class="fw-bold mb-0">{{ number_format($transfer->paymentInstallment->amount, 2) }} ج.م</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('حالة القسط') }}</label>
                            <p class="mb-0">
                                <span class="badge bg-{{ $transfer->paymentInstallment->status === 'paid' ? 'success' : 'warning' }}">
                                    {{ __($transfer->paymentInstallment->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('تاريخ الاستحقاق') }}</label>
                            <p class="fw-bold mb-0">
                                {{ $transfer->paymentInstallment->due_date ? \Carbon\Carbon::parse($transfer->paymentInstallment->due_date)->format('Y-m-d') : '-' }}
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('تاريخ السداد') }}</label>
                            <p class="fw-bold mb-0">
                                {{ $transfer->paymentInstallment->paid_at ? \Carbon\Carbon::parse($transfer->paymentInstallment->paid_at)->format('Y-m-d') : '-' }}
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('الكورس') }}</label>
                            <p class="fw-bold mb-0">
                                {{ $transfer->paymentInstallment->financialPlan?->enrollment?->courseInstance?->course?->title_ar ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- بطاقة الإيصال --}}
            @if($transfer->receipt_image_path)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-image me-2"></i>
                        {{ __('صورة الإيصال') }}
                    </h6>
                </div>
                <div class="card-body text-center">
                    <img src="{{ asset('storage/' . $transfer->receipt_image_path) }}" 
                         alt="{{ __('إيصال الدفع') }}"
                         class="img-fluid rounded shadow-sm"
                         style="max-height: 400px;">
                    <div class="mt-3">
                        <a href="{{ asset('storage/' . $transfer->receipt_image_path) }}" 
                           target="_blank" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-external-link-alt me-1"></i>
                            {{ __('فتح في نافذة جديدة') }}
                        </a>
                        <a href="{{ asset('storage/' . $transfer->receipt_image_path) }}" 
                           download
                           class="btn btn-outline-success">
                            <i class="fas fa-download me-1"></i>
                            {{ __('تحميل') }}
                        </a>
                    </div>
                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('اسم الملف') }}</label>
                            <p class="fw-bold mb-0">{{ $transfer->receipt_image ?? '-' }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('نوع الملف') }}</label>
                            <p class="fw-bold mb-0">{{ $transfer->receipt_mime_type ?? '-' }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('حجم الملف') }}</label>
                            <p class="fw-bold mb-0">{{ number_format($transfer->receipt_size / 1024, 2) }} KB</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- ✅ العمود الأيسر: معلومات الطالب والمسؤول --}}
        <div class="col-lg-4">
            
            {{-- بطاقة معلومات الطالب --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-user-graduate me-2"></i>
                        {{ __('الطالب') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar avatar-xl bg-secondary bg-gradient rounded-circle mb-2">
                            <span class="avatar-initial fs-4">
                                {{ substr($student->lead->full_name ?? 'N/A', 0, 1) }}
                            </span>
                        </div>
                        <h5 class="mb-1">{{ $student->lead->full_name ?? __('غير متوفر') }}</h5>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="text-muted small">{{ __('البريد الإلكتروني') }}</label>
                            <p class="mb-0">{{ $student->lead->email ?? '-' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('رقم الهاتف') }}</label>
                            <p class="mb-0">{{ $student->lead->phone ?? '-' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('الجامعة') }}</label>
                            <p class="mb-0">{{ $student->lead->university ?? '-' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('الكلية') }}</label>
                            <p class="mb-0">{{ $student->lead->faculty ?? '-' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('السنة الدراسية') }}</label>
                            <p class="mb-0">{{ $student->lead->academic_year ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- بطاقة المسؤول المستلم --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-user-tie me-2"></i>
                        {{ __('المسؤول المستلم') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="text-muted small">{{ __('الاسم') }}</label>
                            <p class="fw-bold mb-0">{{ $transfer->receiver?->name ?? '-' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('البريد الإلكتروني') }}</label>
                            <p class="mb-0">{{ $transfer->receiver?->email ?? '-' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('المنصب') }}</label>
                            <p class="mb-0">{{ $transfer->receiver?->position ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- بطاقة قيد الخزينة --}}
            @if($transfer->treasuryEntry)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-book me-2"></i>
                        {{ __('قيد الخزينة') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="text-muted small">{{ __('رقم القيد') }}</label>
                            <p class="fw-bold mb-0">
                                <small class="text-muted">{{ Str::limit($transfer->treasuryEntry->id, 15) }}</small>
                            </p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('نوع القيد') }}</label>
                            <p class="mb-0">
                                <span class="badge bg-{{ $transfer->treasuryEntry->entry_type === 'incoming' ? 'success' : 'danger' }}">
                                    {{ __($transfer->treasuryEntry->entry_type) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('الحالة') }}</label>
                            <p class="mb-0">
                                <span class="badge bg-{{ $transfer->treasuryEntry->status === 'posted' ? 'success' : 'warning' }}">
                                    {{ __($transfer->treasuryEntry->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('تاريخ القيد') }}</label>
                            <p class="fw-bold mb-0">
                                {{ $transfer->treasuryEntry->created_at ? \Carbon\Carbon::parse($transfer->treasuryEntry->created_at)->format('Y-m-d H:i') : '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- بطاقة الإجراءات --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>
                        {{ __('الإجراءات') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('customer-services.student-financial-profile.payment-history', $student->id) }}" 
                           class="btn btn-outline-info">
                            <i class="fas fa-history me-2"></i>
                            {{ __('سجل المدفوعات') }}
                        </a>
                        <a href="{{ route('customer-services.student-financial-profile.show', $student->id) }}" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-user me-2"></i>
                            {{ __('الملف المالي') }}
                        </a>
                        @if($transfer->paymentInstallment)
                        <a href="{{ route('customer-services.student-installments.show', $transfer->paymentInstallment->id) }}" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-receipt me-2"></i>
                            {{ __('تفاصيل القسط') }}
                        </a>
                        @endif
                        <button class="btn btn-outline-success" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>
                            {{ __('طباعة') }}
                        </button>
                    </div>
                </div>
            </div>

        </div>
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
    width: 80px;
    height: 80px;
    font-size: 32px;
}
.card {
    border-radius: 12px;
}
/* تحسينات للطباعة */
@media print {
    .no-print, .btn, .dropdown, nav, .breadcrumb {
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
}
</style>
@endsection