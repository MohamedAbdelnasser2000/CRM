@extends('layouts.Dashboard')

@section('title', __('Today\'s Follow-up Calls'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.agent.dashboard') }}">
            <i class="fas fa-home me-1"></i>{{ __('Dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">
        <i class="fas fa-calendar-check me-1"></i>{{ __('Today\'s Follow-ups') }}
    </li>
@endsection

@section('content')
<div class="container-fluid px-0">
    <!-- Stats Cards -->
     <div class="row mb-4">
    <div class="col-md-2">
        <div class="card bg-primary text-white border-0">
            <div class="card-body p-3 text-center">
                <h6 class="mb-0"><i class="fas fa-calendar-check me-1"></i>{{ $stats['calls_today'] ?? 0 }}</h6>
                <small>{{ __('Calls Today') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-danger text-white border-0">
            <div class="card-body p-3 text-center">
                <h6 class="mb-0"><i class="fas fa-exclamation-triangle me-1"></i>{{ $stats['overdue'] ?? 0 }}</h6>
                <small>{{ __('Overdue Calls') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-success text-white border-0">
            <div class="card-body p-3 text-center">
                <h6 class="mb-0"><i class="fas fa-check-circle me-1"></i>{{ $stats['completed_today'] ?? 0 }}</h6>
                <small>{{ __('Completed Today') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-warning text-dark border-0">
            <div class="card-body p-3 text-center">
                <h6 class="mb-0"><i class="fas fa-clock me-1"></i>{{ $stats['upcoming'] ?? 0 }}</h6>
                <small>{{ __('Next Hour') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-purple text-white border-0" style="background-color: #6f42c1;">
            <div class="card-body p-3 text-center">
                <h6 class="mb-0"><i class="fas fa-redo me-1"></i>{{ $stats['followup_calls'] ?? 0 }}</h6>
                <small>{{ __('Follow-up Calls') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-info text-white border-0">
            <div class="card-body p-3 text-center">
                <h6 class="mb-0"><i class="fas fa-phone me-1"></i>{{ $stats['total_scheduled'] ?? 0 }}</h6>
                <small>{{ __('Total Scheduled') }}</small>
            </div>
        </div>
    </div>
</div>
    <!-- New Leads to Contact Section -->
    <div class="card mb-4">
        <div class="card-header bg-purple text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0" style="color: #000;">
                <i class="fas fa-user-plus me-2" style="color: #000;"></i>{{ __('New Leads to Contact') }}
                <span class="badge bg-light text-dark ms-2">{{ $stats['new_leads_count'] }}</span>
            </h5>
            <span class="badge bg-warning text-dark">
                <i class="fas fa-info-circle me-1"></i>{{ __('Leads not contacted today or requiring follow-up') }}
            </span>
        </div>
        <div class="card-body">
            <!-- في قسم "New Leads to Contact" -->
@if($leadsWithTodayCall->isEmpty())
    <div class="text-center py-5">
        <i class="fas fa-calendar-check fa-4x text-muted mb-3"></i>
        <h5 class="text-muted">{{ __('No calls scheduled for today') }}</h5>
        <p class="text-muted">{{ __('You have no follow-up calls scheduled for today.') }}</p>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-hover table-striped" id="todayCallsTable">
            <thead class="table-light">
                <tr>
                    <th width="5%">{{ __('Time') }}</th>
                    <th width="25%">{{ __('Lead') }}</th>
                    <th width="15%">{{ __('Status') }}</th>
                    <th width="20%">{{ __('Scheduled Time') }}</th>
                    <th width="20%">{{ __('Last Notes') }}</th>
                    <th width="15%">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leadsWithTodayCall as $lead)
                    @php
                        $scheduledCall = $lead->callRecords->first();
                        $isOverdue = $scheduledCall && $scheduledCall->next_call_date && $scheduledCall->next_call_date->isPast();
                        $timeClass = $isOverdue ? 'text-danger fw-bold' : 'text-primary';
                    @endphp
                    <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
                        <td>
                            <span class="badge {{ $isOverdue ? 'bg-danger' : 'bg-primary' }} fs-6">
                                {{ $scheduledCall->next_call_date->format('H:i') }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-sm me-2">
                                    <span class="avatar-title bg-primary rounded-circle">
                                        {{ strtoupper(substr($lead->full_name ?? '', 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <strong>{{ $lead->full_name ?? __('N/A') }}</strong><br>
                                    <small class="text-muted">
                                        <i class="fas fa-phone me-1"></i>{{ $lead->phone ?? __('No phone') }}<br>
                                        @if($lead->university)
                                            <i class="fas fa-graduation-cap me-1"></i>{{ $lead->university }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $lead->status_badge ?? 'bg-secondary' }}">
                                {{ $lead->status_label ?? $lead->status }}
                            </span>
                        </td>
                        <td>
                            <div class="{{ $timeClass }}">
                                <i class="fas {{ $isOverdue ? 'fa-exclamation-triangle' : 'fa-clock' }} me-1"></i>
                                {{ $scheduledCall->next_call_date->format('h:i A') }}
                                @if($isOverdue)
                                    <span class="badge bg-danger ms-1">{{ __('Overdue') }}</span>
                                @endif
                            </div>
                            <small class="text-muted">
                                {{ $scheduledCall->next_call_date->format('M d, Y') }}
                            </small>
                        </td>
                        <td>
                            @if($scheduledCall->notes)
                                <div class="text-truncate" style="max-width: 180px;" title="{{ $scheduledCall->notes }}">
                                    <i class="fas fa-sticky-note text-primary me-1"></i>
                                    {{ Str::limit($scheduledCall->notes, 40) }}
                                </div>
                            @endif
                            @if($scheduledCall->outcome)
                                <small class="badge {{ $scheduledCall->outcome_badge ?? 'bg-secondary' }} mt-1">
                                    {{ $scheduledCall->outcome_label ?? $scheduledCall->outcome }}
                                </small>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('sales.agent.call-records.start', $lead) }}" 
                               class="btn btn-sm btn-success w-100"
                               title="{{ __('Start Call') }}">
                                <i class="fas fa-phone me-1"></i>{{ __('Call Now') }}
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($leadsWithTodayCall->hasPages())
        <div class="mt-3">
            {{ $leadsWithTodayCall->appends(['scheduled_page' => request('scheduled_page')])->links() }}
        </div>
    @endif
@endif
        </div>
    </div>

    <!-- Scheduled Follow-ups Section -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-calendar-check me-2"></i>{{ __('Scheduled Follow-ups') }}
                <span class="badge bg-light text-dark ms-2">{{ $stats['total_today'] }}</span>
            </h5>
            <div class="btn-group">
                <button class="btn btn-sm btn-light active" data-filter="all">
                    <i class="fas fa-list me-1"></i>{{ __('All') }}
                </button>
                <button class="btn btn-sm btn-light" data-filter="overdue">
                    <i class="fas fa-exclamation-triangle me-1"></i>{{ __('Overdue') }}
                </button>
                <button class="btn btn-sm btn-light" data-filter="today">
                    <i class="fas fa-calendar-day me-1"></i>{{ __('Today') }}
                </button>
                <button class="btn btn-sm btn-light" data-filter="upcoming">
                    <i class="fas fa-clock me-1"></i>{{ __('Next Hour') }}
                </button>
            </div>
        </div>
        <div class="card-body">
            @if($scheduledCalls->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-calendar-check fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">{{ __('No follow-up calls scheduled for today') }}</h5>
                    <p class="text-muted">{{ __('Great job! All your follow-ups are up to date.') }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="followupTable">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">{{ __('Priority') }}</th>
                                <th width="25%">{{ __('Lead') }}</th>
                                <th width="20%">{{ __('Scheduled Time') }}</th>
                                <th width="15%">{{ __('Last Outcome') }}</th>
                                <th width="20%">{{ __('Last Call Summary') }}</th>
                                <th width="15%">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($scheduledCalls as $callRecord)
                                @php
                                    $isOverdue = $callRecord->next_call_date && $callRecord->next_call_date->isPast();
                                    $isToday = $callRecord->next_call_date && $callRecord->next_call_date->isToday();
                                    $isUpcoming = $callRecord->next_call_date && $callRecord->next_call_date->diffInMinutes(now()) <= 60 && !$isOverdue;
                                    $priorityClass = $isOverdue ? 'bg-danger text-white' : ($isUpcoming ? 'bg-warning' : 'bg-info text-white');
                                    $rowClass = $isOverdue ? 'table-danger' : ($isUpcoming ? 'table-warning' : '');
                                @endphp
                                <tr class="{{ $rowClass }}" data-status="{{ $isOverdue ? 'overdue' : ($isUpcoming ? 'upcoming' : 'today') }}">
                                    <td>
                                        <span class="badge {{ $priorityClass }} fs-6 w-100">
                                            @if($isOverdue)
                                                <i class="fas fa-exclamation-triangle"></i> {{ __('URGENT') }}
                                            @elseif($isUpcoming)
                                                <i class="fas fa-clock"></i> {{ __('SOON') }}
                                            @else
                                                <i class="fas fa-calendar-day"></i> {{ __('TODAY') }}
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <span class="avatar-title bg-primary rounded-circle">
                                                    {{ strtoupper(substr($callRecord->lead->full_name ?? '', 0, 1)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <strong>{{ $callRecord->lead->full_name ?? __('N/A') }}</strong><br>
                                                <small class="text-muted">
                                                    <i class="fas fa-phone me-1"></i>{{ $callRecord->lead->phone ?? __('No phone') }}<br>
                                                    @if($callRecord->lead->university)
                                                        <i class="fas fa-graduation-cap me-1"></i>{{ $callRecord->lead->university }}
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($callRecord->next_call_date)
                                            <div class="fw-bold {{ $isOverdue ? 'text-danger' : '' }}">
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $callRecord->next_call_date->format('M d, Y') }}
                                            </div>
                                            <div class="text-{{ $isOverdue ? 'danger' : 'primary' }} fw-bold mt-1">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $callRecord->next_call_date->format('h:i A') }}
                                                @if($isOverdue)
                                                    <span class="badge bg-danger ms-1">{{ $callRecord->next_call_date->diffForHumans() }}</span>
                                                @elseif($isUpcoming)
                                                    <span class="badge bg-warning ms-1">{{ __('In :mins mins', ['mins' => $callRecord->next_call_date->diffInMinutes(now())]) }}</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">{{ __('Not scheduled') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($callRecord->outcome)
                                            <span class="badge {{ $callRecord->outcome_badge ?? 'bg-secondary' }}">
                                                <i class="fas {{ $callRecord->outcome_icon ?? 'fa-question' }} me-1"></i>
                                                {{ $callRecord->outcome_label ?? $callRecord->outcome }}
                                            </span>
                                            <div class="mt-1">
                                                <small class="text-muted">
                                                    <i class="fas fa-stopwatch me-1"></i>
                                                    {{ $callRecord->duration_formatted ?? '00:00' }}
                                                </small>
                                            </div>
                                        @else
                                            <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($callRecord->notes)
                                            <div class="text-truncate" style="max-width: 200px;" title="{{ $callRecord->notes }}">
                                                <i class="fas fa-sticky-note text-primary me-1"></i>
                                                {{ Str::limit($callRecord->notes, 50) }}
                                            </div>
                                        @endif
                                        @if($callRecord->key_points)
                                            <div class="mt-1">
                                                <small class="badge bg-info text-dark">
                                                    <i class="fas fa-bullseye me-1"></i>
                                                    {{ Str::limit($callRecord->key_points, 30) }}
                                                </small>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm w-100">
                                            <a href="{{ route('sales.agent.call-records.start', $callRecord->lead) }}" 
                                               class="btn btn-success flex-fill" 
                                               title="{{ __('Start Call') }}"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-phone"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-primary reschedule-btn flex-fill" 
                                                    data-id="{{ $callRecord->id }}"
                                                    title="{{ __('Reschedule') }}"
                                                    data-bs-toggle="tooltip">
                                                <i class="fas fa-calendar-alt"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-secondary complete-btn flex-fill" 
                                                    data-id="{{ $callRecord->id }}"
                                                    data-lead-id="{{ $callRecord->lead_id }}"
                                                    title="{{ __('Mark as Done') }}"
                                                    data-bs-toggle="tooltip">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination for scheduled calls -->
                @if($scheduledCalls->hasPages())
                    <div class="mt-3">
                        {{ $scheduledCalls->appends(['new_leads_page' => request('new_leads_page')])->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

<!-- Reschedule Modal -->
<div class="modal fade" id="rescheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="rescheduleForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" id="reschedule_call_id" name="call_record_id">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-calendar-alt me-2"></i>{{ __('Reschedule Follow-up') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('New Date & Time') }} <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="new_next_call_date" name="new_next_call_date" required>
                        <small class="text-muted">{{ __('Schedule the next follow-up call') }}</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('Reason for Reschedule') }}</label>
                        <textarea class="form-control" id="reschedule_reason" name="reschedule_reason" rows="2" placeholder="{{ __('e.g., Lead requested later time, busy schedule...') }}"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>{{ __('Reschedule') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Mark as Done Modal -->
<div class="modal fade" id="completeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="completeForm" method="POST">
                @csrf
                <input type="hidden" id="complete_call_id" name="call_record_id">
                <input type="hidden" id="complete_lead_id" name="lead_id">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>{{ __('Complete Follow-up') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-1"></i>
                        {{ __('This will start a new call session with this lead. You can record the call outcome after the call.') }}
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('Quick Note') }}</label>
                        <textarea class="form-control" name="quick_note" rows="2" placeholder="{{ __('Any notes before starting the call?') }}"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-phone me-1"></i>{{ __('Start Call Now') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.avatar { width: 36px; height: 36px; }
.avatar-title { width: 100%; height: 100%; font-size: 0.9rem; }
.table tr.table-danger { border-left: 4px solid #dc3545; }
.table tr.table-warning { border-left: 4px solid #ffc107; }
.btn-group-sm > .btn { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
.bg-purple { background-color: #6f42c1 !important; color: #fff !important; }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Filter functionality for scheduled calls
    $('[data-filter]').click(function(e) {
        e.preventDefault();
        const filter = $(this).data('filter');
        
        // Update active button
        $('[data-filter]').removeClass('active');
        $(this).addClass('active');
        
        // Filter table rows
        $('#followupTable tbody tr').hide();
        
        if (filter === 'all') {
            $('#followupTable tbody tr').show();
        } else if (filter === 'overdue') {
            $('#followupTable tbody tr[data-status="overdue"]').show();
        } else if (filter === 'today') {
            $('#followupTable tbody tr[data-status="today"]').show();
        } else if (filter === 'upcoming') {
            $('#followupTable tbody tr[data-status="upcoming"]').show();
        }
    });

    // Reschedule button click
    $(document).on('click', '.reschedule-btn', function() {
        const callId = $(this).data('id');
        $('#reschedule_call_id').val(callId);
        
        // Set default date to next business day at 10 AM
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        tomorrow.setHours(10, 0, 0, 0);
        
        const formattedDate = tomorrow.toISOString().slice(0, 16);
        $('#new_next_call_date').val(formattedDate);
        
        $('#rescheduleModal').modal('show');
    });

    // Complete button click
    $(document).on('click', '.complete-btn', function() {
        const callId = $(this).data('id');
        const leadId = $(this).data('lead-id');
        $('#complete_call_id').val(callId);
        $('#complete_lead_id').val(leadId);
        $('#completeModal').modal('show');
    });

    // Reschedule form submit
    $('#rescheduleForm').submit(function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const callId = $('#reschedule_call_id').val();
        
        $.ajax({
            url: `/en/salesagentdashboard/call-records/${callId}/reschedule`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showToast(response.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(response.message || '{{ __("Failed to reschedule") }}', 'error');
                }
            },
            error: function(xhr) {
                showToast('{{ __("An error occurred. Please try again.") }}', 'error');
                console.error(xhr.responseText);
            }
        });
    });

    // Complete form submit - redirect to start call
    $('#completeForm').submit(function(e) {
        e.preventDefault();
        const leadId = $('#complete_lead_id').val();
        window.location.href = `/en/salesagentdashboard/call-records/leads/${leadId}/start`;
    });

    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
});

// Toast notification helper
function showToast(message, type = 'info') {
    const toastContainer = $('#toastContainer').length ? $('#toastContainer') : 
        $('<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;"></div>').appendTo('body');
    
    const toast = $(`
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : (type === 'error' ? 'danger' : 'info')} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `);
    
    toastContainer.append(toast);
    const bsToast = new bootstrap.Toast(toast[0], { delay: 3000 });
    bsToast.show();
    
    setTimeout(() => toast.remove(), 3500);
}
</script>
@endpush