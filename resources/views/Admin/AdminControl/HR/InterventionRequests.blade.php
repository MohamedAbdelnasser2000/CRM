@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Intervention Requests</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-exclamation-triangle me-1"></i> Intervention Requests
            </h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newRequestModal">
                <i class="fas fa-plus-circle me-1"></i> New Request
            </button>
        </div>

        <div class="card-body">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">4</h5>
                            <small class="text-muted">Pending</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>In Progress</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">7</h5>
                            <small>Resolved</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">1</h5>
                            <small>Escalated</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="pending">Pending</option>
                        <option value="in-progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Requested By</label>
                    <select class="form-select">
                        <option value="all">All</option>
                        <option value="instructor">Instructor</option>
                        <option value="student">Student</option>
                        <option value="agent">Sales Agent</option>
                    </select>
                </div>
            </div>

            <!-- Requests Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Requested By</th>
                            <th>Reason</th>
                            <th>Urgency</th>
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
                                    <strong>Noura Abdelrahman</strong>
                                </div>
                            </td>
                            <td>Data Science</td>
                            <td><span class="badge bg-info">Instructor</span></td>
                            <td>Struggling with assignments + missed 2 sessions</td>
                            <td><span class="badge bg-warning text-dark">Medium</span></td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#interventionModal">
                                    <i class="fas fa-bolt me-1"></i> Start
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
                            <td><span class="badge bg-success">Student</span></td>
                            <td>Financial hardship — can’t afford next payment</td>
                            <td><span class="badge bg-danger">High</span></td>
                            <td><span class="badge bg-danger">In Progress</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye me-1"></i> View Plan
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Laila Hassan</strong>
                                </div>
                            </td>
                            <td>Frontend Dev</td>
                            <td><span class="badge bg-secondary">Agent</span></td>
                            <td>Parent called — wants to withdraw due to schedule conflict</td>
                            <td><span class="badge bg-warning text-dark">Medium</span></td>
                            <td><span class="badge bg-success">Resolved</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    Closed
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- How to Request -->
            <div class="card mt-4">
                <div class="card-header">
                    <i class="fas fa-question-circle me-1"></i> How to Submit a Request
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h6><i class="fas fa-chalkboard-teacher me-1"></i> Instructors</h6>
                            <p>From student profile → "Request Support".</p>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-user-graduate me-1"></i> Students</h6>
                            <p>In portal → "Need Help?" → "Request Intervention".</p>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-headset me-1"></i> Agents</h6>
                            <p>From CRM → Student profile → "Flag for Support".</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: New Intervention Request -->
<div class="modal fade" id="newRequestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Intervention Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Student <span class="text-danger">*</span></label>
                    <select class="form-select" required>
                        <option value="">Search student...</option>
                        <option>Noura Abdelrahman</option>
                        <option>Karim Fawzy</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Reason <span class="text-danger">*</span></label>
                    <textarea class="form-control" rows="3" placeholder="Be specific: what happened?"></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Urgency</label>
                        <select class="form-select">
                            <option>Low (within 7 days)</option>
                            <option selected>Medium (within 48h)</option>
                            <option>High (within 24h)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Suggested Action</label>
                        <select class="form-select">
                            <option>Well-being Check-in</option>
                            <option>Academic Adjustment</option>
                            <option>Financial Support</option>
                            <option>Parent Meeting</option>
                        </select>
                    </div>
                </div>

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="notifyHR">
                    <label class="form-check-label" for="notifyHR">
                        Notify HR Manager (Mohamed Sayed)
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">
                    <i class="fas fa-paper-plane me-1"></i> Submit Request
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Intervention Plan (from table) -->
<div class="modal fade" id="interventionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-bolt me-1"></i> Intervention Plan: Noura Abdelrahman
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <strong>Requested by:</strong> Instructor (Dec 26, 2025)<br>
                    <strong>Reason:</strong> Struggling with assignments + missed 2 sessions
                </div>

                <h6>Proposed Actions</h6>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" checked>
                    <label class="form-check-label">Well-being check-in within 24h</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" checked>
                    <label class="form-check-label">Extend deadline for Assignment #3</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox">
                    <label class="form-check-label">1:1 tutoring session (2 hrs)</label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Assigned To</label>
                    <select class="form-select">
                        <option>Sara Ahmed (Student Success)</option>
                        <option>Mohamed Sayed (HR Manager)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deadline</label>
                    <input type="date" class="form-control" value="2025-12-28">
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="followUp">
                    <label class="form-check-label" for="followUp">
                        Schedule follow-up in 3 days
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning">
                    <i class="fas fa-check me-1"></i> Activate Plan
                </button>
            </div>
        </div>
    </div>
</div>

@endsection