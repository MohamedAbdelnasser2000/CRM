@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard') }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.attendance-logs.index') }}">{{ __('HR.AttendanceLogs') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.AttendanceRecordDetails') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                
                <!-- Header -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-clipboard-check me-2 text-success"></i>
                            {{ __('HR.AttendanceRecordDetails') }}
                        </h3>
                        <a href="{{ route('HR.manager.attendance-logs.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> {{ __('HR.BackToList') }}
                        </a>
                    </div>
                </div>

                <!-- Main Card -->
                <div class="card">
                    <div class="card-body">
                        
                        <!-- Status Banner -->
                        <div class="text-center mb-4 pb-3 border-bottom">
                            @php
                                $statusConfig = [
                                    'present' => ['class' => 'bg-success', 'icon' => 'fa-check-circle', 'label' => __('HR.Present')],
                                    'late' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-clock', 'label' => __('HR.Late')],
                                    'absent' => ['class' => 'bg-danger', 'icon' => 'fa-times-circle', 'label' => __('HR.Absent')],
                                    'on_leave' => ['class' => 'bg-info', 'icon' => 'fa-plane', 'label' => __('HR.OnLeave')],
                                    'holiday' => ['class' => 'bg-secondary', 'icon' => 'fa-calendar-alt', 'label' => __('HR.Holiday')]
                                ];
                                $config = $statusConfig[$log->status] ?? ['class' => 'bg-secondary', 'icon' => 'fa-circle', 'label' => $log->status];
                            @endphp
                            <span class="badge {{ $config['class'] }} fs-5 mb-2">
                                <i class="fas {{ $config['icon'] }} me-1"></i>
                                {{ $config['label'] }}
                            </span>
                            <h4 class="mb-1">{{ $log->staff?->first_name }} {{ $log->staff?->last_name }}</h4>
                            @if($log->staff?->employee_number)
                                <p class="text-muted mb-0">#{{ $log->staff->employee_number }}</p>
                            @endif
                        </div>

                        <!-- Details Grid -->
                        <div class="row">
                            
                            <!-- Staff Info -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-user me-2 text-primary"></i>
                                            {{ __('HR.StaffInformation') }}
                                        </h5>
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.FullName') }}</th>
                                                <td>{{ $log->staff?->first_name }} {{ $log->staff?->last_name }}</td>
                                            </tr>
                                            @if($log->staff?->employee_number)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.EmployeeNumber') }}</th>
                                                <td>#{{ $log->staff->employee_number }}</td>
                                            </tr>
                                            @endif
                                            @if($log->staff?->department)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Department') }}</th>
                                                <td>{{ $log->staff->department->name_ar ?? $log->staff->department->name_en }}</td>
                                            </tr>
                                            @endif
                                            @if($log->staff?->phone)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Phone') }}</th>
                                                <td>{{ $log->staff->phone }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Attendance Info -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-calendar-day me-2 text-info"></i>
                                            {{ __('HR.AttendanceDetails') }}
                                        </h5>
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.Date') }}</th>
                                                <td>
                                                    <strong>{{ $log->attendance_date?->translatedFormat('l, j F Y') }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.CheckIn') }}</th>
                                                <td>
                                                    @if($log->check_in_time)
                                                        <span class="text-success fw-bold">
                                                            {{ \Carbon\Carbon::parse($log->check_in_time)->format('H:i:s') }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.CheckOut') }}</th>
                                                <td>
                                                    @if($log->check_out_time)
                                                        <span class="text-primary fw-bold">
                                                            {{ \Carbon\Carbon::parse($log->check_out_time)->format('H:i:s') }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($log->check_in_time && $log->check_out_time)
                                            <tr>
                                                <th class="text-muted">{{ __('HR.WorkingHours') }}</th>
                                                <td>
                                                    @php
                                                        $start = \Carbon\Carbon::parse($log->check_in_time);
                                                        $end = \Carbon\Carbon::parse($log->check_out_time);
                                                        $hours = $start->diffInHours($end) . ':' . str_pad($start->diff($end)->i, 2, '0', STR_PAD_LEFT);
                                                    @endphp
                                                    <span class="badge bg-info">{{ $hours }} {{ __('HR.Hours') }}</span>
                                                </td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Notes -->
                            @if($log->notes)
                            <div class="col-12">
                                <div class="card border-0">
                                    <div class="card-body">
                                        <h5 class="card-title mb-2">
                                            <i class="fas fa-sticky-note me-2 text-warning"></i>
                                            {{ __('HR.Notes') }}
                                        </h5>
                                        <p class="card-text mb-0">{{ $log->notes }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                        </div>

                        <!-- System Info -->
                        <div class="row mt-4 pt-3 border-top">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <i class="fas fa-plus-circle me-1"></i>
                                    {{ __('HR.CreatedAt') }}: {{ $log->created_at?->format('Y-m-d H:i') }}
                                </small>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <small class="text-muted">
                                    <i class="fas fa-edit me-1"></i>
                                    {{ __('HR.UpdatedAt') }}: {{ $log->updated_at?->format('Y-m-d H:i') }}
                                </small>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection