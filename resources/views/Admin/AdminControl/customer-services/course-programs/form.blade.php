@extends('layouts.SystemAdmin')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show') }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.AddRoom') }}</li>
@endsection

@section('content')
<div class="banner">
    <div class="container d-flex align-items-center">
        <h2 class="mb-0">{{ $pageTitle ?? ($stage->id ? __('Edit Stage') : __('Add New Stage')) }}</h2>
        <div class="nav-buttons">
            <a href="{{ route('admin.program-stages.index') }}" class="btn btn-outline-light">
                <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i> {{ __('Back') }}
            </a>
        </div>
    </div>
</div>

<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <form id="stage-form" action="{{ $stage->id ? route('admin.api.program-stages.update', $stage) : route('admin.api.program-stages.store') }}" method="POST">
                @if($stage->id)
                    @method('PUT')
                @endif

                <input type="hidden" name="id" value="{{ $stage->id }}">

                <!-- ✅ حقل الكورس -->
                <div class="mb-3">
                    <label class="form-label">{{ __('Course') }} <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-select" required>
                        <option value="">{{ __('Select Course') }}</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id', $stage->course_id) == $course->id ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? $course->title_ar : $course->title_en }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- ✅ العناوين الثنائية -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Title (Arabic)') }} <span class="text-danger">*</span></label>
                            <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', $stage->title_ar) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Title (English)') }} <span class="text-danger">*</span></label>
                            <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $stage->title_en) }}" required>
                        </div>
                    </div>
                </div>

                <!-- ✅ الوصف الثنائي -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Description (Arabic)') }}</label>
                            <textarea name="description_ar" class="form-control" rows="3">{{ old('description_ar', $stage->description_ar) }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Description (English)') }}</label>
                            <textarea name="description_en" class="form-control" rows="3">{{ old('description_en', $stage->description_en) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- ✅ الترتيب والحالة -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Order') }}</label>
                            <input type="number" name="order" class="form-control" value="{{ old('order', $stage->order ?? 1) }}" min="1">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Status') }}</label>
                            <select name="is_active" class="form-select">
                                <option value="1" {{ (old('is_active', $stage->is_active ?? true) ? 'selected' : '') }}>{{ __('Active') }}</option>
                                <option value="0" {{ (!old('is_active', $stage->is_active ?? true) ? 'selected' : '') }}>{{ __('Inactive') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ $stage->id ? __('Update') : __('Save') }}
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#stage-form').on('submit', function(e) {
        e.preventDefault();
        let url = $(this).attr('action');
        let method = $(this).find('input[name="_method"]').val() || 'POST';

        $.ajax({
            url: url,
            type: method,
            data: $(this).serialize(),
            success: function(res) {
                Swal.fire('{{ __('Success!') }}', '{{ __('Saved successfully.') }}', 'success')
                    .then(() => window.location.href = "{{ route('admin.program-stages.index') }}");
            },
            error: function(xhr) {
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    let msg = '';
                    for (let field in errors) msg += errors[field][0] + '\n';
                    Swal.fire('{{ __('Error!') }}', msg, 'error');
                }
            }
        });
    });
});
</script>
@endpush
@endsection