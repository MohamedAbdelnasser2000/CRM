@extends('layouts.Dashboard')

@section('title', __('طلاب الكورس - حالة السداد'))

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
                {{ __('طلاب الكورس') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ معلومات الكورس --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-primary text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-graduation-cap me-2"></i>
                    {{ __('معلومات الكورس') }}
                </h6>
                <a href="{{ route('customer-services.student-installments.index') }}" 
                   class="btn btn-sm btn-light">
                    <i class="fas fa-arrow-right me-1"></i>
                    {{ __('عودة') }}
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-3">
                    @if($courseInstance->course->image)
                        <img src="{{ asset('storage/' . $courseInstance->course->image) }}" 
                             alt="{{ $courseInstance->course->title_ar }}"
                             class="img-fluid rounded" 
                             style="max-height: 150px;">
                    @else
                        <div class="avatar avatar-xl bg-secondary bg-gradient rounded mb-3">
                            <span class="avatar-initial">
                                <i class="fas fa-book"></i>
                            </span>
                        </div>
                    @endif
                </div>
                <div class="col-md-9">
                    <h4 class="mb-3">{{ $courseInstance->course->title_ar ?? $courseInstance->course->title_en }}</h4>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('المدرس') }}</label>
                            <p class="fw-bold mb-0">
                                @if($courseInstance->instructor)
                                    {{ $courseInstance->instructor->name ?? $courseInstance->instructor->name_en }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('تاريخ البدء') }}</label>
                            <p class="fw-bold mb-0">
                                {{ $courseInstance->start_date ? \Carbon\Carbon::parse($courseInstance->start_date)->translatedFormat('d F Y') : '-' }}
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('تاريخ الانتهاء') }}</label>
                            <p class="fw-bold mb-0">
                                {{ $courseInstance->end_date ? \Carbon\Carbon::parse($courseInstance->end_date)->translatedFormat('d F Y') : '-' }}
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('عدد الطلاب') }}</label>
                            <p class="fw-bold mb-0">{{ $stats['total_students'] }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('إجمالي المدفوع') }}</label>
                            <p class="fw-bold text-success mb-0">{{ number_format($stats['total_paid'], 2) }} ج.م</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('طلاب متأخرين') }}</label>
                            <p class="fw-bold text-danger mb-0">{{ $stats['students_with_overdue'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ قسم الإحصائيات المالية للكورس --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0">
                <i class="fas fa-coins me-2"></i>
                {{ __('الإحصائيات المالية للكورس') }}
            </h6>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-3 mb-3">
                    <div class="p-3 bg-light rounded">
                        <i class="fas fa-wallet fa-2x text-success mb-2"></i>
                        <h5 class="fw-bold text-success mb-1">
                            {{ number_format($stats['total_revenue'] ?? 0, 2) }} ج.م
                        </h5>
                        <small class="text-muted">{{ __('المبلغ في الخزنة') }}</small>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="p-3 bg-light rounded">
                        <i class="fas fa-hourglass-half fa-2x text-warning mb-2"></i>
                        <h5 class="fw-bold text-warning mb-1">
                            {{ number_format($stats['total_pending'] ?? 0, 2) }} ج.م
                        </h5>
                        <small class="text-muted">{{ __('المتبقي على الطلاب') }}</small>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="p-3 bg-light rounded">
                        <i class="fas fa-file-invoice-dollar fa-2x text-primary mb-2"></i>
                        <h5 class="fw-bold text-primary mb-1">
                            {{ number_format($stats['total_expected'] ?? 0, 2) }} ج.م
                        </h5>
                        <small class="text-muted">{{ __('إجمالي المستحق') }}</small>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="p-3 bg-light rounded">
                        <i class="fas fa-percentage fa-2x text-info mb-2"></i>
                        <h5 class="fw-bold text-info mb-1">
                            {{ $stats['revenue_completion_rate'] ?? 0 }}%
                        </h5>
                        <small class="text-muted">{{ __('نسبة التحصيل') }}</small>
                    </div>
                </div>
            </div>
            
            {{-- شريط التقدم للتحصيل --}}
            <div class="mt-3">
                <div class="d-flex justify-content-between mb-1">
                    <small class="text-muted">{{ __('نسبة تحصيل الإيرادات') }}</small>
                    <small class="fw-bold">{{ $stats['revenue_completion_rate'] ?? 0 }}%</small>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-success" role="progressbar" 
                         style="width: {{ $stats['revenue_completion_rate'] ?? 0 }}%" 
                         aria-valuenow="{{ $stats['revenue_completion_rate'] ?? 0 }}" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                    </div>
                </div>
                <small class="text-muted d-block mt-1">
                    {{ __('تم تحصيل') }} {{ number_format($stats['total_revenue'] ?? 0, 2) }} ج.م 
                    {{ __('من أصل') }} {{ number_format($stats['total_expected'] ?? 0, 2) }} ج.م
                </small>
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
                            <div class="avatar avatar-xl bg-info bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-users"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('إجمالي الطلاب') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ $stats['total_students'] ?? 0 }}</h3>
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
                            <h6 class="mb-0 text-muted">{{ __('سداد كامل') }}</h6>
                            <h3 class="mb-0 fw-bold text-success">{{ $stats['fully_paid_students'] ?? 0 }}</h3>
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
                            <h3 class="mb-0 fw-bold text-warning">{{ number_format($stats['total_pending'] ?? 0, 2) }} ج.م</h3>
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
                            <h6 class="mb-0 text-muted">{{ __('طلاب متأخرين') }}</h6>
                            <h3 class="mb-0 fw-bold text-danger">{{ $stats['students_with_overdue'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ جدول الطلاب --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0">
                <i class="fas fa-table me-2"></i>
                {{ __('قائمة الطلاب وحالة السداد') }}
                <span class="badge bg-primary ms-2">{{ count($studentsData ?? []) }}</span>
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">{{ __('#') }}</th>
                            <th>{{ __('الطالب') }}</th>
                            <th>{{ __('إجمالي الأقساط') }}</th>
                            <th>{{ __('المسددة') }}</th>
                            <th>{{ __('المتبقية') }}</th>
                            <th>{{ __('المتأخرة') }}</th>
                            <th>{{ __('إجمالي المدفوع') }}</th>
                            <th>{{ __('إجمالي المتبقي') }}</th>
                            <th>{{ __('نسبة الإنجاز') }}</th>
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($studentsData ?? [] as $index => $data)
                        <tr class="{{ ($data['overdue_count'] ?? 0) > 0 ? 'table-danger' : '' }}
                                    {{ (($data['pending_count'] ?? 0) == 0 && ($data['total_installments'] ?? 0) > 0) ? 'table-success' : '' }}">
                            <td class="ps-4">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-secondary bg-gradient rounded-circle me-2">
                                        <span class="avatar-initial text-white">
                                            {{ substr(($data['lead']->full_name ?? 'N/A'), 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">
                                            {{ $data['lead']->full_name ?? __('غير متوفر') }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-phone me-1"></i>
                                            {{ $data['lead']->phone ?? '-' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $data['total_installments'] ?? 0 }}</span>
                            </td>
                            <td>
                                <span class="badge bg-success">{{ $data['paid_count'] ?? 0 }}</span>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">{{ $data['pending_count'] ?? 0 }}</span>
                            </td>
                            <td>
                                @if(($data['overdue_count'] ?? 0) > 0)
                                    <span class="badge bg-danger">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        {{ $data['overdue_count'] }}
                                    </span>
                                @else
                                    <span class="text-muted">0</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-success">
                                    {{ number_format($data['total_paid'] ?? 0, 2) }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-warning">
                                    {{ number_format($data['total_pending'] ?? 0, 2) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $data['completion_rate'] ?? 0 }}%" 
                                             aria-valuenow="{{ $data['completion_rate'] ?? 0 }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <span class="small fw-bold">{{ $data['completion_rate'] ?? 0 }}%</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    {{-- زر عرض أقساط الطالب --}}
                                    <button type="button" 
                                            class="btn btn-outline-info"
                                            onclick="toggleStudentInstallments('{{ $data['student']->id ?? '' }}')"
                                            title="{{ __('عرض الأقساط') }}">
                                        <i class="fas fa-list"></i>
                                    </button>
                                    
                                    {{-- زر سجل المدفوعات --}}
                                    <a href="{{ route('customer-services.student-installments.student-payments', $data['student']->id ?? '') }}"
                                       class="btn btn-outline-secondary"
                                       title="{{ __('سجل المدفوعات') }}">
                                        <i class="fas fa-receipt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        
                        {{-- صف مخفي لعرض أقساط الطالب --}}
                        <tr id="student-installments-{{ $data['student']->id ?? '' }}" 
                            class="student-installments-row" 
                            style="display: none;">
                            <td colspan="10" class="p-0">
                                <div class="card border-0 m-3">
                                    <div class="card-header bg-light">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">
                                                <i class="fas fa-receipt me-2"></i>
                                                {{ __('أقساط الطالب:') }} {{ $data['lead']->full_name ?? '' }}
                                            </h6>
                                            <button type="button" class="btn-close" 
                                                    onclick="toggleStudentInstallments('{{ $data['student']->id ?? '' }}')">
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm mb-0">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th>{{ __('#') }}</th>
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
                                                    @foreach(($data['all_installments'] ?? collect()) as $instIndex => $installment)
                                                    <tr class="{{ $installment->status == 'overdue' ? 'table-danger' : '' }}
                                                                {{ $installment->status == 'paid' ? 'table-success' : '' }}">
                                                        <td>
                                                            @if($installment->installment_number)
                                                                {{ $installment->installment_number }}/{{ $installment->total_installments }}
                                                            @else
                                                                {{ $instIndex + 1 }}
                                                            @endif
                                                            @if($installment->is_initial)
                                                                <br><span class="badge bg-warning text-dark">{{ __('مقدم') }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <strong>{{ number_format($installment->amount, 2) }}</strong>
                                                        </td>
                                                        <td>
                                                            {{ \Carbon\Carbon::parse($installment->due_date)->format('Y-m-d') }}
                                                            @if(\Carbon\Carbon::parse($installment->due_date)->isPast() && $installment->status == 'pending')
                                                                <br><span class="badge bg-danger">{{ __('متأخر') }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            {{ $installment->paid_at ? \Carbon\Carbon::parse($installment->paid_at)->format('Y-m-d') : '-' }}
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
                                                            <span class="badge {{ $badge['class'] }}">
                                                                {{ $badge['label'] }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            {{ $installment->payment_method ? __($installment->payment_method) : '-' }}
                                                        </td>
                                                        <td>
                                                            <small>{{ $installment->financialPlan->policy->name_ar ?? 'N/A' }}</small>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="btn-group btn-group-sm">
                                                                @if($installment->status == 'pending')
                                                                    <a href="{{ route('customer-services.student-installments.pay', $installment->id) }}"
                                                                       class="btn btn-outline-success"
                                                                       title="{{ __('تسديد') }}">
                                                                        <i class="fas fa-money-bill-wave"></i>
                                                                    </a>
                                                                @endif
                                                                <a href="{{ route('customer-services.student-installments.show', $installment->id) }}"
                                                                   class="btn btn-outline-info"
                                                                   title="{{ __('التفاصيل') }}">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('لا يوجد طلاب مسجلين في هذا الكورس') }}</h5>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ✅ جدول التحويلات المالية للكورس --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-exchange-alt me-2"></i>
                    {{ __('سجل التحويلات المالية للكورس') }}
                    <span class="badge bg-success ms-2">{{ ($transfers ?? collect())->count() }}</span>
                </h6>
                <span class="badge bg-info">
                    {{ __('إجمالي') }}: {{ number_format(($transfers ?? collect())->sum('amount'), 2) }} ج.م
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            @if(($transfers ?? collect())->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">{{ __('#') }}</th>
                            <th>{{ __('الطالب') }}</th>
                            <th>{{ __('المبلغ') }}</th>
                            <th>{{ __('طريقة الدفع') }}</th>
                            <th>{{ __('المحفظة') }}</th>
                            <th>{{ __('تاريخ التحويل') }}</th>
                            <th>{{ __('رقم المعاملة') }}</th>
                            <th>{{ __('الإيصال') }}</th>
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(($transfers ?? collect())->sortByDesc('transferred_at') as $index => $transfer)
                        <tr>
                            <td class="ps-4">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-semibold">
                                    {{ $transfer->enrollment?->student?->lead?->full_name ?? __('غير معروف') }}
                                </div>
                                <small class="text-muted">
                                    {{ $transfer->enrollment?->student?->lead?->phone ?? '' }}
                                </small>
                            </td>
                            <td>
                                <span class="fw-bold text-success">
                                    {{ number_format($transfer->amount, 2) }} ج.م
                                </span>
                            </td>
                            <td>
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
                            </td>
                            <td>
                                {{ $transfer->toWallet?->name_ar ?? '-' }}
                            </td>
                            <td>
                                <div dir="ltr">
                                    {{ $transfer->transferred_at?->format('Y-m-d H:i') ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ \Str::limit($transfer->transaction_reference, 15) ?? '-' }}
                                </small>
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
                            <td class="text-center">
                                @if($transfer->payment_id)
                                    <a href="{{ route('customer-services.student-installments.show', $transfer->payment_id) }}" 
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
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center text-muted py-4">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <p>{{ __('لا توجد تحويلات مالية مسجلة لهذا الكورس بعد') }}</p>
            </div>
            @endif
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
// ==================== إظهار/إخفاء أقساط الطالب ====================
function toggleStudentInstallments(studentId) {
    const row = document.getElementById('student-installments-' + studentId);
    if (row.style.display === 'none') {
        row.style.display = 'table-row';
    } else {
        row.style.display = 'none';
    }
}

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
.student-installments-row {
    background-color: #f8f9fa;
}
.card {
    border-radius: 12px;
}
.progress {
    border-radius: 4px;
}
</style>
@endsection