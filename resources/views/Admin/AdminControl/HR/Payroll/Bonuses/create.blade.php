@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.payroll.bonuses.index') }}">{{ __('HR.SalaryBonuses') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.AddBonus') }}</li>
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
                            {{ __('HR.AddBonus') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.payroll.bonuses.index') }}" class="btn btn-secondary btn-sm">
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
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('HR.manager.payroll.bonuses.store') }}" method="POST" id="bonusForm">
                            @csrf

                            <!-- اختيار الموظف -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label class="form-label" for="staffSelect">{{ __('HR.Staff') }} *</label>
                                    <select name="staff_id" id="staffSelect" class="form-select @error('staff_id') is-invalid @enderror" required>
                                        <option value="">{{ __('HR.SelectStaff') }}</option>
                                        @foreach($staff as $emp)
                                            <option value="{{ $emp->id }}" {{ old('staff_id') == $emp->id ? 'selected' : '' }}>
                                                {{ $emp->first_name }} {{ $emp->last_name }} 
                                                @if($emp->employee_number) - #{{ $emp->employee_number }} @endif
                                                @if($emp->department) - {{ $emp->department->name_ar ?? $emp->department->name_en }} @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('staff_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.SelectStaffHint') }}</small>
                                </div>
                            </div>

                            <!-- معلومات المكافأة -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-success">
                                        <div class="card-header bg-success text-white">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-info-circle me-2"></i>
                                                {{ __('HR.BonusInformation') }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label" for="bonusTitle">{{ __('HR.Title') }} *</label>
                                                    <input type="text" name="title" id="bonusTitle" class="form-control @error('title') is-invalid @enderror"
                                                           value="{{ old('title') }}" required maxlength="255"
                                                           placeholder="{{ __('HR.EnterBonusTitle') }}">
                                                    @error('title')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.TitleHint') }}</small>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label" for="bonusType">{{ __('HR.BonusType') }} *</label>
                                                    <select name="type" id="bonusType" class="form-select @error('type') is-invalid @enderror" required>
                                                        <option value="">{{ __('HR.SelectBonusType') }}</option>
                                                        <option value="performance" {{ old('type') == 'performance' ? 'selected' : '' }}>{{ __('HR.Performance') }}</option>
                                                        <option value="holiday" {{ old('type') == 'holiday' ? 'selected' : '' }}>{{ __('HR.Holiday') }}</option>
                                                        <option value="achievement" {{ old('type') == 'achievement' ? 'selected' : '' }}>{{ __('HR.Achievement') }}</option>
                                                        <option value="commission" {{ old('type') == 'commission' ? 'selected' : '' }}>{{ __('HR.Commission') }}</option>
                                                        <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>{{ __('HR.Other') }}</option>
                                                    </select>
                                                    @error('type')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.BonusTypeHint') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- المبلغ والخيارات المالية -->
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
                                                <div class="col-md-6">
                                                    <label class="form-label" for="bonusAmount">{{ __('HR.Amount') }} (EGP) *</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                        <input type="number" step="0.01" name="amount" id="bonusAmount" 
                                                               class="form-control @error('amount') is-invalid @enderror"
                                                               value="{{ old('amount') }}" required min="0.01" max="999999999.99"
                                                               placeholder="0.00">
                                                    </div>
                                                    @error('amount')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.AmountHint') }}</small>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">{{ __('HR.IsTaxable') }}</label>
                                                    <div class="form-check form-switch mt-2">
                                                        <input class="form-check-input" type="checkbox" name="is_taxable" id="isTaxable" value="1" {{ old('is_taxable') ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="isTaxable">
                                                            {{ __('HR.TaxableBonus') }}
                                                        </label>
                                                    </div>
                                                    <small class="form-text text-muted">{{ __('HR.TaxableHint') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- تاريخ المكافأة -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning text-dark">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-calendar-alt me-2"></i>
                                                {{ __('HR.BonusDate') }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="form-label" for="bonusDate">{{ __('HR.BonusDate') }} *</label>
                                                    <input type="date" name="bonus_date" id="bonusDate" 
                                                           class="form-control @error('bonus_date') is-invalid @enderror"
                                                           value="{{ old('bonus_date', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}">
                                                    @error('bonus_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.BonusDateHint') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- الوصف -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label class="form-label" for="bonusDescription">{{ __('HR.Description') }}</label>
                                    <textarea name="description" id="bonusDescription" class="form-control @error('description') is-invalid @enderror" 
                                              rows="4" maxlength="1000"
                                              placeholder="{{ __('HR.EnterBonusDescription') }}">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('HR.DescriptionHint') }}
                                        <span class="float-end"><span id="charCount">0</span>/1000</span>
                                    </small>
                                </div>
                            </div>

                            <!-- معلومات سريعة -->
                            <div class="alert alert-light border mb-4">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    {{ __('HR.BonusInfoText') }}
                                </small>
                            </div>

                            <!-- الإجراءات -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('HR.manager.payroll.bonuses.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('HR.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-success" id="submitBtn">
                                    <i class="fas fa-save"></i> {{ __('HR.SubmitBonus') }}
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
    
    const bonusAmount = document.getElementById('bonusAmount');
    const bonusDescription = document.getElementById('bonusDescription');
    const charCount = document.getElementById('charCount');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('bonusForm');
    const bonusDate = document.getElementById('bonusDate');

    // === عداد أحرف الوصف ===
    if (bonusDescription) {
        charCount.textContent = bonusDescription.value.length;
        
        bonusDescription.addEventListener('input', function() {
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

    // === التحقق من أن تاريخ المكافأة لا يتجاوز اليوم ===
    if (bonusDate) {
        bonusDate.max = new Date().toISOString().split('T')[0];
    }

    // === التحقق قبل الإرسال ===
    form.addEventListener('submit', function(e) {
        const staffId = document.getElementById('staffSelect').value;
        const title = document.getElementById('bonusTitle').value.trim();
        const type = document.getElementById('bonusType').value;
        const amount = parseFloat(bonusAmount.value) || 0;
        const bonusDateValue = bonusDate.value;
        
        if (!staffId) {
            e.preventDefault();
            showToast('{{ __("HR.PleaseSelectStaff") }}', 'error');
            document.getElementById('staffSelect').focus();
            return false;
        }
        
        if (!title) {
            e.preventDefault();
            showToast('{{ __("HR.PleaseEnterTitle") }}', 'error');
            document.getElementById('bonusTitle').focus();
            return false;
        }
        
        if (!type) {
            e.preventDefault();
            showToast('{{ __("HR.PleaseSelectBonusType") }}', 'error');
            document.getElementById('bonusType').focus();
            return false;
        }
        
        if (amount <= 0) {
            e.preventDefault();
            showToast('{{ __("HR.AmountMustBeGreaterThanZero") }}', 'error');
            bonusAmount.focus();
            return false;
        }
        
        if (!bonusDateValue) {
            e.preventDefault();
            showToast('{{ __("HR.PleaseSelectBonusDate") }}', 'error');
            bonusDate.focus();
            return false;
        }
        
        // حالة التحميل
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> {{ __("HR.Submitting") }}...';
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
        // Ctrl+S أو Cmd+S للإرسال
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            if (!submitBtn.disabled) {
                form.requestSubmit();
            }
        }
        // Escape للرجوع
        if (e.key === 'Escape') {
            e.preventDefault();
            window.location.href = "{{ route('HR.manager.payroll.bonuses.index') }}";
        }
    });

    // === التركيز التلقائي على أول حقل ===
    document.getElementById('staffSelect').focus();
});
</script>
@endpush