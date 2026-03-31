@extends('layouts.SystemAdmin')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', Auth::guard('admin')->user()->uuid) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.EditProfile') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-user-cog me-2"></i>{{ __('Admin.EditProfile') }}: {{ $admin->name }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.profile.show', $admin->uuid) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> {{ __('Admin.BackToProfile') }}
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('update-your-profile', $admin->uuid) }}"
                              enctype="multipart/form-data"
                              onsubmit="return confirm('{{ __('Admin.ConfirmUpdateProfile') }}')">
                            @csrf
                            @method('PUT')

                            <!-- المعلومات الأساسية -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Full Name') }}</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                               name="name" value="{{ old('name', $admin->name) }}" required>
                                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Phone') }}</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                               name="phone" value="{{ old('phone', $admin->phone) }}" required>
                                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Email') }}</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                               name="email" value="{{ old('email', $admin->email) }}" required>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.Gender') }}</label>
                                        <select name="gender" class="form-control @error('gender') is-invalid @enderror" required>
                                            <option value="male" {{ old('gender', $admin->gender) == 'male' ? 'selected' : '' }}>
                                                {{ __('Admin.Male') }}
                                            </option>
                                            <option value="female" {{ old('gender', $admin->gender) == 'female' ? 'selected' : '' }}>
                                                {{ __('Admin.Female') }}
                                            </option>
                                        </select>
                                        @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- الصورة الشخصية -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('Admin.Avatar') }}</label>
                                <input type="file"
                                       class="form-control @error('avatar') is-invalid @enderror"
                                       name="avatar"
                                       accept="image/jpeg,image/png,image/jpg,image/webp">
                                @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="form-text text-muted">
                                    {{ __('Admin.Allowed: jpeg, png, jpg, webp. Max size: 2MB') }}
                                </small>

                                <!-- معاينة الصورة الحالية -->
                                <div class="mt-2 d-flex flex-wrap align-items-start gap-3">
                                    @if($admin->avatar)
                                        <div>
                                            <label class="form-label d-block">{{ __('Admin.Current Avatar') }}</label>
                                            <img src="{{ asset('storage/' . $admin->avatar) }}"
                                                 alt="{{ $admin->name }}"
                                                 class="img-thumbnail rounded-circle"
                                                 style="width: 80px; height: 80px; object-fit: cover;">
                                        </div>
                                    @endif

                                    <div>
                                        <label class="form-label d-block">{{ __('Admin.New Preview') }}</label>
                                        <img id="avatarPreview" src="#" alt="{{ __('Admin.New Avatar Preview') }}"
                                             class="img-thumbnail rounded-circle d-none"
                                             style="width: 80px; height: 80px; object-fit: cover;">
                                    </div>
                                </div>
                            </div>

                            <!-- تغيير كلمة المرور (اختياري) -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-key me-2"></i>{{ __('Admin.ChangePassword') }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-3">
                                        {{ __('Admin.Leave blank to keep current password') }}
                                    </p>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __('Admin.Current Password') }}</label>
                                                <input type="password" class="form-control"
                                                       name="current_password"
                                                       placeholder="{{ __('Admin.Enter current password') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __('Admin.New Password') }}</label>
                                                <input type="password" class="form-control"
                                                       name="new_password"
                                                       placeholder="{{ __('Admin.Enter new password') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __('Admin.Confirm New Password') }}</label>
                                                <input type="password" class="form-control"
                                                       name="new_password_confirmation"
                                                       placeholder="{{ __('Admin.Confirm new password') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- أزرار الحفظ والإلغاء -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('admin.profile.show', $admin->uuid) }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> {{ __('Admin.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-1"></i> {{ __('Admin.SaveChanges') }}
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
document.addEventListener('DOMContentLoaded', function () {
    const avatarInput = document.querySelector('input[name="avatar"]');
    const avatarPreview = document.getElementById('avatarPreview');

    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    avatarPreview.src = event.target.result;
                    avatarPreview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                avatarPreview.classList.add('d-none');
            }
        });
    }
});
</script>
@endpush