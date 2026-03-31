@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.dashboard') }}">{{ __('Accounting Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.scholarships.programs.index') }}">{{ __('Scholarship Programs') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Edit Program') }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="fas fa-edit me-1"></i> {{ __('Edit Scholarship Program') }}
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

                <form action="{{ route('accounting.scholarships.programs.update', $program->id) }}" method="POST" id="programForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Basic Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <i class="fas fa-info-circle me-1"></i> {{ __('Basic Information') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Program Name (Arabic)') }}</label>
                                    <input type="text" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror" 
                                           value="{{ old('name_ar', $program->name_ar) }}" required placeholder="{{ __('Enter program name in Arabic') }}">
                                    @error('name_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Program Name (English)') }}</label>
                                    <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror" 
                                           value="{{ old('name_en', $program->name_en) }}" required placeholder="{{ __('Enter program name in English') }}">
                                    @error('name_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label required">{{ __('Program Code') }}</label>
                                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" 
                                           value="{{ old('code', $program->code) }}" required placeholder="{{ __('e.g., AES-2024') }}">
                                    <small class="text-muted">{{ __('Unique identifier for this program') }}</small>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Max Discount Percent') }}</label>
                                    <div class="input-group">
                                        <input type="number" name="max_discount_percent" 
                                               class="form-control @error('max_discount_percent') is-invalid @enderror" 
                                               value="{{ old('max_discount_percent', $program->max_discount_percent) }}" 
                                               min="0" max="100" step="0.01" required>
                                        <span class="input-group-text">%</span>
                                    </div>
                                    <small class="text-muted">{{ __('Maximum discount that can be granted') }}</small>
                                    @error('max_discount_percent')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Description (Arabic)') }}</label>
                                    <textarea name="description_ar" class="form-control @error('description_ar') is-invalid @enderror" 
                                              rows="3" placeholder="{{ __('Enter description in Arabic') }}">{{ old('description_ar', $program->description_ar) }}</textarea>
                                    @error('description_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Description (English)') }}</label>
                                    <textarea name="description_en" class="form-control @error('description_en') is-invalid @enderror" 
                                              rows="3" placeholder="{{ __('Enter description in English') }}">{{ old('description_en', $program->description_en) }}</textarea>
                                    @error('description_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Program Requirements -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <i class="fas fa-clipboard-check me-1"></i> {{ __('Program Requirements') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="requires_documents" id="requires_documents" 
                                               value="1" {{ old('requires_documents', $program->requires_documents) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="requires_documents">
                                            <i class="fas fa-file-alt me-1"></i>{{ __('Requires Documents') }}
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-1">{{ __('Applicants must submit supporting documents') }}</small>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="requires_interview" id="requires_interview" 
                                               value="1" {{ old('requires_interview', $program->requires_interview) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="requires_interview">
                                            <i class="fas fa-user-clock me-1"></i>{{ __('Requires Interview') }}
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-1">{{ __('Applicants must attend an interview') }}</small>
                                </div>
                            </div>
                            
                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle me-1"></i>
                                {{ __('These requirements will be shown to applicants during the application process.') }}
                            </div>
                        </div>
                    </div>
                    
                    <!-- Eligibility Criteria -->
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-dark">
                            <i class="fas fa-list-check me-1"></i> {{ __('Eligibility Criteria') }}
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">{{ __('Criteria Type') }}</label>
                                <select id="criteriaType" class="form-select">
                                    <option value="">{{ __('-- Select Criteria --') }}</option>
                                    <option value="min_gpa">{{ __('Minimum GPA') }}</option>
                                    <option value="max_age">{{ __('Maximum Age') }}</option>
                                    <option value="max_monthly_income">{{ __('Maximum Monthly Income') }}</option>
                                    <option value="min_family_members">{{ __('Minimum Family Members') }}</option>
                                    <option value="custom">{{ __('Custom Criteria') }}</option>
                                </select>
                            </div>
                            
                            <div id="criteriaInput" class="mb-3" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" id="criteriaKey" class="form-control" placeholder="{{ __('Criteria Key') }}" readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" id="criteriaValue" class="form-control" placeholder="{{ __('Value') }}" step="0.01">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-primary w-100" id="addCriteria">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">{{ __('Added Criteria') }}</label>
                                <div id="criteriaList" class="list-group">
                                    {{-- ✅ تم الإصلاح: فك JSON قبل الـ foreach --}}
                                    @php
                                        $criteria = old('eligibility_criteria', $program->eligibility_criteria);
                                        if (is_string($criteria)) {
                                            $criteria = json_decode($criteria, true) ?? [];
                                        }
                                        $criteria = $criteria ?? [];
                                    @endphp
                                    
                                    @forelse($criteria as $key => $value)
                                        @php
                                            $labels = [
                                                'min_gpa' => ['ar' => 'الحد الأدنى للمعدل', 'en' => 'Minimum GPA'],
                                                'max_age' => ['ar' => 'الحد الأقصى للعمر', 'en' => 'Maximum Age'],
                                                'max_monthly_income' => ['ar' => 'الحد الأقصى للدخل الشهري', 'en' => 'Maximum Monthly Income'],
                                                'min_family_members' => ['ar' => 'الحد الأدنى لأفراد الأسرة', 'en' => 'Minimum Family Members'],
                                            ];
                                            $label = $labels[$key][app()->getLocale()] ?? $key;
                                            $unit = '';
                                            if (str_contains($key, 'gpa')) $unit = '%';
                                            elseif (str_contains($key, 'income')) $unit = ' EGP';
                                            elseif (str_contains($key, 'age')) $unit = ' ' . __('years');
                                            elseif (str_contains($key, 'members')) $unit = ' ' . __('members');
                                        @endphp
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <span>
                                                <strong>{{ $label }}:</strong> {{ $value }}{{ $unit }}
                                            </span>
                                            <button type="button" class="btn btn-sm btn-danger remove-criteria" data-key="{{ $key }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    @empty
                                        <div class="text-muted text-center py-3">{{ __('No criteria added yet') }}</div>
                                    @endforelse
                                </div>
                            </div>
                            
                            <input type="hidden" name="eligibility_criteria" id="eligibility_criteria" 
                                   value="{{ is_array($criteria) ? json_encode($criteria) : '{}' }}">
                            
                            <div class="alert alert-light mt-3">
                                <i class="fas fa-lightbulb me-1"></i>
                                {{ __('Eligibility criteria will be used to automatically filter eligible applicants.') }}
                            </div>
                        </div>
                    </div>
                    
                    <!-- Program Status -->
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white">
                            <i class="fas fa-toggle-on me-1"></i> {{ __('Program Status') }}
                        </div>
                        <div class="card-body">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                                       value="1" {{ old('is_active', $program->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    <strong>{{ __('Active Program') }}</strong>
                                </label>
                            </div>
                            <small class="text-muted d-block mt-2">
                                {{ __('Inactive programs won\'t appear in application forms but can be reactivated later.') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('accounting.scholarships.programs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save me-1"></i> <span id="submitText">{{ __('Update Program') }}</span>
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
    
    // ===== Eligibility Criteria Builder =====
    const criteriaTypeSelect = document.getElementById('criteriaType');
    const criteriaInput = document.getElementById('criteriaInput');
    const criteriaKey = document.getElementById('criteriaKey');
    const criteriaValue = document.getElementById('criteriaValue');
    const addCriteriaBtn = document.getElementById('addCriteria');
    const criteriaList = document.getElementById('criteriaList');
    const eligibilityCriteriaInput = document.getElementById('eligibility_criteria');
    
    // ✅ فك JSON من الـ hidden input
    let criteria = {};
    try {
        const storedValue = eligibilityCriteriaInput?.value || '{}';
        criteria = typeof storedValue === 'string' ? JSON.parse(storedValue) : storedValue;
    } catch (e) {
        criteria = {};
    }
    
    // Show/hide criteria input based on selection
    if (criteriaTypeSelect) {
        criteriaTypeSelect.addEventListener('change', function() {
            if (this.value) {
                criteriaInput.style.display = 'block';
                
                if (this.value === 'custom') {
                    criteriaKey.readOnly = false;
                    criteriaKey.placeholder = '{{ __("Enter criteria key") }}';
                    criteriaKey.value = '';
                } else {
                    criteriaKey.readOnly = true;
                    criteriaKey.value = this.value;
                }
                
                criteriaValue.value = '';
                criteriaValue.focus();
            } else {
                criteriaInput.style.display = 'none';
            }
        });
    }
    
    // Add criteria
    if (addCriteriaBtn) {
        addCriteriaBtn.addEventListener('click', function() {
            const key = criteriaKey.value.trim();
            const value = criteriaValue.value.trim();
            
            if (!key || !value) {
                showToast('{{ __("Please enter both key and value") }}', 'error');
                return;
            }
            
            criteria[key] = value;
            updateCriteriaList();
            
            // Reset inputs
            criteriaTypeSelect.value = '';
            criteriaInput.style.display = 'none';
            criteriaKey.value = '';
            criteriaValue.value = '';
        });
    }
    
    // Remove criteria
    if (criteriaList) {
        criteriaList.addEventListener('click', function(e) {
            if (e.target.closest('.remove-criteria')) {
                const key = e.target.closest('.remove-criteria').dataset.key;
                delete criteria[key];
                updateCriteriaList();
            }
        });
    }
    
    // Update criteria list display and hidden input
    function updateCriteriaList() {
        eligibilityCriteriaInput.value = JSON.stringify(criteria);
        
        criteriaList.innerHTML = '';
        
        if (Object.keys(criteria).length === 0) {
            criteriaList.innerHTML = '<div class="text-muted text-center py-3">{{ __("No criteria added yet") }}</div>';
            return;
        }
        
        Object.entries(criteria).forEach(([key, value]) => {
            const labels = {
                'min_gpa': '{{ __("Minimum GPA") }}',
                'max_age': '{{ __("Maximum Age") }}',
                'max_monthly_income': '{{ __("Maximum Monthly Income") }}',
                'min_family_members': '{{ __("Minimum Family Members") }}',
            };
            
            const label = labels[key] || key;
            const unit = key.includes('gpa') ? '%' : (key.includes('income') ? ' EGP' : '');
            
            const item = document.createElement('div');
            item.className = 'list-group-item d-flex justify-content-between align-items-center';
            item.innerHTML = `
                <span>
                    <strong>${label}:</strong> ${value}${unit}
                </span>
                <button type="button" class="btn btn-sm btn-danger remove-criteria" data-key="${key}">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            criteriaList.appendChild(item);
        });
    }
    
    // Initialize criteria list on load
    updateCriteriaList();
    
    // ===== Form Submit with Loading State =====
    const form = document.getElementById('programForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const spinner = document.getElementById('spinner');
    
    if (form && submitBtn) {
        form.addEventListener('submit', function() {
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