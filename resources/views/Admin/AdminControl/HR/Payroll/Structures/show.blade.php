@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.payroll.structures.index') }}">{{ __('HR.SalaryStructures') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.StructureDetails') }}</li>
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
                            <i class="fas fa-money-bill-wave me-2 text-success"></i>
                            {{ __('HR.StructureDetails') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.payroll.structures.index') }}" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-list"></i> {{ __('HR.BackToList') }}
                            </a>
                            @if(Auth::guard('admin')->user()->hasPermission('edit_salary_structures'))
                                <a href="{{ route('HR.manager.payroll.structures.edit', $structure->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> {{ __('HR.Edit') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Main Details Card -->
                <div class="card">
                    <div class="card-body">
                        
                        <!-- Staff & Status Banner -->
                        <div class="text-center mb-4 pb-3 border-bottom">
                            <div class="d-flex justify-content-center align-items-center mb-3">
                                @if($structure->staff?->avatar)
                                    <img src="{{ asset('storage/' . $structure->staff->avatar) }}" 
                                         class="rounded-circle me-3" 
                                         width="64" height="64" 
                                         alt="{{ $structure->staff->first_name }}">
                                @else
                                    <div class="bg-secondary rounded-circle me-3 d-flex align-items-center justify-content-center text-white" 
                                         style="width: 64px; height: 64px; font-size: 24px;">
                                        {{ mb_substr($structure->staff?->first_name ?? '?', 0, 1) }}
                                    </div>
                                @endif
                                <div class="text-start">
                                    <h4 class="mb-1">{{ $structure->staff?->first_name }} {{ $structure->staff?->last_name }}</h4>
                                    @if($structure->staff?->employee_number)
                                        <span class="badge bg-secondary">#{{ $structure->staff->employee_number }}</span>
                                    @endif
                                    @if($structure->staff?->department)
                                        <br><small class="text-muted">{{ $structure->staff->department->name_ar ?? $structure->staff->department->name_en }}</small>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Status Badges -->
                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                <span class="badge bg-{{ $structure->is_active ? 'success' : 'secondary' }} fs-6">
                                    <i class="fas fa-{{ $structure->is_active ? 'check-circle' : 'times-circle' }} me-1"></i>
                                    {{ $structure->is_active ? __('HR.Active') : __('HR.Inactive') }}
                                </span>
                                <span class="badge bg-{{ $structure->payment_frequency === 'monthly' ? 'primary' : 
                                       ($structure->payment_frequency === 'weekly' ? 'info' : 
                                       ($structure->payment_frequency === 'daily' ? 'success' : 'warning')) }} fs-6">
                                    {{ $structure->frequency_label }}
                                </span>
                                @if($structure->payment_frequency === 'hourly' && $structure->hourly_rate)
                                    <span class="badge bg-light text-dark border fs-6">
                                        {{ number_format($structure->hourly_rate, 2) }} {{ __('HR.EGP') }}/{{ __('HR.Hour') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Details Grid -->
                        <div class="row">
                            
                            <!-- Column 1: Salary Components -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-coins me-2 text-success"></i>
                                            {{ __('HR.SalaryComponents') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="50%" class="text-muted">{{ __('HR.BasicSalary') }}</th>
                                                <td class="text-end fw-bold">
                                                    {{ number_format($structure->basic_salary ?? 0, 2) }} {{ __('HR.EGP') }}
                                                </td>
                                            </tr>
                                            @if($structure->payment_frequency === 'hourly')
                                            <tr>
                                                <th class="text-muted">{{ __('HR.HourlyRate') }}</th>
                                                <td class="text-end fw-bold">
                                                    {{ number_format($structure->hourly_rate ?? 0, 2) }} {{ __('HR.EGP') }}/{{ __('HR.Hour') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.ExpectedDays') }}</th>
                                                <td class="text-end">
                                                    {{ $structure->expected_days_per_period }} {{ __('HR.Days') }}
                                                </td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th class="text-muted">{{ __('HR.HousingAllowance') }}</th>
                                                <td class="text-end text-success">
                                                    +{{ number_format($structure->housing_allowance ?? 0, 2) }} {{ __('HR.EGP') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.TransportAllowance') }}</th>
                                                <td class="text-end text-success">
                                                    +{{ number_format($structure->transport_allowance ?? 0, 2) }} {{ __('HR.EGP') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.OtherAllowances') }}</th>
                                                <td class="text-end text-success">
                                                    +{{ number_format($structure->other_allowances ?? 0, 2) }} {{ __('HR.EGP') }}
                                                </td>
                                            </tr>
                                            <tr class="border-top">
                                                <th class="text-muted">{{ __('HR.TotalAllowances') }}</th>
                                                <td class="text-end fw-bold text-success">
                                                    +{{ number_format(($structure->housing_allowance ?? 0) + ($structure->transport_allowance ?? 0) + ($structure->other_allowances ?? 0), 2) }} {{ __('HR.EGP') }}
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 2: Deductions & Net Salary -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-calculator me-2 text-primary"></i>
                                            {{ __('HR.SalaryCalculation') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="50%" class="text-muted">{{ __('HR.FixedDeductions') }}</th>
                                                <td class="text-end text-danger">
                                                    -{{ number_format($structure->fixed_deductions ?? 0, 2) }} {{ __('HR.EGP') }}
                                                </td>
                                            </tr>
                                            <tr class="border-top">
                                                <th class="text-muted">{{ __('HR.GrossSalary') }}</th>
                                                <td class="text-end fw-bold">
                                                    {{ number_format($structure->total_gross, 2) }} {{ __('HR.EGP') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.TotalDeductions') }}</th>
                                                <td class="text-end text-danger">
                                                    -{{ number_format($structure->total_fixed_deductions, 2) }} {{ __('HR.EGP') }}
                                                </td>
                                            </tr>
                                            <tr class="border-top border-2">
                                                <th class="text-muted fs-5">{{ __('HR.NetSalary') }}</th>
                                                <td class="text-end">
                                                    <span class="badge bg-primary fs-4">
                                                        {{ number_format(($structure->total_gross ?? 0) - ($structure->total_fixed_deductions ?? 0), 2) }} {{ __('HR.EGP') }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 3: Notes -->
                            @if($structure->notes)
                            <div class="col-12">
                                <div class="card border-0">
                                    <div class="card-body">
                                        <h5 class="card-title mb-2">
                                            <i class="fas fa-sticky-note me-2 text-warning"></i>
                                            {{ __('HR.Notes') }}
                                        </h5>
                                        <p class="card-text mb-0" style="white-space: pre-wrap;">{{ $structure->notes }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Column 4: System Information -->
                            <div class="col-12">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-info-circle me-2 text-info"></i>
                                            {{ __('HR.SystemInformation') }}
                                        </h5>
                                        
                                        <div class="row">
                                            <div class="col-md-4">
                                                <strong class="d-block text-muted small">{{ __('HR.CreatedAt') }}</strong>
                                                <span>{{ $structure->created_at?->format('Y-m-d H:i') ?? '-' }}</span>
                                                @if($structure->creator)
                                                    <br><small class="text-muted">{{ $structure->creator->name }}</small>
                                                @endif
                                            </div>
                                            <div class="col-md-4">
                                                <strong class="d-block text-muted small">{{ __('HR.UpdatedAt') }}</strong>
                                                <span>{{ $structure->updated_at?->format('Y-m-d H:i') ?? '-' }}</span>
                                                @if($structure->updater)
                                                    <br><small class="text-muted">{{ $structure->updater->name }}</small>
                                                @endif
                                            </div>
                                            <div class="col-md-4">
                                                <strong class="d-block text-muted small">{{ __('HR.StructureID') }}</strong>
                                                <span class="text-monospace small">{{ $structure->id }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Related Payslips Section -->
                        @if($structure->payslips->count() > 0)
                        <div class="mt-4 pt-4 border-top">
                            <h5 class="mb-3">
                                <i class="fas fa-file-invoice me-2 text-info"></i>
                                {{ __('HR.RelatedPayslips') }}
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('HR.Cycle') }}</th>
                                            <th>{{ __('HR.Period') }}</th>
                                            <th class="text-end">{{ __('HR.NetSalary') }}</th>
                                            <th>{{ __('HR.Status') }}</th>
                                            <th class="text-center">{{ __('HR.Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($structure->payslips->take(5) as $payslip)
                                        <tr>
                                            <td>{{ $payslip->cycle?->name ?? '-' }}</td>
                                            <td>
                                                {{ $payslip->cycle?->start_date?->format('d/m/Y') ?? '-' }} 
                                                - 
                                                {{ $payslip->cycle?->end_date?->format('d/m/Y') ?? '-' }}
                                            </td>
                                            <td class="text-end fw-bold">
                                                {{ number_format($payslip->net_salary ?? 0, 2) }} {{ __('HR.EGP') }}
                                            </td>
                                            <td>
                                                @if($payslip->status === 'paid')
                                                    <span class="badge bg-success">{{ __('HR.Paid') }}</span>
                                                @elseif($payslip->status === 'approved')
                                                    <span class="badge bg-info">{{ __('HR.Approved') }}</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">{{ __('HR.Draft') }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('HR.manager.payroll.payslips.show', $payslip->id) }}" 
                                                   class="btn btn-sm btn-info" 
                                                   title="{{ __('HR.View') }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($structure->payslips->count() > 5)
                                <small class="text-muted">
                                    {{ __('HR.AndMore', ['count' => $structure->payslips->count() - 5]) }}
                                </small>
                            @endif
                        </div>
                        @endif

                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-center mt-4 gap-2">
                    <a href="{{ route('HR.manager.payroll.structures.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-2"></i> {{ __('HR.BackToList') }}
                    </a>
                    @if(Auth::guard('admin')->user()->hasPermission('edit_salary_structures'))
                        <a href="{{ route('HR.manager.payroll.structures.edit', $structure->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i> {{ __('HR.Edit') }}
                        </a>
                    @endif
                    @if(Auth::guard('admin')->user()->hasPermission('delete_salary_structures') && !$structure->payslips->count())
                        <form action="{{ route('HR.manager.payroll.structures.destroy', $structure->id) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirmDelete('{{ $structure->staff?->first_name }} {{ $structure->staff?->last_name }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i> {{ __('HR.Delete') }}
                            </button>
                        </form>
                    @elseif($structure->payslips->count())
                        <button type="button" class="btn btn-secondary" disabled title="{{ __('HR.CannotDeleteHasPayslips') }}">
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
    function confirmDelete(staffName) {
        return confirm("{{ __('HR.ConfirmDeleteStructure') }}\n\n" + staffName + "\n\n{{ __('HR.AreYouSure') }}");
    }

    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });

    // Keyboard shortcut: E to edit
    document.addEventListener('keydown', function(e) {
        if (e.key.toLowerCase() === 'e' && !e.ctrlKey && !e.metaKey) {
            const editBtn = document.querySelector('a[href*="/edit"]');
            if (editBtn) {
                e.preventDefault();
                editBtn.click();
            }
        }
        // Escape to go back
        if (e.key === 'Escape') {
            e.preventDefault();
            window.location.href = "{{ route('HR.manager.payroll.structures.index') }}";
        }
    });
</script>
@endpush