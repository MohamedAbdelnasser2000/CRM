@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Student Support Log</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-danger text-white">
            <h4 class="card-title mb-0">
                <i class="fas fa-lock me-1"></i> Student Support Log
            </h4>
            <span class="badge bg-light text-dark">Confidential — HR Access Only</span>
        </div>

        <div class="card-body">
            <!-- Warning Banner -->
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-1"></i>
                <strong>Confidentiality Notice:</strong> This log contains sensitive personal information. 
                Do not share, screenshot, or discuss outside the HR & Student Success team.
            </div>

            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">7</h5>
                            <small class="text-muted">Active Cases</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">3</h5>
                            <small>Financial Support</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>Academic Adjustment</small>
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
            </div>

            <!-- Filter -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="active">Active</option>
                        <option value="resolved">Resolved</option>
                        <option value="all">All</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Support Type</label>
                    <select class="form-select">
                        <option value="all">All Types</option>
                        <option value="financial">Financial</option>
                        <option value="academic">Academic</option>
                        <option value="personal">Personal/Mental Health</option>
                        <option value="technical">Technical (Laptop/Internet)</option>
                    </select>
                </div>
            </div>

            <!-- Log Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Type</th>
                            <th>Opened</th>
                            <th>Last Update</th>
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
                            <td><span class="badge bg-warning text-dark">Family Pressure</span></td>
                            <td>Dec 12, 2025</td>
                            <td>Dec 26, 2025</td>
                            <td><span class="badge bg-warning text-dark">Active</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#supportModal">
                                    <i class="fas fa-eye me-1"></i> View
                                </button>
                            </td>
                        </tr>
                        <tr class="table-info">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Karim Fawzy</strong>
                                </div>
                            </td>
                            <td>Python Bootcamp</td>
                            <td><span class="badge bg-info">Financial Hardship</span></td>
                            <td>Dec 20, 2025</td>
                            <td>Dec 26, 2025</td>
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
        </div>
    </div>
</div>

<!-- Modal: Support Case Details -->
<div class="modal fade" id="supportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content border-danger">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user-lock me-1"></i> Confidential Support Case: Noura Abdelrahman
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
                                <h5>Noura Abdelrahman</h5>
                                <p class="text-muted">Data Science • Week 4</p>
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Family pressuring to quit for med school
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <i class="fas fa-history me-1"></i> Timeline
                            </div>
                            <div class="card-body p-2">
                                <small class="text-muted d-block mb-2">Dec 12 — Initial report (Well-being Check-in)</small>
                                <small class="text-muted d-block mb-2">Dec 18 — Meeting with HR + Academic Coordinator</small>
                                <small class="text-muted d-block">Dec 26 — Follow-up call: Still conflicted</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-danger text-white">
                                <i class="fas fa-file-medical me-1"></i> Support Plan
                            </div>
                            <div class="card-body">
                                <h6>Actions Taken</h6>
                                <ul>
                                    <li>✅ Extended deadline for Assignment #3</li>
                                    <li>✅ Connected with female mentor (Data Scientist, med school dropout)</li>
                                    <li>⏳ Scheduled parent call (Dec 28 — with consent)</li>
                                </ul>

                                <h6 class="mt-3">Confidential Notes (HR Only)</h6>
                                <div class="bg-light p-3 rounded">
                                    <p class="mb-0">
                                        Student fears disappointing parents. Father is doctor. 
                                        Suggested: "ENSKIPA can help you get into health tech — better income than clinic." 
                                        Avoid mentioning in any report to Sales/Accounting.
                                    </p>
                                </div>

                                <h6 class="mt-3">Next Steps</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox">
                                    <label class="form-check-label">Parent meeting (Dec 28)</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox">
                                    <label class="form-check-label">Review progress after Week 5</label>
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">Case Status</label>
                                    <select class="form-select">
                                        <option>Active — Monitoring</option>
                                        <option>Resolved — Closed</option>
                                        <option>Escalated to Management</option>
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
                    <i class="fas fa-save me-1"></i> Save & Update
                </button>
            </div>
        </div>
    </div>
</div>

@endsection