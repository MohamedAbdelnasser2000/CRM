@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}">{{ __('Sales Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Call Reviews') }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">
                    <i class="fas fa-headset me-1"></i> {{ __('Pending Call Reviews') }}
                </h4>  
            </div>
            
            <div class="card-body">
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-warning">
                            <div class="card-body p-3 text-center">
                                <div class="mb-2">
                                    <i class="fas fa-clock fa-2x text-warning"></i>
                                </div>
                                <h3 class="mb-0">{{ $stats['pending_reviews'] }}</h3>
                                <small class="text-muted">{{ __('Pending Reviews') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-primary">
                            <div class="card-body p-3 text-center">
                                <div class="mb-2">
                                    <i class="fas fa-clipboard-check fa-2x text-primary"></i>
                                </div>
                                <h3 class="mb-0">{{ $stats['total_reviews'] }}</h3>
                                <small class="text-muted">{{ __('Total Reviews') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-success">
                            <div class="card-body p-3 text-center">
                                <div class="mb-2">
                                    <i class="fas fa-star fa-2x text-success"></i>
                                </div>
                                <h3 class="mb-0">{{ number_format($stats['avg_quality_score'], 1) }}/5</h3>
                                <small class="text-muted">{{ __('Avg. Quality Score') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-info">
                            <div class="card-body p-3 text-center">
                                <div class="mb-2">
                                    <i class="fas fa-headset fa-2x text-info"></i>
                                </div>
                                <h3 class="mb-0">{{ $callRecords->total() }}</h3>
                                <small class="text-muted">{{ __('Calls to Review') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Filter Bar -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-filter me-1"></i> {{ __('Filter Results') }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold"><i class="fas fa-user-tie me-1"></i> {{ __('Agent') }}</label>
                                <select class="form-select" id="agentFilter">
                                    <option value="">{{ __('All Agents') }}</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->uuid }}" {{ request('agent') == $agent->uuid ? 'selected' : '' }}>
                                            {{ $agent->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold"><i class="fas fa-calendar-alt me-1"></i> {{ __('From Date') }}</label>
                                <input type="date" class="form-control" id="dateFrom" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold"><i class="fas fa-calendar-alt me-1"></i> {{ __('To Date') }}</label>
                                <input type="date" class="form-control" id="dateTo" value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold"><i class="fas fa-trophy me-1"></i> {{ __('Outcome') }}</label>
                                <select class="form-select" id="outcomeFilter">
                                    <option value="">{{ __('All Outcomes') }}</option>
                                    <option value="confirmed" {{ request('outcome') == 'confirmed' ? 'selected' : '' }}>{{ __('Confirmed') }}</option>
                                    <option value="interested" {{ request('outcome') == 'interested' ? 'selected' : '' }}>{{ __('Interested') }}</option>
                                    <option value="maybe" {{ request('outcome') == 'maybe' ? 'selected' : '' }}>{{ __('Maybe') }}</option>
                                    <option value="rejected" {{ request('outcome') == 'rejected' ? 'selected' : '' }}>{{ __('Rejected') }}</option>
                                    <option value="no_answer" {{ request('outcome') == 'no_answer' ? 'selected' : '' }}>{{ __('No Answer') }}</option>
                                    <option value="vip" {{ request('outcome') == 'vip' ? 'selected' : '' }}>{{ __('VIP') }}</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <button class="btn btn-primary w-100 btn-lg" id="applyFilter">
                                    <i class="fas fa-search me-2"></i> {{ __('Search & Filter') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Calls Table -->
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="15%">{{ __('Agent') }}</th>
                                <th width="20%">{{ __('Lead Info') }}</th>
                                <th width="15%">{{ __('Script Used') }}</th>
                                <th width="15%">{{ __('Next Script') }}</th>
                                <th width="10%">{{ __('Duration') }}</th>
                                <th width="10%">{{ __('Outcome') }}</th>
                                <th width="10%">{{ __('Date') }}</th>
                                <th width="5%" class="text-center">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($callRecords as $record)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($record->agent->avatar)
                                            <img src="{{ asset($record->agent->avatar) }}" width="40" height="40" class="rounded-circle me-2 border" alt="{{ $record->agent->name }}">
                                        @else
                                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center border" style="width:40px;height:40px;">
                                                <span class="fw-bold">{{ substr($record->agent->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                        <div>
                                            <strong class="text-primary">{{ $record->agent->name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-briefcase me-1"></i> {{ $record->agent->position ?? __('Sales Agent') }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="mb-2">
                                        <strong class="text-dark">{{ $record->lead->full_name }}</strong>
                                    </div>
                                    <small class="text-muted d-block">
                                        <i class="fas fa-envelope me-1"></i> {{ $record->lead->email ?? __('N/A') }}
                                    </small>
                                    @if($record->lead->phone)
                                        <small class="text-muted d-block">
                                            <i class="fas fa-phone me-1"></i> {{ $record->lead->phone }}
                                        </small>
                                    @endif
                                    <div class="mt-2">
                                        <span class="badge bg-info">{{ ucfirst($record->lead->status) }}</span>
                                        @if($record->lead->is_referred)
                                            <span class="badge bg-success" title="{{ __('Referred Lead') }}">
                                                <i class="fas fa-share-alt"></i> {{ __('Referral') }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($record->script)
                                        <div class="bg-primary bg-opacity-10 p-2 rounded">
                                            <small class="fw-bold text-primary" style="color: #ffffff !important;">{{ $record->script->title_ar ?? $record->script->title_en }}</small>
                                        </div>
                                    @else
                                        <span class="badge bg-secondary">{{ __('No Script') }}</span>
                                    @endif
                                    @if($record->call_direction === 'inbound')
                                        <br>
                                        <small class="text-muted mt-1">
                                            <i class="fas fa-sign-in-alt me-1"></i> {{ __('Inbound Call') }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $nextScript = $record->lead->next_script;
                                    @endphp
                                    @if($nextScript)
                                        <div class="bg-success bg-opacity-10 p-2 rounded border border-success">
                                            <small class="fw-bold text-success" style="color: #ffffff !important;">{{ $nextScript->title_ar ?? $nextScript->title_en }}</small>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i> {{ __('Assigned') }}
                                            </small>
                                        </div>
                                    @else
                                        <div class="bg-warning bg-opacity-10 p-2 rounded border border-warning">
                                            <small class="text-muted">{{ __('Not Assigned') }}</small>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($record->duration_seconds)
                                        <span class="badge bg-info">
                                            <i class="fas fa-stopwatch me-1"></i> 
                                            {{ gmdate('i:s', $record->duration_seconds) }}
                                        </span>
                                        <br>
                                        <small class="text-muted mt-1">
                                            {{ $record->attempts }} {{ __('Attempt(s)') }}
                                        </small>
                                    @else
                                        <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                    @endif
                                </td>
                                <td>
                                    {!! $record->outcome_badge !!}
                                    @if($record->follow_up_required)
                                        <br>
                                        <small class="text-warning mt-1">
                                            <i class="fas fa-exclamation-triangle me-1"></i> {{ __('Follow-up Required') }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $record->created_at->format('M d, Y') }}</strong>
                                    </div>
                                    <small class="text-muted">{{ $record->created_at->format('g:i A') }}</small>
                                    @if($record->ended_at)
                                        <br>
                                        <small class="text-success">
                                            <i class="fas fa-check-circle me-1"></i> {{ __('Completed') }}
                                        </small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($record->hasReview())
                                        <a href="{{ route('sales.manager.call-reviews.show', $record->review) }}" 
                                        class="btn btn-sm btn-info mb-1 w-100" 
                                        title="{{ __('View Review') }}">
                                            <i class="fas fa-eye"></i> {{ __('Viewed') }}
                                        </a>
                                    @else
                                        <a href="{{ route('sales.manager.call-reviews.review', $record) }}" 
                                        class="btn btn-sm btn-success mb-1 w-100" 
                                        title="{{ __('Review Call') }}">
                                            <i class="fas fa-eye"></i> {{ __('Review') }}
                                        </a>
                                    @endif
                                    
                                    @if($record->recording_url)
                                        <a href="{{ asset($record->recording_url) }}" 
                                        class="btn btn-sm btn-info w-100" 
                                        target="_blank" 
                                        title="{{ __('Listen Recording') }}">
                                            <i class="fas fa-headphones"></i>
                                        </a>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('sales.manager.call-reviews.review', $record) }}" 
                                       class="btn btn-sm btn-success mb-1 w-100" 
                                       title="{{ __('Review Call') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($record->recording_url)
                                        <a href="{{ asset($record->recording_url) }}" 
                                           class="btn btn-sm btn-info w-100" 
                                           target="_blank" 
                                           title="{{ __('Listen Recording') }}">
                                            <i class="fas fa-headphones"></i>
                                        </a>
                                    @endif
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="fas fa-check-circle fa-4x text-success"></i>
                                    </div>
                                    <h4 class="text-success fw-bold mb-2">{{ __('No pending reviews!') }}</h4>
                                    <p class="text-muted mb-3">{{ __('Great job team! All calls have been reviewed.') }}</p>
                                    <a href="{{ route('sales.manager.call-reviews.reports') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-chart-bar me-1"></i> {{ __('View Review Reports') }}
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($callRecords->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <small class="text-muted">
                            {{ __('Showing') }} {{ $callRecords->firstItem() }} - {{ $callRecords->lastItem() }} 
                            {{ __('of') }} {{ $callRecords->total() }} {{ __('results') }}
                        </small>
                    </div>
                    <div>
                        {{ $callRecords->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('applyFilter').addEventListener('click', function() {
    const agent = document.getElementById('agentFilter').value;
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    const outcome = document.getElementById('outcomeFilter').value;
    
    let url = '{{ route("sales.manager.call-reviews.index") }}';
    const params = [];
    
    if (agent) params.push(`agent=${agent}`);
    if (dateFrom) params.push(`date_from=${dateFrom}`);
    if (dateTo) params.push(`date_to=${dateTo}`);
    if (outcome) params.push(`outcome=${outcome}`);
    
    if (params.length > 0) {
        url += '?' + params.join('&');
    }
    
    window.location.href = url;
});

// Enter key support for filters
document.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        document.getElementById('applyFilter').click();
    }
});
</script>
@endpush

@push('styles')
<style>
.table th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

.table td {
    vertical-align: middle !important;
}

.badge {
    font-weight: 500;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
    border-radius: 0.5rem;
}

.card-header {
    border-radius: 0.5rem 0.5rem 0 0 !important;
}

.bg-opacity-10 {
    background-color: rgba(var(--bs-bg-rgb), 0.1) !important;
}
</style>
@endpush