@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Job Opportunities</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-briefcase me-1"></i> Job Opportunities
            </h4>
            <div class="btn-group">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOpportunityModal">
                    <i class="fas fa-plus-circle me-1"></i> Add Opportunity
                </button>
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-sync-alt me-1"></i> Refresh
                </button>
            </div>
        </div>

        <div class="card-body">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">8</h5>
                            <small class="text-muted">Active Opportunities</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">12</h5>
                            <small>Placements This Month</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">5</h5>
                            <small>Partner Companies</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">24</h5>
                            <small>Students Recommended</small>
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
                        <option value="filled">Filled</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Role</label>
                    <select class="form-select">
                        <option value="all">All Roles</option>
                        <option value="developer">Developer</option>
                        <option value="data">Data Analyst</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Company</label>
                    <select class="form-select">
                        <option value="all">All Companies</option>
                        <option value="techcorp">TechCorp</option>
                        <option value="dataventures">DataVentures</option>
                    </select>
                </div>
            </div>

            <!-- Opportunities Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Position</th>
                            <th>Company</th>
                            <th>Role</th>
                            <th>Openings</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td><strong>Junior Python Developer</strong></td>
                            <td>TechCorp</td>
                            <td>Developer</td>
                            <td>3 / 5</td>
                            <td>Jan 15, 2026</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#recommendModal">
                                    <i class="fas fa-user-plus me-1"></i> Recommend
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Data Analyst Intern</strong></td>
                            <td>DataVentures</td>
                            <td>Data Analyst</td>
                            <td>2 / 2</td>
                            <td>Dec 30, 2025</td>
                            <td><span class="badge bg-secondary">Filled</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    Closed
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- How It Works -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-sync-alt me-1"></i> How It Works
                </div>
                <div class="card-body">
                    <ol>
                        <li><strong>Company</strong> posts opportunity with requirements</li>
                        <li><strong>HR</strong> recommends qualified students (auto-suggested)</li>
                        <li><strong>Student</strong> applies → company reviews → interview</li>
                        <li><strong>HR</strong> follows up post-placement</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Opportunity -->
<div class="modal fade" id="addOpportunityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Job Opportunity</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Position Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="e.g., Junior Python Developer" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Company <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select company...</option>
                            <option>TechCorp</option>
                            <option>DataVentures</option>
                            <option>New Partner</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="form-label">Role Type</label>
                        <select class="form-select">
                            <option>Full-time</option>
                            <option selected>Internship</option>
                            <option>Freelance</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Number of Openings</label>
                        <input type="number" class="form-control" value="2">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="form-label">Application Deadline</label>
                        <input type="date" class="form-control" value="2026-01-15">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Start Date</label>
                        <input type="date" class="form-control" value="2026-02-01">
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">Requirements</label>
                    <textarea class="form-control" rows="3" placeholder="e.g., Python, SQL, Git, 1+ projects">- Python proficiency<br>- SQL basics<br>- Completed ENSKIPA Python Bootcamp</textarea>
                </div>

                <div class="mt-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" rows="3" placeholder="e.g., Join our team to build...">Work on real projects with our engineering team. Mentorship provided.</textarea>
                </div>

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="autoRecommend" checked>
                    <label class="form-check-label" for="autoRecommend">
                        Auto-suggest qualified students (based on program & performance)
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Save Opportunity
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Recommend Students -->
<div class="modal fade" id="recommendModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Recommend Students: Junior Python Developer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><strong>Requirements:</strong> Python Bootcamp graduate, GPA ≥ 80%, Mock Interview ≥ 4.0</p>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="selectAll"></th>
                                <th>Student</th>
                                <th>Program</th>
                                <th>GPA</th>
                                <th>Mock Interview</th>
                                <th>Match</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="checkbox" class="student-checkbox" checked></td>
                                <td>Ahmed Samir</td>
                                <td>Python Bootcamp</td>
                                <td>92%</td>
                                <td>4.2 / 5</td>
                                <td><span class="badge bg-success">100%</span></td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="student-checkbox"></td>
                                <td>Omar Fathy</td>
                                <td>Python Bootcamp</td>
                                <td>85%</td>
                                <td>3.8 / 5</td>
                                <td><span class="badge bg-warning text-dark">85%</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-1"></i>
                    Recommended students will receive:
                    <ul class="mb-0 mt-2">
                        <li>✅ Email with job details</li>
                        <li>📝 Application form (pre-filled with ENSKIPA data)</li>
                        <li>🗓 Calendar invite for company info session</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-paper-plane me-1"></i> Recommend (1)
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('selectAll')?.addEventListener('change', function() {
        document.querySelectorAll('.student-checkbox').forEach(cb => {
            cb.checked = this.checked;
        });
    });
</script>
@endsection