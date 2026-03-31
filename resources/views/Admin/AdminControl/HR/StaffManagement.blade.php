@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Staff Management</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-users-cog me-1"></i> Staff Management
            </h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newStaffModal">
                <i class="fas fa-plus-circle me-1"></i> Add Staff
            </button>
        </div>

        <div class="card-body">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">24</h5>
                            <small class="text-muted">Total Staff</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">18</h5>
                            <small>Active</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">4</h5>
                            <small>On Leave</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>Inactive</small>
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
                        <option value="accounting">Accounting</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="all">All</option>
                    </select>
                </div>
            </div>

            <!-- Staff Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Staff Member</th>
                            <th>Position</th>
                            <th>Department</th>
                            <th>Join Date</th>
                            <th>Contract</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Mohamed Sayed</strong>
                                </div>
                            </td>
                            <td>HR Manager</td>
                            <td>HR</td>
                            <td>Jan 1, 2024</td>
                            <td>Full-time</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#staffDetailsModal">
                                    <i class="fas fa-eye me-1"></i> View
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Ahmed Ali</strong>
                                </div>
                            </td>
                            <td>Sales Manager</td>
                            <td>Sales</td>
                            <td>Mar 15, 2024</td>
                            <td>Full-time</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#staffDetailsModal">
                                    <i class="fas fa-eye me-1"></i> View
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Sara Mahmoud</strong>
                                </div>
                            </td>
                            <td>Accountant</td>
                            <td>Accounting</td>
                            <td>Jun 10, 2024</td>
                            <td>Full-time</td>
                            <td><span class="badge bg-warning text-dark">On Leave</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#staffDetailsModal">
                                    <i class="fas fa-eye me-1"></i> View
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Staff Details -->
<div class="modal fade" id="staffDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Staff Profile: Mohamed Sayed</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="avatar avatar-xl mb-3">
                            <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                        </div>
                        <h5>Mohamed Sayed</h5>
                        <p class="text-muted">HR Manager • Super Admin</p>
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary">
                                <i class="fas fa-envelope me-1"></i> Email
                            </button>
                            <button class="btn btn-outline-secondary">
                                <i class="fas fa-phone me-1"></i> Call
                            </button>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <h6>Personal Information</h6>
                        <ul>
                            <li><strong>ID:</strong> EMP-001</li>
                            <li><strong>Email:</strong> mohamed.sayed@enskipa.com</li>
                            <li><strong>Phone:</strong> +20100...</li>
                            <li><strong>Address:</strong> Cairo, Egypt</li>
                        </ul>

                        <h6 class="mt-3">Employment</h6>
                        <ul>
                            <li><strong>Department:</strong> HR</li>
                            <li><strong>Position:</strong> HR Manager</li>
                            <li><strong>Join Date:</strong> Jan 1, 2024</li>
                            <li><strong>Contract Type:</strong> Full-time</li>
                            <li><strong>Salary:</strong> **** EGP (Confidential)</li>
                        </ul>

                        <h6 class="mt-3">Performance</h6>
                        <div class="progress mb-2" style="height:6px;">
                            <div class="progress-bar bg-success" style="width: 95%"></div>
                        </div>
                        <small>Q4 2025: Excellent (95/100)</small>

                        <div class="mt-3">
                            <button class="btn btn-outline-primary me-2">
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>
                            <button class="btn btn-outline-danger">
                                <i class="fas fa-user-times me-1"></i> Terminate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Staff -->
<div class="modal fade" id="newStaffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Staff Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" placeholder="e.g., Mohamed Sayed" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Department <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select department...</option>
                            <option value="hr">HR</option>
                            <option value="sales">Sales</option>
                            <option value="accounting">Accounting</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Position <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="e.g., HR Manager" required>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="form-label">Join Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contract Type</label>
                        <select class="form-select">
                            <option>Full-time</option>
                            <option>Part-time</option>
                            <option>Internship</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" placeholder="e.g., name@enskipa.com" required>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="createUserAccount">
                    <label class="form-check-label" for="createUserAccount">
                        Create system user account
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Add Staff
                </button>
            </div>
        </div>
    </div>
</div>

@endsection