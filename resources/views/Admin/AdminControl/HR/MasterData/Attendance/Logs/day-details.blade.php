@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard') }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.attendance-logs.index') }}">{{ __('HR.AttendanceLogs') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ \Carbon\Carbon::parse($date)->translatedFormat('l d/m/Y') }}
    </li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                
                <!-- Header with Stats -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-users me-2 text-primary"></i>
                            {{ __('HR.AttendanceForDate', ['date' => \Carbon\Carbon::parse($date)->translatedFormat('d/m/Y')]) }}
                        </h3>
                        <div class="d-flex gap-2">
                            <a href="{{ route('HR.manager.attendance-logs.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> {{ __('HR.BackToList') }}
                            </a>
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                                <i class="fas fa-filter"></i> {{ __('HR.Filter') }}
                            </button>
                        </div>
                    </div>
                    <div class="card-body bg-light">
                        <div class="row text-center g-2">
                            <div class="col-6 col-md-2">
                                <div class="p-2 bg-success bg-opacity-10 rounded border border-success">
                                    <h4 class="text-success mb-0 fw-bold" style="color: #fff !important;">{{ $stats->present ?? 0 }}</h4>
                                    <small>{{ __('HR.Present') }}</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="p-2 bg-warning bg-opacity-10 rounded border border-warning">
                                    <h4 class="text-warning mb-0 fw-bold" style="color: #fff !important;">{{ $stats->late ?? 0 }}</h4>
                                    <small>{{ __('HR.Late') }}</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="p-2 bg-danger bg-opacity-10 rounded border border-danger">
                                    <h4 class="text-danger mb-0 fw-bold" style="color: #fff !important;">{{ $stats->absent ?? 0 }}</h4>
                                    <small>{{ __('HR.Absent') }}</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="p-2 bg-info bg-opacity-10 rounded border border-info">
                                    <h4 class="text-info mb-0 fw-bold" style="color: #fff !important;">{{ $stats->on_leave ?? 0 }}</h4>
                                    <small>{{ __('HR.OnLeave') }}</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="p-2 bg-secondary bg-opacity-10 rounded border border-secondary">
                                    <h4 class="text-secondary mb-0 fw-bold" style="color: #fff !important;">{{ $stats->holiday ?? 0 }}</h4>
                                    <small>{{ __('HR.Holiday') }}</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="p-2 bg-primary bg-opacity-10 rounded border border-primary">
                                    <h4 class="text-primary mb-0 fw-bold" style="color: #fff !important;    ">{{ $stats->total ?? 0 }}</h4>
                                    <small>{{ __('HR.Total') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Details Table -->
                <div class="card">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="mb-0">
                                <i class="fas fa-list me-2"></i> {{ __('HR.AttendanceDetails') }}
                            </h5>
                            <div class="d-flex gap-2">
                                <span class="badge bg-success">{{ __('HR.Present') }}</span>
                                <span class="badge bg-warning text-dark">{{ __('HR.Late') }}</span>
                                <span class="badge bg-danger">{{ __('HR.Absent') }}</span>
                                <span class="badge bg-info">{{ __('HR.OnLeave') }}</span>
                                <span class="badge bg-secondary">{{ __('HR.Holiday') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @if($paginated->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('HR.Staff') }}</th>
                                            <th>{{ __('HR.ScheduledTime') }}</th>
                                            <th>{{ __('HR.CheckIn') }}</th>
                                            <th>{{ __('HR.CheckOut') }}</th>
                                            <th>{{ __('HR.Status') }}</th>
                                            <th>{{ __('HR.Paid') }}</th>
                                            <th>{{ __('HR.Notes') }}</th>
                                            <th class="text-center">{{ __('HR.Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($paginated as $index => $record)
                                            @php
                                                // ألوان الشارات حسب الحالة
                                                $statusBadges = [
                                                    'present' => 'bg-success',
                                                    'late' => 'bg-warning text-dark',
                                                    'absent' => 'bg-danger',
                                                    'on_leave' => 'bg-info',
                                                    'holiday' => 'bg-secondary',
                                                    'day_off' => 'bg-light text-dark border'
                                                ];
                                                $statusLabels = [
                                                    'present' => __('HR.Present'),
                                                    'late' => __('HR.Late'),
                                                    'absent' => __('HR.Absent'),
                                                    'on_leave' => __('HR.OnLeave'),
                                                    'holiday' => __('HR.Holiday'),
                                                    'day_off' => __('HR.DayOff')
                                                ];
                                                
                                                // حساب نسبة التأخير للعرض
                                                $latePercent = $record->late_by_minutes > 0 
                                                    ? min(100, ($record->late_by_minutes / 60) * 100) 
                                                    : 0;
                                            @endphp
                                            <tr class="{{ $record->status === 'absent' ? 'table-danger' : '' }}">
                                                <td>{{ $paginated->firstItem() + $index }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($record->staff?->avatar)
                                                            <img src="{{ asset('storage/' . $record->staff->avatar) }}" 
                                                                 class="rounded-circle me-2" width="36" height="36" alt="avatar">
                                                        @else
                                                            <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center text-white fw-bold" 
                                                                 style="width:36px;height:36px;font-size:14px;">
                                                                {{ mb_substr($record->staff?->first_name ?? '?', 0, 1) }}
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold">{{ $record->staff?->full_name }}</div>
                                                            <small class="text-muted d-block">
                                                                #{{ $record->staff?->employee_number }} 
                                                                @if($record->staff?->department)
                                                                    • {{ $record->staff->department->name }}
                                                                @endif
                                                            </small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-column">
                                                        <span class="fw-bold text-primary">
                                                            {{ $record->scheduled_start }} - {{ $record->scheduled_end }}
                                                        </span>
                                                        <small class="text-muted">
                                                            <i class="fas fa-calendar-alt me-1"></i>
                                                            {{ implode('، ', $record->working_days) ?: __('HR.AllDays') }}
                                                        </small>
                                                        @if($record->grace_minutes > 0)
                                                            <small class="text-warning">
                                                                <i class="fas fa-clock me-1"></i>
                                                                +{{ $record->grace_minutes }} {{ __('HR.GraceMinutes') }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($record->check_in_time)
                                                        @php
                                                            $checkIn = \Carbon\Carbon::parse($record->check_in_time);
                                                            $isLate = $record->status === 'late';
                                                        @endphp
                                                        <div class="d-flex flex-column">
                                                            <span class="fw-bold {{ $isLate ? 'text-warning' : 'text-success' }}">
                                                                {{ $checkIn->format('H:i') }}
                                                            </span>
                                                            @if($isLate && $record->late_by_minutes > 0)
                                                                <small class="text-warning">
                                                                    <i class="fas fa-arrow-up me-1"></i>
                                                                    +{{ $record->late_by_minutes }} {{ __('HR.MinutesLate') }}
                                                                </small>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <span class="text-muted">--:--</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $record->check_out_time 
                                                        ? \Carbon\Carbon::parse($record->check_out_time)->format('H:i') 
                                                        : '<span class="text-muted">--:--</span>' }}
                                                </td>
                                                <td>
                                                    <span class="badge {{ $statusBadges[$record->status] ?? 'bg-secondary' }} px-3 py-2">
                                                        <i class="fas fa-{{ 
                                                            $record->status === 'present' ? 'check-circle' : 
                                                            ($record->status === 'late' ? 'exclamation-triangle' : 
                                                            ($record->status === 'absent' ? 'times-circle' : 
                                                            ($record->status === 'on_leave' ? 'umbrella-beach' : 
                                                            ($record->status === 'holiday' ? 'calendar-star' : 'moon')))) 
                                                        }} me-1"></i>
                                                        {{ $statusLabels[$record->status] ?? $record->status }}
                                                    </span>
                                                    @if($record->late_by_minutes > 0)
                                                        <br>
                                                        <small class="text-warning mt-1 d-block">
                                                            <i class="fas fa-hourglass-half me-1"></i>
                                                            {{ $record->late_by_minutes }} {{ __('HR.MinutesLate') }}
                                                        </small>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($record->is_paid)
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-money-bill-wave me-1"></i>{{ __('HR.Paid') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            <i class="fas fa-times-circle me-1"></i>{{ __('HR.Unpaid') }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <small class="text-muted d-block" style="max-width: 150px;">
                                                        {{ \Illuminate\Support\Str::limit($record->notes ?? '-', 40) }}
                                                    </small>
                                                    @if($record->reason === 'no_record')
                                                        <span class="badge bg-danger badge-sm mt-1">
                                                            {{ __('HR.NoRecord') }}
                                                        </span>
                                                    @elseif($record->reason === 'approved_leave')
                                                        <span class="badge bg-info badge-sm mt-1">
                                                            {{ __('HR.ApprovedLeave') }}
                                                        </span>
                                                    @elseif($record->reason === 'official_holiday')
                                                        <span class="badge bg-secondary badge-sm mt-1">
                                                            {{ __('HR.OfficialHoliday') }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        @if($record->id && !str_starts_with($record->id, 'temp_'))
                                                            <a href="{{ route('HR.manager.attendance-logs.show', $record->id) }}" 
                                                               class="btn btn-sm btn-info" 
                                                               title="{{ __('HR.ViewRecord') }}">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        @else
                                                            <button class="btn btn-sm btn-secondary" disabled title="{{ __('HR.NoRecordToView') }}">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer bg-white">
                                {{ $paginated->links('pagination::bootstrap-5') }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                                <p class="text-muted fs-5">{{ __('HR.NoStaffFoundForThisDay') }}</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal: Filter -->
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('HR.FilterAttendance') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="GET" action="{{ route('HR.manager.attendance-logs.day', $date) }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('HR.FilterByStatus') }}</label>
                        <select name="status" class="form-select">
                            <option value="">{{ __('HR.AllStatuses') }}</option>
                            <option value="present" {{ request('status') === 'present' ? 'selected' : '' }}>{{ __('HR.Present') }}</option>
                            <option value="late" {{ request('status') === 'late' ? 'selected' : '' }}>{{ __('HR.Late') }}</option>
                            <option value="absent" {{ request('status') === 'absent' ? 'selected' : '' }}>{{ __('HR.Absent') }}</option>
                            <option value="on_leave" {{ request('status') === 'on_leave' ? 'selected' : '' }}>{{ __('HR.OnLeave') }}</option>
                            <option value="holiday" {{ request('status') === 'holiday' ? 'selected' : '' }}>{{ __('HR.Holiday') }}</option>
                            <option value="day_off" {{ request('status') === 'day_off' ? 'selected' : '' }}>{{ __('HR.DayOff') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('HR.Close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('HR.ApplyFilter') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge-sm { font-size: 0.7rem; padding: 0.25rem 0.5rem; }
    .table-danger { --bs-table-bg: #fff5f5 !important; }
    .table-hover tbody tr:hover { background-color: #f8f9fa !important; }
</style>
@endpush