@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('courses.index') }}">{{ __('Admin.Courses') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.EditCourse') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        {{ __('Admin.EditCourse') }}
                    </h5>
                    <a href="{{ route('courses.index') }}" class="btn btn-light btn-sm">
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

                    <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- 🔤 العناوين -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text"
                                        class="form-control @error('title_en') is-invalid @enderror"
                                        id="title_en"
                                        name="title_en"
                                        value="{{ old('title_en', $course->title_en) }}"
                                        placeholder=" " required>
                                    <label for="title_en">{{ __('Admin.Title (EN)') }} <span class="text-danger">*</span></label>
                                    @error('title_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text"
                                        class="form-control @error('title_ar') is-invalid @enderror"
                                        id="title_ar"
                                        name="title_ar"
                                        value="{{ old('title_ar', $course->title_ar) }}"
                                        placeholder=" " dir="rtl" required>
                                    <label for="title_ar">{{ __('Admin.Title (AR)') }} <span class="text-danger">*</span></label>
                                    @error('title_ar')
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
                                        style="height: 120px;">{{ old('description_en', $course->description_en) }}</textarea>
                                    <label for="description_en">{{ __('Admin.Description (EN)') }} <span class="text-danger">*</span></label>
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
                                        style="height: 120px;">{{ old('description_ar', $course->description_ar) }}</textarea>
                                    <label for="description_ar">{{ __('Admin.Description (AR)') }} <span class="text-danger">*</span></label>
                                    @error('description_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- 🖼️ الصورة (حالي + جديد + حذف) -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <i class="fas fa-image me-1"></i> {{ __('Admin.CourseImage') }}
                            </div>
                            <div class="card-body">
                                <!-- الصورة الحالية -->
                                @if($course->image)
                                    <div class="mb-3 text-center">
                                        <label class="form-label d-block mb-2">{{ __('الصورة الحالية') }}</label>
                                        <img src="{{ asset('storage/' . $course->image) }}"
                                             alt="{{ $course->title_ar }}"
                                             class="img-fluid rounded border"
                                             style="max-height: 200px; max-width: 300px; object-fit: cover;">
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="delete_image" id="delete_image" value="1">
                                        <label class="form-check-label" for="delete_image">
                                            <i class="fas fa-trash-alt text-danger me-1"></i>
                                            {{ __('Admin.Delete current image') }}
                                        </label>
                                    </div>
                                @endif

                                <!-- رفع جديد -->
                                <div class="mb-3">
                                    <label for="imageInput" class="form-label">{{ $course->image ? __('رفع صورة جديدة') : __('Admin.UploadImage') }}</label>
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

                                <!-- معاينة الصورة الجديدة -->
                                <div class="text-center">
                                    <img id="imagePreview"
                                         src="#"
                                         alt="New Preview"
                                         class="img-fluid rounded border d-none"
                                         style="max-height: 200px; max-width: 300px; object-fit: cover;">
                                </div>
                            </div>
                        </div>

                        <!-- 📋 نوع الدورة -->
                        <div class="mb-4">
                            <div class="form-floating">
                                <select class="form-control @error('course_type_id') is-invalid @enderror"
                                    id="course_type_id"
                                    name="course_type_id" required>
                                    <option value="" disabled>{{ __('Admin.SelectCourseType') }}</option>
                                    @foreach($courseTypes as $type)
                                        <option value="{{ $type->id }}" {{ (old('course_type_id', $course->course_type_id) == $type->id) ? 'selected' : '' }}>
                                            {{ app()->getLocale() === 'ar' ? $type->name_ar : $type->name_en }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="course_type_id">{{ __('Admin.CourseType') }} <span class="text-danger">*</span></label>
                                @error('course_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 🎯 أهداف، متطلبات، مخرجات -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea
                                        class="form-control"
                                        id="objectives_en"
                                        name="objectives_en"
                                        placeholder=" "
                                        style="height: 100px;">{{ old('objectives_en', $course->objectives_en) }}</textarea>
                                    <label for="objectives_en">{{ __('Admin.Objectives (EN)') }}</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea
                                        class="form-control"
                                        id="objectives_ar"
                                        name="objectives_ar"
                                        placeholder=" "
                                        dir="rtl"
                                        style="height: 100px;">{{ old('objectives_ar', $course->objectives_ar) }}</textarea>
                                    <label for="objectives_ar">{{ __('Admin.Objectives (AR)') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea
                                        class="form-control"
                                        id="requirements_en"
                                        name="requirements_en"
                                        placeholder=" "
                                        style="height: 100px;">{{ old('requirements_en', $course->requirements_en) }}</textarea>
                                    <label for="requirements_en">{{ __('Admin.Requirements (EN)') }}</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea
                                        class="form-control"
                                        id="requirements_ar"
                                        name="requirements_ar"
                                        placeholder=" "
                                        dir="rtl"
                                        style="height: 100px;">{{ old('requirements_ar', $course->requirements_ar) }}</textarea>
                                    <label for="requirements_ar">{{ __('Admin.Requirements (AR)') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea
                                        class="form-control"
                                        id="outcomes_en"
                                        name="outcomes_en"
                                        placeholder=" "
                                        style="height: 100px;">{{ old('outcomes_en', $course->outcomes_en) }}</textarea>
                                    <label for="outcomes_en">{{ __('Admin.Outcomes (EN)') }}</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea
                                        class="form-control"
                                        id="outcomes_ar"
                                        name="outcomes_ar"
                                        placeholder=" "
                                        dir="rtl"
                                        style="height: 100px;">{{ old('outcomes_ar', $course->outcomes_ar) }}</textarea>
                                    <label for="outcomes_ar">{{ __('Admin.Outcomes (AR)') }}</label>
                                </div>
                            </div>
                        </div>

                        <!-- ⚙️ الإعدادات -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text"
                                        class="form-control @error('slug') is-invalid @enderror"
                                        id="slug"
                                        name="slug"
                                        value="{{ old('slug', $course->slug) }}"
                                        placeholder=" ">
                                    <label for="slug">{{ __('Admin.Slug') }} <span class="text-danger">*</span></label>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-floating">
                                    <select class="form-select @error('is_certified') is-invalid @enderror"
                                        id="is_certified"
                                        name="is_certified" required>
                                        <option value="1" {{ (old('is_certified', $course->is_certified) == 1) ? 'selected' : '' }}>
                                            {{ __('Admin.Yes') }}
                                        </option>
                                        <option value="0" {{ (old('is_certified', $course->is_certified) == 0) ? 'selected' : '' }}>
                                            {{ __('Admin.No') }}
                                        </option>
                                    </select>
                                    <label for="is_certified">{{ __('Admin.Certified') }} <span class="text-danger">*</span></label>
                                    @error('is_certified')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-floating">
                                    <select class="form-select @error('is_active') is-invalid @enderror"
                                        id="is_active"
                                        name="is_active" required>
                                        <option value="1" {{ (old('is_active', $course->is_active) == 1) ? 'selected' : '' }}>
                                            {{ __('Admin.Active') }}
                                        </option>
                                        <option value="0" {{ (old('is_active', $course->is_active) == 0) ? 'selected' : '' }}>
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

                        <!-- 🎯 زر التحديث -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-1"></i> {{ __('Admin.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-success px-5">
                                <i class="fas fa-save me-1"></i> {{ __('Admin.Update') }}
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
    const imageInput = document.getElementById('imageInput');
    const preview = document.getElementById('imagePreview');

    if (imageInput && preview) {
        imageInput.addEventListener('change', function (e) {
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