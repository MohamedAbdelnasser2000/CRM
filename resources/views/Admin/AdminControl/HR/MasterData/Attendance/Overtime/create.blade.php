@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.overtime.index') }}">{{ __('HR.OvertimeManagement') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.AddOvertime') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-plus-circle me-2 text-warning"></i>
                            {{ __('HR.AddOvertime') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.overtime.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> {{ __('HR.BackToList') }}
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

                        <form action="{{ route('HR.manager.overtime.store') }}" method="POST" id="overtimeForm">
                            @csrf

                            <!-- الموظف -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('HR.Staff') }} *</label>
                                    <select name="staff_id" class="form-select @error('staff_id') is-invalid @enderror" required>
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

                            <!-- تاريخ العمل الإضافي -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.OvertimeDate') }} *</label>
                                    <input type="date" name="overtime_date" class="form-control @error('overtime_date') is-invalid @enderror"
                                           value="{{ old('overtime_date', date('Y-m-d')) }}" required
                                           id="overtime_date" max="{{ date('Y-m-d') }}">
                                    @error('overtime_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.OvertimeDateHint') }}</small>
                                    
                                    <!-- معاينة التاريخ -->
                                    <div class="alert alert-info mt-2 py-2" id="datePreview" style="display: none;">
                                        <small>
                                            <i class="fas fa-calendar-check me-1"></i>
                                            <strong>{{ __('HR.SelectedDate') }}:</strong> 
                                            <span id="dateDisplay"></span>
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.DayName') }}</label>
                                    <div class="form-control-plaintext fw-bold text-primary" id="dayName">
                                        {{ __('HR.SelectDateFirst') }}
                                    </div>
                                    <small class="form-text text-muted">{{ __('HR.DayNameHint') }}</small>
                                </div>
                            </div>

                            <!-- وقت البدء والانتهاء -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.StartTime') }} *</label>
                                    <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror"
                                           value="{{ old('start_time') }}" required id="start_time">
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.StartTimeHint') }}</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.EndTime') }} *</label>
                                    <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror"
                                           value="{{ old('end_time') }}" required id="end_time">
                                    @error('end_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.EndTimeHint') }}</small>
                                </div>
                            </div>

                            <!-- حساب الساعات تلقائياً -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('HR.CalculatedHours') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-warning text-dark">
                                            <i class="fas fa-hourglass-half"></i>
                                        </span>
                                        <input type="text" class="form-control fw-bold" id="calculatedHours" 
                                               value="{{ old('hours') ? number_format(old('hours'), 2) : '0.00' }}" readonly>
                                        <span class="input-group-text">{{ __('HR.Hours') }}</span>
                                    </div>
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        {{ __('HR.HoursCalculatedAutomatically') }}
                                    </small>
                                </div>
                            </div>

                            <!-- سبب العمل الإضافي -->
                            <div class="row mb-3">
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
                                    {{ __('HR.OvertimeInfoText') }}
                                </small>
                            </div>

                            <!-- الإجراءات -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('HR.manager.overtime.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('HR.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-warning" id="submitBtn">
                                    <i class="fas fa-save"></i> {{ __('HR.SubmitOvertime') }}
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
    
    const dateInput = document.getElementById('overtime_date');
    const datePreview = document.getElementById('datePreview');
    const dateDisplay = document.getElementById('dateDisplay');
    const dayName = document.getElementById('dayName');
    const startTime = document.getElementById('start_time');
    const endTime = document.getElementById('end_time');
    const calculatedHours = document.getElementById('calculatedHours');
    const reasonTextarea = document.getElementById('reasonTextarea');
    const charCount = document.getElementById('charCount');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('overtimeForm');

    // === معاينة التاريخ واسم اليوم ===
    function updateDatePreview() {
        const selectedDate = dateInput.value;
        if (!selectedDate) {
            datePreview.style.display = 'none';
            dayName.textContent = "{{ __('HR.SelectDateFirst') }}";
            return;
        }
        
        const dateObj = new Date(selectedDate);
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        dateDisplay.textContent = dateObj.toLocaleDateString('ar-EG', options);
        dayName.textContent = dateObj.toLocaleDateString('ar-EG', { weekday: 'long' });
        
        datePreview.style.display = 'block';
    }

    // تهيئة المعاينة
    if (dateInput.value) {
        updateDatePreview();
    }
    dateInput.addEventListener('change', updateDatePreview);

    // === حساب الساعات تلقائياً ===
    function calculateHours() {
        const start = startTime.value;
        const end = endTime.value;
        
        if (!start || !end) {
            calculatedHours.value = '0.00';
            return;
        }
        
        const startDate = new Date(`2000-01-01T${start}:00`);
        const endDate = new Date(`2000-01-01T${end}:00`);
        
        if (endDate <= startDate) {
            calculatedHours.value = '0.00';
            calculatedHours.classList.add('is-invalid');
            return;
        }
        
        const diffMs = endDate - startDate;
        const hours = diffMs / (1000 * 60 * 60);
        const roundedHours = Math.round(hours * 100) / 100;
        
        calculatedHours.value = roundedHours.toFixed(2);
        calculatedHours.classList.remove('is-invalid');
    }

    startTime.addEventListener('change', calculateHours);
    endTime.addEventListener('change', calculateHours);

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

    // === التحقق قبل الإرسال ===
    form.addEventListener('submit', function(e) {
        const staffId = document.querySelector('[name="staff_id"]').value;
        const date = dateInput.value;
        const start = startTime.value;
        const end = endTime.value;
        const reason = reasonTextarea.value.trim();
        
        if (!staffId || !date || !start || !end || !reason) {
            e.preventDefault();
            showToast('{{ __('HR.PleaseFillRequiredFields') }}', 'error');
            return false;
        }
        
        // التحقق من أن وقت الانتهاء بعد وقت البدء
        if (new Date(`2000-01-01T${end}:00`) <= new Date(`2000-01-01T${start}:00`)) {
            e.preventDefault();
            showToast('{{ __('HR.EndTimeMustBeAfterStartTime') }}', 'error');
            endTime.focus();
            return false;
        }
        
        // حالة التحميل
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> {{ __('HR.Submitting') }}...';
    });

    // === Toast Notification Helper ===
    function showToast(message, type = 'success') {
        const existingToast = document.getElementById('dynamicToast');
        if (existingToast) existingToast.remove();
        
        const toastContainer = document.createElement('div');
        toastContainer.id = 'dynamicToast';
        toastContainer.className = `toast align-items-center text-white bg-${type === 'error' ? 'danger' : 'warning'} border-0 position-fixed top-0 end-0 m-3`;
        toastContainer.setAttribute('role', 'alert');
        toastContainer.style.zIndex = '9999';
        
        toastContainer.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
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
            window.location.href = "{{ route('HR.manager.overtime.index') }}";
        }
    });

    // === التركيز التلقائي على أول حقل ===
    document.querySelector('[name="staff_id"]').focus();

    // === منع اختيار تاريخ مستقبلي ===
    dateInput.max = "{{ date('Y-m-d') }}";
});
</script>
@endpush