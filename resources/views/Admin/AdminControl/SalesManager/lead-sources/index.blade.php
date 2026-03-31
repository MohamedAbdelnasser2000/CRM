@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active">{{ __('SalesManager.LeadSources') }}</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-chart-pie me-1"></i> {{ __('SalesManager.LeadSources') }}
            </h4>
            <div class="btn-group">
                <a href="{{ route('sales.manager.lead-sources.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> {{ __('SalesManager.AddNew') }}
                </a>
                <button class="btn btn-outline-secondary" onclick="location.reload();">
                    <i class="fas fa-sync-alt me-1"></i> {{ __('SalesManager.Refresh') }}
                </button>
                <a href="{{ route('sales.manager.lead-sources.trashed') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-trash me-1"></i> {{ __('SalesManager.Trashed') }}
                </a>
            </div>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Stats Summary -->
            @php
                $totalLeads = $leadSources->sum('leads_count');
                $totalQualified = $leadSources->sum('qualified_count');
                $totalCost = $leadSources->sum('total_cost');
                $overallConversion = $totalLeads > 0 ? round(($totalQualified / $totalLeads) * 100, 2) : 0;
                $costPerLead = $totalLeads > 0 ? round($totalCost / $totalLeads, 2) : 0;
            @endphp

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $totalLeads }}</h5>
                            <small class="text-muted">{{ __('SalesManager.TotalLeads') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $totalQualified }}</h5>
                            <small>{{ __('SalesManager.QualifiedLeads') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $overallConversion }}%</h5>
                            <small>{{ __('SalesManager.OverallConversion') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ __('EGP') }} {{ number_format($costPerLead, 2) }}</h5>
                            <small>{{ __('SalesManager.CostPerLead') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Filter -->
            <form method="GET" class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">{{ __('SalesManager.Search') }}</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ __('SalesManager.SearchByName') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('SalesManager.Category') }}</label>
                    <select name="category" class="form-select">
                        <option value="">{{ __('SalesManager.AllCategories') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="fas fa-filter me-1"></i> {{ __('SalesManager.Filter') }}
                    </button>
                    <a href="{{ route('sales.manager.lead-sources.index') }}" class="btn btn-outline-secondary">
                        {{ __('SalesManager.Reset') }}
                    </a>
                </div>
            </form>

            <!-- Lead Sources Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>{{ __('SalesManager.Source') }}</th>
                            <th>{{ __('SalesManager.Leads') }}</th>
                            <th>{{ __('SalesManager.Qualified') }}</th>
                            <th>{{ __('SalesManager.Conversion') }}</th>
                            <th>{{ __('SalesManager.Cost') }} ({{ __('EGP') }})</th>
                            <th>{{ __('SalesManager.CostPerLead') }}</th>
                            <th>{{ __('SalesManager.ROI') }}</th>
                            <th>{{ __('SalesManager.Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leadSources as $source)
                            <tr>
                                <td>
                                    <strong>{{ $source->name }}</strong>
                                    @if($source->category)
                                        <br><small class="text-muted">{{ $source->category }}</small>
                                    @endif
                                </td>
                                <td>{{ $source->leads_count }}</td>
                                <td>{{ $source->qualified_count }}</td>
                                <td>
                                    @if($source->conversion_rate !== null)
                                        <span class="badge bg-{{ $source->conversion_rate >= 40 ? 'success' : ($source->conversion_rate >= 25 ? 'info' : 'warning') }} text-dark">
                                            {{ $source->conversion_rate }}%
                                        </span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ number_format($source->total_cost, 2) }}</td>
                                <td>
                                    @if($source->cost_per_lead !== null)
                                        {{ number_format($source->cost_per_lead, 2) }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if($source->roi !== null)
                                        <span class="badge bg-{{ $source->roi >= 3 ? 'success' : ($source->roi >= 1 ? 'primary' : 'warning') }} text-white">
                                            {{ $source->roi }}x
                                        </span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('sales.manager.lead-sources.edit', $source) }}" class="btn btn-outline-primary" title="{{ __('SalesManager.Edit') }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('sales.manager.lead-sources.refresh-stats', $source) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-info" title="{{ __('SalesManager.RefreshStats') }}" onclick="return confirm('{{ __('SalesManager.ConfirmRefresh') }}')">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('sales.manager.lead-sources.destroy', $source) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="{{ __('SalesManager.Delete') }}" onclick="return confirm('{{ __('SalesManager.ConfirmDelete') }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">{{ __('SalesManager.NoLeadSourcesFound') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $leadSources->appends(request()->query())->links() }}
            </div>

            <!-- Insights -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-lightbulb me-1"></i> {{ __('SalesManager.KeyInsights') }}
                </div>
                <div class="card-body">
                    <ul>
                        <li><strong>{{ __('SalesManager.BestROI') }}:</strong> WhatsApp Campaign ({{ $leadSources->where('category', 'whatsapp')->first()?->conversion_rate ?? 'N/A' }}% {{ __('SalesManager.Conversion') }}, {{ __('EGP') }} {{ $leadSources->where('category', 'whatsapp')->first()?->cost_per_lead ?? 'N/A' }}/{{ __('SalesManager.Lead') }})</li>
                        <li><strong>{{ __('SalesManager.FreeLeads') }}:</strong> Website SEO {{ __('SalesManager.Brings') }} {{ round(($leadSources->where('category', 'seo')->sum('leads_count') / max($totalLeads, 1)) * 100, 1) }}% {{ __('SalesManager.OfLeadsAtZeroCost') }}</li>
                        <li><strong>{{ __('SalesManager.Optimize') }}:</strong> {{ __('SalesManager.FacebookAdsConsiderPausing') }}</li>
                        <li><strong>{{ __('SalesManager.Scale') }}:</strong> {{ __('SalesManager.IncreaseWhatsAppBudget') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection