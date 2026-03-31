@extends('layouts.Dashboard')

@section('title', __('Payment Policy Details') . ' - #' . $policy->id)
@section('page-header', __('Payment Policy Details'))

@section('breadcrumbs')
<li class="breadcrumb-item">
    <a href="{{ route('accounting.dashboard') }}" class="text-decoration-none">
        <i class="fas fa-home me-1"></i>{{ __('Dashboard') }}
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('accounting.dashboard') }}" class="text-decoration-none">
        {{ __('Accounting') }}
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('accounting.lead-payment-policies.index') }}" class="text-decoration-none">
        {{ __('Lead Payment Policies') }}
    </a>
</li>
<li class="breadcrumb-item active">
    <i class="fas fa-info-circle me-1"></i>{{ __('Details') }} #{{ substr($policy->id, 0, 8) }}
</li>
@endsection

@section('content')
<div class="container-fluid px-0 px-md-3">
    
    <!-- Header Actions -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">
                <i class="fas fa-file-invoice-dollar me-2 text-primary"></i>{{ __('Payment Policy Request') }}
            </h4>
            <p class="text-muted mb-0">
                {{ __('Request ID:') }} <code>{{ $policy->id }}</code>
                <span class="mx-2">•</span>
                {{ __('Created:') }} {{ $policy->created_at->translatedFormat('d M Y H:i') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            @if($policy->isPendingReview() && auth()->guard('admin')->user()->can('accept_lead_payment_policy'))
            <a href="{{ route('accounting.lead-payment-policies.review', $policy->id) }}" 
               class="btn btn-primary">
                <i class="fas fa-check-circle me-1"></i>{{ __('Review & Take Action') }}
            </a>
            @endif
            <a href="{{ route('accounting.lead-payment-policies.index') }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>{{ __('Back to List') }}
            </a>
        </div>
    </div>

    <!-- Status Alert -->
    <div class="alert alert-{{ $policy->status_badge_class }} border-0 shadow-sm mb-4">
        <div class="d-flex align-items-center">
            <i class="{{ $policy->status_icon }} fa-2x me-3"></i>
            <div>
                <h5 class="fw-bold mb-1">{{ $policy->status_label }}</h5>
                <small>
                    @if($policy->reviewed_at)
                        {{ __('Reviewed by:') }} {{ $policy->reviewer?->name ?? 'N/A' }} 
                        {{ __('on') }} {{ $policy->reviewed_at->translatedFormat('d M Y H:i') }}
                    @else
                        {{ __('Waiting for accounting manager review') }}
                    @endif
                </small>
            </div>
            @if($policy->isPendingReview())
            <div class="ms-auto">
                <a href="{{ route('accounting.lead-payment-policies.review', $policy->id) }}" 
                   class="btn btn-sm btn-outline-dark">
                    <i class="fas fa-gavel me-1"></i>{{ __('Review Now') }}
                </a>
            </div>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Main Info -->
        <div class="col-lg-8">
            
            <!-- Lead Information Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-user me-2 text-primary"></i>{{ __('Lead Information') }}
                    </h6> 
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted">{{ __('Full Name') }}</label>
                            <p class="fw-bold mb-0">{{ $policy->lead->full_name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted">{{ __('Phone') }}</label>
                            <p class="mb-0">
                                @if($policy->lead->phone)
                                    <a href="tel:{{ $policy->lead->phone }}" class="text-decoration-none">
                                        {{ $policy->lead->phone }}
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted">{{ __('Email') }}</label>
                            <p class="mb-0">
                                @if($policy->lead->email)
                                    <a href="mailto:{{ $policy->lead->email }}" class="text-decoration-none">
                                        {{ $policy->lead->email }}
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted">{{ __('Current Status') }}</label>
                            <p class="mb-0">
                                <span class="badge bg-{{ $policy->lead->status == 'confirmed' ? 'success' : 'secondary' }}">
                                    {{ __($policy->lead->status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Academic Info -->
                    @if($policy->lead->university || $policy->lead->faculty || $policy->lead->academic_year)
                    <hr class="my-3">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-university me-2 text-primary"></i>{{ __('Academic Information') }}
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <small class="text-muted">{{ __('University') }}</small>
                            <p class="mb-0">{{ $policy->lead->university ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted">{{ __('Faculty') }}</small>
                            <p class="mb-0">{{ $policy->lead->faculty ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted">{{ __('Academic Year') }}</small>
                            <p class="mb-0">{{ $policy->lead->academic_year ? __($policy->lead->academic_year) : '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted">{{ __('Major') }}</small>
                            <p class="mb-0">{{ $policy->lead->major ?? '-' }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Payment Policy Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-file-contract me-2 text-primary"></i>{{ __('Selected Payment Policy') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted">{{ __('Policy Name') }}</label>
                            <p class="fw-bold mb-0">
                                {{ app()->getLocale() == 'ar' ? $policy->paymentPolicy->name_ar : $policy->paymentPolicy->name_en }}
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted">{{ __('Policy Type') }}</label>
                            <p class="mb-0">
                                @if($policy->paymentPolicy->policy_type === 'scholarship')
                                    <span class="badge bg-info">{{ __('Scholarship') }}</span>
                                @elseif($policy->paymentPolicy->policy_type === 'installment_plan')
                                    <span class="badge bg-warning text-dark">{{ __('Installment Plan') }}</span>
                                @else
                                    <span class="badge bg-success">{{ __('Full Payment') }}</span>
                                @endif
                            </p>
                        </div>
                        
                        @if($policy->paymentPolicy->policy_type === 'scholarship')
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted">{{ __('Discount Percent') }}</label>
                            <p class="fw-bold text-success mb-0">
                                {{ $policy->paymentPolicy->scholarship_percent }}%
                            </p>
                        </div>
                        @endif
                        
                        @if($policy->paymentPolicy->policy_type === 'installment_plan')
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted">{{ __('Number of Installments') }}</label>
                            <p class="mb-0">{{ $policy->paymentPolicy->number_of_installments }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted">{{ __('Initial Payment') }}</label>
                            <p class="mb-0">{{ $policy->paymentPolicy->initial_payment_percent }}%</p>
                        </div>
                        @endif
                    </div>
                    
                    @if($policy->paymentPolicy->description_en || $policy->paymentPolicy->description_ar)
                    <hr class="my-3">
                    <label class="small text-muted">{{ __('Description') }}</label>
                    <p class="mb-0">
                        {{ app()->getLocale() == 'ar' ? 
                            ($policy->paymentPolicy->description_ar ?? $policy->paymentPolicy->description_en) : 
                            ($policy->paymentPolicy->description_en ?? $policy->paymentPolicy->description_ar) 
                        }}
                    </p>
                    @endif
                </div>
            </div>

            <!-- Call Record Card -->
            @if($policy->callRecord)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-phone-alt me-2 text-primary"></i>{{ __('Associated Call Record') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <small class="text-muted">{{ __('Outcome') }}</small>
                            <p class="mb-0">
                                <span class="badge bg-{{ 
                                    $policy->callRecord->outcome === 'confirmed' ? 'success' : 
                                    ($policy->callRecord->outcome === 'interested' ? 'info' : 'secondary')
                                }}">
                                    {{ __($policy->callRecord->outcome) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-4 mb-2">
                            <small class="text-muted">{{ __('Duration') }}</small>
                            <p class="mb-0">
                                @if($policy->callRecord->duration_seconds)
                                    {{ gmdate('i:s', $policy->callRecord->duration_seconds) }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4 mb-2">
                            <small class="text-muted">{{ __('Call Date') }}</small>
                            <p class="mb-0">{{ $policy->callRecord->created_at->translatedFormat('d M Y H:i') }}</p>
                        </div>
                    </div>
                    
                    @if($policy->callRecord->notes)
                    <hr class="my-3">
                    <label class="small text-muted">{{ __('Call Notes') }}</label>
                    <p class="mb-0">{{ $policy->callRecord->notes }}</p>
                    @endif
                    
                    @if($policy->callRecord->key_points)
                    <label class="small text-muted mt-2">{{ __('Key Points') }}</label>
                    <p class="mb-0">{{ $policy->callRecord->key_points }}</p>
                    @endif
                    
                    @if($policy->callRecord->recording_url)
                    <hr class="my-3">
                    <label class="small text-muted">{{ __('Recording') }}</label>
                    <div>
                        <audio controls class="w-100">
                            <source src="{{ $policy->callRecord->recording_url }}" type="audio/mpeg">
                            {{ __('Your browser does not support the audio element.') }}
                        </audio>
                        <small class="text-muted d-block mt-1">
                            <a href="{{ $policy->callRecord->recording_url }}" target="_blank" download>
                                <i class="fas fa-download me-1"></i>{{ __('Download Recording') }}
                            </a>
                        </small>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Requirements & Notes Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-clipboard-list me-2 text-primary"></i>{{ __('Requirements & Notes') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="small text-muted">{{ __('Requires Documents') }}</label>
                            <p class="mb-0">
                                @if($policy->requirement_documents)
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-check me-1"></i>{{ __('Yes') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">{{ __('No') }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted">{{ __('Requires Interview') }}</label>
                            <p class="mb-0">
                                @if($policy->requirement_interview)
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-check me-1"></i>{{ __('Yes') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">{{ __('No') }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    @if($policy->policy_followup_date)
                    <div class="mb-3">
                        <label class="small text-muted">{{ __('Follow-up Date') }}</label>
                        <p class="mb-0 fw-bold {{ $policy->policy_followup_date->isPast() && !$policy->isApproved() ? 'text-danger' : '' }}">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ $policy->policy_followup_date->translatedFormat('d M Y H:i') }}
                            @if($policy->policy_followup_date->isPast() && !$policy->isApproved())
                                <span class="badge bg-danger ms-2">{{ __('Overdue') }}</span>
                            @endif
                        </p>
                    </div>
                    @endif
                    
                    @if($policy->policy_notes)
                    <label class="small text-muted">{{ __('Policy Notes') }}</label>
                    <div class="bg-light rounded p-3">
                        <p class="mb-0">{{ nl2br(e($policy->policy_notes)) }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Agent Information Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-user-tie me-2 text-primary"></i>{{ __('Submitted By') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-md bg-primary rounded-circle text-white fw-bold me-3"
                             style="width: 48px; height: 48px;">
                            {{ strtoupper(substr($policy->agent->name ?? $policy->agent->email ?? '?', 0, 1)) }}
                        </div>
                        <div>
                            <p class="fw-bold mb-1">{{ $policy->agent->name ?? $policy->agent->email ?? 'N/A' }}</p>
                            <small class="text-muted">
                                <i class="fas fa-envelope me-1"></i>{{ $policy->agent->email ?? 'N/A' }}
                                @if($policy->agent->phone)
                                <span class="mx-2">•</span>
                                <i class="fas fa-phone me-1"></i>{{ $policy->agent->phone }}
                                @endif
                            </small>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Actions & History -->
        <div class="col-lg-4">
            
            <!-- Quick Actions Card -->
            @if($policy->isPendingReview() && auth()->guard('admin')->user()->can('accept_lead_payment_policy'))
            <div class="card border-0 shadow-sm mb-4 bg-primary bg-opacity-10">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-bolt me-2 text-primary"></i>{{ __('Quick Actions') }}
                    </h6>
                    <div class="d-grid gap-2">
                        <form action="{{ route('accounting.lead-payment-policies.review.submit', $policy->id) }}" 
                              method="POST" id="quickApproveForm">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="btn btn-success" 
                                    onclick="return confirm('{{ __('Are you sure you want to approve this payment policy?') }}')">
                                <i class="fas fa-check-circle me-1"></i>{{ __('Approve Policy') }}
                            </button>
                        </form>
                        
                        <button type="button" class="btn btn-outline-danger" 
                                data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="fas fa-times-circle me-1"></i>{{ __('Reject Policy') }}
                        </button>
                        
                        <button type="button" class="btn btn-outline-warning" 
                                onclick="requestAdditional('documents')">
                            <i class="fas fa-file-alt me-1"></i>{{ __('Request Documents') }}
                        </button>
                        
                        <button type="button" class="btn btn-outline-info" 
                                onclick="requestAdditional('interview')">
                            <i class="fas fa-microphone me-1"></i>{{ __('Request Interview') }}
                        </button>
                    </div>
                </div>
            </div>
            @endif

            <!-- Policy History Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-history me-2 text-primary"></i>{{ __('Policy History') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <small class="text-muted">{{ $policy->created_at->translatedFormat('d M Y H:i') }}</small>
                                <p class="mb-0 fw-bold">{{ __('Policy Submitted') }}</p>
                                <small class="text-muted">
                                    {{ __('By:') }} {{ $policy->agent->name ?? 'Sales Agent' }}
                                </small>
                            </div>
                        </div>
                        
                        @if($policy->reviewed_at)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-{{ $policy->isApproved() ? 'success' : 'danger' }}"></div>
                            <div class="timeline-content">
                                <small class="text-muted">{{ $policy->reviewed_at->translatedFormat('d M Y H:i') }}</small>
                                <p class="mb-0 fw-bold">
                                    {{ $policy->isApproved() ? __('Policy Approved') : __('Policy Rejected') }}
                                </p>
                                <small class="text-muted">
                                    {{ __('By:') }} {{ $policy->reviewer?->name ?? 'Accounting Manager' }}
                                </small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Other Policies for Same Lead -->
            @if($otherPolicies && $otherPolicies->count() > 0)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-exchange-alt me-2 text-primary"></i>{{ __('Other Policies for This Lead') }}
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($otherPolicies as $other)
                        <a href="{{ route('accounting.lead-payment-policies.show', $other->id) }}" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <small class="fw-bold">{{ $other->paymentPolicy->name ?? 'N/A' }}</small>
                                <br>
                                <small class="text-muted">{{ $other->created_at->translatedFormat('d M Y') }}</small>
                            </div>
                            <span class="badge {{ $other->status_badge_class }}">
                                {{ $other->status_label }}
                            </span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Lead Stats Card -->
            @if(isset($leadStats))
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-chart-bar me-2 text-primary"></i>{{ __('Lead Statistics') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <h5 class="fw-bold text-primary">{{ $leadStats['total_calls'] ?? 0 }}</h5>
                            <small class="text-muted">{{ __('Total Calls') }}</small>
                        </div>
                        <div class="col-6 mb-3">
                            <h5 class="fw-bold text-success">{{ $leadStats['confirmed_calls'] ?? 0 }}</h5>
                            <small class="text-muted">{{ __('Confirmed') }}</small>
                        </div>
                        <div class="col-12">
                            <small class="text-muted">
                                {{ __('Last Call:') }}<br>
                                {{ $leadStats['last_call_date']?->translatedFormat('d M Y') ?? 'N/A' }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger bg-opacity-10 border-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ __('Confirm Rejection') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('accounting.lead-payment-policies.review.submit', $policy->id) }}" 
                  method="POST" id="rejectForm">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="reject">
                <div class="modal-body">
                    <p>{{ __('Are you sure you want to reject this payment policy for') }} 
                       <strong>{{ $policy->lead->full_name ?? 'N/A' }}</strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Reason for Rejection') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="rejection_reason" rows="3" required maxlength="1000"
                                  placeholder="{{ __('Explain why this policy was rejected...') }}"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Additional Notes') }}</label>
                        <textarea class="form-control" name="review_notes" rows="2" maxlength="2000"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-1"></i>{{ __('Confirm Rejection') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Request Additional Modal -->
<div class="modal fade" id="requestAdditionalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning bg-opacity-10 border-0">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-clipboard-list me-2"></i><span id="requestModalTitle"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('accounting.lead-payment-policies.review.submit', $policy->id) }}" 
                  method="POST" id="requestAdditionalForm">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" id="requestAction">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" id="requestLabel"></label>
                        <textarea class="form-control" name="review_notes" rows="4" required maxlength="2000"
                                  placeholder="{{ __('Describe what additional information is needed...') }}"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Follow-up Date') }} <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" name="followup_date" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-paper-plane me-1"></i>{{ __('Send Request') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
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
        background: #dee2e6;
    }
    .timeline-item {
        position: relative;
    }
    .timeline-marker {
        position: absolute;
        left: -24px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 3px solid #fff;
        top: 4px;
    }
    .timeline-content {
        padding-left: 10px;
    }
    .avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endpush

@push('scripts')
<script>
// ===== Request Additional Documents/Interview =====
function requestAdditional(type) {
    const modal = new bootstrap.Modal(document.getElementById('requestAdditionalModal'));
    const title = document.getElementById('requestModalTitle');
    const label = document.getElementById('requestLabel');
    const action = document.getElementById('requestAction');
    
    if (type === 'documents') {
        title.textContent = '{{ __("Request Additional Documents") }}';
        label.textContent = '{{ __("Describe the documents needed from the sales agent:") }}';
        action.value = 'require_documents';
    } else if (type === 'interview') {
        title.textContent = '{{ __("Request Interview") }}';
        label.textContent = '{{ __("Describe the interview requirements:") }}';
        action.value = 'require_interview';
    }
    
    // Set default followup date to tomorrow
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const formatted = tomorrow.toISOString().slice(0, 16);
    document.querySelector('#requestAdditionalForm input[name="followup_date"]').value = formatted;
    
    modal.show();
}

// ===== Form Validation for Reject =====
document.getElementById('rejectForm')?.addEventListener('submit', function(e) {
    const reason = this.querySelector('textarea[name="rejection_reason"]').value.trim();
    if (!reason) {
        e.preventDefault();
        alert('{{ __("Please provide a reason for rejection.") }}');
    }
});

// ===== Form Validation for Request Additional =====
document.getElementById('requestAdditionalForm')?.addEventListener('submit', function(e) {
    const notes = this.querySelector('textarea[name="review_notes"]').value.trim();
    if (!notes) {
        e.preventDefault();
        alert('{{ __("Please describe what is needed.") }}');
    }
});

// ===== Tooltip Initialization =====
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush