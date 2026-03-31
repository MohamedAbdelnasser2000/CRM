@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Well-being Check-ins</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Well-being Check-ins</h4>
            <div class="btn-group">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newCheckinModal">
                    <i class="fas fa-plus-circle me-1"></i> New Check-in
                </button>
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
                            <h5 class="mb-1">18</h5>
                            <small class="text-muted">Due This Week</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">12</h5>
                            <small>Completed</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">4</h5>
                            <small>At Risk</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>Intervention Active</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="due" selected>Due This Week</option>
                        <option value="completed">Completed</option>
                        <option value="overdue">Overdue</option>
                        <option value="at-risk">At Risk</option>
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
                    <label class="form-label">Assigned To</label>
                    <select class="form-select">
                        <option value="me" selected>Me (Sara Ahmed)</option>
                        <option value="all">All Officers</option>
                        <option value="mohamed">Mohamed Sayed</option>
                    </select>
                </div>
            </div>

            <!-- Check-ins Table -->
            <div class="table-responsive">
                <table
                    id="checkinsTable"
                    class="display table table-striped table-hover"
                >
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Last Check-in</th>
                            <th>Next Due</th>
                            <th>Mood</th>
                            <th>Flags</th>
                            <th>Assigned To</th>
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
                                        <strong>Noura Abdelrahman</strong><br>
                                        <small class="text-muted">noura.a@example.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Data Science Track</td>
                            <td>Dec 12, 2025</td>
                            <td><span class="text-danger fw-bold">Today</span></td>
                            <td>
                                <i class="fas fa-meh text-warning me-1"></i> 😐 Neutral
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">Academic Stress</span>
                            </td>
                            <td>Sara Ahmed</td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#checkinModal">
                                    <i class="fas fa-heart me-1"></i> Check-in
                                </button>
                            </td>
                        </tr>
                        <tr class="table-danger">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <div>
                                        <strong>Karim Fawzy</strong><br>
                                        <small class="text-muted">karim.f@example.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Python Bootcamp</td>
                            <td>Dec 5, 2025</td>
                            <td><span class="text-danger fw-bold">3 days overdue</span></td>
                            <td>
                                <i class="fas fa-frown text-danger me-1"></i> 😞 Low
                            </td>
                            <td>
                                <span class="badge bg-danger">Financial</span>
                                <span class="badge bg-warning text-dark">Absent ×2</span>
                            </td>
                            <td>Sara Ahmed</td>
                            <td>
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#interventionModal">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Urgent
                                </button>
                            </td>
                        </tr>
                        <tr class="table-success">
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
                            <td>Dec 20, 2025</td>
                            <td>Jan 3, 2026</td>
                            <td>
                                <i class="fas fa-smile text-success me-1"></i> 😊 Good
                            </td>
                            <td>—</td>
                            <td>Sara Ahmed</td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    Done
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Risk Indicators Guide -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-exclamation-triangle me-2"></i> Risk Indicators (Auto-Flagged)
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h6><i class="fas fa-calendar-times text-warning me-1"></i> Attendance</h6>
                            <ul class="mb-0">
                                <li>2+ consecutive absences</li>
                                <li>Missed live session without notice</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-tasks text-warning me-1"></i> Performance</h6>
                            <ul class="mb-0">
                                <li>2+ failed assignments</li>
                                <li>No submission for 5 days</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-comment-dots text-warning me-1"></i> Communication</h6>
                            <ul class="mb-0">
                                <li>No response to 3+ messages</li>
                                <li>Expressed frustration in chat</li>
                            </ul>
                        </div>
                    </div>
                    <div class="alert alert-light mt-3 mb-0">
                        <i class="fas fa-robot me-1"></i> System auto-flags students — but final assessment is always human.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: New Well-being Check-in -->
<div class="modal fade" id="newCheckinModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Schedule New Check-in</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Student <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Search student...</option>
                            <option>Noura Abdelrahman (Data Science)</option>
                            <option>Karim Fawzy (Python)</option>
                            <option>Ahmed Samir (Python)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Assigned Officer <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select officer...</option>
                            <option selected>Sara Ahmed (Me)</option>
                            <option>Mohamed Sayed</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="form-label">Check-in Type</label>
                        <select class="form-select">
                            <option>Routine (Every 14 days)</option>
                            <option>Follow-up (After concern)</option>
                            <option>Post-Intervention</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Preferred Method</label>
                        <select class="form-select">
                            <option>WhatsApp Call</option>
                            <option>Video Call</option>
                            <option>In-person (Cairo Office)</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">Schedule</label>
                    <div class="input-group">
                        <input type="date" class="form-control" value="2025-12-27">
                        <input type="time" class="form-control" value="15:30">
                    </div>
                </div>

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="sendReminder" checked>
                    <label class="form-check-label" for="sendReminder">
                        Send reminder 1 hour before (WhatsApp)
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">
                    <i class="fas fa-calendar-check me-1"></i> Schedule Check-in
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Conduct Check-in -->
<div class="modal fade" id="checkinModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Well-being Check-in: <strong>Noura Abdelrahman</strong></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Left: Student Info & History -->
                    <div class="col-md-5">
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-user me-1"></i> Student Profile
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <div class="avatar avatar-xl">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <h5 class="mt-2">Noura Abdelrahman</h5>
                                    <p class="text-muted">Data Science Track • Week 3</p>
                                </div>
                                <hr>
                                <h6>Recent Activity</h6>
                                <ul class="mb-0">
                                    <li><i class="fas fa-check-circle text-success me-1"></i> Assignment #2: Submitted</li>
                                    <li><i class="fas fa-times-circle text-danger me-1"></i> Missed Live Session (Dec 24)</li>
                                    <li><i class="fas fa-comment text-info me-1"></i> Asked Q in Discord: "How to revise probability?"</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-history me-1"></i> Previous Check-ins
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <small class="text-muted">Dec 12, 2025 — Sara Ahmed</small>
                                    <p class="mb-1"><i class="fas fa-meh text-warning me-1"></i> 😐 Neutral</p>
                                    <blockquote class="blockquote mb-0">
                                        <p class="mb-1">"Feeling overwhelmed with stats module. Family is pressuring to focus on med school."</p>
                                        <footer class="blockquote-footer">Plan: Offer 1:1 tutoring + talk to parents.</footer>
                                    </blockquote>
                                </div>
                                <div>
                                    <small class="text-muted">Nov 28, 2025 — Sara Ahmed</small>
                                    <p class="mb-1"><i class="fas fa-smile text-success me-1"></i> 😊 Good</p>
                                    <blockquote class="blockquote mb-0">
                                        <p class="mb-1">"Loving the Python intro! Excited for projects."</p>
                                    </blockquote>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Check-in Form -->
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-heartbeat me-1"></i> Today's Check-in
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">How are you feeling? <span class="text-danger">*</span></label>
                                    <div class="d-flex gap-3">
                                        <button type="button" class="btn btn-outline-success rounded-circle" style="width:50px; height:50px;">
                                            <i class="fas fa-smile fa-2x"></i>
                                            <small class="d-block">😊 Good</small>
                                        </button>
                                        <button type="button" class="btn btn-outline-warning rounded-circle active" style="width:50px; height:50px;">
                                            <i class="fas fa-meh fa-2x"></i>
                                            <small class="d-block">😐 Neutral</small>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger rounded-circle" style="width:50px; height:50px;">
                                            <i class="fas fa-frown fa-2x"></i>
                                            <small class="d-block">😞 Low</small>
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">What’s going well? (Optional)</label>
                                    <textarea class="form-control" rows="2" placeholder="e.g., I enjoyed the last project...">Enjoyed the pandas workshop. Tutor was helpful.</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Any challenges? (Confidential) <span class="text-danger">*</span></label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="academic">
                                        <label class="form-check-label" for="academic">Academic (e.g., difficult module)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="financial">
                                        <label class="form-check-label" for="financial">Financial (e.g., payment stress)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="personal">
                                        <label class="form-check-label" for="personal">Personal (e.g., family, health)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="technical">
                                        <label class="form-check-label" for="technical">Technical (e.g., laptop, internet)</label>
                                    </div>
                                    <textarea class="form-control mt-2" rows="3" placeholder="Please share details (will not be shared with instructors):">Still struggling with probability. Family wants me to quit and focus on med school prep. Feeling torn.</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Support Needed? <span class="text-danger">*</span></label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="tutoring">
                                        <label class="form-check-label" for="tutoring">1:1 Tutoring Session</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="counseling">
                                        <label class="form-check-label" for="counseling">Career Counseling</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="paymentPlan">
                                        <label class="form-check-label" for="paymentPlan">Payment Plan Adjustment</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="break">
                                        <label class="form-check-label" for="break">Short Break (1-2 weeks)</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Internal Notes (Confidential — HR Only)</label>
                                    <textarea class="form-control" rows="2" placeholder="For HR records only...">Family pressure is serious. Consider involving Academic Coordinator for academic flexibility. Avoid mentioning in reports to Sales/Accounting.</textarea>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="scheduleNext">
                                    <label class="form-check-label" for="scheduleNext">
                                        Schedule next check-in in 14 days
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <div class="btn-group">
                    <button type="button" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Save & Close
                    </button>
                    <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-flag me-1"></i> Flag for Intervention</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-envelope me-1"></i> Send Support Resources</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Urgent Intervention -->
<div class="modal fade" id="interventionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-danger">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-1"></i> Urgent Intervention Required</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <h5><i class="fas fa-user-injured me-1"></i> Student at High Risk</h5>
                    <p><strong>Karim Fawzy</strong> shows multiple risk indicators:</p>
                    <ul>
                        <li>2+ absences</li>
                        <li>Low mood in last check-in</li>
                        <li>Financial concerns reported</li>
                    </ul>
                </div>

                <h6>Proposed Intervention Plan</h6>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="intervention1" checked>
                    <label class="form-check-label" for="intervention1">
                        Immediate call from Student Success Officer (within 24h)
                    </label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="intervention2" checked>
                    <label class="form-check-label" for="intervention2">
                        Offer partial scholarship or payment plan
                    </label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="intervention3">
                    <label class="form-check-label" for="intervention3">
                        Connect with mentor (graduated student in same field)
                    </label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="intervention4">
                    <label class="form-check-label" for="intervention4">
                        Pause access for 1 week (to avoid falling further behind)
                    </label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Assigned To</label>
                    <select class="form-select">
                        <option>Sara Ahmed (Me)</option>
                        <option>Mohamed Sayed (HR Manager)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deadline</label>
                    <input type="date" class="form-control" value="2025-12-28">
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-lock me-1"></i> <strong>Confidential</strong>: This intervention log is visible only to HR and Student Success team.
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

@section('scripts')
<script>
    // Mood selection
    document.querySelectorAll('.btn-outline-success, .btn-outline-warning, .btn-outline-danger').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.btn-outline-success, .btn-outline-warning, .btn-outline-danger').forEach(b => {
                b.classList.remove('active');
            });
            this.classList.add('active');
        });
    });
</script>
@endsection