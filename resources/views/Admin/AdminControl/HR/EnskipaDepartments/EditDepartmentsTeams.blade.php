@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('hr.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.departments-teams.index') }}">{{ __('hr.DepartmentsList') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.EditDepartment') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('hr.EditDepartment') }}: {{ $department->name }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.departments-teams.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> {{ __('hr.BackToList') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ __($error) }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('HR.manager.departments-teams.update', $department->id) }}" method="POST" id="departmentForm">
                            @csrf
                            @method('PUT')

                            <!-- الاسم ثنائي اللغة -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.NameEN') }} *</label>
                                    <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror"
                                           value="{{ old('name_en', $department->name_en) }}" required>
                                    @error('name_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.NameAR') }} *</label>
                                    <input type="text" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror"
                                           value="{{ old('name_ar', $department->name_ar) }}" required dir="rtl">
                                    @error('name_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- الوصف ثنائي اللغة -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.DescriptionEN') }}</label>
                                    <textarea name="description_en" class="form-control" rows="2">{{ old('description_en', $department->description_en) }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.DescriptionAR') }}</label>
                                    <textarea name="description_ar" class="form-control" rows="2" dir="rtl">{{ old('description_ar', $department->description_ar) }}</textarea>
                                </div>
                            </div>

                            <!-- الأهداف (Objectives) -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('hr.Objectives') }}</label>
                                    <div id="objectives-container">
                                        @php
                                            $objectives = old('objectives', $department->objectives ?? []);
                                        @endphp
                                        @if(is_array($objectives) && count($objectives) > 0)
                                            @foreach($objectives as $index => $objective)
                                                <div class="input-group mb-2">
                                                    <input type="text" name="objectives[]" class="form-control" value="{{ $objective }}" placeholder="{{ __('hr.EnterObjective') }}">
                                                    <button type="button" class="btn btn-outline-danger remove-objective">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="input-group mb-2">
                                                <input type="text" name="objectives[]" class="form-control" placeholder="{{ __('hr.EnterObjective') }}">
                                                <button type="button" class="btn btn-outline-danger remove-objective">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-objective">
                                        <i class="fas fa-plus"></i> {{ __('hr.AddObjective') }}
                                    </button>
                                    <small class="form-text text-muted">
                                        {{ __('hr.ObjectivesHelp') }}
                                    </small>
                                </div>
                            </div>

                            <!-- القسم الأب -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('hr.ParentDepartment') }}</label>
                                    <select name="parent_id" class="form-select" id="parent_id">
                                        <option value="">{{ __('hr.MainDepartment') }}</option>
                                        @foreach($parentDepartments as $dept)
                                            <option value="{{ $dept->id }}" {{ old('parent_id', $department->parent_id) == $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">
                                        {{ __('hr.ParentDepartmentHelp') }}
                                    </small>
                                </div>
                            </div>

                            <!-- مدير القسم (يظهر فقط للإدارات الرئيسية) -->
                            <div class="row mb-3" id="head-section">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('hr.DepartmentHead') }}</label>
                                    <select name="head_id" class="form-select">
                                        <option value="">{{ __('hr.SelectHead') }}</option>
                                        @foreach($admins as $admin)
                                            <option value="{{ $admin->uuid }}" {{ old('head_id', $department->head_id) == $admin->uuid ? 'selected' : '' }}>
                                                {{ $admin->name }} ({{ $admin->position ?? __('hr.NoPosition') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- الميزانية -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.BudgetAllocated') }} (EGP) *</label>
                                    <input type="number" step="0.01" name="budget_allocated"
                                           class="form-control @error('budget_allocated') is-invalid @enderror"
                                           value="{{ old('budget_allocated', $department->budget_allocated) }}" min="0" required
                                           id="budget_allocated">
                                    <div id="budget-info" class="form-text text-muted mt-1"></div>
                                    @error('budget_allocated')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.BudgetSpent') }} (EGP)</label>
                                    <input type="number" step="0.01" name="budget_spent"
                                           class="form-control"
                                           value="{{ old('budget_spent', $department->budget_spent) }}" min="0">
                                </div>
                            </div>

                            <!-- تواريخ هامة -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('hr.EstablishedAt') }}</label>
                                    <input type="date" name="established_at" class="form-control" 
                                           value="{{ old('established_at', $department->established_at?->format('Y-m-d')) }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('hr.ReviewCycleStart') }}</label>
                                    <input type="date" name="review_cycle_start" class="form-control" 
                                           value="{{ old('review_cycle_start', $department->review_cycle_start?->format('Y-m-d')) }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('hr.ReviewCycleEnd') }}</label>
                                    <input type="date" name="review_cycle_end" class="form-control" 
                                           value="{{ old('review_cycle_end', $department->review_cycle_end?->format('Y-m-d')) }}">
                                </div>
                            </div>

                            <!-- الإعدادات -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <h5>{{ __('hr.Settings') }}</h5>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $department->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            {{ __('hr.Active') }}
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="is_visible_in_org_chart" id="is_visible_in_org_chart" value="1" {{ old('is_visible_in_org_chart', $department->is_visible_in_org_chart) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_visible_in_org_chart">
                                            {{ __('hr.VisibleInOrgChart') }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- الإجراءات -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('HR.manager.departments-teams.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('hr.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save"></i> {{ __('hr.UpdateDepartment') }}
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
    const parentIdSelect = document.getElementById('parent_id');
    const headSection = document.getElementById('head-section');
    const budgetInput = document.getElementById('budget_allocated');
    const budgetInfo = document.getElementById('budget-info');
    
    // التحقق من حالة القسم الحالي
    const currentParentId = '{{ $department->parent_id }}';
    toggleHeadSection(currentParentId);
    updateBudgetInfo(currentParentId);
    
    // الاستماع لتغيير القسم الأب
    parentIdSelect.addEventListener('change', function() {
        toggleHeadSection(this.value);
        updateBudgetInfo(this.value);
    });
    
    function toggleHeadSection(parentId) {
        if (parentId) {
            // قسم فرعي: إخفاء حقل المدير
            headSection.style.display = 'none';
        } else {
            // قسم رئيسي: إظهار حقل المدير
            headSection.style.display = 'block';
        }
    }
    
    function updateBudgetInfo(parentId) {
        if (parentId) {
            // جلب ميزانية القسم الرئيسي عبر AJAX
            fetch(`/api/departments/${parentId}/budget`)
                .then(response => response.json())
                .then(data => {
                    budgetInfo.innerHTML = `
                        <small class="text-info">
                            ${'{{ __("hr.ParentBudget") }}'}: ${data.budget_allocated} EGP<br>
                            ${'{{ __("hr.CurrentChildrenTotal") }}'}: ${data.children_total} EGP<br>
                            ${'{{ __("hr.AvailableBudget") }}'}: ${data.available} EGP
                        </small>
                    `;
                    budgetInput.max = data.available;
                })
                .catch(error => {
                    console.error('Error fetching parent budget:', error);
                    budgetInfo.innerHTML = '';
                });
        } else {
            budgetInfo.innerHTML = '';
            budgetInput.removeAttribute('max');
        }
    }
    
    // وظائف الأهداف
    document.getElementById('add-objective').addEventListener('click', function() {
        const container = document.getElementById('objectives-container');
        const newInput = document.createElement('div');
        newInput.className = 'input-group mb-2';
        newInput.innerHTML = `
            <input type="text" name="objectives[]" class="form-control" placeholder="{{ __('hr.EnterObjective') }}">
            <button type="button" class="btn btn-outline-danger remove-objective">
                <i class="fas fa-times"></i>
            </button>
        `;
        container.appendChild(newInput);
    });
    
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-objective') || e.target.closest('.remove-objective')) {
            e.target.closest('.input-group').remove();
        }
    });
});
</script>
@endpush