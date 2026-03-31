@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}" class="text-decoration-none text-muted">{{ __('Sales Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.Team.index') }}" class="text-decoration-none text-muted">{{ __('Team Overview') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.team.agent-profile', $agent->uuid) }}" class="text-decoration-none text-muted">{{ $agent->name }}</a>
    </li>
    <li class="breadcrumb-item active text-dark fw-bold">{{ __('Call History') }}</li>
@endsection

@section('content')
<div class="container-fluid py-4">
    
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">{{ __('Call History') }}</h2>
            <p class="text-muted mb-0">{{ __('Detailed log of all calls made by') }} <span class="fw-bold text-primary">{{ $agent->name }}</span></p>
        </div>
        <a href="{{ route('sales.manager.team.agent-profile', $agent->uuid) }}" class="btn btn-outline-dark rounded-pill px-4 shadow-sm">
            <i class="fas fa-arrow-left me-2"></i>{{ __('Back to Profile') }}
        </a>
    </div>

    <!-- Main Content Card -->
    <div class="card border-0 shadow-sm" style="border-radius: 1.5rem; overflow: hidden;">
        
        <!-- Optional Filters Header (Visual Only for now) -->
        <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fas fa-list-ul text-dark me-2"></i>{{ __('All Calls') }}
            </h5>
            <div class="d-flex gap-2">
                <div class="input-group" style="width: 250px;">
                    <span class="input-group-text bg-light border-0 text-muted">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control bg-light border-0" placeholder="{{ __('Search lead name...') }}">
                </div>
                <button class="btn btn-light border text-dark">
                    <i class="fas fa-filter me-1"></i> {{ __('Filter') }}
                </button>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4 border-0 py-3">{{ __('Date & Time') }}</th>
                            <th class="border-0 py-3">{{ __('Lead Information') }}</th>
                            <th class="border-0 py-3">{{ __('Script') }}</th>
                            <th class="border-0 py-3">{{ __('Duration') }}</th>
                            <th class="border-0 py-3">{{ __('Outcome') }}</th>
                            <th class="border-0 py-3">{{ __('Reviews') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($calls as $call)
                        <tr>
                            <!-- Date -->
                            <td class="ps-4">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark">{{ $call->created_at->format('M d, Y') }}</span>
                                    <small class="text-muted">{{ $call->created_at->format('h:i A') }}</small>
                                </div>
                            </td>

                            <!-- Lead Info -->
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light text-dark rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $call->lead->full_name ?? __('Unknown') }}</div>
                                        <small class="text-muted">{{ $call->lead->phone ?? '---' }}</small>
                                    </div>
                                </div>
                            </td>

                            <!-- Script -->
                            <td>
                                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                    {{ $call->script->title_ar ?? $call->script->title_en ?? __('No Script') }}
                                </span>
                            </td>

                            <!-- Duration -->
                            <td>
                                <div class="d-flex align-items-center text-dark fw-medium">
                                    <i class="far fa-clock text-muted me-2"></i>
                                    {{ $call->duration_formatted ?? '00:00' }}
                                </div>
                            </td>

                            <!-- Outcome -->
                            <td>
                                @if($call->outcome)
                                    <!-- Assuming outcome_badge is an accessor or you can style it here -->
                                    <span class="badge bg-light text-dark border px-3 py-2">
                                        {{ $call->outcome }} 
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <!-- Reviews -->
                            <td>
                                @if($call->reviews->count() > 0)
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill me-2">
                                            <i class="fas fa-check-circle me-1"></i> {{ $call->reviews->count() }}
                                        </span>
                                        <small class="text-muted">{{ __('Reviewed') }}</small>
                                    </div>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-3 py-2 rounded-pill">
                                        {{ __('Pending') }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-phone-slash fa-3x text-muted opacity-25"></i>
                                </div>
                                <h5 class="text-muted fw-normal">{{ __('No calls found for this agent.') }}</h5>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="card-footer bg-white border-0 py-4 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    {{ __('Showing') }} <span class="fw-bold text-dark">{{ $calls->firstItem() }}</span> {{ __('to') }} <span class="fw-bold text-dark">{{ $calls->lastItem() }}</span> {{ __('of') }} <span class="fw-bold text-dark">{{ $calls->total() }}</span> {{ __('results') }}
                </small>
                <nav>
                    {{ $calls->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Pagination Styling to match Dark Text Theme */
    .pagination .page-link {
        color: #212529;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        margin: 0 2px;
        font-weight: 500;
    }
    .pagination .page-item.active .page-link {
        background-color: #212529;
        border-color: #212529;
        color: #fff;
    }
    .pagination .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #f8f9fa;
        border-color: #dee2e6;
    }
    .pagination .page-link:hover {
        background-color: #e9ecef;
        color: #000;
        border-color: #dee2e6;
    }

    /* Table Row Hover */
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    /* Dropdown Menu */
    .dropdown-menu {
        border-radius: 0.75rem;
        padding: 0.5rem;
    }
    .dropdown-item {
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }
    .dropdown-item:hover {
        background-color: #f1f3f5;
        color: #000;
    }
</style>
@endpush
@endsection