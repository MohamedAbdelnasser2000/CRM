@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Attendance Monitoring</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-calendar-check me-1"></i> Attendance Monitoring
            </h4>
            <button class="btn btn-outline-secondary">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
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
                            <small>Perfect Attendance</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">5</h5>
                            <small>At Risk (≥2 absences)</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>Intervention Triggered</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Program</label>
                    <select class="form-select">
                        <option value="all">All Programs</option>
                        <option value="python">Python Bootcamp</option>
                        <option value="data">Data Science</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Risk Level</label>
                    <select class="form-select">
                        <option value="all">All</option>
                        <option value="low">Low (0–1 absences)</option>
                        <option value="medium">Medium (2 absences)</option>
                        <option value="high">High (3+ absences)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Week</label>
                    <select class="form-select">
                        <option>Week 4 (Dec 22–28)</option>
                        <option>Week 3 (Dec 15–21)</option>
                    </select>
                </div>
            </div>

            <!-- Attendance Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Week 1</th>
                            <th>Week 2</th>
                            <th>Week 3</th>
                            <th>Week 4</th>
                            <th>Total</th>
                            <th>Status</th>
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
                                    <strong>Ahmed Samir</strong>
                                </div>
                            </td>
                            <td>Python Bootcamp</td>
                            <td><i class="fas fa-check text-success"></i> 5/5</td>
                            <td><i class="fas fa-check text-success"></i> 5/5</td>
                            <td><i class="fas fa-check text-success"></i> 5/5</td>
                            <td><i class="fas fa-check text-success"></i> 4/5</td>
                            <td><strong>19/20</strong></td>
                            <td><span class="badge bg-success">Excellent</span></td>
                            <td>—</td>
                        </tr>
                        <tr class="table-warning">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Noura Abdelrahman</strong>
                                </div>
                            </td>
                            <td>Data Science</td>
                            <td><i class="fas fa-check text-success"></i> 5/5</td>
                            <td><i class="fas fa-check text-success"></i> 5/5</td>
                            <td><i class="fas fa-times text-danger"></i> 3/5</td>
                            <td><i class="fas fa-times text-danger"></i> 2/5</td>
                            <td><strong>15/20</strong></td>
                            <td><span class="badge bg-warning text-dark">At Risk</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-heart me-1"></i> Check-in
                                </button>
                            </td>
                        </tr>
                        <tr class="table-danger">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Karim Fawzy</strong>
                                </div>
                            </td>
                            <td>Python Bootcamp</td>
                            <td><i class="fas fa-check text-success"></i> 5/5</td>
                            <td><i class="fas fa-check text-success"></i> 4/5</td>
                            <td><i class="fas fa-times text-danger"></i> 1/5</td>
                            <td><i class="fas fa-times text-danger"></i> 0/5</td>
                            <td><strong>10/20</strong></td>
                            <td><span class="badge bg-danger">Intervention</span></td>
                            <td>
                                <button class="btn btn-sm btn-danger">
                                    <i class="fas fa-bolt me-1"></i> Urgent
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Alert Rules -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-robot me-1"></i> Auto-Alert Rules
                </div>
                <div class="card-body">
                    <ul>
                        <li><strong>2 consecutive absences</strong> → Notify Instructor + SSO</li>
                        <li><strong>3+ absences in 2 weeks</strong> → Trigger Intervention Request</li>
                        <li><strong>Missed exam without notice</strong> → Flag for Academic Review</li>
                    </ul>
                    <div class="alert alert-light mb-0">
                        <i class="fas fa-sync-alt me-1"></i> Attendance syncs every 15 minutes from LMS.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection