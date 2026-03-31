@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Placement Reports</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-file-invoice-dollar me-1"></i> Placement Reports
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
                            <h5 class="mb-1">24</h5>
                            <small class="text-muted">Placed Graduates</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">83%</h5>
                            <small>Placement Rate</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">EGP 8,500</h5>
                            <small>Avg. Starting Salary</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">5</h5>
                            <small>Partner Companies</small>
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

            <!-- Placements Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Company</th>
                            <th>Role</th>
                            <th>Salary (EGP)</th>
                            <th>Placed On</th>
                            <th>Status</th>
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
                            <td>TechCorp</td>
                            <td>Junior Developer</td>
                            <td>8,000</td>
                            <td>Dec 1, 2025</td>
                            <td><span class="badge bg-success">Successful</span></td>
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
                            <td>DataVentures</td>
                            <td>Data Analyst</td>
                            <td>9,500</td>
                            <td>Nov 15, 2025</td>
                            <td><span class="badge bg-warning text-dark">At Risk</span></td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Karim Fawzy</strong>
                                </div>
                            </td>
                            <td>Frontend Dev</td>
                            <td>StartupXYZ</td>
                            <td>Frontend Developer</td>
                            <td>7,500</td>
                            <td>Oct 20, 2025</td>
                            <td><span class="badge bg-success">Successful</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Placement Insights -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-chart-bar me-1"></i> Key Insights
                </div>
                <div class="card-body">
                    <ul>
                        <li><strong>Highest Placement:</strong> Python Bootcamp (88%)</li>
                        <li><strong>Highest Salary:</strong> Data Science (Avg. EGP 9,200)</li>
                        <li><strong>Top Company:</strong> TechCorp (12 placements)</li>
                        <li><strong>At-Risk Rate:</strong> 8% — mostly due to role mismatch</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection