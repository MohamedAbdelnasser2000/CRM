@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active">{{ __('SalesManager.AssignedLeads') }}</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-user-check me-1"></i> {{ __('SalesManager.AssignedLeads') }}
            </h4>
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

           <!-- Stats Summary - New Status-Based Cards -->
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
                        <div class="card bg-purple text-white border-0" style="background-color: #3a2828;">
                            <div class="card-body p-2 text-center">
                                <h6 class="mb-0">{{ $stats['vip'] ?? 0 }}</h6>
                                <small><i class="fas fa-crown me-1"></i>{{ __('VIP') }}</small>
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
                    <label class="form-label">{{ __('SalesManager.AssignedTo') }}</label>
                    <select name="assigned_to" class="form-select">
                        <option value="">{{ __('SalesManager.AllAgents') }}</option>
                        @foreach($admins as $admin)
                            <option value="{{ $admin->id }}" {{ request('assigned_to') == $admin->id ? 'selected' : '' }}>
                                {{ $admin->name }}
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
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>{{ __('SalesManager.Student') }}</th>
                            <th>{{ __('SalesManager.Program') }}</th>
                            <th>{{ __('SalesManager.Source') }}</th>
                            <th>{{ __('SalesManager.Status') }}</th>
                            <th>{{ __('SalesManager.AssignedTo') }}</th>
                            <th>{{ __('SalesManager.CreatedAt') }}</th>
                            <th>{{ __('SalesManager.Actions') }}</th>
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
                                        —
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
                                <td>{!! $lead->status !!}</td>
                                <td>
                                    @if($lead->assignee)
                                        <span class="badge bg-primary">{{ $lead->assignee->name }}</span>
                                    @else
                                        <span class="text-muted">{{ __('Unassigned') }}</span>
                                    @endif
                                </td>
                                <td>{{ $lead->created_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button"
                                                class="btn btn-outline-primary view-lead-btn"
                                                data-lead-id="{{ $lead->id }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#leadDetailsModal"
                                                title="{{ __('SalesManager.ViewDetails') }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="{{ route('sales.manager.leads.edit', $lead) }}" class="btn btn-outline-warning" title="{{ __('SalesManager.Edit') }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('sales.manager.leads.destroy', $lead) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="{{ __('SalesManager.Delete') }}" onclick="return confirm('{{ __('SalesManager.ConfirmDeleteLead') }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">{{ __('SalesManager.NoAssignedLeadsFound') }}</td>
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
                <div class="text-center">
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

    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const leadId = button.getAttribute('data-lead-id');

        modalBody.innerHTML = `
            <div class="text-center">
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