@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.overtime.index') }}">{{ __('HR.OvertimeManagement') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.overtime.show', $overtime->id) }}">{{ __('HR.OvertimeDetails') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.EditOvertime') }}</li>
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
                            {{ __('HR.EditOvertime') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.overtime.index') }}" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-list"></i> {{ __('HR.BackToList') }}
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

                        <!-- Status Warning -->
                        @if($overtime->status !== 'pending')
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>{{ __('HR.CannotEditTitle') }}:</strong> 
                                {{ __('HR.CannotEditApprovedOvertime') }}
                            </div>
                        @endif

                        <form action="{{ route('HR.manager.overtime.update', $overtime->id) }}" method="POST" id="overtimeForm">
                            @csrf
                            @method('PUT')

                            <!-- الموظف (للعرض فقط) -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('HR.Staff') }} *</label>
                                    <div class="form-control-plaintext fw-bold bg-light p-2 rounded border">
                                        <i class="fas fa-user me-2 text-muted"></i>
                                        {{ $overtime->staff->first_name }} {{ $overtime->staff->last_name }}
                                        @if($overtime->staff->employee_number)
                                            <span class="text-muted">(#{{ $overtime->staff->employee_number }})</span>
                                        @endif
                                        @if($overtime->staff->department)
                                            <span class="badge bg-secondary ms-2">{{ $overtime->staff->department->name_ar }}</span>
                                        @endif
                                    </div>
                                    <input type="hidden" name="staff_id" value="{{ $overtime->staff_id }}">
                                    <small class="form-text text-muted">{{ __('HR.StaffCannotBeChanged') }}</small>
                                </div>
                            </div>

                            <!-- تاريخ العمل الإضافي -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.OvertimeDate') }} *</label>
                                    <input type="date" name="overtime_date" class="form-control @error('overtime_date') is-invalid @enderror"
                                           value="{{ old('overtime_date', $overtime->overtime_date->format('Y-m-d')) }}" required
                                           id="overtime_date" max="{{ date('Y-m-d') }}"
                                           {{ $overtime->status !== 'pending' ? 'disabled' : '' }}>
                                    @error('overtime_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.OvertimeDateHint') }}</small>
                                    
                                    <!-- معاينة التاريخ -->
                                    <div class="alert alert-info mt-2 py-2" id="datePreview">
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
                                        {{ $overtime->overtime_date->translatedFormat('l') }}
                                    </div>
                                    <small class="form-text text-muted">{{ __('HR.DayNameHint') }}</small>
                                </div>
                            </div>

                            <!-- وقت البدء والانتهاء -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.StartTime') }} *</label>
                                    <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror"
                                           value="{{ old('start_time', $overtime->start_time) }}" required 
                                           id="start_time" {{ $overtime->status !== 'pending' ? 'disabled' : '' }}>
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.StartTimeHint') }}</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.EndTime') }} *</label>
                                    <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror"
                                           value="{{ old('end_time', $overtime->end_time) }}" required 
                                           id="end_time" {{ $overtime->status !== 'pending' ? 'disabled' : '' }}>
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
                                               value="{{ old('hours', number_format($overtime->hours, 2)) }}" readonly>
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
                                              placeholder="{{ __('HR.EnterReason') }}"
                                              {{ $overtime->status !== 'pending' ? 'disabled' : '' }}>{{ old('reason', $overtime->reason) }}</textarea>
                                    @error('reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('HR.ReasonHint') }}
                                        <span class="float-end"><span id="charCount">0</span>/1000</span>
                                    </small>
                                </div>
                            </div>

                            <!-- معلومات النظام (للقراءة فقط) -->
                            <div class="alert alert-light border mb-4">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    {{ __('HR.OvertimeInfoText') }}
                                    <br><br>
                                    <strong>{{ __('HR.CreatedAt') }}:</strong> {{ $overtime->created_at->format('Y-m-d H:i') }}
                                    @if($overtime->created_at->ne($overtime->updated_at))
                                        | <strong>{{ __('HR.UpdatedAt') }}:</strong> {{ $overtime->updated_at->format('Y-m-d H:i') }}
                                    @endif
                                    @if($overtime->approver)
                                        <br><strong>{{ __('HR.ApprovedBy') }}:</strong> {{ $overtime->approver->name ?? 'N/A' }}
                                        @if($overtime->approved_at)
                                            | {{ $overtime->approved_at->format('Y-m-d H:i') }}
                                        @endif
                                    @endif
                                </small>
                            </div>

                            <!-- الإجراءات -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('HR.manager.overtime.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('HR.Cancel') }}
                                </a>
                                <div class="d-flex gap-2">
                                    @if(Auth::guard('admin')->user()->hasPermission('delete_overtime') && $overtime->status === 'pending')
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                            <i class="fas fa-trash"></i> {{ __('HR.Delete') }}
                                        </button>
                                    @endif
                                    @if($overtime->status === 'pending')
                                        <button type="submit" class="btn btn-warning" id="submitBtn">
                                            <i class="fas fa-save"></i> {{ __('HR.UpdateOvertime') }}
                                        </button>
                                    @else
                                        <span class="btn btn-secondary disabled">
                                            <i class="fas fa-lock me-1"></i> {{ __('HR.RecordLocked') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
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
                    {{ __('HR.DeleteOvertimeConfirm') }}
                    <br><br>
                    <strong class="text-danger">
                        {{ $overtime->staff->first_name }} {{ $overtime->staff->last_name }}
                    </strong>
                    <br>
                    <small class="text-muted">
                        {{ $overtime->overtime_date->format('Y-m-d') }} | 
                        {{ number_format($overtime->hours, 2) }} {{ __('HR.Hours') }}
                    </small>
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
                <form action="{{ route('HR.manager.overtime.destroy', $overtime->id) }}" method="POST" class="d-inline">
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
    
    // === Check if form is editable ===
    const isPending = "{{ $overtime->status }}" === "pending";
    if (!isPending) {
        // Disable all inputs if not pending
        document.querySelectorAll('#overtimeForm input, #overtimeForm textarea').forEach(el => {
            if (el.name !== 'staff_id') el.disabled = true;
        });
    }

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

    // تهيئة المعاينة عند التحميل
    updateDatePreview();
    
    // تحديث عند تغيير التاريخ (فقط إذا كان مفعلاً)
    if (isPending) {
        dateInput.addEventListener('change', updateDatePreview);
    }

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

    if (isPending) {
        startTime.addEventListener('change', calculateHours);
        endTime.addEventListener('change', calculateHours);
        
        // حساب أولي عند التحميل
        if (startTime.value && endTime.value) {
            calculateHours();
        }
    }

    // === عداد أحرف السبب ===
    if (reasonTextarea) {
        charCount.textContent = reasonTextarea.value.length;
        
        if (isPending) {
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
    }

    // === التحقق قبل الإرسال ===
    form.addEventListener('submit', function(e) {
        if (!isPending) {
            e.preventDefault();
            return false;
        }
        
        const date = dateInput.value;
        const start = startTime.value;
        const end = endTime.value;
        const reason = reasonTextarea.value.trim();
        
        if (!date || !start || !end || !reason) {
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
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> {{ __('HR.Updating') }}...';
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
        if (!isPending) return;
        
        // Ctrl+S أو Cmd+S للتحديث
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            if (!submitBtn.disabled) {
                form.requestSubmit();
            }
        }
        // Escape للرجوع
        if (e.key === 'Escape') {
            e.preventDefault();
            window.location.href = "{{ route('HR.manager.overtime.show', $overtime->id) }}";
        }
    });

    // === منع تغيير التاريخ لمستقبلي ===
    if (isPending) {
        dateInput.max = "{{ date('Y-m-d') }}";
    }
});
</script>
@endpush