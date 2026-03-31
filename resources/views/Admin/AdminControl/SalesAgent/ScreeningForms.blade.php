@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.agent.dashboard') }}">
            Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active">Screening Forms</li>
@endsection

@section('content')

<div class="col-md-12">
    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="totalForms">12</span></h5>
                    <small class="text-muted">Forms Completed</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="qualifiedForms">8</span></h5>
                    <small>Qualified</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="foundationForms">3</span></h5>
                    <small>Needs Foundation</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="rejectedForms">1</span></h5>
                    <small>Not Suitable</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Selector -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="fas fa-file-alt me-1"></i> Select Screening Form
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="card border-success h-100">
                        <div class="card-body text-center">
                            <div class="avatar avatar-lg bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 60px; height: 60px;">
                                <i class="fas fa-code"></i>
                            </div>
                            <h6>Python Bootcamp</h6>
                            <p class="text-muted small">v2.1 • Active</p>
                            <button class="btn btn-success w-100" id="selectPythonForm">
                                <i class="fas fa-check me-1"></i> Select
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-info h-100">
                        <div class="card-body text-center">
                            <div class="avatar avatar-lg bg-info text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 60px; height: 60px;">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h6>Data Science</h6>
                            <p class="text-muted small">v1.8 • Active</p>
                            <button class="btn btn-info w-100" id="selectDataForm">
                                <i class="fas fa-check me-1"></i> Select
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-primary h-100">
                        <div class="card-body text-center">
                            <div class="avatar avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 60px; height: 60px;">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <h6>Frontend Dev</h6>
                            <p class="text-muted small">v0.5 • Draft</p>
                            <button class="btn btn-outline-primary w-100" disabled>
                                <i class="fas fa-lock me-1"></i> Draft
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Screening Form -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-clipboard-check me-1"></i> Screening Form: <span id="formTitle">Python Bootcamp</span>
            </h4>
            <div class="btn-group">
                <button class="btn btn-outline-secondary" id="resetForm">
                    <i class="fas fa-redo me-1"></i> Reset
                </button>
                <button class="btn btn-primary" id="submitForm">
                    <i class="fas fa-paper-plane me-1"></i> Submit & Evaluate
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Left Column: Form -->
                <div class="col-md-7">
                    <!-- Student Info -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-user me-1"></i> Student Information
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="studentName" placeholder="e.g., Ahmed Samir">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="studentEmail" placeholder="e.g., ahmed.s@example.com">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Phone</label>
                                        <input type="tel" class="form-control" id="studentPhone" placeholder="+20100...">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Source <span class="text-danger">*</span></label>
                                        <select class="form-select" id="leadSource">
                                            <option value="">Select source...</option>
                                            <option value="whatsapp">WhatsApp</option>
                                            <option value="website" selected>Website</option>
                                            <option value="facebook">Facebook</option>
                                            <option value="event">Event</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Screening Questions -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <i class="fas fa-question-circle me-1"></i> Screening Questions
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label class="form-label">1. What's your current academic year? <span class="text-danger">*</span></label>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="academic" id="academic1" value="1">
                                    <label class="form-check-label" for="academic1">Year 1</label>
                                </div>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="academic" id="academic2" value="2">
                                    <label class="form-check-label" for="academic2">Year 2</label>
                                </div>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="academic" id="academic3" value="3" checked>
                                    <label class="form-check-label" for="academic3">Year 3</label>
                                </div>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="academic" id="academic4" value="4">
                                    <label class="form-check-label" for="academic4">Year 4</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="academic" id="academicG" value="g">
                                    <label class="form-check-label" for="academicG">Graduate</label>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">2. Have you coded before? <span class="text-danger">*</span></label>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="coding" id="codingYes" value="yes" checked>
                                    <label class="form-check-label" for="codingYes">Yes</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="coding" id="codingNo" value="no">
                                    <label class="form-check-label" for="codingNo">No</label>
                                </div>
                                
                                <div id="codingDetails" class="mt-2">
                                    <label class="form-label">If yes, which languages? (Select all that apply)</label>
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" id="langPython" checked>
                                        <label class="form-check-label" for="langPython">Python</label>
                                    </div>
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" id="langJS">
                                        <label class="form-check-label" for="langJS">JavaScript</label>
                                    </div>
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" id="langJava">
                                        <label class="form-check-label" for="langJava">Java</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="langOther">
                                        <label class="form-check-label" for="langOther">Other</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">3. Can you commit 10+ hours per week for the next 3 months? <span class="text-danger">*</span></label>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="commitment" id="commit10h" value="10h" checked>
                                    <label class="form-check-label" for="commit10h">Yes, 10+ hours/week</label>
                                </div>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="commitment" id="commit5h" value="5h">
                                    <label class="form-check-label" for="commit5h">5-10 hours/week</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="commitment" id="commitLess" value="less">
                                    <label class="form-check-label" for="commitLess">Less than 5 hours/week</label>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">4. What's your main goal? <span class="text-danger">*</span></label>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="goal" id="goalJob" value="job" checked>
                                    <label class="form-check-label" for="goalJob">Get a job in tech</label>
                                </div>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="goalSkill" value="skill">
                                    <label class="form-check-label" for="goalSkill">Learn new skills</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="goalOther" value="other">
                                    <label class="form-check-label" for="goalOther">Other</label>
                                </div>
                            </div>

                            <div>
                                <label class="form-label">Additional Notes</label>
                                <textarea class="form-control" id="additionalNotes" rows="2" placeholder="e.g., Student mentioned family pressure, financial constraints, etc..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Results & Guidance -->
                <div class="col-md-5">
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <i class="fas fa-calculator me-1"></i> Real-time Evaluation
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Screening Score</label>
                                <div class="progress" style="height:6px;">
                                    <div class="progress-bar bg-success" id="screeningProgress" style="width:80%"></div>
                                </div>
                                <small class="float-end" id="screeningScore">20/25</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Eligibility Status</label>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2" id="eligibilityIcon"></i>
                                    <span class="badge bg-success" id="eligibilityStatus">Qualified</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Next Steps</label>
                                <ul class="mb-0" id="nextSteps">
                                    <li>Schedule assessment with HR</li>
                                    <li>Send syllabus and payment details</li>
                                    <li>Highlight job placement support</li>
                                </ul>
                            </div>

                            <div class="alert alert-light mb-0 mt-3">
                                <i class="fas fa-lightbulb me-1"></i> 
                                <strong>Tips:</strong> For graduates, emphasize career transition success stories.
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <i class="fas fa-file-contract me-1"></i> Form Rules (v2.1)
                        </div>
                        <div class="card-body">
                            <ul class="mb-0">
                                <li><strong>Qualified:</strong> ≥20 points + commitment ≥10h</li>
                                <li><strong>Needs Foundation:</strong> 15-19 points OR commitment 5-10h</li>
                                <li><strong>Not Suitable:</strong> <15 points OR commitment <5h</li>
                                <li><strong>Required:</strong> All 4 questions must be answered</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Submissions -->
    <div class="card mt-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="fas fa-history me-1"></i> Recent Submissions
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Form</th>
                            <th>Score</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td>Ahmed Samir</td>
                            <td>Python Bootcamp</td>
                            <td>20/25</td>
                            <td><span class="badge bg-success">Qualified</span></td>
                            <td>Today</td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="table-warning">
                            <td>Mohamed Ali</td>
                            <td>Data Science</td>
                            <td>16/25</td>
                            <td><span class="badge bg-warning text-dark">Needs Foundation</span></td>
                            <td>Yesterday</td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-book"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="table-danger">
                            <td>Karim Fawzy</td>
                            <td>Python Bootcamp</td>
                            <td>12/25</td>
                            <td><span class="badge bg-danger">Not Suitable</span></td>
                            <td>Dec 25</td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary" disabled>
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Update screening score in real-time
    function updateScreeningScore() {
        let score = 0;
        
        // Academic year (Q1)
        const academic = document.querySelector('input[name="academic"]:checked')?.value;
        if (academic === 'g') score += 8; // Graduate
        else if (academic === '3') score += 6; // Year 3
        else if (academic === '4') score += 6; // Year 4
        else if (academic === '2') score += 4; // Year 2
        else if (academic === '1') score += 2; // Year 1
        
        // Coding experience (Q2)
        const coding = document.querySelector('input[name="coding"]:checked')?.value;
        if (coding === 'yes') {
            score += 5; // Has coding experience
            // Bonus for Python (most relevant for Python Bootcamp)
            if (document.getElementById('langPython').checked) {
                score += 2;
            }
        } else {
            score += 1; // No coding experience
        }
        
        // Commitment (Q3)
        const commitment = document.querySelector('input[name="commitment"]:checked')?.value;
        if (commitment === '10h') score += 8; // 10+ hours
        else if (commitment === '5h') score += 4; // 5-10 hours
        else if (commitment === 'less') score += 1; // Less than 5 hours
        
        // Goal alignment (Q4)
        const goal = document.querySelector('input[name="goal"]:checked')?.value;
        if (goal === 'job') score += 4; // Wants job (best alignment)
        else if (goal === 'skill') score += 2; // Wants skills
        else score += 1; // Other
        
        // Cap at 25
        score = Math.min(25, score);
        
        // Update UI
        const percent = Math.round((score / 25) * 100);
        document.getElementById('screeningProgress').style.width = percent + '%';
        document.getElementById('screeningScore').textContent = score + '/25';
        
        // Update eligibility status
        const eligibilityIcon = document.getElementById('eligibilityIcon');
        const eligibilityStatus = document.getElementById('eligibilityStatus');
        const nextSteps = document.getElementById('nextSteps');
        
        if (score >= 20) {
            eligibilityIcon.className = 'fas fa-check-circle text-success me-2';
            eligibilityStatus.className = 'badge bg-success';
            eligibilityStatus.textContent = 'Qualified';
            nextSteps.innerHTML = `
                <li>Schedule assessment with HR</li>
                <li>Send syllabus and payment details</li>
                <li>Highlight job placement support</li>
            `;
        } else if (score >= 15) {
            eligibilityIcon.className = 'fas fa-exclamation-triangle text-warning me-2';
            eligibilityStatus.className = 'badge bg-warning text-dark';
            eligibilityStatus.textContent = 'Needs Foundation';
            nextSteps.innerHTML = `
                <li>Recommend Programming Fundamentals course</li>
                <li>Schedule foundation assessment</li>
                <li>Discuss payment plan options</li>
            `;
        } else {
            eligibilityIcon.className = 'fas fa-times-circle text-danger me-2';
            eligibilityStatus.className = 'badge bg-danger';
            eligibilityStatus.textContent = 'Not Suitable';
            nextSteps.innerHTML = `
                <li>Suggest free resources (YouTube, blogs)</li>
                <li>Keep in database for future programs</li>
                <li>Thank for interest</li>
            `;
        }
        
        return score;
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Update score on load
        updateScreeningScore();
        
        // Update score on change
        document.querySelectorAll('input[name="academic"], input[name="coding"], input[name="commitment"], input[name="goal"], #langPython').forEach(input => {
            input.addEventListener('change', updateScreeningScore);
        });
        
        // Toggle coding details
        document.getElementById('codingYes').addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('codingDetails').style.display = 'block';
            }
        });
        document.getElementById('codingNo').addEventListener('change', function() {
            if (this.checked) {
                document.getElementById('codingDetails').style.display = 'none';
            }
        });
        
        // Select Python Form
        document.getElementById('selectPythonForm').addEventListener('click', function() {
            document.getElementById('formTitle').textContent = 'Python Bootcamp';
            showToast('✅ Python Bootcamp form selected', 'success');
        });
        
        // Select Data Form
        document.getElementById('selectDataForm').addEventListener('click', function() {
            document.getElementById('formTitle').textContent = 'Data Science';
            showToast('✅ Data Science form selected', 'success');
        });
        
        // Reset Form
        document.getElementById('resetForm').addEventListener('click', function() {
            document.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(input => {
                input.checked = false;
            });
            document.getElementById('studentName').value = '';
            document.getElementById('studentEmail').value = '';
            document.getElementById('studentPhone').value = '';
            document.getElementById('leadSource').value = '';
            document.getElementById('additionalNotes').value = '';
            
            // Reset to defaults
            document.getElementById('academic3').checked = true;
            document.getElementById('codingYes').checked = true;
            document.getElementById('commit10h').checked = true;
            document.getElementById('goalJob').checked = true;
            document.getElementById('langPython').checked = true;
            
            updateScreeningScore();
            showToast('✅ Form reset successfully', 'info');
        });
        
        // Submit Form
        document.getElementById('submitForm').addEventListener('click', function() {
            const name = document.getElementById('studentName').value;
            const email = document.getElementById('studentEmail').value;
            const academic = document.querySelector('input[name="academic"]:checked');
            const coding = document.querySelector('input[name="coding"]:checked');
            const commitment = document.querySelector('input[name="commitment"]:checked');
            const goal = document.querySelector('input[name="goal"]:checked');
            
            // Validate required fields
            if (!name || !email || !academic || !coding || !commitment || !goal) {
                showToast('⚠️ Please fill all required fields', 'warning');
                return;
            }
            
            const score = updateScreeningScore();
            let status = 'Qualified';
            if (score >= 20) status = 'Qualified';
            else if (score >= 15) status = 'Needs Foundation';
            else status = 'Not Suitable';
            
            // Show success
            showToast(`✅ Screening form submitted for ${name} • ${status}`, 'success');
            
            // Update stats
            const total = parseInt(document.getElementById('totalForms').textContent) + 1;
            document.getElementById('totalForms').textContent = total;
            
            if (status === 'Qualified') {
                const qualified = parseInt(document.getElementById('qualifiedForms').textContent) + 1;
                document.getElementById('qualifiedForms').textContent = qualified;
            } else if (status === 'Needs Foundation') {
                const foundation = parseInt(document.getElementById('foundationForms').textContent) + 1;
                document.getElementById('foundationForms').textContent = foundation;
            } else {
                const rejected = parseInt(document.getElementById('rejectedForms').textContent) + 1;
                document.getElementById('rejectedForms').textContent = rejected;
            }
        });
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