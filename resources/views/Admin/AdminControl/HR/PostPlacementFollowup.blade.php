@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Post-Placement Follow-up</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-redo-alt me-1"></i> Post-Placement Follow-up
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
                            <h5 class="mb-1">18</h5>
                            <small class="text-muted">Placed Graduates</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">12</h5>
                            <small>30-Day Follow-up</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">6</h5>
                            <small>60-Day Follow-up</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">3</h5>
                            <small>90-Day Completed</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Follow-up Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Company</th>
                            <th>Role</th>
                            <th>Placed On</th>
                            <th>30-Day</th>
                            <th>60-Day</th>
                            <th>90-Day</th>
                            <th>Current Status</th>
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
                                    <strong>Ahmed Samir</strong>
                                </div>
                            </td>
                            <td>TechCorp</td>
                            <td>Junior Developer</td>
                            <td>Dec 1, 2025</td>
                            <td><span class="badge bg-success">✅ Done</span></td>
                            <td><span class="badge bg-warning text-dark">Due Jan 30</span></td>
                            <td>—</td>
                            <td><span class="badge bg-success">Placed</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-phone me-1"></i> Call Now
                                </button>
                            </td>
                        </tr>
                        <tr class="table-danger">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Noura Abdelrahman</strong>
                                </div>
                            </td>
                            <td>DataVentures</td>
                            <td>Data Analyst</td>
                            <td>Nov 15, 2025</td>
                            <td><span class="badge bg-success">✅ Done</span></td>
                            <td><span class="badge bg-success">✅ Done</span></td>
                            <td><span class="badge bg-danger">⚠️ At Risk</span></td>
                            <td><span class="badge bg-warning text-dark">Considering Quit</span></td>
                            <td>
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#interventionModal">
                                    <i class="fas fa-bolt me-1"></i> Urgent
                                </button>
                            </td>
                        </tr>
                        <tr class="table-success">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Karim Fawzy</strong>
                                </div>
                            </td>
                            <td>StartupXYZ</td>
                            <td>Frontend Dev</td>
                            <td>Oct 20, 2025</td>
                            <td><span class="badge bg-success">✅ Done</span></td>
                            <td><span class="badge bg-success">✅ Done</span></td>
                            <td><span class="badge bg-success">✅ Done</span></td>
                            <td><span class="badge bg-success">Successful</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    Completed
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Follow-up Process -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-calendar-check me-1"></i> Follow-up Process
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h6><i class="fas fa-calendar-day me-1"></i> Day 30</h6>
                            <ul class="mb-0">
                                <li>How is the onboarding?</li>
                                <li>Any challenges with team?</li>
                                <li>Rate your role (1–5)</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-calendar-week me-1"></i> Day 60</h6>
                            <ul class="mb-0">
                                <li>Are you getting mentorship?</li>
                                <li>Do you need upskilling?</li>
                                <li>Salary expectations met?</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-calendar-alt me-1"></i> Day 90</h6>
                            <ul class="mb-0">
                                <li>Would you recommend ENSKIPA?</li>
                                <li>What could we improve?</li>
                                <li>Open to refer friends?</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Urgent Intervention -->
<div class="modal fade" id="interventionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-danger">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-1"></i> Urgent Follow-up Required</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <h5><i class="fas fa-user-injured me-1"></i> Student at Risk</h5>
                    <p><strong>Noura Abdelrahman</strong> reported:</p>
                    <ul>
                        <li>"Feeling overwhelmed with SQL tasks"</li>
                        <li>"Team doesn't provide enough guidance"</li>
                        <li>"Considering quitting to join another offer"</li>
                    </ul>
                </div>

                <h6>Proposed Actions</h6>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" checked>
                    <label class="form-check-label">Immediate call from HR (within 24h)</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" checked>
                    <label class="form-check-label">Connect with TechCorp mentor (Ali Hassan)</label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox">
                    <label class="form-check-label">Offer free SQL refresher session</label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Assigned To</label>
                    <select class="form-select">
                        <option>Mohamed Sayed (HR Manager)</option>
                        <option selected>Sara Ahmed (Placement Officer)</option>
                    </select>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-lock me-1"></i> <strong>Confidential</strong>: This case is visible only to HR and Placement team.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger">
                    <i class="fas fa-bolt me-1"></i> Activate Intervention
                </button>
            </div>
        </div>
    </div>
</div>

@endsection