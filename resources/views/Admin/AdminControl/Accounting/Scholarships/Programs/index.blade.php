@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.dashboard') }}">{{ __('Accounting Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.scholarships.programs.index') }}">{{ __('Scholarship Programs') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Programs List') }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="fas fa-graduation-cap me-1"></i> {{ __('Scholarship Programs') }}
                </h4>
            </div>
            
            <div class="card-body">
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
                    <div class="col-md-2 col-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body py-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="text-muted small mb-1">{{ __('Requires Documents') }}</p>
                                        <h5 class="mb-0 fw-bold" style="color: #fd7e14">{{ $stats['requires_documents'] ?? 0 }}</h5>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-file-alt fa-2x opacity-50" style="color: #fd7e14"></i>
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
                                        <p class="text-muted small mb-1">{{ __('Requires Interview') }}</p>
                                        <h5 class="mb-0 fw-bold" style="color: #6f42c1">{{ $stats['requires_interview'] ?? 0 }}</h5>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-user-clock fa-2x opacity-50" style="color: #6f42c1"></i>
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
                                        <p class="text-muted small mb-1">{{ __('Applications') }}</p>
                                        <h5 class="mb-0 fw-bold text-info">{{ $stats['total_applications'] ?? 0 }}</h5>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-clipboard-list fa-2x text-info opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Filters & Search --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="{{ route('accounting.scholarships.programs.index') }}" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-muted">{{ __('Search') }}</label>
                                <input type="text" 
                                       name="search" 
                                       class="form-control form-control-sm" 
                                       placeholder="{{ __('Search by name or code...') }}"
                                       value="{{ request('search') }}">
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
                            <div class="col-md-3">
                                <label class="form-label small text-muted">{{ __('Requires Documents') }}</label>
                                <select name="requires_documents" class="form-select form-select-sm">
                                    <option value="">{{ __('All') }}</option>
                                    <option value="1" {{ request('requires_documents') == '1' ? 'selected' : '' }}>
                                        {{ __('Yes') }}
                                    </option>
                                    <option value="0" {{ request('requires_documents') == '0' ? 'selected' : '' }}>
                                        {{ __('No') }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end gap-2">
                                <a href="{{ route('accounting.scholarships.programs.index') }}" 
                                   class="btn btn-sm btn-link text-decoration-none p-0 d-md-none">
                                    <i class="fas fa-times me-1"></i>{{ __('Clear') }}
                                </a>
                                <button type="submit" class="btn btn-sm btn-primary w-100">
                                    <i class="fas fa-filter me-1"></i>{{ __('Filter') }}
                                </button>
                            </div>
                            @if(request()->anyFilled(['search', 'is_active', 'requires_documents', 'requires_interview']))
                            <div class="col-12">
                                <a href="{{ route('accounting.scholarships.programs.index') }}" 
                                   class="btn btn-sm btn-link text-decoration-none p-0">
                                    <i class="fas fa-times me-1"></i>{{ __('Clear Filters') }}
                                </a>
                            </div>
                            @endif
                        </form>
                    </div>
                </div>

                {{-- Header Actions --}}
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h6 class="mb-0">{{ __('Programs List') }}</h6>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light text-dark">
                            {{ $programs->total() }} {{ __('records') }}
                        </span>
                        <a href="{{ route('accounting.scholarships.programs.create') }}" 
                           class="btn btn-sm btn-primary">
                            <i class="fas fa-plus me-1"></i>{{ __('Add Program') }}
                        </a>
                        <a href="{{ route('accounting.scholarships.programs.export') }}" 
                           class="btn btn-sm btn-success">
                            <i class="fas fa-file-excel me-1"></i>{{ __('Export') }}
                        </a>
                    </div>
                </div>

                {{-- Programs Table --}}
                @if($programs->isEmpty())
                    {{-- Empty State --}}
                    <div class="text-center py-5">
                        <i class="fas fa-graduation-cap fa-4x text-muted opacity-25 mb-3"></i>
                        <h5 class="text-muted">{{ __('No scholarship programs found') }}</h5>
                        <p class="text-muted small">{{ __('Create your first scholarship program to get started') }}</p>
                        <a href="{{ route('accounting.scholarships.programs.create') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus me-1"></i>{{ __('Add Program') }}
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">#</th>
                                    <th>{{ __('Program') }}</th>
                                    <th>{{ __('Code') }}</th>
                                    <th class="d-none d-md-table-cell">{{ __('Max Discount') }}</th>
                                    <th class="d-none d-md-table-cell">{{ __('Requirements') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th class="d-none d-md-table-cell">{{ __('Created') }}</th>
                                    <th class="text-end" width="120">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($programs as $index => $program)
                                <tr>
                                    <td>
                                        <span class="text-muted small">
                                            {{ $programs->firstItem() + $index }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $program->name }}</div>
                                        @if($program->description)
                                        <small class="text-muted d-none d-md-block">
                                            {{ \Illuminate\Support\Str::limit($program->description, 50) }}
                                        </small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $program->code }}</span>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <span class="fw-bold text-success">{{ $program->max_discount_percent }}%</span>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <small class="text-muted">
                                            @if($program->requires_documents)
                                                <i class="fas fa-file-alt text-warning me-1"></i>{{ __('Docs') }}
                                            @endif
                                            @if($program->requires_interview)
                                                <i class="fas fa-user-clock text-info ms-1"></i>{{ __('Interview') }}
                                            @endif
                                            @if(!$program->requires_documents && !$program->requires_interview)
                                                <span class="text-muted">-</span>
                                            @endif
                                        </small>
                                    </td>
                                    <td>
                                        <form action="{{ route('accounting.scholarships.programs.toggle-status', $program->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            <label class="form-check form-switch mb-0">
                                                <input class="form-check-input" type="checkbox" 
                                                       onchange="this.form.submit()"
                                                       {{ $program->is_active ? 'checked' : '' }}>
                                            </label>
                                        </form>
                                        <span class="badge {{ $program->is_active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $program->is_active ? __('Active') : __('Inactive') }}
                                        </span>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <small class="text-muted">
                                            {{ $program->created_at->format('Y-m-d') }}
                                            <br>
                                            <span class="text-muted" style="font-size: 0.7rem">
                                                {{ $program->created_at->diffForHumans() }}
                                            </span>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-1">
                                            {{-- View --}}
                                            <a href="{{ route('accounting.scholarships.programs.show', $program->id) }}" 
                                               class="btn btn-sm btn-light text-primary" 
                                               data-bs-toggle="tooltip" 
                                               title="{{ __('View') }}">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            {{-- Edit --}}
                                            <a href="{{ route('accounting.scholarships.programs.edit', $program->id) }}" 
                                               class="btn btn-sm btn-light text-warning" 
                                               data-bs-toggle="tooltip" 
                                               title="{{ __('Edit') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            {{-- Delete --}}
                                            <button type="button" 
                                                    class="btn btn-sm btn-light text-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $program->id }}"
                                                    data-bs-toggle="tooltip" 
                                                    title="{{ __('Delete') }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                
                                {{-- Delete Confirmation Modal --}}
                                <div class="modal fade" id="deleteModal{{ $program->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content">
                                            <div class="modal-header border-0 pb-0">
                                                <h6 class="modal-title">{{ __('Confirm Delete') }}</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-0">{{ __('Are you sure you want to delete this scholarship program?') }}</p>
                                                <p class="text-muted small mt-2 mb-0">
                                                    <strong>{{ $program->name }}</strong>
                                                    @php
                                                        $appsCount = $program->applications()->count();
                                                        $policiesCount = $program->paymentPolicies()->count();
                                                    @endphp
                                                    @if($appsCount > 0 || $policiesCount > 0)
                                                        <br>
                                                        <span class="text-danger">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                                            @if($appsCount > 0 && $policiesCount > 0)
                                                                {{ __('This program has :apps application(s) and :policies policy(ies)', ['apps' => $appsCount, 'policies' => $policiesCount]) }}
                                                            @elseif($appsCount > 0)
                                                                {{ __('This program has :apps application(s)', ['apps' => $appsCount]) }}
                                                            @else
                                                                {{ __('This program is used in :policies policy(ies)', ['policies' => $policiesCount]) }}
                                                            @endif
                                                        </span>
                                                    @endif
                                                </p>
                                            </div>
                                            <div class="modal-footer border-0 pt-0">
                                                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">
                                                    {{ __('Cancel') }}
                                                </button>
                                                <form action="{{ route('accounting.scholarships.programs.destroy', $program->id) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            @if($appsCount > 0 || $policiesCount > 0) disabled @endif>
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
                    
                    {{-- Pagination --}}
                    <div class="card-footer bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <small class="text-muted">
                                {{ __('Showing :first to :last of :total results', [
                                    'first' => $programs->firstItem(),
                                    'last' => $programs->lastItem(),
                                    'total' => $programs->total()
                                ]) }}
                            </small>
                            <div class="d-flex align-items-center gap-2">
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
                                {{ $programs->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Floating Action Button (Mobile Only) --}}
<a href="{{ route('accounting.scholarships.programs.create') }}" 
   class="fab-add-policy" 
   data-bs-toggle="tooltip" 
   title="{{ __('Add New Program') }}"
   style="position: fixed; bottom: 20px; right: 20px; width: 56px; height: 56px; border-radius: 50%; background: linear-gradient(135deg, #6f42c1, #5a32a3); color: white; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 20px rgba(111, 66, 193, 0.4); transition: all 0.3s ease; z-index: 1000; text-decoration: none;">
    <i class="fas fa-plus" style="font-size: 1.5rem;"></i>
</a>

@endsection

@push('styles')
<style>
    @media (max-width: 768px) {
        .fab-add-policy {
            display: flex !important;
        }
    }
    @media (min-width: 769px) {
        .fab-add-policy {
            display: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    
    // Toast notifications
    @if(session('error'))
        showToast('{{ session('error') }}', 'error');
    @endif
    
    @if(session('success'))
        showToast('{{ session('success') }}', 'success');
    @endif
});

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-bg-${type === 'error' ? 'danger' : 'success'} border-0 position-fixed top-0 end-0 m-3`;
    toast.style.zIndex = '9999';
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
    const bsToast = new bootstrap.Toast(toast, { delay: 5000 });
    bsToast.show();
    toast.addEventListener('hidden.bs.toast', () => toast.remove());
}
</script>
@endpush