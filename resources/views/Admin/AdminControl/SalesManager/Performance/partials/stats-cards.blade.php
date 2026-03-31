<div class="row">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body p-3 text-center">
                <h2 class="mb-1">{{ $stats['total_calls_today'] }}</h2>
                <p class="mb-0">{{ __('Total Calls') }}</p>
                <small class="opacity-75">{{ __('For :date', ['date' => $selectedDate->format('M d')]) }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body p-3 text-center">
                <h2 class="mb-1">{{ $stats['total_leads_handled'] }}</h2>
                <p class="mb-0">{{ __('Leads Handled') }}</p>
                <small class="opacity-75">{{ __('Unique leads') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body p-3 text-center">
                <h2 class="mb-1">{{ $stats['total_conversions'] }}</h2>
                <p class="mb-0">{{ __('Conversions') }}</p>
                <small class="opacity-75">{{ __('Successful leads') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning">
            <div class="card-body p-3 text-center">
                <h2 class="mb-1">{{ number_format($stats['avg_conversion_rate'], 1) }}%</h2>
                <p class="mb-0">{{ __('Avg. Conversion Rate') }}</p>
                <small class="opacity-75">{{ __('Team average') }}</small>
            </div>
        </div>
    </div>
</div>

<!-- إحصائيات إضافية عن الوكلاء -->
<div class="row mt-3">
    <div class="col-md-4">
        <div class="card bg-secondary text-white">
            <div class="card-body p-3 text-center">
                <h2 class="mb-1">{{ $stats['total_agents'] }}</h2>
                <p class="mb-0">{{ __('Total Agents') }}</p>
                <small class="opacity-75">{{ __('All active agents') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body p-3 text-center">
                <h2 class="mb-1">{{ $stats['agents_with_performance'] }}</h2>
                <p class="mb-0">{{ __('Active Today') }}</p>
                <small class="opacity-75">{{ __('With calls recorded') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white">
            <div class="card-body p-3 text-center">
                <h2 class="mb-1">{{ $stats['agents_without_performance'] }}</h2>
                <p class="mb-0">{{ __('Inactive') }}</p>
                <small class="opacity-75">{{ __('No calls today') }}</small>
            </div>
        </div>
    </div>
</div>