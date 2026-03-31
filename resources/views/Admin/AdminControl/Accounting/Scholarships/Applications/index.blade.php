@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.dashboard') }}">{{ __('Accounting Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.scholarships.applications.index') }}">{{ __('Scholarship Applications') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Applications List') }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="fas fa-clipboard-list me-1"></i> {{ __('Scholarship Applications') }}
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
                                        <i class="fas fa-clipboard-list fa-2x text-primary opacity-50"></i>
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
                                        <p class="text-muted small mb-1">{{ __('Pending') }}</p>
                                        <h5 class="mb-0 fw-bold text-warning">{{ $stats['pending'] ?? 0 }}</h5>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-clock fa-2x text-warning opacity-50"></i>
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
                                        <p class="text-muted small mb-1">{{ __('Approved') }}</p>
                                        <h5 class="mb-0 fw-bold text-success">{{ $stats['approved'] ?? 0 }}</h5>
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
                                        <p class="text-muted small mb-1">{{ __('Rejected') }}</p>
                                        <h5 class="mb-0 fw-bold text-danger">{{ $stats['rejected'] ?? 0 }}</h5>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-times-circle fa-2x text-danger opacity-50"></i>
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
                                        <p class="text-muted small mb-1">{{ __('Interview') }}</p>
                                        <h5 class="mb-0 fw-bold" style="color: #6f42c1">{{ $stats['interview_scheduled'] ?? 0 }}</h5>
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
                                        <p class="text-muted small mb-1">{{ __('Documents') }}</p>
                                        <h5 class="mb-0 fw-bold" style="color: #fd7e14">{{ $stats['documents_required'] ?? 0 }}</h5>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-file-alt fa-2x opacity-50" style="color: #fd7e14"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Filters & Search --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="{{ route('accounting.scholarships.applications.index') }}" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small text-muted">{{ __('Search') }}</label>
                                <input type="text" 
                                       name="search" 
                                       class="form-control form-control-sm" 
                                       placeholder="{{ __('Search by name, email, or phone...') }}"
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">{{ __('Status') }}</label>
                                <select name="status" class="form-select form-select-sm">
                                    <option value="">{{ __('All Status') }}</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                        {{ __('Pending') }}
                                    </option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                        {{ __('Approved') }}
                                    </option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                        {{ __('Rejected') }}
                                    </option>
                                    <option value="interview_scheduled" {{ request('status') == 'interview_scheduled' ? 'selected' : '' }}>
                                        {{ __('Interview Scheduled') }}
                                    </option>
                                    <option value="documents_required" {{ request('status') == 'documents_required' ? 'selected' : '' }}>
                                        {{ __('Documents Required') }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">{{ __('Scholarship Program') }}</label>
                                <select name="program_id" class="form-select form-select-sm">
                                    <option value="">{{ __('All Programs') }}</option>
                                    @foreach($programs as $program)
                                        <option value="{{ $program->id }}" {{ request('program_id') == $program->id ? 'selected' : '' }}>
                                            {{ $program->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end gap-2">
                                <a href="{{ route('accounting.scholarships.applications.index') }}" 
                                   class="btn btn-sm btn-link text-decoration-none p-0 d-md-none">
                                    <i class="fas fa-times me-1"></i>{{ __('Clear') }}
                                </a>
                                <button type="submit" class="btn btn-sm btn-primary w-100">
                                    <i class="fas fa-filter me-1"></i>{{ __('Filter') }}
                                </button>
                            </div>
                            @if(request()->anyFilled(['search', 'status', 'program_id', 'lead_id']))
                            <div class="col-12">
                                <a href="{{ route('accounting.scholarships.applications.index') }}" 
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
                    <h6 class="mb-0">{{ __('Applications List') }}</h6>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light text-dark">
                            {{ $applications->total() }} {{ __('records') }}
                        </span>
                        <a href="{{ route('accounting.scholarships.applications.report') }}" 
                           class="btn btn-sm btn-info">
                            <i class="fas fa-chart-bar me-1"></i>{{ __('Report') }}
                        </a>
                        <a href="#" class="btn btn-sm btn-success">
                            <i class="fas fa-file-excel me-1"></i>{{ __('Export') }}
                        </a>
                    </div>
                </div>

                {{-- Applications Table --}}
                @if($applications->isEmpty())
                    {{-- Empty State --}}
                    <div class="text-center py-5">
                        <i class="fas fa-clipboard-list fa-4x text-muted opacity-25 mb-3"></i>
                        <h5 class="text-muted">{{ __('No scholarship applications found') }}</h5>
                        <p class="text-muted small">{{ __('Applications will appear here when students submit them') }}</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">#</th>
                                    <th>{{ __('Applicant') }}</th>
                                    <th>{{ __('Program') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th class="d-none d-md-table-cell">{{ __('Discount') }}</th>
                                    <th class="d-none d-md-table-cell">{{ __('Submitted') }}</th>
                                    <th class="d-none d-md-table-cell">{{ __('Reviewed By') }}</th>
                                    <th class="text-end" width="120">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($applications as $index => $application)
                                <tr>
                                    <td>
                                        <span class="text-muted small">
                                            {{ $applications->firstItem() + $index }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $application->lead->full_name ?? __('Unknown') }}</div>
                                        <small class="text-muted">{{ $application->lead->email ?? '' }}</small>
                                        @if($application->lead->phone)
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-phone me-1"></i>{{ $application->lead->phone }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $application->program->name ?? __('N/A') }}</div>
                                        <small class="text-muted">{{ $application->program->code ?? '' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $application->status_badge_class }}">
                                            {{ $application->status_label }}
                                        </span>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        @if($application->granted_percent)
                                            <span class="fw-bold text-success">{{ $application->granted_percent }}%</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <small class="text-muted">
                                            {{ $application->created_at->format('Y-m-d') }}
                                            <br>
                                            <span style="font-size: 0.7rem">
                                                {{ $application->created_at->diffForHumans() }}
                                            </span>
                                        </small>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        @if($application->reviewer)
                                            <small class="text-muted">
                                                {{ $application->reviewer->name ?? $application->reviewer->email }}
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-1">
                                            {{-- View --}}
                                            <a href="{{ route('accounting.scholarships.applications.show', $application->id) }}" 
                                               class="btn btn-sm btn-light text-primary" 
                                               data-bs-toggle="tooltip" 
                                               title="{{ __('View') }}">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            {{-- Review (only for pending/documents_required) --}}
                                            @if(in_array($application->status, ['pending', 'documents_required']))
                                                <a href="{{ route('accounting.scholarships.applications.review', $application->id) }}" 
                                                   class="btn btn-sm btn-light text-warning" 
                                                   data-bs-toggle="tooltip" 
                                                   title="{{ __('Review') }}">
                                                    <i class="fas fa-clipboard-check"></i>
                                                </a>
                                            @endif
                                            
                                            {{-- More Actions Dropdown --}}
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-sm btn-light" 
                                                        data-bs-toggle="dropdown" 
                                                        data-bs-toggle="tooltip" 
                                                        title="{{ __('More') }}">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('accounting.scholarships.applications.show', $application->id) }}">
                                                            <i class="fas fa-eye me-2"></i>{{ __('View Details') }}
                                                        </a>
                                                    </li>
                                                    @if(in_array($application->status, ['pending', 'documents_required']))
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('accounting.scholarships.applications.review', $application->id) }}">
                                                            <i class="fas fa-clipboard-check me-2"></i>{{ __('Review') }}
                                                        </a>
                                                    </li>
                                                    @endif
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="#" 
                                                           data-bs-toggle="modal" 
                                                           data-bs-target="#deleteModal{{ $application->id }}">
                                                            <i class="fas fa-trash me-2"></i>{{ __('Delete') }}
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                
                                {{-- Delete Confirmation Modal --}}
                                <div class="modal fade" id="deleteModal{{ $application->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content">
                                            <div class="modal-header border-0 pb-0">
                                                <h6 class="modal-title">{{ __('Confirm Delete') }}</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-0">{{ __('Are you sure you want to delete this application?') }}</p>
                                                <p class="text-muted small mt-2 mb-0">
                                                    <strong>{{ $application->lead->full_name ?? __('Unknown') }}</strong>
                                                    <br>
                                                    {{ $application->program->name ?? '' }}
                                                </p>
                                            </div>
                                            <div class="modal-footer border-0 pt-0">
                                                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">
                                                    {{ __('Cancel') }}
                                                </button>
                                                <form action="{{ route('accounting.scholarships.applications.destroy', $application->id) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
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
                                    'first' => $applications->firstItem(),
                                    'last' => $applications->lastItem(),
                                    'total' => $applications->total()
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
                                {{ $applications->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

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