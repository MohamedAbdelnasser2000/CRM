@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('hr.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.Admins.index') }}">{{ __('hr.ManagersAndTeamLeads') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.EditManager') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('hr.EditManager') }}: {{ $admin->name }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.Admins.index') }}" class="btn btn-secondary btn-sm">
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

                        <form action="{{ route('HR.manager.Admins.update', $admin->uuid) }}" method="POST" enctype="multipart/form-data" id="adminForm">
                            @csrf
                            @method('PUT')

                            <!-- الاسم الكامل -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.FullName') }} *</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $admin->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- البريد الإلكتروني للتسجيل والتنبيهات -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.LoginEmail') }} *</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $admin->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('hr.EmailUsedForSystemLogin') }}
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.NotificationEmail') }} *</label>
                                    <input type="email" name="emailnotifi" class="form-control @error('emailnotifi') is-invalid @enderror"
                                           value="{{ old('emailnotifi', $admin->emailnotifi ?? $admin->email) }}" required>
                                    @error('emailnotifi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('hr.EmailUsedForNotifications') }}
                                    </small>
                                </div>
                            </div>

                            <!-- الهاتف -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.Phone') }} *</label>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $admin->phone) }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- الجنس -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.Gender') }} *</label>
                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                        <option value="">{{ __('hr.SelectGender') }}</option>
                                        <option value="male" {{ old('gender', $admin->gender) == 'male' ? 'selected' : '' }}>
                                            {{ __('hr.Male') }}
                                        </option>
                                        <option value="female" {{ old('gender', $admin->gender) == 'female' ? 'selected' : '' }}>
                                            {{ __('hr.Female') }}
                                        </option>
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- نوع الحساب (Admin/Staff) -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.AccountType') }} *</label>
                                    <select name="position" class="form-select @error('position') is-invalid @enderror" required>
                                        <option value="">{{ __('hr.SelectAccountType') }}</option>
                                        <option value="admin" {{ old('position', $admin->position) == 'admin' ? 'selected' : '' }}>
                                            {{ __('hr.Admin') }}
                                        </option>
                                        <option value="staff" {{ old('position', $admin->position) == 'staff' ? 'selected' : '' }}>
                                            {{ __('hr.Staff') }}
                                        </option>
                                    </select>
                                    @error('position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('hr.AccountTypeDescription') }}
                                    </small>
                                </div>
                            </div>

                            <!-- كلمة المرور (اختياري) -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.NewPassword') }} ({{ __('hr.Optional') }})</label>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('hr.PasswordRequirements') }}
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.ConfirmNewPassword') }}</label>
                                    <input type="password" name="password_confirmation" class="form-control">
                                </div>
                            </div>

                            <!-- الصورة الشخصية -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('hr.Avatar') }} ({{ __('hr.Optional') }})</label>
                                    <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror"
                                           accept="image/*">
                                    @error('avatar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    @if($admin->avatar)
                                        <img src="{{ asset('storage/' . $admin->avatar) }}" alt="{{ $admin->name }}"
                                             class="img-thumbnail rounded" width="120" height="120" style="object-fit: cover;">
                                    @else
                                        <p class="text-muted">{{ __('hr.NoAvatar') }}</p>
                                    @endif
                                </div>
                            </div>

                            <!-- حالة الحساب -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                               value="1" {{ old('is_active', $admin->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            {{ __('hr.ActiveAccount') }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- الأدوار -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('hr.AssignRoles') }} *</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        @php
                                            $currentRoleIds = $admin->roles->pluck('id')->toArray();
                                        @endphp
                                        @forelse($roles as $role)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="roles[]" 
                                                       value="{{ $role->id }}"
                                                       id="role_{{ $role->id }}"
                                                       {{ in_array($role->id, old('roles', $currentRoleIds)) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="role_{{ $role->id }}">
                                                    {{ $role->name }}
                                                </label>
                                            </div>
                                        @empty
                                            <div class="alert alert-warning">
                                                {{ __('hr.NoManagerRolesAvailable') }}
                                            </div>
                                        @endforelse
                                    </div>
                                    @error('roles')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('hr.AssignAtLeastOneRole') }}
                                    </small>
                                </div>
                            </div>

                            <!-- الإجراءات -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('HR.manager.Admins.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('hr.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-warning" id="submitBtn">
                                    <i class="fas fa-save"></i> {{ __('hr.UpdateManager') }}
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

@push('styles')
<style>
.form-check-inline {
    margin-right: 1rem;
}
.img-thumbnail {
    object-fit: cover;
}
.alert-warning {
    padding: 0.5rem 1rem;
    margin-bottom: 1rem;
}
</style>
@endpush

@push('scripts')
<script>
// تحسين تجربة المستخدم
document.getElementById('adminForm').addEventListener('submit', function() {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> {{ __('hr.Updating...') }}';
});

// مزامنة بريد التنبيهات مع بريد التسجيل إذا كان فارغًا
document.querySelector('input[name="email"]').addEventListener('change', function() {
    const notificationEmail = document.querySelector('input[name="emailnotifi"]');
    if (!notificationEmail.value) {
        notificationEmail.value = this.value;
    }
});
</script>
@endpush