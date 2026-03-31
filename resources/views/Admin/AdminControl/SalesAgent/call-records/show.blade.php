@extends('layouts.Dashboard')

@section('title', __('Call Record Details') . ' - ' . $callRecord->lead->full_name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color:#000;text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
                        <i class="fas fa-phone-volume me-2"></i>
                        {{ __('Call Record Details') }}
                    </h4>
                    <div class="d-flex gap-2">
                        @if($currentUser->hasRole('Sales Manager') || $callRecord->agent_id === $currentUser->uuid)
                            <a href="{{ route('sales.agent.call-records.edit', $callRecord->id) }}" 
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-1"></i> {{ __('Edit') }}
                            </a>
                        @endif
                        <a href="{{ route('sales.agent.call-records.history', $callRecord->lead->id) }}" 
                           class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> {{ __('Back') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Left Column - Call Information -->
                <div class="col-lg-8">
                    <!-- Lead Information -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-gradient-info text-white">
                            <h6 class="m-0 font-weight-bold" style="color:#000;text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
                                <i class="fas fa-user me-2"></i>{{ __('Lead Information') }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Full Name') }}</label>
                                        <div class="fw-bold fs-5">
                                            {{ $callRecord->lead->full_name }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Phone') }}</label>
                                        <div>
                                            <a href="tel:{{ $callRecord->lead->phone }}" 
                                               class="text-decoration-none fs-5">
                                                <i class="fas fa-phone me-2 text-primary"></i>
                                                {{ $callRecord->lead->phone }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Email') }}</label>
                                        <div>
                                            <a href="mailto:{{ $callRecord->lead->email }}" 
                                               class="text-decoration-none">
                                                <i class="fas fa-envelope me-2 text-info"></i>
                                                {{ $callRecord->lead->email }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Source') }}</label>
                                        <div>
                                            <span class="badge bg-info">{{ __($callRecord->lead->source) }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Status') }}</label>
                                        <div>
                                            <span class="badge" style="background-color: 
                                                @if($callRecord->lead->status === 'new') #6c757d
                                                @elseif($callRecord->lead->status === 'interested') #17a2b8
                                                @elseif($callRecord->lead->status === 'confirmed') #28a745
                                                @elseif($callRecord->lead->status === 'rejected') #dc3545
                                                @else #ffc107
                                                @endif">
                                                {{ __($callRecord->lead->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Assigned Agent') }}</label>
                                        <div>
                                            {{ $callRecord->lead->assignedAgent->full_name ?? __('Unassigned') }}
                                        </div>
                                    </div>
                                </div>
                                @if($callRecord->lead->preferredInstance?->course)
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="text-muted small">{{ __('Preferred Course') }}</label>
                                            <div class="fw-bold text-primary">
                                                {{ $callRecord->lead->preferredInstance->course->title_ar }}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Call Details -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-gradient-success text-white">
                            <h6 class="m-0 font-weight-bold" style="color:#000;text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
                                <i class="fas fa-info-circle me-2"></i>{{ __('Call Details') }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Call Date & Time') }}</label>
                                        <div class="fw-bold">
                                            <i class="fas fa-calendar me-2 text-primary"></i>
                                            {{ $callRecord->created_at->format('d/m/Y h:i A') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Agent') }}</label>
                                        <div class="fw-bold text-primary">
                                            {{ $callRecord->agent->full_name ?? __('N/A') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Status') }}</label>
                                        <div>
                                            @if($callRecord->status === 'completed')
                                                <span class="badge bg-success fs-5">
                                                    <i class="fas fa-check-circle me-2"></i>
                                                    {{ __('Completed') }}
                                                </span>
                                            @elseif($callRecord->status === 'missed')
                                                <span class="badge bg-danger fs-5">
                                                    <i class="fas fa-times-circle me-2"></i>
                                                    {{ __('Missed') }}
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark fs-5">
                                                    <i class="fas fa-pause-circle me-2"></i>
                                                    {{ __('In Progress') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Duration') }}</label>
                                        <div class="fw-bold">
                                            @if($callRecord->ended_at && $callRecord->started_at)
                                                <i class="fas fa-clock me-2 text-info"></i>
                                                {{ $callRecord->duration_formatted }}
                                            @else
                                                <span class="text-muted">{{ __('N/A') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Call Type') }}</label>
                                        <div>
                                            @if($callRecord->call_type === 'incoming')
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-arrow-down me-1"></i>
                                                    {{ __('Incoming') }}
                                                </span>
                                            @elseif($callRecord->call_type === 'outgoing')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-arrow-up me-1"></i>
                                                    {{ __('Outgoing') }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Script Used') }}</label>
                                        <div>
                                            @if($callRecord->script)
                                                <span class="badge bg-primary fs-5">
                                                    {{ $callRecord->script->title_ar }}
                                                </span>
                                            @else
                                                <span class="text-muted">{{ __('No script used') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="text-muted small">{{ __('Next Call Date') }}</label>
                                        <div>
                                            @if($callRecord->next_call_date)
                                                <span class="badge bg-warning text-dark fs-5">
                                                    <i class="fas fa-calendar-check me-2"></i>
                                                    {{ $callRecord->next_call_date->format('d/m/Y h:i A') }}
                                                </span>
                                            @else
                                                <span class="text-muted">{{ __('No follow-up scheduled') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-gradient-warning text-dark">
                            <h6 class="m-0 font-weight-bold">
                                <i class="fas fa-sticky-note me-2"></i>{{ __('Notes') }}
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($callRecord->notes)
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-quote-left me-2"></i>
                                    {{ $callRecord->notes }}
                                    <i class="fas fa-quote-right ms-2"></i>
                                </div>
                            @else
                                <div class="text-muted text-center py-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    {{ __('No notes added for this call') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Call Activities -->
                    @if($callRecord->activities->count() > 0)
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 bg-gradient-secondary text-white">
                                <h6 class="m-0 font-weight-bold" style="color:#000;text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
                                    <i class="fas fa-tasks me-2"></i>{{ __('Call Activities') }}
                                    <span class="badge bg-light text-dark ms-2">
                                        {{ $callRecord->activities->count() }}
                                    </span>
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="timeline">
                                    @foreach($callRecord->activities as $activity)
                                        <div class="timeline-item mb-4">
                                            <div class="timeline-badge bg-primary">
                                                <i class="fas fa-check"></i>
                                            </div>
                                            <div class="timeline-panel card shadow-sm">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <h6 class="fw-bold mb-1">{{ $activity->title }}</h6>
                                                        <small class="text-muted">
                                                            <i class="fas fa-clock me-1"></i>
                                                            {{ $activity->created_at->format('d/m/Y h:i A') }}
                                                        </small>
                                                    </div>
                                                    <p class="text-muted mb-1">{{ $activity->description }}</p>
                                                    @if($activity->status)
                                                        <span class="badge 
                                                            @if($activity->status === 'completed') bg-success
                                                            @elseif($activity->status === 'pending') bg-warning text-dark
                                                            @elseif($activity->status === 'cancelled') bg-danger
                                                            @else bg-secondary @endif">
                                                            {{ __($activity->status) }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right Column - Quick Actions & Info -->
                <div class="col-lg-4">
                    <!-- Quick Stats -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-gradient-danger text-white">
                            <h6 class="m-0 font-weight-bold" style="color:#000;text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
                                <i class="fas fa-chart-line me-2" ></i>{{ __('Quick Stats') }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">{{ __('Total Calls') }}</span>
                                    <span class="fw-bold">{{ $leadStats['total_calls'] }}</span>
                                </div>
                            </div>
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">{{ __('Completed Calls') }}</span>
                                    <span class="fw-bold text-success">{{ $leadStats['completed'] }}</span>
                                </div>
                            </div>
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">{{ __('Pending Follow-ups') }}</span>
                                    <span class="fw-bold text-warning">{{ $leadStats['followups'] }}</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">{{ __('First Contact') }}</span>
                                    <span class="fw-bold">
                                        {{ $leadStats['first_call'] ? $leadStats['first_call']->format('d/m/Y') : __('N/A') }}
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">{{ __('Last Call') }}</span>
                                    <span class="fw-bold">
                                        {{ $leadStats['last_call'] ? $leadStats['last_call']->format('d/m/Y') : __('N/A') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Call Result -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-gradient-primary text-white">
                            <h6 class="m-0 font-weight-bold" style="color:#000;text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
                                <i class="fas fa-bullseye me-2"></i>{{ __('Call Result') }}
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($callRecord->result)
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <strong>{{ __('Result:') }}</strong> {{ $callRecord->result }}
                                </div>
                            @else
                                <div class="text-muted text-center py-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    {{ __('No result specified') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-gradient-dark text-white">
                            <h6 class="m-0 font-weight-bold" style="color:#000;text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
                                <i class="fas fa-bolt me-2" ></i>{{ __('Quick Actions') }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="tel:{{ $callRecord->lead->phone }}" 
                                   class="btn btn-success btn-lg">
                                    <i class="fas fa-phone me-2"></i>{{ __('Call Now') }}
                                </a>
                                <a href="{{ route('sales.agent.leads.show', $callRecord->lead->id) }}" 
                                   class="btn btn-info btn-lg">
                                    <i class="fas fa-user me-2"></i>{{ __('View Lead Profile') }}
                                </a>
                                @if($currentUser->hasRole('Sales Manager'))
                                    <a href="{{ route('sales.agent.call-records.create', ['lead_id' => $callRecord->lead->id]) }}" 
                                       class="btn btn-primary btn-lg">
                                        <i class="fas fa-plus me-2"></i>{{ __('Add New Call') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Created & Updated Info -->
                    <div class="card shadow">
                        <div class="card-header py-3 bg-light">
                            <h6 class="m-0 font-weight-bold text-muted">
                                <i class="fas fa-clock me-2"></i>{{ __('Timeline') }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">{{ __('Created At') }}</small>
                                <div class="fw-bold">
                                    <i class="fas fa-calendar-plus me-2 text-primary"></i>
                                    {{ $callRecord->created_at->format('d/m/Y h:i A') }}
                                </div>
                            </div>
                            @if($callRecord->updated_at)
                                <div>
                                    <small class="text-muted d-block mb-1">{{ __('Last Updated') }}</small>
                                    <div class="fw-bold">
                                        <i class="fas fa-history me-2 text-warning"></i>
                                        {{ $callRecord->updated_at->format('d/m/Y h:i A') }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card-header.bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .card-header.bg-gradient-info {
        background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%);
    }
    .card-header.bg-gradient-success {
        background: linear-gradient(135deg, #00d2ff 0%, #3a7bd5 100%);
    }
    .card-header.bg-gradient-warning {
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
    }
    .card-header.bg-gradient-danger {
        background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
    }
    .card-header.bg-gradient-secondary {
        background: linear-gradient(135deg, #654ea3 0%, #da98b4 100%);
    }
    .card-header.bg-gradient-dark {
        background: linear-gradient(135deg, #2c3e50 0%, #4a6491 100%);
    }
    
    .timeline {
        position: relative;
        padding: 20px 0;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 16px;
        width: 2px;
        background-color: #e9ecef;
    }
    
    .timeline-item {
        position: relative;
        padding-left: 40px;
    }
    
    .timeline-badge {
        position: absolute;
        left: 8px;
        top: 8px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.8rem;
    }
    
    .timeline-panel {
        border-left: 3px solid #007bff;
    }
    
    .alert {
        border-radius: 8px;
    }
    
    .badge {
        padding: 0.5em 0.8em;
        font-size: 0.9rem;
    }
</style>
@endpush