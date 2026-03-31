@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.SalaryBonuses') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-gift me-2 text-success"></i>
                            {{ __('HR.SalaryBonuses') }}
                        </h3>
                        <div class="card-tools">
                            @if(Auth::guard('admin')->user()->hasPermission('create_salary_bonuses'))
                                <a href="{{ route('HR.manager.payroll.bonuses.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> {{ __('HR.AddBonus') }}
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
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Filters Form -->
                        <form method="GET" action="{{ route('HR.manager.payroll.bonuses.index') }}" class="mb-4" id="filterForm">
                            <div class="row g-3">
                                
                                <!-- Staff Filter -->
                                <div class="col-md-4">
                                    <label class="form-label" for="staffFilter">{{ __('HR.Staff') }}</label>
                                    <select name="staff_id" id="staffFilter" class="form-select" onchange="this.form.submit()">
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
                                    <label class="form-label" for="typeFilter">{{ __('HR.BonusType') }}</label>
                                    <select name="type" id="typeFilter" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllTypes') }}</option>
                                        <option value="performance" {{ request('type') == 'performance' ? 'selected' : '' }}>{{ __('HR.Performance') }}</option>
                                        <option value="holiday" {{ request('type') == 'holiday' ? 'selected' : '' }}>{{ __('HR.Holiday') }}</option>
                                        <option value="achievement" {{ request('type') == 'achievement' ? 'selected' : '' }}>{{ __('HR.Achievement') }}</option>
                                        <option value="commission" {{ request('type') == 'commission' ? 'selected' : '' }}>{{ __('HR.Commission') }}</option>
                                        <option value="other" {{ request('type') == 'other' ? 'selected' : '' }}>{{ __('HR.Other') }}</option>
                                    </select>
                                </div>

                                <!-- Status Filter -->
                                <div class="col-md-3">
                                    <label class="form-label" for="statusFilter">{{ __('HR.Status') }}</label>
                                    <select name="status" id="statusFilter" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllStatuses') }}</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('HR.Pending') }}</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('HR.Approved') }}</option>
                                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>{{ __('HR.Paid') }}</option>
                                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('HR.Cancelled') }}</option>
                                    </select>
                                </div>

                                <!-- Reset Button -->
                                <div class="col-md-2 d-flex align-items-end gap-2">
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-filter me-1"></i> {{ __('HR.Filter') }}
                                    </button>
                                    <a href="{{ route('HR.manager.payroll.bonuses.index') }}" class="btn btn-outline-secondary" title="{{ __('HR.ResetFilters') }}" aria-label="{{ __('HR.ResetFilters') }}">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Bonuses Table -->
                        @if($bonuses->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle mb-0" role="table">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%" scope="col">#</th>
                                            <th width="18%" scope="col">{{ __('HR.Staff') }}</th>
                                            <th width="15%" scope="col">{{ __('HR.Title') }}</th>
                                            <th width="10%" class="text-center" scope="col">{{ __('HR.Type') }}</th>
                                            <th width="12%" class="text-end" scope="col">{{ __('HR.Amount') }}</th>
                                            <th width="12%" class="text-center" scope="col">{{ __('HR.Taxable') }}</th>
                                            <th width="10%" class="text-center" scope="col">{{ __('HR.BonusDate') }}</th>
                                            <th width="10%" class="text-center" scope="col">{{ __('HR.Status') }}</th>
                                            <th width="8%" class="text-center" scope="col">{{ __('HR.Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bonuses as $index => $bonus)
                                            <tr>
                                                <td>{{ $bonuses->firstItem() + $index }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($bonus->staff?->avatar)
                                                            <img src="{{ asset('storage/' . $bonus->staff->avatar) }}" 
                                                                 class="rounded-circle me-2" 
                                                                 width="32" height="32" 
                                                                 alt="{{ $bonus->staff->first_name }}">
                                                        @else
                                                            <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center text-white" 
                                                                 style="width: 32px; height: 32px; font-size: 12px;">
                                                                {{ mb_substr($bonus->staff?->first_name ?? '?', 0, 1) }}
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold">
                                                                {{ $bonus->staff?->first_name }} {{ $bonus->staff?->last_name }}
                                                            </div>
                                                            @if($bonus->staff?->employee_number)
                                                                <small class="text-muted">#{{ $bonus->staff->employee_number }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold">{{ $bonus->title }}</div>
                                                    <small class="text-muted">{{ Str::limit($bonus->description, 40) }}</small>
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $typeBadges = [
                                                            'performance' => 'bg-primary',
                                                            'holiday' => 'bg-success',
                                                            'achievement' => 'bg-info',
                                                            'commission' => 'bg-warning text-dark',
                                                            'other' => 'bg-secondary',
                                                        ];
                                                    @endphp
                                                    <span class="badge {{ $typeBadges[$bonus->type] ?? 'bg-secondary' }}">
                                                        {{ $bonus->type_label }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <span class="fw-bold text-success">
                                                        {{ number_format($bonus->amount ?? 0, 2) }} {{ __('HR.EGP') }}
                                                    </span>
                                                    @if($bonus->is_taxable)
                                                        <br><small class="text-muted">{{ __('HR.Taxable') }}</small>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($bonus->is_taxable)
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="fas fa-percent me-1" aria-hidden="true"></i>
                                                            {{ __('HR.Yes') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-light text-dark border">
                                                            {{ __('HR.No') }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <small class="d-block">
                                                        {{ $bonus->bonus_date?->format('d/m/Y') }}
                                                    </small>
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $statusBadges = [
                                                            'pending' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-clock', 'label' => __('HR.Pending')],
                                                            'approved' => ['class' => 'bg-info', 'icon' => 'fa-check', 'label' => __('HR.Approved')],
                                                            'paid' => ['class' => 'bg-success', 'icon' => 'fa-money-bill', 'label' => __('HR.Paid')],
                                                            'cancelled' => ['class' => 'bg-danger', 'icon' => 'fa-times', 'label' => __('HR.Cancelled')],
                                                        ];
                                                        $statusInfo = $statusBadges[$bonus->status] ?? ['class' => 'bg-secondary', 'icon' => 'fa-circle', 'label' => $bonus->status];
                                                    @endphp
                                                    <span class="badge {{ $statusInfo['class'] }}">
                                                        <i class="fas {{ $statusInfo['icon'] }} me-1" aria-hidden="true"></i>
                                                        {{ $statusInfo['label'] }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group" aria-label="{{ __('HR.Actions') }}">
                                                        <!-- View -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('view_salary_bonuses'))
                                                            <a href="{{ route('HR.manager.payroll.bonuses.show', $bonus->id) }}" 
                                                               class="btn btn-sm btn-info" 
                                                               title="{{ __('HR.View') }}"
                                                               aria-label="{{ __('HR.View') }} - {{ $bonus->title }}">
                                                                <i class="fas fa-eye" aria-hidden="true"></i>
                                                            </a>
                                                        @endif
                                                        
                                                        <!-- Edit (only pending) -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('edit_salary_bonuses') && $bonus->status === 'pending')
                                                            <a href="{{ route('HR.manager.payroll.bonuses.edit', $bonus->id) }}" 
                                                               class="btn btn-sm btn-warning" 
                                                               title="{{ __('HR.Edit') }}"
                                                               aria-label="{{ __('HR.Edit') }} - {{ $bonus->title }}">
                                                                <i class="fas fa-edit" aria-hidden="true"></i>
                                                            </a>
                                                        @endif
                                                        
                                                        <!-- Approve (only pending) -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('approve_salary_bonuses') && $bonus->status === 'pending')
                                                            <form action="{{ route('HR.manager.payroll.bonuses.approve', $bonus->id) }}" 
                                                                  method="POST" class="d-inline"
                                                                  onsubmit="return confirmApprove('{{ addslashes($bonus->title) }}')">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-success" 
                                                                        title="{{ __('HR.Approve') }}"
                                                                        aria-label="{{ __('HR.Approve') }} - {{ $bonus->title }}">
                                                                    <i class="fas fa-check" aria-hidden="true"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                        
                                                        <!-- Delete (only pending) -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('delete_salary_bonuses') && $bonus->status === 'pending')
                                                            <form action="{{ route('HR.manager.payroll.bonuses.destroy', $bonus->id) }}" 
                                                                  method="POST" class="d-inline"
                                                                  onsubmit="return confirmDelete('{{ addslashes($bonus->title) }}')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                                        title="{{ __('HR.Delete') }}"
                                                                        aria-label="{{ __('HR.Delete') }} - {{ $bonus->title }}">
                                                                    <i class="fas fa-trash" aria-hidden="true"></i>
                                                                </button>
                                                            </form>
                                                        @elseif($bonus->status !== 'pending')
                                                            <button type="button" class="btn btn-sm btn-secondary" disabled 
                                                                    title="{{ __('HR.CannotEditProcessedBonus') }}"
                                                                    aria-label="{{ __('HR.CannotEditProcessedBonus') }}">
                                                                <i class="fas fa-lock" aria-hidden="true"></i>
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
                                        <strong>{{ $bonuses->firstItem() }}</strong> 
                                        {{ __('HR.To') }} 
                                        <strong>{{ $bonuses->lastItem() }}</strong> 
                                        {{ __('HR.Of') }} 
                                        <strong>{{ $bonuses->total() }}</strong> 
                                        {{ __('HR.Records') }}
                                    </small>
                                    <nav class="mt-2 mt-md-0" aria-label="{{ __('HR.Pagination') }}">
                                        {{ $bonuses->links('pagination::bootstrap-5') }}
                                    </nav>
                                </div>
                            </div>

                        @else
                            <!-- Empty State -->
                            <div class="text-center py-5">
                                <i class="fas fa-gift fa-4x text-muted mb-3" aria-hidden="true"></i>
                                <h5 class="text-muted">{{ __('HR.NoBonusesFound') }}</h5>
                                <p class="text-muted">{{ __('HR.NoBonusesMessage') }}</p>
                                @if(Auth::guard('admin')->user()->hasPermission('create_salary_bonuses'))
                                    <a href="{{ route('HR.manager.payroll.bonuses.create') }}" class="btn btn-primary mt-2">
                                        <i class="fas fa-plus me-2" aria-hidden="true"></i> {{ __('HR.AddFirstBonus') }}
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
    // === تأكيد الاعتماد ===
    function confirmApprove(bonusTitle) {
        return confirm("{{ __('HR.ConfirmApproveBonus') }}\n\n" + bonusTitle + "\n\n{{ __('HR.AreYouSure') }}");
    }

    // === تأكيد الحذف ===
    function confirmDelete(bonusTitle) {
        return confirm("{{ __('HR.ConfirmDeleteBonus') }}\n\n" + bonusTitle + "\n\n{{ __('HR.AreYouSure') }}");
    }

    // === إخفاء التنبيهات تلقائياً ===
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }, 5000);
        });
    });

    // === Debounce للفلتر لمنع الإرسال المتكرر ===
    let filterTimeout;
    document.querySelectorAll('#filterForm select').forEach(function(el) {
        el.addEventListener('change', function() {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(() => {
                const form = document.getElementById('filterForm');
                if (form) form.submit();
            }, 300);
        });
    });

    // === اختصارات لوحة المفاتيح ===
    document.addEventListener('keydown', function(e) {
        // N لفتح صفحة الإضافة (إذا لم يكن هناك input focused)
        if (e.key.toLowerCase() === 'n' && !e.ctrlKey && !e.metaKey && !e.altKey) {
            const activeElement = document.activeElement;
            const isInput = activeElement.tagName === 'INPUT' || 
                           activeElement.tagName === 'TEXTAREA' || 
                           activeElement.tagName === 'SELECT';
            
            if (!isInput) {
                e.preventDefault();
                const createBtn = document.querySelector('a[href*="/create"]');
                if (createBtn) createBtn.click();
            }
        }
    });
</script>
@endpush