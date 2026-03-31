@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.payroll.deductions.index') }}">{{ __('HR.SalaryDeductions') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.AddDeduction') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-plus-circle me-2 text-danger"></i>
                            {{ __('HR.AddDeduction') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.payroll.deductions.index') }}" class="btn btn-secondary btn-sm">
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

                        <form action="{{ route('HR.manager.payroll.deductions.store') }}" method="POST" id="deductionForm">
                            @csrf

                            <!-- اختيار الموظف -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('HR.Staff') }} *</label>
                                    <select name="staff_id" class="form-select @error('staff_id') is-invalid @enderror" required id="staffSelect">
                                        <option value="">{{ __('HR.SelectStaff') }}</option>
                                        @foreach($staff as $emp)
                                            <option value="{{ $emp->id }}" {{ old('staff_id') == $emp->id ? 'selected' : '' }}>
                                                {{ $emp->first_name }} {{ $emp->last_name }} 
                                                @if($emp->employee_number) - #{{ $emp->employee_number }} @endif
                                                @if($emp->department) - {{ $emp->department->name_ar }} @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('staff_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.SelectStaffHint') }}</small>
                                </div>
                            </div>

                            <!-- معلومات الخصم -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-danger">
                                        <div class="card-header bg-danger text-white">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-minus-circle me-2"></i>
                                                {{ __('HR.DeductionInformation') }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">{{ __('HR.Title') }} *</label>
                                                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                                           value="{{ old('title') }}" required maxlength="255"
                                                           placeholder="{{ __('HR.EnterDeductionTitle') }}">
                                                    @error('title')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.TitleHint') }}</small>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">{{ __('HR.DeductionType') }} *</label>
                                                    <select name="type" class="form-select @error('type') is-invalid @enderror" required id="deductionType">
                                                        <option value="">{{ __('HR.SelectType') }}</option>
                                                        <option value="loan" {{ old('type') == 'loan' ? 'selected' : '' }}>{{ __('HR.Loan') }}</option>
                                                        <option value="absence" {{ old('type') == 'absence' ? 'selected' : '' }}>{{ __('HR.Absence') }}</option>
                                                        <option value="late_arrival" {{ old('type') == 'late_arrival' ? 'selected' : '' }}>{{ __('HR.LateArrival') }}</option>
                                                        <option value="penalty" {{ old('type') == 'penalty' ? 'selected' : '' }}>{{ __('HR.Penalty') }}</option>
                                                        <option value="advance" {{ old('type') == 'advance' ? 'selected' : '' }}>{{ __('HR.Advance') }}</option>
                                                        <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>{{ __('HR.Other') }}</option>
                                                    </select>
                                                    @error('type')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.TypeHint') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- المبلغ والتفاصيل المالية -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-info">
                                        <div class="card-header bg-info text-white">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-coins me-2"></i>
                                                {{ __('HR.FinancialDetails') }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">{{ __('HR.TotalAmount') }} (EGP) *</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                        <input type="number" step="0.01" name="total_amount" class="form-control @error('total_amount') is-invalid @enderror"
                                                               value="{{ old('total_amount') }}" required min="0.01" max="999999999.99"
                                                               id="totalAmount" placeholder="0.00">
                                                    </div>
                                                    @error('total_amount')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.TotalAmountHint') }}</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">{{ __('HR.DeductedAmount') }} (EGP)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                        <input type="number" step="0.01" name="deducted_amount" class="form-control"
                                                               value="{{ old('deducted_amount', 0) }}" min="0" max="999999999.99"
                                                               id="deductedAmount" placeholder="0.00" readonly>
                                                    </div>
                                                    <small class="form-text text-muted">{{ __('HR.DeductedAmountHint') }}</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">{{ __('HR.RemainingAmount') }} (EGP)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                        <input type="number" step="0.01" name="remaining_amount" class="form-control"
                                                               value="{{ old('remaining_amount') }}" min="0" max="999999999.99"
                                                               id="remainingAmount" placeholder="0.00" readonly>
                                                    </div>
                                                    <small class="form-text text-muted">{{ __('HR.RemainingAmountHint') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- خيارات الأقساط -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning text-dark">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-calendar-alt me-2"></i>
                                                {{ __('HR.InstallmentOptions') }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-12">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" name="is_installment" id="isInstallment" value="1" {{ old('is_installment') ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-bold" for="isInstallment">
                                                            {{ __('HR.EnableInstallments') }}
                                                        </label>
                                                    </div>
                                                    <small class="form-text text-muted">{{ __('HR.InstallmentHint') }}</small>
                                                </div>
                                            </div>
                                            
                                            <!-- حقول الأقساط (تظهر عند التفعيل) -->
                                            <div id="installmentFields" style="display: none;" class="mt-3">
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label">{{ __('HR.InstallmentsCount') }}</label>
                                                        <input type="number" name="installments_count" class="form-control @error('installments_count') is-invalid @enderror"
                                                               value="{{ old('installments_count') }}" min="1" max="120"
                                                               id="installmentsCount" placeholder="12">
                                                        @error('installments_count')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <small class="form-text text-muted">{{ __('HR.InstallmentsCountHint') }}</small>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">{{ __('HR.InstallmentValue') }} (EGP)</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                            <input type="number" step="0.01" name="installment_value" class="form-control @error('installment_value') is-invalid @enderror"
                                                                   value="{{ old('installment_value') }}" min="0.01" max="999999999.99"
                                                                   id="installmentValue" placeholder="0.00">
                                                        </div>
                                                        @error('installment_value')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <small class="form-text text-muted">{{ __('HR.InstallmentValueHint') }}</small>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">{{ __('HR.CalculatedInstallment') }} (EGP)</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                            <input type="text" class="form-control" id="calculatedInstallment" readonly value="0.00">
                                                        </div>
                                                        <small class="form-text text-muted">{{ __('HR.CalculatedInstallmentHint') }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- تواريخ الخصم -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-success">
                                        <div class="card-header bg-success text-white">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-calendar-check me-2"></i>
                                                {{ __('HR.DeductionPeriod') }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">{{ __('HR.StartDate') }}</label>
                                                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
                                                           value="{{ old('start_date') }}" id="startDate">
                                                    @error('start_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.StartDateHint') }}</small>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">{{ __('HR.EndDate') }}</label>
                                                    <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
                                                           value="{{ old('end_date') }}" id="endDate">
                                                    @error('end_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.EndDateHint') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- سبب الخصم -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('HR.Reason') }} *</label>
                                    <textarea name="reason" class="form-control @error('reason') is-invalid @enderror" 
                                              rows="4" required maxlength="1000" id="reasonTextarea"
                                              placeholder="{{ __('HR.EnterReason') }}">{{ old('reason') }}</textarea>
                                    @error('reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('HR.ReasonHint') }}
                                        <span class="float-end"><span id="charCount">0</span>/1000</span>
                                    </small>
                                </div>
                            </div>

                            <!-- معلومات سريعة -->
                            <div class="alert alert-light border mb-4">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    {{ __('HR.DeductionInfoText') }}
                                </small>
                            </div>

                            <!-- الإجراءات -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('HR.manager.payroll.deductions.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('HR.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-danger" id="submitBtn">
                                    <i class="fas fa-save"></i> {{ __('HR.CreateDeduction') }}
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
    
    const isInstallment = document.getElementById('isInstallment');
    const installmentFields = document.getElementById('installmentFields');
    const totalAmount = document.getElementById('totalAmount');
    const deductedAmount = document.getElementById('deductedAmount');
    const remainingAmount = document.getElementById('remainingAmount');
    const installmentsCount = document.getElementById('installmentsCount');
    const installmentValue = document.getElementById('installmentValue');
    const calculatedInstallment = document.getElementById('calculatedInstallment');
    const reasonTextarea = document.getElementById('reasonTextarea');
    const charCount = document.getElementById('charCount');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('deductionForm');
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');

    // === إظهار/إخفاء حقول الأقساط ===
    function toggleInstallmentFields() {
        if (isInstallment.checked) {
            installmentFields.style.display = 'block';
            calculateInstallment();
        } else {
            installmentFields.style.display = 'none';
            installmentsCount.value = '';
            installmentValue.value = '';
            calculatedInstallment.value = '0.00';
        }
    }

    isInstallment.addEventListener('change', toggleInstallmentFields);
    toggleInstallmentFields();

    // === حساب القسط تلقائياً ===
    function calculateInstallment() {
        const total = parseFloat(totalAmount.value) || 0;
        const count = parseInt(installmentsCount.value) || 0;
        
        if (total > 0 && count > 0) {
            const calculated = (total / count).toFixed(2);
            calculatedInstallment.value = calculated;
            
            // إذا لم يتم إدخال قيمة القسط يدوياً، نستخدم القيمة المحسوبة
            if (!installmentValue.value) {
                installmentValue.value = calculated;
            }
        } else {
            calculatedInstallment.value = '0.00';
        }
        
        updateRemainingAmount();
    }

    totalAmount.addEventListener('input', function() {
        if (isInstallment.checked) {
            calculateInstallment();
        }
        updateRemainingAmount();
    });

    installmentsCount.addEventListener('input', calculateInstallment);
    installmentValue.addEventListener('input', updateRemainingAmount);

    // === تحديث المبلغ المتبقي ===
    function updateRemainingAmount() {
        const total = parseFloat(totalAmount.value) || 0;
        const deducted = parseFloat(deductedAmount.value) || 0;
        const remaining = total - deducted;
        
        remainingAmount.value = remaining.toFixed(2);
        
        // تلوين المبلغ المتبقي
        if (remaining <= 0) {
            remainingAmount.classList.add('bg-success', 'text-white');
        } else {
            remainingAmount.classList.remove('bg-success', 'text-white');
        }
    }

    // === عداد أحرف السبب ===
    if (reasonTextarea) {
        charCount.textContent = reasonTextarea.value.length;
        
        reasonTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;
            
            if (length > 900) {
                charCount.classList.add('text-warning');
            } else {
                charCount.classList.remove('text-warning');
            }
            
            if (length >= 1000) {
                this.value = this.value.substring(0, 1000);
                charCount.textContent = 1000;
            }
        });
    }

    // === التحقق من التواريخ ===
    if (startDate && endDate) {
        startDate.addEventListener('change', function() {
            if (this.value && endDate) {
                endDate.min = this.value;
            }
        });
    }

    // === التحقق قبل الإرسال ===
    form.addEventListener('submit', function(e) {
        const staffId = document.getElementById('staffSelect').value;
        const title = document.querySelector('[name="title"]').value.trim();
        const type = document.querySelector('[name="type"]').value;
        const total = parseFloat(totalAmount.value) || 0;
        const reason = reasonTextarea.value.trim();
        
        if (!staffId) {
            e.preventDefault();
            showToast('{{ __("HR.PleaseSelectStaff") }}', 'error');
            document.getElementById('staffSelect').focus();
            return false;
        }
        
        if (!title) {
            e.preventDefault();
            showToast('{{ __("HR.PleaseEnterTitle") }}', 'error');
            document.querySelector('[name="title"]').focus();
            return false;
        }
        
        if (!type) {
            e.preventDefault();
            showToast('{{ __("HR.PleaseSelectType") }}', 'error');
            document.querySelector('[name="type"]').focus();
            return false;
        }
        
        if (total <= 0) {
            e.preventDefault();
            showToast('{{ __("HR.TotalAmountMustBeGreaterThanZero") }}', 'error');
            totalAmount.focus();
            return false;
        }
        
        if (!reason) {
            e.preventDefault();
            showToast('{{ __("HR.PleaseEnterReason") }}', 'error');
            reasonTextarea.focus();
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
            window.location.href = "{{ route('HR.manager.payroll.deductions.index') }}";
        }
    });

    // === التركيز التلقائي على أول حقل ===
    document.getElementById('staffSelect').focus();
});
</script>
@endpush