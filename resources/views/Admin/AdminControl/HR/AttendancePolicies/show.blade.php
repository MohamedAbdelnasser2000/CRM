@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.attendance-policies.index', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.AttendancePolicies') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.PolicyDetails') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-clock me-1"></i> {{ $attendancePolicy->name }}
                    </h4>
                    <div class="d-flex gap-2">
                        <!-- Line 23 - CORRECT ✅ -->
                        <a href="{{ route('HR.manager.attendance-policies.edit', ['attendancePolicy' => $attendancePolicy, 'locale' => app()->getLocale()]) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i> {{ __('hr.EditPolicy') }}
                        </a>
                        <a href="{{ route('HR.manager.attendance-policies.index', ['locale' => app()->getLocale()]) }}" 
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> {{ __('hr.BackToList') }}
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- General Info -->
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5 class="text-primary"><i class="fas fa-info-circle me-2"></i> {{ __('hr.GeneralInformation') }}</h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>{{ __('hr.PolicyName') }}:</strong>
                                        <span>{{ $attendancePolicy->name }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>{{ __('hr.DefaultPolicy') }}:</strong>
                                        <span>
                                            @if($attendancePolicy->is_default)
                                                <span class="badge bg-success">{{ __('hr.Yes') }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ __('hr.No') }}</span>
                                            @endif
                                        </span>
                                    </li>
                                    <!-- أيام العمل -->
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>{{ __('hr.WorkingDays') }}:</strong>
                                        <span>
                                            @if($attendancePolicy->working_days && is_array($attendancePolicy->working_days) && count($attendancePolicy->working_days) > 0)
                                                @php
                                                    $dayLabels = [
                                                        'A' => __('hr.Saturday'),
                                                        'U' => __('hr.Sunday'),
                                                        'M' => __('hr.Monday'),
                                                        'T' => __('hr.Tuesday'),
                                                        'W' => __('hr.Wednesday'),
                                                        'R' => __('hr.Thursday'),
                                                        'F' => __('hr.Friday'),
                                                    ];
                                                    $names = array_map(fn($code) => $dayLabels[$code] ?? $code, $attendancePolicy->working_days);
                                                @endphp
                                                {{ implode(', ', $names) }}
                                            @else
                                                <span class="text-muted">{{ __('hr.None') }}</span>
                                            @endif
                                        </span>
                                    </li>
                                    <!-- نهاية أيام العمل -->
                                </ul>
                            </div>
                        </div>

                        <!-- Work Hours -->
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5 class="text-primary"><i class="fas fa-business-time me-2"></i> {{ __('hr.WorkSchedule') }}</h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>{{ __('hr.WorkStartTime') }}:</strong>
                                        <span>{{ \Carbon\Carbon::parse($attendancePolicy->work_start_time)->format('H:i') }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>{{ __('hr.WorkEndTime') }}:</strong>
                                        <span>{{ \Carbon\Carbon::parse($attendancePolicy->work_end_time)->format('H:i') }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>{{ __('hr.GraceMinutes') }}:</strong>
                                        <span>{{ $attendancePolicy->grace_minutes }} {{ __('hr.Minutes') }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Breaks Section -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="text-primary"><i class="fas fa-coffee me-2"></i> {{ __('hr.Breaks') }}</h5>
                            @if($attendancePolicy->enable_breaks && $attendancePolicy->break_start && $attendancePolicy->break_end)
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>{{ __('hr.BreakStartTime') }}:</strong>
                                        <span>{{ \Carbon\Carbon::parse($attendancePolicy->break_start)->format('H:i') }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>{{ __('hr.BreakEndTime') }}:</strong>
                                        <span>{{ \Carbon\Carbon::parse($attendancePolicy->break_end)->format('H:i') }}</span>
                                    </li>
                                </ul>
                            @else
                                <p class="text-muted">{{ __('hr.NoBreaksConfigured') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Description -->
                    @if($attendancePolicy->description)
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="text-primary"><i class="fas fa-sticky-note me-2"></i> {{ __('hr.Description') }}</h5>
                                <div class="alert alert-light p-3">
                                    {{ $attendancePolicy->description }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Assigned Staff (Optional) -->
                    {{-- 
                    @if($attendancePolicy->assignments->count() > 0)
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="text-primary"><i class="fas fa-users me-2"></i> {{ __('hr.AssignedStaff') }}</h5>
                                <ul class="list-group">
                                    @foreach($attendancePolicy->assignments as $assignment)
                                        <li class="list-group-item">
                                            {{ $assignment->staff->first_name ?? '—' }} {{ $assignment->staff->last_name ?? '' }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                    --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection