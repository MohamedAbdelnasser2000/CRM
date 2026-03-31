@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Student Retention Rate</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-retweet me-1"></i> Student Retention Rate
            </h4>
            <div class="btn-group">
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-sync-alt me-1"></i> Refresh
                </button>
                <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i> Export
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-1"></i> PDF</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel me-1"></i> Excel</a></li>
                </ul>
            </div>
        </div>

        <div class="card-body">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">86%</h5>
                            <small class="text-muted">Current Retention</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">92%</h5>
                            <small>Target</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">14</h5>
                            <small>At Risk Students</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">8</h5>
                            <small>Dropouts (Q4)</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Period</label>
                    <select class="form-select">
                        <option value="q4-2025">Q4 2025</option>
                        <option value="2025">2025 (Yearly)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Program</label>
                    <select class="form-select">
                        <option value="all">All Programs</option>
                        <option value="python">Python Bootcamp</option>
                        <option value="data">Data Science</option>
                    </select>
                </div>
            </div>

            <!-- Retention Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Program</th>
                            <th>Enrolled</th>
                            <th>Completed</th>
                            <th>Dropouts</th>
                            <th>Retention Rate</th>
                            <th>Trend</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td>Python Bootcamp</td>
                            <td>32</td>
                            <td>28</td>
                            <td>4</td>
                            <td><span class="badge bg-success">88%</span></td>
                            <td><i class="fas fa-arrow-up text-success me-1"></i> +2%</td>
                        </tr>
                        <tr class="table-warning">
                            <td>Data Science</td>
                            <td>20</td>
                            <td>16</td>
                            <td>4</td>
                            <td><span class="badge bg-warning text-dark">80%</span></td>
                            <td><i class="fas fa-arrow-down text-danger me-1"></i> -3%</td>
                        </tr>
                        <tr>
                            <td>Frontend Dev</td>
                            <td>15</td>
                            <td>13</td>
                            <td>2</td>
                            <td><span class="badge bg-success">87%</span></td>
                            <td><i class="fas fa-arrow-up text-success me-1"></i> +5%</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Dropouts Analysis -->
            <div class="card mt-4">
                <div class="card-header bg-danger text-white">
                    <i class="fas fa-exclamation-triangle me-1"></i> Dropout Reasons (Q4)
                </div>
                <div class="card-body">
                    <ul>
                        <li><strong>Financial (50%):</strong> 4 students — suggest payment plans</li>
                        <li><strong>Academic (25%):</strong> 2 students — recommend foundation course</li>
                        <li><strong>Personal (12.5%):</strong> 1 student — family pressure</li>
                        <li><strong>Schedule (12.5%):</strong> 1 student — work conflict</li>
                    </ul>
                </div>
            </div>

            <!-- At-Risk Students -->
            <div class="card mt-4">
                <div class="card-header">
                    <i class="fas fa-user-clock me-1"></i> At-Risk Students (Require Action)
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Program</th>
                                    <th>Warning Signs</th>
                                    <th>Last Activity</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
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
                                    <td>Absent ×2, Low mood</td>
                                    <td>Dec 24, 2025</td>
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
                                    <td>Absent ×3, Financial stress</td>
                                    <td>Dec 20, 2025</td>
                                    <td>
                                        <button class="btn btn-sm btn-danger">
                                            <i class="fas fa-bolt me-1"></i> Intervention
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection