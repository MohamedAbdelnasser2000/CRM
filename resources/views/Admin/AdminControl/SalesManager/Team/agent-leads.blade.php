@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('sales.manager.Team.index') }}">{{ __('SalesManager.Team') }}</a></li>
    <li class="breadcrumb-item active">{{ $agent->name }}</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h4 class="card-title mb-0">
                    <i class="fas fa-user-tie me-1"></i> {{ $agent->name }} - {{ __('SalesManager.AgentLeads') }}
                </h4>
                <small class="text-muted">
                    <i class="fas fa-envelope me-1"></i>{{ $agent->email }} |
                    <i class="fas fa-phone me-1"></i>{{ $agent->phone }}
                </small>
            </div>
            <a href="{{ route('sales.manager.Team.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> {{ __('SalesManager.BackToTeam') }}
            </a>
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

            <!-- Agent Summary Card -->
            <div class="row mb-4">
                <div class="col-md-9">
                    <div class="row h-100">
                        <div class="col-md-4">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body p-3 text-center">
                                    <h6 class="mb-1">{{ $leads->total() }}</h6>
                                    <small class="text-muted">{{ __('SalesManager.TotalLeads') }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-primary text-white border-0 h-100">
                                <div class="card-body p-3 text-center">
                                    <h6 class="mb-1">{{ $stats['contacted'] ?? 0 }}</h6>
                                    <small>{{ __('SalesManager.Contacted') }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white border-0 h-100">
                                <div class="card-body p-3 text-center">
                                    <h6 class="mb-1">{{ $stats['converted'] ?? 0 }}</h6>
                                    <small>{{ __('SalesManager.Converted') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-2 text-center">
                            <h6 class="mb-0">{{ $stats['confirmed'] ?? 0 }}</h6>
                            <small><i class="fas fa-check-circle me-1"></i>{{ __('Confirmed') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-primary text-white border-0">
                        <div class="card-body p-2 text-center">
                            <h6 class="mb-0">{{ $stats['interested'] ?? 0 }}</h6>
                            <small><i class="fas fa-thumbs-up me-1"></i>{{ __('Interested') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card" style="background-color: #3a2828;"">
                        <div class="card-body p-2 text-center">
                            <h6 class="mb-0 text-white">{{ $stats['vip'] ?? 0 }}</h6>
                            <small><i class="fas fa-crown me-1"></i><span class="text-white">{{ __('VIP') }}</span></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-2 text-center">
                            <h6 class="mb-0">{{ $stats['maybe'] ?? 0 }}</h6>
                            <small><i class="fas fa-question-circle me-1"></i>{{ __('Maybe') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-danger text-white border-0">
                        <div class="card-body p-2 text-center">
                            <h6 class="mb-0">{{ $stats['rejected'] ?? 0 }}</h6>
                            <small><i class="fas fa-times-circle me-1"></i>{{ __('Rejected') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-secondary text-white border-0">
                        <div class="card-body p-2 text-center">
                            <h6 class="mb-0">{{ $stats['no_answer'] ?? 0 }}</h6>
                            <small><i class="fas fa-phone-slash me-1"></i>{{ __('No Answer') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Filter -->
            <form method="GET" class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">{{ __('SalesManager.Search') }}</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ __('SalesManager.SearchByNameOrPhone') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('SalesManager.Source') }}</label>
                    <select name="source" class="form-select">
                        <option value="">{{ __('SalesManager.AllSources') }}</option>
                        @foreach($leadSources as $source)
                            <option value="{{ $source->id }}" {{ request('source') == $source->id ? 'selected' : '' }}>
                                {{ app()->getLocale() == 'ar' ? $source->name_ar : $source->name_en }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('SalesManager.Status') }}</label>
                    <select name="status" class="form-select">
                        <option value="">{{ __('SalesManager.AllStatuses') }}</option>
                        @foreach($leadStatuses as $key => $label)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-filter me-1"></i> {{ __('SalesManager.Filter') }}
                    </button>
                </div>
            </form>

            <!-- Leads Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('SalesManager.Student') }}</th>
                            <th>{{ __('SalesManager.Program') }}</th>
                            <th>{{ __('SalesManager.Source') }}</th>
                            <th>{{ __('SalesManager.Status') }}</th>
                            <th>{{ __('SalesManager.NextScript') }}</th>
                            <th>{{ __('SalesManager.LastActivity') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leads as $lead)
                            <tr>
                                <td>
                                    <strong>{{ $lead->full_name }}</strong><br>
                                    <small class="text-muted">{{ $lead->phone }} | {{ $lead->email }}</small>
                                </td>
                                <td>
                                    @if($lead->preferredCourse)
                                        {{ app()->getLocale() == 'ar' ? $lead->preferredCourse->title_ar : $lead->preferredCourse->title_en }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($lead->leadSource)
                                        <span class="badge bg-info">
                                            {{ app()->getLocale() == 'ar' ? $lead->leadSource->name_ar : $lead->leadSource->name_en }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('Unknown') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($lead->status)
                                        {!! $lead->status !!}
                                    @else
                                        <span class="badge bg-secondary">{{ __('Unknown') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($lead->nextScript)
                                        <span class="badge bg-primary">
                                            {{ app()->getLocale() == 'ar' ? $lead->nextScript->title_ar : $lead->nextScript->title_en }}
                                        </span>
                                        <br>
                                        <small class="text-muted">{{ $lead->currentAssignedScript?->assigned_at?->format('d/m/Y') }}</small>
                                    @else
                                        <span class="text-muted">{{ __('Not Assigned') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($lead->lastCallRecord)
                                        <small>
                                            <i class="fas fa-clock me-1"></i>{{ $lead->lastCallRecord->ended_at?->format('d/m/Y H:i') }}<br>
                                            <span class="badge bg-{{ $lead->lastCallRecord->status == 'completed' ? 'success' : 'warning' }}">
                                                {{ $lead->lastCallRecord->status }}
                                            </span>
                                        </small>
                                    @else
                                        <span class="text-muted">{{ __('No Activity') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2"></i>
                                    <p class="mb-0">{{ __('SalesManager.NoLeadsFoundForAgent') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $leads->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal for Lead Details -->
<div class="modal fade" id="leadDetailsModal" tabindex="-1" aria-labelledby="leadDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="leadDetailsModalLabel">{{ __('SalesManager.LeadDetails') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>
            <div class="modal-body" id="leadDetailsContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">{{ __('Loading...') }}</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('leadDetailsModal');
    const modalBody = document.getElementById('leadDetailsContent');

    // عرض تفاصيل الليد
    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const leadId = button.getAttribute('data-lead-id');

        modalBody.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">{{ __('Loading...') }}</span>
                </div>
            </div>
        `;

        const url = "{{ route('sales.manager.leads.details', ['lead' => ':id']) }}".replace(':id', leadId);

        fetch(url)
            .then(response => response.json())
            .then(data => {
                modalBody.innerHTML = data.html;
            })
            .catch(error => {
                console.error('Error loading lead details:', error);
                modalBody.innerHTML = '<div class="alert alert-danger text-center">{{ __("Failed to load details.") }}</div>';
            });
    });
 
});
</script>
@endpush