<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Call Script Usage Report') }} - {{ $script->title }}</title>
    <style>
        @page {
            margin: 20mm;
            size: A4 landscape;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Cairo', Arial, sans-serif;
            font-size: 9px;
            line-height: 1.5;
            color: #333;
            background-color: #fff;
            padding: 10px;
        }
        
        .container-fluid {
            width: 100%;
            max-width: 100%;
            padding: 0;
        }
        
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -5px;
        }
        
        .col-12, .col-md-3, .col-sm-6, .col-lg-6, .col-lg-8, .col-lg-4 {
            padding: 0 5px;
            width: 100%;
        }
        
        .col-md-3 {
            flex: 0 0 25%;
            max-width: 25%;
        }
        
        .col-md-6 {
            flex: 0 0 50%;
            max-width: 50%;
        }
        
        .col-sm-6 {
            flex: 0 0 50%;
            max-width: 50%;
        }
        
        .col-lg-6 {
            flex: 0 0 50%;
            max-width: 50%;
        }
        
        .col-lg-8 {
            flex: 0 0 66.666667%;
            max-width: 66.666667%;
        }
        
        .col-lg-4 {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
        }
        
        .card {
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .card-body {
            padding: 12px;
        }
        
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            padding: 10px 12px;
            font-weight: 600;
            color: #333;
            font-size: 12px;
        }
        
        h2, h3, h4, h5 {
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        h2 {
            font-size: 16px;
            color: #0d6efd;
        }
        
        h3 {
            font-size: 14px;
        }
        
        h4 {
            font-size: 12px;
        }
        
        h5 {
            font-size: 11px;
            margin-bottom: 6px;
        }
        
        p {
            margin-bottom: 6px;
            line-height: 1.5;
        }
        
        .text-muted {
            color: #6c757d;
            font-size: 9px;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 500;
            margin: 2px 0;
        }
        
        .badge.bg-success { background-color: #198754; color: #fff; }
        .badge.bg-secondary { background-color: #6c757d; color: #fff; }
        .badge.bg-info { background-color: #0dcaf0; color: #000; }
        .badge.bg-light { background-color: #f8f9fa; color: #000; }
        .badge.bg-warning { background-color: #ffc107; color: #000; }
        .badge.bg-primary { background-color: #0d6efd; color: #fff; }
        .badge.bg-danger { background-color: #dc3545; color: #fff; }
        .badge.bg-purple { background-color: #6f42c1; color: #fff; }
        
        .text-primary { color: #0d6efd; }
        .text-success { color: #198754; }
        .text-purple { color: #6f42c1; }
        .text-info { color: #0dcaf0; }
        .text-warning { color: #ffc107; }
        .text-danger { color: #dc3545; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .mb-4 { margin-bottom: 20px; }
        .mb-3 { margin-bottom: 15px; }
        .mb-2 { margin-bottom: 12px; }
        .mt-3 { margin-top: 12px; }
        
        .fs-7 { font-size: 9px; }
        .fw-bold { font-weight: 700; }
        
        .progress {
            height: 6px;
            background-color: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 5px;
        }
        
        .progress-bar {
            height: 100%;
            background-color: #6f42c1;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 9px;
        }
        
        .table thead {
            background-color: #f8f9fa;
        }
        
        .table th {
            padding: 8px;
            text-align: left;
            font-weight: bold;
            font-size: 9px;
            border: 1px solid #dee2e6;
        }
        
        .table td {
            padding: 6px;
            font-size: 9px;
            border: 1px solid #dee2e6;
            vertical-align: middle;
        }
        
        .table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .table-dark {
            background-color: #212529;
            color: #fff;
        }
        
        .table-dark th {
            background-color: #343a40;
            color: #fff;
        }
        
        .rounded-circle {
            border-radius: 50%;
            width: 30px;
            height: 30px;
            background-color: #dee2e6;
        }
        
        .d-flex {
            display: flex;
        }
        
        .align-items-center {
            align-items: center;
        }
        
        .justify-content-between {
            justify-content: space-between;
        }
        
        .me-2 {
            margin-right: 10px;
        }
        
        .gap-2 {
            gap: 8px;
        }
        
        .btn {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 10px;
            margin: 2px;
        }
        
        .btn-outline-secondary {
            border: 1px solid #6c757d;
            color: #6c757d;
        }
        
        .btn-warning {
            background-color: #ffc107;
            color: #000;
            border: 1px solid #ffc107;
        }
        
        .btn-outline-primary {
            border: 1px solid #0d6efd;
            color: #0d6efd;
        }
        
        .bg-primary { background-color: #0d6efd !important; }
        .bg-success { background-color: #198754 !important; }
        .bg-purple { background-color: #6f42c1 !important; }
        .bg-info { background-color: #0dcaf0 !important; }
        .bg-warning { background-color: #ffc107 !important; }
        .bg-danger { background-color: #dc3545 !important; }
        
        .bg-opacity-10 {
            opacity: 0.1;
        }
        
        .p-3 {
            padding: 12px !important;
        }
        
        .p-4 {
            padding: 16px !important;
        }
        
        .border-start {
            border-left: 4px solid #0d6efd !important;
        }
        
        .border-4 {
            border-width: 4px !important;
        }
        
        .shadow-sm {
            box-shadow: 0 2px 4px rgba(0,0,0,0.05) !important;
        }
        
        .h-100 {
            height: 100%;
        }
        
        .position-relative {
            position: relative;
        }
        
        /* Chart replacement styles */
        .chart-replacement {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            min-height: 140px;
            display: flex;
            flex-direction: column;
        }
        
        .chart-title {
            font-weight: 600;
            color: #495057;
            margin-bottom: 10px;
            font-size: 10px;
            text-align: center;
        }
        
        .chart-summary {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .chart-summary-item {
            display: flex;
            justify-content: space-between;
            width: 100%;
            padding: 4px 0;
            border-bottom: 1px solid #e9ecef;
            font-size: 9px;
        }
        
        .chart-summary-item:last-child {
            border-bottom: none;
        }
        
        .chart-summary-label {
            font-weight: 500;
            color: #6c757d;
        }
        
        .chart-summary-value {
            font-weight: 700;
            color: #0d6efd;
        }
        
        .chart-bar {
            background-color: #4CAF50;
            height: 12px;
            border-radius: 6px;
            margin: 3px 0;
            position: relative;
            overflow: hidden;
        }
        
        .chart-bar-label {
            position: absolute;
            left: 6px;
            top: 1px;
            font-size: 8px;
            color: white;
            font-weight: bold;
        }
        
        .footer {
            text-align: center;
            font-size: 8px;
            color: #6c757d;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #dee2e6;
        }
        
        .header-section {
            text-align: center;
            padding: 15px;
            margin-bottom: 20px;
            border-bottom: 3px solid #0d6efd;
        }
        
        .header-section h1 {
            font-size: 20px;
            color: #0d6efd;
            margin-bottom: 10px;
        }
        
        .header-section h2 {
            font-size: 16px;
            color: #333;
            margin-bottom: 10px;
        }
        
        .header-section p {
            font-size: 10px;
            color: #6c757d;
            margin-bottom: 15px;
        }
        
        .report-info {
            text-align: center;
            font-size: 9px;
            color: #6c757d;
            margin-top: 10px;
        }
        
        @media print {
            body {
                padding: 0;
            }
            .card {
                page-break-inside: avoid;
            }
            .row {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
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
                                <div class="report-info mt-2">
                                    <strong>{{ __('Report Generated:') }}</strong> {{ now()->format('M d, Y h:i A') }}
                                </div>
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
                                        style="width: {{ $stats['avg_effectiveness'] > 0 ? ($stats['avg_effectiveness'] / 5) * 100 : 0 }}%">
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
            <!-- Usage Trend Chart - Replaced with static summary -->
            <div class="col-lg-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-chart-line me-2 text-primary"></i>
                            {{ __('Usage Trend - Last 30 Days') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-replacement">
                            <div class="chart-title">{{ __('Last 30 Days Usage Summary') }}</div>
                            <div class="chart-summary">
                                @php
                                    $totalCalls = collect($chartData['calls'] ?? [])->sum();
                                    $maxCalls = collect($chartData['calls'] ?? [])->max() ?? 0;
                                    $avgCalls = count($chartData['calls'] ?? []) > 0 ? round($totalCalls / count($chartData['calls']), 1) : 0;
                                @endphp
                                <div class="chart-summary-item">
                                    <span class="chart-summary-label">{{ __('Total Calls:') }}</span>
                                    <span class="chart-summary-value">{{ number_format($totalCalls) }}</span>
                                </div>
                                <div class="chart-summary-item">
                                    <span class="chart-summary-label">{{ __('Peak Day:') }}</span>
                                    <span class="chart-summary-value">{{ number_format($maxCalls) }} {{ __('calls') }}</span>
                                </div>
                                <div class="chart-summary-item">
                                    <span class="chart-summary-label">{{ __('Avg Daily:') }}</span>
                                    <span class="chart-summary-value">{{ $avgCalls }}</span>
                                </div>
                                <div class="chart-summary-item">
                                    <span class="chart-summary-label">{{ __('Period:') }}</span>
                                    <span class="chart-summary-value">{{ count($chartData['dates'] ?? []) }} {{ __('days') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Outcomes Distribution - Replaced with static summary -->
            <div class="col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-chart-pie me-2 text-success"></i>
                            {{ __('Outcomes Distribution') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-replacement">
                            <div class="chart-title">{{ __('Call Outcomes Breakdown') }}</div>
                            <div class="chart-summary">
                                @php
                                    $outcomes = $chartData['outcomes']['labels'] ?? [];
                                    $values = $chartData['outcomes']['values'] ?? [];
                                    $totalOutcomes = array_sum($values);
                                    $topOutcomes = array_filter(array_combine($outcomes, $values), fn($v) => $v > 0);
                                    arsort($topOutcomes);
                                    $topOutcomes = array_slice($topOutcomes, 0, 4, true);
                                @endphp
                                @foreach($topOutcomes as $label => $value)
                                    <div class="chart-summary-item">
                                        <span class="chart-summary-label">{{ $label }}:</span>
                                        <span class="chart-summary-value">
                                            {{ $value }} ({{ $totalOutcomes > 0 ? round(($value / $totalOutcomes) * 100, 1) : 0 }}%)
                                        </span>
                                    </div>
                                @endforeach
                                @if($totalOutcomes > 0)
                                    <div class="chart-summary-item">
                                        <span class="chart-summary-label">{{ __('Total:') }}</span>
                                        <span class="chart-summary-value">{{ $totalOutcomes }}</span>
                                    </div>
                                @endif
                            </div>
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
                                                <div class="rounded-circle me-2"></div>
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
                                                <span class="badge bg-purple">{{ number_format($agent->avg_quality, 1) }}/5</span>
                                                <div class="progress mt-1" style="width: 80px; height: 6px;">
                                                    <div class="progress-bar bg-purple" role="progressbar"
                                                        style="width: {{ ($agent->avg_quality / 5) * 100 }}%">
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
                                            <span class="badge bg-success">{{ number_format($agent->conversion_rate, 1) }}%</span>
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

            <!-- Blocks Usage - Replaced with static bar chart -->
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-cubes me-2 text-primary"></i>
                            {{ __('Most Used Blocks') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-replacement">
                            <div class="chart-title">{{ __('Top 5 Most Used Blocks') }}</div>
                            <div class="chart-summary" style="gap: 8px; display: flex; flex-direction: column;">
                                @php
                                    $currentLocale = app()->getLocale();
                                    $topBlocks = $blocksUsage->filter(fn($b) => $b['usage_count'] > 0)->take(5);
                                    $maxCount = $topBlocks->max('usage_count') ?? 1;
                                @endphp
                                @forelse($topBlocks as $block)
                                    <div style="width: 100%;">
                                        <div class="chart-summary-item" style="border-bottom: none; margin-bottom: 3px;">
                                            <span class="chart-summary-label" style="max-width: 140px; overflow: hidden; text-overflow: ellipsis;">
                                                {{ $currentLocale == 'ar' ? ($block['title_ar'] ?? $block['title_en'] ?? 'N/A') : ($block['title_en'] ?? $block['title_ar'] ?? 'N/A') }}
                                            </span>
                                            <span class="chart-summary-value">{{ $block['usage_count'] }}</span>
                                        </div>
                                        <div class="chart-bar" style="width: {{ ($block['usage_count'] / $maxCount) * 100 }}%;">
                                            <span class="chart-bar-label">{{ $block['usage_count'] }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="chart-summary-item" style="border-bottom: none;">
                                        <span>{{ __('No blocks used yet') }}</span>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Usages -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-list me-2"></i>{{ __('Recent Usages') }}
                            <span class="badge bg-secondary ms-2">{{ number_format($usages->count()) }}</span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover table-striped table-bordered mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>{{ __('Date & Time') }}</th>
                                    <th>{{ __('Agent') }}</th>
                                    <th>{{ __('Lead') }}</th>
                                    <th>{{ __('Course') }}</th>
                                    <th class="text-center">{{ __('Effectiveness') }}</th>
                                    <th class="text-center">{{ __('Compliance') }}</th>
                                    <th class="text-center">{{ __('Outcome') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usages as $usage)
                                    <tr>
                                        <td>
                                            <strong>{{ $usage->used_at->format('M d, Y') }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $usage->used_at->format('h:i A') }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $usage->usedBy->name ?? 'N/A' }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $usage->usedBy->position ?? 'Agent' }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $usage->lead->full_name ?? 'N/A' }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $usage->lead->email ?? 'No email' }}</small>
                                        </td>
                                        <td>
                                            @if($usage->courseInstance && $usage->courseInstance->course)
                                                <span class="badge bg-primary">
                                                    {{ app()->getLocale() == 'ar' ? $usage->courseInstance->course->title_ar : $usage->courseInstance->course->title_en }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($usage->script_effectiveness)
                                                <span class="badge bg-info">{{ $usage->script_effectiveness }}/5</span>
                                            @else
                                                <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($usage->script_followed !== null)
                                                <span class="badge bg-{{ $usage->script_followed ? 'success' : 'danger' }}">
                                                    {{ $usage->script_followed ? __('Yes') : __('No') }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @php
                                                $outcomeMapping = [
                                                    'confirmed' => ['bg-success', __('Enrolled')],
                                                    'interested' => ['bg-info', __('Interested')],
                                                    'vip' => ['bg-purple', __('VIP')],
                                                    'maybe' => ['bg-warning', __('Callback')],
                                                    'answer' => ['bg-primary', __('Answered')],
                                                    'no_answer' => ['bg-secondary', __('No Answer')],
                                                    'rejected' => ['bg-danger', __('Rejected')],
                                                ];
                                                $outcomeKey = $usage->outcome ?? 'rejected';
                                                $outcomeBadge = $outcomeMapping[$outcomeKey] ?? ['bg-dark', __('Unknown')];
                                            @endphp
                                            <span class="badge {{ $outcomeBadge[0] }}">
                                                {{ $outcomeBadge[1] }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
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
            </div>
        </div>
    </div>

    <div class="footer">
        <p>{{ __('Generated by') }} {{ config('app.name') }} - {{ now()->format('M d, Y h:i A') }}</p>
    </div>
</body>
</html>