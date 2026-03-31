@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('HR.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.attendance-policies.index', ['locale' => app()->getLocale()]) }}">
            {{ __('HR.AttendancePolicies') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.EditAttendancePolicy') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-edit me-1"></i> {{ __('HR.EditAttendancePolicy') }}
                    </h4>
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
                    {{-- ✅ Correct parameter name + proper method spoofing --}}
                    <form action="{{ route('HR.manager.attendance-policies.update', [
                            'attendancePolicy' => $attendancePolicy,  // ✅ camelCase + model instance
                            'locale' => app()->getLocale()
                        ]) }}" 
                        method="POST"
                        enctype="multipart/form-data">
                        
                        @csrf
                        @method('PUT')

                        <!-- اسم السياسة -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">{{ __('HR.PolicyName') }} *</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $attendancePolicy->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- ساعات العمل -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('HR.WorkStartTime') }} *</label>
                                <input type="time" name="work_start_time" class="form-control @error('work_start_time') is-invalid @enderror"
                                       value="{{ old('work_start_time', \Carbon\Carbon::parse($attendancePolicy->work_start_time)->format('H:i')) }}" required>
                                @error('work_start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('HR.WorkEndTime') }} *</label>
                                <input type="time" name="work_end_time" class="form-control @error('work_end_time') is-invalid @enderror"
                                       value="{{ old('work_end_time', \Carbon\Carbon::parse($attendancePolicy->work_end_time)->format('H:i')) }}" required>
                                @error('work_end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- دقائق التأخير المسموح -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('HR.GraceMinutes') }}</label>
                                <input type="number" name="grace_minutes" class="form-control @error('grace_minutes') is-invalid @enderror"
                                       value="{{ old('grace_minutes', $attendancePolicy->grace_minutes) }}" min="0" step="1">
                                @error('grace_minutes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    {{ __('HR.GraceMinutesHelp') }}
                                </small>
                            </div>
                        </div>

                        <!-- أيام العمل -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">{{ __('HR.WorkingDays') }} *</label>
                                <div class="d-flex flex-wrap gap-3 mt-2">
                                    @php
                                        $days = [
                                            'A' => __('HR.Saturday'),
                                            'U' => __('HR.Sunday'),
                                            'M' => __('HR.Monday'),
                                            'T' => __('HR.Tuesday'),
                                            'W' => __('HR.Wednesday'),
                                            'R' => __('HR.Thursday'),
                                            'F' => __('HR.Friday'),
                                        ];
                                        $selectedDays = old('working_days', $attendancePolicy->working_days);
                                        // working_days يُرجع array من getWorkingDaysAttribute
                                    @endphp

                                    @foreach($days as $code => $label)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                   name="working_days[]"
                                                   value="{{ $code }}"
                                                   id="day_{{ $code }}"
                                                   {{ in_array($code, $selectedDays) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="day_{{ $code }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                @error('working_days')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    {{ __('HR.SelectWorkingDays') }}
                                </small>
                            </div>
                        </div>

                        <!-- خيار الاستراحات -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="enable_breaks" name="enable_breaks" value="1"
                                           {{ (old('enable_breaks', $attendancePolicy->enable_breaks)) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="enable_breaks">
                                        {{ __('HR.EnableBreaks') }}
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    {{ __('HR.EnableBreaksHelp') }}
                                </small>
                            </div>
                        </div>

                        <!-- وقت الاستراحة (يظهر عند التفعيل) -->
                        <div id="break-fields" class="row mb-3" style="display: {{ (old('enable_breaks', $attendancePolicy->enable_breaks)) ? 'block' : 'none' }};">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('HR.BreakStartTime') }} *</label>
                                <input type="time" name="break_start" class="form-control @error('break_start') is-invalid @enderror"
                                       value="{{ old('break_start', $attendancePolicy->break_start ? \Carbon\Carbon::parse($attendancePolicy->break_start)->format('H:i') : '') }}">
                                @error('break_start')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('HR.BreakEndTime') }} *</label>
                                <input type="time" name="break_end" class="form-control @error('break_end') is-invalid @enderror"
                                       value="{{ old('break_end', $attendancePolicy->break_end ? \Carbon\Carbon::parse($attendancePolicy->break_end)->format('H:i') : '') }}">
                                @error('break_end')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- جعلها افتراضية -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_default" name="is_default" value="1"
                                           {{ (old('is_default', $attendancePolicy->is_default)) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_default">
                                        {{ __('HR.SetAsDefaultPolicy') }}
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    {{ __('HR.SetAsDefaultPolicyHelp') }}
                                </small>
                            </div>
                        </div>

                        <!-- وصف اختياري -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">{{ __('HR.Description') }}</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                          rows="3" placeholder="{{ __('HR.OptionalDescription') }}">{{ old('description', $attendancePolicy->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- الإجراءات -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('HR.manager.attendance-policies.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> {{ __('HR.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> {{ __('HR.UpdatePolicy') }}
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
    const enableBreaks = document.getElementById('enable_breaks');
    const breakFields = document.getElementById('break-fields');
    const breakStart = document.querySelector('[name="break_start"]');
    const breakEnd = document.querySelector('[name="break_end"]');

    function toggleBreakFields() {
        if (enableBreaks.checked) {
            breakFields.style.display = 'block';
            breakStart.disabled = false;
            breakEnd.disabled = false;
        } else {
            breakFields.style.display = 'none';
            breakStart.disabled = true;
            breakEnd.disabled = true;
        }
    }

    if (enableBreaks) {
        enableBreaks.addEventListener('change', toggleBreakFields);
        toggleBreakFields(); // تشغيل أولي بناءً على الحالة الحالية
    }
});
</script>
@endpush

@endsection