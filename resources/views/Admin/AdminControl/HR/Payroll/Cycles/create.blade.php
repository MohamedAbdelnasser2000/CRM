@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.payroll.cycles.index') }}">{{ __('HR.PayrollCycles') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.AddPayrollCycle') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-plus-circle me-2 text-primary"></i>
                            {{ __('HR.AddPayrollCycle') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.payroll.cycles.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> {{ __('HR.BackToList') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('HR.manager.payroll.cycles.store') }}" method="POST" id="cycleForm">
                            @csrf

                            <!-- اسم الدورة -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('HR.CycleName') }} *</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}" required maxlength="255"
                                           placeholder="{{ __('HR.EnterCycleName') }}" id="cycleName">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.CycleNameHint') }}</small>
                                </div>
                            </div>

                            <!-- نوع الفترة -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.PeriodType') }} *</label>
                                    <select name="period_type" class="form-select @error('period_type') is-invalid @enderror" required id="periodType">
                                        <option value="">{{ __('HR.SelectPeriodType') }}</option>
                                        <option value="monthly" {{ old('period_type') == 'monthly' ? 'selected' : '' }}>
                                            {{ __('HR.Monthly') }} - {{ __('HR.MonthlyHint') }}
                                        </option>
                                        <option value="weekly" {{ old('period_type') == 'weekly' ? 'selected' : '' }}>
                                            {{ __('HR.Weekly') }} - {{ __('HR.WeeklyHint') }}
                                        </option>
                                        <option value="bi-weekly" {{ old('period_type') == 'bi-weekly' ? 'selected' : '' }}>
                                            {{ __('HR.BiWeekly') }} - {{ __('HR.BiWeeklyHint') }}
                                        </option>
                                    </select>
                                    @error('period_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.PeriodTypeHint') }}</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.PeriodPreview') }}</label>
                                    <div class="form-control-plaintext fw-bold text-primary" id="periodPreview">
                                        {{ __('HR.SelectPeriodFirst') }}
                                    </div>
                                    <small class="form-text text-muted">{{ __('HR.PeriodPreviewHint') }}</small>
                                </div>
                            </div>

                            <!-- تواريخ الدورة -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('HR.StartDate') }} *</label>
                                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
                                           value="{{ old('start_date') }}" required id="startDate">
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.StartDateHint') }}</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('HR.EndDate') }} *</label>
                                    <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
                                           value="{{ old('end_date') }}" required id="endDate">
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.EndDateHint') }}</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('HR.PaymentDueDate') }}</label>
                                    <input type="date" name="payment_due_date" class="form-control @error('payment_due_date') is-invalid @enderror"
                                           value="{{ old('payment_due_date') }}" id="paymentDueDate">
                                    @error('payment_due_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.PaymentDueDateHint') }}</small>
                                </div>
                            </div>

                            <!-- ملخص الفترة -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="alert alert-info border-0">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar-alt fa-2x me-3 text-primary"></i>
                                            <div>
                                                <h6 class="mb-1">{{ __('HR.PeriodSummary') }}</h6>
                                                <p class="mb-0 text-muted" id="periodSummary">
                                                    {{ __('HR.SelectDatesToSeeSummary') }}
                                                </p>
                                                <small class="text-muted" id="daysCount"></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- معلومات سريعة -->
                            <div class="alert alert-light border mb-4">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    {{ __('HR.CycleInfoText') }}
                                </small>
                            </div>

                            <!-- الإجراءات -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('HR.manager.payroll.cycles.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('HR.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save"></i> {{ __('HR.CreateCycle') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const periodType = document.getElementById('periodType');
    const periodPreview = document.getElementById('periodPreview');
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');
    const paymentDueDate = document.getElementById('paymentDueDate');
    const periodSummary = document.getElementById('periodSummary');
    const daysCount = document.getElementById('daysCount');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('cycleForm');

    // === قاموس الترجمات ===
    const periodLabels = {
        'monthly': '{{ __("HR.Monthly") }}',
        'weekly': '{{ __("HR.Weekly") }}',
        'bi-weekly': '{{ __("HR.BiWeekly") }}'
    };

    const periodHints = {
        'monthly': '{{ __("HR.MonthlyHint") }}',
        'weekly': '{{ __("HR.WeeklyHint") }}',
        'bi-weekly': '{{ __("HR.BiWeeklyHint") }}'
    };

    // === تحديث معاينة نوع الفترة ===
    function updatePeriodPreview() {
        const type = periodType.value;
        if (type && periodLabels[type]) {
            periodPreview.textContent = periodLabels[type];
        } else {
            periodPreview.textContent = '{{ __("HR.SelectPeriodFirst") }}';
        }
    }

    periodType.addEventListener('change', updatePeriodPreview);
    updatePeriodPreview();

    // === تحديث ملخص الفترة وحساب عدد الأيام ===
    function updatePeriodSummary() {
        const start = startDate.value;
        const end = endDate.value;
        
        if (!start || !end) {
            periodSummary.textContent = '{{ __("HR.SelectDatesToSeeSummary") }}';
            daysCount.textContent = '';
            return;
        }
        
        const startDateObj = new Date(start);
        const endDateObj = new Date(end);
        
        // التحقق من صحة التواريخ
        if (endDateObj < startDateObj) {
            periodSummary.innerHTML = '<span class="text-danger"><i class="fas fa-exclamation-circle me-1"></i>{{ __("HR.EndDateMustBeAfterStartDate") }}</span>';
            daysCount.textContent = '';
            return;
        }
        
        // حساب عدد الأيام
        const diffTime = Math.abs(endDateObj - startDateObj);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        
        // تنسيق التواريخ للعرض
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        const startFormatted = startDateObj.toLocaleDateString('ar-EG', options);
        const endFormatted = endDateObj.toLocaleDateString('ar-EG', options);
        
        periodSummary.textContent = `${startFormatted} - ${endFormatted}`;
        daysCount.textContent = `{{ __("HR.TotalDays") }}: ${diffDays} {{ __("HR.Days") }}`;
        
        // تحديث الحد الأدنى لتاريخ استحقاق الدفع
        if (paymentDueDate) {
            paymentDueDate.min = end;
        }
    }

    startDate.addEventListener('change', updatePeriodSummary);
    endDate.addEventListener('change', updatePeriodSummary);

    // === تحديث الحد الأدنى لتاريخ النهاية عند تغيير البداية ===
    startDate.addEventListener('change', function() {
        if (this.value && endDate) {
            endDate.min = this.value;
        }
    });

    // === التحقق قبل الإرسال ===
    form.addEventListener('submit', function(e) {
        const name = document.querySelector('[name="name"]').value.trim();
        const period = periodType.value;
        const start = startDate.value;
        const end = endDate.value;
        
        if (!name || !period || !start || !end) {
            e.preventDefault();
            showToast('{{ __("HR.PleaseFillRequiredFields") }}', 'error');
            return false;
        }
        
        // التحقق من أن تاريخ النهاية بعد تاريخ البداية
        if (new Date(end) < new Date(start)) {
            e.preventDefault();
            showToast('{{ __("HR.EndDateMustBeAfterStartDate") }}', 'error');
            endDate.focus();
            return false;
        }
        
        // التحقق من أن تاريخ استحقاق الدفع بعد تاريخ النهاية (إذا تم إدخاله)
        const due = paymentDueDate.value;
        if (due && new Date(due) < new Date(end)) {
            e.preventDefault();
            showToast('{{ __("HR.PaymentDueDateMustBeAfterEndDate") }}', 'error');
            paymentDueDate.focus();
            return false;
        }
        
        // حالة التحميل
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> {{ __("HR.Creating") }}...';
    });

    // === Toast Notification Helper ===
    function showToast(message, type = 'success') {
        const existingToast = document.getElementById('dynamicToast');
        if (existingToast) existingToast.remove();
        
        const toastContainer = document.createElement('div');
        toastContainer.id = 'dynamicToast';
        toastContainer.className = `toast align-items-center text-white bg-${type === 'error' ? 'danger' : 'success'} border-0 position-fixed top-0 end-0 m-3`;
        toastContainer.setAttribute('role', 'alert');
        toastContainer.style.zIndex = '9999';
        
        toastContainer.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        document.body.appendChild(toastContainer);
        const bsToast = new bootstrap.Toast(toastContainer, { delay: 4000 });
        bsToast.show();
        
        toastContainer.addEventListener('hidden.bs.toast', function() {
            this.remove();
        });
    }

    // === اختصارات لوحة المفاتيح ===
    document.addEventListener('keydown', function(e) {
        // Ctrl+S أو Cmd+S للحفظ
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            if (!submitBtn.disabled) {
                form.requestSubmit();
            }
        }
        // Escape للرجوع
        if (e.key === 'Escape') {
            e.preventDefault();
            window.location.href = "{{ route('HR.manager.payroll.cycles.index') }}";
        }
    });

    // === التركيز التلقائي على أول حقل ===
    document.getElementById('cycleName').focus();

    // === تعيين القيم الافتراضية للتواريخ ===
    const today = new Date();
    const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const lastDayOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);
    
    if (!startDate.value) {
        startDate.value = firstDayOfMonth.toISOString().split('T')[0];
    }
    if (!endDate.value) {
        endDate.value = lastDayOfMonth.toISOString().split('T')[0];
    }
    
    // تحديث الملخص عند التحميل
    updatePeriodSummary();
});
</script>
@endpush