@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}" class="text-decoration-none">
            <i class="fas fa-home me-1"></i>{{ __('Sales Dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.call-scripts.index') }}" class="text-decoration-none">
            {{ __('Call Scripts') }}
        </a>
    </li>
    <li class="breadcrumb-item active">
        <i class="fas fa-chart-bar me-1"></i>{{ __('Usage Report') }}
    </li>
@endsection

@section('content')
<div class="container-fluid px-0">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h2 class="mb-1 fw-bold">
                                <i class="fas fa-file-alt text-primary me-2"></i>
                                {{ $script->title }}
                            </h2>
                            <p class="text-muted mb-0">
                                <i class="fas fa-info-circle me-1"></i>
                                {{ $script->description ?? __('No description available') }}
                            </p>
                            <div class="mt-2">
                                <span class="badge bg-{{ $script->is_active ? 'success' : 'secondary' }}">
                                    <i class="fas fa-{{ $script->is_active ? 'check' : 'times' }} me-1"></i>
                                    {{ $script->is_active ? __('Active') : __('Inactive') }}
                                </span>
                                <span class="badge bg-info ms-2">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ __('Created:') }} {{ $script->created_at->format('M d, Y') }}
                                </span>
                                <span class="badge bg-light text-dark ms-2">
                                    <i class="fas fa-user me-1"></i>
                                    {{ $script->createdBy->name ?? 'System' }}
                                </span>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3 mt-md-0">
                            <a href="{{ route('sales.manager.call-scripts.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> {{ __('Back') }}
                            </a>
                            <a href="{{ route('sales.manager.call-scripts.edit', $script) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-1"></i> {{ __('Edit Script') }}
                            </a>
                            <button class="btn btn-outline-primary" onclick="window.location.href='{{ route('sales.manager.call-scripts.usage-report.export-pdf', $script) }}'">
                                <i class="fas fa-file-pdf me-1"></i> {{ __('Export PDF') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards Section -->
    <div class="row g-3 mb-4">
        <!-- Total Usages -->
        <div class="col-md-3 col-sm-6">
            <div class="card border-start border-4 border-primary shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fs-7">
                                <i class="fas fa-phone-volume me-1"></i>{{ __('Total Usages') }}
                            </p>
                            <h3 class="mb-0 fw-bold text-primary">{{ number_format($stats['total_usages']) }}</h3>
                            <small class="text-muted">
                                {{ __('Since creation') }}
                            </small>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-phone-volume fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Conversion Rate -->
        <div class="col-md-3 col-sm-6">
            <div class="card border-start border-4 border-success shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fs-7">
                                <i class="fas fa-percentage me-1"></i>{{ __('Conversion Rate') }}
                            </p>
                            <h3 class="mb-0 fw-bold text-success">{{ $stats['conversion_rate'] }}%</h3>
                            <small class="text-muted">
                                {{ $stats['total_enrolled'] }} {{ __('enrolled') }}
                            </small>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-percentage fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Quality --> 
        <div class="col-md-3 col-sm-6">
            <div class="card border-start border-4 border-purple shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fs-7">
                                <i class="fas fa-chart-line me-1"></i>{{ __('Avg. Effectiveness') }}
                            </p>
                            <h3 class="mb-0 fw-bold text-purple">
                                {{ $stats['avg_effectiveness'] > 0 ? $stats['avg_effectiveness'] . '/5.0' : __('N/A') }}
                            </h3>
                            <div class="progress mt-1" style="height: 6px;">
                                <div class="progress-bar bg-purple" role="progressbar" 
                                    style="width: {{ $stats['avg_effectiveness'] > 0 ? ($stats['avg_effectiveness'] / 5) * 100 : 0 }}%" 
                                    aria-valuenow="{{ $stats['avg_effectiveness'] }}" 
                                    aria-valuemin="0" 
                                    aria-valuemax="5">
                                </div>
                            </div>
                            @if($stats['with_effectiveness'] > 0)
                                <small class="text-muted">
                                    {{ $stats['with_effectiveness'] }} {{ __('rated') }}
                                </small>
                            @else
                                <small class="text-muted">
                                    {{ __('No ratings yet') }}
                                </small>
                            @endif
                        </div>
                        <div class="bg-purple bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-chart-line fa-2x text-purple"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Duration -->
        <div class="col-md-3 col-sm-6">
            <div class="card border-start border-4 border-info shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fs-7">
                                <i class="fas fa-stopwatch me-1"></i>{{ __('Avg. Duration') }}
                            </p>
                            <h3 class="mb-0 fw-bold text-info">{{ $stats['avg_duration'] }} {{ __('min') }}</h3>
                            <small class="text-muted">
                                {{ __('Per call') }}
                            </small>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-stopwatch fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quality Completion Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-warning shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fs-7">
                                <i class="fas fa-check-circle me-1"></i>{{ __('Quality Score Completion') }}
                            </p>
                            <h3 class="mb-0 fw-bold text-warning">{{ $stats['quality_completion_rate'] }}%</h3>
                            <small class="text-muted">
                                {{ $stats['with_quality_score'] }}/{{ $stats['total_usages'] }} {{ __('Rated') }}
                            </small>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-percentage fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-info shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 fs-7">
                                <i class="fas fa-star-half-alt me-1"></i>{{ __('Effectiveness Completion') }}
                            </p>
                            <h3 class="mb-0 fw-bold text-info">{{ $stats['effectiveness_completion_rate'] }}%</h3>
                            <small class="text-muted">
                                {{ $stats['with_effectiveness'] }}/{{ $stats['total_usages'] }} {{ __('Rated') }}
                            </small>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-star fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-3 mb-4">
        <!-- Usage Trend Chart -->
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-chart-line me-2 text-primary"></i>
                        {{ __('Usage Trend - Last 30 Days') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="position-relative" style="height: 350px;">
                        <canvas id="usageTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Outcomes Distribution -->
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-chart-pie me-2 text-success"></i>
                        {{ __('Outcomes Distribution') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="position-relative" style="height: 350px;">
                        <canvas id="outcomesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Additional Metrics Section -->
<div class="row g-3 mb-4">
    <!-- Average Script Effectiveness -->
    <div class="col-md-3">
        <div class="card border-purple shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-chart-line fa-3x text-purple"></i>
                </div>
                <h2 class="fw-bold text-purple">
                    {{ $stats['avg_effectiveness'] }}/5
                </h2>
                <p class="text-muted mb-0">{{ __('Avg Script Effectiveness') }}</p>
                <small class="text-purple">{{ $stats['with_effectiveness'] }} {{ __('rated') }}</small>
            </div>
        </div>
    </div>

    <!-- Average Blocks Used -->
    <div class="col-md-3">
        <div class="card border-info shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-cubes fa-3x text-info"></i>
                </div>
                <h2 class="fw-bold text-info">
                    {{ $stats['avg_blocks_used'] }}
                </h2>
                <p class="text-muted mb-0">{{ __('Avg Blocks Used') }}</p>
                <small class="text-info">{{ __('Per Call') }}</small>
            </div>
        </div>
    </div>

    <!-- Script Compliance Rate -->
    <div class="col-md-3">
        <div class="card border-success shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-check-circle fa-3x text-success"></i>
                </div>
                <h2 class="fw-bold text-success">
                    {{ $stats['script_followed_rate'] }}%
                </h2>
                <p class="text-muted mb-0">{{ __('Script Compliance') }}</p>
                <small class="text-success">{{ $stats['script_followed_count'] }}/{{ $stats['total_usages'] }}</small>
            </div>
        </div>
    </div>

    <!-- Avg Call Duration -->
    <div class="col-md-3">
        <div class="card border-primary shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-stopwatch fa-3x text-primary"></i>
                </div>
                <h2 class="fw-bold text-primary">
                    {{ $stats['avg_duration'] }}m
                </h2>
                <p class="text-muted mb-0">{{ __('Avg Call Duration') }}</p>
                <small class="text-primary">{{ __('Per Call') }}</small>
            </div>
        </div>
    </div>
</div>
    <!-- Top Agents & Blocks Usage -->
    <div class="row g-3 mb-4">
        <!-- Top Agents by Quality -->
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-medal me-2 text-warning"></i>
                        {{ __('Top Agents by Quality') }}
                    </h5>
                    <span class="badge bg-primary">{{ $uniqueAgents }} {{ __('Agents') }}</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('Agent') }}</th>
                                    <th class="text-center">{{ __('Usages') }}</th>
                                    <th class="text-center">{{ __('Quality') }}</th>
                                    <th class="text-center">{{ __('Conversion') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topAgents as $agent)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $agent->avatar ? asset('storage/' . $agent->avatar) : asset('assets/img/avatar.png') }}" 
                                                 alt="{{ $agent->name }}" 
                                                 class="rounded-circle me-2" 
                                                 width="35" 
                                                 height="35">
                                            <div>
                                                <strong>{{ $agent->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $agent->position ?? 'Agent' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge bg-info">{{ $agent->usage_count }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="badge bg-{{ $agent->performance_color }}">{{ number_format($agent->avg_quality, 1) }}/5</span>
                                            <div class="progress mt-1" style="width: 80px; height: 6px;">
                                                <div class="progress-bar bg-{{ $agent->performance_color }}" role="progressbar" 
                                                     style="width: {{ ($agent->avg_quality / 5) * 100 }}%" 
                                                     aria-valuenow="{{ $agent->avg_quality }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="5">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge bg-{{ $agent->conversion_rate >= 30 ? 'success' : ($agent->conversion_rate >= 15 ? 'warning' : 'danger') }}">
                                            {{ number_format($agent->conversion_rate, 1) }}%
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">
                                        <i class="fas fa-inbox me-2"></i>{{ __('No agent data available') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blocks Usage -->
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-cubes me-2 text-primary"></i>
                        {{ __('Most Used Blocks') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="position-relative" style="height: 350px;">
                        <canvas id="blocksUsageChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Calls & Filter Section -->
    <!-- Recent Calls & Filter Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-list me-2"></i>{{ __('Recent Usages') }}
                    <span class="badge bg-secondary ms-2">{{ number_format($usages->total()) }}</span>
                </h5>
                <div class="d-flex gap-2">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                id="agentFilter" data-bs-toggle="dropdown">
                            <i class="fas fa-filter"></i> {{ __('Filter by Agent') }}
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="agentFilter">
                            <li><a class="dropdown-item {{ !request('agent') ? 'active' : '' }}" href="?">{{ __('All Agents') }}</a></li>
                            @foreach($agents as $agent)
                            <li>
                                <a class="dropdown-item {{ request('agent') == $agent->uuid ? 'active' : '' }}" href="?agent={{ $agent->uuid }}">
                                    {{ $agent->name }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    <button class="btn btn-sm btn-outline-primary" id="refreshTable">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped table-bordered mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>{{ __('Date & Time') }}</th>
                                <th>{{ __('Agent') }}</th>
                                <th>{{ __('Lead') }}</th>
                                <th>{{ __('Course Instance') }}</th>
                                <th class="text-center">{{ __('Effectiveness') }}</th>
                                <th class="text-center">{{ __('Script Feedback') }}</th>
                                <th class="text-center">{{ __('Compliance') }}</th>
                                <th class="text-center">{{ __('Outcome') }}</th>
                                <th>{{ __('Notes') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($usages as $usage)
                            <tr>
                                <td class="align-middle">
                                    <div>
                                        <strong>{{ $usage->used_at->format('M d, Y') }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $usage->used_at->format('h:i A') }}</small>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $usage->usedBy->avatar ? asset('storage/' . $usage->usedBy->avatar) : asset('assets/img/avatar.png') }}" 
                                             alt="{{ $usage->usedBy->name }}" 
                                             class="rounded-circle me-2" 
                                             width="35" 
                                             height="35">
                                        <div>
                                            <strong>{{ $usage->usedBy->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $usage->usedBy->position ?? 'Agent' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <div>
                                        <strong>{{ $usage->lead->full_name ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $usage->lead->email ?? 'No email' }}</small>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    @if($usage->courseInstance && $usage->courseInstance->course)
                                        <span class="badge bg-primary">
                                            {{ app()->getLocale() == 'ar' ? $usage->courseInstance->course->title_ar : $usage->courseInstance->course->title_en }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                    @endif
                                </td> 
                                <td class="text-center align-middle">
                                    @if($usage->script_effectiveness)
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="badge bg-{{ $usage->script_effectiveness >= 4 ? 'success' : ($usage->script_effectiveness >= 3 ? 'primary' : ($usage->script_effectiveness >= 2 ? 'warning' : 'danger')) }}">
                                                {{ $usage->script_effectiveness }}/5
                                            </span>
                                            <div class="progress mt-1" style="width: 80px; height: 6px;">
                                                <div class="progress-bar bg-{{ $usage->script_effectiveness >= 4 ? 'success' : ($usage->script_effectiveness >= 3 ? 'primary' : ($usage->script_effectiveness >= 2 ? 'warning' : 'danger')) }}" role="progressbar" 
                                                     style="width: {{ ($usage->script_effectiveness / 5) * 100 }}%" 
                                                     aria-valuenow="{{ $usage->script_effectiveness }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="5">
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="badge bg-secondary" title="{{ __('Agent did not rate script') }}">
                                            <i class="fas fa-question"></i> {{ __('N/A') }}
                                        </span>
                                    @endif
                                </td>
                                <!-- Script Feedback Column -->
                                <td class="align-middle">
                                    @if($usage->script_feedback)
                                        <div style="max-width: 250px; white-space: normal; line-height: 1.4; font-size: 0.85rem;"
                                            title="{{ $usage->script_feedback }}">
                                            {{ Str::limit($usage->script_feedback, 100) }}
                                        </div>
                                    @else
                                        <span class="badge bg-secondary">{{ __('No feedback') }}</span>
                                    @endif
                                </td>
                                <td class="text-center align-middle">
                                    @if($usage->script_followed !== null)
                                        <span class="badge bg-{{ $usage->script_followed ? 'success' : 'danger' }}">
                                            <i class="fas fa-{{ $usage->script_followed ? 'check' : 'times' }}"></i>
                                            {{ $usage->script_followed ? __('Yes') : __('No') }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                    @endif
                                </td>
                                <td class="text-center align-middle">
                                    @php
                                        $outcomeMapping = [
                                            'confirmed' => ['bg-success', __('Enrolled')],
                                            'interested' => ['bg-info', __('Interested')],
                                            'vip' => ['bg-purple', __('VIP')],
                                            'maybe' => ['bg-warning', __('Callback')],
                                            'answer' => ['bg-primary', __('Answered')],
                                            'no_answer' => ['bg-secondary', __('No Answer')],
                                            'rejected' => ['bg-danger', __('Rejected')],
                                            // قيم التوافق مع النظام القديم
                                            'not_interested' => ['bg-danger', __('Rejected')],
                                            'callback' => ['bg-warning', __('Callback')],
                                            'enrolled' => ['bg-success', __('Enrolled')],
                                        ];
                                        
                                        $outcomeKey = $usage->outcome ?? 'rejected';
                                        $outcomeBadge = $outcomeMapping[$outcomeKey] ?? ['bg-dark', __('Unknown')];
                                    @endphp
                                    <span class="badge {{ $outcomeBadge[0] }}" title="{{ $outcomeKey }}">
                                        {{ $outcomeBadge[1] }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <div style="max-width: 250px; white-space: normal; line-height: 1.4;">
                                        {{ Str::limit($usage->notes ?? '—', 100) }}
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <div class="text-center">
                                        <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                                        <h5 class="text-muted mb-2">{{ __('No usage data found.') }}</h5>
                                        <p class="text-muted mb-3">{{ __('This script has not been used yet.') }}</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="card-footer bg-white border-top">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="text-muted">
                        {{ __('Showing') }} {{ $usages->firstItem() }} - {{ $usages->lastItem() }} 
                        {{ __('of') }} {{ $usages->total() }} {{ __('results') }}
                    </div>
                    <div>
                        {{ $usages->links() }}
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
    .card {
        transition: all 0.3s ease;
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .badge {
        font-weight: 500;
    }
    .table th {
        font-weight: 600;
        background-color: #f8f9fa;
    }
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
    .progress {
        border-radius: 3px;
    }
    img.rounded-circle {
        object-fit: cover;
    }
    .dropdown-menu .active {
        background-color: #0d6efd;
        color: white;
    }
</style>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========== 1. Usage Trend Chart - Last 30 Days ==========
    const usageTrendCtx = document.getElementById('usageTrendChart').getContext('2d');
    const trendDates = {!! json_encode($chartData['dates'] ?? []) !!};
    const trendCalls = {!! json_encode($chartData['calls'] ?? []) !!};
    
    // التحقق من وجود بيانات
    const hasTrendData = Array.isArray(trendDates) && trendDates.length > 0 && 
                         Array.isArray(trendCalls) && trendCalls.length > 0;
    
    new Chart(usageTrendCtx, {
        type: 'line',
        data: {
            labels: hasTrendData ? trendDates : ['{{ __("No Data") }}'],
            datasets: [{
                label: '{{ __("Total Usages") }}',
                data: hasTrendData ? trendCalls : [0],
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        precision: 0
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // ========== 2. Outcomes Distribution Chart ==========
    const outcomesCtx = document.getElementById('outcomesChart').getContext('2d');
    const outcomesLabels = {!! json_encode($chartData['outcomes']['labels'] ?? []) !!};
    const outcomesValues = {!! json_encode($chartData['outcomes']['values'] ?? []) !!};
    const outcomesColors = {!! json_encode($chartData['outcomes']['colors'] ?? []) !!};
    
    // التحقق من وجود بيانات
    const hasOutcomesData = Array.isArray(outcomesValues) && outcomesValues.length > 0 && 
                            outcomesValues.some(value => value > 0);
    
    new Chart(outcomesCtx, {
        type: 'doughnut',
        data: {
            labels: hasOutcomesData ? outcomesLabels : ['{{ __("No Data") }}'],
            datasets: [{
                data: hasOutcomesData ? outcomesValues : [1],
                backgroundColor: hasOutcomesData ? outcomesColors : ['#999999'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                datalabels: {
                    display: true,
                    color: '#fff',
                    formatter: (value, ctx) => {
                        const dataset = ctx.chart.data.datasets[0];
                        const sum = dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = Math.round((value / sum) * 100);
                        return percentage + '%';
                    }
                }
            },
            cutout: '65%'
        },
        plugins: [ChartDataLabels]
    });

    // ========== 3. Blocks Usage Chart ==========
    const blocksCtx = document.getElementById('blocksUsageChart').getContext('2d');
    const blocksData = {!! json_encode($blocksUsage ?? []) !!};
    const currentLocale = '{{ app()->getLocale() }}';
    
    // معالجة البيانات بشكل آمن
    let blockLabels = [];
    let blockValues = [];
    let blockColors = [];
    
    if (Array.isArray(blocksData) && blocksData.length > 0) {
        // فلترة الكتل التي لديها استخدامات
        const validBlocks = blocksData.filter(block => block && block.usage_count > 0);
        
        if (validBlocks.length > 0) {
            blockLabels = validBlocks.map(block => 
                currentLocale === 'ar' ? (block.title_ar || block.title_en || 'N/A') : (block.title_en || block.title_ar || 'N/A')
            );
            blockValues = validBlocks.map(block => block.usage_count || 0);
            
            // توليد ألوان متدرجة
            const baseColor = [76, 175, 80]; // RGB for #4CAF50
            blockColors = validBlocks.map((_, index) => {
                const factor = 0.3 + (index * 0.1);
                return `rgba(${baseColor[0]}, ${baseColor[1]}, ${baseColor[2]}, ${Math.min(factor, 1)})`;
            });
        } else {
            blockLabels = ['{{ __("No blocks used") }}'];
            blockValues = [0];
            blockColors = ['rgba(153, 153, 153, 0.7)'];
        }
    } else {
        blockLabels = ['{{ __("No blocks used") }}'];
        blockValues = [0];
        blockColors = ['rgba(153, 153, 153, 0.7)'];
    }
    
    new Chart(blocksCtx, {
        type: 'bar',
        data: {
            labels: blockLabels,
            datasets: [{
                label: '{{ __("Usage Count") }}',
                data: blockValues,
                backgroundColor: blockColors,
                borderColor: 'rgba(76, 175, 80, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.parsed.y} {{ __("uses") }}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        precision: 0
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // ========== 4. Export functions ==========
    document.getElementById('exportPDF').addEventListener('click', function() {
        alert('{{ __("PDF export functionality will be implemented.") }}');
    });

    document.getElementById('exportExcel').addEventListener('click', function() {
        alert('{{ __("Excel export functionality will be implemented.") }}');
    });

    document.getElementById('refreshTable').addEventListener('click', function() {
        location.reload();
    });
});
</script>
@endpush