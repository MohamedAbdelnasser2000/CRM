@extends('layouts.Dashboard')
@section('title', __('Start Call') . ' - ' . $lead->full_name)
@section('breadcrumbs')
<li class="breadcrumb-item">
<a href="{{ route('sales.agent.dashboard') }}" class="text-decoration-none text-primary">
<i class="fas fa-home me-1"></i>{{ __('Dashboard') }}
</a>
</li>
<li class="breadcrumb-item">
<a href="{{ route('sales.agent.my-leads.index') }}" class="text-decoration-none text-primary">
{{ __('My Leads') }}
</a>
</li>
<li class="breadcrumb-item active">
<i class="fas fa-phone-volume me-1 text-success"></i>{{ __('Start Call') }} - {{ $lead->full_name }}
</li>
@endsection
@section('content')
<div class="container-fluid px-0 px-md-3">
<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
<h4 class="fw-bold mb-0">
<i class="fas fa-headset me-2 text-primary"></i>{{ __('Start Call') }}
</h4>
<a href="{{ route('sales.agent.my-leads.index') }}" class="btn btn-outline-secondary">
<i class="fas fa-arrow-left me-1"></i>{{ __('Back') }}
</a>
</div>

<!-- Assigned Script Alert -->
@if($assignedScriptNotes)
<div class="alert alert-info border-0 shadow-sm mb-4">
<div class="d-flex align-items-start">
<i class="fas fa-info-circle me-2 mt-1"></i>
<div>
<strong>{{ __('Assigned Script Notes:') }}</strong>
<p class="mb-1">{{ $assignedScriptNotes }}</p>
<small class="text-muted">{{ __('Assigned by:') }} {{ $assignedBy ?? __('System') }}</small>
</div>
</div>
</div>
@endif

<!-- ✅ Payment Policy Status Alert -->
@if(isset($leadPaymentPolicy))
@if($leadPaymentPolicy->status === 'approved')
<div class="alert alert-success border-0 shadow-sm mb-4">
<div class="d-flex align-items-start">
<i class="fas fa-check-circle me-2 mt-1"></i>
<div>
<strong>{{ __('Payment Policy Approved!') }}</strong>
<p class="mb-1">{{ $leadPaymentPolicy->paymentPolicy->name ?? '' }}</p>
<small class="text-muted">
{{ __('Approved by:') }} {{ $leadPaymentPolicy->reviewedBy?->name ?? __('Accounting Manager') }}
@if($leadPaymentPolicy->reviewed_at)
| {{ __('Date:') }} {{ \Carbon\Carbon::parse($leadPaymentPolicy->reviewed_at)->translatedFormat('d M Y') }}
@endif
</small>
</div>
</div>
</div>
@elseif($leadPaymentPolicy->status === 'pending_admin_review')
<div class="alert alert-warning border-0 shadow-sm mb-4">
<div class="d-flex align-items-start">
<i class="fas fa-clock me-2 mt-1"></i>
<div>
<strong>{{ __('Payment Policy Pending Review') }}</strong>
<p class="mb-1">{{ $leadPaymentPolicy->paymentPolicy->name ?? '' }}</p>
<small class="text-muted">
{{ __('Submitted by you on:') }} {{ $leadPaymentPolicy->created_at->translatedFormat('d M Y H:i') }}
<br>
{{ __('Financial data will be processed after accounting manager approval.') }}
</small>
</div>
</div>
</div>
@elseif($leadPaymentPolicy->status === 'rejected')
<div class="alert alert-danger border-0 shadow-sm mb-4">
<div class="d-flex align-items-start">
<i class="fas fa-times-circle me-2 mt-1"></i>
<div>
<strong>{{ __('Payment Policy Rejected') }}</strong>
<p class="mb-1">{{ $leadPaymentPolicy->paymentPolicy->name ?? '' }}</p>
@if($leadPaymentPolicy->rejection_reason)
<small class="text-muted">{{ __('Reason:') }} {{ $leadPaymentPolicy->rejection_reason }}</small>
@endif
</div>
</div>
</div>
@endif
@endif

<div class="row g-4">
<!-- Lead Info -->
<div class="col-lg-4">
<!-- Lead Card -->
<div class="card border-0 shadow-sm mb-4">
<div class="card-body text-center p-4">
<div class="avatar avatar-lg bg-primary rounded-circle text-white fw-bold mb-3"
style="width: 80px; height: 80px; font-size: 1.8rem;">
{{ strtoupper(substr($lead->full_name ?? '', 0, 1)) }}
</div>
<h5 class="fw-bold">{{ $lead->full_name }}</h5>
<p class="text-muted mb-1">
<i class="fas fa-phone me-1"></i>{{ $lead->phone ?? 'N/A' }}
</p>
<p class="text-muted mb-1">
<i class="fas fa-envelope me-1"></i>{{ $lead->email ?? 'N/A' }}
</p>
<p class="text-muted mb-3">
<span class="badge bg-{{ $lead->status == 'confirmed' ? 'success' : ($lead->status == 'interested' ? 'info' : 'secondary') }}">
{{ __($lead->status) }}
</span>
</p>
<a href="tel:{{ $lead->phone }}" class="btn btn-success btn-sm">
<i class="fas fa-phone me-1"></i>{{ __('Call') }}
</a>
</div>
</div>

<!-- Course Info Card -->
@if($lead->preferred_instance_id || $lead->preferred_course_id)
<div class="card border-0 shadow-sm mb-4">
<div class="card-header bg-transparent d-flex justify-content-between align-items-center">
<h6 class="fw-bold mb-0">
<i class="fas fa-graduation-cap me-2 text-primary"></i>{{ __('Preferred Course') }}
</h6>
<button type="button" class="btn btn-sm btn-outline-primary"
data-bs-toggle="modal"
data-bs-target="#courseDetailsModal"
onclick="loadCourseDetails()">
<i class="fas fa-eye me-1"></i>{{ __('View Details') }}
</button>
</div>
<div class="card-body">
@if($courseInstance)
<p class="mb-1 fw-bold">
{{ app()->getLocale() == 'ar' ? $courseInstance->course->title_ar : $courseInstance->course->title_en }}
</p>
@if($courseInstance->start_date)
<p class="mb-1 text-muted small">
<i class="fas fa-calendar me-1"></i>
{{ \Carbon\Carbon::parse($courseInstance->start_date)->translatedFormat('d M Y') }}
@if($courseInstance->end_date)
- {{ \Carbon\Carbon::parse($courseInstance->end_date)->translatedFormat('d M Y') }}
@endif
</p>
@endif
@if($courseInstance->final_price)
<p class="mb-0 text-primary fw-bold">
{{ number_format($courseInstance->final_price, 2) }} {{ __('EGP') }}
</p>
@endif
@elseif($lead->preferredCourse)
<p class="mb-1 fw-bold">
{{ app()->getLocale() == 'ar' ? $lead->preferredCourse->title_ar : $lead->preferredCourse->title_en }}
</p>
<p class="mb-0 text-muted small">{{ __('Multiple instances available') }}</p>
@else
<p class="mb-0 text-muted">{{ __('No course selected') }}</p>
@endif
</div>
</div>
@endif

<!-- Academic Info -->
<div class="card border-0 shadow-sm mb-4">
<div class="card-header bg-transparent">
<h6 class="fw-bold mb-0">
<i class="fas fa-university me-2 text-primary"></i>{{ __('Academic Info') }}
</h6>
</div>
<div class="card-body">
<div class="mb-2">
<label class="small text-muted">{{ __('University') }}</label>
<p class="mb-0" id="lead_university">{{ $lead->university ?? '-' }}</p>
</div>
<div class="mb-2">
<label class="small text-muted">{{ __('Faculty') }}</label>
<p class="mb-0" id="lead_faculty">{{ $lead->faculty ?? '-' }}</p>
</div>
<div class="mb-2">
<label class="small text-muted">{{ __('Academic Year') }}</label>
<p class="mb-0" id="lead_academic_year">{{ $lead->academic_year ?? '-' }}</p>
</div>
<div class="mb-0">
<label class="small text-muted">{{ __('Major') }}</label>
<p class="mb-0" id="lead_major">{{ $lead->major ?? '-' }}</p>
</div>
</div>
</div>

<!-- Agent Stats -->
<div class="card border-0 shadow-sm">
<div class="card-header bg-transparent">
<h6 class="fw-bold mb-0">
<i class="fas fa-chart-line me-2 text-primary"></i>{{ __('Your Stats') }}
</h6>
</div>
<div class="card-body">
<div class="row text-center">
<div class="col-6 mb-3">
<h4 class="fw-bold text-primary">{{ $agentStats['total_calls'] ?? 0 }}</h4>
<small class="text-muted">{{ __('Total Calls') }}</small>
</div>
<div class="col-6 mb-3">
<h4 class="fw-bold text-success">{{ $agentStats['confirmed'] ?? 0 }}</h4>
<small class="text-muted">{{ __('Confirmed') }}</small>
</div>
<div class="col-6">
<h4 class="fw-bold text-info">{{ $agentStats['interested'] ?? 0 }}</h4>
<small class="text-muted">{{ __('Interested') }}</small>
</div>
<div class="col-6">
<h4 class="fw-bold text-danger">{{ $agentStats['rejected'] ?? 0 }}</h4>
<small class="text-muted">{{ __('Rejected') }}</small>
</div>
</div>
</div>
</div>
</div>

<!-- Call Interface -->
<div class="col-lg-8">
<!-- Timer & Button Card -->
<div class="card border-0 shadow-sm mb-4">
<div class="card-body p-4">
<div class="text-center mb-4">
<div class="display-3 fw-bold text-primary" id="timerDisplay">00:00</div>
<small class="text-muted">{{ __('Call Duration') }}</small>
</div>
<div class="text-center mb-4">
<span class="badge bg-secondary" id="callStatus">
<i class="fas fa-pause me-1"></i>{{ __('Ready') }}
</span>
</div>
<div class="d-grid">
<button type="button" class="btn btn-danger btn-lg" id="callBtn" onclick="toggleCall()">
<i class="fas fa-phone me-2"></i>
<span id="callBtnText">{{ __('Start Call') }}</span>
</button>
</div>
</div>
</div>

<!-- Script Selection -->
<div class="card border-0 shadow-sm mb-4">
<div class="card-header bg-transparent d-flex justify-content-between align-items-center">
<h6 class="fw-bold mb-0">
<i class="fas fa-file-alt me-2 text-primary"></i>{{ __('Script') }}
</h6>
@if($defaultScript)
<span class="badge bg-primary">{{ __('Default Script') }}</span>
@endif
</div>
<div class="card-body">
<select class="form-select" id="script_id" onchange="loadScriptBlocks()">
<option value="">{{ __('-- Select Script --') }}</option>
@foreach($scripts as $script)
<option value="{{ $script->id }}" {{ $defaultScript && $defaultScript->id == $script->id ? 'selected' : '' }}>
{{ app()->getLocale() == 'ar' ? $script->title_ar : $script->title_en }}
</option>
@endforeach
</select>
<div id="scriptBlocksContainer" class="mt-3" style="display: none;">
<label class="form-label fw-bold">{{ __('Script Blocks') }}</label>
<div class="list-group" id="blocksList"></div>
<input type="hidden" name="blocks_used_ids" id="blocks_used_ids">
<input type="hidden" name="blocks_used_count" id="blocks_used_count" value="0">
</div>
</div>
</div>

<!-- Course Stages -->
@if($agentcourse && $agentcourse->count() > 0)
<div class="card border-0 shadow-sm">
<div class="card-header bg-transparent">
<h6 class="fw-bold mb-0">
<i class="fas fa-list-ol me-2 text-primary"></i>{{ __('Course Stages') }}
</h6>
</div>
<div class="card-body">
<div class="list-group list-group-flush">
@foreach($agentcourse as $stage)
<div class="list-group-item d-flex justify-content-between align-items-center">
<span>{{ $stage->programStage->name ?? __('Stage') }} #{{ $stage->order }}</span>
<span class="badge bg-{{ $stage->status == 'completed' ? 'success' : ($stage->status == 'in_progress' ? 'primary' : 'secondary') }}">
{{ __($stage->status) }}
</span>
</div>
@endforeach
</div>
</div>
</div>
@endif
</div>
</div>
</div>

<!-- Course Details Modal -->
<div class="modal fade" id="courseDetailsModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-xl modal-dialog-scrollable">
<div class="modal-content border-0 shadow">
<div class="modal-header bg-primary bg-opacity-10 border-0">
<h5 class="modal-title fw-bold">
<i class="fas fa-graduation-cap me-2 text-primary"></i>{{ __('Course Details') }}
</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body p-4">
<div id="courseModalContent">
<div class="text-center py-5" id="courseModalLoading">
<div class="spinner-border text-primary" role="status">
<span class="visually-hidden">{{ __('Loading...') }}</span>
</div>
<p class="mt-2 text-muted">{{ __('Loading course details...') }}</p>
</div>
<div id="courseModalData" style="display: none;">
<div class="d-flex align-items-start mb-4">
@if($courseInstance?->course?->image)
<img src="{{ Storage::url($courseInstance->course->image) }}"
alt="{{ $courseInstance->course->title }}"
class="rounded me-3" style="width: 120px; height: 120px; object-fit: cover;">
@else
<div class="bg-primary rounded me-3 d-flex align-items-center justify-content-center text-white"
style="width: 120px; height: 120px; font-size: 2rem;">
<i class="fas fa-book"></i>
</div>
@endif
<div class="flex-grow-1">
<h4 class="fw-bold mb-1" id="modalCourseTitle"></h4>
<p class="text-muted mb-2" id="modalCourseType"></p>
<div id="modalCourseBadges"></div>
</div>
</div>
<div class="mb-4">
<h6 class="fw-bold mb-2"><i class="fas fa-info-circle me-1"></i>{{ __('Description') }}</h6>
<p class="mb-0" id="modalCourseDescription"></p>
</div>
<div class="mb-4">
<h6 class="fw-bold mb-2"><i class="fas fa-bullseye me-1"></i>{{ __('Objectives') }}</h6>
<div id="modalCourseObjectives"></div>
</div>
<div class="row mb-4">
<div class="col-md-6">
<h6 class="fw-bold mb-2"><i class="fas fa-clipboard-list me-1"></i>{{ __('Requirements') }}</h6>
<div id="modalCourseRequirements"></div>
</div>
<div class="col-md-6">
<h6 class="fw-bold mb-2"><i class="fas fa-trophy me-1"></i>{{ __('Outcomes') }}</h6>
<div id="modalCourseOutcomes"></div>
</div>
</div>
<div id="modalInstanceSection" style="display: none;">
<div class="card border-0 bg-light mb-4">
<div class="card-body">
<h6 class="fw-bold mb-3"><i class="fas fa-calendar-alt me-1"></i>{{ __('Instance Details') }}</h6>
<div class="row">
<div class="col-md-4 mb-2">
<small class="text-muted">{{ __('Start Date') }}</small>
<p class="mb-0 fw-bold" id="modalStartDate"></p>
</div>
<div class="col-md-4 mb-2">
<small class="text-muted">{{ __('End Date') }}</small>
<p class="mb-0 fw-bold" id="modalEndDate"></p>
</div>
<div class="col-md-4 mb-2">
<small class="text-muted">{{ __('Duration') }}</small>
<p class="mb-0 fw-bold" id="modalDurationDisplay"></p>
</div>
<div class="col-md-4 mb-2">
<small class="text-muted">{{ __('Price') }}</small>
<p class="mb-0 fw-bold text-primary" id="modalPrice"></p>
</div>
<div class="col-md-4 mb-2">
<small class="text-muted">{{ __('Delivery Mode') }}</small>
<p class="mb-0 fw-bold" id="modalDeliveryMode"></p>
</div>
<div class="col-md-4 mb-2">
<small class="text-muted">{{ __('Status') }}</small>
<p class="mb-0" id="modalStatus"></p>
</div>
<div class="col-md-4 mb-2">
<small class="text-muted">{{ __('Enrollment') }}</small>
<p class="mb-0 fw-bold" id="modalEnrollment"></p>
</div>
<div class="col-md-4 mb-2">
<small class="text-muted">{{ __('Instructor') }}</small>
<p class="mb-0" id="modalInstructor"></p>
</div>
</div>
</div>
</div>
</div>
<div id="modalStagesSection" style="display: none;">
<h6 class="fw-bold mb-3"><i class="fas fa-list-ol me-1"></i>{{ __('Course Stages') }}</h6>
<div class="list-group" id="modalStagesList"></div>
</div>
</div>
</div>
</div>
<div class="modal-footer border-0">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
@if($courseInstance && Route::has('sales.agent.courses.instances.show'))
<a href="{{ route('sales.agent.courses.instances.show', $courseInstance->id) }}"
class="btn btn-primary" target="_blank">
<i class="fas fa-external-link-alt me-1"></i>{{ __('View Full Details') }}
</a>
@elseif($courseInstance)
<a href="{{ route('sales.agent.my-leads.show', $lead->id) }}"
class="btn btn-outline-primary" target="_blank">
<i class="fas fa-external-link-alt me-1"></i>{{ __('View Lead Details') }}
</a>
@endif
</div>
</div>
</div>
</div>

<!-- Call Details Modal -->
<div class="modal fade" id="callDetailsModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
<div class="modal-dialog modal-lg modal-dialog-scrollable">
<div class="modal-content border-0 shadow">
<div class="modal-header bg-warning bg-opacity-10 border-0">
<h5 class="modal-title fw-bold">
<i class="fas fa-clipboard me-2"></i>{{ __('Call Details') }}
</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body p-4">
<form id="callForm" action="{{ route('sales.agent.call-records.end', $lead) }}" method="POST" enctype="multipart/form-data">
@csrf
<input type="hidden" name="duration_seconds" id="duration_seconds_input" value="0">
<input type="hidden" name="script_id" id="form_script_id" value="">
<input type="hidden" name="blocks_used_ids" id="form_blocks_used_ids" value="">
<input type="hidden" name="blocks_used_count" id="form_blocks_used_count" value="0">

<div class="alert alert-info">
<strong>{{ __('Call Duration:') }}</strong>
<span id="modalDurationDisplay2">00:00</span>
</div>

<div class="mb-3">
<label class="form-label fw-bold">{{ __('Outcome') }} <span class="text-danger">*</span></label>
<select class="form-select" name="outcome" id="outcome" required onchange="toggleOutcomeFields()">
<option value="">{{ __('-- Select --') }}</option>
<option value="confirmed">{{ __('Confirmed') }}</option>
<option value="interested">{{ __('Interested') }}</option>
<option value="maybe">{{ __('Maybe') }}</option>
<option value="rejected">{{ __('Rejected') }}</option>
<option value="no_answer">{{ __('No Answer') }}</option>
<option value="vip">{{ __('VIP') }}</option>
<option value="answer">{{ __('Answered') }}</option>
</select>
</div>

<!-- ✅ Payment & Transfer Fields -->
<div id="paymentFields" style="display: none;">
<div class="card border-0 bg-light mb-3">
<div class="card-body">
<h6 class="fw-bold mb-3">
<i class="fas fa-money-bill-wave me-2 text-success"></i>
{{ __('Payment & Transfer Information') }}
</h6>

<!-- ✅ Policy Status Warning -->
@if(isset($leadPaymentPolicy) && $leadPaymentPolicy->status !== 'approved')
<div class="alert alert-warning py-2 mb-3">
<small>
<i class="fas fa-exclamation-triangle me-1"></i>
@if($leadPaymentPolicy->status === 'pending_admin_review')
{{ __('Policy is pending admin approval. Financial data will be processed after approval.') }}
@elseif($leadPaymentPolicy->status === 'rejected')
{{ __('Policy was rejected. Please select a new policy.') }}
@endif
</small>
</div>
@endif

<div class="row">
<!-- Paid Amount -->
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('Paid Amount') }} <span class="text-danger">*</span></label>
<div class="input-group">
<input type="number" class="form-control" name="paid_amount" id="paid_amount"
min="0" step="0.01" placeholder="0.00"
@if(isset($leadPaymentPolicy) && $leadPaymentPolicy->status !== 'approved') disabled @endif>
<span class="input-group-text bg-light">EGP</span>
</div>
<!-- ✅ عرض المبلغ المطلوب للدفع الأولي -->
<div id="initialPaymentInfo" class="alert alert-info mt-2 py-2" style="display: none;">
<small>
<i class="fas fa-info-circle me-1"></i>
{{ __('Required Initial Payment:') }}
<strong id="requiredInitialAmount">0.00</strong> EGP
<br>
<span class="text-muted">{{ __('Based on :percent% of course price', ['percent' => '<span id="initialPercentDisplay">0</span>']) }}</span>
</small>
</div>
@if(isset($leadPaymentPolicy) && $leadPaymentPolicy->status !== 'approved')
<small class="text-muted">{{ __('Will be enabled after policy approval') }}</small>
@endif
</div>

<!-- Payment Status -->
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('Payment Status') }} <span class="text-danger">*</span></label>
<select class="form-select" name="payment_status" id="payment_status"
@if(isset($leadPaymentPolicy) && $leadPaymentPolicy->status !== 'approved') disabled @endif>
<option value="unpaid">{{ __('Unpaid') }}</option>
<option value="partial">{{ __('Partial') }}</option>
<option value="paid">{{ __('Paid') }}</option>
</select>
</div>
</div>

<!-- Payment Policy Section -->
<div class="mb-3">
<label class="form-label">{{ __('Payment Policy') }} <span class="text-danger">*</span></label>
@php
$hasExistingPolicy = isset($leadPaymentPolicy) && in_array($leadPaymentPolicy->status, ['approved', 'pending_admin_review', 'rejected']);
$currentPolicyId = $hasExistingPolicy ? $leadPaymentPolicy->payment_policy_id : old('payment_policy_id');
$currentPolicy = $hasExistingPolicy ? $leadPaymentPolicy->paymentPolicy : null;
@endphp

@if($hasExistingPolicy)
<!-- ✅ عرض السياسة الحالية فقط (readonly) -->
<div class="input-group">
<input type="text" class="form-control"
value="{{ $currentPolicy?->name ?? '' }} - {{ __($currentPolicy?->policy_type) }} @if($currentPolicy?->scholarship_percent) (-{{ $currentPolicy->scholarship_percent }}%) @endif"
readonly
style="background-color: #f8f9fa;">
<button type="button" class="btn btn-outline-primary" id="editPolicyBtn"
data-bs-toggle="modal" data-bs-target="#changePolicyModal">
<i class="fas fa-edit me-1"></i>
@if($leadPaymentPolicy->status === 'approved')
{{ __('Request New Policy') }}
@elseif($leadPaymentPolicy->status === 'pending_admin_review')
{{ __('Edit Pending Request') }}
@else
{{ __('Submit New Request') }}
@endif
</button>
</div>
<input type="hidden" name="payment_policy_id" id="payment_policy_id" value="{{ $currentPolicyId }}">
<small class="text-muted d-block mt-1">
@if($leadPaymentPolicy->status === 'approved')
<span class="text-success"><i class="fas fa-check-circle me-1"></i>{{ __('Approved - Payments enabled') }}</span>
@elseif($leadPaymentPolicy->status === 'pending_admin_review')
<span class="text-warning"><i class="fas fa-clock me-1"></i>{{ __('Pending approval - Payments disabled') }}</span>
@else
<span class="text-danger"><i class="fas fa-times-circle me-1"></i>{{ __('Rejected - Submit new request') }}</span>
@endif
</small>
@else
<!-- ✅ لا توجد سياسة سابقة → عرض جميع السياسات -->
<select class="form-select" name="payment_policy_id" id="modal_payment_policy_id"
required onchange="toggleScholarshipFields(); checkPaymentPermission();">
<option value="">{{ __('-- Select Payment Policy --') }}</option>
@foreach($paymentPolicies as $policy)
<option value="{{ $policy->id }}"
data-type="{{ $policy->policy_type }}"
data-discount="{{ $policy->scholarship_percent ?? 0 }}"
data-initial-percent="{{ $policy->initial_payment_percent ?? 0 }}"
data-is-default="{{ $policy->is_default ? '1' : '0' }}"
{{ old('payment_policy_id') == $policy->id ? 'selected' : '' }}>
{{ $policy->name }} -
{{ $policy->policy_type == 'scholarship' ? __('Scholarship') :
($policy->policy_type == 'installment_plan' ? __('Installment') : __('Full Payment')) }}
@if($policy->scholarship_percent) (-{{ $policy->scholarship_percent }}%) @endif
@if($policy->is_default) 🏆 {{ __('Default') }} @endif
</option>
@endforeach
</select>
<small class="text-muted">
<i class="fas fa-info-circle me-1"></i>
{{ __('Default policies are auto-approved. Other policies require accounting approval.') }}
</small>
@endif
</div>

<!-- ✅ Modal: Change Payment Policy Request -->
<div class="modal fade" id="changePolicyModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content border-0 shadow">
<div class="modal-header bg-warning bg-opacity-10 border-0">
<h5 class="modal-title fw-bold">
<i class="fas fa-exchange-alt me-2"></i>
@if(isset($leadPaymentPolicy) && $leadPaymentPolicy->status === 'approved')
{{ __('Request New Payment Policy') }}
@elseif(isset($leadPaymentPolicy) && $leadPaymentPolicy->status === 'pending_admin_review')
{{ __('Edit Pending Policy Request') }}
@else
{{ __('Submit New Payment Policy Request') }}
@endif
</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body p-4">
<div class="alert alert-info">
<i class="fas fa-info-circle me-2"></i>
{{ __('Any changes to the payment policy will create a new request pending accounting approval. The current policy remains active until the new request is approved.') }}
</div>

@if($hasExistingPolicy)
<div class="card mb-3">
<div class="card-header bg-light">
<small class="fw-bold">{{ __('Current Policy') }}</small>
</div>
<div class="card-body py-2">
<p class="mb-1">
<strong>{{ $currentPolicy?->name ?? '' }}</strong>
<span class="badge bg-{{ $leadPaymentPolicy->status === 'approved' ? 'success' : ($leadPaymentPolicy->status === 'pending_admin_review' ? 'warning' : 'danger') }} ms-2">
{{ __($leadPaymentPolicy->status) }}
</span>
</p>
<small class="text-muted">
{{ __($currentPolicy?->policy_type) }}
@if($currentPolicy?->scholarship_percent) | {{ __('Discount') }}: {{ $currentPolicy->scholarship_percent }}% @endif
</small>
</div>
</div>
@endif

<div class="mb-3">
<label class="form-label">{{ __('Select New Payment Policy') }}</label>
<select class="form-select" name="new_payment_policy_id" id="new_payment_policy_id" onchange="toggleNewPolicyScholarshipFields()">
<option value="">{{ __('-- Select Policy --') }}</option>
@foreach($paymentPolicies as $policy)
<option value="{{ $policy->id }}"
data-type="{{ $policy->policy_type }}"
data-discount="{{ $policy->scholarship_percent ?? 0 }}"
data-initial-percent="{{ $policy->initial_payment_percent ?? 0 }}"
data-is-default="{{ $policy->is_default ? '1' : '0' }}"
{{ old('new_payment_policy_id') == $policy->id ? 'selected' : '' }}>
{{ $policy->name }} -
{{ $policy->policy_type == 'scholarship' ? __('Scholarship') :
($policy->policy_type == 'installment_plan' ? __('Installment') : __('Full Payment')) }}
@if($policy->scholarship_percent) (-{{ $policy->scholarship_percent }}%) @endif
@if($policy->is_default) 🏆 {{ __('Default') }} @endif
</option>
@endforeach
</select>
</div>

<div id="newPolicyScholarshipFields" style="display: none;">
<div class="mb-3">
<label class="form-label">{{ __('Scholarship Reason') }}</label>
<textarea class="form-control" name="new_scholarship_reason" id="new_scholarship_reason" rows="2"></textarea>
</div>
<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('GPA') }}</label>
<input type="number" class="form-control" name="new_scholarship_gpa" id="new_scholarship_gpa" min="0" max="100" step="0.01">
</div>
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('Monthly Income') }}</label>
<input type="number" class="form-control" name="new_scholarship_income" id="new_scholarship_income" min="0">
</div>
</div>
</div>

<div class="mb-3">
<label class="form-label">{{ __('Reason for Change') }}</label>
<textarea class="form-control" name="policy_change_notes" id="policy_change_notes" rows="3"
placeholder="{{ __('Explain why you want to change the payment policy...') }}"></textarea>
</div>
</div>
<div class="modal-footer border-0">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
<button type="button" class="btn btn-warning" id="submitPolicyChangeBtn">
<i class="fas fa-paper-plane me-1"></i>
{{ __('Submit Request for Approval') }}
</button>
</div>
</div>
</div>
</div>

<!-- ✅ Wallet Transfer Fields -->
<div class="card border-0 bg-white mb-3">
<div class="card-header bg-transparent py-2">
<small class="fw-bold text-primary">
<i class="fas fa-exchange-alt me-1"></i> {{ __('Transfer Details') }}
</small>
</div>
<div class="card-body pt-2">
<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('Received In Wallet') }} <span class="text-danger">*</span></label>
<select class="form-select" name="to_wallet_id" id="to_wallet_id" required
@if(isset($leadPaymentPolicy) && $leadPaymentPolicy->status !== 'approved') disabled @endif>
<option value="">{{ __('-- Select Destination Wallet --') }}</option>
@foreach(\App\Models\Wallet::active()->get() as $w)
<option value="{{ $w->id }}" {{ $w->is_default ? 'selected' : '' }}>
{{ $w->name_ar }} ({{ number_format($w->current_balance, 2) }} {{ $w->currency }})
</option>
@endforeach
</select>
<small class="text-muted">{{ __('The wallet that received this payment') }}</small>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('Payment Method') }}</label>
<select class="form-select" name="payment_method" id="payment_method"
@if(isset($leadPaymentPolicy) && $leadPaymentPolicy->status !== 'approved') disabled @endif>
<option value="cash">{{ __('Cash') }}</option>
<option value="visa">{{ __('Visa/Card') }}</option>
<option value="bank_transfer">{{ __('Bank Transfer') }}</option>
<option value="vodafone_cash">{{ __('Vodafone Cash') }}</option>
<option value="instapay">{{ __('InstaPay') }}</option>
<option value="other">{{ __('Other') }}</option>
</select>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('Transaction Reference') }}</label>
<input type="text" class="form-control" name="transaction_reference"
placeholder="{{ __('e.g., Check #, Transfer ID') }}"
@if(isset($leadPaymentPolicy) && $leadPaymentPolicy->status !== 'approved') disabled @endif>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('Receipt Image') }}</label>
<input type="file" class="form-control" name="receipt_image"
accept="image/*,.pdf" id="receipt_image"
@if(isset($leadPaymentPolicy) && $leadPaymentPolicy->status !== 'approved') disabled @endif>
<small class="text-muted">{{ __('Upload proof of payment') }}</small>
</div>
</div>
<div class="mb-0">
<label class="form-label">{{ __('Transfer Notes') }}</label>
<textarea class="form-control" name="transfer_notes" rows="2"
placeholder="{{ __('Any notes about this transfer...') }}"
@if(isset($leadPaymentPolicy) && $leadPaymentPolicy->status !== 'approved') disabled @endif></textarea>
</div>
</div>
</div>

<!-- Scholarship Fields in Modal -->
<div id="modalScholarshipFields" style="display: none;">
<div class="mb-3">
<label class="form-label">{{ __('Scholarship Reason') }} <span class="text-danger">*</span></label>
<textarea class="form-control" name="scholarship_reason" id="modal_scholarship_reason" rows="2"></textarea>
</div>
<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('GPA') }}</label>
<input type="number" class="form-control" name="scholarship_gpa" id="modal_scholarship_gpa" min="0" max="100" step="0.01">
</div>
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('Monthly Income') }}</label>
<input type="number" class="form-control" name="scholarship_income" id="modal_scholarship_income" min="0">
</div>
</div>
<div class="mb-3">
<label class="form-label">{{ __('Supporting Documents') }}</label>
<input type="file" class="form-control" name="scholarship_documents[]" id="modal_scholarship_documents" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
<small class="text-muted">{{ __('Allowed: PDF, JPG, PNG, DOC - Max 10MB each') }}</small>
</div>
</div>
</div>
</div>
</div>

<!-- Academic Info Update -->
<div class="card border-0 bg-light mb-3">
<div class="card-body">
<h6 class="fw-bold mb-3">{{ __('Update Academic Information') }}</h6>
<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('University') }}</label>
<input type="text" class="form-control" name="university" id="modal_university" value="{{ $lead->university ?? '' }}" maxlength="255">
</div>
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('Faculty') }}</label>
<input type="text" class="form-control" name="faculty" id="modal_faculty" value="{{ $lead->faculty ?? '' }}" maxlength="255">
</div>
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('Academic Year') }}</label>
<select class="form-select" name="academic_year" id="modal_academic_year">
<option value="">{{ __('-- Select --') }}</option>
<option value="1" {{ $lead->academic_year == '1' ? 'selected' : '' }}>{{ __('First Year') }}</option>
<option value="2" {{ $lead->academic_year == '2' ? 'selected' : '' }}>{{ __('Second Year') }}</option>
<option value="3" {{ $lead->academic_year == '3' ? 'selected' : '' }}>{{ __('Third Year') }}</option>
<option value="4" {{ $lead->academic_year == '4' ? 'selected' : '' }}>{{ __('Fourth Year') }}</option>
<option value="5" {{ $lead->academic_year == '5' ? 'selected' : '' }}>{{ __('Fifth Year') }}</option>
<option value="6" {{ $lead->academic_year == '6' ? 'selected' : '' }}>{{ __('Sixth Year') }}</option>
<option value="graduate" {{ $lead->academic_year == 'graduate' ? 'selected' : '' }}>{{ __('Graduate') }}</option>
</select>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">{{ __('Major') }}</label>
<input type="text" class="form-control" name="major" id="modal_major" value="{{ $lead->major ?? '' }}" maxlength="255">
</div>
</div>
</div>
</div>

<!-- Notes -->
<div class="mb-3">
<label class="form-label fw-bold">{{ __('Notes') }} <span class="text-danger">*</span></label>
<textarea class="form-control" name="notes" rows="3" required placeholder="{{ __('Enter call notes...') }}"></textarea>
</div>

<!-- Key Points -->
<div class="mb-3">
<label class="form-label">{{ __('Key Points') }}</label>
<textarea class="form-control" name="key_points" rows="2" placeholder="{{ __('Enter key discussion points...') }}"></textarea>
</div>

<!-- Script Feedback -->
<div class="mb-3">
<label class="form-label">{{ __('Script Effectiveness') }}</label>
<select class="form-select" name="script_effectiveness">
<option value="">{{ __('-- Select Rating --') }}</option>
@for($i = 1; $i <= 5; $i++)
<option value="{{ $i }}">{{ $i }} - {{ __('Stars') }}</option>
@endfor
</select>
</div>
<div class="mb-3">
<label class="form-label">{{ __('Script Feedback') }}</label>
<textarea class="form-control" name="script_feedback" rows="2" maxlength="2000" placeholder="{{ __('Feedback on script usage...') }}"></textarea>
</div>

<!-- Self Rating -->
<div class="mb-3">
<label class="form-label">{{ __('Self Rating') }}</label>
<select class="form-select" name="agent_self_rating">
<option value="">{{ __('-- Select Rating --') }}</option>
@for($i = 1; $i <= 5; $i++)
<option value="{{ $i }}">{{ $i }} - {{ __('Stars') }}</option>
@endfor
</select>
</div>

<!-- Follow Up -->
<div class="mb-3">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="follow_up_required" id="follow_up_required" value="1" onchange="toggleNextCallDate()">
<label class="form-check-label" for="follow_up_required">
{{ __('Follow-up Required') }}
</label>
</div>
</div>
<div class="mb-3" id="nextCallDateField" style="display: none;">
<label class="form-label">{{ __('Next Call Date') }}</label>
<input type="datetime-local" class="form-control" name="next_call_date" id="next_call_date">
</div>

<!-- Next Script Assignment -->
<div class="mb-3">
<label class="form-label">{{ __('Next Script') }}</label>
<select class="form-select" name="next_script_id" id="next_script_id" onchange="toggleNextScriptNotes()">
<option value="">{{ __('-- None --') }}</option>
@foreach($scripts as $script)
<option value="{{ $script->id }}">
{{ app()->getLocale() == 'ar' ? $script->title_ar : $script->title_en }}
</option>
@endforeach
</select>
</div>
<div class="mb-3" id="nextScriptNotesField" style="display: none;">
<label class="form-label">{{ __('Notes for Next Script') }}</label>
<textarea class="form-control" name="next_script_notes" id="next_script_notes" rows="2" maxlength="1000"></textarea>
</div>

<!-- Recording Upload -->
<div class="mb-3">
<label class="form-label">{{ __('Call Recording') }}</label>
<input type="file" class="form-control" name="recording" accept=".mp3,.wav,.ogg,.mp4,.m4a">
<small class="text-muted">{{ __('Allowed: MP3, WAV, OGG, MP4, M4A - Max 10MB') }}</small>
</div>

<!-- Script Followed Checkbox -->
<div class="mb-4">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="script_followed" id="script_followed" value="1">
<label class="form-check-label" for="script_followed">
{{ __('Script was followed during call') }}
</label>
</div>
</div>

<!-- Submit -->
<div class="d-grid gap-2">
<button type="submit" class="btn btn-success btn-lg">
<i class="fas fa-check me-2"></i>{{ __('Save & Complete Call') }}
</button>
<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
{{ __('Cancel') }}
</button>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
@endsection

@push('styles')
<style>
.block-item-full {
background-color: #f8f9fa;
border-radius: 8px;
transition: all 0.2s ease;
cursor: default;
}
.block-item-full:hover {
background-color: #e9ecef;
transform: translateX(2px);
box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.block-item-full .block-content {
font-size: 0.95rem;
color: #495057;
}
.block-item-full strong {
font-size: 1rem;
color: #2c3e50;
}
#scriptBlocksContainer {
max-height: 500px;
overflow-y: auto;
padding-right: 5px;
}
#scriptBlocksContainer::-webkit-scrollbar {
width: 6px;
}
#scriptBlocksContainer::-webkit-scrollbar-track {
background: #f1f1f1;
border-radius: 3px;
}
#scriptBlocksContainer::-webkit-scrollbar-thumb {
background: #c1c1c1;
border-radius: 3px;
}
#scriptBlocksContainer::-webkit-scrollbar-thumb:hover {
background: #a1a1a1;
}
.stage-badge { font-size: 0.75rem; padding: 0.35em 0.65em; }
</style>
@endpush

@push('scripts')
<script>
// ===== Variables =====
let callActive = false;
let timerInterval = null;
let seconds = 0;
let usedBlocks = [];
const hasExistingPolicy = @json($hasExistingPolicy ?? false);
const policyStatus = @json($leadPaymentPolicy->status ?? null);

// ===== Restore Timer from localStorage =====
function restoreTimerState() {
const savedSeconds = localStorage.getItem('callTimerSeconds');
const savedCallActive = localStorage.getItem('callTimerActive');
if (savedSeconds && savedCallActive === 'true') {
seconds = parseInt(savedSeconds);
callActive = true;
updateTimerDisplay();
timerInterval = setInterval(() => {
seconds++;
localStorage.setItem('callTimerSeconds', seconds);
updateTimerDisplay();
}, 1000);
updateCallButtonState();
}
}

// ===== Toggle Scholarship Fields for New Policy Modal =====
function toggleNewPolicyScholarshipFields() {
const policySelect = document.getElementById('new_payment_policy_id');
if (!policySelect) return;

const selectedOption = policySelect.options[policySelect.selectedIndex];
const policyType = selectedOption?.dataset?.type || '';
const scholarshipFields = document.getElementById('newPolicyScholarshipFields');
const scholarshipReason = document.getElementById('new_scholarship_reason');

if (policyType === 'scholarship') {
if (scholarshipFields) scholarshipFields.style.display = 'block';
if (scholarshipReason) scholarshipReason.required = true;
} else {
if (scholarshipFields) scholarshipFields.style.display = 'none';
if (scholarshipReason) scholarshipReason.required = false;
}
}

// ===== ✅ Calculate Initial Payment Amount & Auto-Fill Paid Amount =====
async function calculateInitialPaymentAmount() {
// ✅ دعم الحالتين: سياسة جديدة أو سياسة موجودة
const policySelect = document.getElementById('modal_payment_policy_id');
if (!policySelect) return;

const selectedOption = policySelect.options?.[policySelect.selectedIndex] || { dataset: {} };
const policyType = selectedOption?.dataset?.type;
const initialPercent = parseFloat(selectedOption?.dataset?.initialPercent) || 0;
const discountPercent = parseFloat(selectedOption?.dataset?.discount) || 0;

const initialPaymentInfo = document.getElementById('initialPaymentInfo');
const requiredInitialAmount = document.getElementById('requiredInitialAmount');
const initialPercentDisplay = document.getElementById('initialPercentDisplay');
const paidAmountInput = document.getElementById('paid_amount');

// ✅ الحساب فقط لسياسات التقسيط التي تحتوي على نسبة دفعة ابتدائية
if (policyType === 'installment_plan' && initialPercent > 0) {
try {
const instanceId = @json($lead->preferred_instance_id);
if (!instanceId) {
if (initialPaymentInfo) initialPaymentInfo.style.display = 'none';
return;
}

const response = await fetch(`/api/courses/instances/${instanceId}/details`, {
headers: {
'Accept': 'application/json',
'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
}
});

const courseData = await response.json();
if (courseData.success && courseData.instance) {
const coursePrice = parseFloat(courseData.instance.final_price) || 0;
const priceAfterDiscount = coursePrice * (1 - discountPercent / 100);
const requiredAmount = Math.round(priceAfterDiscount * (initialPercent / 100) * 100) / 100;

// ✅ عرض المعلومات
if (requiredInitialAmount) requiredInitialAmount.textContent = requiredAmount.toFixed(2);
if (initialPercentDisplay) initialPercentDisplay.textContent = initialPercent;
if (initialPaymentInfo) initialPaymentInfo.style.display = 'block';

// ✅ ✅ ✅ تعبئة حقل paid_amount تلقائياً
if (paidAmountInput) {
paidAmountInput.value = requiredAmount.toFixed(2);
paidAmountInput.readOnly = true;  // ✅ منع التعديل اليدوي
paidAmountInput.classList.add('bg-light');
}
}
} catch (error) {
console.error('Error calculating initial payment:', error);
if (initialPaymentInfo) initialPaymentInfo.style.display = 'none';
}
} else {
// ✅ لغير سياسات التقسيط: إظهار الحقل للتعديل اليدوي
if (initialPaymentInfo) initialPaymentInfo.style.display = 'none';
if (paidAmountInput) {
paidAmountInput.readOnly = false;
paidAmountInput.classList.remove('bg-light');
}
}
}

// ===== ✅ Check Payment Permission =====
function checkPaymentPermission() {
const paidAmount = document.getElementById('paid_amount');
const paymentStatus = document.getElementById('payment_status');
const toWallet = document.getElementById('to_wallet_id');

// ✅ السماح بالدفع إذا: سياسة معتمدة OR سياسة افتراضية
const canPay = policyStatus === 'approved' ||
(document.getElementById('modal_payment_policy_id')?.options?.[
document.getElementById('modal_payment_policy_id')?.selectedIndex
]?.dataset?.isDefault === '1' && !hasExistingPolicy);

// إزالة التنبيهات القديمة
document.querySelectorAll('.payment-permission-alert').forEach(el => el.remove());

if (!canPay) {
// ✅ تعطيل الحقول
if (paidAmount) {
paidAmount.disabled = true;
paidAmount.value = '';
}
if (paymentStatus) {
paymentStatus.disabled = true;
paymentStatus.value = 'unpaid';
}
if (toWallet) {
toWallet.disabled = true;
toWallet.value = '';
}

// إظهار تنبيه
if (paidAmount?.closest('.col-md-6')) {
const alertDiv = document.createElement('div');
alertDiv.className = 'alert alert-info mt-2 payment-permission-alert';
alertDiv.innerHTML = '<i class="fas fa-info-circle me-1"></i> {{ __("Payment is only allowed after policy approval or when using default policy.") }}';
paidAmount.closest('.col-md-6').appendChild(alertDiv);
}
} else {
// ✅ تفعيل الحقول
if (paidAmount) paidAmount.disabled = false;
if (paymentStatus) paymentStatus.disabled = false;
if (toWallet) toWallet.disabled = false;

// ✅ ✅ ✅ حساب وملء المبلغ تلقائياً (فقط لو لا توجد سياسة موجودة)
if (!hasExistingPolicy) {
calculateInitialPaymentAmount();
}
}
}

// ===== Update Timer Display =====
function updateTimerDisplay() {
const mins = Math.floor(seconds / 60).toString().padStart(2, '0');
const secs = (seconds % 60).toString().padStart(2, '0');
document.getElementById('timerDisplay').textContent = `${mins}:${secs}`;
}

// ===== Update Call Button State =====
function updateCallButtonState() {
const callBtn = document.getElementById('callBtn');
const statusBadge = document.getElementById('callStatus');
if (callActive) {
callBtn.classList.remove('btn-danger');
callBtn.classList.add('btn-warning');
document.getElementById('callBtnText').textContent = '{{ __("End Call") }}';
statusBadge.className = 'badge bg-success';
statusBadge.innerHTML = '<i class="fas fa-circle me-1"></i>{{ __("Live Call") }}';
} else {
callBtn.classList.remove('btn-warning');
callBtn.classList.add('btn-danger');
document.getElementById('callBtnText').textContent = '{{ __("Start Call") }}';
statusBadge.className = 'badge bg-secondary';
statusBadge.innerHTML = '<i class="fas fa-pause me-1"></i>{{ __("Ready") }}';
}
}

// ===== Toggle Call Function =====
function toggleCall() {
if (!callActive) { startCall(); } else { endCall(); }
}

// ===== Start Call =====
function startCall() {
const scriptId = document.getElementById('script_id').value;
if (!scriptId && !confirm('{{ __("No script selected. Continue anyway?") }}')) { return; }
callActive = true;
seconds = 0;
usedBlocks = [];
localStorage.setItem('callTimerSeconds', seconds);
localStorage.setItem('callTimerActive', 'true');
updateTimerDisplay();
updateCallButtonState();
timerInterval = setInterval(() => {
seconds++;
localStorage.setItem('callTimerSeconds', seconds);
updateTimerDisplay();
}, 1000);
}

// ===== End Call =====
function endCall() {
callActive = false;
clearInterval(timerInterval);
localStorage.removeItem('callTimerSeconds');
localStorage.removeItem('callTimerActive');
updateCallButtonState();
document.getElementById('duration_seconds_input').value = seconds;
document.getElementById('form_script_id').value = document.getElementById('script_id').value;
document.getElementById('form_blocks_used_ids').value = usedBlocks.join(',');
document.getElementById('form_blocks_used_count').value = usedBlocks.length;
const mins = Math.floor(seconds / 60).toString().padStart(2, '0');
const secs = (seconds % 60).toString().padStart(2, '0');
document.getElementById('modalDurationDisplay2').textContent = `${mins}:${secs}`;
document.getElementById('modal_university').value = document.getElementById('lead_university').textContent;
document.getElementById('modal_faculty').value = document.getElementById('lead_faculty').textContent;
document.getElementById('modal_academic_year').value = document.getElementById('lead_academic_year').textContent;
document.getElementById('modal_major').value = document.getElementById('lead_major').textContent;
const modal = new bootstrap.Modal(document.getElementById('callDetailsModal'));
modal.show();
}

// ===== Load Script Blocks =====
async function loadScriptBlocks() {
const scriptId = document.getElementById('script_id').value;
const container = document.getElementById('scriptBlocksContainer');
const blocksList = document.getElementById('blocksList');
if (!scriptId) {
container.style.display = 'none';
return;
}
blocksList.innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div></div>';
container.style.display = 'block';
try {
const response = await fetch(`/api/admin/sales-agent/scripts/${scriptId}/blocks`, {
headers: {
'Accept': 'application/json',
'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
}
});
const contentType = response.headers.get('content-type');
if (!contentType || !contentType.includes('application/json')) {
throw new Error('Server returned non-JSON response');
}
const data = await response.json();
if (!response.ok || !data.success) {
throw new Error(data.error || data.message || `HTTP error! status: ${response.status}`);
}
if (data.blocks && data.blocks.length > 0) {
let html = '';
data.blocks.forEach((block) => {
html += `
<div class="list-group-item block-item-full border-start border-4 border-primary mb-2">
<div class="d-flex justify-content-between align-items-start mb-2">
<strong class="text-primary">
<i class="fas fa-tag me-1"></i>
#${block.order}. ${block.title}
</strong>
${block.block_type ? `<span class="badge bg-${getBlockTypeBadge(block.block_type)}">${getBlockTypeLabel(block.block_type)}</span>` : ''}
</div>
<div class="block-content text-muted" style="line-height: 1.6;">
${block.content || '<em class="text-muted">لا يوجد محتوى</em>'}
</div>
</div>
`;
});
blocksList.innerHTML = html;
} else {
blocksList.innerHTML = '<div class="text-muted text-center py-3"><i class="fas fa-info-circle me-1"></i>{{ __("No blocks available for this script") }}</div>';
}
} catch (error) {
console.error('Error loading blocks:', error);
blocksList.innerHTML = `
<div class="alert alert-warning mb-0 py-2">
<i class="fas fa-exclamation-triangle me-1"></i>
{{ __("Could not load script blocks") }}
${error.message ? `<br><small class="text-muted">${error.message}</small>` : ''}
</div>
`;
}
}

// ===== Helper Functions for Block Types =====
function getBlockTypeBadge(type) {
const badges = {
'introduction': 'info',
'objection': 'warning',
'closing': 'success',
'custom': 'secondary',
'question': 'primary',
'answer': 'light'
};
return badges[type] || 'secondary';
}
function getBlockTypeLabel(type) {
const labels = {
'introduction': '{{ __("Introduction") }}',
'objection': '{{ __("Objection Handling") }}',
'closing': '{{ __("Closing") }}',
'custom': '{{ __("Custom") }}',
'question': '{{ __("Question") }}',
'answer': '{{ __("Answer") }}'
};
return labels[type] || type;
}

// ===== Load Course Details =====
async function loadCourseDetails() {
const loading = document.getElementById('courseModalLoading');
const data = document.getElementById('courseModalData');
loading.style.display = 'block';
data.style.display = 'none';
const courseId = @json($lead->preferred_course_id);
const instanceId = @json($lead->preferred_instance_id);
if (!courseId && !instanceId) {
loading.innerHTML = '<p class="text-muted">{{ __("No course selected for this lead") }}</p>';
return;
}
const endpoint = instanceId
? `/api/courses/instances/${instanceId}/details`
: `/api/courses/${courseId}/details`;
try {
const response = await fetch(endpoint, {
headers: {
'Accept': 'application/json',
'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
}
});
const contentType = response.headers.get('content-type');
if (!contentType || !contentType.includes('application/json')) {
throw new Error('Server returned non-JSON response');
}
const courseData = await response.json();
if (!response.ok || !courseData.success) {
throw new Error(courseData.error || courseData.message || `HTTP error! status: ${response.status}`);
}
populateCourseModal(courseData);
loading.style.display = 'none';
data.style.display = 'block';
} catch (error) {
console.error('Error loading course:', error);
loading.innerHTML = `
<div class="alert alert-warning">
<i class="fas fa-exclamation-triangle me-2"></i>
{{ __("Could not load course details") }}
<br><small class="text-muted">${error.message}</small>
</div>
<button class="btn btn-sm btn-outline-primary mt-2" onclick="loadCourseDetails()">
<i class="fas fa-redo me-1"></i>{{ __("Retry") }}
</button>
`;
}
}

// ===== Populate Course Modal =====
function populateCourseModal(course) {
document.getElementById('modalCourseTitle').textContent = course.title || '-';
document.getElementById('modalCourseType').textContent = course.course_type || '-';
let badgesHtml = '';
if (course.is_certified) badgesHtml += '<span class="badge bg-success me-1">{{ __("Certified") }}</span>';
if (course.is_featured) badgesHtml += '<span class="badge bg-warning text-dark me-1">{{ __("Featured") }}</span>';
if (course.status) badgesHtml += `<span class="badge bg-${course.status === 'open' ? 'success' : 'secondary'}">${course.status}</span>`;
document.getElementById('modalCourseBadges').innerHTML = badgesHtml || '<span class="badge bg-secondary">{{ __("Draft") }}</span>';
document.getElementById('modalCourseDescription').innerHTML = course.description || '-';
if (course.objectives) {
const objectives = typeof course.objectives === 'string'
? course.objectives.split('\n').filter(o => o.trim())
: (Array.isArray(course.objectives) ? course.objectives : []);
if (objectives.length > 0) {
document.getElementById('modalCourseObjectives').innerHTML =
`<ul class="mb-0">${objectives.map(o => `<li>${o}</li>`).join('')}</ul>`;
} else {
document.getElementById('modalCourseObjectives').textContent = '-';
}
} else {
document.getElementById('modalCourseObjectives').textContent = '-';
}
document.getElementById('modalCourseRequirements').innerHTML = course.requirements || '-';
document.getElementById('modalCourseOutcomes').innerHTML = course.outcomes || '-';
const instanceSection = document.getElementById('modalInstanceSection');
if (course.instance) {
instanceSection.style.display = 'block';
document.getElementById('modalStartDate').textContent = course.instance.start_date || '-';
document.getElementById('modalEndDate').textContent = course.instance.end_date || '-';
document.getElementById('modalDurationDisplay').textContent = course.instance.duration_days
? `${course.instance.duration_days} {{ __("days") }}`
: '-';
document.getElementById('modalPrice').textContent = course.instance.final_price
? `${course.instance.final_price} {{ __("EGP") }}`
: '-';
document.getElementById('modalDeliveryMode').textContent = course.instance.delivery_mode || '-';
document.getElementById('modalStatus').innerHTML = `<span class="badge bg-${course.instance.status === 'open' ? 'success' : 'secondary'}">${course.instance.status || '-'}</span>`;
document.getElementById('modalEnrollment').textContent =
`${course.instance.enrolled_count ?? 0}/${course.instance.max_students ?? '?'} {{ __("students") }}`;
document.getElementById('modalInstructor').textContent = course.instance.instructor?.name || '-';
} else {
instanceSection.style.display = 'none';
}
const stagesSection = document.getElementById('modalStagesSection');
const stagesList = document.getElementById('modalStagesList');
if (course.stages && course.stages.length > 0) {
stagesSection.style.display = 'block';
let stagesHtml = '';
course.stages.forEach(stage => {
const badgeClass = stage.status === 'completed' ? 'success' : (stage.status === 'in_progress' ? 'primary' : 'secondary');
stagesHtml += `
<div class="list-group-item d-flex justify-content-between align-items-center">
<div>
<strong>${stage.order}. ${stage.name || ''}</strong>
${stage.scheduled_dates ? `<br><small class="text-muted">${stage.scheduled_dates}</small>` : ''}
</div>
<span class="badge bg-${badgeClass} stage-badge">${stage.status_label || stage.status || '-'}</span>
</div>
`;
});
stagesList.innerHTML = stagesHtml;
} else {
stagesSection.style.display = 'none';
}
}

// ===== Toggle Outcome Fields =====
function toggleOutcomeFields() {
const outcome = document.getElementById('outcome')?.value;
const paymentFields = document.getElementById('paymentFields');
if (outcome === 'confirmed' || (outcome && outcome !== 'rejected' && outcome !== 'no_answer')) {
if (paymentFields) paymentFields.style.display = 'block';
if (outcome === 'confirmed') {
if (document.getElementById('paid_amount')) document.getElementById('paid_amount').required = true;
if (document.getElementById('payment_status')) document.getElementById('payment_status').required = true;
if (document.getElementById('modal_payment_policy_id')) document.getElementById('modal_payment_policy_id').required = true;
if (document.getElementById('to_wallet_id')) document.getElementById('to_wallet_id').required = true;
} else {
if (document.getElementById('paid_amount')) document.getElementById('paid_amount').required = false;
if (document.getElementById('payment_status')) document.getElementById('payment_status').required = false;
if (document.getElementById('modal_payment_policy_id')) document.getElementById('modal_payment_policy_id').required = true;
if (document.getElementById('to_wallet_id')) document.getElementById('to_wallet_id').required = false;
}
} else {
if (paymentFields) paymentFields.style.display = 'none';
if (document.getElementById('paid_amount')) document.getElementById('paid_amount').required = false;
if (document.getElementById('payment_status')) document.getElementById('payment_status').required = false;
if (document.getElementById('modal_payment_policy_id')) document.getElementById('modal_payment_policy_id').required = false;
if (document.getElementById('to_wallet_id')) document.getElementById('to_wallet_id').required = false;
}
toggleScholarshipFields();
checkPaymentPermission();
}

// ===== Toggle Scholarship Fields =====
function toggleScholarshipFields() {
const policySelect = document.getElementById('modal_payment_policy_id');
if (!policySelect) return;

const selectedOption = policySelect.options[policySelect.selectedIndex];
const policyType = selectedOption?.dataset?.type || '';
const scholarshipFields = document.getElementById('modalScholarshipFields');
const scholarshipReason = document.getElementById('modal_scholarship_reason');

if (policyType === 'scholarship') {
if (scholarshipFields) scholarshipFields.style.display = 'block';
if (scholarshipReason) scholarshipReason.required = true;
} else {
if (scholarshipFields) scholarshipFields.style.display = 'none';
if (scholarshipReason) scholarshipReason.required = false;
}
}

// ===== Toggle Next Call Date =====
function toggleNextCallDate() {
const checkbox = document.getElementById('follow_up_required');
const field = document.getElementById('nextCallDateField');
const nextCallDate = document.getElementById('next_call_date');
if (checkbox.checked) {
field.style.display = 'block';
nextCallDate.required = true;
} else {
field.style.display = 'none';
nextCallDate.required = false;
}
}

// ===== Toggle Next Script Notes =====
function toggleNextScriptNotes() {
const scriptId = document.getElementById('next_script_id').value;
const notesField = document.getElementById('nextScriptNotesField');
if (scriptId) {
notesField.style.display = 'block';
} else {
notesField.style.display = 'none';
document.getElementById('next_script_notes').value = '';
}
}

// ✅ Form Validation
document.getElementById('callForm').addEventListener('submit', function(e) {
const outcome = document.getElementById('outcome').value;
if (outcome === 'confirmed') {
const paidAmountInput = document.getElementById('paid_amount');
const paidAmount = parseFloat(paidAmountInput.value) || 0;

// ✅ التحقق من مطابقة المبلغ للدفعة الابتدائية المطلوبة (فقط لو لا توجد سياسة موجودة)
if (!hasExistingPolicy) {
const policySelect = document.getElementById('modal_payment_policy_id');
if (policySelect) {
const selectedOption = policySelect.options[policySelect.selectedIndex];
const policyType = selectedOption?.dataset?.type;
const initialPercent = parseFloat(selectedOption?.dataset?.initialPercent) || 0;

if (policyType === 'installment_plan' && initialPercent > 0) {
const requiredAmountEl = document.getElementById('requiredInitialAmount');
const requiredAmountText = requiredAmountEl?.textContent || '0.00';
const requiredAmount = parseFloat(requiredAmountText) || 0;

if (Math.abs(paidAmount - requiredAmount) > 0.01) {
e.preventDefault();
const errorMsg = '{{ __("For installment plans, you must pay exactly the initial payment amount (:amount EGP). Current: :current EGP") }}';
const finalMsg = errorMsg
.replace(':amount', requiredAmount.toFixed(2))
.replace(':current', paidAmount.toFixed(2));
alert(finalMsg);
paidAmountInput.focus();
return false;
}
}
}
}

// ✅ Wallet validation
const toWallet = document.getElementById('to_wallet_id').value;
if (paidAmount > 0 && !toWallet) {
e.preventDefault();
alert('{{ __("Please select the destination wallet for this payment.") }}');
document.getElementById('to_wallet_id').focus();
return false;
}
}

// ✅ Scholarship reason validation (فقط لو لا توجد سياسة موجودة)
if (!hasExistingPolicy) {
const policySelect = document.getElementById('modal_payment_policy_id');
if (policySelect) {
const selectedOption = policySelect.options[policySelect.selectedIndex];
if (selectedOption?.dataset?.type === 'scholarship') {
const reason = document.getElementById('modal_scholarship_reason').value;
if (!reason) {
e.preventDefault();
alert('{{ __("Scholarship reason is required.") }}');
return false;
}
}
}
}

// ✅ Receipt file size validation
const receiptInput = document.getElementById('receipt_image');
if (receiptInput.files.length > 0) {
const fileSize = receiptInput.files[0].size / 1024 / 1024;
if (fileSize > 5) {
e.preventDefault();
alert('{{ __("Receipt image must be less than 5MB.") }}');
receiptInput.value = '';
return false;
}
}

// ✅ Policy approval validation
const paidAmount = parseFloat(document.getElementById('paid_amount').value) || 0;
if (paidAmount > 0) {
if (!hasExistingPolicy) {
const policySelect = document.getElementById('modal_payment_policy_id');
if (policySelect) {
const selectedOption = policySelect.options[policySelect.selectedIndex];
const isDefault = selectedOption?.dataset?.isDefault === '1';
if (!isDefault) {
e.preventDefault();
alert('{{ __("Cannot submit payment: Policy must be approved first or use default policy.") }}');
return false;
}
}
} else if (policyStatus !== 'approved') {
e.preventDefault();
alert('{{ __("Cannot submit payment: Policy must be approved first.") }}');
return false;
}
}
});

// ✅ Submit Policy Change Request
document.getElementById('submitPolicyChangeBtn')?.addEventListener('click', async function() {
const newPolicyId = document.getElementById('new_payment_policy_id').value;
const policySelect = document.getElementById('new_payment_policy_id');
if (!policySelect) return;

const policyType = policySelect.options[policySelect.selectedIndex]?.dataset?.type;
if (!newPolicyId) {
alert('{{ __("Please select a new payment policy.") }}');
return;
}
if (policyType === 'scholarship') {
const reason = document.getElementById('new_scholarship_reason').value;
if (!reason) {
alert('{{ __("Scholarship reason is required.") }}');
return;
}
}

const formData = new FormData();
formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.content || '');
formData.append('lead_id', '{{ $lead->id }}');
formData.append('new_payment_policy_id', newPolicyId);
formData.append('policy_change_notes', document.getElementById('policy_change_notes').value);
if (policyType === 'scholarship') {
formData.append('new_scholarship_reason', document.getElementById('new_scholarship_reason').value);
formData.append('new_scholarship_gpa', document.getElementById('new_scholarship_gpa').value);
formData.append('new_scholarship_income', document.getElementById('new_scholarship_income').value);
}

const submitBtn = document.getElementById('submitPolicyChangeBtn');
const originalText = submitBtn.innerHTML;
submitBtn.disabled = true;
submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> {{ __("Submitting...") }}';

try {
const response = await fetch('{{ route("sales.agent.call-records.request-policy-change", ["lead" => $lead->id]) }}', {
method: 'POST',
headers: {
'Accept': 'application/json',
'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
},
body: formData
});

const result = await response.json();
if (result.success) {
const bootstrap = window.bootstrap;
const modal = bootstrap.Modal.getInstance(document.getElementById('changePolicyModal'));
modal.hide();
document.getElementById('payment_policy_id').value = newPolicyId;
showToast('{{ __("Policy change request submitted successfully! Waiting for accounting approval.") }}', 'success');
checkPaymentPermission();
} else {
throw new Error(result.message || '{{ __("Failed to submit request.") }}');
}
} catch (error) {
console.error('Error submitting policy change:', error);
showToast(error.message || '{{ __("An error occurred. Please try again.") }}', 'error');
} finally {
submitBtn.disabled = false;
submitBtn.innerHTML = originalText;
}
});

// ===== Initialize =====
document.addEventListener('DOMContentLoaded', function() {
restoreTimerState();
@if($defaultScript)
document.getElementById('script_id').value = '{{ $defaultScript->id }}';
loadScriptBlocks();
@endif
checkPaymentPermission();
});
</script>
@endpush