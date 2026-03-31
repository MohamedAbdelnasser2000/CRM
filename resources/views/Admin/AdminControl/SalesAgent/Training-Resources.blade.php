@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.agent.dashboard') }}">
            Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active">Training & Resources</li>
@endsection

@section('content')

<div class="col-md-12">
    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="completedModules">8</span>/12</h5>
                    <small class="text-muted">Modules Completed</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="certificates">3</span></h5>
                    <small>Certificates Earned</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="qualityScore">4.2</span></h5>
                    <small>Call Quality Score</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="nextTraining">2 days</span></h5>
                    <small>Next Required Training</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Training Progress -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="fas fa-graduation-cap me-1"></i> Training Progress
            </h6>
        </div>
        <div class="card-body">
            <div class="progress mb-2">
                <div class="progress-bar bg-success" style="width:67%" id="overallProgress"></div>
            </div>
            <small class="text-muted">8 of 12 modules completed • <strong>67%</strong></small>
        </div>
    </div>

    <!-- Required Training -->
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <i class="fas fa-exclamation-triangle me-1"></i> Required Training (Due Soon)
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Module</th>
                            <th>Type</th>
                            <th>Duration</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-warning">
                            <td><strong>Call Quality Improvement</strong></td>
                            <td><span class="badge bg-info">Video</span></td>
                            <td>15 min</td>
                            <td>Dec 29, 2025</td>
                            <td><span class="badge bg-warning text-dark">Not Started</span></td>
                            <td>
                                <button class="btn btn-sm btn-warning start-training" data-id="1">
                                    <i class="fas fa-play me-1"></i> Start
                                </button>
                            </td>
                        </tr>
                        <tr class="table-info">
                            <td><strong>Objection Handling Workshop</strong></td>
                            <td><span class="badge bg-success">Text</span></td>
                            <td>10 min read</td>
                            <td>Jan 2, 2026</td>
                            <td><span class="badge bg-info">In Progress</span></td>
                            <td>
                                <button class="btn btn-sm btn-info resume-training" data-id="2">
                                    <i class="fas fa-play me-1"></i> Resume
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Training Modules -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-book-open me-1"></i> Training Modules
            </h4>
            <div class="btn-group">
                <button class="btn btn-outline-secondary" id="refreshTraining">
                    <i class="fas fa-sync-alt me-1"></i> Refresh
                </button>
                <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Required</a></li>
                    <li><a class="dropdown-item" href="#">Optional</a></li>
                    <li><a class="dropdown-item" href="#">Completed</a></li>
                </ul>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Module 1: Call Structure -->
                <div class="col-md-6 mb-3">
                    <div class="card border-success h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="avatar avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                                <span class="badge bg-success">Completed</span>
                            </div>
                            <h6 class="mt-2">Call Structure Fundamentals</h6>
                            <p class="text-muted small">Learn the 4-step call structure for all programs</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">Video • 12 min</small>
                                <button class="btn btn-sm btn-outline-success view-certificate" data-id="1">
                                    <i class="fas fa-certificate me-1"></i> View
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Module 2: Screening Forms -->
                <div class="col-md-6 mb-3">
                    <div class="card border-success h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="avatar avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                                <span class="badge bg-success">Completed</span>
                            </div>
                            <h6 class="mt-2">Screening Forms Mastery</h6>
                            <p class="text-muted small">Master the eligibility criteria for all programs</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">Interactive • 18 min</small>
                                <button class="btn btn-sm btn-outline-success view-certificate" data-id="2">
                                    <i class="fas fa-certificate me-1"></i> View
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Module 3: Objection Handling -->
                <div class="col-md-6 mb-3">
                    <div class="card border-info h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="avatar avatar-sm bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                        <i class="fas fa-pause"></i>
                                    </div>
                                </div>
                                <span class="badge bg-info">65% Complete</span>
                            </div>
                            <h6 class="mt-2">Objection Handling Workshop</h6>
                            <p class="text-muted small">Handle price, time, and job guarantee objections</p>
                            <div class="progress mt-2" style="height:6px;">
                                <div class="progress-bar bg-info" style="width:65%"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">Text • 10 min</small>
                                <button class="btn btn-sm btn-info resume-training" data-id="3">
                                    <i class="fas fa-play me-1"></i> Resume
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Module 4: Call Quality -->
                <div class="col-md-6 mb-3">
                    <div class="card border-warning h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="avatar avatar-sm bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                </div>
                                <span class="badge bg-warning text-dark">Required</span>
                            </div>
                            <h6 class="mt-2">Call Quality Improvement</h6>
                            <p class="text-muted small">Improve pacing, empathy, and script compliance</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">Video • 15 min</small>
                                <button class="btn btn-sm btn-warning start-training" data-id="4">
                                    <i class="fas fa-play me-1"></i> Start
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Module 5: HR Handoff -->
                <div class="col-md-6 mb-3">
                    <div class="card border-success h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="avatar avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </div>
                                <span class="badge bg-success">Completed</span>
                            </div>
                            <h6 class="mt-2">HR Handoff Process</h6>
                            <p class="text-muted small">Learn how to hand off qualified leads to HR</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">Video • 8 min</small>
                                <button class="btn btn-sm btn-outline-success view-certificate" data-id="5">
                                    <i class="fas fa-certificate me-1"></i> View
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Module 6: Value Proposition -->
                <div class="col-md-6 mb-3">
                    <div class="card border-secondary h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="avatar avatar-sm bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                </div>
                                <span class="badge bg-secondary">Locked</span>
                            </div>
                            <h6 class="mt-2">Advanced Value Proposition</h6>
                            <p class="text-muted small">Master advanced techniques for high-value programs</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">Video • 20 min</small>
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    <i class="fas fa-lock me-1"></i> Locked
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Tips -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-lightbulb me-1"></i> Daily Training Tip
        </div>
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="avatar avatar-lg bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                    <i class="fas fa-bolt"></i>
                </div>
                <div>
                    <h6 class="mb-1">Tip of the Day: Empathy in Calls</h6>
                    <p class="mb-0 text-muted">"When a student mentions family pressure, respond with: 
                    <strong>'I understand this is a big decision. Let's take it step by step.'</strong>"</p>
                </div>
                <button class="btn btn-sm btn-outline-warning ms-auto">
                    <i class="fas fa-book me-1"></i> Learn More
                </button>
            </div>
        </div>
    </div>

    <!-- Performance Insights -->
    <div class="card mt-4">
        <div class="card-header bg-success text-white">
            <i class="fas fa-chart-line me-1"></i> Your Performance Insights
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="display-5 text-success">4.2</div>
                    <small>Your Quality Score</small>
                    <div class="progress mt-1" style="height:6px;">
                        <div class="progress-bar bg-success" style="width:84%"></div>
                    </div>
                    <small class="text-muted">Team Avg: 3.9</small>
                </div>
                <div class="col-md-4 text-center">
                    <div class="display-5 text-primary">75%</div>
                    <small>Script Compliance</small>
                    <div class="progress mt-1" style="height:6px;">
                        <div class="progress-bar bg-primary" style="width:75%"></div>
                    </div>
                    <small class="text-muted">Target: 90%</small>
                </div>
                <div class="col-md-4 text-center">
                    <div class="display-5 text-warning">2.1</div>
                    <small>Words/Sec (Pacing)</small>
                    <div class="progress mt-1" style="height:6px;">
                        <div class="progress-bar bg-warning" style="width:70%"></div>
                    </div>
                    <small class="text-muted">Target: 1.8-2.0</small>
                </div>
            </div>
            
            <div class="mt-3">
                <h6><i class="fas fa-lightbulb text-info me-1"></i> Improvement Suggestion</h6>
                <p class="mb-0">
                    <strong>Focus on pacing:</strong> Your speaking speed is slightly above target. 
                    Practice with the metronome app (120 bpm) recommended in Module 4.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Training Module -->
<div class="modal fade" id="trainingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-lg bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-video"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" id="trainingTitle">Call Quality Improvement</h5>
                        <small class="text-muted" id="trainingMeta">Video • 15 min • Required</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">Video Player</h6>
                                    <small id="videoTimer">00:00 / 15:00</small>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="ratio ratio-16x9 bg-dark rounded">
                                    <div class="d-flex align-items-center justify-content-center text-white h-100">
                                        <i class="fas fa-play fa-3x"></i>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <div class="progress">
                                        <div class="progress-bar bg-success" id="videoProgress" style="width:0%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h6 class="mb-0">Key Concepts</h6>
                            </div>
                            <div class="card-body">
                                <ul>
                                    <li><strong>Empathy First:</strong> Always acknowledge student concerns before presenting solutions</li>
                                    <li><strong>Pacing Matters:</strong> Target 1.8-2.0 words/second for optimal comprehension</li>
                                    <li><strong>Script Compliance:</strong> The 4-step structure is non-negotiable for quality calls</li>
                                    <li><strong>Active Listening:</strong> Pause 2 seconds after questions to allow student response</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-tasks me-1"></i> Learning Objectives
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="obj1" checked>
                                    <label class="form-check-label" for="obj1">
                                        Identify pacing issues in call recordings
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="obj2" checked>
                                    <label class="form-check-label" for="obj2">
                                        Apply empathy techniques in real calls
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="obj3">
                                    <label class="form-check-label" for="obj3">
                                        Maintain script compliance under pressure
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="obj4">
                                    <label class="form-check-label" for="obj4">
                                        Handle price objections professionally
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <i class="fas fa-pen me-1"></i> Knowledge Check
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Q1: What's the target speaking pace?</label>
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="q1" id="q1a">
                                        <label class="form-check-label" for="q1a">1.0-1.5 words/second</label>
                                    </div>
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="q1" id="q1b" checked>
                                        <label class="form-check-label" for="q1b">1.8-2.0 words/second</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="q1" id="q1c">
                                        <label class="form-check-label" for="q1c">2.5+ words/second</label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Q2: When should you pause after questions?</label>
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="q2" id="q2a" checked>
                                        <label class="form-check-label" for="q2a">2 seconds</label>
                                    </div>
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="q2" id="q2b">
                                        <label class="form-check-label" for="q2b">5 seconds</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="q2" id="q2c">
                                        <label class="form-check-label" for="q2c">No pause needed</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-file-alt me-1"></i> Resources
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li><a href="#" class="text-dark"><i class="fas fa-download me-1"></i> Pacing Guide (PDF)</a></li>
                                    <li><a href="#" class="text-dark"><i class="fas fa-headphones me-1"></i> Sample Call Recording</a></li>
                                    <li><a href="#" class="text-dark"><i class="fas fa-mobile-alt me-1"></i> Metronome App</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <div class="btn-group">
                    <button type="button" class="btn btn-success" id="completeModuleBtn">
                        <i class="fas fa-check-circle me-1"></i> Complete Module
                    </button>
                    <button type="button" class="btn btn-outline-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-save me-1"></i> Save Progress</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-redo me-1"></i> Restart Module</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Certificate -->
<div class="modal fade" id="certificateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-certificate me-1"></i> Certificate of Completion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <div class="avatar avatar-xl bg-light text-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        <i class="fas fa-trophy fa-2x"></i>
                    </div>
                    <h2 class="mb-3">Certificate of Achievement</h2>
                    <p class="lead mb-4">This certifies that</p>
                    <h3 class="mb-4">Mohamed Ali</h3>
                    <p class="lead mb-4">has successfully completed</p>
                    <h4 class="mb-4">Call Structure Fundamentals</h4>
                    <p class="text-muted mb-4">
                        Issued on Dec 27, 2025 • Certificate ID: CERT-2025-001
                    </p>
                    <div class="d-flex justify-content-center">
                        <button class="btn btn-outline-success me-2">
                            <i class="fas fa-download me-1"></i> Download PDF
                        </button>
                        <button class="btn btn-success">
                            <i class="fas fa-share-alt me-1"></i> Share
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Update progress
    function updateTrainingProgress() {
        const completed = document.querySelectorAll('.card.border-success').length;
        const total = 6; // Total visible modules
        const percent = Math.round((completed / total) * 100);
        
        document.getElementById('overallProgress').style.width = percent + '%';
        document.getElementById('completedModules').textContent = completed;
    }

    // Start Training
    document.querySelectorAll('.start-training').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const module = {
                '1': 'Call Quality Improvement',
                '4': 'Call Quality Improvement'
            }[id] || 'Training Module';
            
            document.getElementById('trainingTitle').textContent = module;
            document.getElementById('trainingMeta').textContent = 'Video • 15 min • Required';
            
            const modal = new bootstrap.Modal(document.getElementById('trainingModal'));
            modal.show();
        });
    });

    // Resume Training
    document.querySelectorAll('.resume-training').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const module = {
                '2': 'Objection Handling Workshop',
                '3': 'Objection Handling Workshop'
            }[id] || 'Training Module';
            
            document.getElementById('trainingTitle').textContent = module;
            document.getElementById('trainingMeta').textContent = 'Text • 10 min • In Progress';
            
            const modal = new bootstrap.Modal(document.getElementById('trainingModal'));
            modal.show();
        });
    });

    // View Certificate
    document.querySelectorAll('.view-certificate').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const module = {
                '1': 'Call Structure Fundamentals',
                '2': 'Screening Forms Mastery',
                '5': 'HR Handoff Process'
            }[id] || 'Training Module';
            
            document.querySelector('#certificateModal h4').textContent = module;
            
            const modal = new bootstrap.Modal(document.getElementById('certificateModal'));
            modal.show();
        });
    });

    // Complete Module
    document.getElementById('completeModuleBtn')?.addEventListener('click', function() {
        const module = document.getElementById('trainingTitle').textContent;
        
        // Close modal
        bootstrap.Modal.getInstance(document.getElementById('trainingModal')).hide();
        
        // Update UI
        showToast(`✅ "${module}" completed successfully`, 'success');
        
        // In real app: update module status in database
        setTimeout(() => {
            // Simulate module completion
            const completed = parseInt(document.getElementById('completedModules').textContent) + 1;
            document.getElementById('completedModules').textContent = completed;
            const certificates = parseInt(document.getElementById('certificates').textContent) + 1;
            document.getElementById('certificates').textContent = certificates;
            updateTrainingProgress();
        }, 1000);
    });

    // Refresh Training
    document.getElementById('refreshTraining')?.addEventListener('click', function() {
        showToast('✅ Training modules refreshed successfully', 'success');
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateTrainingProgress();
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