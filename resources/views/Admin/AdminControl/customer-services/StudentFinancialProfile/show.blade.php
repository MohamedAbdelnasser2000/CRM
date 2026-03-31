@extends('layouts.Dashboard')

@section('title', __('الملف المالي للطالب'))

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
                <a href="{{ route('customer-services.students.index') }}">
                    {{ __('الطلاب') }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ __('الملف المالي') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة وأزرار الإجراءات --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-file-invoice-dollar text-primary me-2"></i>
                {{ __('الملف المالي للطالب') }}
            </h4>
            <p class="text-muted mb-0">{{ $student->lead->full_name ?? __('غير متوفر') }}</p>
        </div>
        <div class="btn-group" role="group">
            <a href="{{ route('customer-services.students.show', $student->id) }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i>
                {{ __('ملف الطالب') }}
            </a>
            <a href="{{ route('customer-services.student-financial-profile.payment-history', $student->id) }}" 
               class="btn btn-outline-info">
                <i class="fas fa-history me-1"></i>
                {{ __('سجل المدفوعات') }}
            </a>
            <a href="{{ route('customer-services.payment-assistance.create', $student->id) }}" 
               class="btn btn-outline-info">
                <i class="fas fa-history me-1"></i>
                {{ __('طلب مالى') }}
            </a>
            <a href="{{ route('customer-services.student-financial-profile.export', $student->id, ['format' => 'csv']) }}" 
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

    {{-- ✅ بطاقات الإحصائيات الشاملة --}}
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
                            <h6 class="mb-0 text-muted">{{ __('إجمالي المدفوع') }}</h6>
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
                            <div class="avatar avatar-xl bg-warning bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-clock"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('المتبقي') }}</h6>
                            <h3 class="mb-0 fw-bold text-warning">{{ number_format($stats['total_pending'], 2) }} ج.م</h3>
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
                                    <i class="fas fa-exchange-alt"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('عدد التحويلات') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ $stats['total_transfers'] }}</h3>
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
                                    <i class="fas fa-percentage"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('نسبة الإنجاز') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ $stats['completion_rate'] }}%</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ معلومات الطالب الشخصية --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0">
                <i class="fas fa-user me-2"></i>
                {{ __('معلومات الطالب') }}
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
                    <label class="text-muted small">{{ __('التخصص') }}</label>
                    <p class="mb-0">{{ $student->lead->major ?? '-' }}</p>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">{{ __('حالة الطالب') }}</label>
                    <p class="mb-0">
                        <span class="badge bg-{{ $student->is_active ? 'success' : 'secondary' }}">
                            {{ $student->is_active ? __('نشط') : __('غير نشط') }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ التسجيلات والكورسات --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0">
                <i class="fas fa-graduation-cap me-2"></i>
                {{ __('التسجيلات والكورسات') }}
                <span class="badge bg-primary ms-2">{{ $student->enrollments->count() }}</span>
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">{{ __('#') }}</th>
                            <th>{{ __('الكورس') }}</th>
                            <th>{{ __('تاريخ البدء') }}</th>
                            <th>{{ __('إجمالي المبلغ') }}</th>
                            <th>{{ __('المدفوع') }}</th>
                            <th>{{ __('المتبقي') }}</th>
                            <th>{{ __('الأقساط') }}</th>
                            <th>{{ __('نسبة الإنجاز') }}</th>
                            <th>{{ __('حالة الدفع') }}</th>
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enrollmentStats as $index => $enrollmentData)
                        <tr class="{{ $enrollmentData['overdue_installments_count'] > 0 ? 'table-danger' : '' }}
                                    {{ $enrollmentData['completion_rate'] == 100 ? 'table-success' : '' }}">
                            <td class="ps-4">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-semibold">
                                    {{ $enrollmentData['enrollment']->courseInstance->course->title_ar ?? 
                                       $enrollmentData['enrollment']->courseInstance->course->title_en ?? '-' }}
                                </div>
                                <small class="text-muted">
                                    {{ $enrollmentData['enrollment']->courseInstance->instructor?->first_name ?? '' }} 
                                    {{ $enrollmentData['enrollment']->courseInstance->instructor?->last_name ?? '' }}
                                </small>
                            </td>
                            <td>
                                {{ $enrollmentData['enrollment']->courseInstance->start_date ? 
                                   \Carbon\Carbon::parse($enrollmentData['enrollment']->courseInstance->start_date)->format('Y-m-d') : '-' }}
                            </td>
                            <td>
                                <span class="fw-bold">{{ number_format($enrollmentData['total_amount'], 2) }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-success">{{ number_format($enrollmentData['paid_amount'], 2) }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-warning">{{ number_format($enrollmentData['remaining_amount'], 2) }}</span>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $enrollmentData['paid_installments_count'] }}/{{ $enrollmentData['installments_count'] }}</span>
                                @if($enrollmentData['overdue_installments_count'] > 0)
                                    <br>
                                    <small class="text-danger">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        {{ $enrollmentData['overdue_installments_count'] }} متأخر
                                    </small>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $enrollmentData['completion_rate'] }}%">
                                        </div>
                                    </div>
                                    <span class="small fw-bold">{{ $enrollmentData['completion_rate'] }}%</span>
                                </div>
                            </td>
                            <td>
                                @php
                                    $paymentStatusBadges = [
                                        'paid' => ['class' => 'bg-success', 'label' => __('مدفوع')],
                                        'partial' => ['class' => 'bg-warning text-dark', 'label' => __('جزئي')],
                                        'pending' => ['class' => 'bg-danger', 'label' => __('معلق')],
                                        'waived' => ['class' => 'bg-info', 'label' => __('معفى')],
                                    ];
                                    $badge = $paymentStatusBadges[$enrollmentData['enrollment']->payment_status ?? 'pending'] ?? $paymentStatusBadges['pending'];
                                @endphp
                                <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                            </td>
                            {{-- ✅ الإجراءات - تم التصحيح --}}
                            <td class="text-center">
                                @php
                                    $firstInstallment = $enrollmentData['enrollment']->financialPlan?->installments?->first();
                                    $hasInstallment = $firstInstallment && $firstInstallment->id;
                                @endphp
                                
                                @if($hasInstallment)
                                    <a href="{{ route('customer-services.student-financial-profile.installment-details', [
                                        'studentId' => $student->id, 
                                        'installmentId' => $firstInstallment->id
                                    ]) }}" 
                                    class="btn btn-sm btn-outline-info"
                                    title="{{ __('تفاصيل الأقساط') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                @else
                                    {{-- زر معطل أو رسالة عندما لا توجد أقساط --}}
                                    <button class="btn btn-sm btn-outline-secondary" disabled title="{{ __('لا توجد أقساط') }}">
                                        <i class="fas fa-eye-slash"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('لا توجد تسجيلات لهذا الطالب') }}</h5>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ✅ آخر التحويلات المالية --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-exchange-alt me-2"></i>
                    {{ __('آخر التحويلات المالية') }}
                    <span class="badge bg-success ms-2">{{ $transfers->take(5)->count() }}</span>
                </h6>
                <a href="{{ route('customer-services.student-financial-profile.payment-history', $student->id) }}" 
                   class="btn btn-sm btn-outline-primary">
                    {{ __('عرض الكل') }} <i class="fas fa-arrow-left ms-1"></i>
                </a>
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
                            <th>{{ __('المحفظة') }}</th>
                            <th>{{ __('تاريخ التحويل') }}</th>
                            <th>{{ __('الحالة') }}</th>
                            <th>{{ __('الإيصال') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transfers->take(5) as $index => $transfer)
                        <tr>
                            <td class="ps-4">{{ $index + 1 }}</td>
                            <td>
                                <small class="text-muted">{{ \Str::limit($transfer->id, 12) }}</small>
                            </td>
                            <td>
                                <span class="fw-bold text-success">{{ number_format($transfer->amount, 2) }} ج.م</span>
                            </td>
                            <td>
                                @php
                                    $methodIcons = [
                                        'cash' => ['icon' => 'fa-money-bill-wave', 'label' => __('كاش')],
                                        'vodafone_cash' => ['icon' => 'fa-mobile-alt', 'label' => __('فودافون كاش')],
                                        'instapay' => ['icon' => 'fa-university', 'label' => __('إنستا باي')],
                                        'bank_transfer' => ['icon' => 'fa-building', 'label' => __('تحويل بنكي')],
                                        'visa' => ['icon' => 'fa-credit-card', 'label' => __('فيزا')],
                                        'mastercard' => ['icon' => 'fa-credit-card', 'label' => __('ماستركارد')],
                                    ];
                                    $method = $methodIcons[$transfer->payment_method] ?? ['icon' => 'fa-question', 'label' => $transfer->payment_method];
                                @endphp
                                <span class="text-muted">
                                    <i class="fas {{ $method['icon'] }} me-1"></i>
                                    {{ $method['label'] }}
                                </span>
                            </td>
                            <td>{{ $transfer->toWallet?->name_ar ?? '-' }}</td>
                            <td>
                                <div dir="ltr">
                                    {{ $transfer->transferred_at ? \Carbon\Carbon::parse($transfer->transferred_at)->format('Y-m-d H:i') : '-' }}
                                </div>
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
                                    $badge = $statusBadges[$transfer->status] ?? $statusBadges['pending'];
                                @endphp
                                <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                            </td>
                            <td>
                                @if($transfer->receipt_image_path)
                                    <a href="{{ asset('storage/' . $transfer->receipt_image_path) }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-image"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('لا توجد تحويلات مالية') }}</h5>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ✅ الأقساط المستحقة --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0">
                <i class="fas fa-calendar-alt me-2"></i>
                {{ __('الأقساط المستحقة') }}
                <span class="badge bg-danger ms-2">{{ $installments->where('status', 'pending')->count() }}</span>
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">{{ __('#') }}</th>
                            <th>{{ __('القسط') }}</th>
                            <th>{{ __('الكورس') }}</th>
                            <th>{{ __('المبلغ') }}</th>
                            <th>{{ __('تاريخ الاستحقاق') }}</th>
                            <th>{{ __('الحالة') }}</th>
                            <th>{{ __('تاريخ السداد') }}</th>
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($installments->take(10) as $index => $installment)
                        <tr class="{{ $installment->status == 'overdue' ? 'table-danger' : '' }}
                                    {{ $installment->status == 'paid' ? 'table-success' : '' }}">
                            <td class="ps-4">{{ $index + 1 }}</td>
                            <td>
                                @if($installment->installment_number)
                                    {{ __('قسط') }} #{{ $installment->installment_number }}/{{ $installment->total_installments }}
                                @else
                                    {{ __('قسط') }}
                                @endif
                                @if($installment->is_initial)
                                    <br>
                                    <span class="badge bg-warning text-dark">{{ __('مقدم') }}</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $installment->financialPlan->enrollment->courseInstance->course->title_ar ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="fw-bold">{{ number_format($installment->amount, 2) }} ج.م</span>
                            </td>
                            <td>
                                <div dir="ltr">
                                    {{ \Carbon\Carbon::parse($installment->due_date)->format('Y-m-d') }}
                                </div>
                                @if(\Carbon\Carbon::parse($installment->due_date)->isPast() && $installment->status == 'pending')
                                    <span class="badge bg-danger">{{ __('متأخر') }}</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusBadges = [
                                        'pending' => ['class' => 'bg-warning text-dark', 'label' => __('قيد الانتظار')],
                                        'paid' => ['class' => 'bg-success', 'label' => __('تم السداد')],
                                        'overdue' => ['class' => 'bg-danger', 'label' => __('متأخر')],
                                        'waived' => ['class' => 'bg-info', 'label' => __('معفى')],
                                        'cancelled' => ['class' => 'bg-secondary', 'label' => __('ملغي')],
                                    ];
                                    $badge = $statusBadges[$installment->status] ?? $statusBadges['pending'];
                                @endphp
                                <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                            </td>
                            <td>
                                {{ $installment->paid_at ? \Carbon\Carbon::parse($installment->paid_at)->format('Y-m-d') : '-' }}
                            </td>
                            <td class="text-center">
                                @if($installment->status == 'pending')
                                    <a href="{{ route('customer-services.student-installments.pay', $installment->id) }}" 
                                       class="btn btn-sm btn-outline-success"
                                       title="{{ __('تسديد') }}">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </a>
                                @endif
                                <a href="{{ route('customer-services.student-installments.show', $installment->id) }}" 
                                   class="btn btn-sm btn-outline-info"
                                   title="{{ __('التفاصيل') }}">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('لا توجد أقساط مستحقة') }}</h5>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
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
    document.querySelectorAll('.no-print, .btn, .dropdown').forEach(el => el.style.display = 'none');
}

function afterPrint() {
    document.querySelectorAll('.no-print, .btn, .dropdown').forEach(el => el.style.display = '');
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
    .no-print, .btn, .dropdown, nav, .breadcrumb {
        display: none !important;
    }
    .card {
        break-inside: avoid;
        box-shadow: none !important;
        border: 1px solid #dee2e6 !important;
    }
}
</style>
@endsection