@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('instructors.index') }}">{{ __('Admin.Instructors') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.AddInstructor') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-chalkboard-teacher me-2"></i>
                        {{ __('Admin.AddInstructor') }}
                    </h5>
                    <a href="{{ route('instructors.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> {{ __('Admin.BackToList') }}
                    </a>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <div class="d-flex">
                                <i class="fas fa-exclamation-circle fa-lg me-2 mt-1"></i>
                                <div>
                                    <strong>{{ __('تنبيه!') }}</strong>
                                    <ul class="mb-0 mt-2 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('instructors.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- 🔤 الاسم -->
                        <div class="mb-4">
                            <div class="form-floating">
                                <input type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder=" " required>
                                <label for="name">{{ __('Admin.Name') }} (EN) <span class="text-danger">*</span></label>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 📞 معلومات التواصل -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder=" ">
                                    <label for="email">{{ __('Admin.Email') }}</label>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        id="phone"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        placeholder=" ">
                                    <label for="phone">{{ __('Admin.Phone') }}</label>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- 🖼️ صورة المُدرّس -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <i class="fas fa-user-circle me-1"></i> {{ __('Admin.Avatar') }}
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <input type="file"
                                        class="form-control @error('avatar') is-invalid @enderror"
                                        id="avatarInput"
                                        name="avatar"
                                        accept="image/jpeg,image/png,image/jpg,image/webp">
                                    @error('avatar')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('Admin.Allowed: jpeg, png, jpg, webp. Max size: 2MB') }}
                                    </small>
                                </div>

                                <div class="text-center">
                                    <img id="avatarPreview"
                                         src="#"
                                         alt="{{ __('Admin.Preview') }}"
                                         class="img-fluid rounded-circle border d-none"
                                         style="width: 120px; height: 120px; object-fit: cover;">
                                </div>
                            </div>
                        </div>

                        <!-- 📝 السيرة الذاتية -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea
                                        class="form-control @error('bio_en') is-invalid @enderror"
                                        id="bio_en"
                                        name="bio_en"
                                        placeholder=" "
                                        style="height: 120px;">{{ old('bio_en') }}</textarea>
                                    <label for="bio_en">{{ __('Admin.Bio') }} (EN)</label>
                                    @error('bio_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea
                                        class="form-control @error('bio_ar') is-invalid @enderror"
                                        id="bio_ar"
                                        name="bio_ar"
                                        placeholder=" "
                                        dir="rtl"
                                        style="height: 120px;">{{ old('bio_ar') }}</textarea>
                                    <label for="bio_ar">{{ __('Admin.Bio') }} (AR)</label>
                                    @error('bio_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- 💰 الأسعار -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number"
                                        class="form-control @error('hourly_rate') is-invalid @enderror"
                                        id="hourly_rate"
                                        name="hourly_rate"
                                        value="{{ old('hourly_rate') }}"
                                        step="0.01"
                                        min="0"
                                        placeholder=" ">
                                    <label for="hourly_rate">{{ __('Admin.HourlyRate') }} ({{ __('EGP') }})</label>
                                    @error('hourly_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number"
                                        class="form-control @error('session_rate') is-invalid @enderror"
                                        id="session_rate"
                                        name="session_rate"
                                        value="{{ old('session_rate') }}"
                                        step="0.01"
                                        min="0"
                                        placeholder=" ">
                                    <label for="session_rate">{{ __('Admin.SessionRate') }} ({{ __('EGP') }})</label>
                                    @error('session_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- 🏦 الحساب البنكي والحالة -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text"
                                        class="form-control @error('bank_account') is-invalid @enderror"
                                        id="bank_account"
                                        name="bank_account"
                                        value="{{ old('bank_account') }}"
                                        placeholder=" ">
                                    <label for="bank_account">{{ __('Admin.BankAccount') }}</label>
                                    @error('bank_account')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select @error('is_active') is-invalid @enderror"
                                        id="is_active"
                                        name="is_active" required>
                                        <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>
                                            {{ __('Admin.Active') }}
                                        </option>
                                        <option value="0" {{ old('is_active', 1) == 0 ? 'selected' : '' }}>
                                            {{ __('Admin.Inactive') }}
                                        </option>
                                    </select>
                                    <label for="is_active">{{ __('Admin.Status') }} <span class="text-danger">*</span></label>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- 🎯 زر الإرسال -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('instructors.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-1"></i> {{ __('Admin.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="fas fa-plus me-1"></i> {{ __('Admin.AddInstructor') }}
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
document.addEventListener('DOMContentLoaded', function () {
    const avatarInput = document.getElementById('avatarInput');
    const preview = document.getElementById('avatarPreview');

    if (avatarInput && preview) {
        avatarInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file && file.type.match('image.*')) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    preview.src = ev.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                preview.classList.add('d-none');
            }
        });
    }
});
</script>
@endpush
@endsection