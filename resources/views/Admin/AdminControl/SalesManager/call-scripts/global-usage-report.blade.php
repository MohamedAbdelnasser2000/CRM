@extends('layouts.dashboard')

@section('title', __('Global Call Scripts Usage Report'))

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-chart-line me-2 text-primary"></i>
                {{ __('Global Call Scripts Usage Report') }}
            </h2>
            <p class="text-muted mb-0">{{ __('Comprehensive analytics across all call scripts') }}</p>
        </div>
        <a href="{{ route('sales.manager.call-scripts.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>{{ __('Back to Scripts') }}
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('sales.manager.call-scripts.usage-report-global') }}" class="row g-3">
                <div class="col-md-4 col-lg-3">
                    <label class="form-label">{{ __('Search') }}</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="{{ __('Search by title or description...') }}" 
                           value="{{ request('search') }}">
                </div>
                
                <div class="col-md-4 col-lg-2">
                    <label class="form-label">{{ __('Status') }}</label>
                    <select name="status" class="form-select">
                        <option value="">{{ __('All') }}</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                            {{ __('Active') }}
                        </option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                            {{ __('Inactive') }}
                        </option>
                    </select>
                </div>
                
                <div class="col-md-4 col-lg-3">
                    <label class="form-label">{{ __('Course') }}</label>
                    <select name="course" class="form-select">
                        <option value="">{{ __('All Courses') }}</option>
                        @php
                            $uniqueCourses = [];
                            foreach($scripts as $script) {
                                foreach($script->courseInstances as $instance) {
                                    if($instance->course && !in_array($instance->course->id, array_column($uniqueCourses, 'id'))) {
                                        $uniqueCourses[] = [
                                            'id' => $instance->course->id,
                                            'title' => $instance->course->title_ar ?? $instance->course->title_en
                                        ];
                                    }
                                }
                            }
                        @endphp
                        @foreach($uniqueCourses as $course)
                            <option value="{{ $course['id'] }}" {{ request('course') == $course['id'] ? 'selected' : '' }}>
                                {{ $course['title'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-12 col-lg-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter me-2"></i>{{ __('Apply Filters') }}
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="window.location.href='{{ route('sales.manager.call-scripts.usage-report-global') }}'">
                        <i class="fas fa-redo me-2"></i>{{ __('Reset') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Scripts -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">{{ __('Total Scripts') }}</p>
                            <h3 class="fw-bold mb-0">{{ number_format($stats['total_scripts']) }}</h3>
                            <small class="text-success">
                                <i class="fas fa-check-circle me-1"></i>
                                {{ $stats['active_scripts'] }} {{ __('Active') }} | 
                                {{ $stats['inactive_scripts'] }} {{ __('Inactive') }}
                            </small>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-file-alt fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Usages -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">{{ __('Total Usages') }}</p>
                            <h3 class="fw-bold mb-0">{{ number_format($stats['total_usages']) }}</h3>
                            <small class="text-info">
                                <i class="fas fa-user-tie me-1"></i>
                                {{ number_format($uniqueAgents) }} {{ __('Agents') }} | 
                                {{ number_format($uniqueLeads) }} {{ __('Leads') }}
                            </small>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-phone-alt fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Conversion Rate -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">{{ __('Conversion Rate') }}</p>
                            <h3 class="fw-bold mb-0 text-success">{{ $stats['conversion_rate'] }}%</h3>
                            <small class="text-muted">
                                <i class="fas fa-check-circle text-success me-1"></i>
                                {{ number_format($stats['total_enrolled']) }} {{ __('Confirmed') }}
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
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">{{ __('Avg. Quality Score') }}</p>
                            <h3 class="fw-bold mb-0">{{ $stats['avg_quality'] }}/5</h3>
                            <small class="text-warning">
                                <i class="fas fa-chart-line me-1"></i>
                                {{ $stats['quality_completion_rate'] }}% {{ __('Completion') }}
                            </small>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-star fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <!-- Usage by Script Chart -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-chart-bar me-2 text-primary"></i>
                        {{ __('Top 10 Scripts by Usage') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div style="height: 300px; position: relative;">
                        <canvas id="scriptsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Outcomes Distribution Chart -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-chart-pie me-2 text-info"></i>
                        {{ __('Outcomes Distribution') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div style="height: 300px; position: relative;">
                        <canvas id="outcomesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Time Series Chart -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-chart-line me-2 text-success"></i>
                        {{ __('Usage Trend (Last 30 Days)') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div style="height: 200px; position: relative;">
                        <canvas id="timeSeriesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Scripts & Agents Row -->
    <div class="row g-4 mb-4">
        <!-- Top Scripts by Conversion -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-trophy me-2 text-warning"></i>
                        {{ __('Top 10 Scripts by Conversion Rate') }}
                    </h5>
                    <small class="text-muted">({{ __('Min. 5 usages') }})</small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">{{ __('Script') }}</th>
                                    <th class="text-center">{{ __('Usages') }}</th>
                                    <th class="text-center">{{ __('Enrolled') }}</th>
                                    <th class="text-center">{{ __('Rate') }}</th>
                                    <th class="text-center">{{ __('Effectiveness') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topScriptsByConversion as $script)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-{{ $script->is_active ? 'success' : 'secondary' }} me-2">
                                                {{ $script->is_active ? __('Active') : __('Inactive') }}
                                            </span>
                                            <span class="fw-medium">{{ Str::limit($script->title, 30) }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center py-3">{{ number_format($script->total_count) }}</td>
                                    <td class="text-center py-3">
                                        <span class="badge bg-success">{{ number_format($script->enrolled_count) }}</span>
                                    </td>
                                    <td class="text-center py-3">
                                        <span class="badge bg-{{ $script->conversion_rate >= 20 ? 'success' : ($script->conversion_rate >= 10 ? 'warning' : 'secondary') }}">
                                            {{ $script->conversion_rate }}%
                                        </span>
                                    </td>
                                    <td class="text-center py-3">
                                        @if($script->avg_effectiveness)
                                            <div class="progress" style="height: 8px; width: 80px; margin: 0 auto;">
                                                <div class="progress-bar bg-info" role="progressbar" 
                                                     style="width: {{ ($script->avg_effectiveness / 5) * 100 }}%" 
                                                     aria-valuenow="{{ $script->avg_effectiveness }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="5">
                                                </div>
                                            </div>
                                            <small class="d-block mt-1">{{ round($script->avg_effectiveness, 1) }}/5</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        {{ __('No data available') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Agents -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-medal me-2 text-primary"></i>
                        {{ __('Top 10 Agents') }}
                    </h5>
                    <small class="text-muted">({{ __('Min. 10 calls') }})</small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">{{ __('Agent') }}</th>
                                    <th class="text-center">{{ __('Calls') }}</th>
                                    <th class="text-center">{{ __('Enrolled') }}</th>
                                    <th class="text-center">{{ __('Rate') }}</th>
                                    <th class="text-center">{{ __('Effectiveness') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topAgents as $agent)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            @if($agent->avatar)
                                                <img src="{{ asset('storage/' . $agent->avatar) }}" 
                                                     alt="{{ $agent->name }}" 
                                                     class="rounded-circle me-2" 
                                                     width="32" 
                                                     height="32"
                                                     style="object-fit: cover;">
                                            @else
                                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                     style="width: 32px; height: 32px; font-size: 14px;">
                                                    {{ substr($agent->name, 0, 1) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-medium">{{ $agent->name }}</div>
                                                <small class="text-muted">{{ $agent->position }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center py-3">{{ number_format($agent->total_calls) }}</td>
                                    <td class="text-center py-3">
                                        <span class="badge bg-success">{{ number_format($agent->enrolled_count) }}</span>
                                    </td>
                                    <td class="text-center py-3">
                                        <span class="badge bg-{{ $agent->conversion_rate >= 20 ? 'success' : ($agent->conversion_rate >= 10 ? 'warning' : 'secondary') }}">
                                            {{ $agent->conversion_rate }}%
                                        </span>
                                    </td>
                                    <td class="text-center py-3">
                                        @if($agent->avg_effectiveness)
                                            <div class="progress" style="height: 8px; width: 80px; margin: 0 auto;">
                                                <div class="progress-bar bg-info" role="progressbar" 
                                                     style="width: {{ $agent->effectiveness_percentage }}%" 
                                                     aria-valuenow="{{ $agent->avg_effectiveness }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="5">
                                                </div>
                                            </div>
                                            <small class="d-block mt-1">{{ round($agent->avg_effectiveness, 1) }}/5</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        {{ __('No data available') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts Table -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-list me-2 text-secondary"></i>
                        {{ __('All Call Scripts') }}
                    </h5>
                    <span class="badge bg-primary">{{ number_format($scripts->total()) }} {{ __('Total') }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">{{ __('Script') }}</th>
                                    <th class="text-center">{{ __('Status') }}</th>
                                    <th>{{ __('Course') }}</th>
                                    <th class="text-center">{{ __('Created By') }}</th>
                                    <th class="text-center">{{ __('Usages') }}</th>
                                    <th class="text-center">{{ __('Avg. Quality') }}</th>
                                    <th class="text-center">{{ __('Avg. Duration') }}</th>
                                    <th class="text-center">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($scripts as $script)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-medium">{{ Str::limit($script->title, 40) }}</div>
                                        @if($script->description)
                                            <small class="text-muted d-block mt-1">
                                                {{ Str::limit($script->description, 60) }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-center py-3">
                                        <span class="badge bg-{{ $script->is_active ? 'success' : 'secondary' }}">
                                            {{ $script->is_active ? __('Active') : __('Inactive') }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        @if($script->courseInstances->count() > 0)
                                            @php
                                                $courses = $script->courseInstances->pluck('course.title_en')->filter()->take(2);
                                            @endphp
                                            @foreach($courses as $courseTitle)
                                                <span class="badge bg-info text-white mb-1">{{ $courseTitle }}</span><br>
                                            @endforeach
                                            @if($script->courseInstances->count() > 2)
                                                <small class="text-muted">+{{ $script->courseInstances->count() - 2 }} {{ __('more') }}</small>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center py-3">
                                        @if($script->createdBy)
                                            <small class="text-muted">{{ $script->createdBy->name }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center py-3">
                                        <span class="badge bg-primary">{{ number_format($script->usages_count) }}</span>
                                    </td>
                                    <td class="text-center py-3">
                                        @php
                                            $scriptAvgQuality = $script->usages->whereNotNull('quality_score')->avg('quality_score');
                                        @endphp
                                        @if($scriptAvgQuality)
                                            <div class="progress" style="height: 8px; width: 80px; margin: 0 auto;">
                                                <div class="progress-bar bg-warning" role="progressbar" 
                                                     style="width: {{ ($scriptAvgQuality / 5) * 100 }}%" 
                                                     aria-valuenow="{{ $scriptAvgQuality }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="5">
                                                </div>
                                            </div>
                                            <small class="d-block mt-1">{{ round($scriptAvgQuality, 1) }}/5</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center py-3">
                                        @php
                                            $scriptAvgDuration = $script->usages->whereNotNull('duration_seconds')->avg('duration_seconds');
                                        @endphp
                                        @if($scriptAvgDuration)
                                            <small>{{ round($scriptAvgDuration / 60, 1) }} {{ __('min') }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center py-3">
                                        <a href="{{ route('sales.manager.call-scripts.usage', $script->id) }}" 
                                           class="btn btn-sm btn-outline-primary"
                                           title="{{ __('View Details') }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        {{ __('No scripts found') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($scripts->hasPages())
                        <div class="card-footer bg-white border-top">
                            {{ $scripts->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Blocks Usage & Recent Calls Row -->
    <div class="row g-4 mb-4">
        <!-- Top Blocks Used -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-cubes me-2 text-purple"></i>
                        {{ __('Top 15 Most Used Blocks') }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">{{ __('Block') }}</th>
                                    <th>{{ __('Script') }}</th>
                                    <th class="text-center">{{ __('Type') }}</th>
                                    <th class="text-center">{{ __('Used') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($blocksUsage as $block)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-medium">{{ Str::limit($block['title'], 35) }}</div>
                                    </td>
                                    <td class="py-3">
                                        <small class="text-muted">{{ Str::limit($block['script_title'], 25) }}</small>
                                    </td>
                                    <td class="text-center py-3">
                                        <span class="badge bg-{{ $block['block_type'] === 'opening' ? 'info' : ($block['block_type'] === 'closing' ? 'success' : 'warning') }}">
                                            {{ ucfirst($block['block_type']) }}
                                        </span>
                                    </td>
                                    <td class="text-center py-3">
                                        <span class="badge bg-primary">{{ number_format($block['usage_count']) }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        {{ __('No data available') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Calls -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-history me-2 text-secondary"></i>
                        {{ __('Recent 10 Calls') }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($recentCalls as $call)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="badge bg-primary me-2">{{ $loop->iteration }}</span>
                                        <div>
                                            <div class="fw-medium">{{ $call->lead->full_name ?? __('Unknown Lead') }}</div>
                                            <small class="text-muted">
                                                {{ $call->script->title ?? __('Unknown Script') }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        @if($call->usedBy)
                                            <span class="badge bg-info">
                                                <i class="fas fa-user me-1"></i>{{ $call->usedBy->name }}
                                            </span>
                                        @endif
                                        @if($call->duration_seconds)
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-clock me-1"></i>{{ round($call->duration_seconds / 60, 1) }} {{ __('min') }}
                                            </span>
                                        @endif
                                        <span class="badge bg-{{ 
                                            $call->outcome === 'confirmed' ? 'success' : 
                                            ($call->outcome === 'interested' ? 'info' : 
                                            ($call->outcome === 'maybe' ? 'warning' : 
                                            ($call->outcome === 'rejected' ? 'danger' : 
                                            ($call->outcome === 'vip' ? 'purple' : 'secondary')))) 
                                        }}">
                                            <i class="fas fa-{{ 
                                                $call->outcome === 'confirmed' ? 'check-circle' : 
                                                ($call->outcome === 'interested' ? 'heart' : 
                                                ($call->outcome === 'maybe' ? 'clock' : 
                                                ($call->outcome === 'rejected' ? 'times-circle' : 
                                                ($call->outcome === 'vip' ? 'crown' : 'phone')))) 
                                            }} me-1"></i>
                                            {{ ucfirst($call->outcome) }}
                                        </span>
                                    </div>
                                </div>
                                <small class="text-muted text-nowrap">
                                    {{ $call->used_at ? $call->used_at->diffForHumans() : '-' }}
                                </small>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                            {{ __('No recent calls') }}
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Scripts Chart
    const scriptsCtx = document.getElementById('scriptsChart').getContext('2d');
    new Chart(scriptsCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData['scripts']['labels']) !!},
            datasets: [{
                label: '{{ __("Usage Count") }}',
                data: {!! json_encode($chartData['scripts']['values']) !!},
                backgroundColor: {!! json_encode($chartData['scripts']['colors']) !!},
                borderWidth: 0,
                borderRadius: 4,
                hoverBackgroundColor: {!! json_encode(array_map(function($c) { return $c . 'cc'; }, $chartData['scripts']['colors'])) !!}
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '{{ __("Usages") }}: ' + context.raw;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    // Outcomes Chart
    const outcomesCtx = document.getElementById('outcomesChart').getContext('2d');
    new Chart(outcomesCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($chartData['outcomes']['labels']) !!},
            datasets: [{
                data: {!! json_encode($chartData['outcomes']['values']) !!},
                backgroundColor: {!! json_encode($chartData['outcomes']['colors']) !!},
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: { padding: 15, font: { size: 12 } }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((context.raw / total) * 100);
                            return context.label + ': ' + context.raw + ' (' + percentage + '%)';
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });

    // Time Series Chart
    const timeSeriesCtx = document.getElementById('timeSeriesChart').getContext('2d');
    new Chart(timeSeriesCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['time_series']['dates']) !!},
            datasets: [{
                label: '{{ __("Daily Usage") }}',
                data: {!! json_encode($chartData['time_series']['counts']) !!},
                borderColor: '#4361ee',
                backgroundColor: 'rgba(67, 97, 238, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointRadius: 3,
                pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '{{ __("Calls") }}: ' + context.raw;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
});
</script>
@endpush

@push('styles')
<style>
    .bg-purple { background-color: #9c27b0 !important; }
    .text-purple { color: #9c27b0 !important; }
    .card { transition: transform 0.2s, box-shadow 0.2s; }
    .card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important; }
    .table-hover tbody tr:hover { background-color: rgba(67, 97, 238, 0.05); }
    .progress { transition: width 0.3s ease; }
</style>
@endpush