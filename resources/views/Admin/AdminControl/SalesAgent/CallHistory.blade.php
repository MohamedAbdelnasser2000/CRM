@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.agent.dashboard') }}">
            Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active">Call History</li>
@endsection

@section('content')

<div class="col-md-12">
    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="totalCalls">24</span></h5>
                    <small class="text-muted">Total Calls</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="qualifiedCalls">10</span></h5>
                    <small>Qualified Leads</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="avgDuration">5.2 min</span></h5>
                    <small>Avg. Duration</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="complianceRate">92%</span></h5>
                    <small>Script Compliance</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="row mb-4">
        <div class="col-md-3">
            <label class="form-label">Student</label>
            <select class="form-select" id="filterStudent">
                <option value="all">All Students</option>
                <option value="ahmed">Ahmed Samir</option>
                <option value="noura">Noura Abdelrahman</option>
                <option value="mohamed">Mohamed Ali</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select class="form-select" id="filterStatus">
                <option value="all">All Statuses</option>
                <option value="qualified">Qualified</option>
                <option value="in-progress">In Progress</option>
                <option value="at-risk">At Risk</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Date Range</label>
            <select class="form-select">
                <option value="7d">Last 7 Days</option>
                <option value="30d" selected>Last 30 Days</option>
                <option value="q4">Q4 2025</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100" id="applyFilter">
                <i class="fas fa-filter me-1"></i> Apply
            </button>
        </div>
    </div>

    <!-- Call History Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-history me-1"></i> Call History
            </h4>
            <button class="btn btn-outline-secondary" id="refreshHistory">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="historyTable">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Student</th>
                            <th>Duration</th>
                            <th>Outcome</th>
                            <th>Compliance</th>
                            <th>Screening</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td>Dec 27, 2025 · 10:15 AM</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Ahmed Samir</strong>
                                </div>
                            </td>
                            <td>4m 30s</td>
                            <td><span class="badge bg-success">Qualified</span></td>
                            <td><i class="fas fa-check text-success"></i></td>
                            <td><span class="badge bg-warning text-dark">20/25</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary view-details" data-id="1">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary replay-call" data-id="1">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info continue-call" data-id="1">
                                        <i class="fas fa-phone"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Dec 26, 2025 · 2:30 PM</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Noura Abdelrahman</strong>
                                </div>
                            </td>
                            <td>5m 10s</td>
                            <td><span class="badge bg-success">Qualified</span></td>
                            <td><i class="fas fa-check text-success"></i></td>
                            <td><span class="badge bg-warning text-dark">22/25</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary view-details" data-id="2">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary replay-call" data-id="2">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info continue-call" data-id="2">
                                        <i class="fas fa-phone"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="table-warning">
                            <td>Dec 24, 2025 · 11:20 AM</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Ahmed Samir</strong>
                                </div>
                            </td>
                            <td>6m 45s</td>
                            <td><span class="badge bg-warning text-dark">In Progress</span></td>
                            <td><i class="fas fa-exclamation-triangle text-warning"></i></td>
                            <td><span class="badge bg-warning text-dark">16/25</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary view-details" data-id="3">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary replay-call" data-id="3">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info continue-call" data-id="3">
                                        <i class="fas fa-phone"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="table-danger">
                            <td>Dec 22, 2025 · 9:45 AM</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Mohamed Ali</strong>
                                </div>
                            </td>
                            <td>7m 20s</td>
                            <td><span class="badge bg-danger">At Risk</span></td>
                            <td><i class="fas fa-times text-danger"></i></td>
                            <td><span class="badge bg-warning text-dark">14/25</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary view-details" data-id="4">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary replay-call" data-id="4">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning escalate-call" data-id="4">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Student Timeline -->
    <div class="card mt-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="fas fa-user me-1"></i> Student Timeline: <strong>Ahmed Samir</strong>
            </h6>
        </div>
        <div class="card-body">
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-icon bg-success">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="timeline-content">
                        <h6 class="mb-0">Dec 27, 10:15 AM — Call #2</h6>
                        <p class="text-muted mb-0">Qualified (20/25) • Handoff to HR scheduled</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon bg-warning">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="timeline-content">
                        <h6 class="mb-0">Dec 24, 11:20 AM — Call #1</h6>
                        <p class="text-muted mb-0">In Progress (16/25) • Concern: family pressure to quit med school</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon bg-info">
                        <i class="fas fa-whatsapp"></i>
                    </div>
                    <div class="timeline-content">
                        <h6 class="mb-0">Dec 22, 3:30 PM — Initial Contact</h6>
                        <p class="text-muted mb-0">WhatsApp lead • Interested in Python Bootcamp</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }
        .timeline-icon {
            position: absolute;
            left: -26px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .timeline-content {
            padding: 10px 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
    </style>
</div>

<!-- Modal: Call Details -->
<div class="modal fade" id="callDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-lg me-3">
                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                    </div>
                    <div>
                        <h5 class="modal-title mb-0">Call with <span id="detailStudentName">Ahmed Samir</span></h5>
                        <small class="text-muted" id="detailCallInfo">Dec 27, 2025 · 10:15 AM · 4m 30s</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-file-alt me-1"></i> Call Summary
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Screening Score</label>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-success" style="width:80%" id="modalScreeningProgress"></div>
                                    </div>
                                    <small id="modalScreeningScore">20/25</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Outcome</label>
                                    <span class="badge bg-success" id="modalOutcome">Qualified</span>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Compliance</label>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check text-success me-2" id="modalComplianceIcon"></i>
                                        <span id="modalComplianceText">100% compliant</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label">Next Step</label>
                                    <p class="mb-0" id="modalNextStep">Schedule Assessment</p>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <i class="fas fa-comments me-1"></i> Key Notes
                            </div>
                            <div class="card-body" id="modalNotes">
                                <ul>
                                    <li>Academic year: 3 (qualified)</li>
                                    <li>Coding: Yes (Python basics)</li>
                                    <li>Commitment: 12+ hrs/week</li>
                                    <li>Concern: Family pressure to continue med school</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-headphones me-1"></i> Call Recording
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="fas fa-lock me-1"></i> 
                                    Recording requires student consent (obtained at start of call)
                                </div>

                                <div class="d-flex align-items-center mb-3">
                                    <button class="btn btn-outline-primary me-2" id="playRecordingBtn">
                                        <i class="fas fa-play me-1"></i> Play
                                    </button>
                                    <div class="flex-grow-1">
                                        <div class="progress" style="height:6px;">
                                            <div class="progress-bar bg-primary" id="recordingProgress" style="width:0%"></div>
                                        </div>
                                    </div>
                                    <small class="ms-2" id="recordingTime">0:00 / 4:30</small>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <label class="form-label">Transcript Snippet</label>
                                        <div class="bg-light p-2 rounded small" id="transcriptSnippet">
                                            Agent: "What's your current academic year?"<br>
                                            Student: "I'm in year 3."<br>
                                            Agent: "Have you coded before?"<br>
                                            Student: "Yes, I know Python basics."
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">AI Insights</label>
                                        <div class="small">
                                            <i class="fas fa-bullseye text-success me-1"></i> All screening questions covered<br>
                                            <i class="fas fa-check text-success me-1"></i> No over-promising detected<br>
                                            <i class="fas fa-lightbulb text-info me-1"></i> Student showed high interest
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <i class="fas fa-tasks me-1"></i> Follow-up Actions
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="action1" checked>
                                    <label class="form-check-label" for="action1">
                                        Schedule assessment (HR notified)
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="action2">
                                    <label class="form-check-label" for="action2">
                                        Send syllabus and payment link
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="action3">
                                    <label class="form-check-label" for="action3">
                                        Add to "Qualified Leads" report
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveCallNotesBtn">
                    <i class="fas fa-save me-1"></i> Save Notes
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Call data
    const callData = {
        1: {
            student: "Ahmed Samir",
            date: "Dec 27, 2025",
            time: "10:15 AM",
            duration: "4m 30s",
            outcome: "Qualified",
            compliance: "100%",
            screeningScore: "20/25",
            notes: [
                "Academic year: 3 (qualified)",
                "Coding: Yes (Python basics)",
                "Commitment: 12+ hrs/week",
                "Concern: Family pressure to continue med school"
            ],
            transcript: "Agent: \"What's your current academic year?\"\nStudent: \"I'm in year 3.\"\nAgent: \"Have you coded before?\"\nStudent: \"Yes, I know Python basics.\""
        },
        2: {
            student: "Noura Abdelrahman",
            date: "Dec 26, 2025",
            time: "2:30 PM",
            duration: "5m 10s",
            outcome: "Qualified",
            compliance: "100%",
            screeningScore: "22/25",
            notes: [
                "Graduate with CS background",
                "Has portfolio on GitHub",
                "Wants to switch to tech career",
                "Ready to start immediately"
            ],
            transcript: "Agent: \"Tell me about your background.\"\nStudent: \"I graduated CS last year and built 3 projects...\""
        },
        3: {
            student: "Ahmed Samir",
            date: "Dec 24, 2025",
            time: "11:20 AM",
            duration: "6m 45s",
            outcome: "In Progress",
            compliance: "80%",
            screeningScore: "16/25",
            notes: [
                "Year 3 student",
                "Some Python experience",
                "Worried about family expectations",
                "Needs counseling session"
            ],
            transcript: "Agent: \"What are your career goals?\"\nStudent: \"I want to do tech but my family wants me to be a doctor.\""
        },
        4: {
            student: "Mohamed Ali",
            date: "Dec 22, 2025",
            time: "9:45 AM",
            duration: "7m 20s",
            outcome: "At Risk",
            compliance: "60%",
            screeningScore: "14/25",
            notes: [
                "Year 2 student with no coding experience",
                "Only 5 hrs/week available",
                "No computer at home",
                "Wants free course only"
            ],
            transcript: "Agent: \"Can you commit 10+ hours/week?\"\nStudent: \"No, I only have 5 hours.\""
        }
    };

    // View Details
    document.querySelectorAll('.view-details').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const call = callData[id];
            
            document.getElementById('detailStudentName').textContent = call.student;
            document.getElementById('detailCallInfo').textContent = call.date + ' · ' + call.time + ' · ' + call.duration;
            
            // Update screening progress
            const score = parseInt(call.screeningScore) || 20;
            const progress = Math.min(100, Math.round((score / 25) * 100));
            document.getElementById('modalScreeningProgress').style.width = progress + '%';
            document.getElementById('modalScreeningScore').textContent = call.screeningScore;
            
            // Update outcome badge
            const outcomeBadge = document.getElementById('modalOutcome');
            outcomeBadge.textContent = call.outcome;
            if (call.outcome === 'Qualified') {
                outcomeBadge.className = 'badge bg-success';
            } else if (call.outcome === 'In Progress') {
                outcomeBadge.className = 'badge bg-warning text-dark';
            } else {
                outcomeBadge.className = 'badge bg-danger';
            }
            
            // Update compliance
            const icon = document.getElementById('modalComplianceIcon');
            const text = document.getElementById('modalComplianceText');
            if (call.compliance === '100%') {
                icon.className = 'fas fa-check text-success';
                text.textContent = '100% compliant';
            } else if (call.compliance === '80%') {
                icon.className = 'fas fa-exclamation-triangle text-warning';
                text.textContent = '80% compliant';
            } else {
                icon.className = 'fas fa-times text-danger';
                text.textContent = '60% compliant';
            }
            
            // Update notes
            const notesList = document.getElementById('modalNotes');
            notesList.innerHTML = '<ul>';
            call.notes.forEach(note => {
                notesList.innerHTML += `<li>${note}</li>`;
            });
            notesList.innerHTML += '</ul>';
            
            // Update transcript
            document.getElementById('transcriptSnippet').innerHTML = 
                call.transcript.replace(/\n/g, '<br>');
            
            const modal = new bootstrap.Modal(document.getElementById('callDetailsModal'));
            modal.show();
        });
    });

    // Replay Call
    document.querySelectorAll('.replay-call').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const student = callData[id].student;
            
            showToast(`🎧 Starting replay for ${student}...`, 'info');
            
            // Simulate replay
            setTimeout(() => {
                const modal = new bootstrap.Modal(document.getElementById('callDetailsModal'));
                modal.show();
                
                document.getElementById('detailStudentName').textContent = student;
                document.getElementById('detailCallInfo').textContent = callData[id].date + ' · ' + callData[id].time + ' · ' + callData[id].duration;
                
                // Play recording simulation
                document.getElementById('playRecordingBtn').click();
            }, 1000);
        });
    });

    // Continue Call
    document.querySelectorAll('.continue-call').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const student = callData[id].student;
            
            showToast(`📞 Continuing conversation with ${student}...`, 'info');
            
            // In real app: redirect to New Call with student pre-filled
            setTimeout(() => {
                window.location.href = "{{ route('NewCall.index') }}";
            }, 1500);
        });
    });

    // Escalate Call
    document.querySelectorAll('.escalate-call').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const student = callData[id].student;
            
            // Simulate escalation
            showToast(`⚠️ ${student} escalated to HR team`, 'warning');
            
            // Update row status
            this.closest('tr').querySelector('td:nth-child(4)').innerHTML = '<span class="badge bg-warning">Escalated</span>';
            this.outerHTML = '<button class="btn btn-sm btn-outline-warning" disabled>Escalated</button>';
        });
    });

    // Play recording simulation
    document.getElementById('playRecordingBtn')?.addEventListener('click', function() {
        const btn = this;
        const progress = document.getElementById('recordingProgress');
        const time = document.getElementById('recordingTime');
        
        btn.innerHTML = '<i class="fas fa-pause me-1"></i> Pause';
        btn.classList.remove('btn-outline-primary');
        btn.classList.add('btn-primary');
        
        let width = 0;
        const interval = setInterval(() => {
            width += 2;
            progress.style.width = width + '%';
            const seconds = Math.floor((width / 100) * 270);
            const min = Math.floor(seconds / 60);
            const sec = seconds % 60;
            time.textContent = `${min}:${sec.toString().padStart(2, '0')} / 4:30`;
            
            if (width >= 100) {
                clearInterval(interval);
                btn.innerHTML = '<i class="fas fa-play me-1"></i> Play';
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline-primary');
            }
        }, 100);
    });

    // Save call notes
    document.getElementById('saveCallNotesBtn')?.addEventListener('click', function() {
        showToast('✅ Call notes saved successfully', 'success');
        bootstrap.Modal.getInstance(document.getElementById('callDetailsModal')).hide();
    });

    // Apply Filter
    document.getElementById('applyFilter')?.addEventListener('click', function() {
        const student = document.getElementById('filterStudent').value;
        const status = document.getElementById('filterStatus').value;
        
        document.querySelectorAll('#historyTable tbody tr').forEach(row => {
            const rowStudent = row.querySelector('strong').textContent;
            const rowStatus = row.querySelector('span.badge').textContent;
            
            let show = true;
            if (student !== 'all' && !rowStudent.includes(student.charAt(0).toUpperCase() + student.slice(1))) show = false;
            if (status !== 'all' && !rowStatus.includes(status.charAt(0).toUpperCase() + status.slice(1))) show = false;
            
            row.style.display = show ? '' : 'none';
        });
        
        showToast('✅ Filter applied', 'info');
    });

    // Refresh History
    document.getElementById('refreshHistory')?.addEventListener('click', function() {
        showToast('✅ Call history refreshed successfully', 'success');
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