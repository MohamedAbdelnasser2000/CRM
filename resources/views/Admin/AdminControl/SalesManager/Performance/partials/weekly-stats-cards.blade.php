<div class="row g-3 mb-4">
    <!-- Primary Metrics Row -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-primary border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-phone-alt me-1"></i> {{ __('Total Calls') }}</p>
                        <h3 class="mb-0 fw-bold text-primary">{{ $stats['total_calls_week'] ?? 0 }}</h3>
                        <small class="text-muted">{{ __('For :period', ['period' => $stats['period_label']]) }}</small>
                    </div>
                    <div class="bg-light-primary rounded-circle p-2">
                        <i class="fas fa-headset fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-success border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-handshake me-1"></i> {{ __('Conversions') }}</p>
                        <h3 class="mb-0 fw-bold text-success">{{ $stats['total_conversions'] ?? 0 }}</h3>
                        <small class="text-muted">{{ __('Successful leads') }}</small>
                    </div>
                    <div class="bg-light-success rounded-circle p-2">
                        <i class="fas fa-chart-line fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-warning border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-percentage me-1"></i> {{ __('Avg. Conversion Rate') }}</p>
                        <h3 class="mb-0 fw-bold text-warning">{{ number_format($stats['avg_conversion_rate'] ?? 0, 1) }}%</h3>
                        <small class="text-muted">{{ __('Team average') }}</small>
                    </div>
                    <div class="bg-light-warning rounded-circle p-2">
                        <i class="fas fa-percentage fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-info border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-star me-1"></i> {{ __('Avg. Quality Score') }}</p>
                        <h3 class="mb-0 fw-bold text-info">{{ number_format($stats['avg_quality_score'] ?? 0, 1) }}%</h3>
                        <small class="text-muted">{{ __('Based on call reviews') }}</small>
                    </div>
                    <div class="bg-light-info rounded-circle p-2">
                        <i class="fas fa-star-half-alt fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Financial Metrics Row -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-danger border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-money-bill-wave me-1"></i> {{ __('Total Revenue') }}</p>
                        <h3 class="mb-0 fw-bold text-danger">{{ number_format($stats['total_revenue'] ?? 0, 2) }} EGP</h3>
                        <small class="text-muted">{{ __('Generated this week') }}</small>
                    </div>
                    <div class="bg-light-danger rounded-circle p-2">
                        <i class="fas fa-coins fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-secondary border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-hand-holding-usd me-1"></i> {{ __('Total Commission') }}</p>
                        <h3 class="mb-0 fw-bold text-secondary">{{ number_format($stats['total_commission'] ?? 0, 2) }} EGP</h3>
                        <small class="text-muted">{{ __('Agent commissions') }}</small>
                    </div>
                    <div class="bg-light-secondary rounded-circle p-2">
                        <i class="fas fa-percentage fa-2x text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-purple border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-clock me-1"></i> {{ __('Avg. Call Duration') }}</p>
                        <h3 class="mb-0 fw-bold text-purple">
                            @php
                                $avgDuration = $stats['avg_call_duration_seconds'] ?? 0;
                                $minutes = floor($avgDuration / 60);
                                $seconds = $avgDuration % 60;
                            @endphp
                            {{ sprintf('%02d:%02d', $minutes, $seconds) }}
                        </h3>
                        <small class="text-muted">{{ __('Per call average') }}</small>
                    </div>
                    <div class="bg-light-purple rounded-circle p-2">
                        <i class="fas fa-stopwatch fa-2x text-purple"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-orange border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-smile me-1"></i> {{ __('Customer Satisfaction') }}</p>
                        <h3 class="mb-0 fw-bold text-orange">
                            @if(isset($stats['avg_customer_satisfaction']) && $stats['avg_customer_satisfaction'] > 0)
                                {{ number_format($stats['avg_customer_satisfaction'], 1) }}%
                            @else
                                N/A
                            @endif
                        </h3>
                        <small class="text-muted">{{ __('Average rating') }}</small>
                    </div>
                    <div class="bg-light-orange rounded-circle p-2">
                        <i class="fas fa-grin-stars fa-2x text-orange"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Agent Metrics Row -->
    <div class="col-xl-4 col-md-6">
        <div class="card border-start border-dark border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-users me-1"></i> {{ __('Total Agents') }}</p>
                        <h3 class="mb-0 fw-bold">{{ $stats['total_agents'] ?? 0 }}</h3>
                        <small class="text-muted">{{ __('In system') }}</small>
                    </div>
                    <div class="bg-light-dark rounded-circle p-2">
                        <i class="fas fa-user-friends fa-2x text-dark"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6">
        <div class="card border-start border-success border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-user-check me-1"></i> {{ __('Active This Week') }}</p>
                        <h3 class="mb-0 fw-bold text-success">{{ $stats['agents_active_this_week'] ?? 0 }}</h3>
                        <small class="text-muted">{{ __('With calls recorded') }}</small>
                    </div>
                    <div class="bg-light-success rounded-circle p-2">
                        <i class="fas fa-user-clock fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6">
        <div class="card border-start border-danger border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1"><i class="fas fa-user-times me-1"></i> {{ __('Inactive') }}</p>
                        <h3 class="mb-0 fw-bold text-danger">{{ $stats['agents_inactive_this_week'] ?? 0 }}</h3>
                        <small class="text-muted">{{ __('No calls this week') }}</small>
                    </div>
                    <div class="bg-light-danger rounded-circle p-2">
                        <i class="fas fa-user-slash fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Week-over-Week Comparison (إذا متوفرة) -->
@if(isset($stats['prev_week_comparison']))
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-light">
            <div class="card-body py-2">
                <div class="d-flex justify-content-center gap-4 flex-wrap">
                    <small class="text-muted">
                        <i class="fas fa-chart-line me-1"></i>
                        {{ __('Calls:') }} 
                        <span class="fw-bold text-{{ $stats['prev_week_comparison']['calls_change'] >= 0 ? 'success' : 'danger' }}">
                            {{ $stats['prev_week_comparison']['calls_change'] >= 0 ? '+' : '' }}{{ $stats['prev_week_comparison']['calls_change'] }}%
                        </span>
                    </small>
                    <small class="text-muted">
                        <i class="fas fa-handshake me-1"></i>
                        {{ __('Conversions:') }} 
                        <span class="fw-bold text-{{ $stats['prev_week_comparison']['conversions_change'] >= 0 ? 'success' : 'danger' }}">
                            {{ $stats['prev_week_comparison']['conversions_change'] >= 0 ? '+' : '' }}{{ $stats['prev_week_comparison']['conversions_change'] }}%
                        </span>
                    </small>
                    <small class="text-muted">
                        <i class="fas fa-money-bill-wave me-1"></i>
                        {{ __('Revenue:') }} 
                        <span class="fw-bold text-{{ $stats['prev_week_comparison']['revenue_change'] >= 0 ? 'success' : 'danger' }}">
                            {{ $stats['prev_week_comparison']['revenue_change'] >= 0 ? '+' : '' }}{{ $stats['prev_week_comparison']['revenue_change'] }}%
                        </span>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endif