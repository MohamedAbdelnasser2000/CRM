@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active">My Dashboard</li>
@endsection

@section('content')

<div class="col-md-12">
    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="newLeadsCount">5</span></h5>
                    <small class="text-muted">New Leads</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="callsToday">8</span></h5>
                    <small>Calls Today</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="qualifiedLeads">3</span></h5>
                    <small>Qualified Leads</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="pendingFollowup">2</span></h5>
                    <small>Pending Follow-up</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Goal -->
    <div class="alert alert-info d-flex align-items-center mb-4">
        <i class="fas fa-bullseye me-2"></i>
        <div>
            <strong>Your Daily Goal:</strong> 8 calls, 4 qualified leads<br>
            <small class="text-muted">You’re at <span id="progressPercent">62%</span> — keep going!</small>
        </div>
        <div class="progress ms-3" style="width:150px; height:6px;">
            <div class="progress-bar bg-info" id="goalProgress" style="width:62%"></div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="d-flex mb-4">
        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#newCallModal">
            <i class="fas fa-phone me-1"></i> New Call
        </button>
        <button class="btn btn-outline-secondary me-2">
            <i class="fas fa-comments me-1"></i> WhatsApp
        </button>
        <button class="btn btn-outline-info">
            <i class="fas fa-history me-1"></i> Call History
        </button>
    </div>

    <!-- My Leads Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-users me-1"></i> My Leads
            </h4>
            <button class="btn btn-sm btn-outline-primary">
                <i class="fas fa-redo me-1"></i> Refresh
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="leadsTable">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Source</th>
                            <th>Program</th>
                            <th>Status</th>
                            <th>Last Contact</th>
                            <th>Next Step</th>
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
                            <td><span class="badge bg-success">WhatsApp</span></td>
                            <td>Python Bootcamp</td>
                            <td><span class="badge bg-warning text-dark">In Progress</span></td>
                            <td>Today, 10:15 AM</td>
                            <td>Send Syllabus</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary call-lead" data-id="1">
                                    <i class="fas fa-phone me-1"></i> Call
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
                            <td><span class="badge bg-info">Website</span></td>
                            <td>Data Science</td>
                            <td><span class="badge bg-success">Qualified</span></td>
                            <td>Yesterday</td>
                            <td>Schedule Assessment</td>
                            <td>
                                <button class="btn btn-sm btn-success handoff-lead" data-id="2">
                                    <i class="fas fa-check me-1"></i> Handoff
                                </button>
                            </td>
                        </tr>
                        <tr class="table-danger">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Mohamed Ali</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-secondary">Facebook</span></td>
                            <td>Data Science</td>
                            <td><span class="badge bg-danger">At Risk</span></td>
                            <td>3 days ago</td>
                            <td>Follow-up Call</td>
                            <td>
                                <button class="btn btn-sm btn-danger escalate-lead" data-id="3">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Escalate
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Training Reminder -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-book-open me-1"></i> Training Reminder
        </div>
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="avatar avatar-lg bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <h6 class="mb-1">Complete "Call Structure" Training</h6>
                    <p class="mb-0 text-muted">Required to maintain quality score. 12 mins left.</p>
                </div>
                <button class="btn btn-sm btn-warning ms-auto">
                    <i class="fas fa-play me-1"></i> Start Now
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: New Call -->
<div class="modal fade" id="newCallModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-lg me-3">
                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                    </div>
                    <div>
                        <h5 class="modal-title mb-0">New Call: <span id="callStudentName">Ahmed Samir</span></h5>
                        <small class="text-muted">Python Bootcamp • WhatsApp Lead</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Left: Call Script -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-headset me-1"></i> Call Script — Python Bootcamp
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>1. Introduction (30 sec)</strong><br>
                                    <small>"Hi [Name], I’m [Your Name] from ENSKIPA. Thanks for your interest!"</small>
                                </div>
                                <div class="mb-3">
                                    <strong>2. Screening Questions</strong>
                                    <ul class="mb-0">
                                        <li>What’s your academic year?</li>
                                        <li>Have you coded before?</li>
                                        <li>Can you commit 10+ hrs/week?</li>
                                    </ul>
                                </div>
                                <div>
                                    <strong>3. Value Pitch</strong><br>
                                    <small>"Our bootcamp includes live projects, 1:1 mentoring, and job placement."</small>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <i class="fas fa-microphone me-1"></i> Call Controls
                            </div>
                            <div class="card-body text-center">
                                <button class="btn btn-danger rounded-circle mb-2" style="width:60px; height:60px;">
                                    <i class="fas fa-phone-slash fa-lg"></i>
                                </button><br>
                                <small>Mute • Hold • Record</small>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Live Input -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-edit me-1"></i> Live Notes (Auto-saved)
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Academic Year</label>
                                    <select class="form-select" id="academicYear">
                                        <option>Select...</option>
                                        <option>Year 1</option>
                                        <option>Year 2</option>
                                        <option selected>Year 3</option>
                                        <option>Graduate</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Coding Experience</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="exp" id="expYes" checked>
                                        <label class="form-check-label" for="expYes">Yes</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="exp" id="expNo">
                                        <label class="form-check-label" for="expNo">No</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Commitment</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="commit" id="commit10h" checked>
                                        <label class="form-check-label" for="commit10h">10+ hrs/week</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="commit" id="commit5h">
                                        <label class="form-check-label" for="commit5h">5–10 hrs/week</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Student Notes</label>
                                    <textarea class="form-control" rows="2" placeholder="e.g., Interested in web dev, worried about math...">Wants to switch from med school. Confident in logic, weak in syntax.</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Recommended Program</label>
                                    <select class="form-select">
                                        <option>Python Bootcamp (Qualified)</option>
                                        <option>Programming Fundamentals (Needs Foundation)</option>
                                        <option>— Not Suitable —</option>
                                    </select>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="scheduleAssessment">
                                    <label class="form-check-label" for="scheduleAssessment">
                                        Schedule Assessment (Auto-send to HR)
                                    </label>
                                </div>

                                <div class="d-grid">
                                    <button class="btn btn-success" id="endCallBtn">
                                        <i class="fas fa-save me-1"></i> Save & End Call
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Update dashboard
    function updateDashboard() {
        // Simulate real-time updates
        const leads = Math.floor(Math.random() * 3) + 3;
        const calls = Math.floor(Math.random() * 5) + 5;
        const qualified = Math.floor(calls * 0.4);
        const pending = Math.floor(Math.random() * 3);
        
        document.getElementById('newLeadsCount').textContent = leads;
        document.getElementById('callsToday').textContent = calls;
        document.getElementById('qualifiedLeads').textContent = qualified;
        document.getElementById('pendingFollowup').textContent = pending;
        
        // Update goal progress
        const progress = Math.min(100, Math.round((calls + qualified) / 12 * 100));
        document.getElementById('progressPercent').textContent = progress + '%';
        document.getElementById('goalProgress').style.width = progress + '%';
    }

    // Start New Call
    document.querySelectorAll('.call-lead').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const student = {
                '1': 'Ahmed Samir',
                '2': 'Noura Abdelrahman',
                '3': 'Mohamed Ali'
            }[id];
            
            document.getElementById('callStudentName').textContent = student;
            
            const modal = new bootstrap.Modal(document.getElementById('newCallModal'));
            modal.show();
        });
    });

    // End Call
    document.getElementById('endCallBtn')?.addEventListener('click', function() {
        const student = document.getElementById('callStudentName').textContent;
        
        // Update lead status
        const rows = document.querySelectorAll('#leadsTable tbody tr');
        for (let row of rows) {
            if (row.querySelector('strong')?.textContent === student) {
                row.classList.remove('table-warning');
                row.classList.add('table-success');
                row.querySelector('td:nth-child(4)').innerHTML = '<span class="badge bg-success">Qualified</span>';
                row.querySelector('td:nth-child(6)').textContent = 'Schedule Assessment';
                row.querySelector('td:nth-child(7)').innerHTML = '<button class="btn btn-sm btn-success handoff-lead" data-id="1"><i class="fas fa-check me-1"></i> Handoff</button>';
                break;
            }
        }
        
        // Close modal
        bootstrap.Modal.getInstance(document.getElementById('newCallModal')).hide();
        
        // Update counts
        const qualified = parseInt(document.getElementById('qualifiedLeads').textContent) + 1;
        document.getElementById('qualifiedLeads').textContent = qualified;
        
        showToast(`✅ Call with ${student} completed and saved`, 'success');
        
        // Update goal
        updateDashboard();
    });

    // Handoff Lead
    document.querySelectorAll('.handoff-lead').forEach(btn => {
        btn.addEventListener('click', function() {
            const student = this.closest('tr').querySelector('strong').textContent;
            
            // Update status
            this.closest('tr').querySelector('td:nth-child(4)').innerHTML = '<span class="badge bg-info">Handed Off</span>';
            this.outerHTML = '<button class="btn btn-sm btn-outline-secondary" disabled>Handed Off</button>';
            
            // Update counts
            const qualified = parseInt(document.getElementById('qualifiedLeads').textContent) - 1;
            document.getElementById('qualifiedLeads').textContent = qualified;
            
            showToast(`✅ ${student} handed off to HR`, 'success');
        });
    });

    // Escalate Lead
    document.querySelectorAll('.escalate-lead').forEach(btn => {
        btn.addEventListener('click', function() {
            const student = this.closest('tr').querySelector('strong').textContent;
            
            // Show escalation modal (simplified)
            showToast(`⚠️ ${student} escalated to HR team`, 'warning');
            
            // Update status
            this.closest('tr').querySelector('td:nth-child(4)').innerHTML = '<span class="badge bg-warning">Escalated</span>';
            this.outerHTML = '<button class="btn btn-sm btn-outline-warning" disabled>Escalated</button>';
        });
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateDashboard();
        
        // Simulate live updates
        setInterval(updateDashboard, 30000);
    });

    // Helper: Show toast
    function showToast(message, type = 'info') {
        const colors = {
            success: 'bg-success',
            warning: 'bg-warning text-dark',
            info: 'bg-info text-white'
        };
        
        const toast = `
            <div class="toast align-items-center ${colors[type] || 'bg-info text-white'} border-0" 
                 role="alert" aria-live="assertive" aria-atomic="true" style="width: 350px;">
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" 
                            data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>`;
        
        let toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toastContainer';
            toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
            document.body.appendChild(toastContainer);
        }
        
        toastContainer.innerHTML = toast;
        const toastEl = new bootstrap.Toast(toastContainer.querySelector('.toast'), {
            delay: 3000
        });
        toastEl.show();
    }
</script>
@endsection