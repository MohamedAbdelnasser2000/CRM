@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('course-instances.index') }}">{{ __('Admin.CourseInstances') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.EditCourseInstance') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        {{ __('Admin.EditCourseInstance') }}
                    </h5>
                    <a href="{{ route('course-instances.index') }}" class="btn btn-light btn-sm">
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

                    <form action="{{ route('course-instances.update', $instance->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- 📚 الدورة والمُدرّس -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-graduation-cap text-primary me-2"></i>
                                <h6 class="mb-0">{{ __('Admin.Course & Instructor') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                                                <option value="">{{ __('Admin.SelectCourse') }}</option>
                                                @foreach($courses as $course)
                                                    <option value="{{ $course->id }}" {{ (old('course_id', $instance->course_id) == $course->id) ? 'selected' : '' }}>
                                                        {{ $course->title_en }} ({{ $course->title_ar }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="course_id">{{ __('Admin.Course') }} <span class="text-danger">*</span></label>
                                            @error('course_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select name="instructor_id" class="form-select">
                                                <option value="">{{ __('Admin.SelectInstructor') }}</option>
                                                @foreach($instructors as $instructor)
                                                    <option value="{{ $instructor->id }}" {{ (old('instructor_id', $instance->instructor_id) == $instructor->id) ? 'selected' : '' }}>
                                                        {{ $instructor->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="instructor_id">{{ __('Admin.Instructor') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 📍 القاعة وطريقة التوصيل -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-door-open text-info me-2"></i>
                                <h6 class="mb-0">{{ __('Admin.Room & Mode') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select name="room_id" class="form-select">
                                                <option value="">{{ __('Admin.SelectRoom') }}</option>
                                                @foreach($rooms as $room)
                                                    <option value="{{ $room->id }}" {{ (old('room_id', $instance->room_id) == $room->id) ? 'selected' : '' }}>
                                                        {{ $room->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="room_id">{{ __('Admin.Room') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select name="delivery_mode" class="form-select @error('delivery_mode') is-invalid @enderror" required>
                                                <option value="online" {{ (old('delivery_mode', $instance->delivery_mode) == 'online') ? 'selected' : '' }}>
                                                    {{ __('Admin.Online') }}
                                                </option>
                                                <option value="offline" {{ (old('delivery_mode', $instance->delivery_mode) == 'offline') ? 'selected' : '' }}>
                                                    {{ __('Admin.Offline') }}
                                                </option>
                                                <option value="hybrid" {{ (old('delivery_mode', $instance->delivery_mode) == 'hybrid') ? 'selected' : '' }}>
                                                    {{ __('Admin.Hybrid') }}
                                                </option>
                                            </select>
                                            <label for="delivery_mode">{{ __('Admin.DeliveryMode') }} <span class="text-danger">*</span></label>
                                            @error('delivery_mode')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 📅 المواعيد -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-calendar-alt text-success me-2"></i>
                                <h6 class="mb-0">{{ __('Admin.Dates') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" name="start_date"
                                                   class="form-control @error('start_date') is-invalid @enderror"
                                                   id="start_date"
                                                   value="{{ old('start_date', $instance->start_date->format('Y-m-d')) }}"
                                                   required>
                                            <label for="start_date">{{ __('Admin.StartDate') }} <span class="text-danger">*</span></label>
                                            @error('start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" name="end_date"
                                                   class="form-control"
                                                   id="end_date"
                                                   value="{{ old('end_date', $instance->end_date?->format('Y-m-d')) }}">
                                            <label for="end_date">{{ __('Admin.EndDate') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 👥 السعة -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-users text-warning me-2"></i>
                                <h6 class="mb-0">{{ __('Admin.Capacity') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="number" name="min_students"
                                                   class="form-control @error('min_students') is-invalid @enderror"
                                                   id="min_students"
                                                   value="{{ old('min_students', $instance->min_students) }}"
                                                   min="1" required>
                                            <label for="min_students">{{ __('Admin.MinStudents') }} <span class="text-danger">*</span></label>
                                            @error('min_students')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="number" name="max_students"
                                                   class="form-control @error('max_students') is-invalid @enderror"
                                                   id="max_students"
                                                   value="{{ old('max_students', $instance->max_students) }}"
                                                   min="1" required>
                                            <label for="max_students">{{ __('Admin.MaxStudents') }} <span class="text-danger">*</span></label>
                                            @error('max_students')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 💰 الأسعار -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-hand-holding-usd text-danger me-2"></i>
                                <h6 class="mb-0">{{ __('Admin.Pricing') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="number" step="0.01" name="price"
                                                   class="form-control @error('price') is-invalid @enderror"
                                                   id="price"
                                                   value="{{ old('price', $instance->price) }}"
                                                   min="0" required>
                                            <label for="price">{{ __('Admin.Price') }} ({{ __('EGP') }}) <span class="text-danger">*</span></label>
                                            @error('price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="number" step="0.01" name="discounted_price"
                                                   class="form-control @error('discounted_price') is-invalid @enderror"
                                                   id="discounted_price"
                                                   value="{{ old('discounted_price', $instance->discounted_price) }}"
                                                   min="0">
                                            <label for="discounted_price">{{ __('Admin.DiscountedPrice') }} ({{ __('EGP') }})</label>
                                            @error('discounted_price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 🟢 الحالة والمميز -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex align-items-center">
                                <i class="fas fa-info-circle text-secondary me-2"></i>
                                <h6 class="mb-0">{{ __('Admin.Status & Featured') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                                <option value="scheduled" {{ (old('status', $instance->status) == 'scheduled') ? 'selected' : '' }}>
                                                    {{ __('Admin.Scheduled') }}
                                                </option>
                                                <option value="open" {{ (old('status', $instance->status) == 'open') ? 'selected' : '' }}>
                                                    {{ __('Admin.Open') }}
                                                </option>
                                                <option value="full" {{ (old('status', $instance->status) == 'full') ? 'selected' : '' }}>
                                                    {{ __('Admin.Full') }}
                                                </option>
                                                <option value="in_progress" {{ (old('status', $instance->status) == 'in_progress') ? 'selected' : '' }}>
                                                    {{ __('Admin.InProgress') }}
                                                </option>
                                                <option value="completed" {{ (old('status', $instance->status) == 'completed') ? 'selected' : '' }}>
                                                    {{ __('Admin.Completed') }}
                                                </option>
                                                <option value="cancelled" {{ (old('status', $instance->status) == 'cancelled') ? 'selected' : '' }}>
                                                    {{ __('Admin.Cancelled') }}
                                                </option>
                                                <option value="on_hold" {{ (old('status', $instance->status) == 'on_hold') ? 'selected' : '' }}>
                                                    {{ __('Admin.OnHold') }}
                                                </option>
                                            </select>
                                            <label for="status">{{ __('Admin.Status') }} <span class="text-danger">*</span></label>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 pt-3">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ (old('is_featured', $instance->is_featured)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_featured">
                                                <i class="fas fa-star text-warning me-1"></i> {{ __('Admin.Featured') }}
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ (old('is_active', $instance->is_active)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">
                                                <i class="fas fa-toggle-on text-success me-1"></i> {{ __('Admin.Active') }}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 👥 عدد المسجلين (للقراءة فقط) -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <i class="fas fa-user-graduate text-info me-2"></i>
                                {{ __('Admin.EnrolledStudents') }}
                            </div>
                            <div class="card-body">
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-users"></i>
                                    </span>
                                    <input type="number" class="form-control bg-light" value="{{ $instance->enrolled_count }}" readonly>
                                    <span class="input-group-text">{{ __('Admin.Students') }}</span>
                                </div>
                                <small class="form-text text-muted mt-2">
                                    {{ __('Admin.ThisFieldIsReadOnly') }}
                                </small>
                            </div>
                        </div>

                        <!-- 🎯 زر التحديث -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('course-instances.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-1"></i> {{ __('Admin.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-success px-5">
                                <i class="fas fa-save me-1"></i> {{ __('Admin.UpdateInstance') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection