@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.leave-request.index', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.LeaveRequests') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.NewRequest') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-plus-circle me-1"></i> {{ __('hr.NewRequest') }}
                    </h4>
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

                    {{-- ✅ إضافة enctype للفورم --}}
                    <form action="{{ route('HR.manager.leave-request.store') }}" 
                          method="POST" 
                          id="leaveRequestForm"
                          enctype="multipart/form-data">
                        @csrf

                        <!-- 🔹 اختيار الموظف (يظهر فقط لمديري الأقسام والـ HR) -->
                        @php
                            $admin = auth()->guard('admin')->user();
                            $isEmployee = !$admin->hasPermission('review_leave_request') && !$admin->hasPermission('approve_leave_request');
                            $isDepartmentManager = $admin->hasPermission('review_leave_request');
                            $isHR = $admin->hasPermission('approve_leave_request');
                        @endphp

                        @if(!$isEmployee)
                            <!-- يظهر لمديري الأقسام والـ HR -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.Staff') }} *</label>
                                    <select name="staff_id" id="staffSelect" 
                                            class="form-select @error('staff_id') is-invalid @enderror" required>
                                        <option value="">{{ __('hr.SelectStaff') }}</option>
                                        @foreach($staffMembers as $staff)
                                            <option value="{{ $staff->id }}" 
                                                    {{ old('staff_id', $staffId ?? ($isDepartmentManager ? ($staff->department_id && in_array($staff->department_id, $departmentIds ?? [])) : false)) ? 'selected' : '' }}>
                                                {{ $staff->first_name . ' ' . $staff->last_name }}
                                                @if($isDepartmentManager && $staff->department)
                                                    <small class="text-muted">- {{ $staff->department->name }}</small>
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('staff_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($isDepartmentManager)
                                        <small class="form-text text-muted">
                                            {{ __('hr.CanRequestForDepartmentStaff') }}
                                        </small>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.Year') }}</label>
                                    <select name="for_year" id="yearSelect" class="form-select">
                                        @for($y = now()->year - 1; $y <= now()->year + 1; $y++)
                                            <option value="{{ $y }}" {{ old('for_year', $year) == $y ? 'selected' : '' }}>
                                                {{ $y }}
                                            </option>
                                        @endfor
                                    </select>
                                    <small class="form-text text-muted">
                                        {{ __('hr.LeaveBalanceYearHelp') }}
                                    </small>
                                </div>
                            </div>
                        @else
                            <!-- للموظف العادي: حقل مخفي لـ staff_id الخاص به -->
                            @php
                                $myStaffRecord = \App\Models\Staff::where('admin_id', $admin->uuid)->first();
                            @endphp
                            
                            @if($myStaffRecord)
                                <input type="hidden" name="staff_id" value="{{ $myStaffRecord->id }}">
                                <div class="alert alert-info mb-4">
                                    <i class="fas fa-user me-2"></i>
                                    <strong>{{ __('hr.RequestingFor') }}:</strong> {{ $myStaffRecord->full_name }}
                                </div>
                            @else
                                <div class="alert alert-warning mb-4">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    {{ __('hr.NoStaffRecordFound') }}
                                </div>
                            @endif
                            
                            <input type="hidden" name="for_year" value="{{ now()->year }}">
                        @endif

                        <!-- 🔹 نوع الإجازة (يظهر بعد اختيار الموظف) -->
                        <div class="row mb-3" id="leaveTypeSection" style="{{ ($staffId || $isEmployee) ? '' : 'display:none;' }}">
                            <div class="col-md-12">
                                <label class="form-label">{{ __('hr.LeaveType') }} *</label>
                                <select name="leave_type_id" id="leaveTypeSelect" 
                                        class="form-select @error('leave_type_id') is-invalid @enderror" 
                                        {{ ($staffId || $isEmployee) ? 'required' : 'disabled' }}>
                                    <option value="">{{ __('hr.SelectLeaveType') }}</option>
                                    @foreach($leaveTypes as $type)
                                        <option value="{{ $type->id }}" 
                                                {{ old('leave_type_id') == $type->id ? 'selected' : '' }}
                                                data-remaining="{{ $type->remaining }}"
                                                data-requires-attachment="{{ (int)($type->requires_attachment ?? 0) }}"
                                                data-is-paid="{{ (int)($type->is_paid ?? 1) }}"
                                                data-deduction-per-day="{{ $type->deduction_per_day ?? 0 }}">
                                            {{ $type->name_ar }} ({{ $type->name_en }}) 
                                            - {{ __('hr.Remaining') }}: {{ $type->remaining }} {{ __('hr.Days') }}
                                            @if((int)($type->is_paid ?? 1) === 0)
                                                <span class="text-danger">⚠️ {{ __('hr.Unpaid') }}</span>
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('leave_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div id="leaveTypeHelp" class="form-text">
                                    {{ ($staffId || $isEmployee) ? '' : __('hr.SelectStaffFirst') }}
                                </div>
                            </div>
                        </div>

                        <!-- 🔹 ملخص الرصيد (يظهر عند اختيار نوع الإجازة) -->
                        <div class="alert alert-info mb-3" id="balanceSummary" style="display: none;">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>{{ __('hr.AvailableBalance') }}:</strong> 
                            <span id="remainingDays">0</span> {{ __('hr.Days') }}
                        </div>

                        <!-- 🔹 قسم إرفاق الملفات (يظهر إذا كان النوع يتطلب مرفقات) -->
                        <div class="row mb-3" id="attachmentSection" style="display: none;">
                            <div class="col-md-12">
                                <label class="form-label">{{ __('hr.Attachments') }} <span class="text-danger">*</span></label>
                                <input type="file" 
                                       name="attachments[]" 
                                       id="attachmentInput"
                                       class="form-control @error('attachments') is-invalid @enderror"
                                       multiple
                                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                <small class="form-text text-muted">
                                    {{ __('hr.AllowedFiles') }}: PDF, JPG, PNG, DOC (Max 5MB each)
                                </small>
                                <div id="attachmentList" class="mt-2"></div>
                                @error('attachments')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 🔹 قسم معلومات الخصم (يظهر إذا كانت الإجازة غير مدفوعة) -->
                        <div class="alert alert-danger mb-3" id="unpaidWarning" style="display: none;" role="alert">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-exclamation-triangle fa-lg me-2 mt-1"></i>
                                <div>
                                    <strong class="d-block mb-1">{{ __('hr.UnpaidLeaveNotice') }}</strong>
                                    <p class="mb-1">
                                        {{ __('hr.DeductionInfo') }} 
                                        <span class="fw-bold text-danger" id="deductionAmount">0</span> 
                                        {{ __('hr.Currency') }}
                                    </p>
                                    <small class="text-muted d-block">
                                        {{ __('hr.DeductionCalculation') }}
                                    </small>
                                    <small class="text-warning d-block mt-1">
                                        <i class="fas fa-info-circle me-1"></i>
                                        {{ __('hr.DeductionWillBeCreated') }}
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- 🔹 تواريخ الإجازة -->
                        <div class="row mb-3" id="dateSection" style="{{ ($staffId || $isEmployee) && count($leaveTypes) > 0 ? '' : 'display:none;' }}">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('hr.StartDate') }} *</label>
                                <input type="date" name="start_date" id="startDate" 
                                       class="form-control @error('start_date') is-invalid @enderror"
                                       value="{{ old('start_date') }}" 
                                       {{ ($staffId || $isEmployee) && count($leaveTypes) > 0 ? 'required' : 'disabled' }}
                                       min="{{ now()->toDateString() }}">
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('hr.EndDate') }} *</label>
                                <input type="date" name="end_date" id="endDate" 
                                       class="form-control @error('end_date') is-invalid @enderror"
                                       value="{{ old('end_date') }}" 
                                       {{ ($staffId || $isEmployee) && count($leaveTypes) > 0 ? 'required' : 'disabled' }}
                                       min="{{ now()->toDateString() }}">
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted" id="daysCount"></small>
                            </div>
                        </div>

                        <!-- 🔹 السبب -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">{{ __('hr.Reason') }}</label>
                                <textarea name="reason" class="form-control @error('reason') is-invalid @enderror" 
                                          rows="3" placeholder="{{ __('hr.OptionalReason') }}"
                                          {{ ($staffId || $isEmployee) && count($leaveTypes) > 0 ? '' : 'disabled' }}>{{ old('reason') }}</textarea>
                                @error('reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 🔹 أزرار التحكم -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('HR.manager.leave-request.index', ['locale' => app()->getLocale()]) }}" 
                               class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> {{ __('hr.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn" 
                                    {{ ($staffId || $isEmployee) && count($leaveTypes) > 0 ? '' : 'disabled' }}>
                                <i class="fas fa-save me-1"></i> {{ __('hr.CreateRequest') }}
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
    const staffSelect = document.getElementById('staffSelect');
    const yearSelect = document.getElementById('yearSelect');
    const leaveTypeSection = document.getElementById('leaveTypeSection');
    const leaveTypeSelect = document.getElementById('leaveTypeSelect');
    const leaveTypeHelp = document.getElementById('leaveTypeHelp');
    const balanceSummary = document.getElementById('balanceSummary');
    const remainingDaysEl = document.getElementById('remainingDays');
    const attachmentSection = document.getElementById('attachmentSection');
    const attachmentInput = document.getElementById('attachmentInput');
    const attachmentList = document.getElementById('attachmentList');
    const unpaidWarning = document.getElementById('unpaidWarning');
    const deductionAmountEl = document.getElementById('deductionAmount');
    const dateSection = document.getElementById('dateSection');
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');
    const daysCount = document.getElementById('daysCount');
    const submitBtn = document.getElementById('submitBtn');
    const reasonField = document.querySelector('textarea[name="reason"]');
    
    // 🔹 التحقق مما إذا كان المستخدم موظفًا عاديًا (لا يملك صلاحيات مراجعة أو موافقة)
    const isEmployeeOnly = {{ $isEmployee ? 'true' : 'false' }};

    // 🔹 دالة جلب أنواع الإجازات عبر AJAX
    async function fetchLeaveTypes(staffId, year) {
        if (!staffId) return;
        
        leaveTypeSelect.innerHTML = '<option value="">{{ __("hr.Loading") }}...</option>';
        leaveTypeSelect.disabled = true;
        
        try {
            const response = await fetch(
                `{{ route('HR.manager.leave-request.get-leave-types') }}?staff_id=${staffId}&year=${year}`,
                { 
                    headers: { 
                        'Accept': 'application/json', 
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? ''
                    }
                }
            );
            const data = await response.json();
            
            if (data.success) {
                populateLeaveTypes(data.leave_types);
            } else {
                console.error('Error:', data.error);
                leaveTypeSelect.innerHTML = '<option value="">{{ __("hr.ErrorLoadingLeaveTypes") }}</option>';
            }
        } catch (error) {
            console.error('Fetch error:', error);
            leaveTypeSelect.innerHTML = '<option value="">{{ __("hr.ConnectionError") }}</option>';
        } finally {
            leaveTypeSelect.disabled = false;
        }
    }

    // 🔹 تعبئة Dropdown بأنواع الإجازات
    function populateLeaveTypes(leaveTypes) {
        leaveTypeSelect.innerHTML = '<option value="">{{ __("hr.SelectLeaveType") }}</option>';
        
        if (leaveTypes.length === 0) {
            leaveTypeSelect.innerHTML += `<option value="" disabled>${"{{ __('hr.NoLeaveTypesAssigned') }}"}`;
            leaveTypeHelp.textContent = "{{ __('hr.NoLeaveTypesForStaff') }}";
            toggleDateSection(false);
            return;
        }

        leaveTypes.forEach(type => {
            const option = document.createElement('option');
            option.value = type.id;
            option.dataset.remaining = type.remaining;
            option.dataset.requiresAttachment = parseInt(type.requires_attachment) || 0;
            option.dataset.isPaid = parseInt(type.is_paid) || 1;
            option.dataset.deductionPerDay = parseFloat(type.deduction_per_day) || 0;
            
            let text = `${type.name_ar} (${type.name_en}) - {{ __('hr.Remaining') }}: ${type.remaining} {{ __('hr.Days') }}`;
            if (parseInt(type.is_paid) === 0) {
                text += ' ⚠️ {{ __("hr.Unpaid") }}';
            }
            option.textContent = text;
            
            leaveTypeSelect.appendChild(option);
        });

        leaveTypeHelp.textContent = "{{ __('hr.SelectLeaveTypeFromList') }}";
    }

    // 🔹 إظهار/إخفاء أقسام التواريخ والأزرار + تفعيل/تعطيل الحقول
    function toggleDateSection(show) {
        const display = show ? '' : 'none';
        dateSection.style.display = display;
        
        if (show) {
            startDate.disabled = false;
            startDate.required = true;
            endDate.disabled = false;
            endDate.required = true;
            reasonField.disabled = false;
            submitBtn.disabled = false;
        } else {
            startDate.disabled = true;
            startDate.required = false;
            endDate.disabled = true;
            endDate.required = false;
            reasonField.disabled = true;
            submitBtn.disabled = true;
            startDate.value = '';
            endDate.value = '';
            daysCount.textContent = '';
        }
    }

    // 🔹 تحديث الواجهة عند اختيار نوع الإجازة
    leaveTypeSelect?.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        
        if (!this.value) {
            balanceSummary.style.display = 'none';
            attachmentSection.style.display = 'none';
            unpaidWarning.style.display = 'none';
            toggleDateSection(false);
            return;
        }
        
        const remaining = parseInt(selected.dataset.remaining) || 0;
        const requiresAttachment = parseInt(selected.dataset.requiresAttachment) === 1;
        const isPaid = parseInt(selected.dataset.isPaid) === 1;
        const deductionPerDay = parseFloat(selected.dataset.deductionPerDay) || 0;
        
        if (remaining > 0) {
            remainingDaysEl.textContent = remaining;
            balanceSummary.style.display = 'block';
        } else {
            balanceSummary.style.display = 'none';
        }
        
        if (requiresAttachment) {
            attachmentSection.style.display = '';
            attachmentInput.required = true;
            attachmentInput.disabled = false;
        } else {
            attachmentSection.style.display = 'none';
            attachmentInput.required = false;
            attachmentInput.disabled = true;
            attachmentInput.value = '';
            attachmentList.innerHTML = '';
        }
        
        if (!isPaid && deductionPerDay > 0) {
            unpaidWarning.style.display = 'block';
            updateDeductionAmount(deductionPerDay);
        } else {
            unpaidWarning.style.display = 'none';
            deductionAmountEl.textContent = '0';
        }
        
        toggleDateSection(true);
    });

    // 🔹 حساب مبلغ الخصم
    function updateDeductionAmount(deductionPerDay) {
        if (!startDate.value || !endDate.value) {
            deductionAmountEl.textContent = '0';
            return;
        }
        
        const start = new Date(startDate.value);
        const end = new Date(endDate.value);
        const days = Math.round((end - start) / (1000 * 60 * 60 * 24)) + 1;
        const total = days * deductionPerDay;
        
        deductionAmountEl.textContent = total.toFixed(2);
    }

    // 🔹 حساب عدد الأيام عند تغيير التواريخ
    function calculateDays() {
        if (!startDate.value || !endDate.value) {
            daysCount.textContent = '';
            return;
        }
        
        const start = new Date(startDate.value);
        const end = new Date(endDate.value);
        const days = Math.round((end - start) / (1000 * 60 * 60 * 24)) + 1;
        
        daysCount.textContent = `(${days} {{ __('hr.Days') }})`;
        
        const selected = leaveTypeSelect.options[leaveTypeSelect.selectedIndex];
        const remaining = parseInt(selected?.dataset.remaining) || 0;
        
        if (remaining > 0 && days > remaining) {
            daysCount.classList.add('text-danger');
            daysCount.innerHTML += ` ⚠️ {{ __('hr.ExceedsBalance') }}`;
            submitBtn.disabled = true;
        } else {
            daysCount.classList.remove('text-danger');
            submitBtn.disabled = false;
        }
        
        const isPaid = parseInt(selected?.dataset.isPaid) === 1;
        const deductionPerDay = parseFloat(selected?.dataset.deductionPerDay) || 0;
        
        if (!isPaid && deductionPerDay > 0) {
            updateDeductionAmount(deductionPerDay);
        }
    }

    startDate?.addEventListener('change', calculateDays);
    endDate?.addEventListener('change', calculateDays);

    // 🔹 عرض أسماء الملفات المختارة
    attachmentInput?.addEventListener('change', function() {
        attachmentList.innerHTML = '';
        if (this.files.length > 0) {
            const list = document.createElement('ul');
            list.className = 'list-unstyled mb-0 small';
            Array.from(this.files).forEach(file => {
                const li = document.createElement('li');
                li.textContent = `📄 ${file.name} (${(file.size/1024).toFixed(1)} KB)`;
                list.appendChild(li);
            });
            attachmentList.appendChild(list);
        }
    });

    // 🔹 عند تغيير الموظف: جلب أنواع الإجازات الجديدة (لمديري الأقسام والـ HR فقط)
    if (staffSelect && !isEmployeeOnly) {
        staffSelect.addEventListener('change', function() {
            const staffId = this.value;
            const year = yearSelect?.value || new Date().getFullYear();
            
            if (staffId) {
                leaveTypeSection.style.display = '';
                leaveTypeSelect.disabled = false;
                leaveTypeSelect.innerHTML = '<option value="">{{ __("hr.Loading") }}...</option>';
                fetchLeaveTypes(staffId, year);
            } else {
                leaveTypeSection.style.display = 'none';
                leaveTypeSelect.disabled = true;
                leaveTypeSelect.innerHTML = '<option value="">{{ __("hr.SelectLeaveType") }}</option>';
                toggleDateSection(false);
                balanceSummary.style.display = 'none';
                attachmentSection.style.display = 'none';
                unpaidWarning.style.display = 'none';
            }
        });
    }

    // 🔹 عند تغيير السنة: إعادة جلب الأنواع
    if (yearSelect && !isEmployeeOnly) {
        yearSelect?.addEventListener('change', function() {
            const staffId = staffSelect?.value;
            const year = this.value;
            if (staffId) {
                fetchLeaveTypes(staffId, year);
            }
        });
    }

    // 🔹 منع إرسال الفورم إذا كانت المرفقات مطلوبة وغير مرفوعة
    document.getElementById('leaveRequestForm')?.addEventListener('submit', function(e) {
        const selected = leaveTypeSelect.options[leaveTypeSelect.selectedIndex];
        const requiresAttachment = parseInt(selected?.dataset.requiresAttachment) === 1;
        
        if (requiresAttachment && (!attachmentInput.files || attachmentInput.files.length === 0)) {
            e.preventDefault();
            alert('{{ __("hr.AttachmentsRequired") }}');
            attachmentInput.focus();
            return false;
        }
    });

    // 🔹 تهيئة أولية: إذا كان الموظف مختاراً أو كان المستخدم موظفًا عاديًا
    @if($staffId || $isEmployee)
        @if(count($leaveTypes ?? []) > 0)
            if (leaveTypeSelect.options.length > 1) {
                leaveTypeSelect.dispatchEvent(new Event('change'));
            }
        @endif
    @endif
});
</script>
@endpush