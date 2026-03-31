@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.payroll.deductions.index') }}">{{ __('HR.SalaryDeductions') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.DeductionDetails') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                
                <!-- Header Card -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-minus-circle me-2 text-danger"></i>
                            {{ __('HR.DeductionDetails') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.payroll.deductions.index') }}" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-list"></i> {{ __('HR.BackToList') }}
                            </a>
                            @if(Auth::guard('admin')->user()->hasPermission('edit_salary_deductions') && $deduction->status === 'active')
                                <a href="{{ route('HR.manager.payroll.deductions.edit', $deduction->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> {{ __('HR.Edit') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Main Details Card -->
                <div class="card">
                    <div class="card-body">
                        
                        <!-- Deduction Header Banner -->
                        <div class="text-center mb-4 pb-3 border-bottom">
                            <h2 class="mb-1 text-danger">{{ $deduction->title }}</h2>
                            <div class="d-flex justify-content-center gap-2 flex-wrap mt-2">
                                @php
                                    $statusBadges = [
                                        'active' => ['class' => 'bg-success', 'icon' => 'fa-circle', 'label' => __('HR.Active')],
                                        'completed' => ['class' => 'bg-secondary', 'icon' => 'fa-check', 'label' => __('HR.Completed')],
                                        'cancelled' => ['class' => 'bg-danger', 'icon' => 'fa-times', 'label' => __('HR.Cancelled')],
                                    ];
                                    $statusInfo = $statusBadges[$deduction->status] ?? ['class' => 'bg-secondary', 'icon' => 'fa-circle', 'label' => $deduction->status];
                                    
                                    $typeBadges = [
                                        'loan' => 'bg-info',
                                        'absence' => 'bg-warning text-dark',
                                        'late_arrival' => 'bg-warning text-dark',
                                        'penalty' => 'bg-danger',
                                        'advance' => 'bg-primary',
                                        'other' => 'bg-secondary',
                                    ];
                                @endphp
                                <span class="badge {{ $statusInfo['class'] }} fs-6">
                                    <i class="fas {{ $statusInfo['icon'] }} me-1"></i>
                                    {{ $statusInfo['label'] }}
                                </span>
                                <span class="badge {{ $typeBadges[$deduction->type] ?? 'bg-secondary' }} fs-6">
                                    {{ $deduction->type_label }}
                                </span>
                                @if($deduction->is_installment)
                                    <span class="badge bg-purple fs-6">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ __('HR.Installment') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        @if($deduction->total_amount > 0)
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">{{ __('HR.Progress') }}</span>
                                <span class="fw-bold">{{ $deduction->progress_percentage }}%</span>
                            </div>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: {{ $deduction->progress_percentage }}%" 
                                     aria-valuenow="{{ $deduction->progress_percentage }}" 
                                     aria-valuemin="0" aria-valuemax="100">
                                    {{ number_format($deduction->deducted_amount, 2) }} / {{ number_format($deduction->total_amount, 2) }} {{ __('HR.EGP') }}
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card bg-danger bg-opacity-10 border-0">
                                    <div class="card-body text-center">
                                        <i class="fas fa-coins fa-2x text-danger mb-2"></i>
                                        <h3 class="mb-0">{{ number_format($deduction->total_amount, 2) }}</h3>
                                        <small class="text-muted">{{ __('HR.TotalAmount') }} ({{ __('HR.EGP') }})</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-success bg-opacity-10 border-0">
                                    <div class="card-body text-center">
                                        <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                        <h3 class="mb-0">{{ number_format($deduction->deducted_amount, 2) }}</h3>
                                        <small class="text-muted">{{ __('HR.DeductedAmount') }} ({{ __('HR.EGP') }})</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-warning bg-opacity-10 border-0">
                                    <div class="card-body text-center">
                                        <i class="fas fa-hourglass-half fa-2x text-warning mb-2"></i>
                                        <h3 class="mb-0">{{ number_format($deduction->remaining_amount, 2) }}</h3>
                                        <small class="text-muted">{{ __('HR.RemainingAmount') }} ({{ __('HR.EGP') }})</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Details Grid -->
                        <div class="row">
                            
                            <!-- Column 1: Employee Information -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-user me-2 text-primary"></i>
                                            {{ __('HR.EmployeeInformation') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.FullName') }}</th>
                                                <td>
                                                    <strong>{{ $deduction->staff?->first_name }} {{ $deduction->staff?->last_name }}</strong>
                                                </td>
                                            </tr>
                                            @if($deduction->staff?->employee_number)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.EmployeeNumber') }}</th>
                                                <td>
                                                    <span class="badge bg-secondary">#{{ $deduction->staff->employee_number }}</span>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($deduction->staff?->department)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Department') }}</th>
                                                <td>{{ $deduction->staff->department->name_ar ?? $deduction->staff->department->name_en }}</td>
                                            </tr>
                                            @endif
                                            @if($deduction->staff?->email)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Email') }}</th>
                                                <td>{{ $deduction->staff->email }}</td>
                                            </tr>
                                            @endif
                                            @if($deduction->staff?->phone)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Phone') }}</th>
                                                <td>{{ $deduction->staff->phone }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 2: Deduction Information -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-file-invoice me-2 text-info"></i>
                                            {{ __('HR.DeductionInformation') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.Title') }}</th>
                                                <td>{{ $deduction->title }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.DeductionType') }}</th>
                                                <td>
                                                    <span class="badge {{ $typeBadges[$deduction->type] ?? 'bg-secondary' }}">
                                                        {{ $deduction->type_label }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Reason') }}</th>
                                                <td>{{ $deduction->reason }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Status') }}</th>
                                                <td>
                                                    <span class="badge {{ $statusInfo['class'] }}">
                                                        {{ $statusInfo['label'] }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 3: Installment Information -->
                            @if($deduction->is_installment)
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-calendar-alt me-2 text-warning"></i>
                                            {{ __('HR.InstallmentInformation') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.InstallmentsCount') }}</th>
                                                <td>{{ $deduction->installments_count ?? '-' }} {{ __('HR.Installments') }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.InstallmentValue') }}</th>
                                                <td>
                                                    <strong>{{ number_format($deduction->installment_value ?? 0, 2) }} {{ __('HR.EGP') }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.StartDate') }}</th>
                                                <td>
                                                    @if($deduction->start_date)
                                                        {{ $deduction->start_date->translatedFormat('d F Y') }}
                                                    @else
                                                        <span class="text-muted">{{ __('HR.NotSet') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.EndDate') }}</th>
                                                <td>
                                                    @if($deduction->end_date)
                                                        {{ $deduction->end_date->translatedFormat('d F Y') }}
                                                    @else
                                                        <span class="text-muted">{{ __('HR.NotSet') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Column 4: System Information -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-info-circle me-2 text-secondary"></i>
                                            {{ __('HR.SystemInformation') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.CreatedBy') }}</th>
                                                <td>
                                                    @if($deduction->creator)
                                                        <i class="fas fa-user-shield me-1 text-muted"></i>
                                                        {{ $deduction->creator->name }}
                                                    @else
                                                        <span class="text-muted">{{ __('HR.Unknown') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.CreatedAt') }}</th>
                                                <td>{{ $deduction->created_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.UpdatedAt') }}</th>
                                                <td>{{ $deduction->updated_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                            </tr>
                                            @if($deduction->approver)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.ApprovedBy') }}</th>
                                                <td>{{ $deduction->approver->name }}</td>
                                            </tr>
                                            @endif
                                            @if($deduction->approved_at)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.ApprovedAt') }}</th>
                                                <td>{{ $deduction->approved_at?->format('Y-m-d H:i') }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th class="text-muted">{{ __('HR.DeductionID') }}</th>
                                                <td><span class="text-monospace small">{{ $deduction->id }}</span></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-center mt-4 gap-2">
                    <a href="{{ route('HR.manager.payroll.deductions.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-2"></i> {{ __('HR.BackToList') }}
                    </a>
                    @if(Auth::guard('admin')->user()->hasPermission('edit_salary_deductions') && $deduction->status === 'active')
                        <a href="{{ route('HR.manager.payroll.deductions.edit', $deduction->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i> {{ __('HR.Edit') }}
                        </a>
                    @endif
                    @if(Auth::guard('admin')->user()->hasPermission('delete_salary_deductions') && $deduction->status === 'active')
                        <form action="{{ route('HR.manager.payroll.deductions.destroy', $deduction->id) }}" 
                              method="POST" class="d-inline"
                              onsubmit="return confirmDelete('{{ $deduction->title }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i> {{ __('HR.Delete') }}
                            </button>
                        </form>
                    @elseif($deduction->status !== 'active')
                        <button type="button" class="btn btn-secondary" disabled title="{{ __('HR.CannotEditCompletedDeduction') }}">
                            <i class="fas fa-lock me-2"></i> {{ __('HR.CannotDelete') }}
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // تأكيد الحذف
    function confirmDelete(deductionTitle) {
        return confirm("{{ __('HR.ConfirmDeleteDeduction') }}\n\n" + deductionTitle + "\n\n{{ __('HR.AreYouSure') }}");
    }

    // إخفاء التنبيهات تلقائياً
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });

    // اختصارات لوحة المفاتيح
    document.addEventListener('keydown', function(e) {
        // E للتعديل (إذا كان مسموح)
        if (e.key.toLowerCase() === 'e' && !e.ctrlKey && !e.metaKey) {
            const editBtn = document.querySelector('a[href*="/edit"]');
            if (editBtn && editBtn.offsetParent !== null) {
                e.preventDefault();
                editBtn.click();
            }
        }
        // Escape للرجوع
        if (e.key === 'Escape') {
            e.preventDefault();
            window.location.href = "{{ route('HR.manager.payroll.deductions.index') }}";
        }
    });
</script>
@endpush