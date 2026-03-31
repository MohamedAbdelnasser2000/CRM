@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Mock Interviews</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-user-tie me-1"></i> Mock Interviews
            </h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                <i class="fas fa-calendar-plus me-1"></i> Schedule Interview
            </button>
        </div>

        <div class="card-body">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">12</h5>
                            <small class="text-muted">Scheduled</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">8</h5>
                            <small>Completed</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">3</h5>
                            <small>Pending Feedback</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">5</h5>
                            <small>Top Performers</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="upcoming">Upcoming</option>
                        <option value="completed">Completed</option>
                        <option value="all">All</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Program</label>
                    <select class="form-select">
                        <option value="all">All Programs</option>
                        <option value="python">Python Bootcamp</option>
                        <option value="data">Data Science</option>
                    </select>
                </div>
            </div>

            <!-- Interviews Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Interviewer</th>
                            <th>Date & Time</th>
                            <th>Duration</th>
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
                                    <strong>Ahmed Samir</strong>
                                </div>
                            </td>
                            <td>Python Bootcamp</td>
                            <td>Mohamed Sayed (HR)</td>
                            <td>Dec 27, 2025 · 2:00 PM</td>
                            <td>45 min</td>
                            <td><span class="badge bg-warning text-dark">Scheduled</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" title="Join Interview">
                                    <i class="fas fa-video me-1"></i> Join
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
                            <td>Sara Ahmed (HR)</td>
                            <td>Dec 26, 2025 · 11:00 AM</td>
                            <td>50 min</td>
                            <td><span class="badge bg-success">Completed</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#feedbackModal">
                                    <i class="fas fa-file-alt me-1"></i> View Report
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Interview Structure -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-list-ol me-1"></i> Interview Structure
                </div>
                <div class="card-body">
                    <ol>
                        <li><strong>Introduction (5 min)</strong>: Self-presentation</li>
                        <li><strong>Technical Q&A (20 min)</strong>: Coding, concepts</li>
                        <li><strong>Behavioral (15 min)</strong>: Teamwork, challenges</li>
                        <li><strong>Feedback (10 min)</strong>: Live review</li>
                    </ol>
                    <div class="alert alert-light mb-0 mt-3">
                        <i class="fas fa-video me-1"></i> All interviews are recorded (with consent) for student review.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Schedule Interview -->
<div class="modal fade" id="scheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Schedule Mock Interview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Student <span class="text-danger">*</span></label>
                    <select class="form-select" required>
                        <option value="">Select student...</option>
                        <option>Ahmed Samir (Python)</option>
                        <option>Noura Abdelrahman (Data)</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Interviewer <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option>Mohamed Sayed (HR)</option>
                            <option selected>Sara Ahmed (HR)</option>
                            <option>Ali Hassan (Tech Lead)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Duration</label>
                        <select class="form-select">
                            <option>45 minutes</option>
                            <option selected>50 minutes</option>
                            <option>60 minutes</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" value="2025-12-27" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Time <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" value="14:00" required>
                    </div>
                </div>

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="recordInterview" checked>
                    <label class="form-check-label" for="recordInterview">
                        Record session (for student review)
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="sendReminder" checked>
                    <label class="form-check-label" for="sendReminder">
                        Send reminders (24h & 1h before)
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">
                    <i class="fas fa-calendar-check me-1"></i> Confirm
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Feedback Report -->
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mock Interview Report: Noura Abdelrahman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <div class="avatar avatar-xl mb-2">
                                    <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                </div>
                                <h5>Noura Abdelrahman</h5>
                                <p class="text-muted">Data Science • Dec 26, 2025</p>
                                <div class="alert alert-success">
                                    <i class="fas fa-star me-1"></i> Overall: 4.2 / 5
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <i class="fas fa-chart-bar me-1"></i> Skill Assessment
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <small>Technical Skills</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-success" style="width: 80%"></div>
                                    </div>
                                    <small class="float-end">4.0 / 5</small>
                                </div>
                                <div class="mb-3">
                                    <small>Communication</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-success" style="width: 90%"></div>
                                    </div>
                                    <small class="float-end">4.5 / 5</small>
                                </div>
                                <div>
                                    <small>Confidence</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                                    </div>
                                    <small class="float-end">3.0 / 5</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-comments me-1"></i> Detailed Feedback
                            </div>
                            <div class="card-body">
                                <h6>Strengths</h6>
                                <ul>
                                    <li>Excellent explanation of pandas operations</li>
                                    <li>Clear communication, good eye contact</li>
                                    <li>Strong problem-solving approach</li>
                                </ul>

                                <h6 class="mt-3">Areas for Improvement</h6>
                                <ul>
                                    <li>Practice answering "Tell me about yourself" concisely</li>
                                    <li>Work on confidence in technical explanations (hesitated on SQL join types)</li>
                                </ul>

                                <h6 class="mt-3">Recorded Session</h6>
                                <div class="alert alert-info">
                                    <i class="fas fa-video me-1"></i> 
                                    <a href="#" class="text-dark">Download recording</a> (password: student's ID)
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">Next Steps</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" checked>
                                        <label class="form-check-label">Schedule 2nd mock interview (after 2 weeks practice)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox">
                                        <label class="form-check-label">Recommend to "Confidence Building" workshop</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-paper-plane me-1"></i> Send to Student
                </button>
            </div>
        </div>
    </div>
</div>

@endsection