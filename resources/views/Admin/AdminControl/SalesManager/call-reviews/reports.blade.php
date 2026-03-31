@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}">{{ __('Sales Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.call-reviews.index') }}">{{ __('Call Reviews') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Reports') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-1 fw-bold">
                                <i class="fas fa-chart-line text-primary me-2"></i>
                                {{ __('Call Quality Analytics') }}
                            </h2>
                            <p class="text-muted mb-0">{{ __('Comprehensive performance insights and quality metrics') }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-light border" id="refreshReports" title="{{ __('Refresh Data') }}">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                            <div class="dropdown">
                                <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-download me-1"></i> {{ __('Export') }}
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-2"></i> {{ __('PDF Report') }}</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel me-2"></i> {{ __('Excel Report') }}</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-csv me-2"></i> {{ __('CSV Export') }}</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Reviews -->
        <div class="col-xl-2 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-primary text-white">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">{{ __('Total Reviews') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ $stats['total_reviews'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Score -->
        <div class="col-xl-2 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-success text-white">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">{{ __('Avg. Score') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ number_format($stats['avg_quality_score'], 1) }}<small class="fs-6">/5</small></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resolved -->
        <div class="col-xl-2 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-info text-white">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">{{ __('Resolved') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ $stats['resolved_reviews'] }}</h3>
                            @if($stats['total_reviews'] > 0)
                                <small class="text-success">
                                    {{ round(($stats['resolved_reviews'] / $stats['total_reviews']) * 100, 1) }}%
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="col-xl-2 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-warning text-dark">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">{{ __('Pending') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ $stats['unresolved_reviews'] }}</h3>
                            @if($stats['total_reviews'] > 0)
                                <small class="text-warning">
                                    {{ round(($stats['unresolved_reviews'] / $stats['total_reviews']) * 100, 1) }}%
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Excellent -->
        <div class="col-xl-2 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-success text-white">
                            <i class="fas fa-medal"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">{{ __('Excellent') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ $stats['high_quality_reviews'] }}</h3>
                            @if($stats['total_reviews'] > 0)
                                <small class="text-success">
                                    {{ round(($stats['high_quality_reviews'] / $stats['total_reviews']) * 100, 1) }}%
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Poor -->
        <div class="col-xl-2 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-danger text-white">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">{{ __('Poor') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ $stats['low_quality_reviews'] }}</h3>
                            @if($stats['total_reviews'] > 0)
                                <small class="text-danger">
                                    {{ round(($stats['low_quality_reviews'] / $stats['total_reviews']) * 100, 1) }}%
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="row g-4">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Filter Section -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-filter me-2"></i>{{ __('Filter & Search') }}</h6>
                </div>
                <div class="card-body p-3">
                    <form method="GET" action="{{ route('sales.manager.call-reviews.reports') }}" class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">{{ __('Agent') }}</label>
                            <select class="form-select form-select-sm" name="agent">
                                <option value="">{{ __('All Agents') }}</option>
                                @foreach($agents as $agent)
                                    <option value="{{ $agent->uuid }}" {{ request('agent') == $agent->uuid ? 'selected' : '' }}>
                                        {{ $agent->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">{{ __('Reviewer') }}</label>
                            <select class="form-select form-select-sm" name="reviewer">
                                <option value="">{{ __('All Reviewers') }}</option>
                                @foreach($reviewers as $reviewer)
                                    <option value="{{ $reviewer->uuid }}" {{ request('reviewer') == $reviewer->uuid ? 'selected' : '' }}>
                                        {{ $reviewer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">{{ __('From') }}</label>
                            <input type="date" class="form-control form-control-sm" name="date_from" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">{{ __('To') }}</label>
                            <input type="date" class="form-control form-control-sm" name="date_to" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">{{ __('Score') }}</label>
                            <select class="form-select form-select-sm" name="quality_range">
                                <option value="">{{ __('All') }}</option>
                                <option value="excellent" {{ request('quality_range') == 'excellent' ? 'selected' : '' }}>4-5 ★</option>
                                <option value="good" {{ request('quality_range') == 'good' ? 'selected' : '' }}>3-3.9 ★</option>
                                <option value="average" {{ request('quality_range') == 'average' ? 'selected' : '' }}>2-2.9 ★</option>
                                <option value="poor" {{ request('quality_range') == 'poor' ? 'selected' : '' }}>0-1.9 ★</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-search me-1"></i> {{ __('Apply Filters') }}
                            </button>
                            <a href="{{ route('sales.manager.call-reviews.reports') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-times me-1"></i> {{ __('Clear') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-chart-line me-2"></i>{{ __('Quality Trends') }}</h6>
                </div>
                <div class="card-body p-3">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="chart-container" style="position: relative; height: 280px;">
                                <canvas id="qualityTrendChart"></canvas>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="chart-container" style="position: relative; height: 280px;">
                                <canvas id="qualityDistributionChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Reviews Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2"></i>{{ __('Recent Reviews') }}</h6>
                    <span class="badge bg-secondary">{{ $reviews->total() }} {{ __('Total') }}</span>
                </div>
                <div class="card-body p-0">
                    @if($reviews->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">{{ __('No reviews found.') }}</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3 py-2">{{ __('Date') }}</th>
                                        <th class="px-3 py-2">{{ __('Agent') }}</th>
                                        <th class="px-3 py-2">{{ __('Lead') }}</th>
                                        <th class="px-3 py-2">{{ __('Score') }}</th>
                                        <th class="px-3 py-2">{{ __('Status') }}</th>
                                        <th class="px-3 py-2 text-end">{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reviews as $review)
                                        <tr>
                                            <td class="px-3 py-2">
                                                <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                                            </td>
                                            <td class="px-3 py-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-xs me-2"> 
                                                        <img src="{{ $review->callRecord->agent->avatar ? asset('storage/' . $review->callRecord->agent->avatar) : asset('assets/images/default-avatar.png') }}" 
                                                            alt="{{ $review->callRecord->agent->name }}" 
                                                            class="avatar-img rounded-circle border"
                                                            onerror="this.src='{{ asset('assets/images/default-avatar.png') }}'">
                                                    </div>
                                                    <small>{{ $review->callRecord->agent->name }}</small>
                                                </div>
                                            </td>
                                            <td class="px-3 py-2">
                                                <small>{{ Str::limit($review->callRecord->lead->full_name, 20) }}</small>
                                            </td>
                                            <td class="px-3 py-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2 fw-bold text-primary" style="font-size: 0.85rem;">
                                                        {{ number_format($review->quality_score, 1) }}
                                                    </span>
                                                    <div class="progress" style="width: 80px; height: 6px;">
                                                        <div class="progress-bar bg-primary" 
                                                             role="progressbar" 
                                                             style="width: {{ ($review->quality_score / 5) * 100 }}%">
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-2">
                                                @if($review->is_resolved)
                                                    <span class="badge bg-success-subtle text-success">
                                                        <i class="fas fa-check-circle me-1"></i>{{ __('Resolved') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-warning">
                                                        <i class="fas fa-clock me-1"></i>{{ __('Pending') }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-2 text-end">
                                                <a href="{{ route('sales.manager.call-reviews.review', $review->callRecord) }}" 
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="{{ __('View Details') }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if(!$review->is_resolved)
                                                    <button type="button" 
                                                            class="btn btn-sm btn-success mark-resolved-btn"
                                                            data-review-id="{{ $review->id }}"
                                                            title="{{ __('Mark as Resolved') }}">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="card-footer bg-light py-3">
                            {{ $reviews->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Agent Performance -->
        <div class="col-lg-4">
            <!-- Agent Performance Summary -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-success text-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">
            <i class="fas fa-chart-bar me-2"></i>
            {{ __('Agent Performance') }}
        </h6>
        <small class="badge bg-light text-dark">
            {{ $agentPerformance->count() }} {{ __('Agents') }}
        </small>
    </div>
    <div class="card-body p-0">
        @if($agentPerformance->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                <p class="text-muted">{{ __('No performance data available.') }}</p>
            </div>
        @else
            <div class="list-group list-group-flush">
                @foreach($agentPerformance as $index => $agent)
                    <div class="list-group-item px-3 py-2 border-bottom">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-8">
                                <div class="d-flex align-items-center">
                                    <!-- الترتيب -->
                                    <div class="me-3 text-center">
                                        <span class="badge 
                                            @if($index < 3) bg-warning text-dark
                                            @elseif($index < 6) bg-info
                                            @else bg-secondary @endif 
                                            rounded-circle p-2" 
                                            style="width: 40px; height: 40px; font-size: 1rem; font-weight: bold;">
                                            {{ $index + 1 }}
                                        </span>
                                    </div>
                                    
                                    <!-- الصورة والاسم -->
                                    <div class="d-flex align-items-center flex-grow-1">
                                        <div class="avatar avatar-md me-3">
                                            <img src="{{ $agent->avatar ? asset('storage/' . $agent->avatar) : asset('assets/images/default-avatar.png') }}" 
                                                 alt="{{ $agent->name }}" 
                                                 class="avatar-img rounded-circle border"
                                                 onerror="this.src='{{ asset('assets/images/default-avatar.png') }}'">
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold" style="font-size: 0.95rem;">
                                                {{ $agent->name }}
                                            </h6>
                                            <small class="text-muted">
                                                <i class="fas fa-briefcase me-1"></i>
                                                {{ __($agent->position) }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12 col-md-4 mt-2 mt-md-0">
                                <div class="d-flex align-items-center justify-content-between">
                                    <!-- شريط التقدم الأفقي -->
                                    <div class="flex-grow-1 me-3">
                                        <div class="progress" style="height: 8px; border-radius: 4px;">
                                            <div class="progress-bar bg-{{ $agent->performance_color }}" 
                                                 role="progressbar" 
                                                 style="width: {{ $agent->progress_width }}%"
                                                 aria-valuenow="{{ $agent->avg_score }}" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="5">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- الدرجة -->
                                    <div class="text-end">
                                        <h5 class="mb-0 fw-bold text-{{ $agent->performance_color }}" 
                                            style="font-size: 1.1rem;">
                                            {{ number_format($agent->avg_score, 1) }}
                                        </h5>
                                        <small class="text-muted">
                                            <i class="fas fa-star me-1"></i>/5
                                        </small>
                                    </div>
                                </div>
                                
                                <!-- إحصائيات مصغرة -->
                                <div class="row mt-2 gx-2 small">
                                    <div class="col-4 text-center">
                                        <div class="fw-bold text-success" style="font-size: 0.85rem;"> 
                                        </div> 
                                    </div>
                                    <div class="col-4 text-center"> 
                                    </div>
                                    <div class="col-4 text-center"> 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

            <!-- Top Performers -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-warning text-dark py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-trophy me-2"></i>{{ __('Top Performers') }}</h6>
                </div>
                <div class="card-body p-0">
                    @if($topPerformers->isEmpty())
                        <p class="text-muted text-center py-3 mb-0">{{ __('No data available.') }}</p>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($topPerformers as $index => $agent)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-success me-2" style="font-size: 0.75rem;">{{ $index + 1 }}</span>
                                        <div class="avatar avatar-xs me-2">
                                            <!-- في كل مكان يتم فيه عرض الصور، استخدم هذا: -->
                                            <img src="{{ $agent->avatar ? asset('storage/' . $agent->avatar) : asset('assets/images/default-avatar.png') }}" 
                                                alt="{{ $agent->name }}" 
                                                class="avatar-img rounded-circle border"
                                                onerror="this.src='{{ asset('assets/images/default-avatar.png') }}'">
                                        </div>
                                        <span style="font-size: 0.85rem;">{{ $agent->name }}</span>
                                    </div>
                                    <span class="badge bg-primary">{{ number_format($agent->avg_score, 1) }}/5</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Needs Improvement -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-danger text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>{{ __('Needs Improvement') }}</h6>
                </div>
                <div class="card-body p-0">
                    @if($bottomPerformers->isEmpty())
                        <p class="text-muted text-center py-3 mb-0">{{ __('No data available.') }}</p>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($bottomPerformers as $index => $agent)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-danger me-2" style="font-size: 0.75rem;">{{ $index + 1 }}</span>
                                        <div class="avatar avatar-xs me-2">
                                            <!-- في كل مكان يتم فيه عرض الصور، استخدم هذا: -->
                                            <img src="{{ $agent->avatar ? asset('storage/' . $agent->avatar) : asset('assets/images/default-avatar.png') }}" 
                                                alt="{{ $agent->name }}" 
                                                class="avatar-img rounded-circle border"
                                                onerror="this.src='{{ asset('assets/images/default-avatar.png') }}'">
                                        </div>
                                        <span style="font-size: 0.85rem;">{{ $agent->name }}</span>
                                    </div>
                                    <span class="badge bg-warning text-dark">{{ number_format($agent->avg_score, 1) }}/5</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Common Issues -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-lightbulb me-2"></i>{{ __('Quick Insights') }}</h6>
                </div>
                <div class="card-body p-3">
                    <div class="alert alert-warning mb-2 p-2 small">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        {{ __('Focus on improving script adherence and objection handling') }}
                    </div>
                    <div class="alert alert-info mb-2 p-2 small">
                        <i class="fas fa-chart-line me-1"></i>
                        {{ __('Average score trend: :trend', ['trend' => number_format($stats['avg_quality_score'], 1) . '/5']) }}
                    </div>
                    <div class="alert alert-success mb-0 p-2 small">
                        <i class="fas fa-check-circle me-1"></i>
                        {{ __(':count agents need coaching', ['count' => $bottomPerformers->count()]) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Refresh Reports
    document.getElementById('refreshReports')?.addEventListener('click', function() {
        location.reload();
    });

    // Quality Trend Chart
    const qualityTrendCtx = document.getElementById('qualityTrendChart');
    if(qualityTrendCtx) {
        const trendData = @json($chartData['daily_scores'] ?? []);
        
        if(trendData.dates && trendData.dates.length > 0) {
            new Chart(qualityTrendCtx, {
                type: 'line',
                data: {
                    labels: trendData.dates,
                    datasets: [{
                        label: '{{ __("Quality Score") }}',
                        data: trendData.scores,
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        borderWidth: 3,
                        pointRadius: 4,
                        pointBackgroundColor: '#28a745',
                        pointBorderColor: '#fff',
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: '#28a745',
                        tension: 0.3,
                        fill: true,
                        cubicInterpolationMode: 'monotone'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 12
                                },
                                color: '#6c757d'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleFont: {
                                size: 14
                            },
                            bodyFont: {
                                size: 13
                            },
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.y.toFixed(2) + '/5';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 5,
                            ticks: {
                                stepSize: 1,
                                callback: function(value) {
                                    return value + '/5';
                                },
                                color: '#6c757d'
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            },
                            border: {
                                display: false
                            }
                        },
                        x: {
                            ticks: {
                                color: '#6c757d',
                                maxRotation: 45,
                                minRotation: 45
                            },
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            border: {
                                display: false
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeOutQuart'
                    }
                }
            });
        } else {
            qualityTrendCtx.parentNode.innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <p class="text-muted">{{ __('No trend data available') }}</p>
                </div>
            `;
        }
    }

    // Quality Distribution Chart
    const qualityDistCtx = document.getElementById('qualityDistributionChart');
    if(qualityDistCtx) {
        const distData = @json($chartData['quality_distribution'] ?? []);
        
        if(distData.labels && distData.labels.length > 0) {
            new Chart(qualityDistCtx, {
                type: 'doughnut',
                data: {
                    labels: distData.labels,
                    datasets: [{
                        data: distData.values,
                        backgroundColor: [
                            'rgba(40, 167, 69, 0.95)',
                            'rgba(32, 201, 151, 0.95)',
                            'rgba(255, 193, 7, 0.95)',
                            'rgba(220, 53, 69, 0.95)'
                        ],
                        borderColor: [
                            'rgba(40, 167, 69, 1)',
                            'rgba(32, 201, 151, 1)',
                            'rgba(255, 193, 7, 1)',
                            'rgba(220, 53, 69, 1)'
                        ],
                        borderWidth: 2,
                        hoverOffset: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                font: {
                                    size: 11
                                },
                                color: '#6c757d',
                                boxWidth: 12,
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleFont: {
                                size: 14
                            },
                            bodyFont: {
                                size: 13
                            },
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((context.parsed / total) * 100);
                                    return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                                }
                            }
                        }
                    },
                    cutout: '65%',
                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 1500,
                        easing: 'easeOutQuart'
                    }
                }
            });
        } else {
            qualityDistCtx.parentNode.innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                    <p class="text-muted">{{ __('No distribution data available') }}</p>
                </div>
            `;
        }
    }

    // Mark as Resolved via AJAX
    document.querySelectorAll('.mark-resolved-btn').forEach(button => {
        button.addEventListener('click', function() {
            const reviewId = this.dataset.reviewId;
            const row = this.closest('tr');
            
            if(confirm('{{ __('Are you sure you want to mark this review as resolved?') }}')) {
                fetch('{{ route('sales.manager.call-reviews.mark-as-resolved', ':id') }}'.replace(':id', reviewId), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        const statusCell = row.querySelector('td:nth-child(5)');
                        if(statusCell) {
                            statusCell.innerHTML = '<span class="badge bg-success-subtle text-success"><i class="fas fa-check-circle me-1"></i>{{ __('Resolved') }}</span>';
                        }
                        const btnGroup = this.closest('.btn-group');
                        if(btnGroup) {
                            btnGroup.remove();
                        }
                    } else {
                        showToast('{{ __("Error resolving review.") }}', 'danger');
                    }
                })
                .catch(error => {
                    showToast('{{ __("An error occurred.") }}', 'danger');
                    console.error('Error:', error);
                });
            }
        });
    });
});

// Helper: Show toast
function showToast(message, type = 'info') {
    const colors = {
        success: 'bg-success-subtle text-success',
        danger: 'bg-danger-subtle text-danger',
        warning: 'bg-warning-subtle text-warning',
        info: 'bg-info-subtle text-info'
    };
    
    const toastHTML = `
        <div class="toast align-items-center ${colors[type] || 'bg-info-subtle text-info'} border-0 mb-2" 
             role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close me-2 m-auto" 
                        data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>`;
    
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        document.body.appendChild(container);
    }
    
    container.insertAdjacentHTML('beforeend', toastHTML);
    const toastEl = container.lastElementChild;
    const toast = new bootstrap.Toast(toastEl, { 
        delay: 3000,
        animation: true
    });
    toast.show();
    
    setTimeout(() => {
        if(toastEl && toastEl.parentNode === container) {
            toastEl.remove();
        }
    }, 3500);
}
</script>
@endsection

@push('styles')
<style>
    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    
    .avatar {
        width: 36px;
        height: 36px;
    }
    .avatar-xs {
        width: 28px;
        height: 28px;
    }
    .avatar-sm {
        width: 32px;
        height: 32px;
    }
    .avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .progress {
        position: relative;
        overflow: hidden;
    }
    
    .progress-bar {
        transition: width 0.6s ease;
        font-size: 0.75rem;
    }
    
    .bg-success-subtle { background-color: rgba(40, 167, 69, 0.1) !important; }
    .bg-warning-subtle { background-color: rgba(255, 193, 7, 0.1) !important; }
    .bg-danger-subtle { background-color: rgba(220, 53, 69, 0.1) !important; }
    .bg-info-subtle { background-color: rgba(23, 162, 184, 0.1) !important; }
    
    .list-group-item {
        border-color: rgba(0, 0, 0, 0.05);
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
    
    .card {
        border-radius: 12px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .badge {
        padding: 0.4em 0.6em;
        font-size: 0.75em;
    }
    
    .chart-container {
        min-height: 250px;
    }
</style>
@endpush