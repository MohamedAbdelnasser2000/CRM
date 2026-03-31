@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">CV Review & Feedback</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-file-alt me-1"></i> CV Review & Feedback
            </h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal">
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
                            <small class="text-muted">Pending Review</small>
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
                            <small>Revisions Requested</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">3</h5>
                            <small>Approved</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CVs Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th>Feedback</th>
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
                            <td>Python Bootcamp</td>
                            <td>Dec 25, 2025</td>
                            <td><span class="badge bg-warning text-dark">In Review</span></td>
                            <td>—</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                    <i class="fas fa-edit me-1"></i> Review
                                </button>
                            </td>
                        </tr>
                        <tr class="table-success">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Noura Abdelrahman</strong>
                                </div>
                            </td>
                            <td>Data Science</td>
                            <td>Dec 20, 2025</td>
                            <td><span class="badge bg-success">Approved</span></td>
                            <td>5 comments</td>
                            <td>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye me-1"></i> View
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- CV Best Practices -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-lightbulb me-1"></i> CV Best Practices
                </div>
                <div class="card-body">
                    <ul>
                        <li><strong>Length:</strong> 1 page max for juniors</li>
                        <li><strong>Projects:</strong> Focus on ENSKIPA projects + GitHub links</li>
                        <li><strong>Skills:</strong> Be specific (e.g., "Pandas, NumPy" not "Data Tools")</li>
                        <li><strong>Avoid:</strong> Photos, birth date, irrelevant hobbies</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: CV Review -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">CV Review: Ahmed Samir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <!-- PDF Viewer Simulation -->
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-file-pdf me-1"></i> CV Preview (Page 1 of 1)
                            </div>
                            <div class="card-body bg-light p-3">
                                <div class="border rounded p-3 bg-white" style="min-height: 500px;">
                                    <h5 class="text-center mb-4">Ahmed Samir</h5>
                                    <p class="text-muted text-center">Python Developer | +20100... | ahmed.s@example.com</p>
                                    <hr>
                                    
                                    <h6>Education</h6>
                                    <p>BSc Computer Science, Cairo University (2022–2026)</p>
                                    
                                    <h6 class="mt-3">Projects</h6>
                                    <div class="mb-2">
                                        <strong>ENSKIPA E-commerce Project</strong> 
                                        <span class="badge bg-info">Python, Django, PostgreSQL</span><br>
                                        <small>Developed a full-stack e-commerce site with payment integration.</small>
                                    </div>
                                    <div>
                                        <strong>Data Analysis Project</strong> 
                                        <span class="badge bg-info">Pandas, Matplotlib</span><br>
                                        <small>Analyzed sales data and created interactive dashboards.</small>
                                    </div>
                                    
                                    <h6 class="mt-3">Skills</h6>
                                    <p>Python, SQL, HTML/CSS, JavaScript, Git</p>
                                    
                                    <div class="position-absolute" style="top: 120px; right: 40px;">
                                        <button class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-plus me-1"></i> Add Comment
                                        </button>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-comments me-1"></i> Feedback Panel
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Overall Rating</label>
                                    <select class="form-select">
                                        <option>Needs Work</option>
                                        <option selected>Good — Minor Revisions</option>
                                        <option>Excellent</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Strengths</label>
                                    <textarea class="form-control" rows="2" placeholder="e.g., Clear structure, relevant projects">Good project selection. Technical skills well listed.</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Suggestions</label>
                                    <textarea class="form-control" rows="3" placeholder="e.g., Add GitHub links, quantify achievements">- Add GitHub links for projects<br>- Quantify impact: 'improved performance by 30%'<br>- Remove 'Photoshop' (not relevant)</textarea>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="approved">
                                    <label class="form-check-label" for="approved">
                                        <strong>✅ Approve CV</strong> (Ready for job applications)
                                    </label>
                                </div>

                                <div class="alert alert-info">
                                    <i class="fas fa-paper-plane me-1"></i>
                                    Feedback will be sent to student with annotated PDF.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-paper-plane me-1"></i> Send Feedback
                </button>
            </div>
        </div>
    </div>
</div>

@endsection