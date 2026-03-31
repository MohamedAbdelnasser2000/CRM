@extends('layouts.Dashboard')

@section('title', __('Payment Policies'))

@push('styles')
<style>
    .policy-type-badge {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
        font-weight: 500;
    }
    .status-switch {
        width: 40px;
        height: 22px;
        position: relative;
        display: inline-block;
    }
    .status-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .status-slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 22px;
    }
    .status-slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    input:checked + .status-slider {
        background-color: #198754;
    }
    input:checked + .status-slider:before {
        transform: translateX(18px);
    }
    .policy-card {
        transition: all 0.2s ease;
        border-left: 4px solid transparent;
    }
    .policy-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .policy-card.full_payment { border-left-color: #0d6efd; }
    .policy-card.installment_plan { border-left-color: #fd7e14; }
    .policy-card.scholarship { border-left-color: #6f42c1; }
    
    /* Floating Action Button for Mobile */
    .fab-add-policy {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 20px rgba(13, 110, 253, 0.4);
        transition: all 0.3s ease;
        z-index: 1000;
        text-decoration: none;
    }
    .fab-add-policy:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 25px rgba(13, 110, 253, 0.6);
        color: white;
    }
    .fab-add-policy i {
        font-size: 1.5rem;
    }
    
    @media (min-width: 768px) {
        .fab-add-policy {
            display: none !important;
        }
    }
    
    @media (max-width: 768px) {
        .table-responsive-stack tr {
            display: flex;
            flex-direction: column;
            margin-bottom: 1rem;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 0.75rem;
        }
        .table-responsive-stack td {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border: none;
        }
        .table-responsive-stack td::before {
            content: attr(data-label);
            font-weight: 600;
            color: #6c757d;
        }
        .header-add-btn {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    
    {{-- Breadcrumbs --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">{{ __('Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">{{ __('Accounting') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ __('Payment Policies') }}</li>
        </ol>
    </nav>

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold">{{ __('Payment Policies') }}</h4>
            <p class="text-muted mb-0">{{ __('Manage payment policies for enrollments') }}</p>
        </div>
        <div class="d-flex gap-2">
            {{-- Primary Add Button --}}
            <a href="{{ route('accounting.finance.payment-policies.create') }}" 
               class="btn btn-primary header-add-btn">
                <i class="fas fa-plus me-2"></i>{{ __('Add New Policy') }}
            </a>
            {{-- Secondary Quick Add Button --}}
            <a href="{{ route('accounting.finance.payment-policies.create') }}" 
               class="btn btn-outline-primary header-add-btn">
                <i class="fas fa-bolt me-2"></i>{{ __('Quick Add') }}
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">{{ __('Total') }}</p>
                            <h5 class="mb-0 fw-bold">{{ $stats['total'] ?? 0 }}</h5>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-layer-group fa-2x text-primary opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">{{ __('Active') }}</p>
                            <h5 class="mb-0 fw-bold text-success">{{ $stats['active'] ?? 0 }}</h5>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x text-success opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">{{ __('Full Payment') }}</p>
                            <h5 class="mb-0 fw-bold" style="color: #0d6efd">{{ $stats['full_payment'] ?? 0 }}</h5>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-credit-card fa-2x opacity-50" style="color: #0d6efd"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">{{ __('Installments') }}</p>
                            <h5 class="mb-0 fw-bold" style="color: #fd7e14">{{ $stats['installment_plan'] ?? 0 }}</h5>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-alt fa-2x opacity-50" style="color: #fd7e14"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">{{ __('Scholarships') }}</p>
                            <h5 class="mb-0 fw-bold" style="color: #6f42c1">{{ $stats['scholarship'] ?? 0 }}</h5>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-graduation-cap fa-2x opacity-50" style="color: #6f42c1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">{{ __('Inactive') }}</p>
                            <h5 class="mb-0 fw-bold text-secondary">{{ $stats['inactive'] ?? 0 }}</h5>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-pause-circle fa-2x text-secondary opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('accounting.finance.payment-policies.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small text-muted">{{ __('Search') }}</label>
                    <input type="text" 
                           name="search" 
                           class="form-control form-control-sm" 
                           placeholder="{{ __('Search by name...') }}"
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">{{ __('Policy Type') }}</label>
                    <select name="policy_type" class="form-select form-select-sm">
                        <option value="">{{ __('All Types') }}</option>
                        <option value="full_payment" {{ request('policy_type') == 'full_payment' ? 'selected' : '' }}>
                            {{ __('Full Payment') }}
                        </option>
                        <option value="installment_plan" {{ request('policy_type') == 'installment_plan' ? 'selected' : '' }}>
                            {{ __('Installment Plan') }}
                        </option>
                        <option value="scholarship" {{ request('policy_type') == 'scholarship' ? 'selected' : '' }}>
                            {{ __('Scholarship') }}
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">{{ __('Status') }}</label>
                    <select name="is_active" class="form-select form-select-sm">
                        <option value="">{{ __('All') }}</option>
                        <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>
                            {{ __('Active') }}
                        </option>
                        <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>
                            {{ __('Inactive') }}
                        </option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <a href="{{ route('accounting.finance.payment-policies.index') }}" 
                       class="btn btn-sm btn-link text-decoration-none p-0 d-md-none">
                        <i class="fas fa-times me-1"></i>{{ __('Clear') }}
                    </a>
                    <button type="submit" class="btn btn-sm btn-primary w-100">
                        <i class="fas fa-filter me-1"></i>{{ __('Filter') }}
                    </button>
                </div>
                @if(request()->anyFilled(['search', 'policy_type', 'is_active']))
                <div class="col-12">
                    <a href="{{ route('accounting.finance.payment-policies.index') }}" 
                       class="btn btn-sm btn-link text-decoration-none p-0">
                        <i class="fas fa-times me-1"></i>{{ __('Clear Filters') }}
                    </a>
                </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Policies Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="mb-0">{{ __('Policies List') }}</h6>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-light text-dark">
                        {{ $policies->total() }} {{ __('records') }}
                    </span>
                    <a href="{{ route('accounting.finance.payment-policies.create') }}" 
                       class="btn btn-sm btn-outline-primary d-none d-md-inline-flex">
                        <i class="fas fa-plus me-1"></i>{{ __('Add Policy') }}
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if($policies->isEmpty())
                {{-- Empty State with Prominent Add Button --}}
                <div class="text-center py-5">
                    <i class="fas fa-file-invoice-dollar fa-4x text-muted opacity-25 mb-3"></i>
                    <h5 class="text-muted">{{ __('No payment policies found') }}</h5>
                    <p class="text-muted small mb-4">{{ __('Create your first payment policy to get started') }}</p>
                    <a href="{{ route('accounting.finance.payment-policies.create') }}" 
                       class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-plus me-2"></i>{{ __('Add Your First Policy') }}
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-responsive-stack">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Type') }}</th>
                                <th class="d-none d-md-table-cell">{{ __('Details') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Created') }}</th>
                                <th class="text-end" width="120">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($policies as $index => $policy)
                            <tr class="policy-card {{ $policy->policy_type }}">
                                <td>
                                    <span class="text-muted small">
                                        {{ $policies->firstItem() + $index }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $policy->name }}</div>
                                    @if($policy->description)
                                    <small class="text-muted d-none d-md-block">
                                        {{ Str::limit($policy->description, 50) }}
                                    </small>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $typeBadges = [
                                            'full_payment' => ['class' => 'bg-primary', 'icon' => 'fa-credit-card'],
                                            'installment_plan' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-calendar-alt'],
                                            'scholarship' => ['class' => 'bg-purple', 'icon' => 'fa-graduation-cap', 'style' => 'background-color: #6f42c1;'],
                                        ];
                                        $badge = $typeBadges[$policy->policy_type] ?? ['class' => 'bg-secondary', 'icon' => 'fa-file'];
                                    @endphp
                                    <span class="badge policy-type-badge {{ $badge['class'] }}" 
                                          @if(isset($badge['style'])) style="{{ $badge['style'] }}" @endif>
                                        <i class="fas {{ $badge['icon'] }} me-1"></i>
                                        {{ __("policy_types.{$policy->policy_type}") }}
                                    </span>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <small class="text-muted">
                                        @if($policy->policy_type === 'full_payment')
                                            <i class="fas fa-percentage me-1"></i>
                                            {{ __('Initial') }}: {{ $policy->initial_payment_percent }}%
                                        @elseif($policy->policy_type === 'installment_plan')
                                            <i class="fas fa-list-ol me-1"></i>
                                            {{ __('Installments') }}: {{ $policy->number_of_installments }}
                                        @elseif($policy->policy_type === 'scholarship')
                                            <i class="fas fa-percent me-1"></i>
                                            {{ __('Discount') }}: {{ $policy->scholarship_percent }}%
                                            @if($policy->scholarshipProgram)
                                            <br><span class="text-primary small">
                                                {{ $policy->scholarshipProgram->name ?? '' }}
                                            </span>
                                            @endif
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <form action="{{ route('accounting.finance.payment-policies.toggle-status', $policy->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        <label class="status-switch mb-0">
                                            <input type="checkbox" 
                                                   onchange="this.form.submit()"
                                                   {{ $policy->is_active ? 'checked' : '' }}>
                                            <span class="status-slider"></span>
                                        </label>
                                    </form>
                                    <span class="badge {{ $policy->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $policy->is_active ? __('Active') : __('Inactive') }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $policy->created_at->format('Y-m-d') }}
                                        <br>
                                        <span class="text-muted" style="font-size: 0.7rem">
                                            {{ $policy->created_at->diffForHumans() }}
                                        </span>
                                    </small>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        {{-- View --}}
                                        <a href="{{ route('accounting.finance.payment-policies.show', $policy->id) }}" 
                                           class="btn btn-sm btn-light text-primary" 
                                           data-bs-toggle="tooltip" 
                                           title="{{ __('View') }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        {{-- Edit --}}
                                        <a href="{{ route('accounting.finance.payment-policies.edit', $policy->id) }}" 
                                           class="btn btn-sm btn-light text-warning" 
                                           data-bs-toggle="tooltip" 
                                           title="{{ __('Edit') }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        {{-- Delete --}}
                                        <button type="button" 
                                                class="btn btn-sm btn-light text-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal{{ $policy->id }}"
                                                data-bs-toggle="tooltip" 
                                                title="{{ __('Delete') }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            
                            {{-- Delete Confirmation Modal --}}
                            <div class="modal fade" id="deleteModal{{ $policy->id }}" tabindex="-1">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="modal-title">{{ __('Confirm Delete') }}</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-0">{{ __('Are you sure you want to delete this policy?') }}</p>
                                            <p class="text-muted small mt-2 mb-0">
                                                <strong>{{ $policy->name }}</strong>
                                                @if($policy->financialPlans()->count() > 0)
                                                <br>
                                                <span class="text-danger">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                    {{ __('This policy is used in :count financial plan(s)', ['count' => $policy->financialPlans()->count()]) }}
                                                </span>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">
                                                {{ __('Cancel') }}
                                            </button>
                                            <form action="{{ route('accounting.finance.payment-policies.destroy', $policy->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        @if($policy->financialPlans()->count() > 0) disabled @endif>
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                {{-- Pagination with Add Button --}}
                <div class="card-footer bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <small class="text-muted">
                            {{ __('Showing :first to :last of :total results', [
                                'first' => $policies->firstItem(),
                                'last' => $policies->lastItem(),
                                'total' => $policies->total()
                            ]) }}
                        </small>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <a href="{{ route('accounting.finance.payment-policies.create') }}" 
                               class="btn btn-sm btn-success">
                                <i class="fas fa-plus me-1"></i>{{ __('Add Policy') }}
                            </a>
                            <select class="form-select form-select-sm" style="width: auto" 
                                    onchange="window.location.href = this.value">
                                <option value="{{ request()->fullUrlWithQuery(['per_page' => 15]) }}" 
                                        {{ request('per_page', 15) == 15 ? 'selected' : '' }}>
                                    15 {{ __('per page') }}
                                </option>
                                <option value="{{ request()->fullUrlWithQuery(['per_page' => 30]) }}" 
                                        {{ request('per_page') == 30 ? 'selected' : '' }}>
                                    30 {{ __('per page') }}
                                </option>
                                <option value="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}" 
                                        {{ request('per_page') == 50 ? 'selected' : '' }}>
                                    50 {{ __('per page') }}
                                </option>
                            </select>
                            {{ $policies->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>

{{-- Floating Action Button (Mobile Only) --}}
<a href="{{ route('accounting.finance.payment-policies.create') }}" 
   class="fab-add-policy" 
   data-bs-toggle="tooltip" 
   title="{{ __('Add New Policy') }}">
    <i class="fas fa-plus"></i>
</a>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    
    // Handle toggle status errors
    @if(session('error'))
        showToast('{{ session('error') }}', 'error');
    @endif
    
    @if(session('success'))
        showToast('{{ session('success') }}', 'success');
    @endif
});

// Toast notification function
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-bg-${type === 'error' ? 'danger' : 'success'} border-0 position-fixed top-0 end-0 m-3`;
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'check-circle'} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    document.body.appendChild(toast);
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    toast.addEventListener('hidden.bs.toast', () => toast.remove());
}
</script>
@endpush