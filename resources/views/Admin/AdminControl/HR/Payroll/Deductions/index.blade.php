@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.SalaryDeductions') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-minus-circle me-2 text-danger"></i>
                            {{ __('HR.SalaryDeductions') }}
                        </h3>
                        <div class="card-tools">
                            @if(Auth::guard('admin')->user()->hasPermission('create_salary_deductions'))
                                <a href="{{ route('HR.manager.payroll.deductions.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> {{ __('HR.AddDeduction') }}
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        
                        <!-- Alerts -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Filters Form -->
                        <form method="GET" action="{{ route('HR.manager.payroll.deductions.index') }}" class="mb-4" id="filterForm">
                            <div class="row g-3">
                                
                                <!-- Staff Filter -->
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('HR.Staff') }}</label>
                                    <select name="staff_id" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllStaff') }}</option>
                                        @foreach($staff as $emp)
                                            <option value="{{ $emp->id }}" {{ request('staff_id') == $emp->id ? 'selected' : '' }}>
                                                {{ $emp->first_name }} {{ $emp->last_name }} 
                                                @if($emp->employee_number) - #{{ $emp->employee_number }} @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Type Filter -->
                                <div class="col-md-3">
                                    <label class="form-label">{{ __('HR.DeductionType') }}</label>
                                    <select name="type" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllTypes') }}</option>
                                        <option value="loan" {{ request('type') == 'loan' ? 'selected' : '' }}>{{ __('HR.Loan') }}</option>
                                        <option value="absence" {{ request('type') == 'absence' ? 'selected' : '' }}>{{ __('HR.Absence') }}</option>
                                        <option value="late_arrival" {{ request('type') == 'late_arrival' ? 'selected' : '' }}>{{ __('HR.LateArrival') }}</option>
                                        <option value="penalty" {{ request('type') == 'penalty' ? 'selected' : '' }}>{{ __('HR.Penalty') }}</option>
                                        <option value="advance" {{ request('type') == 'advance' ? 'selected' : '' }}>{{ __('HR.Advance') }}</option>
                                        <option value="other" {{ request('type') == 'other' ? 'selected' : '' }}>{{ __('HR.Other') }}</option>
                                    </select>
                                </div>

                                <!-- Status Filter -->
                                <div class="col-md-3">
                                    <label class="form-label">{{ __('HR.Status') }}</label>
                                    <select name="status" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllStatuses') }}</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('HR.Active') }}</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('HR.Completed') }}</option>
                                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('HR.Cancelled') }}</option>
                                    </select>
                                </div>

                                <!-- Reset Button -->
                                <div class="col-md-2 d-flex align-items-end gap-2">
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-filter me-1"></i> {{ __('HR.Filter') }}
                                    </button>
                                    <a href="{{ route('HR.manager.payroll.deductions.index') }}" class="btn btn-outline-secondary" title="{{ __('HR.ResetFilters') }}">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Deductions Table -->
                        @if($deductions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="18%">{{ __('HR.Staff') }}</th>
                                            <th width="15%">{{ __('HR.Title') }}</th>
                                            <th width="10%" class="text-center">{{ __('HR.Type') }}</th>
                                            <th width="12%" class="text-end">{{ __('HR.TotalAmount') }}</th>
                                            <th width="12%" class="text-end">{{ __('HR.Remaining') }}</th>
                                            <th width="10%" class="text-center">{{ __('HR.Installment') }}</th>
                                            <th width="10%" class="text-center">{{ __('HR.Status') }}</th>
                                            <th width="8%" class="text-center">{{ __('HR.Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($deductions as $index => $deduction)
                                            <tr>
                                                <td>{{ $deductions->firstItem() + $index }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($deduction->staff?->avatar)
                                                            <img src="{{ asset('storage/' . $deduction->staff->avatar) }}" 
                                                                 class="rounded-circle me-2" 
                                                                 width="32" height="32" 
                                                                 alt="{{ $deduction->staff->first_name }}">
                                                        @else
                                                            <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center text-white" 
                                                                 style="width: 32px; height: 32px; font-size: 12px;">
                                                                {{ mb_substr($deduction->staff?->first_name ?? '?', 0, 1) }}
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold">
                                                                {{ $deduction->staff?->first_name }} {{ $deduction->staff?->last_name }}
                                                            </div>
                                                            @if($deduction->staff?->employee_number)
                                                                <small class="text-muted">#{{ $deduction->staff->employee_number }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold">{{ $deduction->title }}</div>
                                                    <small class="text-muted">{{ Str::limit($deduction->reason, 40) }}</small>
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $typeBadges = [
                                                            'loan' => 'bg-info',
                                                            'absence' => 'bg-warning text-dark',
                                                            'late_arrival' => 'bg-warning text-dark',
                                                            'penalty' => 'bg-danger',
                                                            'advance' => 'bg-primary',
                                                            'other' => 'bg-secondary',
                                                        ];
                                                    @endphp
                                                    <span class="badge {{ $typeBadges[$deduction->type] ?? 'bg-secondary' }}">
                                                        {{ $deduction->type_label }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <span class="fw-bold">
                                                        {{ number_format($deduction->total_amount ?? 0, 2) }} {{ __('HR.EGP') }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    @if($deduction->remaining_amount > 0)
                                                        <span class="badge bg-warning text-dark">
                                                            {{ number_format($deduction->remaining_amount, 2) }} {{ __('HR.EGP') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success">
                                                            {{ __('HR.Paid') }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($deduction->is_installment)
                                                        <small class="d-block fw-bold">
                                                            {{ number_format($deduction->installment_value ?? 0, 2) }}/{{ __('HR.EGP') }}
                                                        </small>
                                                        <small class="text-muted">
                                                            × {{ $deduction->installments_count }}
                                                        </small>
                                                    @else
                                                        <span class="text-muted">{{ __('HR.OneTime') }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $statusBadges = [
                                                            'active' => ['class' => 'bg-success', 'icon' => 'fa-circle', 'label' => __('HR.Active')],
                                                            'completed' => ['class' => 'bg-secondary', 'icon' => 'fa-check', 'label' => __('HR.Completed')],
                                                            'cancelled' => ['class' => 'bg-danger', 'icon' => 'fa-times', 'label' => __('HR.Cancelled')],
                                                        ];
                                                        $statusInfo = $statusBadges[$deduction->status] ?? ['class' => 'bg-secondary', 'icon' => 'fa-circle', 'label' => $deduction->status];
                                                    @endphp
                                                    <span class="badge {{ $statusInfo['class'] }}">
                                                        <i class="fas {{ $statusInfo['icon'] }} me-1"></i>
                                                        {{ $statusInfo['label'] }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group">
                                                        <!-- View -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('view_salary_deductions'))
                                                            <a href="{{ route('HR.manager.payroll.deductions.show', $deduction->id) }}" 
                                                               class="btn btn-sm btn-info" 
                                                               title="{{ __('HR.View') }}">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        @endif
                                                        
                                                        <!-- Edit (only active) -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('edit_salary_deductions') && $deduction->status === 'active')
                                                            <a href="{{ route('HR.manager.payroll.deductions.edit', $deduction->id) }}" 
                                                               class="btn btn-sm btn-warning" 
                                                               title="{{ __('HR.Edit') }}">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @endif
                                                        
                                                        <!-- Delete (only active) -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('delete_salary_deductions') && $deduction->status === 'active')
                                                            <form action="{{ route('HR.manager.payroll.deductions.destroy', $deduction->id) }}" 
                                                                  method="POST" class="d-inline"
                                                                  onsubmit="return confirmDelete('{{ $deduction->title }}')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                                        title="{{ __('HR.Delete') }}">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @elseif($deduction->status !== 'active')
                                                            <button type="button" class="btn btn-sm btn-secondary" disabled 
                                                                    title="{{ __('HR.CannotEditCompletedDeduction') }}">
                                                                <i class="fas fa-lock"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="card-footer bg-white py-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <small class="text-muted">
                                        {{ __('HR.Showing') }} 
                                        <strong>{{ $deductions->firstItem() }}</strong> 
                                        {{ __('HR.To') }} 
                                        <strong>{{ $deductions->lastItem() }}</strong> 
                                        {{ __('HR.Of') }} 
                                        <strong>{{ $deductions->total() }}</strong> 
                                        {{ __('HR.Records') }}
                                    </small>
                                    <div class="mt-2 mt-md-0">
                                        {{ $deductions->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>

                        @else
                            <!-- Empty State -->
                            <div class="text-center py-5">
                                <i class="fas fa-minus-circle fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('HR.NoDeductionsFound') }}</h5>
                                <p class="text-muted">{{ __('HR.NoDeductionsMessage') }}</p>
                                @if(Auth::guard('admin')->user()->hasPermission('create_salary_deductions'))
                                    <a href="{{ route('HR.manager.payroll.deductions.create') }}" class="btn btn-primary mt-2">
                                        <i class="fas fa-plus me-2"></i> {{ __('HR.AddFirstDeduction') }}
                                    </a>
                                @endif
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // === تأكيد الحذف ===
    function confirmDelete(deductionTitle) {
        return confirm("{{ __('HR.ConfirmDeleteDeduction') }}\n\n" + deductionTitle + "\n\n{{ __('HR.AreYouSure') }}");
    }

    // === إخفاء التنبيهات تلقائياً ===
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });

    // === Debounce للفلتر ===
    let filterTimeout;
    document.querySelectorAll('#filterForm select').forEach(function(el) {
        el.addEventListener('change', function() {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(() => {
                document.getElementById('filterForm').submit();
            }, 300);
        });
    });
</script>
@endpush