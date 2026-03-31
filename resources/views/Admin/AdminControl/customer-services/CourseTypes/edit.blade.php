 
@extends('layouts.Dashboard')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.EditCourseType') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Admin.EditCourseType') }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('CourseType.index') }}" class="btn btn-secondary btn-sm">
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

                        <form action="{{ route('CourseType.update', $courseType->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- English Name -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.name_en') }}</label>
                                        <input type="text"
                                               class="form-control @error('name_en') is-invalid @enderror"
                                               name="name_en"
                                               value="{{ old('name_en', $courseType->name_en) }}"
                                               placeholder="{{ __('Admin.name_en') }}"
                                               required>
                                        @error('name_en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Arabic Name -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.name_ar') }}</label>
                                        <input type="text"
                                               class="form-control @error('name_ar') is-invalid @enderror"
                                               name="name_ar"
                                               value="{{ old('name_ar', $courseType->name_ar) }}"
                                               placeholder="{{ __('Admin.name_ar') }}"
                                               dir="rtl"
                                               required>
                                        @error('name_ar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <!-- 🖼️ حقل رفع الصورة -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('Admin.CourseImage') }}</label>
                                <input type="file" 
                                    class="form-control @error('image') is-invalid @enderror" 
                                    name="image" 
                                    accept="image/jpeg,image/png,image/jpg,image/webp">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    {{ __('Admin.Allowed: jpeg, png, jpg, webp. Max size: 2MB') }}
                                </small>

                                <!-- ✅ معاينة الصورة بعد اختيارها -->
                                <div class="mt-2">
                                    <img id="imagePreview" src="#" alt="Image Preview" class="img-thumbnail d-none" style="max-height: 150px; max-width: 200px;">
                                </div>
                            </div>
                            <div class="row">
                                <!-- English Description -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.description_en') }}</label>
                                        <textarea
                                            class="form-control @error('description_en') is-invalid @enderror"
                                            name="description_en"
                                            placeholder="{{ __('Admin.description_en') }}"
                                            rows="3">{{ old('description_en', $courseType->description_en) }}</textarea>
                                        @error('description_en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Arabic Description -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.description_ar') }}</label>
                                        <textarea
                                            class="form-control @error('description_ar') is-invalid @enderror"
                                            name="description_ar"
                                            placeholder="{{ __('Admin.description_ar') }}"
                                            dir="rtl"
                                            rows="3">{{ old('description_ar', $courseType->description_ar) }}</textarea>
                                        @error('description_ar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Slug -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.slug') }}</label>
                                        <input type="text"
                                               class="form-control @error('slug') is-invalid @enderror"
                                               name="slug"
                                               value="{{ old('slug', $courseType->slug) }}"
                                               placeholder="{{ __('Admin.slug') }}"
                                               required>
                                        @error('slug')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Admin.status') }}</label>
                                        <select class="form-select @error('is_active') is-invalid @enderror"
                                                name="is_active" required>
                                            <option value="1" {{ (old('is_active', $courseType->is_active) == 1) ? 'selected' : '' }}>
                                                {{ __('Admin.Active') }}
                                            </option>
                                            <option value="0" {{ (old('is_active', $courseType->is_active) == 0) ? 'selected' : '' }}>
                                                {{ __('Admin.Inactive') }}
                                            </option>
                                        </select>
                                        @error('is_active')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Order -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('Admin.order') }}</label>
                                <input type="number"
                                       class="form-control @error('order') is-invalid @enderror"
                                       name="order"
                                       value="{{ old('order', $courseType->order) }}"
                                       min="0"
                                       placeholder="{{ __('Admin.order') }}"
                                       required>
                                @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Form Actions -->
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('CourseType.index') }}" class="btn btn-secondary">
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
@endsection