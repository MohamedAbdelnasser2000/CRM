@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.payroll.cycles.index') }}">{{ __('HR.PayrollCycles') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.CycleDetails') }}</li>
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
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                            {{ __('HR.CycleDetails') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.payroll.cycles.index') }}" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-list"></i> {{ __('HR.BackToList') }}
                            </a>
                            @if(Auth::guard('admin')->user()->hasPermission('edit_payroll_cycles') && $cycle->status === 'draft')
                                <a href="{{ route('HR.manager.payroll.cycles.edit', $cycle->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> {{ __('HR.Edit') }}
                                </a>
                            @endif
                            @if(Auth::guard('admin')->user()->hasPermission('generate_payslips') && $cycle->status === 'draft')
                                <form action="{{ route('HR.manager.payroll.cycles.generate-payslips', $cycle->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('{{ __('HR.ConfirmGeneratePayslips') }}')">
                                        <i class="fas fa-file-invoice"></i> {{ __('HR.GeneratePayslips') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-2">
                        <div class="card bg-primary bg-opacity-10 border-0">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                <h3 class="mb-0">{{ $stats['total_employees'] ?? 0 }}</h3>
                                <small class="text-muted">{{ __('HR.TotalEmployees') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-success bg-opacity-10 border-0">
                            <div class="card-body text-center">
                                <i class="fas fa-money-bill-wave fa-2x text-success mb-2"></i>
                                <h3 class="mb-0">{{ number_format($stats['total_net'] ?? 0, 2) }}</h3>
                                <small class="text-muted">{{ __('HR.TotalNet') }} ({{ __('HR.EGP') }})</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-info bg-opacity-10 border-0">
                            <div class="card-body text-center">
                                <i class="fas fa-calendar-day fa-2x text-info mb-2"></i>
                                <h3 class="mb-0">{{ $cycle->days_count }}</h3>
                                <small class="text-muted">{{ __('HR.DaysCount') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-warning bg-opacity-10 border-0">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                                <h3 class="mb-0">{{ $stats['draft_count'] ?? 0 }}</h3>
                                <small class="text-muted">{{ __('HR.PendingPayslips') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-success bg-opacity-10 border-0">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                <h3 class="mb-0">{{ $stats['paid_count'] ?? 0 }}</h3>
                                <small class="text-muted">{{ __('HR.PaidPayslips') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-secondary bg-opacity-10 border-0">
                            <div class="card-body text-center">
                                <i class="fas fa-percentage fa-2x text-secondary mb-2"></i>
                                <h3 class="mb-0">{{ number_format($stats['total_deductions'] ?? 0, 2) }}</h3>
                                <small class="text-muted">{{ __('HR.TotalDeductions') }} ({{ __('HR.EGP') }})</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Details Card -->
                <div class="card">
                    <div class="card-body">
                        
                        <!-- Cycle Name & Status Banner -->
                        <div class="text-center mb-4 pb-3 border-bottom">
                            <h2 class="mb-1 text-primary">{{ $cycle->name }}</h2>
                            <div class="d-flex justify-content-center gap-2 flex-wrap mt-2">
                                @php
                                    $statusBadges = [
                                        'draft' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-pen', 'label' => __('HR.Draft')],
                                        'processing' => ['class' => 'bg-info', 'icon' => 'fa-cog', 'label' => __('HR.Processing')],
                                        'completed' => ['class' => 'bg-success', 'icon' => 'fa-check', 'label' => __('HR.Completed')],
                                        'locked' => ['class' => 'bg-secondary', 'icon' => 'fa-lock', 'label' => __('HR.Locked')],
                                    ];
                                    $statusInfo = $statusBadges[$cycle->status] ?? ['class' => 'bg-secondary', 'icon' => 'fa-circle', 'label' => $cycle->status];
                                @endphp
                                <span class="badge {{ $statusInfo['class'] }} fs-6">
                                    <i class="fas {{ $statusInfo['icon'] }} me-1"></i>
                                    {{ $statusInfo['label'] }}
                                </span>
                                <span class="badge bg-info fs-6">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $cycle->period_label }}
                                </span>
                            </div>
                        </div>

                        <!-- Details Grid -->
                        <div class="row">
                            
                            <!-- Column 1: Period Information -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-calendar-alt me-2 text-info"></i>
                                            {{ __('HR.PeriodInformation') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.StartDate') }}</th>
                                                <td>
                                                    <strong>{{ $cycle->start_date?->translatedFormat('d F Y') ?? '-' }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.EndDate') }}</th>
                                                <td>
                                                    <strong>{{ $cycle->end_date?->translatedFormat('d F Y') ?? '-' }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.PaymentDueDate') }}</th>
                                                <td>
                                                    @if($cycle->payment_due_date)
                                                        <span class="badge bg-warning text-dark">
                                                            {{ $cycle->payment_due_date?->translatedFormat('d F Y') }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">{{ __('HR.NotSet') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.PeriodType') }}</th>
                                                <td>
                                                    <span class="badge bg-info">{{ $cycle->period_label }}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 2: System Information -->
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
                                                    @if($cycle->creator)
                                                        <i class="fas fa-user-shield me-1 text-muted"></i>
                                                        {{ $cycle->creator->name }}
                                                    @else
                                                        <span class="text-muted">{{ __('HR.Unknown') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.CreatedAt') }}</th>
                                                <td>{{ $cycle->created_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.UpdatedAt') }}</th>
                                                <td>{{ $cycle->updated_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.CycleID') }}</th>
                                                <td><span class="text-monospace small">{{ $cycle->id }}</span></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 3: Employees/Payslips List -->
                            <div class="col-12">
                                <div class="card border-0">
                                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">
                                            <i class="fas fa-users me-2 text-primary"></i>
                                            {{ __('HR.EmployeesInCycle') }}
                                        </h5>
                                        @if($cycle->payslips->count() > 0)
                                            <span class="badge bg-primary">{{ $cycle->payslips->count() }} {{ __('HR.Employees') }}</span>
                                        @endif
                                    </div>
                                    <div class="card-body p-0">
                                        @if($cycle->payslips->count() > 0)
                                            <div class="table-responsive">
                                                <table class="table table-hover table-sm mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th width="5%">#</th>
                                                            <th width="25%">{{ __('HR.Employee') }}</th>
                                                            <th width="15%" class="text-end">{{ __('HR.BasicSalary') }}</th>
                                                            <th width="12%" class="text-end">{{ __('HR.Allowances') }}</th>
                                                            <th width="12%" class="text-end">{{ __('HR.Deductions') }}</th>
                                                            <th width="12%" class="text-end">{{ __('HR.NetSalary') }}</th>
                                                            <th width="10%" class="text-center">{{ __('HR.Status') }}</th>
                                                            <th width="9%" class="text-center">{{ __('HR.Actions') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($cycle->payslips as $index => $payslip)
                                                            <tr>
                                                                <td>{{ $index + 1 }}</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        @if($payslip->staff?->avatar)
                                                                            <img src="{{ asset('storage/' . $payslip->staff->avatar) }}" 
                                                                                 class="rounded-circle me-2" 
                                                                                 width="32" height="32" 
                                                                                 alt="{{ $payslip->staff->first_name }}">
                                                                        @else
                                                                            <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center text-white" 
                                                                                 style="width: 32px; height: 32px; font-size: 12px;">
                                                                                {{ mb_substr($payslip->staff?->first_name ?? '?', 0, 1) }}
                                                                            </div>
                                                                        @endif
                                                                        <div>
                                                                            <div class="fw-bold">
                                                                                {{ $payslip->staff?->first_name }} {{ $payslip->staff?->last_name }}
                                                                            </div>
                                                                            @if($payslip->staff?->employee_number)
                                                                                <small class="text-muted">#{{ $payslip->staff->employee_number }}</small>
                                                                            @endif
                                                                            @if($payslip->structure?->payment_frequency)
                                                                                <br><small class="text-muted">{{ $payslip->structure->frequency_label }}</small>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="text-end">
                                                                    {{ number_format($payslip->gross_salary ?? 0, 2) }} {{ __('HR.EGP') }}
                                                                </td>
                                                                <td class="text-end text-success">
                                                                    +{{ number_format($payslip->total_allowances ?? 0, 2) }}
                                                                </td>
                                                                <td class="text-end text-danger">
                                                                    -{{ number_format($payslip->total_deductions ?? 0, 2) }}
                                                                </td>
                                                                <td class="text-end fw-bold text-primary">
                                                                    {{ number_format($payslip->net_salary ?? 0, 2) }} {{ __('HR.EGP') }}
                                                                </td>
                                                                <td class="text-center">
                                                                    @php
                                                                        $payslipStatusBadges = [
                                                                            'draft' => ['class' => 'bg-warning text-dark', 'label' => __('HR.Draft')],
                                                                            'approved' => ['class' => 'bg-info', 'label' => __('HR.Approved')],
                                                                            'paid' => ['class' => 'bg-success', 'label' => __('HR.Paid')],
                                                                            'cancelled' => ['class' => 'bg-danger', 'label' => __('HR.Cancelled')],
                                                                        ];
                                                                        $payslipStatusInfo = $payslipStatusBadges[$payslip->status] ?? ['class' => 'bg-secondary', 'label' => $payslip->status];
                                                                    @endphp
                                                                    <span class="badge {{ $payslipStatusInfo['class'] }} fs-6">
                                                                        {{ $payslipStatusInfo['label'] }}
                                                                    </span>
                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="btn-group btn-group-sm" role="group">
                                                                        <a href="{{ route('HR.manager.payroll.payslips.show', $payslip->id) }}" 
                                                                           class="btn btn-info" 
                                                                           title="{{ __('HR.View') }}">
                                                                            <i class="fas fa-eye"></i>
                                                                        </a>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                    <tfoot class="table-light">
                                                        <tr>
                                                            <th colspan="2" class="text-end">{{ __('HR.Total') }}:</th>
                                                            <th class="text-end">{{ number_format($cycle->payslips->sum('gross_salary'), 2) }} {{ __('HR.EGP') }}</th>
                                                            <th class="text-end text-success">+{{ number_format($cycle->payslips->sum('total_allowances'), 2) }}</th>
                                                            <th class="text-end text-danger">-{{ number_format($cycle->payslips->sum('total_deductions'), 2) }}</th>
                                                            <th class="text-end text-primary fw-bold">{{ number_format($cycle->payslips->sum('net_salary'), 2) }} {{ __('HR.EGP') }}</th>
                                                            <th colspan="2"></th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        @else
                                            <div class="text-center py-5">
                                                <i class="fas fa-users fa-4x text-muted mb-3"></i>
                                                <h5 class="text-muted">{{ __('HR.NoEmployeesInCycle') }}</h5>
                                                <p class="text-muted">{{ __('HR.NoEmployeesMessage') }}</p>
                                                @if(Auth::guard('admin')->user()->hasPermission('generate_payslips') && $cycle->status === 'draft')
                                                    <form action="{{ route('HR.manager.payroll.cycles.generate-payslips', $cycle->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success">
                                                            <i class="fas fa-file-invoice me-2"></i> {{ __('HR.GeneratePayslips') }}
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-center mt-4 gap-2">
                    <a href="{{ route('HR.manager.payroll.cycles.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-2"></i> {{ __('HR.BackToList') }}
                    </a>
                    @if(Auth::guard('admin')->user()->hasPermission('edit_payroll_cycles') && $cycle->status === 'draft')
                        <a href="{{ route('HR.manager.payroll.cycles.edit', $cycle->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i> {{ __('HR.Edit') }}
                        </a>
                    @endif
                    @if(Auth::guard('admin')->user()->hasPermission('generate_payslips') && $cycle->status === 'draft')
                        <form action="{{ route('HR.manager.payroll.cycles.generate-payslips', $cycle->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('{{ __('HR.ConfirmGeneratePayslips') }}')">
                                <i class="fas fa-file-invoice me-2"></i> {{ __('HR.GeneratePayslips') }}
                            </button>
                        </form>
                    @endif
                    @if(Auth::guard('admin')->user()->hasPermission('delete_payroll_cycles') && $cycle->status === 'draft' && $cycle->payslips->count() === 0)
                        <form action="{{ route('HR.manager.payroll.cycles.destroy', $cycle->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete('{{ $cycle->name }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i> {{ __('HR.Delete') }}
                            </button>
                        </form>
                    @elseif($cycle->status !== 'draft')
                        <button type="button" class="btn btn-secondary" disabled title="{{ __('HR.CannotDeleteProcessedCycle') }}">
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
    function confirmDelete(cycleName) {
        return confirm("{{ __('HR.ConfirmDeleteCycle') }}\n\n" + cycleName + "\n\n{{ __('HR.AreYouSure') }}");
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
        // G لتوليد القسائم (إذا كان مسموح)
        if (e.key.toLowerCase() === 'g' && !e.ctrlKey && !e.metaKey) {
            const generateBtn = document.querySelector('button[type="submit"]');
            if (generateBtn && generateBtn.offsetParent !== null && generateBtn.classList.contains('btn-success')) {
                e.preventDefault();
                if (confirm('{{ __('HR.ConfirmGeneratePayslips') }}')) {
                    generateBtn.click();
                }
            }
        }
        // Escape للرجوع
        if (e.key === 'Escape') {
            e.preventDefault();
            window.location.href = "{{ route('HR.manager.payroll.cycles.index') }}";
        }
    });
</script>
@endpush