@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}">{{ __('Sales Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Training Records') }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">
                    <i class="fas fa-graduation-cap me-1"></i> {{ __('Agent Training Records') }}
                </h4>
                <a href="{{ route('sales.manager.training.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> {{ __('New Training Record') }}
                </a>
            </div>
            
            <div class="card-body">
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3>{{ $stats['total_records'] }}</h3>
                                <small>{{ __('Total Trainings') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3>{{ $stats['completed_records'] }}</h3>
                                <small>{{ __('Completed') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning">
                            <div class="card-body p-3 text-center">
                                <h3>{{ $stats['incomplete_records'] }}</h3>
                                <small>{{ __('In Progress') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h3>{{ number_format($stats['avg_improvement'], 1) }}%</h3>
                                <small>{{ __('Avg. Improvement') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Filter Bar -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <select class="form-select" id="agentFilter">
                            <option value="">{{ __('All Agents') }}</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->uuid }}">{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="trainerFilter">
                            <option value="">{{ __('All Trainers') }}</option>
                            @foreach($trainers as $trainer)
                                <option value="{{ $trainer->uuid }}">{{ $trainer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="typeFilter">
                            <option value="">{{ __('All Types') }}</option>
                            <option value="script_training">{{ __('Script Training') }}</option>
                            <option value="call_coaching">{{ __('Call Coaching') }}</option>
                            <option value="objection_handling">{{ __('Objection Handling') }}</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100" id="applyFilter">
                            <i class="fas fa-filter me-1"></i> {{ __('Apply Filter') }}
                        </button>
                    </div>
                </div>
                
                <!-- Training Records Table -->
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>{{ __('Agent') }}</th>
                                <th>{{ __('Trainer') }}</th>
                                <th>{{ __('Type') }}</th>
                                <th>{{ __('Script/Call') }}</th>
                                <th>{{ __('Pre Score') }}</th>
                                <th>{{ __('Post Score') }}</th>
                                <th>{{ __('Improvement') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Date') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($records as $record)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($record->agent->avatar)
                                            <img src="{{ asset($record->agent->avatar) }}" width="30" height="30" class="rounded-circle me-2">
                                        @else
                                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:30px;height:30px;">
                                                <span>{{ substr($record->agent->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                        <strong>{{ $record->agent->name }}</strong>
                                    </div>
                                </td>
                                <td>
                                    @if($record->trainer)
                                        {{ $record->trainer->name }}
                                    @else
                                        <span class="badge bg-secondary">{{ __('Self') }}</span>
                                    @endif
                                </td>
                                <td>
                                    {!! $record->type_badge !!}
                                </td>
                                <td>
                                    @if($record->script)
                                        <span class="badge bg-primary">{{ __('Script:') }} {{ $record->script->title }}</span>
                                    @elseif($record->callRecord)
                                        <span class="badge bg-info">{{ __('Call Record') }}</span>
                                    @else
                                        <span class="badge bg-light text-dark">{{ __('N/A') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($record->pre_training_score)
                                        {{ number_format($record->pre_training_score, 1) }}/5
                                    @else
                                        <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($record->post_training_score)
                                        {{ number_format($record->post_training_score, 1) }}/5
                                    @else
                                        <span class="badge bg-warning">{{ __('Pending') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($record->improvement_percentage !== null)
                                        <span class="badge bg-{{ $record->improvement_percentage >= 50 ? 'success' : ($record->improvement_percentage >= 25 ? 'primary' : 'warning') }}">
                                            {{ number_format($record->improvement_percentage, 1) }}%
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                    @endif
                                </td>
                                <td>
                                    {!! $record->status_badge !!}
                                </td>
                                <td>
                                    {{ $record->created_at->format('M d, Y') }}
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('sales.manager.training.show', $record) }}" class="btn btn-sm btn-info" title="{{ __('View Details') }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('sales.manager.training.edit', $record) }}" class="btn btn-sm btn-warning" title="{{ __('Edit') }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('sales.manager.training.destroy', $record) }}" method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="{{ __('Delete') }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">{{ __('No training records found.') }}</p>
                                    <a href="{{ route('sales.manager.training.create') }}" class="btn btn-primary mt-2">
                                        <i class="fas fa-plus me-1"></i> {{ __('Create First Training Record') }}
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $records->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Training Report Button -->
<div class="row mt-4">
    <div class="col-md-12 text-center">
        <a href="{{ route('sales.manager.training.report') }}" class="btn btn-lg btn-outline-info">
            <i class="fas fa-file-alt me-2"></i> {{ __('View Detailed Training Report') }}
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('applyFilter').addEventListener('click', function() {
    const agent = document.getElementById('agentFilter').value;
    const trainer = document.getElementById('trainerFilter').value;
    const type = document.getElementById('typeFilter').value;
    
    let url = '{{ route("sales.manager.training.index") }}';
    const params = [];
    
    if (agent) params.push(`agent=${agent}`);
    if (trainer) params.push(`trainer=${trainer}`);
    if (type) params.push(`type=${type}`);
    
    if (params.length > 0) {
        url += '?' + params.join('&');
    }
    
    window.location.href = url;
});

// Delete confirmation
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (confirm('{{ __("Are you sure you want to delete this training record?") }}')) {
            this.submit();
        }
    });
});
</script>
@endpush