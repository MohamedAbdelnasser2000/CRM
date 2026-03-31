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
                <a href="{{ route('customer-services.student-installments.index') }}">
                    {{ __('أقساط الطلاب') }}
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
                <i class="fas fa-receipt text-primary me-2"></i>
                {{ __('سجل مدفوعات الطالب') }}
            </h4>
            <p class="text-muted mb-0">
                {{ $student->lead->full_name ?? __('غير متوفر') }}
            </p>
        </div>
        <div class="btn-group" role="group">
            <a href="{{ route('customer-services.student-installments.index') }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i>
                {{ __('عودة') }}
            </a>
            <a href="{{ route('customer-services.students.show', $student->id) }}" 
               class="btn btn-outline-info">
                <i class="fas fa-user-graduate me-1"></i>
                {{ __('ملف الطالب') }}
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
                    <label class="text-muted small">{{ __('الرقم الجامعي') }}</label>
                    <p class="mb-0">{{ $student->student_id_number ?? '-' }}</p>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">{{ __('إجمالي المدفوعات') }}</label>
                    <p class="fw-bold text-primary mb-0">{{ number_format($totalPaid, 2) }} ج.م</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ جدول المدفوعات --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-list me-2"></i>
                    {{ __('سجل المدفوعات') }}
                    <span class="badge bg-primary ms-2">{{ $totalPaymentsCount }}</span>
                </h6>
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
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $index => $payment)
                        <tr>
                            <td class="ps-4">{{ $payments->firstItem() + $index }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ Str::limit($payment->id, 12) }}
                                </small>
                            </td>
                            <td>
                                <span class="fw-bold text-primary">
                                    {{ number_format($payment->amount, 2) }} ج.م
                                </span>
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
                                    $method = $methodIcons[$payment->payment_method] ?? ['icon' => 'fa-question', 'label' => $payment->payment_method];
                                @endphp
                                <span class="text-muted">
                                    <i class="fas {{ $method['icon'] }} me-1"></i>
                                    {{ $method['label'] }}
                                </span>
                            </td>
                            <td>
                                {{ $payment->toWallet?->name_ar ?? '-' }}
                            </td>
                            <td>
                                <div dir="ltr">
                                    {{ $payment->transferred_at ? \Carbon\Carbon::parse($payment->transferred_at)->format('Y-m-d H:i') : '-' }}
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
                                    $badge = $statusBadges[$payment->status] ?? $statusBadges['pending'];
                                @endphp
                                <span class="badge {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td>
                                @if($payment->receipt_image_path)
                                    <a href="{{ asset('storage/' . $payment->receipt_image_path) }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-image"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                {{-- بعد (صحيح) --}}
                                @if($payment->payment_id)
                                    <a href="{{ route('customer-services.student-installments.show', $payment->payment_id) }}" 
                                    class="btn btn-sm btn-outline-info"
                                    title="{{ __('تفاصيل القسط') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                @else
                                    <span class="text-muted" title="{{ __('غير مرتبط بقسط') }}">
                                        <i class="fas fa-ban"></i>
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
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
</style>
@endsection