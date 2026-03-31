@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.leave-balance.index', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.LeaveBalances') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.CreateNewBalance') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-plus-circle me-1"></i> {{ __('hr.CreateNewBalance') }}
                    </h4>
                    @if($staffId)
                        <span class="badge bg-info">
                            {{ __('hr.Staff') }}: {{ \App\Models\Staff::find($staffId)?->full_name ?? '' }}
                        </span>
                    @endif
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ __($error) }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('HR.manager.leave-balance.store') }}" method="POST" id="leaveBalanceForm">
                        @csrf

                        <!-- 🔹 اختيار الموظف والسنة -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('hr.Staff') }} *</label>
                                <select name="staff_id" id="staffSelect" 
                                        class="form-select @error('staff_id') is-invalid @enderror" required>
                                    <option value="">{{ __('hr.SelectStaff') }}</option>
                                    @foreach(\App\Models\Staff::select('id', 'first_name', 'last_name')->get() as $staff)
                                        <option value="{{ $staff->id }}" 
                                                {{ old('staff_id', $staffId) == $staff->id ? 'selected' : '' }}>
                                            {{ $staff->first_name . ' ' . $staff->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('staff_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">{{ __('hr.Year') }} *</label>
                                <select name="for_year" id="yearSelect" 
                                        class="form-select @error('for_year') is-invalid @enderror" required>
                                    <option value="">{{ __('hr.SelectYear') }}</option>
                                    @foreach($years as $year)
                                        <option value="{{ $year }}" 
                                                {{ old('for_year', $year) == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('for_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 🔹 جدول أنواع الإجازات (Checkboxes) -->
                        <div class="card border-primary mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-check me-2"></i> {{ __('hr.SelectLeaveTypes') }}
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    {{ __('hr.LeaveTypesHelp') }}
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="50" class="text-center">
                                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                                </th>
                                                <th>{{ __('hr.LeaveType') }}</th>
                                                <th>{{ __('hr.Code') }}</th>
                                                <th class="text-center">{{ __('hr.DefaultDays') }}</th>
                                                <th class="text-center">{{ __('hr.IsPaid') }}</th>
                                                <th class="text-center">{{ __('hr.CanAccrue') }}</th>
                                                <th class="text-center">{{ __('hr.RequiresAttachment') }}</th>
                                                <th class="text-center">{{ __('hr.Status') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($leaveTypes as $leaveType)
                                                @php
                                                    $isAssigned = in_array($leaveType->id, $assignedLeaveTypes ?? []);
                                                    $isChecked = old('leave_type_ids') 
                                                        ? in_array($leaveType->id, old('leave_type_ids')) 
                                                        : false;
                                                @endphp
                                                <tr class="{{ $isAssigned ? 'table-secondary' : '' }}">
                                                    <td class="text-center">
                                                        <input type="checkbox" 
                                                               name="leave_type_ids[]" 
                                                               value="{{ $leaveType->id }}"
                                                               class="form-check-input leave-type-checkbox"
                                                               {{ $isChecked || $isAssigned ? 'checked disabled' : '' }}
                                                               {{ $isAssigned ? 'title="'.__('hr.AlreadyAssigned').'"' : '' }}
                                                               id="leave_type_{{ $leaveType->id }}">
                                                    </td>
                                                    <td>
                                                        <label for="leave_type_{{ $leaveType->id }}" class="mb-0 fw-bold">
                                                            {{ $leaveType->name_ar }}
                                                        </label>
                                                        <small class="text-muted d-block">{{ $leaveType->name_en }}</small>
                                                    </td>
                                                    <td><code>{{ $leaveType->code }}</code></td>
                                                    <td class="text-center">
                                                        <span class="badge bg-primary fs-6">
                                                            {{ $leaveType->default_days_per_year }} {{ __('hr.Days') }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        {!! $leaveType->is_paid 
                                                            ? '<span class="badge bg-success">'.__('hr.Yes').'</span>' 
                                                            : '<span class="badge bg-secondary">'.__('hr.No').'</span>' 
                                                        !!}
                                                    </td>
                                                    <td class="text-center">
                                                        {!! $leaveType->can_accrue 
                                                            ? '<span class="badge bg-info">'.__('hr.Yes').'</span>' 
                                                            : '<span class="badge bg-secondary">'.__('hr.No').'</span>' 
                                                        !!}
                                                    </td>
                                                    <td class="text-center">
                                                        {!! $leaveType->requires_attachment 
                                                            ? '<span class="badge bg-warning text-dark">'.__('hr.Yes').'</span>' 
                                                            : '<span class="badge bg-secondary">'.__('hr.No').'</span>' 
                                                        !!}
                                                    </td>
                                                    <td class="text-center">
                                                        @if($isAssigned)
                                                            <span class="badge bg-secondary" title="{{ __('hr.AlreadyAssigned') }}">
                                                                <i class="fas fa-lock"></i> {{ __('hr.Assigned') }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-success">
                                                                <i class="fas fa-check"></i> {{ __('hr.Available') }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-center text-muted py-4">
                                                        {{ __('hr.NoLeaveTypesFound') }}
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <!-- 🔹 ملخص الاختيارات -->
                                <div class="mt-3 p-3 bg-light rounded border">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold">{{ __('hr.SelectedLeaveTypes') }}:</span>
                                        <span id="selectedCount" class="badge bg-primary fs-6">0</span>
                                    </div>
                                    <div id="selectedList" class="mt-2 small text-muted">
                                        {{ __('hr.NoTypesSelected') }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 🔹 ملخص إجمالي الأيام -->
                        <div class="alert alert-warning" id="daysSummary" style="display: none;">
                            <i class="fas fa-calculator me-2"></i>
                            <strong>{{ __('hr.TotalDaysSummary') }}:</strong> 
                            <span id="totalDays">0</span> {{ __('hr.Days') }}
                        </div>

                        <!-- 🔹 أزرار التحكم -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('HR.manager.leave-balance.index', ['locale' => app()->getLocale()]) }}" 
                               class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> {{ __('hr.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                <i class="fas fa-save me-1"></i> {{ __('hr.CreateBalances') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.leave-type-checkbox');
    const selectAll = document.getElementById('selectAll');
    const selectedCount = document.getElementById('selectedCount');
    const selectedList = document.getElementById('selectedList');
    const totalDaysEl = document.getElementById('totalDays');
    const daysSummary = document.getElementById('daysSummary');
    const submitBtn = document.getElementById('submitBtn');

    // 🔹 تحديث العداد وملخص الأيام
    function updateSummary() {
        const checked = document.querySelectorAll('.leave-type-checkbox:checked:not(:disabled)');
        const count = checked.length;
        let totalDays = 0;
        const names = [];

        checked.forEach(cb => {
            const row = cb.closest('tr');
            const daysEl = row?.querySelector('.badge.bg-primary');
            const nameEl = row?.querySelector('label.fw-bold');
            
            if (daysEl && nameEl) {
                const days = parseInt(daysEl.textContent) || 0;
                totalDays += days;
                names.push(nameEl.textContent.trim());
            }
        });

        selectedCount.textContent = count;
        totalDaysEl.textContent = totalDays;
        
        if (count > 0) {
            selectedList.innerHTML = names.map(n => 
                `<span class="badge bg-light text-dark me-1 mb-1">${n}</span>`
            ).join('');
            daysSummary.style.display = 'block';
            submitBtn.disabled = false;
        } else {
            selectedList.textContent = '{{ __("hr.NoTypesSelected") }}';
            daysSummary.style.display = 'none';
            submitBtn.disabled = true;
        }
    }

    // 🔹 اختيار/إلغاء اختيار الكل
    selectAll?.addEventListener('change', function() {
        checkboxes.forEach(cb => {
            if (!cb.disabled) cb.checked = this.checked;
        });
        updateSummary();
    });

    // 🔹 تحديث عند تغيير اختيار فردي
    checkboxes.forEach(cb => {
        cb.addEventListener('change', () => {
            updateSummary();
            // تحديث حالة "اختر الكل"
            const enabled = Array.from(checkboxes).filter(c => !c.disabled);
            const checked = enabled.filter(c => c.checked);
            if (selectAll) {
                selectAll.checked = enabled.length > 0 && enabled.length === checked.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < enabled.length;
            }
        });
    });

    // 🔹 تهيئة أولية
    updateSummary();
});
</script>
@endpush