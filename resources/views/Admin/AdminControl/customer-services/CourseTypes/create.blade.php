@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('CourseType.index') }}">{{ __('Admin.CourseTypes') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.AddCourseType') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-layer-group me-2"></i>
                        {{ __('Admin.AddCourseType') }}
                    </h5>
                    <a href="{{ route('CourseType.index') }}" class="btn btn-light btn-sm">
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

                    <form action="{{ route('CourseType.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- 🔤 الأسماء -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text"
                                        class="form-control @error('name_en') is-invalid @enderror"
                                        id="name_en"
                                        name="name_en"
                                        value="{{ old('name_en') }}"
                                        placeholder=" " required>
                                    <label for="name_en">{{ __('Admin.name_en') }} <span class="text-danger">*</span></label>
                                    @error('name_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text"
                                        class="form-control @error('name_ar') is-invalid @enderror"
                                        id="name_ar"
                                        name="name_ar"
                                        value="{{ old('name_ar') }}"
                                        placeholder=" " dir="rtl" required>
                                    <label for="name_ar">{{ __('Admin.name_ar') }} <span class="text-danger">*</span></label>
                                    @error('name_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- 📝 الوصف -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea
                                        class="form-control @error('description_en') is-invalid @enderror"
                                        id="description_en"
                                        name="description_en"
                                        placeholder=" "
                                        style="height: 120px;">{{ old('description_en') }}</textarea>
                                    <label for="description_en">{{ __('Admin.description_en') }}</label>
                                    @error('description_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea
                                        class="form-control @error('description_ar') is-invalid @enderror"
                                        id="description_ar"
                                        name="description_ar"
                                        placeholder=" "
                                        dir="rtl"
                                        style="height: 120px;">{{ old('description_ar') }}</textarea>
                                    <label for="description_ar">{{ __('Admin.description_ar') }}</label>
                                    @error('description_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- 🖼️ الصورة -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <i class="fas fa-image me-1"></i> {{ __('Admin.CourseImage') }}
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <input type="file" 
                                        class="form-control @error('image') is-invalid @enderror" 
                                        id="imageInput"
                                        name="image" 
                                        accept="image/jpeg,image/png,image/jpg,image/webp">
                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('Admin.Allowed: jpeg, png, jpg, webp. Max size: 2MB') }}
                                    </small>
                                </div>

                                <!-- ✅ معاينة الصورة -->
                                <div class="text-center">
                                    <img id="imagePreview" 
                                         src="#" 
                                         alt="Preview" 
                                         class="img-fluid rounded border d-none"
                                         style="max-height: 200px; max-width: 300px; object-fit: cover;">
                                </div>
                            </div>
                        </div>

                        <!-- ⚙️ إعدادات متقدمة -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="text"
                                        class="form-control @error('slug') is-invalid @enderror"
                                        id="slug"
                                        name="slug"
                                        value="{{ old('slug') }}"
                                        placeholder=" ">
                                    <label for="slug">{{ __('Admin.slug') }} <span class="text-danger">*</span></label>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating">
                                    <select class="form-select @error('is_active') is-invalid @enderror"
                                        id="is_active"
                                        name="is_active" required>
                                        <option value="" disabled>{{ __('اختر الحالة') }}</option>
                                        <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>
                                            {{ __('Admin.Active') }}
                                        </option>
                                        <option value="0" {{ old('is_active', 1) == 0 ? 'selected' : '' }}>
                                            {{ __('Admin.Inactive') }}
                                        </option>
                                    </select>
                                    <label for="is_active">{{ __('Admin.status') }} <span class="text-danger">*</span></label>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="number"
                                        class="form-control @error('order') is-invalid @enderror"
                                        id="order"
                                        name="order"
                                        value="{{ old('order', 0) }}"
                                        min="0"
                                        placeholder=" ">
                                    <label for="order">{{ __('Admin.order') }} <span class="text-danger">*</span></label>
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- 🎯 زر الإرسال -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('CourseType.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-1"></i> {{ __('Admin.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="fas fa-plus me-1"></i> {{ __('Admin.Add') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
 
@endsection