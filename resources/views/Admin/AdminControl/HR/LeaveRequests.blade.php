@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Leave Requests</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-plane-departure me-1"></i> Leave Requests
            </h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newLeaveModal">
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
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>Approved</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">1</h5>
                            <small>Rejected</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">3</h5>
                            <small>On Leave</small>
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
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="all">All</option>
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

            <!-- Leave Requests Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Staff Member</th>
                            <th>Type</th>
                            <th>Period</th>
                            <th>Days</th>
                            <th>Reason</th>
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
                                    <strong>Sara Mahmoud</strong>
                                </div>
                            </td>
                            <td>Vacation</td>
                            <td>Dec 25 – Dec 30</td>
                            <td>5</td>
                            <td>Family trip</td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-check me-1"></i> Approve
                                </button>
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-times me-1"></i> Reject
                                </button>
                            </td>
                        </tr>
                        <tr class="table-success">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Ahmed Ali</strong>
                                </div>
                            </td>
                            <td>Sick Leave</td>
                            <td>Dec 20 – Dec 22</td>
                            <td>2</td>
                            <td>Flu</td>
                            <td><span class="badge bg-success">Approved</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    Approved
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: New Leave Request -->
<div class="modal fade" id="newLeaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Leave Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Staff Member <span class="text-danger">*</span></label>
                    <select class="form-select" required>
                        <option value="">Select staff...</option>
                        <option>Mohamed Sayed (HR)</option>
                        <option>Ahmed Ali (Sales)</option>
                        <option>Sara Mahmoud (Accounting)</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Leave Type <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select type...</option>
                            <option>Vacation</option>
                            <option>Sick Leave</option>
                            <option>Emergency</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Days <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" value="1" min="1" required>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" value="{{ now()->addDays(2)->format('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Reason <span class="text-danger">*</span></label>
                    <textarea class="form-control" rows="2" placeholder="e.g., Family trip to Alexandria" required></textarea>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="attachDocument">
                    <label class="form-check-label" for="attachDocument">
                        Attach supporting document (e.g., medical note)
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

@endsection