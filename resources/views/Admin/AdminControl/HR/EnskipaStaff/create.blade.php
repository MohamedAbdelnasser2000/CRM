@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.staff.index', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.StaffManagement') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.AddNewStaffMember') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-user-plus me-1"></i> {{ __('hr.AddNewStaffMember') }}
                    </h4>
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

                    <form action="{{ route('HR.manager.staff.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- ==================== القسم الأول: البيانات الشخصية ==================== -->
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-user me-2"></i> {{ __('hr.PersonalInformation') }}</h5>
                            </div>
                            <div class="card-body">
                                <!-- الاسم الأول والأخير -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.FirstName') }} *</label>
                                        <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                                               value="{{ old('first_name') }}" required>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.LastName') }} *</label>
                                        <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                                               value="{{ old('last_name') }}" required>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- البريد الإلكتروني -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.Email') }} *</label>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                               value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.NotificationEmail') }}</label>
                                        <input type="email" name="emailnotifi" class="form-control @error('emailnotifi') is-invalid @enderror"
                                               value="{{ old('emailnotifi') }}"
                                               placeholder="{{ __('hr.OptionalLeaveBlankToUseMainEmail') }}">
                                        @error('emailnotifi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- الهاتف والنوع -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.Phone') }}</label>
                                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.Gender') }} *</label>
                                        <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                            <option value="">{{ __('hr.SelectGender') }}</option>
                                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>
                                                {{ __('hr.Male') }}
                                            </option>
                                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>
                                                {{ __('hr.Female') }}
                                            </option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- المسمى الوظيفي والصورة -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.Position') }}</label>
                                        <input type="text" name="position" class="form-control" value="{{ old('position') }}"
                                               placeholder="{{ __('hr.EnterPositionTitle') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.Avatar') }}</label>
                                        <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror"
                                               accept="image/jpeg,image/png,image/jpg,image/gif">
                                        @error('avatar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            {{ __('hr.AvatarHelpText') }}
                                        </small>
                                    </div>
                                </div>

                                <!-- التوظيف والقسم -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.EmploymentType') }} *</label>
                                        <select name="employment_type" class="form-select @error('employment_type') is-invalid @enderror" required>
                                            <option value="">{{ __('hr.SelectEmploymentType') }}</option>
                                            <option value="full_time" {{ old('employment_type') == 'full_time' ? 'selected' : '' }}>
                                                {{ __('hr.FullTime') }}
                                            </option>
                                            <option value="part_time" {{ old('employment_type') == 'part_time' ? 'selected' : '' }}>
                                                {{ __('hr.PartTime') }}
                                            </option>
                                            <option value="contractor" {{ old('employment_type') == 'contractor' ? 'selected' : '' }}>
                                                {{ __('hr.Contractor') }}
                                            </option>
                                        </select>
                                        @error('employment_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.Department') }}</label>
                                        <select name="department_id" class="form-select">
                                            <option value="">{{ __('hr.NoDepartment') }}</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                                    {{ $dept->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- تاريخ التعيين -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.HireDate') }} *</label>
                                        <input type="date" name="hire_date" class="form-control @error('hire_date') is-invalid @enderror"
                                               value="{{ old('hire_date', date('Y-m-d')) }}" required>
                                        @error('hire_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ==================== القسم الثاني: هيكل الراتب (منفصل) ==================== -->
                        <div class="card mb-4 border-primary">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-money-bill-wave me-2"></i> {{ __('hr.SalaryStructure') }}
                                </h5>
                                <small class="text-white-50">{{ __('hr.SalaryStructureHelp') }}</small>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info py-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    {{ __('hr.SalaryStoredSeparately') }}
                                </div>
                                
                                <!-- الراتب الأساسي وفترة الدفع -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.BasicSalary') }} (EGP) *</label>
                                        <input type="number" step="0.01" name="salary_structure[basic_salary]"
                                               class="form-control @error('salary_structure.basic_salary') is-invalid @enderror"
                                               value="{{ old('salary_structure.basic_salary', 0) }}" min="0">
                                        @error('salary_structure.basic_salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.PaymentFrequency') }} *</label>
                                        <select name="salary_structure[payment_frequency]" class="form-select @error('salary_structure.payment_frequency') is-invalid @enderror">
                                            <option value="monthly" {{ old('salary_structure.payment_frequency') == 'monthly' ? 'selected' : '' }}>
                                                {{ __('hr.Monthly') }}
                                            </option>
                                            <option value="weekly" {{ old('salary_structure.payment_frequency') == 'weekly' ? 'selected' : '' }}>
                                                {{ __('hr.Weekly') }}
                                            </option>
                                            <option value="daily" {{ old('salary_structure.payment_frequency') == 'daily' ? 'selected' : '' }}>
                                                {{ __('hr.Daily') }}
                                            </option>
                                            <option value="hourly" {{ old('salary_structure.payment_frequency') == 'hourly' ? 'selected' : '' }}>
                                                {{ __('hr.Hourly') }}
                                            </option>
                                        </select>
                                        @error('salary_structure.payment_frequency')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- البدلات -->
                                <h6 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="fas fa-plus-circle me-1"></i> {{ __('hr.Allowances') }}
                                </h6>
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label">{{ __('hr.HousingAllowance') }}</label>
                                        <input type="number" step="0.01" name="salary_structure[housing_allowance]"
                                               class="form-control" value="{{ old('salary_structure.housing_allowance', 0) }}" min="0">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">{{ __('hr.TransportAllowance') }}</label>
                                        <input type="number" step="0.01" name="salary_structure[transport_allowance]"
                                               class="form-control" value="{{ old('salary_structure.transport_allowance', 0) }}" min="0">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">{{ __('hr.OtherAllowances') }}</label>
                                        <input type="number" step="0.01" name="salary_structure[other_allowances]"
                                               class="form-control" value="{{ old('salary_structure.other_allowances', 0) }}" min="0">
                                    </div>
                                </div>

                                <!-- الخصومات -->
                                <h6 class="text-danger border-bottom pb-2 mb-3">
                                    <i class="fas fa-minus-circle me-1"></i> {{ __('hr.FixedDeductions') }}
                                </h6>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.FixedDeductions') }} (EGP)</label>
                                        <input type="number" step="0.01" name="salary_structure[fixed_deductions]"
                                               class="form-control" value="{{ old('salary_structure.fixed_deductions', 0) }}" min="0">
                                        <small class="form-text text-muted">
                                            {{ __('hr.FixedDeductionsHelp') }}
                                        </small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('hr.ExpectedDaysPerPeriod') }}</label>
                                        <input type="number" name="salary_structure[expected_days_per_period]"
                                               class="form-control" value="{{ old('salary_structure.expected_days_per_period', 30) }}" min="1" max="31">
                                        <small class="form-text text-muted">
                                            {{ __('hr.ExpectedDaysHelp') }}
                                        </small>
                                    </div>
                                </div>

                                <!-- ملاحظات -->
                                <div class="mb-3">
                                    <label class="form-label">{{ __('hr.Notes') }}</label>
                                    <textarea name="salary_structure[notes]" class="form-control" rows="2" 
                                              placeholder="{{ __('hr.SalaryNotesPlaceholder') }}">{{ old('salary_structure.notes') }}</textarea>
                                </div>
                            </div>
                        </div>
                        <!-- ==================== نهاية قسم هيكل الراتب ==================== -->

                        <!-- ==================== القسم الثالث: صلاحية الدخول للنظام ==================== -->
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-key me-2"></i> {{ __('hr.SystemAccess') }}</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="has_system_access" name="has_system_access" value="1" {{ old('has_system_access') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="has_system_access">
                                        {{ __('hr.GrantSystemAccess') }}
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    {{ __('hr.GrantSystemAccessHelp') }}
                                </small>

                                <!-- حقل الدور (يظهر عند التفعيل) -->
                                <div id="role-field" class="mt-3" style="display: {{ old('has_system_access') ? 'block' : 'none' }};">
                                    <label class="form-label">{{ __('hr.Role') }} *</label>
                                    <select name="role_id" class="form-select @error('role_id') is-invalid @enderror">
                                        <option value="">{{ __('hr.SelectRole') }}</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- ==================== أزرار الإجراءات ==================== -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('HR.manager.staff.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> {{ __('hr.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i> {{ __('hr.CreateStaffMember') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('has_system_access').addEventListener('change', function() {
    document.getElementById('role-field').style.display = this.checked ? 'block' : 'none';
});
</script>
@endpush
@endsection