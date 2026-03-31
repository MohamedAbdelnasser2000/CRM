<div class="card">
    <div class="card-header bg-success text-white">
        <i class="fas fa-medal me-1"></i> {{ __('Top Performers') }} - {{ $selectedDate->format('M d') }}
    </div>
    <div class="card-body">
        @if(count($topAgents) > 0)
        <ol class="list-group list-group-flush">
            @foreach($topAgents as $index => $perf)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    @if($perf->agent->avatar)
                        <img src="{{ asset($perf->agent->avatar) }}" width="40" height="40" class="rounded-circle me-2">
                    @else
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                            <span>{{ substr($perf->agent->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div>
                        <strong>{{ $perf->agent->name }}</strong>
                        <br>
                        <small class="text-muted">
                            {{ number_format($perf->conversion_rate, 1) }}% {{ __('CR') }} | 
                            {{ $perf->converted_leads }} {{ __('Conv.') }}
                        </small>
                    </div>
                </div>
                <span class="badge bg-{{ $index == 0 ? 'warning' : ($index == 1 ? 'info' : 'secondary') }} fs-6">
                    #{{ $index + 1 }}
                    @if($index == 0) 
                        <i class="fas fa-trophy text-warning"></i> 
                    @elseif($index == 1)
                        <i class="fas fa-medal text-info"></i>
                    @elseif($index == 2)
                        <i class="fas fa-medal text-secondary"></i>
                    @endif
                </span>
            </li>
            @endforeach
        </ol>
        @else
        <div class="alert alert-warning text-center mb-0">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ __('No top performers yet') }}
        </div>
        @endif
        
        <div class="mt-4 p-3 bg-light rounded">
            <h6 class="mb-3"><i class="fas fa-chart-line me-1"></i> {{ __('Performance Summary') }}</h6>
            <div class="d-flex justify-content-between mb-2">
                <span>{{ __('Avg. Conversion Rate') }}</span>
                <strong class="text-success">{{ number_format($stats['avg_conversion_rate'], 1) }}%</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>{{ __('Avg. Quality Score') }}</span>
                <strong class="text-info">{{ number_format($stats['avg_quality_score'], 1) }}%</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>{{ __('Total Calls') }}</span>
                <strong class="text-primary">{{ $stats['total_calls_today'] }}</strong>
            </div>
            <div class="d-flex justify-content-between">
                <span>{{ __('Total Revenue') }}</span>
                <strong class="text-warning">{{ number_format($stats['total_revenue'] ?? 0, 2) }} EGP</strong>
            </div>
        </div>
    </div>
</div>