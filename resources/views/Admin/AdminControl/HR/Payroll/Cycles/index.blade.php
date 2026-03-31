@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.PayrollCycles') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                            {{ __('HR.PayrollCycles') }}
                        </h3>
                        <div class="card-tools">
                            @if(Auth::guard('admin')->user()->hasPermission('create_payroll_cycles'))
                                <a href="{{ route('HR.manager.payroll.cycles.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> {{ __('HR.AddPayrollCycle') }}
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

                        @if(session('warning'))
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>{{ __('HR.Warning') }}:</strong>
                                <pre class="mb-0 mt-2" style="white-space: pre-wrap; font-family: inherit;">{{ session('warning') }}</pre>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Filters Form -->
                        <form method="GET" action="{{ route('HR.manager.payroll.cycles.index') }}" class="mb-4" id="filterForm">
                            <div class="row g-3">
                                
                                <!-- Status Filter -->
                                <div class="col-md-4">
                                    <label class="form-label" for="statusFilter">{{ __('HR.Status') }}</label>
                                    <select name="status" id="statusFilter" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllStatuses') }}</option>
                                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                                            {{ __('HR.Draft') }}
                                        </option>
                                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>
                                            {{ __('HR.Processing') }}
                                        </option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                            {{ __('HR.Completed') }}
                                        </option>
                                        <option value="locked" {{ request('status') == 'locked' ? 'selected' : '' }}>
                                            {{ __('HR.Locked') }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Year Filter -->
                                <div class="col-md-4">
                                    <label class="form-label" for="yearFilter">{{ __('HR.Year') }}</label>
                                    <select name="year" id="yearFilter" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllYears') }}</option>
                                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                                                {{ $y }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Reset Button -->
                                <div class="col-md-4 d-flex align-items-end gap-2">
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-filter me-1"></i> {{ __('HR.Filter') }}
                                    </button>
                                    <a href="{{ route('HR.manager.payroll.cycles.index') }}" class="btn btn-outline-secondary" title="{{ __('HR.ResetFilters') }}" aria-label="{{ __('HR.ResetFilters') }}">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Payroll Cycles Table -->
                        @if($cycles->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle mb-0" role="table">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%" scope="col">#</th>
                                            <th width="20%" scope="col">{{ __('HR.CycleName') }}</th>
                                            <th width="15%" scope="col">{{ __('HR.Period') }}</th>
                                            <th width="12%" class="text-center" scope="col">{{ __('HR.PeriodType') }}</th>
                                            <th width="12%" class="text-center" scope="col">{{ __('HR.DaysCount') }}</th>
                                            <th width="12%" class="text-center" scope="col">{{ __('HR.Status') }}</th>
                                            <th width="12%" scope="col">{{ __('HR.PaymentDue') }}</th>
                                            <th width="12%" class="text-center" scope="col">{{ __('HR.Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cycles as $index => $cycle)
                                            <tr>
                                                <td>{{ $cycles->firstItem() + $index }}</td>
                                                <td>
                                                    <div class="fw-bold">{{ $cycle->name }}</div>
                                                    @if($cycle->creator)
                                                        <small class="text-muted">
                                                            <i class="fas fa-user me-1" aria-hidden="true"></i>
                                                            {{ $cycle->creator->name }}
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <small class="d-block">
                                                        <i class="fas fa-calendar me-1" aria-hidden="true"></i>
                                                        {{ $cycle->start_date?->format('d/m/Y') }}
                                                    </small>
                                                    <small class="text-muted">
                                                        {{ $cycle->end_date?->format('d/m/Y') }}
                                                    </small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info">
                                                        {{ $cycle->period_label }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-secondary">
                                                        {{ $cycle->days_count }} {{ __('HR.Days') }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $statusBadges = [
                                                            'draft' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-pen', 'label' => __('HR.Draft')],
                                                            'processing' => ['class' => 'bg-info', 'icon' => 'fa-cog', 'label' => __('HR.Processing')],
                                                            'completed' => ['class' => 'bg-success', 'icon' => 'fa-check', 'label' => __('HR.Completed')],
                                                            'locked' => ['class' => 'bg-secondary', 'icon' => 'fa-lock', 'label' => __('HR.Locked')],
                                                        ];
                                                        $statusInfo = $statusBadges[$cycle->status] ?? ['class' => 'bg-secondary', 'icon' => 'fa-circle', 'label' => $cycle->status];
                                                    @endphp
                                                    <span class="badge {{ $statusInfo['class'] }}">
                                                        <i class="fas {{ $statusInfo['icon'] }} me-1" aria-hidden="true"></i>
                                                        {{ $statusInfo['label'] }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($cycle->payment_due_date)
                                                        <small class="fw-bold">
                                                            {{ $cycle->payment_due_date->format('d/m/Y') }}
                                                        </small>
                                                    @else
                                                        <span class="text-muted">{{ __('HR.NotSet') }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group" aria-label="{{ __('HR.Actions') }}">
                                                        <!-- View -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('view_payroll_cycles'))
                                                            <a href="{{ route('HR.manager.payroll.cycles.show', $cycle->id) }}" 
                                                               class="btn btn-sm btn-info" 
                                                               title="{{ __('HR.View') }}"
                                                               aria-label="{{ __('HR.View') }} - {{ $cycle->name }}">
                                                                <i class="fas fa-eye" aria-hidden="true"></i>
                                                            </a>
                                                        @endif
                                                        
                                                        <!-- Edit (only draft) -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('edit_payroll_cycles') && $cycle->status === 'draft')
                                                            <a href="{{ route('HR.manager.payroll.cycles.edit', $cycle->id) }}" 
                                                               class="btn btn-sm btn-warning" 
                                                               title="{{ __('HR.Edit') }}"
                                                               aria-label="{{ __('HR.Edit') }} - {{ $cycle->name }}">
                                                                <i class="fas fa-edit" aria-hidden="true"></i>
                                                            </a>
                                                        @endif
                                                        
                                                        <!-- Generate Payslips (only draft) -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('generate_payslips') && $cycle->status === 'draft')
                                                            <form action="{{ route('HR.manager.payroll.cycles.generate-payslips', $cycle->id) }}" 
                                                                  method="POST" class="d-inline"
                                                                  onsubmit="return confirmGenerate('{{ addslashes($cycle->name) }}')">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-success" 
                                                                        title="{{ __('HR.GeneratePayslips') }}"
                                                                        aria-label="{{ __('HR.GeneratePayslips') }} - {{ $cycle->name }}">
                                                                    <i class="fas fa-file-invoice" aria-hidden="true"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                        
                                                        <!-- Delete (only draft) -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('delete_payroll_cycles') && $cycle->status === 'draft')
                                                            <form action="{{ route('HR.manager.payroll.cycles.destroy', $cycle->id) }}" 
                                                                  method="POST" class="d-inline"
                                                                  onsubmit="return confirmDelete('{{ addslashes($cycle->name) }}')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                                        title="{{ __('HR.Delete') }}"
                                                                        aria-label="{{ __('HR.Delete') }} - {{ $cycle->name }}">
                                                                    <i class="fas fa-trash" aria-hidden="true"></i>
                                                                </button>
                                                            </form>
                                                        @elseif($cycle->status !== 'draft')
                                                            <button type="button" class="btn btn-sm btn-secondary" disabled 
                                                                    title="{{ __('HR.CannotEditProcessedCycle') }}"
                                                                    aria-label="{{ __('HR.CannotEditProcessedCycle') }}">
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
                                        <strong>{{ $cycles->firstItem() }}</strong> 
                                        {{ __('HR.To') }} 
                                        <strong>{{ $cycles->lastItem() }}</strong> 
                                        {{ __('HR.Of') }} 
                                        <strong>{{ $cycles->total() }}</strong> 
                                        {{ __('HR.Records') }}
                                    </small>
                                    <nav class="mt-2 mt-md-0" aria-label="{{ __('HR.Pagination') }}">
                                        {{ $cycles->links('pagination::bootstrap-5') }}
                                    </nav>
                                </div>
                            </div>

                        @else
                            <!-- Empty State -->
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-times fa-4x text-muted mb-3" aria-hidden="true"></i>
                                <h5 class="text-muted">{{ __('HR.NoPayrollCyclesFound') }}</h5>
                                <p class="text-muted">{{ __('HR.NoPayrollCyclesMessage') }}</p>
                                @if(Auth::guard('admin')->user()->hasPermission('create_payroll_cycles'))
                                    <a href="{{ route('HR.manager.payroll.cycles.create') }}" class="btn btn-primary mt-2">
                                        <i class="fas fa-plus me-2" aria-hidden="true"></i> {{ __('HR.AddFirstCycle') }}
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
    // === تأكيد توليد قسائم الرواتب ===
    function confirmGenerate(cycleName) {
        return confirm("{{ __('HR.ConfirmGeneratePayslips') }}\n\n" + cycleName + "\n\n{{ __('HR.AreYouSure') }}");
    }

    // === تأكيد الحذف ===
    function confirmDelete(cycleName) {
        return confirm("{{ __('HR.ConfirmDeleteCycle') }}\n\n" + cycleName + "\n\n{{ __('HR.AreYouSure') }}");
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