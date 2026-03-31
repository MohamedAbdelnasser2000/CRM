@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Performance Reviews</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-chart-line me-1"></i> Performance Reviews
            </h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newReviewModal">
                <i class="fas fa-plus-circle me-1"></i> New Review
            </button>
        </div>

        <div class="card-body">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">6</h5>
                            <small class="text-muted">Due This Month</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">4</h5>
                            <small>Completed</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>Pending Feedback</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">3</h5>
                            <small>Top Performers</small>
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
                        <option value="q3-2025">Q3 2025</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <select class="form-select">
                        <option value="all">All Departments</option>
                        <option value="sales">Sales</option>
                        <option value="hr">HR</option>
                    </select>
                </div>
            </div>

            <!-- Reviews Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Staff Member</th>
                            <th>Department</th>
                            <th>Period</th>
                            <th>Reviewer</th>
                            <th>Score</th>
                            <th>Status</th>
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
                                    <strong>Ahmed Ali</strong>
                                </div>
                            </td>
                            <td>Sales</td>
                            <td>Q4 2025</td>
                            <td>Mohamed Sayed</td>
                            <td>—</td>
                            <td><span class="badge bg-warning text-dark">In Progress</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                    <i class="fas fa-edit me-1"></i> Complete
                                </button>
                            </td>
                        </tr>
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
                            <td>Q4 2025</td>
                            <td>CEO</td>
                            <td>
                                <div class="progress" style="height:6px; width:80px;">
                                    <div class="progress-bar bg-success" style="width: 95%"></div>
                                </div>
                                <small class="ms-2">95/100</small>
                            </td>
                            <td><span class="badge bg-success">Completed</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-file-alt me-1"></i> View
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Review Criteria -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-list-check me-1"></i> Review Criteria
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h6><i class="fas fa-bullseye me-1"></i> Sales Agents</h6>
                            <ul class="mb-0">
                                <li>Conversion Rate</li>
                                <li>Lead Quality</li>
                                <li>Call Compliance</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-heart me-1"></i> Student Success</h6>
                            <ul class="mb-0">
                                <li>Retention Rate</li>
                                <li>Student Satisfaction</li>
                                <li>Intervention Success</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-calculator me-1"></i> Accounting</h6>
                            <ul class="mb-0">
                                <li>Invoice Accuracy</li>
                                <li>Payment Collection</li>
                                <li>Reporting Timeliness</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Performance Review -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Performance Review: Ahmed Ali</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="avatar avatar-xl mb-3">
                            <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                        </div>
                        <h5>Ahmed Ali</h5>
                        <p class="text-muted">Sales Manager</p>
                        <div class="alert alert-info">
                            <i class="fas fa-trophy me-1"></i> Top Performer Q3 2025
                        </div>
                    </div>

                    <div class="col-md-8">
                        <h6>Q4 2025 Metrics</h6>
                        <div class="mb-3">
                            <label>Conversion Rate <small class="text-muted">(Target: 30%)</small></label>
                            <div class="progress" style="height:6px;">
                                <div class="progress-bar bg-success" style="width: 35%"></div>
                            </div>
                            <small class="float-end">35%</small>
                        </div>
                        <div class="mb-3">
                            <label>Lead Quality <small class="text-muted">(Target: 80%)</small></label>
                            <div class="progress" style="height:6px;">
                                <div class="progress-bar bg-warning" style="width: 75%"></div>
                            </div>
                            <small class="float-end">75%</small>
                        </div>
                        <div class="mb-3">
                            <label>Team Performance <small class="text-muted">(Target: 90%)</small></label>
                            <div class="progress" style="height:6px;">
                                <div class="progress-bar bg-success" style="width: 92%"></div>
                            </div>
                            <small class="float-end">92%</small>
                        </div>

                        <h6 class="mt-3">Strengths</h6>
                        <textarea class="form-control" rows="2" placeholder="e.g., Excellent team leadership...">Strong leadership, improved team conversion by 15%</textarea>

                        <h6 class="mt-3">Areas for Improvement</h6>
                        <textarea class="form-control" rows="2" placeholder="e.g., Focus on lead quality...">Focus on lead quality — 25% of leads need foundation</textarea>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label">Overall Score</label>
                                <input type="number" class="form-control" value="88" min="0" max="100">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Rating</label>
                                <select class="form-select">
                                    <option>Exceeds Expectations</option>
                                    <option selected>Meets Expectations</option>
                                    <option>Needs Improvement</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Save Review
                </button>
            </div>
        </div>
    </div>
</div>

@endsection