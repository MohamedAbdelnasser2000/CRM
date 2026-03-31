@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}">{{ __('Sales Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Performance Dashboard') }}</li>
@endsection

@section('content')
<!-- Date Filter & Export Card -->
 <!-- Date Filter Card (مع زر التصدير الصحيح) --><div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5 class="mb-0">
                            <i class="fas fa-tachometer-alt me-2"></i>
                            {{ __('Sales Agent Performance Dashboard') }}
                        </h5>
                        <small class="text-muted d-block mt-1">
                            <i class="fas fa-info-circle me-1"></i>
                            {{ __('Comprehensive performance metrics for all sales agents with manage_call_records permission') }}
                        </small>
                    </div>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="d-flex align-items-center gap-2">
                            <label for="dateFilter" class="form-label mb-0 fw-bold">{{ __('Date:') }}</label>
                            <input type="date" id="dateFilter" class="form-control" 
                                   value="{{ $selectedDate->format('Y-m-d') }}"
                                   max="{{ today()->format('Y-m-d') }}">
                        </div>
                        <button id="todayBtn" class="btn btn-outline-primary">
                            <i class="fas fa-calendar-day me-1"></i> {{ __('Today') }}
                        </button>
                        <button id="refreshBtn" class="btn btn-primary">
                            <i class="fas fa-sync-alt me-1"></i> {{ __('Refresh Data') }}
                        </button>
                        <div class="vr"></div>
                        <!-- ✅ زر التصدير ديناميكي -->
                        <button id="exportPdfBtn" class="btn btn-danger">
                            <i class="fas fa-file-pdf me-1"></i> {{ __('Export as PDF') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="d-none" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
    <div class="card p-4 bg-white" style="min-width: 350px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
        <div class="text-center">
            <div class="spinner-grow text-danger mb-3" role="status" style="width: 3.5rem; height: 3.5rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <h5 class="mb-1 text-dark fw-bold">{{ __('Loading Performance Data') }}</h5>
            <p class="text-muted mb-0" id="loadingMessage">{{ __('Please wait while we fetch the latest metrics...') }}</p>
            <div class="progress mt-3" style="height: 6px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" style="width: 100%"></div>
            </div>
        </div>
    </div>
</div>

<!-- Key Metrics Stats Cards -->
<div id="statsCardsContainer">
    <div class="row g-3 mb-4">
        <!-- Primary Metrics Row -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-primary border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1"><i class="fas fa-phone-alt me-1"></i> {{ __('Total Calls') }}</p>
                            <h3 class="mb-0 fw-bold text-primary">{{ $stats['total_calls_today'] }}</h3>
                            <small class="text-muted">{{ __('For :date', ['date' => $selectedDate->format('M d, Y')]) }}</small>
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
                            <h3 class="mb-0 fw-bold text-success">{{ $stats['total_conversions'] }}</h3>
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
                            <h3 class="mb-0 fw-bold text-warning">{{ number_format($stats['avg_conversion_rate'], 1) }}%</h3>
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
                            <h3 class="mb-0 fw-bold text-info">{{ number_format($stats['avg_quality_score'], 1) }}%</h3>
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
                            <small class="text-muted">{{ __('Generated today') }}</small>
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
                            <h3 class="mb-0 fw-bold">{{ $stats['total_agents'] }}</h3>
                            <small class="text-muted">{{ __('With manage_call_records permission') }}</small>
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
                            <p class="text-muted mb-1"><i class="fas fa-user-check me-1"></i> {{ __('Active Today') }}</p>
                            <h3 class="mb-0 fw-bold text-success">{{ $stats['agents_with_performance'] }}</h3>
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
                            <h3 class="mb-0 fw-bold text-danger">{{ $stats['agents_without_performance'] }}</h3>
                            <small class="text-muted">{{ __('No calls today') }}</small>
                        </div>
                        <div class="bg-light-danger rounded-circle p-2">
                            <i class="fas fa-user-slash fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Agent Performance Table -->
    <div class="col-lg-8">
        <div id="performanceTableContainer" class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-list me-2"></i> {{ __('Detailed Agent Performance') }} 
                    <small class="ms-2">({{ $selectedDate->format('F d, Y') }})</small>
                </h5>
                <span class="badge bg-light text-dark fw-bold">
                    <i class="fas fa-users me-1"></i> {{ $stats['total_agents'] }} {{ __('Agents') }}
                </span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>{{ __('Agent') }}</th>
                                <th class="text-center">{{ __('Calls') }}</th>
                                <th class="text-center">{{ __('L-H') }}</th>
                                <th class="text-center">{{ __('Conv.') }}</th>
                                <th class="text-center">{{ __('Rev.') }}</th>
                                <th class="text-center">{{ __('Comm.') }}</th>
                                <th class="text-center">{{ __('C-R') }}</th>
                                <th class="text-center">{{ __('Q-S') }}</th>
                                <th class="text-center">{{ __('Avg. Dur.') }}</th>
                                <th class="text-center">{{ __('Rank') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todayPerformance as $perf)
                            <tr class="{{ $perf->total_calls == 0 ? 'table-light' : '' }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($perf->agent->avatar)
                                            <img src="{{ asset($perf->agent->avatar) }}" width="40" height="40" class="rounded-circle me-2 border">
                                        @else
                                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                                <span class="fw-bold">{{ substr($perf->agent->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                        <div>
                                            <strong>{{ $perf->agent->name }}</strong>
                                            @if($perf->total_calls == 0)
                                                <br><span class="badge bg-light text-dark mt-1"><i class="fas fa-ban me-1"></i>{{ __('No Activity') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $perf->total_calls > 0 ? 'primary' : 'secondary' }} px-3 py-2 fw-bold">
                                        {{ $perf->total_calls }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $perf->leads_handled }}</td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $perf->converted_leads > 0 ? 'success' : 'secondary' }} px-3 py-2">
                                        {{ $perf->converted_leads }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="text-{{ $perf->revenue_generated > 0 ? 'success' : 'muted' }} fw-bold">
                                        {{ number_format($perf->revenue_generated, 2) }} EGP
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="text-{{ $perf->commission_earned > 0 ? 'warning' : 'muted' }} fw-bold">
                                        {{ number_format($perf->commission_earned, 2) }} EGP
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $perf->conversion_rate >= 30 ? 'success' : ($perf->conversion_rate >= 15 ? 'warning' : 'danger') }} px-3 py-2 fw-bold">
                                        {{ number_format($perf->conversion_rate, 1) }}%
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($perf->total_calls > 0 && $perf->quality_score > 0)
                                        <div class="progress" style="height: 20px; border-radius: 10px; overflow: hidden;">
                                            <div class="progress-bar bg-{{ $perf->quality_score >= 90 ? 'success' : ($perf->quality_score >= 70 ? 'warning' : 'danger') }}" 
                                                 role="progressbar" style="width: {{ $perf->quality_score }}%" 
                                                 aria-valuenow="{{ $perf->quality_score }}" aria-valuemin="0" aria-valuemax="100">
                                                {{ $perf->quality_score }}%
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted fst-italic">{{ __('No Reviews') }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php
                                        $agentDuration = $perf->avg_call_duration_seconds ?? 0;
                                        $min = floor($agentDuration / 60);
                                        $sec = $agentDuration % 60;
                                    @endphp
                                    <span class="badge bg-info text-dark px-3 py-2">
                                        {{ sprintf('%02d:%02d', $min, $sec) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($perf->daily_rank)
                                        <span class="badge bg-{{ $perf->daily_rank == 1 ? 'warning' : 'secondary' }} text-dark px-3 py-2 fw-bold fs-6">
                                            #{{ $perf->daily_rank }}
                                            @if($perf->daily_rank == 1) 
                                                <i class="fas fa-trophy text-warning ms-1"></i> 
                                            @elseif($perf->daily_rank <= 3)
                                                <i class="fas fa-medal text-info ms-1"></i>
                                            @endif
                                        </span>
                                    @else
                                        <span class="badge bg-light text-dark px-3 py-2 fw-bold fs-6">{{ __('N/A') }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-info-circle fa-2x mb-2"></i>
                                        <h5 class="mb-1">{{ __('No Performance Data Available') }}</h5>
                                        <p class="mb-0">{{ __('No agents with manage_call_records permission found for :date', ['date' => $selectedDate->format('F d, Y')]) }}</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Performance Legend -->
                <div class="mt-4 p-3 bg-light rounded">
                    <h6 class="fw-bold mb-3"><i class="fas fa-info-circle me-1"></i> {{ __('Performance Legend') }}</h6>
                    <div class="d-flex flex-wrap gap-3">
                        <div><span class="badge bg-success me-2"></span> {{ __('Excellent (≥30% CR / ≥90% QS)') }}</div>
                        <div><span class="badge bg-warning me-2"></span> {{ __('Good (15-29% CR / 70-89% QS)') }}</div>
                        <div><span class="badge bg-danger me-2"></span> {{ __('Needs Improvement (<15% CR / <70% QS)') }}</div>
                        <div><span class="badge bg-light text-dark me-2"></span> {{ __('No Activity') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Sidebar: Top Performers & Additional Info -->
    <div class="col-lg-4">
        <!-- Top Performers -->
        <div id="topAgentsContainer" class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-crown me-2"></i> {{ __('Top Performers') }} 
                    <small class="ms-2">({{ $selectedDate->format('M d') }})</small>
                </h5>
            </div>
            <div class="card-body">
                @if($topAgents->count() > 0)
                <ol class="list-group list-group-flush">
                    @foreach($topAgents as $index => $perf)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center w-100">
                            @if($perf->agent->avatar)
                                <img src="{{ asset($perf->agent->avatar) }}" width="45" height="45" class="rounded-circle me-3 border">
                            @else
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px;">
                                    <span class="fw-bold">{{ substr($perf->agent->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <strong class="fs-5">{{ $perf->agent->name }}</strong>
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
                        <strong class="text-success">{{ number_format($stats['avg_conversion_rate'], 1) }}%</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ __('Avg. Quality Score') }}</span>
                        <strong class="text-info">{{ number_format($stats['avg_quality_score'], 1) }}%</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ __('Total Revenue') }}</span>
                        <strong class="text-danger">{{ number_format($stats['total_revenue'] ?? 0, 2) }} EGP</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>{{ __('Avg. Call Duration') }}</span>
                        <strong class="text-purple">
                            {{ sprintf('%02d:%02d', floor($stats['avg_call_duration_seconds'] / 60), $stats['avg_call_duration_seconds'] % 60) }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Inactive Agents -->
        @if($inactiveAgents->count() > 0 && $selectedDate->isToday())
        <div id="inactiveAgentsContainer" class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-user-slash me-2"></i> {{ __('Inactive Agents') }} 
                    <small class="ms-2">({{ __('Today') }})</small>
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning mb-3">
                    <i class="fas fa-bell me-1"></i> {{ __('These agents have not recorded any performance today.') }}
                </div>
                <ul class="list-group list-group-flush">
                    @foreach($inactiveAgents as $agentId)
                        @php
                            $agent = \App\Models\Admin::find($agentId);
                        @endphp
                        @if($agent)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <div class="d-flex align-items-center">
                                @if($agent->avatar)
                                    <img src="{{ asset($agent->avatar) }}" width="35" height="35" class="rounded-circle me-2 border">
                                @else
                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:35px;height:35px;">
                                        <span>{{ substr($agent->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <span class="fw-medium">{{ $agent->name }}</span>
                            </div>
                            <span class="badge bg-danger px-3 py-2">{{ __('No Activity') }}</span>
                        </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
        
        <!-- Performance Tips -->
        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0 fw-bold"><i class="fas fa-lightbulb me-2"></i> {{ __('Performance Tips') }}</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex">
                        <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                        <span>{{ __('Aim for conversion rate above 25% for top performance') }}</span>
                    </li>
                    <li class="list-group-item d-flex">
                        <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                        <span>{{ __('Quality score above 85% indicates excellent call handling') }}</span>
                    </li>
                    <li class="list-group-item d-flex">
                        <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                        <span>{{ __('Average call duration between 3-5 minutes is optimal') }}</span>
                    </li>
                    <li class="list-group-item d-flex">
                        <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                        <span>{{ __('Review low-quality calls to improve team performance') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateFilter = document.getElementById('dateFilter');
    const todayBtn = document.getElementById('todayBtn');
    const refreshBtn = document.getElementById('refreshBtn');
    const exportPdfBtn = document.getElementById('exportPdfBtn');
    const selectedDateDisplay = document.querySelector('#selectedDateDisplay');
    const loadingOverlay = document.getElementById('loadingOverlay');
    const statsCardsContainer = document.getElementById('statsCardsContainer');
    const performanceTableContainer = document.getElementById('performanceTableContainer');
    const topAgentsContainer = document.getElementById('topAgentsContainer');
    const inactiveAgentsContainer = document.getElementById('inactiveAgentsContainer');
    
    // إظهار شاشة التحميل
    function showLoading(message = '{{ __("Loading performance data...") }}') {
        document.getElementById('loadingMessage').textContent = message;
        loadingOverlay.classList.remove('d-none');
    }
    
    // إخفاء شاشة التحميل
    function hideLoading() {
        loadingOverlay.classList.add('d-none');
    }
    
    // تحديث البيانات بدون إعادة تحميل الصفحة
    function loadPerformanceData(date) {
        showLoading('{{ __("Loading comprehensive performance data for :date...", ["date" => ""]) }} ' + date);
        
        const url = '{{ route("sales.manager.performance.ajax") }}?date=' + date;
        
        fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            credentials: 'same-origin'
        })
        .then(response => response.text())
        .then(text => {
            try {
                const data = JSON.parse(text);
                
                if (data.success && data.html) {
                    // تحديث عرض التاريخ
                    if (selectedDateDisplay) {
                        selectedDateDisplay.textContent = data.selectedDateFormatted;
                    }
                    dateFilter.value = data.selectedDate;
                    
                    // تحديث الرابط لتصدير الـ PDF
                    if (exportPdfBtn) {
                        exportPdfBtn.href = '{{ route("sales.manager.performance.export.pdf", ["date" => ":date"]) }}'.replace(':date', data.selectedDate);
                    }
                    
                    // تحديث المحتويات
                    if (statsCardsContainer) statsCardsContainer.innerHTML = data.html.statsCards;
                    if (performanceTableContainer) performanceTableContainer.innerHTML = data.html.performanceTable;
                    if (topAgentsContainer) topAgentsContainer.innerHTML = data.html.topAgentsList;
                    if (inactiveAgentsContainer) inactiveAgentsContainer.innerHTML = data.html.inactiveAgentsList || '';
                    
                    hideLoading();
                    
                    // إظهار رسالة نجاح
                    const successMsg = document.createElement('div');
                    successMsg.className = 'alert alert-success position-fixed bottom-0 end-0 m-3 p-3 shadow-lg';
                    successMsg.style.zIndex = '99999';
                    successMsg.style.minWidth = '300px';
                    successMsg.innerHTML = `
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle fa-2x me-3"></i>
                            <div>
                                <h5 class="mb-0 fw-bold">{{ __("Success!") }}</h5>
                                <p class="mb-0">{{ __("Data loaded for :date", ["date" => ""]) }} ${data.selectedDateFormatted}</p>
                            </div>
                        </div>
                    `;
                    document.body.appendChild(successMsg);
                    
                    setTimeout(() => {
                        document.body.removeChild(successMsg);
                    }, 3500);
                } else {
                    hideLoading();
                    alert('{{ __("Invalid response format. Please try again.") }}');
                }
            } catch (jsonError) {
                hideLoading();
                console.error('JSON Parse Error:', jsonError);
                
                if (text.trim().startsWith('<!DOCTYPE') || text.trim().startsWith('<html')) {
                    alert('{{ __("Error: Server returned HTML instead of JSON. Please check your route configuration.") }}');
                } else {
                    alert('{{ __("Error: Invalid JSON response. Please check browser console for details.") }}');
                }
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Fetch Error:', error);
            alert('{{ __("Error loading data: ") }}' + error.message);
        });
    }
    
    // زر التحديث
    refreshBtn.addEventListener('click', function() {
        const selectedDate = dateFilter.value;
        if (!selectedDate) {
            alert('{{ __("Please select a date") }}');
            return;
        }
        loadPerformanceData(selectedDate);
    });
    
    // زر اليوم
    todayBtn.addEventListener('click', function() {
        const today = new Date().toISOString().split('T')[0];
        dateFilter.value = today;
        loadPerformanceData(today);
    });
    
    // دعم زر Enter
    dateFilter.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            refreshBtn.click();
        }
    });
    
    // تحديث التاريخ المعروض عند التغيير
    dateFilter.addEventListener('change', function() {
        const date = new Date(this.value);
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        
        if (selectedDateDisplay) {
            selectedDateDisplay.textContent = date.toLocaleDateString('en-US', options);
        }
        
        // تحديث الرابط لتصدير الـ PDF
        if (exportPdfBtn) {
            exportPdfBtn.href = '{{ route("sales.manager.performance.export.pdf", ["date" => ":date"]) }}'.replace(':date', this.value);
        }
    });
    
    // إخفاء شاشة التحميل بعد التحميل الأولي
    window.addEventListener('load', function() {
        setTimeout(() => {
            hideLoading();
        }, 300);
    });
});

// في قسم الـ JavaScript
const exportPdfBtn = document.getElementById('exportPdfBtn');

// دالة لتصدير الـ PDF حسب التاريخ المحدد
exportPdfBtn.addEventListener('click', function() {
    const selectedDate = dateFilter.value;
    
    if (!selectedDate) {
        alert('{{ __("Please select a date") }}');
        return;
    }
    
    // إنشاء الرابط ديناميكياً
    const baseUrl = '{{ url("/salesmanagerdashboard/SalesAgentPerformance/export/pdf") }}';
    const url = `${baseUrl}?date=${encodeURIComponent(selectedDate)}`;
    
    // فتح الرابط في تبويب جديد
    window.open(url, '_blank');
    
    // عرض رسالة تأكيد
    const successMsg = document.createElement('div');
    successMsg.className = 'alert alert-info position-fixed bottom-0 end-0 m-3 p-3 shadow-lg';
    successMsg.style.zIndex = '99999';
    successMsg.style.minWidth = '300px';
    successMsg.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-file-pdf fa-2x me-3 text-danger"></i>
            <div>
                <h5 class="mb-0 fw-bold">{{ __("PDF Export Started") }}</h5>
                <p class="mb-0">{{ __("Preparing report for :date...", ["date" => ""]) }}<span class="fw-bold">${selectedDate}</span></p>
            </div>
        </div>
    `;
    document.body.appendChild(successMsg);
    
    setTimeout(() => {
        document.body.removeChild(successMsg);
    }, 4000);
});

// تحديث الرابط عند تغيير التاريخ
dateFilter.addEventListener('change', function() {
    const selectedDate = this.value;
    // التاريخ سيتم استخدامه عند النقر على زر التصدير
});

// تحديث الرابط عند النقر على زر "اليوم"
todayBtn.addEventListener('click', function() {
    const today = new Date().toISOString().split('T')[0];
    dateFilter.value = today;
    // التاريخ سيتم استخدامه عند النقر على زر التصدير
});
</script>
@endpush

@push('styles')
<style>
:root {
    --primary: #4361ee;
    --success: #06d6a0;
    --danger: #ef476f;
    --warning: #ffd166;
    --info: #118ab2;
    --secondary: #6c757d;
    --dark: #212529;
    --purple: #9d4edd;
    --orange: #ff9e64;
    --light-primary: #eef2ff;
    --light-success: #e6fff5;
    --light-danger: #fff5f7;
    --light-warning: #fff9e6;
    --light-info: #e6f7ff;
    --light-secondary: #f8f9fa;
    --light-purple: #f8f0ff;
    --light-orange: #fff8f5;
    --light-dark: #f0f2f5;
}

.border-start {
    border-left-width: 4px !important;
}

.bg-light-primary { background-color: var(--light-primary); }
.bg-light-success { background-color: var(--light-success); }
.bg-light-danger { background-color: var(--light-danger); }
.bg-light-warning { background-color: var(--light-warning); }
.bg-light-info { background-color: var(--light-info); }
.bg-light-secondary { background-color: var(--light-secondary); }
.bg-light-purple { background-color: var(--light-purple); }
.bg-light-orange { background-color: var(--light-orange); }
.bg-light-dark { background-color: var(--light-dark); }

.text-purple { color: var(--purple) !important; }
.text-orange { color: var(--orange) !important; }

.card {
    transition: all 0.3s ease;
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.05);
    border: 1px solid rgba(0,0,0,0.08);
}

.card:hover {
    box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.table th {
    font-weight: 600;
    background-color: #f8f9fa;
}

.badge {
    font-weight: 600;
    padding: 0.45em 0.8em;
}

.progress {
    border-radius: 10px;
    overflow: hidden;
    height: 22px;
}

.progress-bar {
    font-size: 0.85rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
}

.list-group-item {
    border-left: 3px solid var(--primary);
}

.vr {
    height: 35px;
    align-self: center;
}

@media (max-width: 768px) {
    .vr {
        display: none;
    }
    
    .card-header h5 {
        font-size: 1.1rem;
    }
}
</style>
@endpush