@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Schedule Assessments</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Schedule Assessments</h4>
            <div class="btn-group">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bulkScheduleModal">
                    <i class="fas fa-calendar-plus me-1"></i> Bulk Schedule
                </button>
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-sync-alt me-1"></i> Refresh
                </button>
            </div>
        </div>

        <div class="card-body">
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">14</h5>
                            <small class="text-muted">Pending Assessments</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">6</h5>
                            <small>Scheduled Today</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">8</h5>
                            <small>Completed This Week</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>Rescheduled</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="all">All</option>
                        <option value="pending" selected>Pending Assessment</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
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
                    <input type="text" class="form-control" placeholder="Today">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-outline-primary w-100">
                        <i class="fas fa-filter me-1"></i> Apply
                    </button>
                </div>
            </div>

            <!-- Students Table -->
            <div class="table-responsive">
                <table
                    id="assessmentsTable"
                    class="display table table-striped table-hover"
                >
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Screening Score</th>
                            <th>Status</th>
                            <th>Scheduled On</th>
                            <th>Assessor</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="../dist/img/1.jpg" alt="..." class="avatar-img rounded-circle">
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
                                <small class="text-success">✅ Meets criteria</small>
                            </td>
                            <td><span class="badge bg-info text-dark">Pending</span></td>
                            <td>—</td>
                            <td>—</td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                                    <i class="fas fa-calendar-check me-1"></i> Schedule
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="../dist/img/2.jpg" alt="..." class="avatar-img rounded-circle">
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
                                <small class="text-warning">⚠️ Needs foundation</small>
                            </td>
                            <td><span class="badge bg-success">Scheduled</span></td>
                            <td>Dec 27, 2025 · 10:30 AM</td>
                            <td>Mohamed Sayed</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="../dist/img/3.jpg" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <div>
                                        <strong>Karim Fawzy</strong><br>
                                        <small class="text-muted">karim.f@example.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Frontend Development</td>
                            <td>
                                <span class="badge bg-success">22/25</span><br>
                                <small class="text-success">✅ Strong candidate</small>
                            </td>
                            <td><span class="badge bg-secondary">Completed</span></td>
                            <td>Dec 26, 2025 · 2:00 PM</td>
                            <td>Sara Ahmed</td>
                            <td>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye me-1"></i> View Report
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- How It Works -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-info-circle me-2"></i> Assessment Workflow
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <span class="badge bg-primary rounded-circle p-2">1</span>
                        </div>
                        <div>
                            <strong>Student completes Screening Form</strong><br>
                            <small class="text-muted">Score calculated automatically</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <span class="badge bg-primary rounded-circle p-2">2</span>
                        </div>
                        <div>
                            <strong>HR schedules assessment</strong><br>
                            <small class="text-muted">Choose assessor, date, time, and method (Call/Video/In-person)</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <span class="badge bg-primary rounded-circle p-2">3</span>
                        </div>
                        <div>
                            <strong>Automated reminders sent</strong><br>
                            <small class="text-muted">WhatsApp 24h & 1h before + Email confirmation</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Schedule Single Assessment -->
<div class="modal fade" id="scheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Schedule Assessment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Student</label>
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-2">
                            <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                        </div>
                        <strong>Ahmed Samir</strong>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Program</label>
                    <input type="text" class="form-control" value="Python Bootcamp" disabled>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Assessor <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select assessor...</option>
                            <option value="1">Mohamed Sayed (HR)</option>
                            <option value="2">Sara Ahmed (HR)</option>
                            <option value="3">Ali Hassan (Tech Lead)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Method <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="call">Phone Call</option>
                            <option value="video" selected>Video Call (Zoom)</option>
                            <option value="inperson">In-person (Cairo Office)</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" value="2025-12-27" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Time <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" value="10:30" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Duration</label>
                    <select class="form-select">
                        <option>15 minutes</option>
                        <option selected>20 minutes</option>
                        <option>30 minutes</option>
                    </select>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="sendReminder" checked>
                    <label class="form-check-label" for="sendReminder">
                        Send automated reminders (WhatsApp + Email)
                    </label>
                </div>

                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    Student will receive:
                    <ul class="mb-0 mt-2">
                        <li>✅ Confirmation immediately</li>
                        <li>⏰ Reminder 24 hours before</li>
                        <li>🔔 Final alert 1 hour before</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">
                    <i class="fas fa-calendar-check me-1"></i> Confirm Schedule
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Bulk Schedule (for multiple students) -->
<div class="modal fade" id="bulkScheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bulk Schedule Assessments</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Select students and schedule them in sequence (e.g., every 20 mins).</p>
                
                <div class="table-responsive mb-3">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="selectAll"></th>
                                <th>Student</th>
                                <th>Program</th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="checkbox" class="student-checkbox" checked></td>
                                <td>Ahmed Samir</td>
                                <td>Python Bootcamp</td>
                                <td>18/25</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="student-checkbox"></td>
                                <td>Laila Mahmoud</td>
                                <td>Data Science</td>
                                <td>20/25</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="student-checkbox"></td>
                                <td>Youssef Ali</td>
                                <td>Frontend Dev</td>
                                <td>16/25</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Start Date & Time</label>
                        <div class="input-group">
                            <input type="date" class="form-control" value="2025-12-28">
                            <input type="time" class="form-control" value="09:00">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Interval</label>
                        <select class="form-select">
                            <option>15 minutes</option>
                            <option selected>20 minutes</option>
                            <option>30 minutes</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Assessor</label>
                        <select class="form-select">
                            <option>Mohamed Sayed (HR)</option>
                            <option selected>Sara Ahmed (HR)</option>
                            <option>Ali Hassan (Tech)</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">
                    <i class="fas fa-calendar-plus me-1"></i> Schedule 3 Students
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Select all checkbox
    document.getElementById('selectAll')?.addEventListener('change', function() {
        document.querySelectorAll('.student-checkbox').forEach(cb => {
            cb.checked = this.checked;
        });
    });
</script>
@endsection