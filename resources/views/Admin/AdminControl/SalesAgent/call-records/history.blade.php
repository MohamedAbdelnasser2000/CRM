@extends('layouts.Dashboard')

@section('title', __('Call History') . ' - ' . $lead->full_name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        {{ __('Call History') }}
                        <small class="text-white-50 ms-2">({{ $callRecords->total() }} {{ __('calls') }})</small>
                    </h4>
                    <a href="{{ route('sales.agent.my-leads.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> {{ __('Back to Lead') }}
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">
                                <i class="fas fa-user me-2 text-primary"></i>
                                {{ $lead->full_name }}
                            </h5>
                            <div class="d-flex mb-2">
                                <i class="fas fa-phone text-muted me-2"></i>
                                <a href="tel:{{ $lead->phone }}" class="text-decoration-none">
                                    {{ $lead->phone }}
                                </a>
                            </div>
                            <div class="d-flex mb-2">
                                <i class="fas fa-envelope text-muted me-2"></i>
                                <a href="mailto:{{ $lead->email }}" class="text-decoration-none">
                                    {{ $lead->email }}
                                </a>
                            </div>
                            @if($lead->preferredInstance?->course)
                                <div class="d-flex">
                                    <i class="fas fa-book text-muted me-2"></i>
                                    <span>{{ $lead->preferredInstance->course->title_ar }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card bg-light border-0">
                                        <div class="card-body p-2 text-center">
                                            <small class="text-muted d-block">{{ __('Source') }}</small>
                                            <span class="badge bg-info">{{ __($lead->source) }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-light border-0">
                                        <div class="card-body p-2 text-center">
                                            <small class="text-muted d-block">{{ __('Status') }}</small>
                                            <span class="badge {{ $lead->status_color }}">{{ __($lead->status) }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-light border-0">
                                        <div class="card-body p-2 text-center">
                                            <small class="text-muted d-block">{{ __('Agent') }}</small>
                                            <small>{{ $lead->assignedAgent->full_name ?? __('Unassigned') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        {{ __('Total Calls') }}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $stats['total_calls'] ?? 0 }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-phone fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        {{ __('Completed') }}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $stats['completed'] ?? 0 }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        {{ __('Follow-ups') }}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $stats['followups'] ?? 0 }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-redo fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        {{ __('Avg Duration') }}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $stats['avg_duration'] ?? '00:00' }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call Records List -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-list me-2"></i>{{ __('Call Records') }}
                    </h6>
                    <div class="d-flex">
                        @if($currentUser->hasRole('Sales Manager'))
                            <a href="{{ route('admin.call-records.create', ['lead_id' => $lead->id]) }}" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i> {{ __('New Call') }}
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if($callRecords->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('Date & Time') }}</th>
                                        <th>{{ __('Agent') }}</th>
                                        <th>{{ __('Duration') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Next Call') }}</th>
                                        <th>{{ __('Script') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($callRecords as $record)
                                        <tr class="{{ $record->status === 'completed' ? 'table-success' : 'table-warning' }}">
                                            <td>
                                                <div>
                                                    <i class="fas fa-calendar me-1 text-muted"></i>
                                                    {{ $record->created_at->format('d/m/Y') }}
                                                </div>
                                                <div class="text-muted small">
                                                    <i class="fas fa-clock me-1"></i>
                                                    {{ $record->created_at->format('h:i A') }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-bold">
                                                    {{ $record->agent->full_name ?? __('N/A') }}
                                                </div>
                                                <div class="text-muted small">
                                                    {{ $record->agent->email ?? '' }}
                                                </div>
                                            </td>
                                            <td>
                                                @if($record->ended_at && $record->started_at)
                                                    <span class="badge bg-info">
                                                        {{ $record->duration_formatted }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($record->status === 'completed')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check me-1"></i>{{ __('Completed') }}
                                                    </span>
                                                @elseif($record->status === 'missed')
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times me-1"></i>{{ __('Missed') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="fas fa-pause me-1"></i>{{ __('In Progress') }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($record->next_call_date)
                                                    <div>
                                                        <i class="fas fa-calendar-check text-primary me-1"></i>
                                                        {{ $record->next_call_date->format('d/m/Y') }}
                                                    </div>
                                                    <div class="text-muted small">
                                                        <i class="fas fa-clock me-1"></i>
                                                        {{ $record->next_call_date->format('h:i A') }}
                                                    </div>
                                                @else
                                                    <span class="text-muted">{{ __('No follow-up') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($record->script)
                                                    <span class="badge bg-primary">
                                                        {{ $record->script->title_ar }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">{{ __('N/A') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('sales.agent.call-records.show', $record->id) }}" 
                                                       class="btn btn-sm btn-info" 
                                                       title="{{ __('View Details') }}">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @if($currentUser->hasRole('Sales Manager') || $record->agent_id === $currentUser->uuid)
                                                        <a href="{{ route('sales.agent.call-records.edit', $record->id) }}" 
                                                           class="btn btn-sm btn-warning" 
                                                           title="{{ __('Edit') }}">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endif
                                                    @if($record->activities_count > 0)
                                                        <span class="badge bg-secondary">
                                                            <i class="fas fa-tasks me-1"></i>{{ $record->activities_count }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                {{ __('Showing') }} {{ $callRecords->firstItem() }} - {{ $callRecords->lastItem() }} 
                                {{ __('of') }} {{ $callRecords->total() }} {{ __('records') }}
                            </div>
                            <div>
                                {{ $callRecords->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-phone-slash fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">{{ __('No call records found') }}</h5>
                            <p class="text-muted">{{ __('This lead has no call history yet') }}</p>
                            @if($currentUser->hasRole('Sales Manager'))
                                <a href="{{ route('admin.call-records.create', ['lead_id' => $lead->id]) }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i> {{ __('Add First Call') }}
                                </a>
                            @endif
                        </div>
                    @endif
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
    .table-success {
        background-color: #d4edda !important;
    }
    .table-warning {
        background-color: #fff3cd !important;
    }
    .badge {
        padding: 0.4em 0.6em;
    }
</style>
@endpush