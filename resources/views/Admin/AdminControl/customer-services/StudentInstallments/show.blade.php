{{-- 
    File: resources/views/Admin/AdminControl/customer-services/StudentInstallments/show.blade.php
    Purpose: عرض تفاصيل قسط طالب معين مع جميع المعلومات المرتبطة
--}}

@extends('layouts.Dashboard')

@section('title', __('تفاصيل القسط'))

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
                {{ __('تفاصيل القسط') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ العنوان وأزرار الإجراءات --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-receipt text-primary me-2"></i>
                {{ __('تفاصيل القسط') }}
                @if($installment->is_initial)
                    <span class="badge bg-warning text-dark ms-2">
                        <i class="fas fa-star me-1"></i>
                        {{ __('مقدم') }}
                    </span>
                @endif
            </h4>
            <p class="text-muted mb-0">
                {{ __('رقم القسط:') }} <code>{{ Str::limit($installment->id, 12) }}</code>
            </p>
        </div>
        <div class="btn-group" role="group">
            {{-- زر الرجوع --}}
            <a href="{{ route('customer-services.student-installments.index') }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i>
                {{ __('عودة') }}
            </a>
            
            {{-- زر التسديد (إذا كان القسط غير مسدد) --}}
            @if($installment->status === 'pending')
                <a href="{{ route('customer-services.student-installments.pay', $installment->id) }}" 
                   class="btn btn-success">
                    <i class="fas fa-money-bill-wave me-1"></i>
                    {{ __('تسديد القسط') }}
                </a>
            @endif
            
            {{-- زر طباعة الإيصال --}}
            <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i>
                {{ __('طباعة') }}
            </button>
        </div>
    </div>

    {{-- ✅ البطاقات العلوية (ملخص سريع) --}}
    <div class="row mb-4">
        {{-- حالة القسط --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-{{ $installment->status === 'paid' ? 'success' : ($installment->status === 'overdue' ? 'danger' : 'warning') }} bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-{{ $installment->status === 'paid' ? 'check-circle' : ($installment->status === 'overdue' ? 'exclamation-triangle' : 'clock') }}"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('حالة القسط') }}</h6>
                            @php
                                $statusLabels = [
                                    'pending' => ['label' => __('قيد الانتظار'), 'class' => 'text-warning'],
                                    'paid' => ['label' => __('تم السداد'), 'class' => 'text-success'],
                                    'overdue' => ['label' => __('متأخر'), 'class' => 'text-danger'],
                                    'waived' => ['label' => __('معفى'), 'class' => 'text-info'],
                                    'cancelled' => ['label' => __('ملغي'), 'class' => 'text-secondary'],
                                ];
                                $status = $statusLabels[$installment->status] ?? $statusLabels['pending'];
                            @endphp
                            <h3 class="mb-0 fw-bold {{ $status['class'] }}">
                                {{ $status['label'] }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- مبلغ القسط --}}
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
                            <h6 class="mb-0 text-muted">{{ __('مبلغ القسط') }}</h6>
                            <h3 class="mb-0 fw-bold text-primary">
                                {{ number_format($installment->amount, 2) }} 
                                <small class="fs-6">{{ $installment->financialPlan->currency ?? 'EGP' }}</small>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- تاريخ الاستحقاق --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-info bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('تاريخ الاستحقاق') }}</h6>
                            <h3 class="mb-0 fw-bold">
                                {{ \Carbon\Carbon::parse($installment->due_date)->translatedFormat('d F Y') }}
                            </h3>
                            @if(\Carbon\Carbon::parse($installment->due_date)->isPast() && $installment->status !== 'paid')
                                <small class="text-danger">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ __('متأخر') }}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- رقم القسط في الخطة --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-secondary bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-hashtag"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('ترتيب القسط') }}</h6>
                            <h3 class="mb-0 fw-bold">
                                @if($installment->installment_number && $installment->total_installments)
                                    #{{ $installment->installment_number }} / {{ $installment->total_installments }}
                                @else
                                    -
                                @endif
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- ✅ العمود الأيمن: معلومات القسط والطالب --}}
        <div class="col-lg-8">
            
            {{-- بطاقة معلومات القسط الأساسية --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        {{ __('معلومات القسط') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('المبلغ') }}</label>
                            <p class="fw-bold mb-0">{{ number_format($installment->amount, 2) }} {{ $installment->financialPlan->currency ?? 'EGP' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('تاريخ الاستحقاق') }}</label>
                            <p class="fw-bold mb-0">{{ \Carbon\Carbon::parse($installment->due_date)->translatedFormat('d F Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('تاريخ السداد') }}</label>
                            <p class="fw-bold mb-0">
                                @if($installment->paid_at)
                                    {{ \Carbon\Carbon::parse($installment->paid_at)->translatedFormat('d F Y h:i A') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('طريقة الدفع') }}</label>
                            <p class="fw-bold mb-0">
                                @if($installment->payment_method)
                                    @php
                                        $methodLabels = [
                                            'cash' => __('نقدي'),
                                            'vodafone_cash' => __('فودافون كاش'),
                                            'instapay' => __('إنستا باي'),
                                            'bank_transfer' => __('تحويل بنكي'),
                                            'visa' => __('فيزا'),
                                            'mastercard' => __('ماستركارد'),
                                        ];
                                    @endphp
                                    {{ $methodLabels[$installment->payment_method] ?? $installment->payment_method }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('رقم المعاملة') }}</label>
                            <p class="fw-bold mb-0">
                                @if($installment->transaction_id)
                                    <code>{{ $installment->transaction_id }}</code>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('ملاحظات') }}</label>
                            <p class="fw-bold mb-0">{{ $installment->notes ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- بطاقة معلومات الطالب --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-user-graduate me-2"></i>
                        {{ __('بيانات الطالب') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar avatar-xl bg-primary bg-gradient rounded-circle me-3">
                            <span class="avatar-initial fs-4">
                                {{ substr($lead->full_name ?? 'N/A', 0, 2) }}
                            </span>
                        </div>
                        <div>
                            <h5 class="mb-1">{{ $lead->full_name ?? __('غير متوفر') }}</h5>
                            <span class="badge bg-{{ $installment->financialPlan->plan_type === 'scholarship' ? 'info' : 'secondary' }}">
                                {{ __($installment->financialPlan->plan_type) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('البريد الإلكتروني') }}</label>
                            <p class="mb-0">
                                @if($lead->email)
                                    <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('رقم الهاتف') }}</label>
                            <p class="mb-0">
                                @if($lead->phone)
                                    <a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('الجامعة') }}</label>
                            <p class="mb-0">{{ $student->university ?? $lead->university ?? '-' }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('الكلية') }}</label>
                            <p class="mb-0">{{ $student->faculty ?? $lead->faculty ?? '-' }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('السنة الدراسية') }}</label>
                            <p class="mb-0">{{ $student->academic_year ?? $lead->academic_year ?? '-' }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('الرقم الجامعي') }}</label>
                            <p class="mb-0">{{ $student->student_id_number ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- بطاقة معلومات الكورس --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>
                        {{ __('بيانات الكورس') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('اسم الكورس') }}</label>
                            <p class="fw-bold mb-0">
                                {{ $installment->financialPlan->enrollment->courseInstance->course->title_ar ?? 
                                   $installment->financialPlan->enrollment->courseInstance->course->title_en ?? '-' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('نوع الكورس') }}</label>
                            <p class="mb-0">
                                {{ $installment->financialPlan->enrollment->courseInstance->course->courseType->name_ar ?? '-' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('تاريخ البدء') }}</label>
                            <p class="mb-0">
                                {{ $installment->financialPlan->enrollment->courseInstance->start_date ? 
                                   \Carbon\Carbon::parse($installment->financialPlan->enrollment->courseInstance->start_date)->translatedFormat('d F Y') : '-' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('تاريخ الانتهاء') }}</label>
                            <p class="mb-0">
                                {{ $installment->financialPlan->enrollment->courseInstance->end_date ? 
                                   \Carbon\Carbon::parse($installment->financialPlan->enrollment->courseInstance->end_date)->translatedFormat('d F Y') : '-' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('طريقة delivery') }}</label>
                            <p class="mb-0">
                                @php
                                    $deliveryLabels = [
                                        'online' => __('أونلاين'),
                                        'offline' => __('حضوري'),
                                        'hybrid' => __('مختلط'),
                                    ];
                                @endphp
                                {{ $deliveryLabels[$installment->financialPlan->enrollment->courseInstance->delivery_mode ?? ''] ?? 
                                   $installment->financialPlan->enrollment->courseInstance->delivery_mode ?? '-' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('المدرس') }}</label>
                            <p class="mb-0">
                                {{ $installment->financialPlan->enrollment->courseInstance->instructor?->name ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- بطاقة سياسة الدفع --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-file-invoice-dollar me-2"></i>
                        {{ __('سياسة الدفع') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('اسم السياسة') }}</label>
                            <p class="fw-bold mb-0">{{ $installment->financialPlan->policy->name_ar ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('نوع السياسة') }}</label>
                            <p class="mb-0">
                                @php
                                    $policyTypeLabels = [
                                        'full_payment' => __('دفع كامل'),
                                        'installment_plan' => __('تقسيط'),
                                        'scholarship' => __('منحة'),
                                    ];
                                @endphp
                                {{ $policyTypeLabels[$installment->financialPlan->policy->policy_type ?? ''] ?? '-' }}
                            </p>
                        </div>
                        @if($installment->financialPlan->policy->policy_type === 'installment_plan')
                            <div class="col-md-4">
                                <label class="text-muted small">{{ __('نسبة المقدم') }}</label>
                                <p class="mb-0">{{ $installment->financialPlan->policy->initial_payment_percent ?? 0 }}%</p>
                            </div>
                            <div class="col-md-4">
                                <label class="text-muted small">{{ __('عدد الأقساط') }}</label>
                                <p class="mb-0">{{ $installment->financialPlan->policy->number_of_installments ?? '-' }}</p>
                            </div>
                        @endif
                        @if($installment->financialPlan->policy->policy_type === 'scholarship')
                            <div class="col-md-4">
                                <label class="text-muted small">{{ __('نسبة الخصم') }}</label>
                                <p class="mb-0">{{ $installment->financialPlan->policy->scholarship_percent ?? 0 }}%</p>
                            </div>
                            <div class="col-md-4">
                                <label class="text-muted small">{{ __('برنامج المنحة') }}</label>
                                <p class="mb-0">{{ $installment->financialPlan->policy->scholarshipProgram?->name_ar ?? '-' }}</p>
                            </div>
                        @endif
                        <div class="col-12">
                            <label class="text-muted small">{{ __('وصف السياسة') }}</label>
                            <p class="mb-0">{{ $installment->financialPlan->policy->description_ar ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ✅ العمود الأيسر: الملخص المالي وسجل المدفوعات --}}
        <div class="col-lg-4">
            
            {{-- بطاقة ملخص الخطة المالية --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>
                        {{ __('ملخص الخطة المالية') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        {{-- شريط التقدم --}}
                        @php
                            $progressPercent = $totalPlanAmount > 0 ? min(100, round(($paidAmount / $totalPlanAmount) * 100)) : 0;
                        @endphp
                        <div class="position-relative mb-3">
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: {{ $progressPercent }}%" 
                                     aria-valuenow="{{ $progressPercent }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                </div>
                            </div>
                            <span class="position-absolute top-50 start-50 translate-middle small fw-bold">
                                {{ $progressPercent }}%
                            </span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">{{ __('إجمالي الخطة') }}</span>
                        <span class="fw-bold">{{ number_format($totalPlanAmount, 2) }} ج.م</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-success">{{ __('تم سداده') }}</span>
                        <span class="fw-bold text-success">{{ number_format($paidAmount, 2) }} ج.م</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-warning">{{ __('المتبقي') }}</span>
                        <span class="fw-bold text-warning">{{ number_format($remainingAmount, 2) }} ج.م</span>
                    </div>
                    
                    <hr>
                    
                    {{-- حالة التسجيل --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">{{ __('حالة التسجيل') }}</span>
                        @php
                            $enrollmentStatusLabels = [
                                'active' => ['label' => __('نشط'), 'class' => 'bg-success'],
                                'dropped' => ['label' => __('ملغي'), 'class' => 'bg-danger'],
                                'completed' => ['label' => __('مكتمل'), 'class' => 'bg-info'],
                                'failed' => ['label' => __('راسب'), 'class' => 'bg-secondary'],
                                'pending' => ['label' => __('معلق'), 'class' => 'bg-warning'],
                            ];
                            $enrStatus = $enrollmentStatusLabels[$installment->financialPlan->enrollment->enrollment_status ?? 'pending'] ?? $enrollmentStatusLabels['pending'];
                        @endphp
                        <span class="badge {{ $enrStatus['class'] }}">{{ $enrStatus['label'] }}</span>
                    </div>
                </div>
            </div>

            {{-- بطاقة جميع أقساط الخطة --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-list-ol me-2"></i>
                        {{ __('جميع الأقساط') }}
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($installment->financialPlan->installments->sortBy('due_date') as $inst)
                            <a href="{{ route('customer-services.student-installments.show', $inst->id) }}" 
                               class="list-group-item list-group-item-action {{ $inst->id === $installment->id ? 'active bg-primary bg-gradient' : '' }} {{ $inst->status === 'overdue' ? 'border-danger' : '' }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">
                                            @if($inst->installment_number)
                                                #{{ $inst->installment_number }}
                                            @endif
                                            @if($inst->is_initial)
                                                <span class="badge bg-warning text-dark ms-1">{{ __('مقدم') }}</span>
                                            @endif
                                        </small>
                                        <div class="fw-bold {{ $inst->id === $installment->id ? 'text-white' : '' }}">
                                            {{ number_format($inst->amount, 2) }} ج.م
                                        </div>
                                        <small class="{{ $inst->id === $installment->id ? 'text-white-50' : 'text-muted' }}">
                                            {{ \Carbon\Carbon::parse($inst->due_date)->translatedFormat('d M Y') }}
                                        </small>
                                    </div>
                                    <div>
                                        @php
                                            $badgeClass = $inst->status === 'paid' ? 'bg-success' : 
                                                         ($inst->status === 'overdue' ? 'bg-danger' : 
                                                         ($inst->status === 'pending' ? 'bg-warning text-dark' : 'bg-secondary'));
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">
                                            {{ __($inst->status) }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- بطاقة سجل المدفوعات المرتبطة --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        {{ __('سجل المدفوعات') }}
                    </h6>
                </div>
                <div class="card-body">
                    @if($installment->transferredFund)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">{{ __('رقم التحويل') }}</span>
                                <small class="text-muted">{{ Str::limit($installment->transferredFund->id, 12) }}</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">{{ __('المبلغ') }}</span>
                                <span class="fw-bold">{{ number_format($installment->transferredFund->amount, 2) }} ج.م</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">{{ __('طريقة الدفع') }}</span>
                                <span>{{ __($installment->transferredFund->payment_method) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">{{ __('المحفظة') }}</span>
                                <span>{{ $installment->transferredFund->toWallet?->name_ar ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">{{ __('تاريخ التحويل') }}</span>
                                <span>{{ $installment->transferredFund->transferred_at?->translatedFormat('d M Y h:i A') ?? '-' }}</span>
                            </div>
                        </div>
                        
                        {{-- عرض الإيصال إذا وجد --}}
                        @if($installment->transferredFund->receipt_image_path)
                            <div class="text-center mt-3">
                                <label class="text-muted small d-block mb-2">{{ __('صورة إيصال التحويل') }}</label>
                                <a href="{{ asset('storage/' . $installment->transferredFund->receipt_image_path) }}" 
                                   target="_blank" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-image me-1"></i>
                                    {{ __('عرض الإيصال') }}
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p class="mb-0 small">{{ __('لا توجد مدفوعات مسجلة لهذا القسط') }}</p>
                        </div>
                    @endif
                </div>
            </div>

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
                        @if($installment->status === 'pending')
                            <a href="{{ route('customer-services.student-installments.pay', $installment->id) }}" 
                               class="btn btn-success">
                                <i class="fas fa-money-bill-wave me-2"></i>
                                {{ __('تسديد هذا القسط') }}
                            </a>
                        @endif
                        
                        <a href="{{ route('customer-services.student-installments.student-payments', $student->id) }}" 
                           class="btn btn-outline-info">
                            <i class="fas fa-receipt me-2"></i>
                            {{ __('عرض سجل مدفوعات الطالب') }}
                        </a>
                        
                        <a href="{{ route('customer-services.students.show', $student->id) }}" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-user-graduate me-2"></i>
                            {{ __('عرض ملف الطالب') }}
                        </a>
                        
                        @if($installment->financialPlan->enrollment)
                            <a href="{{ route('admin.enrollments.show', $installment->financialPlan->enrollment->id) }}" 
                               class="btn btn-outline-primary">
                                <i class="fas fa-clipboard-list me-2"></i>
                                {{ __('عرض التسجيل') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    // ✅ تفعيل Tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });

    // ✅ تأكيد قبل الطباعة
    function beforePrint() {
        // إخفاء عناصر لا نريد طباعتها
        document.querySelectorAll('.no-print').forEach(el => el.style.display = 'none');
    }

    function afterPrint() {
        // إعادة إظهار العناصر بعد الطباعة
        document.querySelectorAll('.no-print').forEach(el => el.style.display = '');
    }

    window.onbeforeprint = beforePrint;
    window.onafterprint = afterPrint;
</script>
@endsection

@section('styles')
<style>
    /* ==================== تخصيصات إضافية ==================== */
    .avatar {
        width: 48px;
        height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 18px;
    }
    
    .avatar-xl {
        width: 64px;
        height: 64px;
        font-size: 24px;
    }
    
    .card {
        border-radius: 12px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    
    .list-group-item.active {
        border-left: 4px solid var(--bs-primary);
    }
    
    /* تحسينات للوضع الليلي */
    @media (prefers-color-scheme: dark) {
        .card {
            background-color: #2d3748;
            border-color: #4a5568;
        }
        .card-header {
            background-color: #1a202c !important;
            border-color: #4a5568 !important;
        }
        .list-group-item {
            background-color: #2d3748;
            border-color: #4a5568;
        }
        .list-group-item.active {
            background-color: #3182ce !important;
            border-color: #3182ce !important;
        }
    }
    
    /* تنسيقات الطباعة */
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