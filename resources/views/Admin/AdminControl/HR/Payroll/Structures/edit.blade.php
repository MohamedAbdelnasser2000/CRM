@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.payroll.structures.index') }}">{{ __('HR.SalaryStructures') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.payroll.structures.show', $structure->id) }}">{{ __('HR.StructureDetails') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.EditSalaryStructure') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit me-2 text-warning"></i>
                            {{ __('HR.EditSalaryStructure') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.payroll.structures.index') }}" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-list"></i> {{ __('HR.BackToList') }}
                            </a>
                            <a href="{{ route('HR.manager.payroll.structures.show', $structure->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> {{ __('HR.View') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('HR.manager.payroll.structures.update', $structure->id) }}" method="POST" id="salaryForm">
                            @csrf
                            @method('PUT')

                            <!-- الموظف (للعرض فقط) -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('HR.Staff') }} *</label>
                                    <div class="form-control-plaintext fw-bold bg-light p-2 rounded border">
                                        <i class="fas fa-user me-2 text-muted"></i>
                                        {{ $structure->staff?->first_name }} {{ $structure->staff?->last_name }}
                                        @if($structure->staff?->employee_number)
                                            <span class="text-muted">(#{{ $structure->staff->employee_number }})</span>
                                        @endif
                                        @if($structure->staff?->department)
                                            <span class="badge bg-secondary ms-2">{{ $structure->staff->department->name_ar }}</span>
                                        @endif
                                    </div>
                                    <input type="hidden" name="staff_id" value="{{ $structure->staff_id }}">
                                    <small class="form-text text-muted">{{ __('HR.StaffCannotBeChanged') }}</small>
                                </div>
                            </div>

                            <!-- تردد الدفع -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-primary">
                                        <div class="card-header bg-primary text-white">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-sync-alt me-2"></i>
                                                {{ __('HR.PaymentFrequency') }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">{{ __('HR.Frequency') }} *</label>
                                                    <select name="payment_frequency" class="form-select @error('payment_frequency') is-invalid @enderror" required id="paymentFrequency">
                                                        <option value="monthly" {{ old('payment_frequency', $structure->payment_frequency) == 'monthly' ? 'selected' : '' }}>{{ __('HR.Monthly') }}</option>
                                                        <option value="weekly" {{ old('payment_frequency', $structure->payment_frequency) == 'weekly' ? 'selected' : '' }}>{{ __('HR.Weekly') }}</option>
                                                        <option value="daily" {{ old('payment_frequency', $structure->payment_frequency) == 'daily' ? 'selected' : '' }}>{{ __('HR.Daily') }}</option>
                                                        <option value="hourly" {{ old('payment_frequency', $structure->payment_frequency) == 'hourly' ? 'selected' : '' }}>{{ __('HR.Hourly') }}</option>
                                                    </select>
                                                    @error('payment_frequency')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.FrequencyHint') }}</small>
                                                </div>

                                                <div class="col-md-4" id="hourlyRateSection" style="display: none;">
                                                    <label class="form-label">{{ __('HR.HourlyRate') }} (EGP)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                        <input type="number" step="0.01" name="hourly_rate" class="form-control"
                                                               value="{{ old('hourly_rate', $structure->hourly_rate) }}" min="0" max="999999999.99"
                                                               id="hourlyRate" placeholder="0.00">
                                                    </div>
                                                    <small class="form-text text-muted">{{ __('HR.HourlyRateHint') }}</small>
                                                </div>

                                                <div class="col-md-4" id="expectedDaysSection">
                                                    <label class="form-label">{{ __('HR.ExpectedDays') }}</label>
                                                    <input type="number" name="expected_days_per_period" class="form-control"
                                                           value="{{ old('expected_days_per_period', $structure->expected_days_per_period) }}" min="1" max="31"
                                                           id="expectedDays" placeholder="30">
                                                    <small class="form-text text-muted" id="expectedDaysHint">{{ __('HR.MonthlyDaysHint') }}</small>
                                                </div>
                                            </div>
                                            <div class="mt-3 p-3 bg-primary bg-opacity-10 rounded">
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    <span id="frequencySummary">{{ __('HR.MonthlySummary') }}</span>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- الراتب الأساسي -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-success">
                                        <div class="card-header bg-success text-white">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-coins me-2"></i>
                                                {{ __('HR.BasicSalary') }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="form-label">{{ __('HR.BasicSalary') }} (EGP) *</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                        <input type="number" step="0.01" name="basic_salary" class="form-control @error('basic_salary') is-invalid @enderror salary-input"
                                                               value="{{ old('basic_salary', $structure->basic_salary) }}" required min="0" max="999999999.99"
                                                               id="basicSalary" placeholder="0.00">
                                                    </div>
                                                    @error('basic_salary')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.BasicSalaryHint') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- البدلات -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-info">
                                        <div class="card-header bg-info text-white">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-gift me-2"></i>
                                                {{ __('HR.Allowances') }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">{{ __('HR.HousingAllowance') }} (EGP)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">+</span>
                                                        <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                        <input type="number" step="0.01" name="housing_allowance" class="form-control allowance-input"
                                                               value="{{ old('housing_allowance', $structure->housing_allowance) }}" min="0" max="999999999.99"
                                                               id="housingAllowance" placeholder="0.00">
                                                    </div>
                                                    <small class="form-text text-muted">{{ __('HR.HousingHint') }}</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">{{ __('HR.TransportAllowance') }} (EGP)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">+</span>
                                                        <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                        <input type="number" step="0.01" name="transport_allowance" class="form-control allowance-input"
                                                               value="{{ old('transport_allowance', $structure->transport_allowance) }}" min="0" max="999999999.99"
                                                               id="transportAllowance" placeholder="0.00">
                                                    </div>
                                                    <small class="form-text text-muted">{{ __('HR.TransportHint') }}</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">{{ __('HR.OtherAllowances') }} (EGP)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">+</span>
                                                        <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                        <input type="number" step="0.01" name="other_allowances" class="form-control allowance-input"
                                                               value="{{ old('other_allowances', $structure->other_allowances) }}" min="0" max="999999999.99"
                                                               id="otherAllowances" placeholder="0.00">
                                                    </div>
                                                    <small class="form-text text-muted">{{ __('HR.OtherHint') }}</small>
                                                </div>
                                            </div>
                                            <div class="mt-3 p-3 bg-info bg-opacity-10 rounded">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="fw-bold text-info">{{ __('HR.TotalAllowances') }}:</span>
                                                    <span class="fs-5 fw-bold text-success" id="totalAllowances">0.00 {{ __('HR.EGP') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- الخصومات الثابتة -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-danger">
                                        <div class="card-header bg-danger text-white">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-minus-circle me-2"></i>
                                                {{ __('HR.FixedDeductions') }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="form-label">{{ __('HR.FixedDeductions') }} (EGP)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">-</span>
                                                        <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                                        <input type="number" step="0.01" name="fixed_deductions" class="form-control @error('fixed_deductions') is-invalid @enderror"
                                                               value="{{ old('fixed_deductions', $structure->fixed_deductions) }}" min="0" max="999999999.99"
                                                               id="fixedDeductions" placeholder="0.00">
                                                    </div>
                                                    @error('fixed_deductions')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="form-text text-muted">{{ __('HR.DeductionsHint') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ملخص الراتب -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-primary">
                                        <div class="card-header bg-primary text-white">
                                            <h5 class="card-title mb-0">
                                                <i class="fas fa-calculator me-2"></i>
                                                {{ __('HR.SalarySummary') }}
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="p-3 bg-light rounded text-center">
                                                        <small class="text-muted d-block">{{ __('HR.BasicSalary') }}</small>
                                                        <span class="fs-4 fw-bold text-dark" id="summaryBasic">0.00</span>
                                                        <small class="text-muted d-block">{{ __('HR.EGP') }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="p-3 bg-light rounded text-center">
                                                        <small class="text-muted d-block">{{ __('HR.TotalAllowances') }}</small>
                                                        <span class="fs-4 fw-bold text-success" id="summaryAllowances">+0.00</span>
                                                        <small class="text-muted d-block">{{ __('HR.EGP') }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="p-3 bg-light rounded text-center">
                                                        <small class="text-muted d-block">{{ __('HR.FixedDeductions') }}</small>
                                                        <span class="fs-4 fw-bold text-danger" id="summaryDeductions">-0.00</span>
                                                        <small class="text-muted d-block">{{ __('HR.EGP') }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-3 p-4 bg-primary bg-opacity-10 rounded text-center">
                                                <h5 class="mb-1">{{ __('HR.NetSalary') }}</h5>
                                                <span class="display-6 fw-bold text-primary" id="netSalary">0.00 {{ __('HR.EGP') }}</span>
                                                <br>
                                                <small class="text-muted">{{ __('HR.NetSalaryHint') }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ملاحظات -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('HR.Notes') }}</label>
                                    <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                              rows="3" maxlength="1000" id="notesTextarea"
                                              placeholder="{{ __('HR.EnterNotes') }}">{{ old('notes', $structure->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('HR.NotesHint') }}
                                        <span class="float-end"><span id="charCount">0</span>/1000</span>
                                    </small>
                                </div>
                            </div>

                            <!-- الإعدادات -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ old('is_active', $structure->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="isActive">
                                            {{ __('HR.ActiveStructure') }}
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">{{ __('HR.ActiveHint') }}</small>
                                </div>
                            </div>

                            <!-- معلومات النظام -->
                            <div class="alert alert-light border mb-4">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    {{ __('HR.SalaryStructureInfoText') }}
                                    <br><br>
                                    <strong>{{ __('HR.CreatedAt') }}:</strong> {{ $structure->created_at?->format('Y-m-d H:i') }}
                                    @if($structure->created_at?->ne($structure->updated_at))
                                        | <strong>{{ __('HR.UpdatedAt') }}:</strong> {{ $structure->updated_at?->format('Y-m-d H:i') }}
                                    @endif
                                </small>
                            </div>

                            <!-- الإجراءات -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('HR.manager.payroll.structures.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('HR.Cancel') }}
                                </a>
                                <div class="d-flex gap-2">
                                    @if(Auth::guard('admin')->user()->hasPermission('delete_salary_structures') && !$structure->payslips()->exists())
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                            <i class="fas fa-trash"></i> {{ __('HR.Delete') }}
                                        </button>
                                    @endif
                                    <button type="submit" class="btn btn-warning" id="submitBtn">
                                        <i class="fas fa-save"></i> {{ __('HR.UpdateSalaryStructure') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ __('HR.ConfirmDelete') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">
                    {{ __('HR.DeleteStructureConfirm') }}
                    <br><br>
                    <strong class="text-danger">{{ $structure->staff?->first_name }} {{ $structure->staff?->last_name }}</strong>
                </p>
                <p class="mt-3 mb-0 text-muted small">
                    <i class="fas fa-info-circle me-1"></i>
                    {{ __('HR.DeleteWarning') }}
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> {{ __('HR.Cancel') }}
                </button>
                <form action="{{ route('HR.manager.payroll.structures.destroy', $structure->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> {{ __('HR.ConfirmAndDelete') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const paymentFrequency = document.getElementById('paymentFrequency');
    const hourlyRateSection = document.getElementById('hourlyRateSection');
    const expectedDaysSection = document.getElementById('expectedDaysSection');
    const expectedDaysInput = document.getElementById('expectedDays');
    const expectedDaysHint = document.getElementById('expectedDaysHint');
    const frequencySummary = document.getElementById('frequencySummary');
    
    const basicSalary = document.getElementById('basicSalary');
    const housingAllowance = document.getElementById('housingAllowance');
    const transportAllowance = document.getElementById('transportAllowance');
    const otherAllowances = document.getElementById('otherAllowances');
    const fixedDeductions = document.getElementById('fixedDeductions');
    
    const totalAllowancesEl = document.getElementById('totalAllowances');
    const summaryBasic = document.getElementById('summaryBasic');
    const summaryAllowances = document.getElementById('summaryAllowances');
    const summaryDeductions = document.getElementById('summaryDeductions');
    const netSalaryEl = document.getElementById('netSalary');
    
    const notesTextarea = document.getElementById('notesTextarea');
    const charCount = document.getElementById('charCount');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('salaryForm');

    function updateFrequencyFields() {
        const frequency = paymentFrequency.value;
        if (frequency === 'hourly') {
            hourlyRateSection.style.display = 'block';
            expectedDaysInput.value = 8;
            expectedDaysHint.textContent = '{{ __("HR.HourlyDaysHint") }}';
            frequencySummary.textContent = '{{ __("HR.HourlySummary") }}';
        } else {
            hourlyRateSection.style.display = 'none';
            document.getElementById('hourlyRate').value = '';
            if (frequency === 'weekly') {
                expectedDaysInput.value = 6;
                expectedDaysHint.textContent = '{{ __("HR.WeeklyDaysHint") }}';
                frequencySummary.textContent = '{{ __("HR.WeeklySummary") }}';
            } else if (frequency === 'daily') {
                expectedDaysInput.value = 1;
                expectedDaysHint.textContent = '{{ __("HR.DailyDaysHint") }}';
                frequencySummary.textContent = '{{ __("HR.DailySummary") }}';
            } else {
                expectedDaysInput.value = 30;
                expectedDaysHint.textContent = '{{ __("HR.MonthlyDaysHint") }}';
                frequencySummary.textContent = '{{ __("HR.MonthlySummary") }}';
            }
        }
        calculateSalary();
    }

    paymentFrequency.addEventListener('change', updateFrequencyFields);
    updateFrequencyFields();

    function calculateSalary() {
        const frequency = paymentFrequency.value;
        const basic = parseFloat(basicSalary.value) || 0;
        const housing = parseFloat(housingAllowance.value) || 0;
        const transport = parseFloat(transportAllowance.value) || 0;
        const other = parseFloat(otherAllowances.value) || 0;
        const deductions = parseFloat(fixedDeductions.value) || 0;
        const hourlyRate = parseFloat(document.getElementById('hourlyRate')?.value) || 0;
        
        const totalAllowances = housing + transport + other;
        let calculatedBasic = basic;
        if (frequency === 'hourly' && hourlyRate > 0) {
            const hoursPerPeriod = expectedDaysInput.value * 8;
            calculatedBasic = hourlyRate * hoursPerPeriod;
        }
        const gross = calculatedBasic + totalAllowances;
        const netSalary = gross - deductions;
        
        totalAllowancesEl.textContent = totalAllowances.toFixed(2) + ' {{ __("HR.EGP") }}';
        summaryBasic.textContent = calculatedBasic.toFixed(2);
        summaryAllowances.textContent = '+' + totalAllowances.toFixed(2);
        summaryDeductions.textContent = '-' + deductions.toFixed(2);
        netSalaryEl.textContent = netSalary.toFixed(2) + ' {{ __("HR.EGP") }}';
        
        if (netSalary < 0) {
            netSalaryEl.classList.remove('text-primary');
            netSalaryEl.classList.add('text-danger');
        } else {
            netSalaryEl.classList.remove('text-danger');
            netSalaryEl.classList.add('text-primary');
        }
    }

    [basicSalary, housingAllowance, transportAllowance, otherAllowances, fixedDeductions].forEach(input => {
        input.addEventListener('input', calculateSalary);
        input.addEventListener('change', calculateSalary);
    });

    calculateSalary();

    if (notesTextarea) {
        charCount.textContent = notesTextarea.value.length;
        notesTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;
            if (length > 900) charCount.classList.add('text-warning');
            else charCount.classList.remove('text-warning');
            if (length >= 1000) {
                this.value = this.value.substring(0, 1000);
                charCount.textContent = 1000;
            }
        });
    }

    form.addEventListener('submit', function(e) {
        const basic = parseFloat(basicSalary.value) || 0;
        if (basic <= 0) {
            e.preventDefault();
            showToast('{{ __("HR.BasicSalaryRequired") }}', 'error');
            basicSalary.focus();
            return false;
        }
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> {{ __("HR.Updating") }}...';
    });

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
        toastContainer.addEventListener('hidden.bs.toast', function() { this.remove(); });
    }

    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            if (!submitBtn.disabled) form.requestSubmit();
        }
        if (e.key === 'Escape') {
            e.preventDefault();
            window.location.href = "{{ route('HR.manager.payroll.structures.show', $structure->id) }}";
        }
    });
});
</script>
@endpush