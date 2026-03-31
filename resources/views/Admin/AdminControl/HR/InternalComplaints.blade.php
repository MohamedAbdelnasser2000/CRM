@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Internal Complaints</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-danger text-white">
            <h4 class="card-title mb-0">
                <i class="fas fa-exclamation-triangle me-1"></i> Internal Complaints
            </h4>
            <span class="badge bg-light text-dark">Confidential</span>
        </div>

        <div class="card-body">
            <!-- Warning Banner -->
            <div class="alert alert-danger">
                <i class="fas fa-lock me-1"></i>
                <strong>Confidentiality Notice:</strong> All complaints are handled with strict confidentiality. 
                Retaliation is prohibited and will result in disciplinary action.
            </div>

            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small class="text-muted">New</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">3</h5>
                            <small>In Progress</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">5</h5>
                            <small>Resolved</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">1</h5>
                            <small>Closed</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Complaints Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Complainant</th>
                            <th>Against</th>
                            <th>Type</th>
                            <th>Submitted</th>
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
                                    <strong>Laila Mahmoud</strong>
                                </div>
                            </td>
                            <td>Ahmed Ali</td>
                            <td><span class="badge bg-warning text-dark">Workplace Behavior</span></td>
                            <td>Dec 24, 2025</td>
                            <td><span class="badge bg-warning text-dark">In Progress</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#complaintModal">
                                    <i class="fas fa-eye me-1"></i> View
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
                            <td>—</td>
                            <td><span class="badge bg-danger">Harassment</span></td>
                            <td>Dec 26, 2025</td>
                            <td><span class="badge bg-danger">Urgent</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#complaintModal">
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

<!-- Modal: Complaint Details -->
<div class="modal fade" id="complaintModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-danger">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user-lock me-1"></i> Confidential Complaint
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <div class="avatar avatar-xl mb-2">
                                    <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                </div>
                                <h5>Laila Mahmoud</h5>
                                <p class="text-muted">Sales Agent • Dec 24, 2025</p>
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Against: Ahmed Ali (Sales Manager)
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-danger text-white">
                                <i class="fas fa-file-medical me-1"></i> Complaint Details
                            </div>
                            <div class="card-body">
                                <h6>Type</h6>
                                <p><span class="badge bg-warning text-dark">Workplace Behavior</span></p>

                                <h6 class="mt-3">Description</h6>
                                <div class="bg-light p-3 rounded">
                                    <p class="mb-0">
                                        "During team meeting on Dec 22, Ahmed raised his voice and criticized my performance 
                                        in front of colleagues. He said 'You're the weakest link in the team' and refused to 
                                        listen to my explanation."
                                    </p>
                                </div>

                                <h6 class="mt-3">Evidence</h6>
                                <ul>
                                    <li>Witness: Omar Hassan (Team Lead)</li>
                                    <li>Email chain (attached)</li>
                                </ul>

                                <h6 class="mt-3">Investigation Status</h6>
                                <div class="progress mb-2" style="height:6px;">
                                    <div class="progress-bar bg-warning" style="width: 60%"></div>
                                </div>
                                <small>Interviewed complainant (Dec 25) • Scheduled with accused (Dec 27)</small>

                                <div class="mt-3">
                                    <label class="form-label">Next Steps</label>
                                    <select class="form-select">
                                        <option>Interview witnesses</option>
                                        <option>Schedule mediation session</option>
                                        <option>Prepare final report</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger">
                    <i class="fas fa-save me-1"></i> Update Status
                </button>
            </div>
        </div>
    </div>
</div>

@endsection