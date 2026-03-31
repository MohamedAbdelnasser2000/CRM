@extends('layouts.SystemAdmin')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show') }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.EditInstructor') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Admin.EditInstructor') }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('instructors.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> {{ __('Admin.BackToList') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('instructors.update', $instructor->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Name -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Name') }} (EN)</label>
                                    <input type="text"
                                           class="form-control @error('name') is-invalid @enderror"
                                           name="name"
                                           value="{{ old('name', $instructor->name) }}"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Name') }} (AR)</label>
                                    <input type="text"
                                           class="form-control"
                                           name="name_ar"
                                           value="{{ old('name_ar', $instructor->name_ar ?? '') }}"
                                           dir="rtl">
                                </div>
                            </div>

                            <!-- Contact Info -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Email') }}</label>
                                    <input type="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           name="email"
                                           value="{{ old('email', $instructor->email) }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Phone') }}</label>
                                    <input type="text"
                                           class="form-control"
                                           name="phone"
                                           value="{{ old('phone', $instructor->phone) }}">
                                </div>
                            </div>

                            <!-- Avatar -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('Admin.Avatar') }}</label>

                                @if($instructor->avatar)
                                    <div class="mb-2 text-center">
                                        <img src="{{ asset('storage/' . $instructor->avatar) }}"
                                             alt="{{ $instructor->name }}"
                                             class="img-thumbnail rounded-circle"
                                             style="width: 120px; height: 120px; object-fit: cover;">
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="delete_avatar" id="delete_avatar" value="1">
                                        <label class="form-check-label" for="delete_avatar">
                                            {{ __('Admin.Delete current avatar') }}
                                        </label>
                                    </div>
                                @endif

                                <input type="file"
                                       class="form-control @error('avatar') is-invalid @enderror"
                                       name="avatar"
                                       accept="image/jpeg,image/png,image/jpg,image/webp">
                                @error('avatar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    {{ __('Admin.Allowed: jpeg, png, jpg, webp. Max size: 2MB') }}
                                </small>
                                <div class="mt-2 text-center">
                                    <img id="avatarPreview" src="#" alt="{{ __('Admin.New preview') }}" class="img-thumbnail d-none rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                                </div>
                            </div>

                            <!-- Bio -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Bio') }} (EN)</label>
                                    <textarea class="form-control @error('bio_en') is-invalid @enderror"
                                              name="bio_en"
                                              rows="3">{{ old('bio_en', $instructor->bio_en) }}</textarea>
                                    @error('bio_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Bio') }} (AR)</label>
                                    <textarea class="form-control @error('bio_ar') is-invalid @enderror"
                                              name="bio_ar"
                                              rows="3"
                                              dir="rtl">{{ old('bio_ar', $instructor->bio_ar) }}</textarea>
                                    @error('bio_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Rates -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.HourlyRate') }} ({{ __('Admin.EGP') }})</label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           class="form-control @error('hourly_rate') is-invalid @enderror"
                                           name="hourly_rate"
                                           value="{{ old('hourly_rate', $instructor->hourly_rate) }}">
                                    @error('hourly_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.SessionRate') }} ({{ __('Admin.EGP') }})</label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           class="form-control @error('session_rate') is-invalid @enderror"
                                           name="session_rate"
                                           value="{{ old('session_rate', $instructor->session_rate) }}">
                                    @error('session_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Bank & Status -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.BankAccount') }}</label>
                                    <input type="text"
                                           class="form-control"
                                           name="bank_account"
                                           value="{{ old('bank_account', $instructor->bank_account) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Status') }}</label>
                                    <select name="is_active" class="form-control @error('is_active') is-invalid @enderror" required>
                                        <option value="1" {{ (old('is_active', $instructor->is_active) == 1) ? 'selected' : '' }}>{{ __('Admin.Active') }}</option>
                                        <option value="0" {{ (old('is_active', $instructor->is_active) == 0) ? 'selected' : '' }}>{{ __('Admin.Inactive') }}</option>
                                    </select>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('instructors.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('Admin.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> {{ __('Admin.Update') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
@endsection