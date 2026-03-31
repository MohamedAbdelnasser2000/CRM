@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.AttendanceLogs') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-calendar-check me-2 text-info"></i>
                            {{ __('HR.DailyAttendanceSummary') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.dashboard') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> {{ __('HR.BackToDashboard') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        
                        <!-- Filters -->
                        <form method="GET" action="{{ route('HR.manager.attendance-logs.index') }}" class="mb-4" id="filterForm">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('HR.Staff') }}</label>
                                    <select name="staff_id" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllStaff') }}</option>
                                        @foreach($staff as $emp)
                                            <option value="{{ $emp->id }}" {{ request('staff_id') == $emp->id ? 'selected' : '' }}>
                                                {{ $emp->first_name }} {{ $emp->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">{{ __('HR.DateFrom') }}</label>
                                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" onchange="this.form.submit()">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">{{ __('HR.DateTo') }}</label>
                                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" onchange="this.form.submit()">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <a href="{{ route('HR.manager.attendance-logs.index') }}" class="btn btn-outline-secondary w-100">
                                        <i class="fas fa-redo"></i> {{ __('HR.Reset') }}
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Daily Stats Table -->
                        @if($dailyStats->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="20%">{{ __('HR.Date') }}</th>
                                            <th width="12%" class="text-center">{{ __('HR.Present') }}</th>
                                            <th width="12%" class="text-center">{{ __('HR.Late') }}</th>
                                            <th width="12%" class="text-center">{{ __('HR.Absent') }}</th>
                                            <th width="12%" class="text-center">{{ __('HR.OnLeave') }}</th>
                                            <th width="12%" class="text-center">{{ __('HR.Total') }}</th>
                                            <th width="15%" class="text-center">{{ __('HR.Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($dailyStats as $index => $day)
                                            <tr>
                                                <td>{{ $dailyStats->firstItem() + $index }}</td>
                                                <td>
                                                    <strong>{{ \Carbon\Carbon::parse($day->attendance_date)->translatedFormat('l') }}</strong>
                                                    <br>
                                                    <span class="text-muted">
                                                        {{ \Carbon\Carbon::parse($day->attendance_date)->format('d/m/Y') }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-success fs-6">
                                                        {{ $day->present_count ?? 0 }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-warning text-dark fs-6">
                                                        {{ $day->late_count ?? 0 }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-danger fs-6">
                                                        {{ $day->absent_count ?? 0 }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info fs-6">
                                                        {{ $day->leave_count ?? 0 }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-secondary fs-6">
                                                        {{ $day->total_records }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('HR.manager.attendance-logs.day', ['date' => $day->attendance_date]) }}" 
                                                       class="btn btn-sm btn-primary" 
                                                       title="{{ __('HR.ViewDayDetails') }}">
                                                        <i class="fas fa-eye me-1"></i> {{ __('HR.ViewDetails') }}
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="card-footer bg-white py-3">
                                {{ $dailyStats->links('pagination::bootstrap-5') }}
                            </div>

                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('HR.NoRecordsFound') }}</h5>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Debounce for filters
    let filterTimeout;
    document.querySelectorAll('#filterForm select, #filterForm input[type="date"]').forEach(function(el) {
        el.addEventListener('change', function() {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(() => this.form.submit(), 300);
        });
    });
</script>
@endpush