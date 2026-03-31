@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Instructors</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-chalkboard me-1"></i> Instructors
            </h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newInstructorModal">
                <i class="fas fa-plus-circle me-1"></i> Add Instructor
            </button>
        </div>

        <div class="card-body">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">8</h5>
                            <small class="text-muted">Active Instructors</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">5</h5>
                            <small>Full-time</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">3</h5>
                            <small>Contractors</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>Awaiting Review</small>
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
                        <option value="inactive">Inactive</option>
                        <option value="all">All</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Employment Type</label>
                    <select class="form-select">
                        <option value="all">All Types</option>
                        <option value="fulltime">Full-time</option>
                        <option value="contractor">Contractor</option>
                    </select>
                </div>
            </div>

            <!-- Instructors Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Instructor</th>
                            <th>Specialization</th>
                            <th>Type</th>
                            <th>Courses</th>
                            <th>Rating</th>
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
                                    <strong>Ali Hassan</strong>
                                </div>
                            </td>
                            <td>Python, Backend</td>
                            <td><span class="badge bg-success">Full-time</span></td>
                            <td>3</td>
                            <td>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star-half-alt text-warning"></i>
                                <small class="ms-1">4.5</small>
                            </td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#instructorDetailsModal">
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
                                    <strong>Sara Ahmed</strong>
                                </div>
                            </td>
                            <td>Data Science</td>
                            <td><span class="badge bg-info">Contractor</span></td>
                            <td>2</td>
                            <td>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <small class="ms-1">4.0</small>
                            </td>
                            <td><span class="badge bg-warning text-dark">Pending Review</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#instructorDetailsModal">
                                    <i class="fas fa-eye me-1"></i> View
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Instructor Requirements -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-check-circle me-1"></i> Instructor Requirements
                </div>
                <div class="card-body">
                    <ul>
                        <li><strong>Technical:</strong> 3+ years experience in specialization</li>
                        <li><strong>Teaching:</strong> Completed "Instructor Training" (ENSKIPA)</li>
                        <li><strong>Soft Skills:</strong> Student rating ≥ 4.0 (after 2 courses)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Instructor Details -->
<div class="modal fade" id="instructorDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Instructor Profile: Ali Hassan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="avatar avatar-xl mb-3">
                            <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                        </div>
                        <h5>Ali Hassan</h5>
                        <p class="text-muted">Senior Python Instructor</p>
                        <div class="alert alert-success">
                            <i class="fas fa-star me-1"></i> Avg. Rating: 4.5 / 5
                        </div>
                    </div>

                    <div class="col-md-8">
                        <h6>Details</h6>
                        <ul>
                            <li><strong>Employment:</strong> Full-time (Since Jan 2024)</li>
                            <li><strong>Specialization:</strong> Python, Django, APIs</li>
                            <li><strong>Education:</strong> MSc Computer Science, AUC</li>
                            <li><strong>Certifications:</strong> AWS, Google Cloud</li>
                        </ul>

                        <h6 class="mt-3">Current Courses</h6>
                        <ul>
                            <li>Python Bootcamp (Cohort 5)</li>
                            <li>Advanced Django (Cohort 2)</li>
                        </ul>

                        <h6 class="mt-3">Student Feedback</h6>
                        <blockquote class="blockquote">
                            <p class="mb-1">"Ali explains complex concepts simply. Always available for help."</p>
                            <footer class="blockquote-footer">Ahmed S., Python Bootcamp</footer>
                        </blockquote>

                        <div class="mt-3">
                            <button class="btn btn-outline-primary me-2">
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>
                            <button class="btn btn-outline-danger">
                                <i class="fas fa-ban me-1"></i> Deactivate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Instructor -->
<div class="modal fade" id="newInstructorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Instructor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" placeholder="e.g., Ali Hassan" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Employment Type <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select type...</option>
                            <option value="fulltime">Full-time</option>
                            <option value="contractor">Contractor</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Specialization <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select...</option>
                            <option>Python</option>
                            <option>Data Science</option>
                            <option>Frontend</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" placeholder="e.g., ali.h@example.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bio / Experience</label>
                    <textarea class="form-control" rows="3" placeholder="e.g., 5 years in backend development..."></textarea>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="trainingCompleted">
                    <label class="form-check-label" for="trainingCompleted">
                        Completed Instructor Training
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Add Instructor
                </button>
            </div>
        </div>
    </div>
</div>

@endsection