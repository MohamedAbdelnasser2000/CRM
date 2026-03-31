@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Internal Training</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-book-open me-1"></i> Internal Training
            </h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newTrainingModal">
                <i class="fas fa-plus-circle me-1"></i> New Training
            </button>
        </div>

        <div class="card-body">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">5</h5>
                            <small class="text-muted">Active Programs</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">18</h5>
                            <small>Completed</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">6</h5>
                            <small>In Progress</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">4</h5>
                            <small>Upcoming</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="active">Active</option>
                        <option value="completed">Completed</option>
                        <option value="upcoming">Upcoming</option>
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

            <!-- Training Programs Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Program</th>
                            <th>Target</th>
                            <th>Duration</th>
                            <th>Start Date</th>
                            <th>Completion</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td><strong>Sales Excellence</strong></td>
                            <td>Sales Agents</td>
                            <td>4 weeks</td>
                            <td>Dec 1, 2025</td>
                            <td>18/20</td>
                            <td><span class="badge bg-success">Completed</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-certificate me-1"></i> Certificates
                                </button>
                            </td>
                        </tr>
                        <tr class="table-warning">
                            <td><strong>Well-being Support</strong></td>
                            <td>Student Success</td>
                            <td>2 weeks</td>
                            <td>Dec 15, 2025</td>
                            <td>3/4</td>
                            <td><span class="badge bg-warning text-dark">In Progress</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i> View
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Advanced Reporting</strong></td>
                            <td>Accounting</td>
                            <td>1 week</td>
                            <td>Jan 5, 2026</td>
                            <td>—</td>
                            <td><span class="badge bg-info">Upcoming</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Training Catalog -->
            <div class="card mt-4">
                <div class="card-header">
                    <i class="fas fa-book me-1"></i> Training Catalog
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h6><i class="fas fa-headset me-1"></i> Sales</h6>
                            <ul class="mb-0">
                                <li>Effective Objection Handling</li>
                                <li>ENSKIPA Value Proposition</li>
                                <li>Ethical Selling Practices</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-heart me-1"></i> Student Success</h6>
                            <ul class="mb-0">
                                <li>Active Listening Skills</li>
                                <li>Crisis Intervention</li>
                                <li>Confidentiality Protocols</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-laptop me-1"></i> Technical</h6>
                            <ul class="mb-0">
                                <li>LMS Administration</li>
                                <li>CRM Advanced Features</li>
                                <li>Data Privacy Compliance</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: New Training Program -->
<div class="modal fade" id="newTrainingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create Training Program</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Program Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" placeholder="e.g., Well-being Support" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Target Audience <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select audience...</option>
                            <option>Sales Agents</option>
                            <option>Student Success Officers</option>
                            <option>Accounting Staff</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Duration</label>
                        <select class="form-select">
                            <option>1 week</option>
                            <option selected>2 weeks</option>
                            <option>4 weeks</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="form-label">Start Date</label>
                        <input type="date" class="form-control" value="{{ now()->addWeeks(2)->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Trainer</label>
                        <select class="form-select">
                            <option>Mohamed Sayed (HR)</option>
                            <option>Sara Ahmed (SSO)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" rows="2" placeholder="e.g., Learn techniques to support students in crisis..."></textarea>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="certificate">
                    <label class="form-check-label" for="certificate">
                        Issue certificate upon completion
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Create Program
                </button>
            </div>
        </div>
    </div>
</div>

@endsection