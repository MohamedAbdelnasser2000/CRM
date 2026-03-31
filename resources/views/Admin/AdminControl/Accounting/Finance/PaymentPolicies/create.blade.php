@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.dashboard') }}">{{ __('Accounting Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.finance.payment-policies.index') }}">{{ __('Payment Policies') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Create New Policy') }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="fas fa-plus-circle me-1"></i> {{ __('Create New Payment Policy') }}
                </h4>
            </div>
            
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <h5><i class="fas fa-exclamation-triangle me-1"></i> {{ __('Validation Errors') }}</h5>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('accounting.finance.payment-policies.store') }}" method="POST" id="policyForm">
                    @csrf
                    
                    <!-- Basic Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <i class="fas fa-info-circle me-1"></i> {{ __('Basic Information') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Policy Name (Arabic)') }}</label>
                                    <input type="text" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror" 
                                           value="{{ old('name_ar') }}" required placeholder="{{ __('Enter name in Arabic') }}">
                                    @error('name_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Policy Name (English)') }}</label>
                                    <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror" 
                                           value="{{ old('name_en') }}" required placeholder="{{ __('Enter name in English') }}">
                                    @error('name_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Description (Arabic)') }}</label>
                                    <textarea name="description_ar" class="form-control @error('description_ar') is-invalid @enderror" 
                                              rows="3" placeholder="{{ __('Enter description in Arabic') }}">{{ old('description_ar') }}</textarea>
                                    @error('description_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Description (English)') }}</label>
                                    <textarea name="description_en" class="form-control @error('description_en') is-invalid @enderror" 
                                              rows="3" placeholder="{{ __('Enter description in English') }}">{{ old('description_en') }}</textarea>
                                    @error('description_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Policy Type Selection -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <i class="fas fa-list-alt me-1"></i> {{ __('Policy Type') }}
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label required">{{ __('Select Policy Type') }}</label>
                                <select name="policy_type" id="policy_type" class="form-select @error('policy_type') is-invalid @enderror" required>
                                    <option value="">{{ __('-- Select Type --') }}</option>
                                    <option value="full_payment" {{ old('policy_type') == 'full_payment' ? 'selected' : '' }}>
                                        {{ __('Full Payment - One-time payment') }}
                                    </option>
                                    <option value="installment_plan" {{ old('policy_type') == 'installment_plan' ? 'selected' : '' }}>
                                        {{ __('Installment Plan - Multiple payments over time') }}
                                    </option>
                                    <option value="scholarship" {{ old('policy_type') == 'scholarship' ? 'selected' : '' }}>
                                        {{ __('Scholarship - Discount program') }}
                                    </option>
                                </select>
                                @error('policy_type')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-1"></i>
                                {{ __('The policy type determines which additional settings will be available.') }}
                            </div>
                        </div>
                    </div>
                    
                    <!-- Full Payment Settings (Conditional) -->
                    <div class="card mb-4 conditional-section" id="section_full_payment" style="display: none;">
                        <div class="card-header bg-primary text-white">
                            <i class="fas fa-credit-card me-1"></i> {{ __('Full Payment Settings') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Initial Payment Percent') }}</label>
                                    <div class="input-group">
                                        <input type="number" name="initial_payment_percent" 
                                               id="initial_payment_percent_full"
                                               class="form-control @error('initial_payment_percent') is-invalid @enderror" 
                                               value="{{ old('initial_payment_percent', 100) }}" 
                                               min="0" max="100" step="0.01">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    <small class="text-muted">{{ __('Percentage to be paid upfront (usually 100%)') }}</small>
                                    @error('initial_payment_percent')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Installment Plan Settings (Conditional) -->
                    <div class="card mb-4 conditional-section" id="section_installment_plan" style="display: none;">
                        <div class="card-header bg-warning text-dark">
                            <i class="fas fa-calendar-alt me-1"></i> {{ __('Installment Plan Settings') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Number of Installments') }} <span class="text-danger">*</span></label>
                                    <input type="number" name="number_of_installments" 
                                           id="number_of_installments"
                                           class="form-control @error('number_of_installments') is-invalid @enderror" 
                                           value="{{ old('number_of_installments') }}" 
                                           min="1" max="24" placeholder="{{ __('e.g., 3, 6, 12') }}">
                                    <small class="text-muted">{{ __('Maximum 24 installments allowed') }}</small>
                                    @error('number_of_installments')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Initial Payment Percent (Optional)') }}</label>
                                    <div class="input-group">
                                        <input type="number" name="initial_payment_percent_installment" 
                                               id="initial_payment_percent_installment"
                                               class="form-control @error('initial_payment_percent') is-invalid @enderror" 
                                               value="{{ old('initial_payment_percent_installment', old('initial_payment_percent')) }}" 
                                               min="0" max="100" step="0.01">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    <small class="text-muted">{{ __('Percentage for the first installment') }}</small>
                                    @error('initial_payment_percent')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Scholarship Settings (Conditional) -->
                    <div class="card mb-4 conditional-section" id="section_scholarship" style="display: none;">
                        <div class="card-header bg-info text-white">
                            <i class="fas fa-graduation-cap me-1"></i> {{ __('Scholarship Settings') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Discount Percent') }} <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="scholarship_percent" 
                                            id="scholarship_percent"
                                            class="form-control @error('scholarship_percent') is-invalid @enderror" 
                                            value="{{ old('scholarship_percent') }}" 
                                            min="0" max="100" step="0.01"
                                            onchange="validateScholarshipPercent()">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    <small class="text-muted">{{ __('Percentage of discount to apply') }}</small>
                                    
                                    <!-- ✅ عرض الحد الأقصى المسموح به -->
                                    <div class="alert alert-info mt-2" id="maxDiscountAlert" style="display: none;">
                                        <i class="fas fa-info-circle me-1"></i>
                                        <strong>{{ __('Maximum Allowed:') }}</strong> 
                                        <span id="maxDiscountValue">0</span>%
                                    </div>
                                    
                                    <!-- ✅ رسالة الخطأ -->
                                    <div class="alert alert-danger mt-2" id="scholarshipPercentError" style="display: none;">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        <strong>{{ __('Error:') }}</strong> 
                                        <span id="scholarshipPercentErrorMessage"></span>
                                    </div>
                                    
                                    @error('scholarship_percent')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Scholarship Program (Optional)') }}</label>
                                    <select name="scholarship_program_id" 
                                            id="scholarship_program_id"
                                            class="form-select @error('scholarship_program_id') is-invalid @enderror"
                                            onchange="updateMaxDiscountPercent()">
                                        <option value="">{{ __('-- Select Program --') }}</option>
                                        @foreach($scholarshipPrograms ?? [] as $program)
                                            <option value="{{ $program->id }}" 
                                                    data-max-discount="{{ $program->max_discount_percent }}"
                                                    {{ old('scholarship_program_id') == $program->id ? 'selected' : '' }}>
                                                {{ $program->name ?? $program->name_en }}
                                                ({{ $program->max_discount_percent }}% {{ __('Max Discount') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">{{ __('Link to a specific scholarship program') }}</small>
                                    @error('scholarship_program_id')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                                        
                    <!-- Policy Status -->
                    <!-- داخل قسم Policy Status في ملف الـ View -->
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white">
                            <i class="fas fa-toggle-on me-1"></i> {{ __('Policy Status') }}
                        </div>
                        <div class="card-body">
                            <!-- خانة التفعيل الحالية (لا تقم بحذفها) -->
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                    value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    <strong>{{ __('Active Policy') }}</strong>
                                </label>
                            </div>

                            <!-- ✅ الإضافة الجديدة فقط -->
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_default" id="is_default"
                                    value="1" {{ old('is_default') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_default">
                                    <strong>{{ __('Set as Default Policy') }}</strong>
                                </label>
                            </div>
                            <small class="text-muted d-block mt-2">
                                {{ __('If enabled, this policy will be selected by default in enrollment forms.') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('accounting.finance.payment-policies.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save me-1"></i> <span id="submitText">{{ __('Create Policy') }}</span>
                            <span id="spinner" class="spinner-border spinner-border-sm ms-2" role="status" style="display:none;"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ===== Conditional Sections Logic =====
    const policyTypeSelect = document.getElementById('policy_type');
    const conditionalSections = {
        'full_payment': document.getElementById('section_full_payment'),
        'installment_plan': document.getElementById('section_installment_plan'),
        'scholarship': document.getElementById('section_scholarship')
    };
    
    // تعريف الحقول لكل نوع سياسة
    const policyFields = {
        'full_payment': {
            required: [],
            optional: ['initial_payment_percent'],
            defaults: { initial_payment_percent: 100 }
        },
        'installment_plan': {
            required: ['number_of_installments'],
            optional: ['initial_payment_percent_installment'],
            defaults: { initial_payment_percent_installment: null }
        },
        'scholarship': {
            required: ['scholarship_percent'],
            optional: ['scholarship_program_id'],
            defaults: { scholarship_percent: null }
        }
    };
    
    // دالة لإخفاء الأقسام وتعطيل حقولها (disabled يمنع إرسالها مع الـ Form)
    function hideAllSections() {
        Object.entries(conditionalSections).forEach(([type, section]) => {
            if (section) {
                section.style.display = 'none';
                
                // تعطيل جميع الحقول في القسم المخفي عشان متتبعتش مع الـ Form
                section.querySelectorAll('input, select, textarea').forEach(input => {
                    input.disabled = true;
                    input.removeAttribute('required');
                });
            }
        });
    }
    
    // دالة لإظهار القسم المطلوب وتفعيل حقوله
    function showSection(type) {
        hideAllSections(); // أولاً نخفي ونعطل الكل
        
        if (type && conditionalSections[type] && policyFields[type]) {
            conditionalSections[type].style.display = 'block';
            const config = policyFields[type];
            
            // تفعيل الحقول المطلوبة
            config.required.forEach(fieldName => {
                const input = conditionalSections[type].querySelector(`[name="${fieldName}"]`);
                if (input) {
                    input.disabled = false;
                    input.setAttribute('required', 'required');
                }
            });
            
            // تفعيل الحقول الاختيارية
            config.optional.forEach(fieldName => {
                const input = conditionalSections[type].querySelector(`[name="${fieldName}"]`);
                if (input) {
                    input.disabled = false;
                    input.removeAttribute('required');
                    // تعيين القيمة الافتراضية لو فارغة
                    if (config.defaults[fieldName] !== null && !input.value) {
                        input.value = config.defaults[fieldName];
                    }
                }
            });
        }
    }
    
    // مستمع للتغيير في نوع السياسة
    if (policyTypeSelect) {
        policyTypeSelect.addEventListener('change', function() {
            showSection(this.value);
        });
        
        // تهيئة عند التحميل
        showSection(policyTypeSelect.value);
    }
    
    // ===== Form Submit with Loading State =====
    const form = document.getElementById('policyForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const spinner = document.getElementById('spinner');
    
    if (form && submitBtn) {
        form.addEventListener('submit', function() {
            // قبل الإرسال: نضمن إن الحقول المخفية معطلة ومتتبعتش
            hideAllSections();
            if (policyTypeSelect?.value && conditionalSections[policyTypeSelect.value]) {
                showSection(policyTypeSelect.value);
            }
            
            // تفعيل loading state
            submitBtn.disabled = true;
            submitText.textContent = '{{ __("Saving...") }}';
            spinner.style.display = 'inline-block';
        });
    }
    
    // ===== Toast Notifications =====
    @if($errors->any())
        showToast('{{ __("Please fix the errors above") }}', 'error');
        const firstError = document.querySelector('.is-invalid, .text-danger');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    @endif
    
    @if(session('error'))
        showToast('{{ session('error') }}', 'error');
    @endif
    
    @if(session('success'))
        showToast('{{ session('success') }}', 'success');
    @endif
    // ✅ تخزين الحد الأقصى المسموح به
    let maxDiscountPercent = 100;

    // ✅ تحديث الحد الأقصى عند اختيار برنامج منحة
    function updateMaxDiscountPercent() {
        const programSelect = document.getElementById('scholarship_program_id');
        const selectedOption = programSelect.options[programSelect.selectedIndex];
        const maxDiscountAlert = document.getElementById('maxDiscountAlert');
        const maxDiscountValue = document.getElementById('maxDiscountValue');
        
        if (programSelect.value) {
            maxDiscountPercent = parseFloat(selectedOption.dataset.maxDiscount) || 100;
            maxDiscountValue.textContent = maxDiscountPercent;
            maxDiscountAlert.style.display = 'block';
            
            // إعادة التحقق من القيمة الحالية
            validateScholarshipPercent();
        } else {
            maxDiscountPercent = 100;
            maxDiscountAlert.style.display = 'none';
        }
    }

    // ✅ التحقق من أن نسبة الخصم لا تتجاوز الحد الأقصى
    function validateScholarshipPercent() {
        const scholarshipPercent = parseFloat(document.getElementById('scholarship_percent').value) || 0;
        const errorDiv = document.getElementById('scholarshipPercentError');
        const errorMessage = document.getElementById('scholarshipPercentErrorMessage');
        const input = document.getElementById('scholarship_percent');
        
        if (scholarshipPercent > maxDiscountPercent) {
            errorDiv.style.display = 'block';
            errorMessage.textContent = `{{ __('Discount percent cannot exceed') }} ${maxDiscountPercent}% ({{ __('maximum allowed for this program') }})`;
            input.classList.add('is-invalid');
            input.setCustomValidity(`Discount percent cannot exceed ${maxDiscountPercent}%`);
            return false;
        } else {
            errorDiv.style.display = 'none';
            input.classList.remove('is-invalid');
            input.setCustomValidity('');
            return true;
        }
    }

    // ✅ منع إرسال الفورم لو النسبة أكبر من المسموح
    document.getElementById('policyForm')?.addEventListener('submit', function(e) {
        const policyType = document.getElementById('policy_type')?.value;
        
        if (policyType === 'scholarship') {
            if (!validateScholarshipPercent()) {
                e.preventDefault();
                showToast('{{ __("Discount percent cannot exceed the maximum allowed for this program.") }}', 'error');
                return false;
            }
        }
    });

    // ✅ Trigger on page load
    document.addEventListener('DOMContentLoaded', function() {
        const programSelect = document.getElementById('scholarship_program_id');
        if (programSelect?.value) {
            updateMaxDiscountPercent();
        }
    });
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-bg-${type === 'error' ? 'danger' : 'success'} border-0 position-fixed top-0 end-0 m-3`;
        toast.style.zIndex = '9999';
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'check-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        document.body.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast, { delay: 5000 });
        bsToast.show();
        toast.addEventListener('hidden.bs.toast', () => toast.remove());
    }
});
</script>
@endpush