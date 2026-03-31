@extends('layouts.Dashboard')

@section('title', __('تفاصيل طلب المساعدة المالية'))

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
                <a href="{{ route('customer-services.payment-assistance.index') }}">
                    {{ __('طلبات المساعدة') }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ __('التفاصيل') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة وأزرار الإجراءات --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-file-alt text-primary me-2"></i>
                {{ __('تفاصيل طلب المساعدة المالية') }}
            </h4>
            <p class="text-muted mb-0">
                {{ __('رقم الطلب') }}: <strong>{{ Str::limit($assistanceRequest->id, 12) }}</strong>
            </p>
        </div>
        <div class="btn-group" role="group">
            <a href="{{ route('customer-services.payment-assistance.index') }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i>
                {{ __('العودة للقائمة') }}
            </a>
            <button class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i>
                {{ __('طباعة') }}
            </button>
        </div>
    </div>

    {{-- ✅ شريط حالة الطلب --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    @php
                        $badge = $assistanceRequest->getStatusBadge();
                    @endphp
                    <span class="badge {{ $badge['class'] }} px-3 py-2 me-3">
                        {{ $badge['label'] }}
                    </span>
                    <span class="text-muted small">
                        <i class="fas fa-clock me-1"></i>
                        {{ $assistanceRequest->submitted_at ? \Carbon\Carbon::parse($assistanceRequest->submitted_at)->diffForHumans() : '-' }}
                    </span>
                </div>
                <div class="d-flex gap-2">
                    @if($assistanceRequest->canBeReviewed() && Auth::guard('admin')->user()->can('manage_payment_assistance_requests'))
                        <a href="#review-section" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-clipboard-check me-1"></i>
                            {{ __('مراجعة الطلب') }}
                        </a>
                    @endif
                    @if($assistanceRequest->canBeImplemented() && Auth::guard('admin')->user()->can('manage_payment_assistance_requests'))
                        <form action="{{ route('customer-services.payment-assistance.implement', $assistanceRequest->id) }}" 
                              method="POST" class="d-inline"
                              onsubmit="return confirm('{{ __('هل أنت متأكد من تنفيذ هذا الطلب؟ لا يمكن التراجع عن هذا الإجراء.') }}')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-check me-1"></i>
                                {{ __('تنفيذ الطلب') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- ✅ العمود الأيمن: المعلومات الأساسية --}}
        <div class="col-lg-8">
            
            {{-- بطاقة معلومات الطالب والكورس --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-user-graduate me-2"></i>
                        {{ __('الطالب والكورس') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('الطالب') }}</label>
                            <p class="fw-bold mb-1">
                                {{ $assistanceRequest->student->lead->full_name ?? __('غير متوفر') }}
                            </p>
                            <div class="small text-muted">
                                <i class="fas fa-phone me-1"></i>
                                {{ $assistanceRequest->student->lead->phone ?? '-' }}
                                <br>
                                <i class="fas fa-envelope me-1"></i>
                                {{ $assistanceRequest->student->lead->email ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('الجامعة / الكلية') }}</label>
                            <p class="mb-1">
                                {{ $assistanceRequest->student->lead->university ?? '-' }}
                                @if($assistanceRequest->student->lead->faculty)
                                    - {{ $assistanceRequest->student->lead->faculty }}
                                @endif
                            </p>
                            <small class="text-muted">
                                {{ $assistanceRequest->student->lead->academic_year ?? '' }}
                            </small>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('الكورس') }}</label>
                            <p class="fw-bold mb-1">
                                {{ $assistanceRequest->courseInstance->course->title_ar ?? $assistanceRequest->courseInstance->course->title_en ?? '-' }}
                            </p>
                            <small class="text-muted">
                                {{ $assistanceRequest->courseInstance->start_date ? \Carbon\Carbon::parse($assistanceRequest->courseInstance->start_date)->format('Y-m-d') : '-' }}
                                @if($assistanceRequest->courseInstance->end_date)
                                    - {{ \Carbon\Carbon::parse($assistanceRequest->courseInstance->end_date)->format('Y-m-d') }}
                                @endif
                            </small>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">{{ __('المدرب') }}</label>
                            <p class="mb-1">
                                {{ $assistanceRequest->courseInstance->instructor?->first_name ?? '' }} 
                                {{ $assistanceRequest->courseInstance->instructor?->last_name ?? '' }}
                            </p>
                            <small class="text-muted">
                                <i class="fas fa-phone me-1"></i>
                                {{ $assistanceRequest->courseInstance->instructor?->phone ?? '-' }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- بطاقة تفاصيل الطلب --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        {{ __('تفاصيل الطلب') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('نوع المساعدة') }}</label>
                            <p class="fw-bold mb-0">
                                <span class="badge bg-info">
                                    {{ $assistanceRequest->getAssistanceTypeLabel() }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('تاريخ التقديم') }}</label>
                            <p class="fw-bold mb-0">
                                {{ $assistanceRequest->submitted_at ? \Carbon\Carbon::parse($assistanceRequest->submitted_at)->format('Y-m-d H:i') : '-' }}
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small">{{ __('المقدم بواسطة') }}</label>
                            <p class="fw-bold mb-0">
                                {{ $assistanceRequest->agent?->name ?? '-' }}
                            </p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('سبب الطلب') }}</label>
                            <p class="mb-0">{{ $assistanceRequest->reason ?? '-' }}</p>
                        </div>
                        @if($assistanceRequest->student_financial_situation)
                        <div class="col-12">
                            <label class="text-muted small">{{ __('الوضع المالي للطالب') }}</label>
                            <p class="mb-0">{{ $assistanceRequest->student_financial_situation }}</p>
                        </div>
                        @endif
                        @if($assistanceRequest->agent_notes)
                        <div class="col-12">
                            <label class="text-muted small">{{ __('ملاحظات المشرف') }}</label>
                            <p class="mb-0">{{ $assistanceRequest->agent_notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- بطاقة السياسة/المنحة المقترحة --}}
            @if($assistanceRequest->proposedPolicy || $assistanceRequest->proposedScholarshipProgram)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-file-contract me-2"></i>
                        {{ __('السياسة/المنحة المقترحة') }}
                    </h6>
                </div>
                <div class="card-body">
                    @if($assistanceRequest->proposedPolicy)
                        <div class="alert alert-light border">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-file-contract text-primary fs-4 me-3"></i>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $assistanceRequest->proposedPolicy->name_ar }}</h6>
                                    <p class="text-muted small mb-2">{{ __($assistanceRequest->proposedPolicy->policy_type) }}</p>
                                    <div class="row g-2">
                                        @if($assistanceRequest->proposedPolicy->initial_payment_percent)
                                        <div class="col-6">
                                            <small class="text-muted">{{ __('الدفعة الأولى') }}:</small>
                                            <span class="fw-bold">{{ $assistanceRequest->proposedPolicy->initial_payment_percent }}%</span>
                                        </div>
                                        @endif
                                        @if($assistanceRequest->proposedPolicy->number_of_installments)
                                        <div class="col-6">
                                            <small class="text-muted">{{ __('عدد الأقساط') }}:</small>
                                            <span class="fw-bold">{{ $assistanceRequest->proposedPolicy->number_of_installments }}</span>
                                        </div>
                                        @endif
                                        @if($assistanceRequest->proposedPolicy->scholarship_percent)
                                        <div class="col-12">
                                            <small class="text-muted">{{ __('نسبة الخصم') }}:</small>
                                            <span class="fw-bold text-success">{{ $assistanceRequest->proposedPolicy->scholarship_percent }}%</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if($assistanceRequest->proposedScholarshipProgram)
                        <div class="alert alert-light border">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-graduation-cap text-success fs-4 me-3"></i>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $assistanceRequest->proposedScholarshipProgram->name_ar }}</h6>
                                    <p class="text-muted small mb-2">{{ __('برنامج منحة دراسية') }}</p>
                                    <div class="row g-2">
                                        <div class="col-12">
                                            <small class="text-muted">{{ __('الحد الأقصى للخصم') }}:</small>
                                            <span class="fw-bold text-success">{{ $assistanceRequest->proposedScholarshipProgram->max_discount_percent }}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if($assistanceRequest->proposed_discount_percent || $assistanceRequest->proposed_new_amount)
                        <hr>
                        <div class="row">
                            @if($assistanceRequest->proposed_discount_percent)
                            <div class="col-6">
                                <label class="text-muted small">{{ __('نسبة الخصم المقترحة') }}</label>
                                <p class="fw-bold text-success mb-0">{{ $assistanceRequest->proposed_discount_percent }}%</p>
                            </div>
                            @endif
                            @if($assistanceRequest->proposed_new_amount)
                            <div class="col-6">
                                <label class="text-muted small">{{ __('المبلغ الجديد المقترح') }}</label>
                                <p class="fw-bold text-success mb-0">{{ number_format($assistanceRequest->proposed_new_amount, 2) }} ج.م</p>
                            </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- بطاقة البيانات المالية --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-calculator me-2"></i>
                        {{ __('البيانات المالية') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">{{ __('المدفوع حاليًا') }}</small>
                                <span class="fs-5 fw-bold text-success">
                                    {{ number_format($assistanceRequest->current_paid_amount, 2) }}
                                </span>
                                <small class="text-muted d-block">ج.م</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">{{ __('المتبقي حاليًا') }}</small>
                                <span class="fs-5 fw-bold text-warning">
                                    {{ number_format($assistanceRequest->current_pending_amount, 2) }}
                                </span>
                                <small class="text-muted d-block">ج.م</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">{{ __('المبلغ المقترح') }}</small>
                                <span class="fs-5 fw-bold text-primary">
                                    {{ $assistanceRequest->proposed_new_amount ? number_format($assistanceRequest->proposed_new_amount, 2) : '-' }}
                                </span>
                                <small class="text-muted d-block">ج.م</small>
                            </div>
                        </div>
                    </div>
                    @if($financialData)
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">{{ __('نسبة الإنجاز الحالية') }}:</small>
                            <div class="progress mt-1" style="height: 6px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: {{ $financialData['completion_rate'] }}%">
                                </div>
                            </div>
                            <small class="fw-bold">{{ $financialData['completion_rate'] }}%</small>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted">{{ __('الأقساط المتأخرة') }}:</small>
                            <span class="badge bg-danger ms-2">{{ $financialData['total_overdue'] }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- بطاقة المستندات المرفقة --}}
            @if($assistanceRequest->requestDocuments->count() > 0)
            <div class="card border-0 shadow-sm mb-4" id="documents-section">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-paperclip me-2"></i>
                        {{ __('المستندات المرفقة') }}
                        <span class="badge bg-secondary ms-2">{{ $assistanceRequest->requestDocuments->count() }}</span>
                    </h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($assistanceRequest->requestDocuments as $document)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file-{{ $document->mime_type == 'application/pdf' ? 'pdf' : 'image' }} text-primary fs-4 me-3"></i>
                                <div>
                                    <div class="fw-semibold">{{ $document->file_name }}</div>
                                    <small class="text-muted">
                                        {{ $document->document_type }} • 
                                        {{ $document->getFormattedSizeAttribute() }} •
                                        {{ $document->created_at ? \Carbon\Carbon::parse($document->created_at)->format('Y-m-d') : '-' }}
                                    </small>
                                </div>
                            </div>
                            <div>
                                @if($document->file_path)
                                <a href="{{ asset('storage/' . $document->file_path) }}" 
                                   target="_blank" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ asset('storage/' . $document->file_path) }}" 
                                   download
                                   class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-download"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- ✅ قسم المراجعة (للمحاسبة فقط) --}}
            @if($assistanceRequest->canBeReviewed() && Auth::guard('admin')->user()->can('manage_payment_assistance_requests'))
            <div class="card border-0 shadow-sm mb-4" id="review-section">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-clipboard-check me-2"></i>
                        {{ __('مراجعة الطلب') }}
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('customer-services.payment-assistance.review', $assistanceRequest->id) }}" 
                          method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">{{ __('ملاحظات المراجعة') }}</label>
                            <textarea name="review_notes" class="form-control @error('review_notes') is-invalid @enderror" 
                                      rows="3" placeholder="{{ __('أضف ملاحظاتك حول هذا الطلب...') }}">{{ old('review_notes') }}</textarea>
                            @error('review_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3" id="rejectionReasonField" style="display: none;">
                            <label class="form-label">{{ __('سبب الرفض') }} <span class="text-danger">*</span></label>
                            <textarea name="rejection_reason" class="form-control @error('rejection_reason') is-invalid @enderror" 
                                      rows="2" placeholder="{{ __('يرجى توضيح سبب رفض هذا الطلب...') }}">{{ old('rejection_reason') }}</textarea>
                            @error('rejection_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="action" value="under_review" class="btn btn-outline-info">
                                <i class="fas fa-eye me-1"></i>
                                {{ __('تحت المراجعة') }}
                            </button>
                            <button type="submit" name="action" value="approve" class="btn btn-outline-success">
                                <i class="fas fa-check me-1"></i>
                                {{ __('موافقة') }}
                            </button>
                            <button type="submit" name="action" value="reject" class="btn btn-outline-danger" 
                                    onclick="document.getElementById('rejectionReasonField').style.display='block'">
                                <i class="fas fa-times me-1"></i>
                                {{ __('رفض') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            {{-- ✅ قسم سجل المراجعة والتنفيذ --}}
            @if($assistanceRequest->reviewed_at || $assistanceRequest->implemented_at || $assistanceRequest->rejection_reason)
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        {{ __('سجل المراجعة والتنفيذ') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @if($assistanceRequest->reviewed_at)
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-sm bg-info bg-gradient rounded-circle">
                                    <span class="avatar-initial">
                                        <i class="fas fa-clipboard-check"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-semibold">{{ __('تمت المراجعة') }}</div>
                                <small class="text-muted">
                                    {{ $assistanceRequest->reviewed_at ? \Carbon\Carbon::parse($assistanceRequest->reviewed_at)->format('Y-m-d H:i') : '-' }}
                                    @if($assistanceRequest->reviewer)
                                        - {{ $assistanceRequest->reviewer->name }}
                                    @endif
                                </small>
                                @if($assistanceRequest->review_notes)
                                <p class="mb-0 mt-2 small">{{ $assistanceRequest->review_notes }}</p>
                                @endif
                                @if($assistanceRequest->rejection_reason && $assistanceRequest->status === 'rejected')
                                <div class="alert alert-danger mt-2 mb-0 py-2">
                                    <strong>{{ __('سبب الرفض') }}:</strong> {{ $assistanceRequest->rejection_reason }}
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                        @if($assistanceRequest->implemented_at)
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-sm bg-success bg-gradient rounded-circle">
                                    <span class="avatar-initial">
                                        <i class="fas fa-check"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-semibold">{{ __('تم التنفيذ') }}</div>
                                <small class="text-muted">
                                    {{ $assistanceRequest->implemented_at ? \Carbon\Carbon::parse($assistanceRequest->implemented_at)->format('Y-m-d H:i') : '-' }}
                                    @if($assistanceRequest->implementer)
                                        - {{ $assistanceRequest->implementer->name }}
                                    @endif
                                </small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- ✅ العمود الأيسر: معلومات إضافية --}}
        <div class="col-lg-4">
            
            {{-- بطاقة حالة الطلب --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        {{ __('حالة الطلب') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">{{ __('الحالة الحالية') }}</span>
                            <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">{{ __('تاريخ التقديم') }}</span>
                            <span>{{ $assistanceRequest->submitted_at ? \Carbon\Carbon::parse($assistanceRequest->submitted_at)->format('Y-m-d') : '-' }}</span>
                        </div>
                        @if($assistanceRequest->reviewed_at)
                        <div class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">{{ __('تاريخ المراجعة') }}</span>
                            <span>{{ \Carbon\Carbon::parse($assistanceRequest->reviewed_at)->format('Y-m-d') }}</span>
                        </div>
                        @endif
                        @if($assistanceRequest->implemented_at)
                        <div class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">{{ __('تاريخ التنفيذ') }}</span>
                            <span>{{ \Carbon\Carbon::parse($assistanceRequest->implemented_at)->format('Y-m-d') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- بطاقة الإجراءات السريعة --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>
                        {{ __('الإجراءات السريعة') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('customer-services.student-financial-profile.show', $assistanceRequest->student_id) }}" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-user me-2"></i>
                            {{ __('الملف المالي للطالب') }}
                        </a>
                        <a href="{{ route('customer-services.student-installments.course-students', $assistanceRequest->course_instance_id) }}" 
                           class="btn btn-outline-info">
                            <i class="fas fa-users me-2"></i>
                            {{ __('طلاب الكورس') }}
                        </a>
                        @if($assistanceRequest->status === 'pending' && Auth::guard('admin')->user()->can('submit_payment_assistance_request'))
                        <button class="btn btn-outline-warning" disabled>
                            <i class="fas fa-lock me-2"></i>
                            {{ __('قيد الانتظار') }}
                        </button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- بطاقة معلومات المشرف --}}
            @if($assistanceRequest->agent)
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-user-tie me-2"></i>
                        {{ __('المشرف المقدم') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar avatar-lg bg-secondary bg-gradient rounded-circle mb-2">
                            <span class="avatar-initial">
                                {{ substr($assistanceRequest->agent->name ?? 'A', 0, 1) }}
                            </span>
                        </div>
                        <h6 class="mb-1">{{ $assistanceRequest->agent->name }}</h6>
                        @if($assistanceRequest->agent->position)
                            <small class="text-muted">{{ $assistanceRequest->agent->position }}</small>
                        @endif
                    </div>
                    <div class="small">
                        <div class="mb-2">
                            <i class="fas fa-envelope me-2 text-muted"></i>
                            {{ $assistanceRequest->agent->email }}
                        </div>
                        @if($assistanceRequest->agent->phone)
                        <div>
                            <i class="fas fa-phone me-2 text-muted"></i>
                            {{ $assistanceRequest->agent->phone }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ==================== إظهار حقل سبب الرفض عند اختيار رفض ====================
    const rejectBtn = document.querySelector('button[value="reject"]');
    const rejectionField = document.getElementById('rejectionReasonField');
    
    if (rejectBtn && rejectionField) {
        rejectBtn.addEventListener('click', function() {
            rejectionField.style.display = 'block';
            const reasonInput = rejectionField.querySelector('textarea');
            if (reasonInput) {
                reasonInput.setAttribute('required', 'required');
                reasonInput.focus();
            }
        });
    }
    
    // إخفاء حقل السبب عند اختيار موافقة أو تحت المراجعة
    document.querySelectorAll('button[value="approve"], button[value="under_review"]').forEach(btn => {
        btn.addEventListener('click', function() {
            if (rejectionField) {
                rejectionField.style.display = 'none';
                const reasonInput = rejectionField.querySelector('textarea');
                if (reasonInput) {
                    reasonInput.removeAttribute('required');
                }
            }
        });
    });

    // ==================== تأكيد قبل التنفيذ ====================
    document.querySelectorAll('form[action*="implement"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('{{ __('هل أنت متأكد من تنفيذ هذا الطلب؟ لا يمكن التراجع عن هذا الإجراء.') }}')) {
                e.preventDefault();
                return false;
            }
        });
    });

    // ==================== تفعيل Tooltips ====================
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
.avatar-lg {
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
.badge {
    font-weight: 500;
}
.timeline {
    position: relative;
    padding-left: 20px;
}
.timeline::before {
    content: '';
    position: absolute;
    left: 7px;
    top: 10px;
    bottom: 10px;
    width: 2px;
    background: #e9ecef;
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
        font-size: 11pt;
    }
}
</style>
@endsection