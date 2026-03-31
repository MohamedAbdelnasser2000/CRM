@extends('layouts.Dashboard')

@section('title', __('Lead Payment Policies'))
@section('page-header', __('Lead Payment Policies'))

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
<li class="breadcrumb-item active">
    <i class="fas fa-file-invoice-dollar me-1"></i>{{ __('Lead Payment Policies') }}
</li>
@endsection

@section('content')
<div class="container-fluid px-0 px-md-3">
    
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">
                <i class="fas fa-file-invoice-dollar me-2 text-primary"></i>{{ __('Lead Payment Policies') }}
            </h4>
            <p class="text-muted mb-0">{{ __('Review and manage payment policy requests from sales agents') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('accounting.lead-payment-policies.export', request()->query()) }}" 
               class="btn btn-outline-success"
               title="{{ __('Export to CSV') }}">
                <i class="fas fa-file-csv me-1"></i>{{ __('Export') }}
            </a>
            <button class="btn btn-outline-secondary" onclick="window.location.reload()">
                <i class="fas fa-redo me-1"></i>{{ __('Refresh') }}
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-3">
                    <div class="display-6 fw-bold text-primary mb-1">{{ $stats['total'] ?? 0 }}</div>
                    <small class="text-muted">{{ __('Total') }}</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100 bg-info bg-opacity-10">
                <div class="card-body text-center py-3">
                    <div class="display-6 fw-bold text-info mb-1">{{ $stats['pending'] ?? 0 }}</div>
                    <small class="text-muted">{{ __('Pending Review') }}</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100 bg-success bg-opacity-10">
                <div class="card-body text-center py-3">
                    <div class="display-6 fw-bold text-success mb-1">{{ $stats['approved'] ?? 0 }}</div>
                    <small class="text-muted">{{ __('Approved') }}</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100 bg-danger bg-opacity-10">
                <div class="card-body text-center py-3">
                    <div class="display-6 fw-bold text-danger mb-1">{{ $stats['rejected'] ?? 0 }}</div>
                    <small class="text-muted">{{ __('Rejected') }}</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100 bg-warning bg-opacity-10">
                <div class="card-body text-center py-3">
                    <div class="display-6 fw-bold text-warning mb-1">{{ $stats['requires_followup'] ?? 0 }}</div>
                    <small class="text-muted">{{ __('Needs Follow-up') }}</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-3">
                    <div class="display-6 fw-bold mb-1">
                        @php
                            $totalReviewed = ($stats['approved'] ?? 0) + ($stats['rejected'] ?? 0);
                            $approvalRate = $totalReviewed > 0 ? round((($stats['approved'] ?? 0) / $totalReviewed) * 100, 1) : 0;
                        @endphp
                        {{ $approvalRate }}%
                    </div>
                    <small class="text-muted">{{ __('Approval Rate') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-filter me-2 text-primary"></i>{{ __('Filters') }}
            </h6>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="resetFilters()">
                <i class="fas fa-eraser me-1"></i>{{ __('Reset') }}
            </button>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('accounting.lead-payment-policies.index') }}" id="filterForm">
                <div class="row g-3">
                    <!-- Search -->
                    <div class="col-md-3">
                        <label class="form-label small text-muted">{{ __('Search') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-search"></i></span>
                            <input type="text" name="search" class="form-control" 
                                   value="{{ request('search') }}" 
                                   placeholder="{{ __('Name, Email, Phone') }}">
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-md-2">
                        <label class="form-label small text-muted">{{ __('Status') }}</label>
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('All Statuses') }}</option>
                            <option value="pending_admin_review" {{ request('status') == 'pending_admin_review' ? 'selected' : '' }}>
                                {{ __('Pending Review') }}
                            </option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                {{ __('Approved') }}
                            </option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                {{ __('Rejected') }}
                            </option>
                            <option value="requirements_met" {{ request('status') == 'requirements_met' ? 'selected' : '' }}>
                                {{ __('Requirements Met') }}
                            </option>
                            <option value="requirements_not_met" {{ request('status') == 'requirements_not_met' ? 'selected' : '' }}>
                                {{ __('Requirements Not Met') }}
                            </option>
                        </select>
                    </div>

                    <!-- Policy Type Filter -->
                    <div class="col-md-2">
                        <label class="form-label small text-muted">{{ __('Policy Type') }}</label>
                        <select name="policy_type" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('All Types') }}</option>
                            <option value="full_payment" {{ request('policy_type') == 'full_payment' ? 'selected' : '' }}>
                                {{ __('Full Payment') }}
                            </option>
                            <option value="installment_plan" {{ request('policy_type') == 'installment_plan' ? 'selected' : '' }}>
                                {{ __('Installment') }}
                            </option>
                            <option value="scholarship" {{ request('policy_type') == 'scholarship' ? 'selected' : '' }}>
                                {{ __('Scholarship') }}
                            </option>
                        </select>
                    </div>

                    <!-- Agent Filter -->
                    <div class="col-md-2">
                        <label class="form-label small text-muted">{{ __('Sales Agent') }}</label>
                        <select name="agent_id" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('All Agents') }}</option>
                            @foreach($agents ?? [] as $agent)
                            <option value="{{ $agent->uuid }}" {{ request('agent_id') == $agent->uuid ? 'selected' : '' }}>
                                {{ $agent->name ?? $agent->email }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date Range -->
                    <div class="col-md-3">
                        <label class="form-label small text-muted">{{ __('Date Range') }}</label>
                        <div class="input-group">
                            <input type="date" name="start_date" class="form-control form-control-sm" 
                                   value="{{ request('start_date') }}" title="{{ __('Start Date') }}">
                            <span class="input-group-text bg-light">-</span>
                            <input type="date" name="end_date" class="form-control form-control-sm" 
                                   value="{{ request('end_date') }}" title="{{ __('End Date') }}">
                        </div>
                    </div>

                    <!-- Requires Follow-up Checkbox -->
                    <div class="col-md-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="requires_followup" 
                                   id="requires_followup" value="1" 
                                   {{ request('requires_followup') ? 'checked' : '' }}
                                   onchange="this.form.submit()">
                            <label class="form-check-label small text-muted" for="requires_followup">
                                <i class="fas fa-clock me-1"></i>{{ __('Show only policies requiring follow-up') }}
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Policies Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-list me-2 text-primary"></i>{{ __('Payment Policy Requests') }}
            </h6>
            <span class="badge bg-secondary">{{ $policies->total() }} {{ __('records') }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">{{ __('Lead') }}</th>
                        <th>{{ __('Policy') }}</th>
                        <th>{{ __('Agent') }}</th>
                        <th>{{ __('Outcome') }}</th>
                        <th>{{ __('Requirements') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Follow-up') }}</th>
                        <th>{{ __('Created') }}</th>
                        <th class="text-end pe-4">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($policies as $policy)
                    <tr class="{{ $policy->isPendingReview() ? 'table-warning' : '' }}">
                        <!-- Lead Info -->
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-sm bg-primary rounded-circle text-white fw-bold me-2"
                                     style="width: 32px; height: 32px; font-size: 0.8rem;">
                                    {{ strtoupper(substr($policy->lead->full_name ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $policy->lead->full_name ?? 'N/A' }}</div>
                                    <small class="text-muted">
                                        {{ $policy->lead->phone ?? $policy->lead->email ?? 'N/A' }}
                                    </small>
                                </div>
                            </div>
                        </td>

                        <!-- Policy Info -->
                        <td>
                            <div>
                                <div class="fw-bold">{{ $policy->paymentPolicy->name ?? 'N/A' }}</div>
                                <small class="text-muted">
                                    @if($policy->paymentPolicy)
                                        @if($policy->paymentPolicy->policy_type === 'scholarship')
                                            <span class="badge bg-info">{{ __('Scholarship') }} 
                                                @if($policy->paymentPolicy->scholarship_percent)
                                                    (-{{ $policy->paymentPolicy->scholarship_percent }}%)
                                                @endif
                                            </span>
                                        @elseif($policy->paymentPolicy->policy_type === 'installment_plan')
                                            <span class="badge bg-warning text-dark">{{ __('Installment') }}</span>
                                        @else
                                            <span class="badge bg-success">{{ __('Full Payment') }}</span>
                                        @endif
                                    @endif
                                </small>
                            </div>
                        </td>

                        <!-- Agent -->
                        <td>
                            <small>{{ $policy->agent->name ?? $policy->agent->email ?? 'N/A' }}</small>
                        </td>

                        <!-- Outcome -->
                        <td>
                            <span class="badge bg-{{ 
                                $policy->outcome === 'confirmed' ? 'success' : 
                                ($policy->outcome === 'interested' ? 'info' : 
                                ($policy->outcome === 'rejected' ? 'danger' : 'secondary'))
                            }}">
                                {{ __($policy->outcome) }}
                            </span>
                        </td>

                        <!-- Requirements -->
                        <td>
                            <small>
                                @if($policy->requirement_documents)
                                    <i class="fas fa-file-alt text-primary me-1" title="{{ __('Documents Required') }}"></i>
                                @endif
                                @if($policy->requirement_interview)
                                    <i class="fas fa-microphone text-info me-1" title="{{ __('Interview Required') }}"></i>
                                @endif
                                @if(!$policy->requirement_documents && !$policy->requirement_interview)
                                    <span class="text-muted">{{ __('None') }}</span>
                                @endif
                            </small>
                        </td>

                        <!-- Status -->
                        <td>
                            <span class="badge {{ $policy->status_badge_class }}">
                                <i class="{{ $policy->status_icon }} me-1"></i>
                                {{ $policy->status_label }}
                            </span>
                        </td>

                        <!-- Follow-up Date -->
                        <td>
                            @if($policy->policy_followup_date)
                                <small class="{{ $policy->policy_followup_date->isPast() && !$policy->isApproved() ? 'text-danger fw-bold' : 'text-muted' }}">
                                    {{ $policy->policy_followup_date->translatedFormat('d M Y') }}
                                    @if($policy->policy_followup_date->isToday() && !$policy->isApproved())
                                        <br><span class="badge bg-danger badge-sm">{{ __('Today') }}</span>
                                    @endif
                                </small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <!-- Created At -->
                        <td>
                            <small class="text-muted">
                                {{ $policy->created_at->translatedFormat('d M Y') }}<br>
                                {{ $policy->created_at->format('H:i') }}
                            </small>
                        </td>

                        <!-- Actions -->
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('accounting.lead-payment-policies.show', $policy->id) }}" 
                                   class="btn btn-outline-primary" 
                                   title="{{ __('View Details') }}">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                @if($policy->isPendingReview())
                                <a href="{{ route('accounting.lead-payment-policies.review', $policy->id) }}" 
                                   class="btn btn-outline-success" 
                                   title="{{ __('Review & Approve') }}">
                                    <i class="fas fa-check"></i>
                                </a>
                                @endif
                                
                                @if(!$policy->isApproved())
                                <button type="button" class="btn btn-outline-danger" 
                                        onclick="confirmReject('{{ $policy->id }}', '{{ $policy->lead->full_name ?? '' }}')"
                                        title="{{ __('Reject') }}">
                                    <i class="fas fa-times"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">{{ __('No payment policy requests found') }}</p>
                            <small class="text-muted">{{ __('Try adjusting your filters') }}</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($policies->hasPages())
        <div class="card-footer bg-transparent">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    {{ __('Showing') }} 
                    <strong>{{ $policies->firstItem() ?? 0 }}-{{ $policies->lastItem() ?? 0 }}</strong> 
                    {{ __('of') }} 
                    <strong>{{ $policies->total() }}</strong> 
                    {{ __('results') }}
                </small>
                {{ $policies->withQueryString()->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Quick Review Modal -->
<div class="modal fade" id="quickReviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary bg-opacity-10 border-0">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-clipboard-check me-2"></i>{{ __('Quick Review') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="quickReviewForm" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <input type="hidden" name="policy_id" id="reviewPolicyId">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('Action') }}</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="action" id="actionApprove" value="approve" checked>
                            <label class="btn btn-outline-success" for="actionApprove">
                                <i class="fas fa-check me-1"></i>{{ __('Approve') }}
                            </label>
                            
                            <input type="radio" class="btn-check" name="action" id="actionReject" value="reject">
                            <label class="btn btn-outline-danger" for="actionReject">
                                <i class="fas fa-times me-1"></i>{{ __('Reject') }}
                            </label>
                            
                            <input type="radio" class="btn-check" name="action" id="actionDocuments" value="require_documents">
                            <label class="btn btn-outline-warning" for="actionDocuments">
                                <i class="fas fa-file-alt me-1"></i>{{ __('Request Documents') }}
                            </label>
                            
                            <input type="radio" class="btn-check" name="action" id="actionInterview" value="require_interview">
                            <label class="btn btn-outline-info" for="actionInterview">
                                <i class="fas fa-microphone me-1"></i>{{ __('Request Interview') }}
                            </label>
                        </div>
                    </div>
                    
                    <div id="rejectReasonField" style="display: none;">
                        <label class="form-label">{{ __('Rejection Reason') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="rejection_reason" rows="2" maxlength="1000"></textarea>
                    </div>
                    
                    <div id="followupDateField" style="display: none;">
                        <label class="form-label">{{ __('Follow-up Date') }} <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" name="followup_date">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">{{ __('Review Notes') }}</label>
                        <textarea class="form-control" name="review_notes" rows="3" maxlength="2000" 
                                  placeholder="{{ __('Add internal notes about this review...') }}"></textarea>
                    </div>
                    
                    <div class="alert alert-info mb-0">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            {{ __('The sales agent will be notified immediately of your decision.') }}
                        </small>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="submit" form="quickReviewForm" class="btn btn-primary">
                    <i class="fas fa-paper-plane me-1"></i>{{ __('Submit Review') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Reject Confirmation Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger bg-opacity-10 border-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ __('Confirm Rejection') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>{{ __('Are you sure you want to reject the payment policy for') }} <strong id="rejectLeadName"></strong>?</p>
                <form id="rejectForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="action" value="reject">
                    <div class="mb-3">
                        <label class="form-label">{{ __('Reason for Rejection') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="rejection_reason" rows="3" required maxlength="1000"
                                  placeholder="{{ __('Explain why this policy was rejected...') }}"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Additional Notes') }}</label>
                        <textarea class="form-control" name="review_notes" rows="2" maxlength="2000"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="submit" form="rejectForm" class="btn btn-danger">
                    <i class="fas fa-times me-1"></i>{{ __('Confirm Rejection') }}
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge-sm { font-size: 0.65rem; padding: 0.2em 0.4em; }
    .table-warning { --bs-table-bg: #fff3cd !important; }
    .avatar { display: inline-flex; align-items: center; justify-content: center; }
    .form-control-sm { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
    .input-group-text { padding: 0.25rem 0.5rem; }
</style>
@endpush

@push('scripts')
<script>
// ===== Toggle Reject Reason Field =====
document.querySelectorAll('input[name="action"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const rejectField = document.getElementById('rejectReasonField');
        const followupField = document.getElementById('followupDateField');
        
        if (this.value === 'reject') {
            rejectField.style.display = 'block';
            followupField.style.display = 'none';
        } else if (['require_documents', 'require_interview'].includes(this.value)) {
            rejectField.style.display = 'none';
            followupField.style.display = 'block';
        } else {
            rejectField.style.display = 'none';
            followupField.style.display = 'none';
        }
    });
});

// ===== Quick Review Modal =====
function openQuickReview(policyId) {
    document.getElementById('reviewPolicyId').value = policyId;
    document.getElementById('quickReviewForm').action = `/admin/accounting/lead-payment-policies/${policyId}/review`;
    
    // Reset form
    document.querySelectorAll('input[name="action"]').forEach(r => r.checked = false);
    document.getElementById('actionApprove').checked = true;
    document.getElementById('rejectReasonField').style.display = 'none';
    document.getElementById('followupDateField').style.display = 'none';
    
    new bootstrap.Modal(document.getElementById('quickReviewModal')).show();
}

// ===== Reject Confirmation =====
function confirmReject(policyId, leadName) {
    document.getElementById('rejectLeadName').textContent = leadName;
    document.getElementById('rejectForm').action = `/admin/accounting/lead-payment-policies/${policyId}/review`;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

// ===== Reset Filters =====
function resetFilters() {
    const form = document.getElementById('filterForm');
    form.querySelectorAll('input, select').forEach(el => {
        if (el.type !== 'submit' && el.name !== '_token') {
            el.value = '';
            if (el.type === 'checkbox') el.checked = false;
        }
    });
    form.submit();
}

// ===== Auto-submit on date change =====
document.querySelectorAll('input[type="date"]').forEach(input => {
    input.addEventListener('change', function() {
        // Only submit if both dates are filled or both are empty
        const startDate = document.querySelector('input[name="start_date"]').value;
        const endDate = document.querySelector('input[name="end_date"]').value;
        if ((startDate && endDate) || (!startDate && !endDate)) {
            document.getElementById('filterForm').submit();
        }
    });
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