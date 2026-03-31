@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.payroll.bonuses.index') }}">{{ __('HR.SalaryBonuses') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.BonusDetails') }}</li>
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
                            <i class="fas fa-gift me-2 text-success"></i>
                            {{ __('HR.BonusDetails') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.payroll.bonuses.index') }}" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-list"></i> {{ __('HR.BackToList') }}
                            </a>
                            @if(Auth::guard('admin')->user()->hasPermission('edit_salary_bonuses') && $bonus->status === 'pending')
                                <a href="{{ route('HR.manager.payroll.bonuses.edit', $bonus->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> {{ __('HR.Edit') }}
                                </a>
                            @endif
                            @if(Auth::guard('admin')->user()->hasPermission('approve_salary_bonuses') && $bonus->status === 'pending')
                                <form action="{{ route('HR.manager.payroll.bonuses.approve', $bonus->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('{{ __('HR.ConfirmApproveBonus') }}')">
                                        <i class="fas fa-check"></i> {{ __('HR.Approve') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Main Details Card -->
                <div class="card">
                    <div class="card-body">
                        
                        <!-- Bonus Header Banner -->
                        <div class="text-center mb-4 pb-3 border-bottom">
                            <h2 class="mb-1 text-success">{{ $bonus->title }}</h2>
                            <div class="d-flex justify-content-center gap-2 flex-wrap mt-2">
                                @php
                                    $statusBadges = [
                                        'pending' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-clock', 'label' => __('HR.Pending')],
                                        'approved' => ['class' => 'bg-success', 'icon' => 'fa-check', 'label' => __('HR.Approved')],
                                        'paid' => ['class' => 'bg-info', 'icon' => 'fa-money-bill', 'label' => __('HR.Paid')],
                                        'cancelled' => ['class' => 'bg-danger', 'icon' => 'fa-times', 'label' => __('HR.Cancelled')],
                                    ];
                                    $statusInfo = $statusBadges[$bonus->status] ?? ['class' => 'bg-secondary', 'icon' => 'fa-circle', 'label' => $bonus->status];
                                    
                                    $typeBadges = [
                                        'performance' => 'bg-primary',
                                        'holiday' => 'bg-success',
                                        'achievement' => 'bg-info',
                                        'commission' => 'bg-warning text-dark',
                                        'other' => 'bg-secondary',
                                    ];
                                @endphp
                                <span class="badge {{ $statusInfo['class'] }} fs-6">
                                    <i class="fas {{ $statusInfo['icon'] }} me-1"></i>
                                    {{ $statusInfo['label'] }}
                                </span>
                                <span class="badge {{ $typeBadges[$bonus->type] ?? 'bg-secondary' }} fs-6">
                                    {{ $bonus->type_label }}
                                </span>
                                @if($bonus->is_taxable)
                                    <span class="badge bg-dark fs-6">
                                        <i class="fas fa-percent me-1"></i>
                                        {{ __('HR.Taxable') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card bg-success bg-opacity-10 border-0">
                                    <div class="card-body text-center">
                                        <i class="fas fa-coins fa-2x text-success mb-2"></i>
                                        <h3 class="mb-0">{{ number_format($bonus->amount, 2) }}</h3>
                                        <small class="text-muted">{{ __('HR.BonusAmount') }} ({{ __('HR.EGP') }})</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-info bg-opacity-10 border-0">
                                    <div class="card-body text-center">
                                        <i class="fas fa-calendar-alt fa-2x text-info mb-2"></i>
                                        <h3 class="mb-0">{{ $bonus->bonus_date?->format('d/m/Y') ?? '-' }}</h3>
                                        <small class="text-muted">{{ __('HR.BonusDate') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-warning bg-opacity-10 border-0">
                                    <div class="card-body text-center">
                                        <i class="fas fa-info-circle fa-2x text-warning mb-2"></i>
                                        <h3 class="mb-0">{{ $bonus->is_taxable ? __('HR.Yes') : __('HR.No') }}</h3>
                                        <small class="text-muted">{{ __('HR.Taxable') }}</small>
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
                                                    <strong>{{ $bonus->staff?->first_name }} {{ $bonus->staff?->last_name }}</strong>
                                                </td>
                                            </tr>
                                            @if($bonus->staff?->employee_number)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.EmployeeNumber') }}</th>
                                                <td>
                                                    <span class="badge bg-secondary">#{{ $bonus->staff->employee_number }}</span>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($bonus->staff?->department)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Department') }}</th>
                                                <td>{{ $bonus->staff->department->name_ar ?? $bonus->staff->department->name_en }}</td>
                                            </tr>
                                            @endif
                                            @if($bonus->staff?->email)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Email') }}</th>
                                                <td>{{ $bonus->staff->email }}</td>
                                            </tr>
                                            @endif
                                            @if($bonus->staff?->phone)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Phone') }}</th>
                                                <td>{{ $bonus->staff->phone }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 2: Bonus Information -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-gift me-2 text-success"></i>
                                            {{ __('HR.BonusInformation') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.Title') }}</th>
                                                <td>{{ $bonus->title }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.BonusType') }}</th>
                                                <td>
                                                    <span class="badge {{ $typeBadges[$bonus->type] ?? 'bg-secondary' }}">
                                                        {{ $bonus->type_label }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Amount') }}</th>
                                                <td>
                                                    <strong class="text-success">{{ number_format($bonus->amount, 2) }} {{ __('HR.EGP') }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.BonusDate') }}</th>
                                                <td>
                                                    {{ $bonus->bonus_date?->translatedFormat('d F Y') ?? '-' }}
                                                </td>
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

                            <!-- Column 3: Description -->
                            @if($bonus->description)
                            <div class="col-12">
                                <div class="card border-0">
                                    <div class="card-body">
                                        <h5 class="card-title mb-2">
                                            <i class="fas fa-sticky-note me-2 text-warning"></i>
                                            {{ __('HR.Description') }}
                                        </h5>
                                        <p class="card-text mb-0" style="white-space: pre-wrap;">{{ $bonus->description }}</p>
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
                                                    @if($bonus->creator)
                                                        <i class="fas fa-user-shield me-1 text-muted"></i>
                                                        {{ $bonus->creator->name }}
                                                    @else
                                                        <span class="text-muted">{{ __('HR.Unknown') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.CreatedAt') }}</th>
                                                <td>{{ $bonus->created_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                            </tr>
                                            @if($bonus->approved_at)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.ApprovedBy') }}</th>
                                                <td>
                                                    @if($bonus->approver)
                                                        {{ $bonus->approver->name }}
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.ApprovedAt') }}</th>
                                                <td>{{ $bonus->approved_at?->format('Y-m-d H:i') }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th class="text-muted">{{ __('HR.BonusID') }}</th>
                                                <td><span class="text-monospace small">{{ $bonus->id }}</span></td>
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
                    <a href="{{ route('HR.manager.payroll.bonuses.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-2"></i> {{ __('HR.BackToList') }}
                    </a>
                    @if(Auth::guard('admin')->user()->hasPermission('edit_salary_bonuses') && $bonus->status === 'pending')
                        <a href="{{ route('HR.manager.payroll.bonuses.edit', $bonus->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i> {{ __('HR.Edit') }}
                        </a>
                    @endif
                    @if(Auth::guard('admin')->user()->hasPermission('approve_salary_bonuses') && $bonus->status === 'pending')
                        <form action="{{ route('HR.manager.payroll.bonuses.approve', $bonus->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('{{ __('HR.ConfirmApproveBonus') }}')">
                                <i class="fas fa-check me-2"></i> {{ __('HR.Approve') }}
                            </button>
                        </form>
                    @endif
                    @if(Auth::guard('admin')->user()->hasPermission('delete_salary_bonuses') && $bonus->status === 'pending')
                        <form action="{{ route('HR.manager.payroll.bonuses.destroy', $bonus->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete('{{ $bonus->title }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i> {{ __('HR.Delete') }}
                            </button>
                        </form>
                    @elseif($bonus->status !== 'pending')
                        <button type="button" class="btn btn-secondary" disabled title="{{ __('HR.CannotEditProcessedBonus') }}">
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
    function confirmDelete(bonusTitle) {
        return confirm("{{ __('HR.ConfirmDeleteBonus') }}\n\n" + bonusTitle + "\n\n{{ __('HR.AreYouSure') }}");
    }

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
        // E للتعديل (إذا كان مسموح)
        if (e.key.toLowerCase() === 'e' && !e.ctrlKey && !e.metaKey) {
            const editBtn = document.querySelector('a[href*="/edit"]');
            if (editBtn && editBtn.offsetParent !== null) {
                e.preventDefault();
                editBtn.click();
            }
        }
        // A للاعتماد (إذا كان مسموح)
        if (e.key.toLowerCase() === 'a' && !e.ctrlKey && !e.metaKey) {
            const approveBtn = document.querySelector('button[type="submit"]');
            if (approveBtn && approveBtn.offsetParent !== null && approveBtn.classList.contains('btn-success')) {
                e.preventDefault();
                if (confirm('{{ __("HR.ConfirmApproveBonus") }}')) {
                    approveBtn.click();
                }
            }
        }
        // Escape للرجوع
        if (e.key === 'Escape') {
            e.preventDefault();
            window.location.href = "{{ route('HR.manager.payroll.bonuses.index') }}";
        }
    });
</script>
@endpush