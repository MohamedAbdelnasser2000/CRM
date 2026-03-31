<div class="card-header bg-success text-white">
    <h5 class="mb-0 fw-bold">
        <i class="fas fa-crown me-2"></i> {{ __('Top Performers') }}
        <small class="ms-2">({{ $startDate->format('M d') }} - {{ $endDate->format('M d') }})</small>
    </h5>
</div>
<div class="card-body">
    @if($topAgents->count() > 0)
        <ol class="list-group list-group-flush">
            @foreach($topAgents as $index => $perf)
            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center w-100">
                    @if($perf->agent->avatar ?? false)
                        <img src="{{ asset($perf->agent->avatar) }}" width="45" height="45" class="rounded-circle me-3 border">
                    @else
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px;">
                            <span class="fw-bold">{{ substr($perf->agent->name ?? 'A', 0, 1) }}</span>
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between">
                            <strong class="fs-5">{{ $perf->agent->name ?? 'Unknown' }}</strong>
                            <span class="badge bg-{{ $index == 0 ? 'warning' : ($index == 1 ? 'info' : 'secondary') }} text-dark px-3 py-2 fw-bold">
                                #{{ $index + 1 }}
                                @if($index == 0) <i class="fas fa-trophy ms-1"></i> @endif
                            </span>
                        </div>
                        <div class="mt-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span><i class="fas fa-percentage me-1"></i>{{ __('CR:') }} {{ number_format($perf->conversion_rate, 1) }}%</span>
                                <span><i class="fas fa-handshake me-1"></i>{{ __('Conv:') }} {{ $perf->converted_leads }}</span>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span><i class="fas fa-money-bill-wave me-1"></i>{{ __('Revenue:') }} {{ number_format($perf->revenue_generated, 2) }} EGP</span>
                                <span><i class="fas fa-star me-1"></i>{{ __('QS:') }} {{ $perf->quality_score }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            @endforeach
        </ol>
    @else
        <div class="alert alert-warning text-center py-4 mb-0">
            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
            <p class="mb-0">{{ __('No top performers yet') }}</p>
        </div>
    @endif
    
    <div class="mt-4 p-3 bg-light rounded">
        <h6 class="mb-3 fw-bold"><i class="fas fa-chart-pie me-1"></i> {{ __('Team Performance Summary') }}</h6>
        <div class="d-flex justify-content-between mb-2">
            <span>{{ __('Avg. Conversion Rate') }}</span>
            <strong class="text-success">{{ number_format($stats['avg_conversion_rate'] ?? 0, 1) }}%</strong>
        </div>
        <div class="d-flex justify-content-between mb-2">
            <span>{{ __('Avg. Quality Score') }}</span>
            <strong class="text-info">{{ number_format($stats['avg_quality_score'] ?? 0, 1) }}%</strong>
        </div>
        <div class="d-flex justify-content-between mb-2">
            <span>{{ __('Total Revenue') }}</span>
            <strong class="text-danger">{{ number_format($stats['total_revenue'] ?? 0, 2) }} EGP</strong>
        </div>
        <div class="d-flex justify-content-between">
            <span>{{ __('Avg. Call Duration') }}</span>
            <strong class="text-purple">
                {{ sprintf('%02d:%02d', floor(($stats['avg_call_duration_seconds'] ?? 0) / 60), ($stats['avg_call_duration_seconds'] ?? 0) % 60) }}
            </strong>
        </div>
    </div>
</div>