@extends('layouts.Dashboard')

@section('title', __('Review Payment Policy') . ' - #' . substr($policy->id, 0, 8))
@section('page-header', __('Review Payment Policy'))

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
    <i class="fas fa-clipboard-check me-1"></i>{{ __('Review') }} #{{ substr($policy->id, 0, 8) }}
</li>
@endsection

@section('content')
<div class="container-fluid px-0 px-md-3">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">
                <i class="fas fa-clipboard-check me-2 text-primary"></i>{{ __('Review Payment Policy') }}
            </h4>
            <p class="text-muted mb-0">
                {{ __('Lead:') }} <strong>{{ $policy->lead->full_name ?? 'N/A' }}</strong>
                <span class="mx-2">•</span>
                {{ __('Policy:') }} <strong>{{ $policy->paymentPolicy->name ?? 'N/A' }}</strong>
            </p>
        </div>
        <a href="{{ route('accounting.lead-payment-policies.show', $policy->id) }}" 
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>{{ __('Back to Details') }}
        </a>
    </div>

    <!-- Policy Status Alert -->
    <div class="alert alert-{{ $policy->status_badge_class }} border-0 shadow-sm mb-4">
        <div class="d-flex align-items-center">
            <i class="{{ $policy->status_icon }} fa-2x me-3"></i>
            <div>
                <h5 class="fw-bold mb-1">{{ $policy->status_label }}</h5>
                <small>
                    {{ __('Submitted by:') }} {{ $policy->agent->name ?? $policy->agent->email ?? 'N/A' }}
                    {{ __('on') }} {{ $policy->created_at->translatedFormat('d M Y H:i') }}
                </small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Review Form -->
        <div class="col-lg-8">
            
            <!-- Review Action Form -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary bg-opacity-10 border-0">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-gavel me-2 text-primary"></i>{{ __('Review Actions') }}
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('accounting.lead-payment-policies.review.submit', $policy->id) }}" 
                          method="POST" id="reviewForm">
                        @csrf
                        @method('PATCH')
                        
                        <!-- Action Selection -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">{{ __('Select Action') }} <span class="text-danger">*</span></label>
                            <div class="row g-3">
                                <!-- Approve -->
                                <div class="col-md-4">
                                    <input type="radio" class="btn-check" name="action" id="actionApprove" value="approve" checked>
                                    <label class="btn btn-outline-success w-100 py-3" for="actionApprove">
                                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                                        <div class="fw-bold">{{ __('Approve') }}</div>
                                        <small class="text-muted">{{ __('Allow enrollment') }}</small>
                                    </label>
                                </div>
                                
                                <!-- Reject -->
                                <div class="col-md-4">
                                    <input type="radio" class="btn-check" name="action" id="actionReject" value="reject">
                                    <label class="btn btn-outline-danger w-100 py-3" for="actionReject">
                                        <i class="fas fa-times-circle fa-2x mb-2"></i>
                                        <div class="fw-bold">{{ __('Reject') }}</div>
                                        <small class="text-muted">{{ __('Decline request') }}</small>
                                    </label>
                                </div>
                                
                                <!-- Require Documents -->
                                <div class="col-md-4">
                                    <input type="radio" class="btn-check" name="action" id="actionDocuments" value="require_documents">
                                    <label class="btn btn-outline-warning w-100 py-3" for="actionDocuments">
                                        <i class="fas fa-file-alt fa-2x mb-2"></i>
                                        <div class="fw-bold">{{ __('Request Documents') }}</div>
                                        <small class="text-muted">{{ __('Need more docs') }}</small>
                                    </label>
                                </div>
                                
                                <!-- Require Interview -->
                                <div class="col-md-4">
                                    <input type="radio" class="btn-check" name="action" id="actionInterview" value="require_interview">
                                    <label class="btn btn-outline-info w-100 py-3" for="actionInterview">
                                        <i class="fas fa-microphone fa-2x mb-2"></i>
                                        <div class="fw-bold">{{ __('Request Interview') }}</div>
                                        <small class="text-muted">{{ __('Schedule meeting') }}</small>
                                    </label>
                                </div>
                                
                                <!-- Requirements Met -->
                                <div class="col-md-4">
                                    <input type="radio" class="btn-check" name="action" id="actionMet" value="mark_requirements_met">
                                    <label class="btn btn-outline-success w-100 py-3" for="actionMet">
                                        <i class="fas fa-check-double fa-2x mb-2"></i>
                                        <div class="fw-bold">{{ __('Requirements Met') }}</div>
                                        <small class="text-muted">{{ __('All conditions satisfied') }}</small>
                                    </label>
                                </div>
                                
                                <!-- Requirements Not Met -->
                                <div class="col-md-4">
                                    <input type="radio" class="btn-check" name="action" id="actionNotMet" value="mark_requirements_not_met">
                                    <label class="btn btn-outline-secondary w-100 py-3" for="actionNotMet">
                                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                                        <div class="fw-bold">{{ __('Requirements Not Met') }}</div>
                                        <small class="text-muted">{{ __('Conditions failed') }}</small>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Rejection Reason Field -->
                        <div id="rejectReasonField" style="display: none;">
                            <div class="mb-3">
                                <label class="form-label fw-bold">{{ __('Reason for Rejection') }} <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('rejection_reason') is-invalid @enderror" 
                                          name="rejection_reason" 
                                          rows="4" 
                                          maxlength="1000"
                                          placeholder="{{ __('Explain why this payment policy was rejected. The sales agent will see this.') }}">
                                </textarea>
                                @error('rejection_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">{{ __('Max 1000 characters') }}</small>
                            </div>
                        </div>

                        <!-- Follow-up Date Field -->
                        <div id="followupDateField" style="display: none;">
                            <div class="mb-3">
                                <label class="form-label fw-bold">{{ __('Follow-up Date') }} <span class="text-danger">*</span></label>
                                <input type="datetime-local" 
                                       class="form-control @error('followup_date') is-invalid @enderror" 
                                       name="followup_date" 
                                       id="followup_date"
                                       min="{{ now()->addDay()->format('Y-m-d\TH:i') }}">
                                @error('followup_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">{{ __('When should the agent follow up?') }}</small>
                            </div>
                        </div>

                        <!-- Review Notes -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">{{ __('Review Notes') }}</label>
                            <textarea class="form-control @error('review_notes') is-invalid @enderror" 
                                      name="review_notes" 
                                      rows="4" 
                                      maxlength="2000"
                                      placeholder="{{ __('Add internal notes about this review (optional).') }}">
                            </textarea>
                            @error('review_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">{{ __('Max 2000 characters. These notes are for internal use.') }}</small>
                        </div>

                        <!-- Override Warning (if policy already approved) -->
                        @if($policy->isApproved())
                        <div class="mb-4">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>{{ __('Warning:') }}</strong> {{ __('This policy has already been approved.') }}
                                <br>
                                <small>{{ __('Changing it will override the previous approval and notify the sales agent.') }}</small>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="override_policy" id="override_policy" value="1">
                                <label class="form-check-label" for="override_policy">
                                    {{ __('I understand and want to override the previous approval') }}
                                </label>
                            </div>
                        </div>
                        @endif

                        <!-- Summary Box -->
                        <div class="card bg-light border-0 mb-4">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">{{ __('Review Summary') }}</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <small class="text-muted">{{ __('Lead') }}</small>
                                        <p class="mb-0 fw-bold">{{ $policy->lead->full_name ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <small class="text-muted">{{ __('Policy') }}</small>
                                        <p class="mb-0 fw-bold">{{ $policy->paymentPolicy->name ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <small class="text-muted">{{ __('Type') }}</small>
                                        <p class="mb-0">
                                            @if($policy->paymentPolicy->policy_type === 'scholarship')
                                                <span class="badge bg-info">{{ __('Scholarship') }}</span>
                                            @elseif($policy->paymentPolicy->policy_type === 'installment_plan')
                                                <span class="badge bg-warning text-dark">{{ __('Installment') }}</span>
                                            @else
                                                <span class="badge bg-success">{{ __('Full Payment') }}</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <small class="text-muted">{{ __('Submitted By') }}</small>
                                        <p class="mb-0">{{ $policy->agent->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>{{ __('Submit Review') }}
                            </button>
                            <a href="{{ route('accounting.lead-payment-policies.show', $policy->id) }}" 
                               class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-times me-2"></i>{{ __('Cancel') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        <!-- Right Column: Reference Information -->
        <div class="col-lg-4">
            
            <!-- Lead Quick Info -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-user me-2 text-primary"></i>{{ __('Lead Information') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar avatar-lg bg-primary rounded-circle text-white fw-bold mb-2"
                             style="width: 64px; height: 64px; font-size: 1.5rem; margin: 0 auto;">
                            {{ strtoupper(substr($policy->lead->full_name ?? '?', 0, 1)) }}
                        </div>
                    </div>
                    <hr>
                    <div class="mb-2">
                        <small class="text-muted">{{ __('Phone') }}</small>
                        <p class="mb-0">{{ $policy->lead->phone ?? 'N/A' }}</p>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">{{ __('Email') }}</small>
                        <p class="mb-0">{{ $policy->lead->email ?? 'N/A' }}</p>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">{{ __('Status') }}</small>
                        <p class="mb-0">
                            <span class="badge bg-{{ $policy->lead->status == 'confirmed' ? 'success' : 'secondary' }}">
                                {{ __($policy->lead->status) }}
                            </span>
                        </p>
                    </div>
                    @if($policy->lead->preferredInstance)
                    <hr>
                    <div class="mb-2">
                        <small class="text-muted">{{ __('Preferred Course') }}</small>
                        <p class="mb-0 fw-bold">
                            {{ app()->getLocale() == 'ar' ? 
                                $policy->lead->preferredInstance->course->title_ar : 
                                $policy->lead->preferredInstance->course->title_en 
                            }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Policy Details -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-file-contract me-2 text-primary"></i>{{ __('Policy Details') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">{{ __('Policy Name') }}</small>
                        <p class="mb-0 fw-bold">
                            {{ app()->getLocale() == 'ar' ? 
                                $policy->paymentPolicy->name_ar : 
                                $policy->paymentPolicy->name_en 
                            }}
                        </p>
                    </div>
                    
                    @if($policy->paymentPolicy->policy_type === 'scholarship' && $policy->paymentPolicy->scholarship_percent)
                    <div class="mb-3">
                        <small class="text-muted">{{ __('Discount') }}</small>
                        <p class="mb-0 fw-bold text-success">
                            {{ $policy->paymentPolicy->scholarship_percent }}%
                        </p>
                    </div>
                    @endif
                    
                    @if($policy->paymentPolicy->policy_type === 'installment_plan')
                    <div class="mb-3">
                        <small class="text-muted">{{ __('Installments') }}</small>
                        <p class="mb-0 fw-bold">
                            {{ $policy->paymentPolicy->number_of_installments }} {{ __('payments') }}
                        </p>
                    </div>
                    @endif
                    
                    <hr>
                    <div class="mb-2">
                        <small class="text-muted">{{ __('Requires Documents') }}</small>
                        <p class="mb-0">
                            @if($policy->requirement_documents)
                                <span class="badge bg-warning text-dark">{{ __('Yes') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('No') }}</span>
                            @endif
                        </p>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">{{ __('Requires Interview') }}</small>
                        <p class="mb-0">
                            @if($policy->requirement_interview)
                                <span class="badge bg-warning text-dark">{{ __('Yes') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('No') }}</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Call Record Info -->
            @if($policy->callRecord)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-phone-alt me-2 text-primary"></i>{{ __('Call Record') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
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
                    <div class="mb-2">
                        <small class="text-muted">{{ __('Duration') }}</small>
                        <p class="mb-0">
                            @if($policy->callRecord->duration_seconds)
                                {{ gmdate('i:s', $policy->callRecord->duration_seconds) }}
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">{{ __('Call Date') }}</small>
                        <p class="mb-0">{{ $policy->callRecord->created_at->translatedFormat('d M Y H:i') }}</p>
                    </div>
                    @if($policy->callRecord->notes)
                    <hr>
                    <small class="text-muted">{{ __('Notes') }}</small>
                    <p class="mb-0 small">{{ Str::limit($policy->callRecord->notes, 100) }}</p>
                    @endif
                </div>
            </div>
            @endif

            <!-- Guidelines Card -->
            <div class="card border-0 shadow-sm bg-info bg-opacity-10">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-lightbulb me-2 text-info"></i>{{ __('Review Guidelines') }}
                    </h6>
                    <ul class="small mb-0">
                        <li class="mb-2">
                            <strong>{{ __('Approve') }}:</strong> {{ __('Only if all requirements are met and policy is valid.') }}
                        </li>
                        <li class="mb-2">
                            <strong>{{ __('Reject') }}:</strong> {{ __('If policy violates rules or lead is ineligible.') }}
                        </li>
                        <li class="mb-2">
                            <strong>{{ __('Request Documents') }}:</strong> {{ __('If more proof is needed before decision.') }}
                        </li>
                        <li class="mb-2">
                            <strong>{{ __('Request Interview') }}:</strong> {{ __('If personal verification is required.') }}
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ===== Toggle Fields Based on Action =====
document.querySelectorAll('input[name="action"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const rejectField = document.getElementById('rejectReasonField');
        const followupField = document.getElementById('followupDateField');
        const rejectReason = rejectField.querySelector('textarea');
        const followupDate = followupField.querySelector('input');
        
        // Hide all fields first
        rejectField.style.display = 'none';
        followupField.style.display = 'none';
        rejectReason.required = false;
        followupDate.required = false;
        
        // Show relevant fields based on action
        if (this.value === 'reject') {
            rejectField.style.display = 'block';
            rejectReason.required = true;
        } else if (['require_documents', 'require_interview'].includes(this.value)) {
            followupField.style.display = 'block';
            followupDate.required = true;
        }
    });
});

// ===== Form Validation =====
document.getElementById('reviewForm').addEventListener('submit', function(e) {
    const action = document.querySelector('input[name="action"]:checked');
    
    if (!action) {
        e.preventDefault();
        alert('{{ __("Please select a review action.") }}');
        return false;
    }
    
    // Check override checkbox if policy already approved
    @if($policy->isApproved())
    const overrideCheckbox = document.getElementById('override_policy');
    if (!overrideCheckbox.checked) {
        e.preventDefault();
        alert('{{ __("You must confirm that you want to override the previous approval.") }}');
        return false;
    }
    @endif
    
    // Confirm for reject action
    if (action.value === 'reject') {
        const reason = document.querySelector('textarea[name="rejection_reason"]').value.trim();
        if (!reason) {
            e.preventDefault();
            alert('{{ __("Please provide a reason for rejection.") }}');
            return false;
        }
        
        if (!confirm('{{ __("Are you sure you want to reject this payment policy? This action will notify the sales agent.") }}')) {
            e.preventDefault();
            return false;
        }
    }
    
    // Confirm for approve action
    if (action.value === 'approve') {
        if (!confirm('{{ __("Are you sure you want to approve this payment policy? The lead will be able to proceed with enrollment.") }}')) {
            e.preventDefault();
            return false;
        }
    }
});

// ===== Set Minimum Follow-up Date to Tomorrow =====
const followupInput = document.getElementById('followup_date');
if (followupInput) {
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const formatted = tomorrow.toISOString().slice(0, 16);
    followupInput.min = formatted;
}

// ===== Auto-save Notes to LocalStorage =====
const notesTextarea = document.querySelector('textarea[name="review_notes"]');
if (notesTextarea) {
    // Load saved notes
    const savedNotes = localStorage.getItem('review_notes_{{ $policy->id }}');
    if (savedNotes) {
        notesTextarea.value = savedNotes;
    }
    
    // Save on input
    notesTextarea.addEventListener('input', function() {
        localStorage.setItem('review_notes_{{ $policy->id }}', this.value);
    });
    
    // Clear on successful submit
    document.getElementById('reviewForm').addEventListener('submit', function() {
        localStorage.removeItem('review_notes_{{ $policy->id }}');
    });
}

// ===== Tooltip Initialization =====
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush

@push('styles')
<style>
    .btn-check:checked + .btn-outline-success {
        background-color: #198754;
        color: white;
        border-color: #198754;
    }
    .btn-check:checked + .btn-outline-danger {
        background-color: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    .btn-check:checked + .btn-outline-warning {
        background-color: #ffc107;
        color: #000;
        border-color: #ffc107;
    }
    .btn-check:checked + .btn-outline-info {
        background-color: #0dcaf0;
        color: #000;
        border-color: #0dcaf0;
    }
    .btn-check:checked + .btn-outline-secondary {
        background-color: #6c757d;
        color: white;
        border-color: #6c757d;
    }
    .avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endpush