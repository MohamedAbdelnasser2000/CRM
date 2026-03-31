@extends('layouts.Dashboard')

@section('title', __('hr.EditLeaveBalance'))

@section('content')
<div class="container-fluid px-4">
    <!-- عنوان الصفحة + مسار التنقل -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">{{ __('hr.EditLeaveBalance') }}</h4>
            <nav aria-label="breadcrumb" class="mt-2">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('HR.manager.leave-balance.index', ['locale' => app()->getLocale()]) }}">
                            {{ __('hr.LeaveBalances') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active">{{ __('hr.Edit') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('HR.manager.leave-balance.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right me-1"></i> {{ __('hr.BackToList') }}
        </a>
    </div>

    <!-- بطاقة النموذج -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-primary">
                <i class="fas fa-edit me-2"></i>
                {{ __('hr.EditLeaveBalance') }}
            </h5>
        </div>
        <div class="card-body">
            {{-- ✅ تم إضافة id="editLeaveBalanceForm" ليتوافق مع الجافاسكريبت --}}
            @php
                // ✅ تأكد أن $balance موجود قبل توليد الرابط
                $routeParams = [
                    'leaveBalance' => $balance?->getRouteKey(), // ✅ يستخدم getRouteKey() تلقائياً
                    'locale' => app()->getLocale()
                ];
            @endphp

            <form action="{{ route('HR.manager.leave-balance.update', $routeParams) }}" 
                method="POST" 
                id="editLeaveBalanceForm">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- الموظف -->
                    <div class="col-md-6">
                        <label for="staff_id" class="form-label fw-bold">
                            {{ __('hr.Employee') }} <span class="text-danger">*</span>
                        </label>
                        <select name="staff_id" id="staff_id" class="form-select @error('staff_id') is-invalid @enderror" required>
                            <option value="">{{ __('hr.SelectEmployee') }}</option>
                            @foreach($staffMembers as $staff)
                                <option value="{{ $staff->id }}" 
                                    {{ old('staff_id', $balance->staff_id) == $staff->id ? 'selected' : '' }}>
                                    {{ $staff->first_name }} {{ $staff->last_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('staff_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- نوع الإجازة -->
                    <div class="col-md-6">
                        <label for="leave_type_id" class="form-label fw-bold">
                            {{ __('hr.LeaveType') }} <span class="text-danger">*</span>
                        </label>
                        <select name="leave_type_id" id="leave_type_id" class="form-select @error('leave_type_id') is-invalid @enderror" required>
                            <option value="">{{ __('hr.SelectLeaveType') }}</option>
                            @foreach($leaveTypes as $type)
                                <option value="{{ $type->id }}" 
                                    {{ old('leave_type_id', $balance->leave_type_id) == $type->id ? 'selected' : '' }}
                                    data-default-days="{{ $type->default_days_per_year }}">
                                    {{ $type->name_ar }} {{ $type->name_en ? "({$type->name_en})" : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('leave_type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            <i class="fas fa-info-circle me-1"></i>
                            {{ __('hr.DefaultDaysForThisType') }}: 
                            <span id="defaultDaysHint">{{ $balance->leaveType->default_days_per_year ?? 0 }}</span> {{ __('hr.Days') }}
                        </small>
                    </div>

                    <!-- السنة -->
                    <div class="col-md-4">
                        <label for="for_year" class="form-label fw-bold">
                            {{ __('hr.Year') }} <span class="text-danger">*</span>
                        </label>
                        <select name="for_year" id="for_year" class="form-select @error('for_year') is-invalid @enderror" required>
                            @foreach($years as $y)
                                <option value="{{ $y }}" {{ old('for_year', $balance->for_year) == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>
                        @error('for_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- الأيام المخصصة -->
                    <div class="col-md-4">
                        <label for="total_allocated" class="form-label fw-bold">
                            {{ __('hr.TotalAllocated') }} <span class="text-danger">*</span>
                        </label>
                        <input type="number" 
                               name="total_allocated" 
                               id="total_allocated" 
                               class="form-control @error('total_allocated') is-invalid @enderror" 
                               value="{{ old('total_allocated', $balance->total_allocated) }}" 
                               min="0" 
                               step="0.5"
                               required>
                        @error('total_allocated')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- الأيام المستخدمة -->
                    <div class="col-md-4">
                        <label for="used" class="form-label fw-bold">
                            {{ __('hr.Used') }} <span class="text-danger">*</span>
                        </label>
                        <input type="number" 
                               name="used" 
                               id="used" 
                               class="form-control @error('used') is-invalid @enderror" 
                               value="{{ old('used', $balance->used) }}" 
                               min="0" 
                               max="{{ old('total_allocated', $balance->total_allocated) }}" 
                               step="0.5"
                               required>
                        @error('used')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">{{ __('hr.CannotExceedAllocated') }}</small>
                    </div>

                    <!-- معلومات إضافية للقراءة فقط -->
                    <div class="col-12">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>{{ __('hr.CurrentBalanceInfo') }}:</strong>
                            {{ __('hr.RemainingBalance') }}: 
                            <span class="fw-bold text-primary" id="remainingBalance">
                                {{ number_format((old('total_allocated', $balance->total_allocated) ?? 0) - (old('used', $balance->used) ?? 0), 2) }}
                            </span> {{ __('hr.Days') }}
                        </div>
                    </div>
                </div>

                <!-- أزرار التحكم -->
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('HR.manager.leave-balance.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> {{ __('hr.Cancel') }}
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> {{ __('hr.SaveChanges') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const leaveTypeSelect = document.getElementById('leave_type_id');
    const totalAllocatedInput = document.getElementById('total_allocated');
    const usedInput = document.getElementById('used');
    const defaultDaysHint = document.getElementById('defaultDaysHint');
    const remainingBalanceEl = document.getElementById('remainingBalance');

    // تحديث الأيام الافتراضية عند تغيير نوع الإجازة
    leaveTypeSelect?.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const defaultDays = selectedOption.dataset.defaultDays || 0;
        
        if (defaultDaysHint) {
            defaultDaysHint.textContent = defaultDays;
        }
        
        // اقتراح تحديث الأيام المخصصة إذا كانت فارغة أو تساوي القيمة القديمة
        if (!totalAllocatedInput.value || totalAllocatedInput.value == '{{ $balance->total_allocated }}') {
            totalAllocatedInput.value = defaultDays;
            updateRemainingBalance();
        }
        
        // تحديث الحد الأقصى للأيام المستخدمة
        updateUsedMax();
    });

    // تحديث الحد الأقصى للأيام المستخدمة عند تغيير الأيام المخصصة
    totalAllocatedInput?.addEventListener('change', updateUsedMax);
    totalAllocatedInput?.addEventListener('input', function() {
        updateUsedMax();
        updateRemainingBalance();
    });

    function updateUsedMax() {
        const max = parseFloat(totalAllocatedInput.value) || 0;
        usedInput.max = max;
        
        // إذا كانت القيمة المستخدمة تتجاوز الجديد، قم بتصحيحها
        if (parseFloat(usedInput.value) > max) {
            usedInput.value = max;
            updateRemainingBalance();
        }
    }

    // تحديث الرصيد المتبقي بشكل حي
    usedInput?.addEventListener('input', updateRemainingBalance);

    function updateRemainingBalance() {
        const allocated = parseFloat(totalAllocatedInput.value) || 0;
        const used = parseFloat(usedInput.value) || 0;
        const remaining = allocated - used;
        
        if (remainingBalanceEl) {
            remainingBalanceEl.textContent = remaining.toFixed(2);
            remainingBalanceEl.className = 'fw-bold ' + (remaining < 0 ? 'text-danger' : 'text-primary');
        }
    }

    // منع إرسال النموذج إذا كانت البيانات غير صالحة
    const form = document.getElementById('editLeaveBalanceForm');
    form?.addEventListener('submit', function(e) {
        const allocated = parseFloat(totalAllocatedInput.value) || 0;
        const used = parseFloat(usedInput.value) || 0;
        
        if (used > allocated) {
            e.preventDefault();
            alert('⚠️ {{ __("hr.UsedDaysCannotExceedAllocated") }}!');
            usedInput.focus();
            return false;
        }
    });

    // تحسين تجربة المستخدم: تحديد الحقل الأول تلقائياً
    document.querySelector('select[name="staff_id"]')?.focus();
    
    // تهيئة الرصيد المتبقي عند التحميل
    updateRemainingBalance();
});
</script>
@endpush

@push('styles')
<style>
    .form-select:focus, .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    }
    .card {
        border-radius: 12px;
        border: 1px solid #e9ecef;
    }
    .card-header {
        border-bottom: 1px solid #e9ecef;
        border-radius: 12px 12px 0 0 !important;
    }
    .breadcrumb-item + .breadcrumb-item::before {
        content: "→";
        color: #6c757d;
    }
    /* دعم الاتجاه من اليمين لليسار */
    [dir="rtl"] .breadcrumb-item + .breadcrumb-item::before {
        content: "←";
        transform: scaleX(-1);
        display: inline-block;
    }
</style>
@endpush