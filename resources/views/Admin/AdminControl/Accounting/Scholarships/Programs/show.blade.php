@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.dashboard') }}">{{ __('Accounting Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.scholarships.programs.index') }}">{{ __('Scholarship Programs') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ $program->name }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        
        {{-- Header Actions --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-graduation-cap me-2" style="color: #6f42c1;"></i>
                    {{ $program->name }}
                </h4>
                <p class="text-muted mb-0">{{ $program->code }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('accounting.scholarships.programs.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-1"></i>{{ __('Back to List') }}
                </a>
                @can('update', $program)
                <a href="{{ route('accounting.scholarships.programs.edit', $program->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i>{{ __('Edit Program') }}
                </a>
                @endcan
                @can('delete', $program)
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="fas fa-trash me-1"></i>{{ __('Delete') }}
                </button>
                @endcan
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted small mb-1">{{ __('Total Applications') }}</p>
                                <h5 class="mb-0 fw-bold">{{ $program->total_applications ?? 0 }}</h5>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clipboard-list fa-2x text-primary opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted small mb-1">{{ __('Pending') }}</p>
                                <h5 class="mb-0 fw-bold text-warning">{{ $program->pending_applications ?? 0 }}</h5>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x text-warning opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted small mb-1">{{ __('Approved') }}</p>
                                <h5 class="mb-0 fw-bold text-success">{{ $program->approved_applications ?? 0 }}</h5>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x text-success opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body py-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted small mb-1">{{ __('Approval Rate') }}</p>
                                <h5 class="mb-0 fw-bold text-info">
                                    @php
                                        $total = $program->total_applications ?? 0;
                                        $approved = $program->approved_applications ?? 0;
                                        $rate = $total > 0 ? round(($approved / $total) * 100, 1) : 0;
                                    @endphp
                                    {{ $rate }}%
                                </h5>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-chart-line fa-2x text-info opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            
            {{-- Left Column: Program Details --}}
            <div class="col-lg-8">
                
                {{-- Program Information --}}
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-info-circle me-1"></i> {{ __('Program Information') }}
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">{{ __('Program Name (Arabic)') }}</label>
                                <div class="fw-semibold">{{ $program->name_ar }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">{{ __('Program Name (English)') }}</label>
                                <div class="fw-semibold">{{ $program->name_en }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">{{ __('Program Code') }}</label>
                                <div>
                                    <span class="badge bg-light text-dark fs-6">{{ $program->code }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">{{ __('Max Discount') }}</label>
                                <div class="fw-bold text-success">{{ $program->max_discount_percent }}%</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">{{ __('Status') }}</label>
                                <div>
                                    <span class="badge {{ $program->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $program->is_active ? __('Active') : __('Inactive') }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">{{ __('Created At') }}</label>
                                <div class="text-muted">{{ $program->created_at->format('Y-m-d H:i') }}</div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="text-muted small">{{ __('Description (Arabic)') }}</label>
                                <p class="mb-0">{{ $program->description_ar ?? __('No description') }}</p>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="text-muted small">{{ __('Description (English)') }}</label>
                                <p class="mb-0">{{ $program->description_en ?? __('No description') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Requirements --}}
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <i class="fas fa-clipboard-check me-1"></i> {{ __('Program Requirements') }}
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-file-alt fa-2x me-3 {{ $program->requires_documents ? 'text-warning' : 'text-muted' }}"></i>
                                    <div>
                                        <div class="fw-semibold">{{ __('Requires Documents') }}</div>
                                        <small class="text-muted">
                                            {{ $program->requires_documents ? __('Yes - Applicants must submit documents') : __('No - Documents not required') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-user-clock fa-2x me-3 {{ $program->requires_interview ? 'text-info' : 'text-muted' }}"></i>
                                    <div>
                                        <div class="fw-semibold">{{ __('Requires Interview') }}</div>
                                        <small class="text-muted">
                                            {{ $program->requires_interview ? __('Yes - Interview required') : __('No - Interview not required') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Eligibility Criteria --}}
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <i class="fas fa-list-check me-1"></i> {{ __('Eligibility Criteria') }}
                    </div>
                    <div class="card-body">
                        @if($program->eligibility_criteria && count($program->eligibility_criteria) > 0)
                            <div class="list-group list-group-flush">
                                @foreach($program->eligibility_criteria as $key => $value)
                                    @php
                                        $labels = [
                                            'min_gpa' => ['ar' => 'الحد الأدنى للمعدل', 'en' => 'Minimum GPA'],
                                            'max_age' => ['ar' => 'الحد الأقصى للعمر', 'en' => 'Maximum Age'],
                                            'max_monthly_income' => ['ar' => 'الحد الأقصى للدخل الشهري', 'en' => 'Maximum Monthly Income'],
                                            'min_family_members' => ['ar' => 'الحد الأدنى لأفراد الأسرة', 'en' => 'Minimum Family Members'],
                                        ];
                                        $label = $labels[$key][app()->getLocale()] ?? $key;
                                        $unit = '';
                                        if (str_contains($key, 'gpa')) $unit = '%';
                                        elseif (str_contains($key, 'income')) $unit = ' EGP';
                                        elseif (str_contains($key, 'age')) $unit = ' ' . __('years');
                                        elseif (str_contains($key, 'members')) $unit = ' ' . __('members');
                                    @endphp
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <span>
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <strong>{{ $label }}</strong>
                                        </span>
                                        <span class="badge bg-primary">{{ $value }}{{ $unit }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                                <p class="mb-0">{{ __('No eligibility criteria set for this program') }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Recent Applications --}}
                <div class="card mb-4">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-clock me-1"></i> {{ __('Recent Applications') }}</span>
                        <a href="{{ route('accounting.scholarships.applications.index', ['program_id' => $program->id]) }}" 
                           class="btn btn-sm btn-light">
                            {{ __('View All') }} <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        @if($recentApplications && $recentApplications->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('Applicant') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th class="d-none d-md-table-cell">{{ __('Discount') }}</th>
                                            <th class="d-none d-md-table-cell">{{ __('Date') }}</th>
                                            <th>{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentApplications as $application)
                                            <tr>
                                                <td>
                                                    <div class="fw-semibold">{{ $application->lead->full_name ?? __('Unknown') }}</div>
                                                    <small class="text-muted">{{ $application->lead->email ?? '' }}</small>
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
                                                        <span style="font-size: 0.7rem">{{ $application->created_at->diffForHumans() }}</span>
                                                    </small>
                                                </td>
                                                <td>
                                                    <a href="{{ route('accounting.scholarships.applications.show', $application->id) }}" 
                                                       class="btn btn-sm btn-light text-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-clipboard-list fa-3x mb-3 opacity-25"></i>
                                <p class="mb-0">{{ __('No applications yet for this program') }}</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Right Column: Quick Actions & Info --}}
            <div class="col-lg-4">
                
                {{-- Quick Actions --}}
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <i class="fas fa-bolt me-1"></i> {{ __('Quick Actions') }}
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @can('update', $program)
                            <form action="{{ route('accounting.scholarships.programs.toggle-status', $program->id) }}" 
                                  method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn {{ $program->is_active ? 'btn-warning' : 'btn-success' }} w-100">
                                    <i class="fas fa-toggle-{{ $program->is_active ? 'off' : 'on' }} me-1"></i>
                                    {{ $program->is_active ? __('Deactivate Program') : __('Activate Program') }}
                                </button>
                            </form>
                            @endcan
                            
                            <a href="{{ route('accounting.scholarships.applications.create-from-lead', ':id') }}" 
                               class="btn btn-primary w-100"
                               onclick="alert('{{ __('Please select a lead first') }}'); return false;">
                                <i class="fas fa-plus me-1"></i>{{ __('New Application') }}
                            </a>
                            
                            <a href="{{ route('accounting.scholarships.applications.index', ['program_id' => $program->id]) }}" 
                               class="btn btn-info w-100">
                                <i class="fas fa-list me-1"></i>{{ __('View All Applications') }}
                            </a>
                            
                            <a href="#" class="btn btn-light w-100">
                                <i class="fas fa-file-export me-1"></i>{{ __('Export Report') }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Program Stats - مع حماية من القسمة على صفر --}}
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-chart-pie me-1"></i> {{ __('Statistics') }}
                    </div>
                    <div class="card-body">
                        @php
                            // ✅ تعريف المتغيرات مرة واحدة مع حماية من الصفر
                            $total = $program->total_applications ?? 0;
                            $approved = $program->approved_applications ?? 0;
                            $pending = $program->pending_applications ?? 0;
                            $rejected = max(0, $total - $approved - $pending);
                            
                            // ✅ دالة مساعدة لحساب النسبة بأمان
                            function safePercent($value, $total) {
                                return $total > 0 ? round(($value / $total) * 100) : 0;
                            }
                        @endphp
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-muted">{{ __('Approved') }}</small>
                                <small class="fw-bold">{{ $approved }}</small>
                            </div>
                            <div class="progress" style="height: 8px;">
                                @php $approvedPercent = safePercent($approved, $total); @endphp
                                <div class="progress-bar bg-success" style="width: {{ $approvedPercent }}%"></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-muted">{{ __('Pending') }}</small>
                                <small class="fw-bold">{{ $pending }}</small>
                            </div>
                            <div class="progress" style="height: 8px;">
                                @php $pendingPercent = safePercent($pending, $total); @endphp
                                <div class="progress-bar bg-warning" style="width: {{ $pendingPercent }}%"></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-muted">{{ __('Rejected') }}</small>
                                <small class="fw-bold">{{ $rejected }}</small>
                            </div>
                            <div class="progress" style="height: 8px;">
                                @php $rejectedPercent = safePercent($rejected, $total); @endphp
                                <div class="progress-bar bg-danger" style="width: {{ $rejectedPercent }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Program Info Card --}}
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <i class="fas fa-lightbulb me-1"></i> {{ __('Program Info') }}
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="fas fa-calendar me-2 text-muted"></i>
                                <small class="text-muted">{{ __('Created') }}:</small>
                                <br>
                                <strong>{{ $program->created_at->diffForHumans() }}</strong>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-sync me-2 text-muted"></i>
                                <small class="text-muted">{{ __('Last Updated') }}:</small>
                                <br>
                                <strong>{{ $program->updated_at->diffForHumans() }}</strong>
                            </li>
                            <li>
                                <i class="fas fa-percentage me-2 text-muted"></i>
                                <small class="text-muted">{{ __('Max Discount') }}:</small>
                                <br>
                                <strong class="text-success">{{ $program->max_discount_percent }}%</strong>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
@can('delete', $program)
<div class="modal fade" id="deleteModal" tabindex="-1">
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
@endcan

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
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