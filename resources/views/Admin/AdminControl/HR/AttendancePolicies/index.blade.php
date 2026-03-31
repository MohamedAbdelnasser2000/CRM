@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.AttendancePolicies') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-clock me-1"></i> {{ __('hr.AttendancePolicies') }}
                    </h4>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('HR.manager.attendance-policies.create', ['locale' => app()->getLocale()]) }}" 
                           class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i> {{ __('hr.NewAttendancePolicy') }}
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5>{{ __('hr.TotalPolicies') }}</h5>
                                    <p class="display-6">{{ $policies->count() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success">
                                <div class="card-body text-center">
                                    <h5>{{ __('hr.DefaultPolicy') }}</h5>
                                    <p class="display-6 text-white">
                                        @if($defaultPolicy)
                                            {{ $defaultPolicy->name }}
                                        @else
                                            —
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-info">
                                <div class="card-body text-center">
                                    <h5>{{ __('hr.PoliciesWithBreaks') }}</h5>
                                    <p class="display-6 text-white">{{ $policies->where('enable_breaks', true)->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Policies Table -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('hr.PolicyName') }}</th>
                                    <th>{{ __('hr.WorkingDays') }}</th>
                                    <th>{{ __('hr.WorkHours') }}</th>
                                    <th>{{ __('hr.GraceMinutes') }}</th>
                                    <th>{{ __('hr.Breaks') }}</th>
                                    <th>{{ __('hr.Default') }}</th>
                                    <th>{{ __('hr.Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($policies as $policy)
                                    <tr>
                                        <td>
                                            <strong>{{ $policy->name }}</strong>
                                            @if($policy->description)
                                                <br><small class="text-muted">{{ Str::limit($policy->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <!-- أيام العمل -->
                                        <td>
                                            @if($policy->working_days && is_array($policy->working_days))
                                                @php
                                                    $dayLabels = [
                                                        'A' => __('hr.Sat'),
                                                        'U' => __('hr.Sun'),
                                                        'M' => __('hr.Mon'),
                                                        'T' => __('hr.Tue'),
                                                        'W' => __('hr.Wed'),
                                                        'R' => __('hr.Thu'),
                                                        'F' => __('hr.Fri'),
                                                    ];
                                                    $names = array_map(fn($code) => $dayLabels[$code] ?? $code, $policy->working_days);
                                                @endphp
                                                {{ implode(', ', $names) }}
                                            @else
                                                <span class="text-muted">{{ __('hr.None') }}</span>
                                            @endif
                                        </td>
                                        <!-- نهاية أيام العمل -->
                                        <td>
                                            {{ \Carbon\Carbon::parse($policy->work_start_time)->format('H:i') }} – 
                                            {{ \Carbon\Carbon::parse($policy->work_end_time)->format('H:i') }}
                                        </td>
                                        <td>
                                            {{ $policy->grace_minutes }} {{ __('hr.Minutes') }}
                                        </td>
                                        <td>
                                            @if($policy->enable_breaks && $policy->break_start && $policy->break_end)
                                                {{ \Carbon\Carbon::parse($policy->break_start)->format('H:i') }} – 
                                                {{ \Carbon\Carbon::parse($policy->break_end)->format('H:i') }}
                                            @else
                                                <span class="text-muted">{{ __('hr.None') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($policy->is_default)
                                                <span class="badge bg-success">{{ __('hr.Yes') }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ __('hr.No') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('HR.manager.attendance-policies.show', [
                                                    'attendancePolicy' => $policy->id,
                                                    'locale' => app()->getLocale()
                                                ]) }}" class="btn btn-info btn-sm">
                                                {{ __('hr.ViewPolicy') }}
                                            </a>
                                            <a href="{{ route('HR.manager.attendance-policies.edit', [
                                                    'attendancePolicy' => $policy,
                                                    'locale' => app()->getLocale()
                                                ]) }}"
                                            class="btn btn-warning btn-sm">
                                                {{ __('hr.Edit') }}
                                            </a>
                                            @if(!$policy->is_default)
                                                <form action="{{ route('HR.manager.attendance-policies.destroy', [
                                                    'attendancePolicy' => $policy,
                                                    'locale' => app()->getLocale()
                                                ]) }}" 
                                                      method="POST" class="d-inline" 
                                                      onsubmit="return confirm('{{ __('hr.ConfirmDeletePolicy', ['name' => $policy->name]) }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('hr.Delete') }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn btn-sm btn-outline-secondary" disabled title="{{ __('hr.CannotDeleteDefault') }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            {{ __('hr.NoAttendancePoliciesFound') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection