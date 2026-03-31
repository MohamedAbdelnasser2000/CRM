@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}" class="text-decoration-none text-muted">{{ __('Sales Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.Team.index') }}" class="text-decoration-none text-muted">{{ __('Team Overview') }}</a>
    </li>
    <li class="breadcrumb-item active text-dark fw-bold">{{ __('Agent Profile') }}</li>
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="row g-4">
        
        <!-- LEFT COLUMN: Profile & Quick Stats -->
        <div class="col-lg-4">
            <!-- Profile Card -->
            <div class="card border-0 shadow-sm h-100" style="border-radius: 1.5rem;">
                <div class="card-body text-center p-0">
                    <div class="position-relative bg-light p-5 rounded-top-5">
                        <div class="avatar avatar-xxl position-absolute bottom-0 start-50 translate-middle-x border border-4 border-white rounded-circle shadow-sm bg-white">
                            @if($agent->avatar)
                                <img src="{{ $agent->avatar_url }}" class="rounded-circle" width="130" height="130" alt="{{ $agent->name }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 w-100 bg-light text-dark rounded-circle" style="font-size: 3.5rem; font-weight: 700;">
                                    {{ strtoupper(substr($agent->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="pt-5 pb-4 px-4">
                        <h4 class="fw-bold text-dark mb-1">{{ $agent->name }}</h4>
                        <p class="text-muted small mb-3">{{ $agent->position ?? __('Sales Agent') }}</p>
                        
                        <div class="d-flex justify-content-center gap-2 mb-4">
                            @foreach($agent->roles as $role)
                                <span class="badge bg-light text-dark border border-dark-subtle px-3 py-2 rounded-pill">
                                    {{ $role->name }}
                                </span>
                            @endforeach
                        </div>

                        <div class="row g-2 text-start">
                            <div class="col-12">
                                <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-2">
                                    <div class="flex-shrink-0 bg-white p-2 rounded-circle shadow-sm text-dark me-3">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">{{ __('Email') }}</small>
                                        <span class="fw-medium text-dark text-truncate d-block" style="max-width: 200px;">{{ $agent->email }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-2">
                                    <div class="flex-shrink-0 bg-white p-2 rounded-circle shadow-sm text-dark me-3">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">{{ __('Phone') }}</small>
                                        <span class="fw-medium text-dark">{{ $agent->phone ?? __('N/A') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-2">
                                    <div class="flex-shrink-0 bg-white p-2 rounded-circle shadow-sm text-dark me-3">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">{{ __('Department') }}</small>
                                        <span class="fw-medium text-dark">{{ $agent->staffProfile?->department?->name ?? __('N/A') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Performance & Data -->
        <div class="col-lg-8">
            
            <!-- Performance Summary Cards -->
            <div class="row g-3 mb-4">
                <!-- Quality Score -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center text-center p-4">
                            <div class="position-relative mb-3">
                                <svg class="circular-chart" viewBox="0 0 36 36" width="80" height="80">
                                    <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#eee" stroke-width="3" />
                                    <path class="circle" stroke-dasharray="{{ ($reviewStats['avg_quality_score'] / 5) * 100 }}, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#212529" stroke-width="3" />
                                </svg>
                                <div class="position-absolute top-50 start-50 translate-middle text-dark fw-bold">
                                    {{ number_format($reviewStats['avg_quality_score'], 1) }}
                                </div>
                            </div>
                            <h6 class="fw-bold text-dark mb-0">{{ __('Quality Score') }}</h6>
                            <small class="text-muted">/ 5.0</small>
                        </div>
                    </div>
                </div>

                <!-- Conversion Rate -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center text-center p-4">
                            <div class="mb-3 text-dark bg-light rounded-circle p-3">
                                <i class="fas fa-chart-pie fa-2x"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-0">{{ $reviewStats['conversion_rate'] }}%</h6>
                            <small class="text-muted">{{ __('Conversion Rate') }}</small>
                        </div>
                    </div>
                </div>

                <!-- Total Activity -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center text-center p-4">
                            <div class="mb-3 text-dark bg-light rounded-circle p-3">
                                <i class="fas fa-layer-group fa-2x"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-0">{{ $leadStats['total_leads'] }}</h6>
                            <small class="text-muted">{{ __('Total Leads') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Stats Grid -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-line text-dark me-2"></i>{{ __('Performance Level') }}</h5>
                            <span class="badge bg-light text-dark border border-dark border-opacity-25 px-3 py-2 rounded-pill">
                                {{ __(':level Agent', ['level' => ucfirst($performanceLevel)]) }}
                            </span>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row text-center g-3">
                                <div class="col-md-3 col-6 border-end">
                                    <h3 class="fw-bold text-dark mb-0">{{ $reviewStats['total_reviews'] }}</h3>
                                    <small class="text-muted">{{ __('Total Reviews') }}</small>
                                </div>
                                <div class="col-md-3 col-6 border-end">
                                    <h3 class="fw-bold text-dark mb-0">{{ $callStats['completed_calls'] }}</h3>
                                    <small class="text-muted">{{ __('Calls Made') }}</small>
                                </div>
                                <div class="col-md-3 col-6 border-end">
                                    <h3 class="fw-bold text-dark mb-0">{{ $leadStats['confirmed_leads'] }}</h3>
                                    <small class="text-muted">{{ __('Confirmed') }}</small>
                                </div>
                                <div class="col-md-3 col-6">
                                    <h3 class="fw-bold text-dark mb-0">{{ $agent->created_at->diffForHumans() }}</h3>
                                    <small class="text-muted">{{ __('Tenure') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Tabs -->
            <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <ul class="nav nav-pills mb-0" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active rounded-pill px-4" id="pills-calls-tab" data-bs-toggle="pill" data-bs-target="#pills-calls" type="button" role="tab">
                                <i class="fas fa-phone me-2"></i>{{ __('Recent Calls') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill px-4" id="pills-reviews-tab" data-bs-toggle="pill" data-bs-target="#pills-reviews" type="button" role="tab">
                                <i class="fas fa-star me-2"></i>{{ __('Recent Reviews') }}
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-0">
                    <div class="tab-content" id="pills-tabContent">
                        
                        <!-- Calls Tab -->
                        <div class="tab-pane fade show active" id="pills-calls" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-muted small text-uppercase">
                                        <tr>
                                            <th class="ps-4 border-0">{{ __('Date') }}</th>
                                            <th class="border-0">{{ __('Lead') }}</th>
                                            <th class="border-0">{{ __('Duration') }}</th>
                                            <th class="border-0">{{ __('Outcome') }}</th>
                                            <th class="border-0 text-end pe-4">{{ __('Status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentCalls as $call)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex flex-column">
                                                    <span class="fw-bold text-dark">{{ $call->created_at->format('M d') }}</span>
                                                    <small class="text-muted">{{ $call->created_at->format('g:i A') }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light text-dark rounded-circle p-2 me-2">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $call->lead->full_name }}</div>
                                                        <small class="text-muted">{{ $call->lead->phone }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border px-3">
                                                    <i class="fas fa-clock me-1"></i> {{ $call->duration_formatted }}
                                                </span>
                                            </td>
                                            <td>
                                                {!! $call->outcome_badge !!}
                                            </td>
                                            <td class="text-end pe-4">
                                                @if($call->reviews_count > 0)
                                                    <span class="badge bg-light text-dark border rounded-pill">
                                                        <i class="fas fa-check-circle me-1"></i> {{ $call->reviews_count }} {{ __('Reviewed') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-dark border rounded-pill">
                                                        {{ __('Pending') }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="fas fa-inbox fa-2x mb-3 opacity-50"></i>
                                                <p>{{ __('No calls recorded yet.') }}</p>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Reviews Tab -->
                        <div class="tab-pane fade" id="pills-reviews" role="tabpanel">
                            <div class="list-group list-group-flush">
                                @forelse($recentReviews as $review)
                                <div class="list-group-item px-4 py-3 border-start-0 border-end-0 border-top">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="bg-light text-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                                    <i class="fas fa-star"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between">
                                                    <h6 class="mb-0 fw-bold text-dark">{{ $review->callRecord->lead->full_name }}</h6>
                                                    <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                                </div>
                                                <p class="mb-2 text-muted small mt-1">{{ Str::limit($review->feedback, 80) }}</p>
                                                <div class="d-flex gap-2">
                                                    <span class="badge bg-light text-dark border">
                                                        {{ $review->quality_score }}/5 {{ __('Quality') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-5 text-muted">
                                    <i class="fas fa-star-half-alt fa-2x mb-3 opacity-50"></i>
                                    <p>{{ __('No reviews available yet.') }}</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3 px-4 text-center">
                    <a href="{{ route('sales.manager.team.agent-calls', $agent->uuid) }}" class="btn btn-outline-dark btn-sm rounded-pill px-4">
                        {{ __('View All History') }} <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

@push('styles')
<style>
    /* Custom Scrollbar for tables if needed */
    .table-responsive::-webkit-scrollbar {
        height: 6px;
    }
    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1; 
    }
    .table-responsive::-webkit-scrollbar-thumb {
        background: #c1c1c1; 
        border-radius: 10px;
    }
    
    /* Circular Progress Bar Styles */
    .circular-chart {
        display: block;
        margin: 0 auto;
        max-width: 100%;
        max-height: 100%;
        transform: rotate(-90deg);
    }
    .circle-bg {
        fill: none;
        stroke: #eee;
        stroke-width: 3.8;
    }
    .circle {
        fill: none;
        stroke-width: 2.8;
        stroke-linecap: round;
        animation: progress 1s ease-out forwards;
    }
    @keyframes progress {
        0% { stroke-dasharray: 0 100; }
    }

    /* Card Hover Effects */
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card:hover {
        box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.08) !important;
    }

    /* Badge Tweaks */
    .badge {
        font-weight: 500;
        letter-spacing: 0.5px;
    }
    
    /* Nav Pills - Changed to Dark Text */
    .nav-pills .nav-link {
        color: #495057;
        font-weight: 600;
    }
    .nav-pills .nav-link.active {
        background-color: #e9ecef; /* Light Grey Background */
        color: #212529; /* Black Text */
        font-weight: 700;
    }
    .nav-pills .nav-link:hover:not(.active) {
        background-color: #f8f9fa;
        color: #000;
    }
</style>
@endpush
@endsection