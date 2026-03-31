@extends('layouts.Dashboard')
@section('breadcrumbs')
<li class="breadcrumb-item">
    <a href="{{ route('sales.manager.dashboard') }}">{{ __('Sales Dashboard') }}</a>
</li>
<li class="breadcrumb-item active">{{ __('Weekly Performance') }}</li>
@endsection

@section('content')
<!-- Date Range Filter & Export -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-week me-2"></i>
                            {{ __('Weekly Sales Agent Performance') }}
                        </h5>
                        <small class="text-muted d-block mt-1">
                            <i class="fas fa-info-circle me-1"></i>
                            {{ __('Performance metrics for the week of :period', ['period' => $stats['period_label']]) }}
                        </small>
                    </div>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="d-flex align-items-center gap-2">
                            <label class="form-label mb-0 fw-bold">{{ __('Week Start:') }}</label>
                            <input type="date" id="weekStartFilter" class="form-control" 
                                   value="{{ $startDate->format('Y-m-d') }}" max="{{ today()->format('Y-m-d') }}">
                        </div>
                        <button id="currentWeekBtn" class="btn btn-outline-primary">
                            <i class="fas fa-calendar-check me-1"></i> {{ __('Current Week') }}
                        </button>
                        <button id="refreshWeeklyBtn" class="btn btn-primary">
                            <i class="fas fa-sync-alt me-1"></i> {{ __('Refresh') }}
                        </button>
                        <div class="vr"></div>
                        <a id="exportWeeklyPdfBtn" href="{{ route('sales.manager.performance.export.weekly.pdf', ['start_date' => $startDate->format('Y-m-d')]) }}" 
                           class="btn btn-danger" target="_blank">
                            <i class="fas fa-file-pdf me-1"></i> {{ __('Export Weekly PDF') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="weeklyLoadingOverlay" class="d-none" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center; flex-direction: column;">
    <div class="spinner-border text-light" role="status" style="width: 3rem; height: 3rem;">
        <span class="visually-hidden">Loading...</span>
    </div>
    <p id="loadingMessage" class="text-light mt-3 mb-0 fw-bold">{{ __("Loading weekly data...") }}</p>
</div>

<!-- Stats Cards Container -->
<div id="weeklyStatsContainer">
    @include('Admin.AdminControl.SalesManager.Performance.partials.weekly-stats-cards', compact('stats', 'startDate', 'endDate'))
</div>

<!-- Main Content: Table + Sidebar -->
<div class="row">
    <!-- Performance Table -->
    <div class="col-lg-8">
        <div id="weeklyTableContainer" class="card">
            @include('Admin.AdminControl.SalesManager.Performance.partials.weekly-performance-table', compact('weeklyPerformance', 'startDate', 'endDate'))
        </div>
    </div>
    
    <!-- Sidebar: Top Performers + Tips -->
    <div class="col-lg-4">
        <div id="weeklyTopAgentsContainer" class="card mb-4">
            @include('Admin.AdminControl.SalesManager.Performance.partials.weekly-top-agents', compact('topAgents', 'stats', 'startDate', 'endDate'))
        </div>
        
        @if($inactiveAgents->count() > 0)
        <div id="weeklyInactiveContainer" class="card">
            @include('Admin.AdminControl.SalesManager.Performance.partials.weekly-inactive-agents', compact('inactiveAgents', 'startDate', 'endDate'))
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const weekStartFilter = document.getElementById('weekStartFilter');
    const currentWeekBtn = document.getElementById('currentWeekBtn');
    const refreshWeeklyBtn = document.getElementById('refreshWeeklyBtn');
    const exportWeeklyPdfBtn = document.getElementById('exportWeeklyPdfBtn');
    const weeklyLoadingOverlay = document.getElementById('weeklyLoadingOverlay');
    
    function showWeeklyLoading(msg = '{{ __("Loading weekly data...") }}') {
        document.getElementById('loadingMessage').textContent = msg;
        weeklyLoadingOverlay.classList.remove('d-none');
    }
    
    function hideWeeklyLoading() {
        weeklyLoadingOverlay.classList.add('d-none');
    }
    
    function loadWeeklyData(startDate) {
        showWeeklyLoading('{{ __("Loading weekly performance data...") }}');
        
        const url = '{{ route("sales.manager.performance.weekly.ajax") }}?start_date=' + startDate;
        
        fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.html) {
                // تحديث العناصر
                document.getElementById('weeklyStatsContainer').innerHTML = data.html.statsCards;
                document.getElementById('weeklyTableContainer').innerHTML = data.html.performanceTable;
                document.getElementById('weeklyTopAgentsContainer').innerHTML = data.html.topAgentsList;
                
                const inactiveContainer = document.getElementById('weeklyInactiveContainer');
                if (inactiveContainer) {
                    inactiveContainer.innerHTML = data.html.inactiveAgentsList || '';
                }
                
                // تحديث رابط التصدير
                if (exportWeeklyPdfBtn) {
                    exportWeeklyPdfBtn.href = '{{ route("sales.manager.performance.export.weekly.pdf", ["start_date" => ":date"]) }}'.replace(':date', data.start_date);
                }
                
                hideWeeklyLoading();
                
                // رسالة نجاح
                const successMsg = document.createElement('div');
                successMsg.className = 'alert alert-success position-fixed bottom-0 end-0 m-3 p-3 shadow-lg';
                successMsg.style.zIndex = '99999';
                successMsg.innerHTML = `<div class="d-flex align-items-center">
                    <i class="fas fa-check-circle fa-2x me-3"></i>
                    <div><h5 class="mb-0 fw-bold">{{ __("Success!") }}</h5>
                    <p class="mb-0">{{ __("Weekly data loaded for") }} ${data.period_formatted}</p></div>
                </div>`;
                document.body.appendChild(successMsg);
                setTimeout(() => document.body.removeChild(successMsg), 3000);
            } else {
                hideWeeklyLoading();
                alert('{{ __("Error loading weekly data") }}');
            }
        })
        .catch(err => {
            hideWeeklyLoading();
            console.error('Weekly Fetch Error:', err);
            alert('{{ __("Error: ") }}' + err.message);
        });
    }
    
    // Event Listeners
    refreshWeeklyBtn.addEventListener('click', () => {
        const start = weekStartFilter.value;
        if (start) loadWeeklyData(start);
    });
    
    currentWeekBtn.addEventListener('click', () => {
        const today = new Date();
        const day = today.getDay() || 7;
        today.setHours(0,0,0,0);
        today.setDate(today.getDate() - day + 1); // بداية الأسبوع (إثنين)
        const start = today.toISOString().split('T')[0];
        weekStartFilter.value = start;
        loadWeeklyData(start);
    });
    
    weekStartFilter.addEventListener('change', function() {
        // تحديث رابط التصدير فقط
        if (exportWeeklyPdfBtn) {
            exportWeeklyPdfBtn.href = '{{ route("sales.manager.performance.export.weekly.pdf", ["start_date" => ":date"]) }}'.replace(':date', this.value);
        }
    });
    
    // إخفاء loading بعد التحميل الأولي
    window.addEventListener('load', () => setTimeout(hideWeeklyLoading, 300));
});
</script>
@endpush