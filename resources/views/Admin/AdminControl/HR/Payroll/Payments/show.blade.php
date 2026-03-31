@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.payroll.payments.index') }}">{{ __('HR.SalaryPayments') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.PaymentDetails') }}</li>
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
                            <i class="fas fa-receipt me-2 text-success"></i>
                            {{ __('HR.PaymentDetails') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.payroll.payments.index') }}" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-list"></i> {{ __('HR.BackToList') }}
                            </a>
                            @if(Auth::guard('admin')->user()->hasPermission('print_payslip'))
                                <a href="{{ route('HR.manager.payroll.payslips.print', $payment->payslip_id) }}" 
                                   class="btn btn-info btn-sm" target="_blank">
                                    <i class="fas fa-print"></i> {{ __('HR.PrintReceipt') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Main Details Card -->
                <div class="card">
                    <div class="card-body">
                        
                        <!-- Payment Header Banner -->
                        <div class="text-center mb-4 pb-3 border-bottom">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                @if($payment->payslip?->staff?->avatar)
                                    <img src="{{ asset('storage/' . $payment->payslip->staff->avatar) }}" 
                                         class="rounded-circle me-3" 
                                         width="80" height="80" 
                                         alt="{{ $payment->payslip->staff->first_name }}">
                                @else
                                    <div class="bg-success rounded-circle me-3 d-flex align-items-center justify-content-center text-white" 
                                         style="width: 80px; height: 80px; font-size: 32px;">
                                        {{ mb_substr($payment->payslip?->staff?->first_name ?? '?', 0, 1) }}
                                    </div>
                                @endif
                                <div class="text-start">
                                    <h2 class="mb-1 text-success">{{ __('HR.PaymentReceipt') }}</h2>
                                    <small class="text-muted">
                                        #{{ Str::upper(Str::limit($payment->id, 8, '')) }}
                                    </small>
                                </div>
                            </div>
                            
                            <!-- Payment Status Badge -->
                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                @php
                                    $methodBadges = [
                                        'bank_transfer' => ['class' => 'bg-primary', 'icon' => 'fa-building-columns', 'label' => __('HR.BankTransfer')],
                                        'cash' => ['class' => 'bg-success', 'icon' => 'fa-money-bill', 'label' => __('HR.Cash')],
                                        'cheque' => ['class' => 'bg-info', 'icon' => 'fa-file-invoice', 'label' => __('HR.Cheque')],
                                        'wallet' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-wallet', 'label' => __('HR.Wallet')],
                                        'other' => ['class' => 'bg-secondary', 'icon' => 'fa-ellipsis', 'label' => __('HR.Other')],
                                    ];
                                    $methodInfo = $methodBadges[$payment->payment_method] ?? ['class' => 'bg-secondary', 'icon' => 'fa-circle', 'label' => $payment->payment_method];
                                @endphp
                                <span class="badge {{ $methodInfo['class'] }} fs-6">
                                    <i class="fas {{ $methodInfo['icon'] }} me-1" aria-hidden="true"></i>
                                    {{ $methodInfo['label'] }}
                                </span>
                                <span class="badge bg-success fs-6">
                                    <i class="fas fa-check-circle me-1" aria-hidden="true"></i>
                                    {{ __('HR.Paid') }}
                                </span>
                            </div>
                        </div>

                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card bg-success bg-opacity-10 border-0">
                                    <div class="card-body text-center">
                                        <i class="fas fa-coins fa-2x text-success mb-2"></i>
                                        <h3 class="mb-0">{{ number_format($payment->paid_amount, 2) }}</h3>
                                        <small class="text-muted">{{ __('HR.PaidAmount') }} ({{ __('HR.EGP') }})</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-info bg-opacity-10 border-0">
                                    <div class="card-body text-center">
                                        <i class="fas fa-calendar-alt fa-2x text-info mb-2"></i>
                                        <h3 class="mb-0">{{ $payment->payment_date?->format('d/m/Y') ?? '-' }}</h3>
                                        <small class="text-muted">{{ __('HR.PaymentDate') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-warning bg-opacity-10 border-0">
                                    <div class="card-body text-center">
                                        <i class="fas fa-user-shield fa-2x text-warning mb-2"></i>
                                        <h3 class="mb-0">
                                            {{ $payment->processor?->name ?? __('HR.Unknown') }}
                                        </h3>
                                        <small class="text-muted">{{ __('HR.ProcessedBy') }}</small>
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
                                                    <strong>{{ $payment->payslip?->staff?->first_name }} {{ $payment->payslip?->staff?->last_name }}</strong>
                                                </td>
                                            </tr>
                                            @if($payment->payslip?->staff?->employee_number)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.EmployeeNumber') }}</th>
                                                <td>
                                                    <span class="badge bg-secondary">#{{ $payment->payslip->staff->employee_number }}</span>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($payment->payslip?->staff?->department)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Department') }}</th>
                                                <td>{{ $payment->payslip->staff->department->name_ar ?? $payment->payslip->staff->department->name_en }}</td>
                                            </tr>
                                            @endif
                                            @if($payment->payslip?->staff?->email)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Email') }}</th>
                                                <td>{{ $payment->payslip->staff->email }}</td>
                                            </tr>
                                            @endif
                                            @if($payment->payslip?->staff?->phone)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Phone') }}</th>
                                                <td>{{ $payment->payslip->staff->phone }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 2: Payment Information -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-receipt me-2 text-success"></i>
                                            {{ __('HR.PaymentInformation') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.PaymentMethod') }}</th>
                                                <td>
                                                    <span class="badge {{ $methodInfo['class'] }}">
                                                        {{ $methodInfo['label'] }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.PaidAmount') }}</th>
                                                <td>
                                                    <strong class="text-success">{{ number_format($payment->paid_amount, 2) }} {{ __('HR.EGP') }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.PaymentDate') }}</th>
                                                <td>
                                                    {{ $payment->payment_date?->translatedFormat('d F Y') ?? '-' }}
                                                </td>
                                            </tr>
                                            @if($payment->reference_number)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.ReferenceNumber') }}</th>
                                                <td>
                                                    <span class="text-monospace">{{ $payment->reference_number }}</span>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($payment->bank_name)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.BankName') }}</th>
                                                <td>{{ $payment->bank_name }}</td>
                                            </tr>
                                            @endif
                                            @if($payment->account_number)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.AccountNumber') }}</th>
                                                <td>
                                                    <span class="text-monospace">{{ $payment->account_number }}</span>
                                                </td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 3: Payslip Summary with Full Financial Breakdown -->
                            <div class="col-12">
                                <div class="card border-primary mb-4">
                                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-file-invoice me-2"></i>
                                            {{ __('HR.PayslipSummary') }}
                                        </h5>
                                        <span class="badge bg-light text-primary">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $startDate?->format('d/m/Y') }} - {{ $endDate?->format('d/m/Y') }}
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        
                                        <!-- Main Summary Row -->
                                        <div class="row mb-4 pb-3 border-bottom">
                                            <div class="col-md-3">
                                                <strong class="d-block text-muted small">{{ __('HR.CycleName') }}</strong>
                                                <span class="fw-semibold">{{ $payment->payslip?->cycle?->name ?? '-' }}</span>
                                            </div>
                                            <div class="col-md-3">
                                                <strong class="d-block text-muted small">{{ __('HR.GrossSalary') }}</strong>
                                                <span class="fw-semibold">{{ number_format($payment->payslip?->gross_salary ?? 0, 2) }} {{ __('HR.EGP') }}</span>
                                            </div>
                                            <div class="col-md-3">
                                                <strong class="d-block text-muted small">{{ __('HR.TotalDeductions') }}</strong>
                                                <span class="text-danger fw-semibold">-{{ number_format($payment->payslip?->total_deductions ?? 0, 2) }} {{ __('HR.EGP') }}</span>
                                            </div>
                                            <div class="col-md-3">
                                                <strong class="d-block text-muted small">{{ __('HR.NetSalary') }}</strong>
                                                <span class="badge bg-success fs-6">{{ number_format($payment->payslip?->net_salary ?? 0, 2) }} {{ __('HR.EGP') }}</span>
                                            </div>
                                        </div>

                                        <!-- Detailed Financial Breakdown Tabs -->
                                        <ul class="nav nav-tabs mb-3" id="payslipTabs" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="structure-tab" data-bs-toggle="tab" data-bs-target="#structure" type="button">
                                                    <i class="fas fa-layer-group me-1"></i> {{ __('HR.SalaryStructure') }}
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="bonuses-tab" data-bs-toggle="tab" data-bs-target="#bonuses" type="button">
                                                    <i class="fas fa-gift me-1"></i> {{ __('HR.Bonuses') }} 
                                                    @if($bonuses->count() > 0)
                                                        <span class="badge bg-success ms-1">{{ $bonuses->count() }}</span>
                                                    @endif
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="deductions-tab" data-bs-toggle="tab" data-bs-target="#deductions" type="button">
                                                    <i class="fas fa-minus-circle me-1"></i> {{ __('HR.Deductions') }}
                                                    @if($deductions->count() > 0)
                                                        <span class="badge bg-danger ms-1">{{ $deductions->count() }}</span>
                                                    @endif
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="items-tab" data-bs-toggle="tab" data-bs-target="#items" type="button">
                                                    <i class="fas fa-list me-1"></i> {{ __('HR.PayslipItems') }}
                                                </button>
                                            </li>
                                        </ul>

                                        <div class="tab-content" id="payslipTabsContent">
                                            
                                            <!-- Tab 1: Salary Structure -->
                                            <div class="tab-pane fade show active" id="structure" role="tabpanel">
                                                @if($salaryStructure)
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <div class="card bg-light border-0 h-100">
                                                            <div class="card-body">
                                                                <h6 class="card-title text-primary">{{ __('HR.Earnings') }}</h6>
                                                                <table class="table table-borderless table-sm mb-0">
                                                                    <tr>
                                                                        <td class="text-muted">{{ __('HR.BasicSalary') }}</td>
                                                                        <td class="text-end fw-semibold">{{ number_format($salaryStructure->basic_salary, 2) }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-muted">{{ __('HR.HousingAllowance') }}</td>
                                                                        <td class="text-end text-success">+{{ number_format($salaryStructure->housing_allowance, 2) }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-muted">{{ __('HR.TransportAllowance') }}</td>
                                                                        <td class="text-end text-success">+{{ number_format($salaryStructure->transport_allowance, 2) }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="text-muted">{{ __('HR.OtherAllowances') }}</td>
                                                                        <td class="text-end text-success">+{{ number_format($salaryStructure->other_allowances, 2) }}</td>
                                                                    </tr>
                                                                    <tr class="border-top">
                                                                        <td class="text-muted fw-bold">{{ __('HR.SubTotalEarnings') }}</td>
                                                                        <td class="text-end fw-bold text-primary">
                                                                            {{ number_format($salaryStructure->basic_salary + $totalAllowances, 2) }}
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card bg-light border-0 h-100">
                                                            <div class="card-body">
                                                                <h6 class="card-title text-danger">{{ __('HR.FixedDeductions') }}</h6>
                                                                <table class="table table-borderless table-sm mb-0">
                                                                    @if($salaryStructure->fixed_deductions > 0)
                                                                    <tr>
                                                                        <td class="text-muted">{{ __('HR.StructureDeductions') }}</td>
                                                                        <td class="text-end text-danger">-{{ number_format($salaryStructure->fixed_deductions, 2) }}</td>
                                                                    </tr>
                                                                    @else
                                                                    <tr>
                                                                        <td colspan="2" class="text-muted small">{{ __('HR.NoFixedDeductions') }}</td>
                                                                    </tr>
                                                                    @endif
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card bg-primary bg-opacity-10 border-primary h-100">
                                                            <div class="card-body text-center">
                                                                <i class="fas fa-calculator fa-2x text-primary mb-2"></i>
                                                                <h6 class="text-muted">{{ __('HR.CalculatedFromStructure') }}</h6>
                                                                <h3 class="text-primary fw-bold">
                                                                    {{ number_format(($salaryStructure->basic_salary + $totalAllowances) - $salaryStructure->fixed_deductions, 2) }} {{ __('HR.EGP') }}
                                                                </h3>
                                                                <small class="text-muted">{{ __('HR.BeforeBonusesDeductions') }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @else
                                                <div class="alert alert-warning mb-0">
                                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                                    {{ __('HR.NoActiveSalaryStructure') }}
                                                </div>
                                                @endif
                                            </div>

                                            <!-- Tab 2: Bonuses -->
                                            <div class="tab-pane fade" id="bonuses" role="tabpanel">
                                                @if($bonuses->count() > 0)
                                                <div class="table-responsive">
                                                    <table class="table table-hover align-middle mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>{{ __('HR.Title') }}</th>
                                                                <th>{{ __('HR.Type') }}</th>
                                                                <th>{{ __('HR.Amount') }}</th>
                                                                <th>{{ __('HR.BonusDate') }}</th>
                                                                <th>{{ __('HR.ApprovedBy') }}</th>
                                                                <th>{{ __('HR.Source') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($bonuses as $bonus)
                                                            <tr>
                                                                <td>
                                                                    <strong>{{ $bonus->title }}</strong>
                                                                    @if(isset($bonus->description) && $bonus->description)
                                                                    <br><small class="text-muted">{{ Str::limit($bonus->description, 50) }}</small>
                                                                    @endif
                                                                </td>
                                                                <td><span class="badge bg-info">{{ $bonus->type_label ?? __('HR.Bonus') }}</span></td>
                                                                <td class="text-success fw-bold">+{{ number_format($bonus->amount, 2) }} {{ __('HR.EGP') }}</td>
                                                                <td>{{ $bonus->bonus_date?->format('d/m/Y') ?? '-' }}</td>
                                                                <td>{{ $bonus->approver?->name ?? '-' }}</td>
                                                                <td>
                                                                    @if(isset($bonus->source) && $bonus->source === 'linked')
                                                                        <span class="badge bg-primary">{{ __('HR.Linked') }}</span>
                                                                    @else
                                                                        <span class="badge bg-secondary">{{ __('HR.Direct') }}</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot class="table-light">
                                                            <tr>
                                                                <th colspan="2" class="text-end">{{ __('HR.TotalBonuses') }}:</th>
                                                                <th class="text-success">+{{ number_format($totalBonuses, 2) }} {{ __('HR.EGP') }}</th>
                                                                <th colspan="3"></th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                                @else
                                                <div class="alert alert-info mb-0">
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    {{ __('HR.NoBonusesInThisPeriod') }}
                                                </div>
                                                @endif
                                            </div>

                                            <!-- Tab 3: Deductions & Installments with Paid Tracking -->
                                            <div class="tab-pane fade" id="deductions" role="tabpanel">
                                                @if($deductions->count() > 0)
                                                <div class="table-responsive">
                                                    <table class="table table-hover align-middle mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>{{ __('HR.Title') }}</th>
                                                                <th>{{ __('HR.Type') }}</th>
                                                                <th>{{ __('HR.TotalAmount') }}</th>
                                                                <th>{{ __('HR.InstallmentValue') }}</th>
                                                                <th>{{ __('HR.DeductedThisPayment') }}</th>
                                                                <th>{{ __('HR.Status') }}</th>
                                                                <th>{{ __('HR.Progress') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($deductions as $deduction)
                                                            <tr class="{{ $deduction->installment_paid ?? false ? 'table-success' : '' }}">
                                                                <td>
                                                                    <strong>{{ $deduction->title }}</strong>
                                                                    @if($deduction->reason)
                                                                    <br><small class="text-muted">{{ Str::limit($deduction->reason, 40) }}</small>
                                                                    @endif
                                                                    <br>
                                                                    <small class="text-primary">
                                                                        <i class="fas fa-calendar-plus me-1"></i>
                                                                        {{ __('HR.CreatedAt') }}: {{ $deduction->created_at?->format('d/m/Y') }}
                                                                    </small>
                                                                </td>
                                                                <td>
                                                                    <span class="badge bg-warning text-dark">{{ $deduction->type_label }}</span>
                                                                    @if($deduction->is_installment)
                                                                    <br><small class="text-muted">{{ __('HR.Installment') }}</small>
                                                                    @else
                                                                    <br><small class="text-muted">{{ __('HR.OneTime') }}</small>
                                                                    @endif
                                                                </td>
                                                                <td class="text-danger fw-semibold">
                                                                    {{ number_format($deduction->total_amount, 2) }} {{ __('HR.EGP') }}
                                                                </td>
                                                                <td>
                                                                    @if($deduction->is_installment && isset($deduction->current_installment) && $deduction->current_installment)
                                                                    <div class="text-primary fw-bold">
                                                                        <i class="fas fa-coins me-1"></i>
                                                                        {{ number_format($deduction->current_installment->amount, 2) }} {{ __('HR.EGP') }}
                                                                    </div>
                                                                    <small class="text-muted">
                                                                        <i class="fas fa-calendar me-1"></i>
                                                                        {{ $deduction->current_installment->due_date?->format('d/m/Y') }}
                                                                    </small>
                                                                    @elseif($deduction->is_installment)
                                                                    <span class="badge bg-secondary">{{ __('HR.NoInstallmentDue') }}</span>
                                                                    @else
                                                                    <span class="badge bg-info">{{ __('HR.FullAmount') }}</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if(isset($deduction->installment_paid) && $deduction->installment_paid)
                                                                    <div class="text-success fw-bold">
                                                                        <i class="fas fa-check-circle me-1"></i>
                                                                        {{ number_format($deduction->installment_paid_amount ?? 0, 2) }} {{ __('HR.EGP') }}
                                                                    </div>
                                                                    <small class="text-success">
                                                                        <i class="fas fa-calendar-check me-1"></i>
                                                                        {{ $deduction->installment_paid_date?->format('d/m/Y') }}
                                                                    </small>
                                                                    <br>
                                                                    <span class="badge bg-success mt-1">{{ __('HR.PaidFromSalary') }}</span>
                                                                    @elseif(isset($deduction->amount_this_period) && $deduction->amount_this_period > 0)
                                                                    <div class="text-danger fw-bold">
                                                                        -{{ number_format($deduction->amount_this_period, 2) }} {{ __('HR.EGP') }}
                                                                    </div>
                                                                    <small class="text-muted">{{ __('HR.ScheduledForDeduction') }}</small>
                                                                    @else
                                                                    <span class="badge bg-secondary">{{ __('HR.NotDeducted') }}</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @php
                                                                        $statusColors = [
                                                                            'active' => 'bg-success',
                                                                            'completed' => 'bg-secondary',
                                                                            'pending' => 'bg-warning text-dark',
                                                                            'cancelled' => 'bg-danger'
                                                                        ];
                                                                    @endphp
                                                                    <span class="badge {{ $statusColors[$deduction->status] ?? 'bg-light' }}">
                                                                        {{ $deduction->status_label }}
                                                                    </span>
                                                                    @if(isset($deduction->installment_paid) && $deduction->installment_paid)
                                                                    <br>
                                                                    <span class="badge bg-success mt-1">
                                                                        <i class="fas fa-check me-1"></i> {{ __('HR.Paid') }}
                                                                    </span>
                                                                    @endif
                                                                </td>
                                                                <td style="min-width: 140px;">
                                                                    <div class="progress" style="height: 22px;">
                                                                        <div class="progress-bar {{ ($deduction->progress_percentage ?? 0) >= 100 ? 'bg-success' : 'bg-danger' }}" 
                                                                             role="progressbar" 
                                                                             style="width: {{ $deduction->progress_percentage ?? 0 }}%">
                                                                            <small>{{ $deduction->progress_percentage ?? 0 }}%</small>
                                                                        </div>
                                                                    </div>
                                                                    <small class="text-muted d-block mt-1">
                                                                        <i class="fas fa-arrow-down me-1"></i>
                                                                        {{ __('HR.Deducted') }}: {{ number_format($deduction->deducted_amount ?? 0, 2) }}
                                                                    </small>
                                                                    <small class="text-muted d-block">
                                                                        <i class="fas fa-arrow-up me-1"></i>
                                                                        {{ __('HR.Remaining') }}: {{ number_format($deduction->remaining_amount ?? 0, 2) }}
                                                                    </small>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot class="table-light">
                                                            <tr>
                                                                <th colspan="3" class="text-end">{{ __('HR.TotalDeductionsCreatedInPeriod') }}:</th>
                                                                <th class="text-danger">
                                                                    {{ number_format($deductions->sum('total_amount'), 2) }} {{ __('HR.EGP') }}
                                                                </th>
                                                                <th colspan="3"></th>
                                                            </tr>
                                                            @if(isset($totalInstallmentsPaid) && $totalInstallmentsPaid > 0)
                                                            <tr class="table-success">
                                                                <th colspan="4" class="text-end">
                                                                    <i class="fas fa-check-circle me-1"></i>
                                                                    {{ __('HR.TotalInstallmentsPaidThisPayment') }}:
                                                                </th>
                                                                <th class="text-success fw-bold">
                                                                    {{ number_format($totalInstallmentsPaid, 2) }} {{ __('HR.EGP') }}
                                                                </th>
                                                                <th colspan="2"></th>
                                                            </tr>
                                                            @endif
                                                            <tr class="table-danger">
                                                                <th colspan="4" class="text-end">{{ __('HR.TotalDeductedThisPeriod') }}:</th>
                                                                <th class="text-danger fw-bold">
                                                                    -{{ number_format($totalDeductionsThisPeriod, 2) }} {{ __('HR.EGP') }}
                                                                </th>
                                                                <th colspan="2"></th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                                
                                                <!-- Quick Summary Cards -->
                                                <div class="row g-3 mt-3">
                                                    <div class="col-md-4">
                                                        <div class="card border-success bg-success bg-opacity-10">
                                                            <div class="card-body text-center">
                                                                <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                                                                <h4 class="text-success mb-0">{{ number_format($totalInstallmentsPaid ?? 0, 2) }}</h4>
                                                                <small class="text-muted">{{ __('HR.InstallmentsPaid') }} ({{ __('HR.EGP') }})</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card border-danger bg-danger bg-opacity-10">
                                                            <div class="card-body text-center">
                                                                <i class="fas fa-minus-circle text-danger fa-2x mb-2"></i>
                                                                <h4 class="text-danger mb-0">{{ number_format($totalDeductionsThisPeriod, 2) }}</h4>
                                                                <small class="text-muted">{{ __('HR.TotalDeductions') }} ({{ __('HR.EGP') }})</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card border-primary bg-primary bg-opacity-10">
                                                            <div class="card-body text-center">
                                                                <i class="fas fa-list text-primary fa-2x mb-2"></i>
                                                                <h4 class="text-primary mb-0">{{ $deductions->count() }}</h4>
                                                                <small class="text-muted">{{ __('HR.TotalDeductionRecords') }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                @else
                                                <div class="alert alert-info mb-0">
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    {{ __('HR.NoDeductionsCreatedInThisPeriod') }}
                                                </div>
                                                @endif
                                            </div>

                                            <!-- Tab 4: Payslip Items -->
                                            <div class="tab-pane fade" id="items" role="tabpanel">
                                                @if($payslipItems->isNotEmpty())
                                                <div class="accordion" id="payslipItemsAccordion">
                                                    @foreach($payslipItems as $type => $items)
                                                    <div class="accordion-item">
                                                        <h2 class="accordion-header">
                                                            <button class="accordion-button {{ !$loop->first ? 'collapsed' : '' }}" 
                                                                    type="button" 
                                                                    data-bs-toggle="collapse" 
                                                                    data-bs-target="#collapse{{ $type }}">
                                                                <i class="fas fa-{{ $type == 'bonus' ? 'gift text-success' : ($type == 'deduction' ? 'minus-circle text-danger' : 'plus-circle text-info') }} me-2"></i>
                                                                {{ __('HR.' . ucfirst($type)) }} ({{ $items->count() }})
                                                            </button>
                                                        </h2>
                                                        <div id="collapse{{ $type }}" 
                                                             class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" 
                                                             data-bs-parent="#payslipItemsAccordion">
                                                            <div class="accordion-body p-0">
                                                                <table class="table table-sm mb-0">
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th>{{ __('HR.Description') }}</th>
                                                                            <th>{{ __('HR.Amount') }}</th>
                                                                            <th>{{ __('HR.Reference') }}</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach($items as $item)
                                                                        <tr>
                                                                            <td>{{ $item->description ?? $item->reference?->title ?? '-' }}</td>
                                                                            <td class="{{ $item->type == 'deduction' ? 'text-danger' : 'text-success' }} fw-bold">
                                                                                {{ $item->type == 'deduction' ? '-' : '+' }}{{ number_format($item->amount, 2) }} {{ __('HR.EGP') }}
                                                                            </td>
                                                                            <td>
                                                                                @if($item->reference)
                                                                                    <span class="badge bg-secondary">
                                                                                        {{ class_basename(get_class($item->reference)) }} #{{ Str::limit($item->reference_id, 8, '') }}
                                                                                    </span>
                                                                                @else
                                                                                    <span class="text-muted">{{ __('HR.SystemGenerated') }}</span>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                                @else
                                                <div class="alert alert-secondary mb-0">
                                                    <i class="fas fa-list me-2"></i>
                                                    {{ __('HR.NoAdditionalItemsInPayslip') }}
                                                </div>
                                                @endif
                                            </div>

                                        </div>

                                        <!-- Final Calculation Footer -->
                                        <div class="mt-4 pt-3 border-top">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    <h6 class="text-muted mb-2">{{ __('HR.CalculationSummary') }}</h6>
                                                    <div class="d-flex flex-wrap gap-3 small">
                                                        <span><i class="fas fa-plus text-success me-1"></i> {{ __('HR.Base') }}: {{ number_format($salaryStructure?->basic_salary ?? $payment->payslip?->gross_salary ?? 0, 2) }}</span>
                                                        <span><i class="fas fa-plus text-success me-1"></i> {{ __('HR.Allowances') }}: {{ number_format($totalAllowances, 2) }}</span>
                                                        <span><i class="fas fa-plus text-info me-1"></i> {{ __('HR.Bonuses') }}: {{ number_format($totalBonuses, 2) }}</span>
                                                        <span><i class="fas fa-minus text-danger me-1"></i> {{ __('HR.FixedDeductions') }}: {{ number_format($salaryStructure?->fixed_deductions ?? 0, 2) }}</span>
                                                        <span><i class="fas fa-minus text-danger me-1"></i> {{ __('HR.PeriodDeductions') }}: {{ number_format($totalDeductionsThisPeriod, 2) }}</span>
                                                        @if(isset($totalInstallmentsPaid) && $totalInstallmentsPaid > 0)
                                                        <span><i class="fas fa-check-circle text-success me-1"></i> {{ __('HR.InstallmentsPaid') }}: {{ number_format($totalInstallmentsPaid, 2) }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-4 text-md-end">
                                                    <div class="d-inline-block text-end">
                                                        <small class="text-muted d-block">{{ __('HR.FinalNetSalary') }}</small>
                                                        <h3 class="text-primary fw-bold mb-0">
                                                            {{ number_format($payment->payslip?->net_salary ?? 0, 2) }} {{ __('HR.EGP') }}
                                                        </h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Column 4: Notes -->
                            @if($payment->notes)
                            <div class="col-12">
                                <div class="card border-0">
                                    <div class="card-body">
                                        <h5 class="card-title mb-2">
                                            <i class="fas fa-sticky-note me-2 text-warning"></i>
                                            {{ __('HR.Notes') }}
                                        </h5>
                                        <p class="card-text mb-0" style="white-space: pre-wrap;">{{ $payment->notes }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Column 5: System Information -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-info-circle me-2 text-secondary"></i>
                                            {{ __('HR.SystemInformation') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.CreatedAt') }}</th>
                                                <td>{{ $payment->created_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.UpdatedAt') }}</th>
                                                <td>{{ $payment->updated_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.PaymentID') }}</th>
                                                <td><span class="text-monospace small">{{ $payment->id }}</span></td>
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
                    <a href="{{ route('HR.manager.payroll.payments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-2"></i> {{ __('HR.BackToList') }}
                    </a>
                    @if(Auth::guard('admin')->user()->hasPermission('print_payslip'))
                        <a href="{{ route('HR.manager.payroll.payslips.print', $payment->payslip_id) }}" 
                           class="btn btn-info" target="_blank">
                            <i class="fas fa-print me-2"></i> {{ __('HR.PrintReceipt') }}
                        </a>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // إخفاء التنبيهات تلقائياً
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }, 5000);
        });
    });

    // اختصارات لوحة المفاتيح
    document.addEventListener('keydown', function(e) {
        // P للطباعة
        if (e.key.toLowerCase() === 'p' && !e.ctrlKey && !e.metaKey) {
            e.preventDefault();
            const printBtn = document.querySelector('a[href*="/print"]');
            if (printBtn) {
                window.open(printBtn.href, '_blank');
            }
        }
        // Escape للرجوع
        if (e.key === 'Escape') {
            e.preventDefault();
            window.location.href = "{{ route('HR.manager.payroll.payments.index') }}";
        }
    });
</script>
@endpush