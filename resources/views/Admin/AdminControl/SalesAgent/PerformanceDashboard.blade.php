@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.agent.dashboard') }}">
            Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active">Performance Dashboard</li>
@endsection

@section('content')

<div class="col-md-12">
    <!-- Agent Profile -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="avatar avatar-xl me-3">
                    <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                </div>
                <div>
                    <h4 class="mb-0">Mohamed Ali</h4>
                    <p class="text-muted mb-1">Sales Agent • Since Jan 2024</p>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-success me-2">Top 20% Performer</span>
                        <span class="badge bg-info">Call Quality: 4.2/5.0</span>
                    </div>
                </div>
                <div class="ms-auto text-end">
                    <div class="display-6 text-success">4.2</div>
                    <small class="text-muted">Quality Score</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="callsToday">8</span></h5>
                    <small class="text-muted">Calls Today</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="qualifiedLeads">4</span></h5>
                    <small>Qualified Leads</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="conversionRate">50%</span></h5>
                    <small>Conversion Rate</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="avgCallTime">5.2 min</span></h5>
                    <small>Avg. Call Time</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Goal -->
    <div class="alert alert-info d-flex align-items-center mb-4">
        <i class="fas fa-bullseye me-2"></i>
        <div>
            <strong>Your Daily Goal:</strong> 8 calls, 4 qualified leads<br>
            <small class="text-muted">You're at <span id="progressPercent">62%</span> — keep going!</small>
        </div>
        <div class="progress ms-3" style="width:150px; height:6px;">
            <div class="progress-bar bg-info" id="goalProgress" style="width:62%"></div>
        </div>
    </div>

    <!-- Performance Charts -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-line me-1"></i> Weekly Performance
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <small>Mon</small>
                            <div class="display-5 text-muted">6</div>
                        </div>
                        <div class="col">
                            <small>Tue</small>
                            <div class="display-5 text-muted">7</div>
                        </div>
                        <div class="col">
                            <small>Wed</small>
                            <div class="display-5 text-muted">8</div>
                        </div>
                        <div class="col">
                            <small>Thu</small>
                            <div class="display-5 text-warning">9</div>
                        </div>
                        <div class="col">
                            <small>Fri</small>
                            <div class="display-5 text-success">10</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-pie me-1"></i> Lead Status Distribution
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="display-5 text-success">40%</div>
                            <small>Qualified</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-info">35%</div>
                            <small>In Progress</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-warning">20%</div>
                            <small>Needs Foundation</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-danger">5%</div>
                            <small>Not Suitable</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quality Metrics -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <i class="fas fa-star-half-alt me-1"></i> Quality Metrics
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center">
                    <div class="display-5 text-success">4.2</div>
                    <small>Avg. Quality Score</small>
                    <div class="progress mt-1" style="height:6px;">
                        <div class="progress-bar bg-success" style="width:84%"></div>
                    </div>
                    <small class="text-muted">Team Avg: 3.9</small>
                </div>
                <div class="col-md-3 text-center">
                    <div class="display-5 text-primary">92%</div>
                    <small>Script Compliance</small>
                    <div class="progress mt-1" style="height:6px;">
                        <div class="progress-bar bg-primary" style="width:92%"></div>
                    </div>
                    <small class="text-muted">Target: 90%</small>
                </div>
                <div class="col-md-3 text-center">
                    <div class="display-5 text-warning">2.1</div>
                    <small>Words/Sec (Pacing)</small>
                    <div class="progress mt-1" style="height:6px;">
                        <div class="progress-bar bg-warning" style="width:70%"></div>
                    </div>
                    <small class="text-muted">Target: 1.8-2.0</small>
                </div>
                <div class="col-md-3 text-center">
                    <div class="display-5 text-info">4.5</div>
                    <small>Empathy Score</small>
                    <div class="progress mt-1" style="height:6px;">
                        <div class="progress-bar bg-info" style="width:90%"></div>
                    </div>
                    <small class="text-muted">Target: 4.0+</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Comparison -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-users me-1"></i> Team Comparison
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Agent</th>
                            <th>Calls</th>
                            <th>Qualified</th>
                            <th>Conversion</th>
                            <th>Quality</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Noura Abdelrahman</strong>
                                </div>
                            </td>
                            <td>14</td>
                            <td>11</td>
                            <td><span class="badge bg-success">79%</span></td>
                            <td><span class="badge bg-success">4.5</span></td>
                            <td><span class="badge bg-success">Top Performer</span></td>
                        </tr>
                        <tr class="table-info">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>You</strong>
                                </div>
                            </td>
                            <td>8</td>
                            <td>4</td>
                            <td><span class="badge bg-info">50%</span></td>
                            <td><span class="badge bg-success">4.2</span></td>
                            <td><span class="badge bg-info">On Track</span></td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Omar Hassan</strong>
                                </div>
                            </td>
                            <td>12</td>
                            <td>8</td>
                            <td><span class="badge bg-success">67%</span></td>
                            <td><span class="badge bg-success">4.3</span></td>
                            <td><span class="badge bg-success">Top Performer</span></td>
                        </tr>
                        <tr class="table-warning">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Laila Mahmoud</strong>
                                </div>
                            </td>
                            <td>10</td>
                            <td>4</td>
                            <td><span class="badge bg-warning text-dark">40%</span></td>
                            <td><span class="badge bg-warning text-dark">3.4</span></td>
                            <td><span class="badge bg-warning text-dark">Needs Coaching</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Improvement Plan -->
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <i class="fas fa-lightbulb me-1"></i> Your Improvement Plan
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-bullseye text-success me-1"></i> Strengths</h6>
                    <ul class="mb-0">
                        <li><strong>Empathy (4.5/5):</strong> Excellent active listening skills</li>
                        <li><strong>Script Compliance (92%):</strong> Consistently follows the call structure</li>
                        <li><strong>Student Satisfaction (4.7/5):</strong> Students feel heard and understood</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-exclamation-triangle text-warning me-1"></i> Areas for Improvement</h6>
                    <ul class="mb-0">
                        <li><strong>Pacing (2.1 wps):</strong> Speak slightly slower (target: 1.8-2.0 wps)</li>
                        <li><strong>Conversion Rate (50%):</strong> Focus on objection handling techniques</li>
                        <li><strong>Foundation Leads (20%):</strong> Improve screening accuracy</li>
                    </ul>
                </div>
            </div>
            
            <div class="mt-3">
                <label class="form-label">Recommended Actions</label>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="action1" checked>
                    <label class="form-check-label" for="action1">
                        Complete "Call Quality Improvement" training (Due: Dec 29)
                    </label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="action2">
                    <label class="form-check-label" for="action2">
                        Shadow Noura's calls to observe pacing techniques
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="action3">
                    <label class="form-check-label" for="action3">
                        Practice with metronome app (120 bpm) for 10 minutes daily
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Achievements -->
    <div class="card mt-4">
        <div class="card-header bg-success text-white">
            <i class="fas fa-trophy me-1"></i> Recent Achievements
        </div>
        <div class="card-body">
            <div class="d-flex align-items-center mb-3">
                <div class="avatar avatar-sm bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                    <i class="fas fa-medal"></i>
                </div>
                <div>
                    <strong>Certified in Call Structure</strong>
                    <small class="text-muted d-block">Dec 25, 2025</small>
                </div>
            </div>
            <div class="d-flex align-items-center mb-3">
                <div class="avatar avatar-sm bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <strong>Screening Forms Mastery</strong>
                    <small class="text-muted d-block">Dec 20, 2025</small>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div class="avatar avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                    <i class="fas fa-handshake"></i>
                </div>
                <div>
                    <strong>HR Handoff Process</strong>
                    <small class="text-muted d-block">Dec 18, 2025</small>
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
        const calls = Math.floor(Math.random() * 3) + 6;
        const qualified = Math.floor(calls * 0.5);
        const conversion = Math.round((qualified / calls) * 100);
        const time = (4.5 + Math.random() * 1.5).toFixed(1);
        
        document.getElementById('callsToday').textContent = calls;
        document.getElementById('qualifiedLeads').textContent = qualified;
        document.getElementById('conversionRate').textContent = conversion + '%';
        document.getElementById('avgCallTime').textContent = time + ' min';
        
        // Update goal progress
        const progress = Math.min(100, Math.round((calls + qualified) / 12 * 100));
        document.getElementById('progressPercent').textContent = progress + '%';
        document.getElementById('goalProgress').style.width = progress + '%';
    }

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