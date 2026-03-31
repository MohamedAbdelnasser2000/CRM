@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Review Decisions</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Review Decisions</h4>
            <div class="btn-group">
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-redo me-1"></i> Refresh
                </button>
            </div>
        </div>

        <div class="card-body">
            <!-- Stats Summary -->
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
                            <small>Approved Today</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>To Foundation</small>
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
            </div>

            <!-- Filter Bar -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="pending" selected>Pending Review</option>
                        <option value="approved">Approved</option>
                        <option value="foundation">Needs Foundation</option>
                        <option value="rejected">Rejected</option>
                        <option value="all">All</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Program</label>
                    <select class="form-select">
                        <option value="all">All Programs</option>
                        <option value="python">Python Bootcamp</option>
                        <option value="data">Data Science</option>
                        <option value="web">Frontend Dev</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date Range</label>
                    <input type="text" class="form-control" placeholder="Last 7 days">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-outline-primary w-100">
                        <i class="fas fa-filter me-1"></i> Apply
                    </button>
                </div>
            </div>

            <!-- Pending Decisions Table -->
            <div class="table-responsive">
                <table
                    id="decisionsTable"
                    class="display table table-striped table-hover"
                >
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Screening</th>
                            <th>Live Test</th>
                            <th>Assessor Notes</th>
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
                                    <div>
                                        <strong>Ahmed Samir</strong><br>
                                        <small class="text-muted">ahmed.s@example.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Python Bootcamp</td>
                            <td>
                                <span class="badge bg-warning text-dark">18/25</span><br>
                                <small>✅ Meets criteria</small>
                            </td>
                            <td>
                                <span class="badge bg-success">85%</span><br>
                                <small>Coding: Strong</small>
                            </td>
                            <td>
                                <small>Quick learner, confident. Minor syntax errors but logic sound.</small>
                            </td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                    <i class="fas fa-check-circle me-1"></i> Review
                                </button>
                            </td>
                        </tr>
                        <tr class="table-warning">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <div>
                                        <strong>Noura Abdelrahman</strong><br>
                                        <small class="text-muted">noura.a@example.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Data Science Track</td>
                            <td>
                                <span class="badge bg-warning text-dark">12/25</span><br>
                                <small>⚠️ Needs foundation</small>
                            </td>
                            <td>
                                <span class="badge bg-danger">45%</span><br>
                                <small>MCQ: Weak stats</small>
                            </td>
                            <td>
                                <small>Good attitude but lacks math background. Struggled with probability Qs.</small>
                            </td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                    <i class="fas fa-check-circle me-1"></i> Review
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Recent Decisions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">Recent Decisions</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Program</th>
                                    <th>Decision</th>
                                    <th>Reviewer</th>
                                    <th>Date</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Karim Fawzy</td>
                                    <td>Frontend Dev</td>
                                    <td><span class="badge bg-success">Approved</span></td>
                                    <td>Mohamed Sayed</td>
                                    <td>Dec 26</td>
                                    <td>Strong HTML/CSS skills. Ready for bootcamp.</td>
                                </tr>
                                <tr>
                                    <td>Laila Mahmoud</td>
                                    <td>Python Bootcamp</td>
                                    <td><span class="badge bg-warning text-dark">Needs Foundation</span></td>
                                    <td>Sara Ahmed</td>
                                    <td>Dec 26</td>
                                    <td>Recommended: Programming Fundamentals (2 weeks).</td>
                                </tr>
                                <tr>
                                    <td>Youssef Ali</td>
                                    <td>Data Science</td>
                                    <td><span class="badge bg-danger">Rejected</span></td>
                                    <td>Mohamed Sayed</td>
                                    <td>Dec 25</td>
                                    <td>Lacks basic math. Advised to revisit high school level.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Review & Final Decision -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Final Decision: <strong>Ahmed Samir</strong></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Left Column: Student & Screening Data -->
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-user me-1"></i> Student Profile
                            </div>
                            <div class="card-body">
                                <div class="d-flex mb-3">
                                    <div class="avatar avatar-lg me-3">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Ahmed Samir</h5>
                                        <small class="text-muted">ahmed.s@example.com • +20100...</small><br>
                                        <small>University: Cairo • Year: 3</small>
                                    </div>
                                </div>
                                <hr>
                                <h6>Screening Form Results</h6>
                                <ul class="mb-0">
                                    <li><strong>Academic Year:</strong> Year 3</li>
                                    <li><strong>Coding Experience:</strong> Yes (Python)</li>
                                    <li><strong>Commitment:</strong> 10+ hrs/week</li>
                                    <li><strong>Score:</strong> <span class="badge bg-warning text-dark">18/25</span> → Qualified</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-laptop-code me-1"></i> Live Test Results
                            </div>
                            <div class="card-body">
                                <h6>Python Basics Check (10 min)</h6>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-success" style="width: 85%"></div>
                                </div>
                                <p><strong>Score: 85% (17/20)</strong></p>
                                <ul class="mb-0">
                                    <li>✅ MCQ: 5/5</li>
                                    <li>✅ Coding Q1 (square): Correct</li>
                                    <li>⚠️ Coding Q2 (loop): Minor indentation error</li>
                                    <li>✅ Debugging: Fixed successfully</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Assessment & Decision -->
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-comments me-1"></i> Assessor Notes
                            </div>
                            <div class="card-body">
                                <blockquote class="blockquote mb-0">
                                    <p class="mb-2">"Quick learner, confident in logic. Made minor syntax errors (indentation), but core understanding is solid. Good fit for bootcamp with light mentoring in first week."</p>
                                    <footer class="blockquote-footer">Sara Ahmed, <cite title="Assessor">HR Assessor</cite> — Dec 26, 2025</footer>
                                </blockquote>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-gavel me-1"></i> Final Decision
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Decision <span class="text-danger">*</span></label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="decision" id="approve" value="approved" checked>
                                        <label class="form-check-label" for="approve">
                                            <span class="badge bg-success me-2">✅ Approved</span> Enroll in selected program
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="decision" id="foundation" value="foundation">
                                        <label class="form-check-label" for="foundation">
                                            <span class="badge bg-warning text-dark me-2">⚠️ Needs Foundation</span> Assign to preparatory course
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="decision" id="reject" value="rejected">
                                        <label class="form-check-label" for="reject">
                                            <span class="badge bg-danger me-2">❌ Not Suitable</span> Reject with feedback
                                        </label>
                                    </div>
                                </div>

                                <div id="foundationOptions" class="mb-3 d-none">
                                    <label class="form-label">Suggested Foundation Course</label>
                                    <select class="form-select">
                                        <option>Programming Fundamentals (2 weeks)</option>
                                        <option>Math for Data Science (1 week)</option>
                                        <option>Web Basics (HTML/CSS) (1 week)</option>
                                    </select>
                                </div>

                                <div id="rejectionMessage" class="mb-3 d-none">
                                    <label class="form-label">Rejection Message (to student)</label>
                                    <textarea class="form-control" rows="3" placeholder="Explain kindly and suggest alternatives...">Thank you for your interest. Based on the assessment, we recommend strengthening your programming fundamentals first. We invite you to join our free 'Programming Fundamentals' workshop.</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Internal Notes (Confidential)</label>
                                    <textarea class="form-control" rows="2" placeholder="For HR records only...">Strong candidate. Assign to Mohamed (mentor) for first 2 weeks.</textarea>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="notifySales" checked>
                                    <label class="form-check-label" for="notifySales">
                                        Notify Sales Agent (Ahmed Ali)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="notifyAccounting" checked>
                                    <label class="form-check-label" for="notifyAccounting">
                                        Notify Accounting (for enrollment)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-check-circle me-1"></i> Confirm Decision
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Toggle conditional fields based on decision
    document.querySelectorAll('input[name="decision"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('foundationOptions').classList.add('d-none');
            document.getElementById('rejectionMessage').classList.add('d-none');
            
            if (this.value === 'foundation') {
                document.getElementById('foundationOptions').classList.remove('d-none');
            } else if (this.value === 'rejected') {
                document.getElementById('rejectionMessage').classList.remove('d-none');
            }
        });
    });
</script>
@endsection