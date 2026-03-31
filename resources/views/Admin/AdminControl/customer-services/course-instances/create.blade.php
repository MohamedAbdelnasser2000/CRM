@extends('layouts.Dashboard')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show') }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.AddCourseInstance') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Admin.AddCourseInstance') }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('course-instances.index') }}" class="btn btn-secondary btn-sm">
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

                        <form action="{{ route('course-instances.store') }}" method="POST">
                            @csrf

                            <!-- Course & Instructor -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Course') }} *</label>
                                    <select name="course_id" class="form-control @error('course_id') is-invalid @enderror" required>
                                        <option value="">{{ __('Admin.SelectCourse') }}</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                                @if(app()->getLocale() === 'ar')
                                                    {{ $course->title_ar }} ({{ $course->title_en }})
                                                @else
                                                    {{ $course->title_en }} ({{ $course->title_ar }})
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('course_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Instructor') }}</label>
                                    <select name="instructor_id" class="form-control">
                                        <option value="">{{ __('Admin.SelectInstructor') }}</option>
                                        @foreach($instructors as $instructor)
                                            <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>
                                                {{ $instructor->first_name }} {{ $instructor->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Room & Mode -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Room') }}</label>
                                    <select name="room_id" class="form-control">
                                        <option value="">{{ __('Admin.SelectRoom') }}</option>
                                        @foreach($rooms as $room)
                                            <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                                {{ $room->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.DeliveryMode') }} *</label>
                                    <select name="delivery_mode" class="form-control @error('delivery_mode') is-invalid @enderror" required>
                                        <option value="online" {{ old('delivery_mode', 'online') == 'online' ? 'selected' : '' }}>
                                            {{ __('Admin.Online') }}
                                        </option>
                                        <option value="offline" {{ old('delivery_mode') == 'offline' ? 'selected' : '' }}>
                                            {{ __('Admin.Offline') }}
                                        </option>
                                        <option value="hybrid" {{ old('delivery_mode') == 'hybrid' ? 'selected' : '' }}>
                                            {{ __('Admin.Hybrid') }}
                                        </option>
                                    </select>
                                    @error('delivery_mode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Dates -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.StartDate') }} *</label>
                                    <input type="date" name="start_date"
                                           class="form-control @error('start_date') is-invalid @enderror"
                                           value="{{ old('start_date') }}"
                                           min="{{ now()->format('Y-m-d') }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.EndDate') }}</label>
                                    <input type="date" name="end_date"
                                           class="form-control"
                                           value="{{ old('end_date') }}"
                                           min="{{ old('start_date') ?? now()->format('Y-m-d') }}">
                                </div>
                            </div>

                            <!-- Capacity -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.MinStudents') }} *</label>
                                    <input type="number" name="min_students"
                                           class="form-control @error('min_students') is-invalid @enderror"
                                           value="{{ old('min_students', 5) }}" min="1" required>
                                    @error('min_students')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.MaxStudents') }} *</label>
                                    <input type="number" name="max_students"
                                           class="form-control @error('max_students') is-invalid @enderror"
                                           value="{{ old('max_students', 30) }}" min="1" required>
                                    @error('max_students')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Pricing -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Price') }} ({{ __('Admin.EGP') }}) *</label>
                                    <input type="number" step="0.01" name="price"
                                           class="form-control @error('price') is-invalid @enderror"
                                           value="{{ old('price', 0) }}" min="0" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.DiscountedPrice') }} ({{ __('Admin.EGP') }})</label>
                                    <input type="number" step="0.01" name="discounted_price"
                                           class="form-control @error('discounted_price') is-invalid @enderror"
                                           value="{{ old('discounted_price') }}" min="0">
                                    @error('discounted_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        {{ __('Admin.IfEmptyNoDiscount') }}
                                    </small>
                                </div>
                            </div>

                            <!-- Status & Featured -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('Admin.Status') }} *</label>
                                    <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="scheduled" {{ old('status', 'scheduled') == 'scheduled' ? 'selected' : '' }}>
                                            {{ __('Admin.Scheduled') }}
                                        </option>
                                        <option value="open" {{ old('status') == 'open' ? 'selected' : '' }}>
                                            {{ __('Admin.Open') }}
                                        </option>
                                        <option value="full" {{ old('status') == 'full' ? 'selected' : '' }}>
                                            {{ __('Admin.Full') }}
                                        </option>
                                        <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>
                                            {{ __('Admin.InProgress') }}
                                        </option>
                                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                                            {{ __('Admin.Completed') }}
                                        </option>
                                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                                            {{ __('Admin.Cancelled') }}
                                        </option>
                                        <option value="on_hold" {{ old('status') == 'on_hold' ? 'selected' : '' }}>
                                            {{ __('Admin.OnHold') }}
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 pt-4">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_featured">
                                            {{ __('Admin.Featured') }}
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                                        <label class="form-check-label" for="is_active">
                                            {{ __('Admin.Active') }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('course-instances.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('Admin.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> {{ __('Admin.AddInstance') }}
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