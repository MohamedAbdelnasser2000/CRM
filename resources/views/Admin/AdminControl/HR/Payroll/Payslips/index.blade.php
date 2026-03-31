@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.Payslips') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-file-invoice me-2 text-primary"></i>
                            {{ __('HR.Payslips') }}
                        </h3>
                        <div class="card-tools">
                            @if(Auth::guard('admin')->user()->hasPermission('generate_payslips'))
                                <a href="{{ route('HR.manager.payroll.cycles.index') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> {{ __('HR.GeneratePayslips') }}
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
                        <form method="GET" action="{{ route('HR.manager.payroll.payslips.index') }}" class="mb-4" id="filterForm">
                            <div class="row g-3">
                                

                                <!-- Cycle Filter -->
                                <div class="col-md-3">
                                    <label class="form-label">{{ __('HR.PayrollCycle') }}</label>
                                    <select name="cycle_id" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllCycles') }}</option>
                                        @foreach($cycles as $cycle)
                                            <option value="{{ $cycle->id }}" {{ request('cycle_id') == $cycle->id ? 'selected' : '' }}>
                                                {{ $cycle->name }} ({{ $cycle->start_date?->format('d/m/Y') }} - {{ $cycle->end_date?->format('d/m/Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Status Filter -->
                                <div class="col-md-3">
                                    <label class="form-label">{{ __('HR.Status') }}</label>
                                    <select name="status" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllStatuses') }}</option>
                                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>{{ __('HR.Draft') }}</option>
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
                                    <a href="{{ route('HR.manager.payroll.payslips.index') }}" class="btn btn-outline-secondary" title="{{ __('HR.ResetFilters') }}">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Payslips Table -->
                        @if($payslips->count() > 0)
                            @if($cycles->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('HR.PayrollCycle') }}</th>
                                                <th>{{ __('HR.Period') }}</th>
                                                <th class="text-center">{{ __('HR.PayslipsCount') }}</th>
                                                <th class="text-center">{{ __('HR.Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($cycles as $index => $cycle)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>

                                                    <!-- اسم الـ Cycle -->
                                                    <td>
                                                        <div class="fw-bold">{{ $cycle->name }}</div>
                                                    </td>

                                                    <!-- التاريخ -->
                                                    <td>
                                                        {{ $cycle->start_date?->format('d/m/Y') }} 
                                                        -
                                                        {{ $cycle->end_date?->format('d/m/Y') }}
                                                    </td>

                                                    <!-- عدد الـ payslips -->
                                                    <td class="text-center">
                                                        <span class="badge bg-info">
                                                            {{ $cycle->payslips_count ?? $cycle->payslips->count() }}
                                                        </span>
                                                    </td>

                                                    <!-- Actions -->
                                                    <td class="text-center">
                                                        <a href="{{ route('HR.manager.payroll.payslips.index', ['cycle_id' => $cycle->id]) }}" 
                                                        class="btn btn-sm btn-primary">
                                                            <i class="fas fa-eye"></i> {{ __('HR.ViewPayslips') }}
                                                        </a>

                                                        <a href="{{ route('HR.manager.payroll.cycles.show', $cycle->id) }}" 
                                                        class="btn btn-sm btn-secondary">
                                                            <i class="fas fa-info-circle"></i>
                                                        </a>

                                                        <form action="{{ route('HR.manager.payroll.payslips.cycles.approve', $cycle->id) }}" 
                                                            method="POST" 
                                                            class="d-inline"
                                                            onsubmit="return confirm('Approve all payslips in this cycle?')">
                                                            @csrf
                                                            <button class="btn btn-sm btn-success">
                                                                <i class="fas fa-check"></i> {{ __('HR.ApproveAll') }}
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                                    <h5 class="text-muted">{{ __('HR.NoCyclesFound') }}</h5>
                                </div>
                            @endif

                            <!-- Pagination -->
                            <div class="card-footer bg-white py-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <small class="text-muted">
                                        {{ __('HR.Showing') }} 
                                        <strong>{{ $payslips->firstItem() }}</strong> 
                                        {{ __('HR.To') }} 
                                        <strong>{{ $payslips->lastItem() }}</strong> 
                                        {{ __('HR.Of') }} 
                                        <strong>{{ $payslips->total() }}</strong> 
                                        {{ __('HR.Records') }}
                                    </small>
                                    <div class="mt-2 mt-md-0">
                                        {{ $payslips->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>

                        @else
                            <!-- Empty State -->
                            <div class="text-center py-5">
                                <i class="fas fa-file-invoice fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('HR.NoPayslipsFound') }}</h5>
                                <p class="text-muted">{{ __('HR.NoPayslipsMessage') }}</p>
                                @if(Auth::guard('admin')->user()->hasPermission('generate_payslips'))
                                    <a href="{{ route('HR.manager.payroll.cycles.index') }}" class="btn btn-primary mt-2">
                                        <i class="fas fa-calendar-alt me-2"></i> {{ __('HR.CreateCycleFirst') }}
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
    function confirmApprove(staffName) {
        return confirm("{{ __('HR.ConfirmApprovePayslip') }}\n\n" + staffName + "\n\n{{ __('HR.AreYouSure') }}");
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

    // === اختصارات لوحة المفاتيح ===
    document.addEventListener('keydown', function(e) {
        // P للطباعة (إذا كان الزر موجود)
        if (e.key.toLowerCase() === 'p' && !e.ctrlKey && !e.metaKey) {
            const printBtn = document.querySelector('a[href*="/print"]');
            if (printBtn) {
                e.preventDefault();
                window.open(printBtn.href, '_blank');
            }
        }
    });
</script>
@endpush