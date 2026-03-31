@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Staff Attendance</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-calendar-check me-1"></i> Staff Attendance
            </h4>
            <div class="btn-group">
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-sync-alt me-1"></i> Refresh
                </button>
            </div>
        </div>

        <div class="card-body">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">92%</h5>
                            <small class="text-muted">Avg. Attendance</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">18</h5>
                            <small>On Time</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">4</h5>
                            <small>Late</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>Absent</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <select class="form-select">
                        <option value="all">All Departments</option>
                        <option value="sales">Sales</option>
                        <option value="hr">HR</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date Range</label>
                    <input type="text" class="form-control" placeholder="This Week">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="all">All</option>
                        <option value="present">Present</option>
                        <option value="late">Late</option>
                        <option value="absent">Absent</option>
                    </select>
                </div>
            </div>

            <!-- Attendance Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Staff Member</th>
                            <th>Department</th>
                            <th>Today</th>
                            <th>Weekly</th>
                            <th>Monthly</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Mohamed Sayed</strong>
                                </div>
                            </td>
                            <td>HR</td>
                            <td><i class="fas fa-check text-success me-1"></i> 9:00 AM</td>
                            <td>5/5</td>
                            <td>20/20</td>
                            <td>—</td>
                        </tr>
                        <tr class="table-warning">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Ahmed Ali</strong>
                                </div>
                            </td>
                            <td>Sales</td>
                            <td><i class="fas fa-clock text-warning me-1"></i> 9:25 AM</td>
                            <td>4/5</td>
                            <td>18/20</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </button>
                            </td>
                        </tr>
                        <tr class="table-danger">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Sara Mahmoud</strong>
                                </div>
                            </td>
                            <td>Accounting</td>
                            <td><i class="fas fa-times text-danger me-1"></i> —</td>
                            <td>3/5</td>
                            <td>15/20</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Attendance Methods -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-fingerprint me-1"></i> Attendance Methods
                </div>
                <div class="card-body">
                    <ul>
                        <li><strong>Office Staff:</strong> QR Code scan at entrance</li>
                        <li><strong>Remote Staff:</strong> Login time + daily task submission</li>
                        <li><strong>Field Agents:</strong> GPS check-in + client visit log</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection