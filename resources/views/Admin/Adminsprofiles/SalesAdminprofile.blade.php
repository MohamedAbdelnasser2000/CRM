@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active">Manager Dashboard</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚀 Top Priority Banner (Smart Auto-Hide) -->
    <div id="priorityBanner" class="alert alert-warning alert-dismissible fade show border-0 rounded mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
            <div id="priorityBannerContent">
                <strong>2 Actions Require Your Attention</strong><br>
                <small class="opacity-75">Ahmed Samir’s financial escalation (3h 45m left) • Laila Mahmoud needs coaching</small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <!-- 📊 Live KPIs Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="liveCalls">45</span></h5>
                    <small class="text-muted">
                        <i class="fas fa-phone me-1"></i> {{ __('Calls Today') }}
                        <span id="callsChange" class="badge bg-success ms-1">+12%</span>
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="liveQualified">18</span></h5>
                    <small>
                        <i class="fas fa-user-check me-1"></i> {{ __('Qualified') }}
                        <span id="qualifiedRate" class="badge bg-light text-dark ms-1">40%</span>
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="pendingReviews">4</span></h5>
                    <small>
                        <i class="fas fa-exclamation-triangle me-1"></i> {{ __('Pending Reviews') }}
                        <button class="btn btn-sm btn-outline-dark ms-1 px-2 py-0" id="filterPendingBtn">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="avgQuality">4.2</span></h5>
                    <small>
                        <i class="fas fa-star-half-alt me-1"></i> {{ __('Avg. Call Quality') }}
                        <span id="qualityChange" class="badge bg-light text-dark ms-1">↑0.3</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Smart Action Center -->
    <div class="row mb-4">
        <!-- Left: Urgent Actions -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <i class="fas fa-bolt me-1"></i> {{ __('Urgent Actions') }} <span id="urgentCountBadge" class="badge bg-light text-dark ms-2">2</span>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush" id="urgentActionsList">
                        <li class="list-group-item d-flex justify-content-between align-items-center urgent-item" data-id="2">
                            <div>
                                <strong>Ahmed Samir</strong><br>
                                <small class="text-muted">{{ __('Financial escalation (3h 45m left)') }}</small>
                            </div>
                            <button class="btn btn-sm btn-warning financial-escalation" data-id="2">
                                <i class="fas fa-hand-holding-usd me-1"></i> {{ __('Review') }}
                            </button>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center urgent-item" data-id="3">
                            <div>
                                <strong>Laila Mahmoud</strong><br>
                                <small class="text-muted">{{ __('Quality score: 72 — Needs coaching') }}</small>
                            </div>
                            <button class="btn btn-sm btn-outline-primary start-coaching" data-id="3">
                                <i class="fas fa-chalkboard-teacher me-1"></i> {{ __('Coach') }}
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Right: Smart Recommendations -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-lightbulb me-1"></i> {{ __('Smart Recommendations') }}
                </div>
                <div class="card-body">
                    <div class="d-flex mb-3">
                        <div class="avatar avatar-sm me-2">
                            <div class="avatar-title bg-info rounded-circle">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                        </div>
                        <div>
                            <strong>{{ __('Weekend Group for Python') }}</strong><br>
                            <small>{{ __('5 students request weekend-only — create group? (Min: 8)') }}</small>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-info" id="createWeekendGroupBtn">
                                    <i class="fas fa-plus me-1"></i> {{ __('Create') }}
                                </button>
                                <button class="btn btn-sm btn-outline-secondary">
                                    {{ __('Later') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="avatar avatar-sm me-2">
                            <div class="avatar-title bg-primary rounded-circle">
                                <i class="fas fa-file-alt text-white"></i>
                            </div>
                        </div>
                        <div>
                            <strong>{{ __('Data Science Script v1.9') }}</strong><br>
                            <small>{{ __('A/B test shows +12% qualified rate — publish?') }}</small>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary publish-script-btn">
                                    <i class="fas fa-check me-1"></i> {{ __('Publish') }}
                                </button>
                                <button class="btn btn-sm btn-outline-secondary">
                                    {{ __('View Results') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 📈 Dual-View Performance Panel -->
    <div class="row mb-4">
        <!-- Agent Performance -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fas fa-users me-1"></i> 
                        {{ __('Agent Performance (Today)') }}
                    </span>
                    <a href="{{ route('sales.manager.performance', ['locale' => app()->getLocale()]) }}" class="text-muted small">
                        <i class="fas fa-external-link-alt me-1"></i> {{ __('View All') }}
                    </a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0" id="agentPerformanceTable">
                        <tbody>
                            <tr class="table-success">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs me-2">
                                            <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                        </div>
                                        <strong>Noura</strong>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <span class="badge bg-success">92%</span> · 5 {{ __('qual.') }}
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs me-2">
                                            <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                        </div>
                                        <strong>Omar</strong>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <span class="badge bg-success">80%</span> · 4 {{ __('qual.') }}
                                </td>
                            </tr>
                            <tr class="table-warning urgent-item" data-agent="laila">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs me-2">
                                            <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                        </div>
                                        <strong>Laila</strong>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <span class="badge bg-warning text-dark" id="lailaScoreBadge">56%</span> · 2 {{ __('qual.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Funnel Snapshot (Interactive) -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-funnel-dollar me-1"></i> {{ __('Conversion Funnel (Today)') }}
                </div>
                <div class="card-body">
                    <div class="funnel-dashboard">
                        <div class="funnel-step bg-light" data-stage="leads">
                            <div class="funnel-label">{{ __('Leads') }}</div>
                            <div class="funnel-value">45</div>
                        </div>
                        <div class="funnel-step bg-info" data-stage="contacted">
                            <div class="funnel-label">{{ __('Contacted') }}</div>
                            <div class="funnel-value">42 <small>(93%)</small></div>
                        </div>
                        <div class="funnel-step bg-primary" data-stage="qualified">
                            <div class="funnel-label">{{ __('Qualified') }}</div>
                            <div class="funnel-value">18 <small>(43%)</small></div>
                        </div>
                        <div class="funnel-step bg-success" data-stage="admitted">
                            <div class="funnel-label">{{ __('Admitted') }}</div>
                            <div class="funnel-value">5 <small>(28%)</small></div>
                        </div>
                    </div>
                    <div class="mt-2 text-center">
                        <small class="text-muted">{{ __('Bottleneck: Screening → Qualified (−24 leads)') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 📅 Upcoming & Recent -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-calendar-check me-1"></i> {{ __('Upcoming Sessions') }}
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <div>
                                <strong>{{ __('Laila Coaching') }}</strong><br>
                                <small class="text-muted">{{ __('Dec 28, 2:00 PM') }}</small>
                            </div>
                            <span class="badge bg-warning text-dark">{{ __('Prep Needed') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <div>
                                <strong>{{ __('Team Goal Review') }}</strong><br>
                                <small class="text-muted">{{ __('Dec 30, 10:00 AM') }}</small>
                            </div>
                            <span class="badge bg-info">{{ __('Team') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <div>
                                <strong>{{ __('HR Handoff Sync') }}</strong><br>
                                <small class="text-muted">{{ __('Weekly — Jan 2') }}</small>
                            </div>
                            <span class="badge bg-secondary">{{ __('Recurring') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-history me-1"></i> {{ __('Recent Activity') }}
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Omar</strong> {{ __('handed off') }} <strong>Ahmed Samir</strong>
                            <small class="float-end text-muted">10:15 AM</small>
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-file-alt text-info me-2"></i>
                            <strong>Noura</strong> {{ __('completed coaching report') }}
                            <small class="float-end text-muted">9:40 AM</small>
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-user-plus text-primary me-2"></i>
                            <strong>3</strong> {{ __('new WhatsApp leads assigned') }}
                            <small class="float-end text-muted">8:30 AM</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 🔻 Financial Escalation Modal (Embedded) -->
<div class="modal fade" id="financialEscalationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-hand-holding-usd me-1"></i> {{ __('Financial Escalation') }}: <span id="financialEscalationStudent">Ahmed Samir</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-user me-1"></i> {{ __('Student Info') }}
                            </div>
                            <div class="card-body text-center">
                                <div class="avatar avatar-xl mb-2">
                                    <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                </div>
                                <h5 id="financialStudentName">Ahmed Samir</h5>
                                <p class="text-muted">Python Bootcamp • Screening: 18/25</p>
                                <div class="badge bg-warning text-dark mb-2">{{ __('Financial Escalation') }}</div>
                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-chart-bar me-1"></i> {{ __('Financial Assessment') }}
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <small>{{ __('Affordability') }}</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-danger" style="width:40%"></div>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <small>{{ __('Commitment') }}</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-success" style="width:90%"></div>
                                    </div>
                                </div>
                                <div>
                                    <small>{{ __('Potential') }}</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-success" style="width:85%"></div>
                                    </div>
                                </div>
                                <small class="text-muted mt-2">{{ __('Recommendation') }}: <strong>{{ __('Approve Scholarship') }}</strong></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-file-invoice me-1"></i> {{ __('Financial Details') }}
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td><strong>{{ __('Program Fee') }}</strong></td>
                                            <td>EGP 8,000</td>
                                        </tr>
                                        <tr>
                                            <td><strong>{{ __('Offered Amount') }}</strong></td>
                                            <td>EGP 0 ({{ __('Unemployed') }})</td>
                                        </tr>
                                        <tr>
                                            <td><strong>{{ __('Request') }}</strong></td>
                                            <td>{{ __('Full scholarship (top candidate)') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>{{ __('Employment') }}</strong></td>
                                            <td>{{ __('Unemployed graduate') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <h6 class="mt-3">{{ __('Payment Plan Options') }}</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="paymentPlan" id="scholarshipFull" checked>
                                    <label class="form-check-label" for="scholarshipFull">
                                        <strong>{{ __('Full Scholarship') }}</strong><br>
                                        <small>{{ __('For top academic potential — approved by manager') }}</small>
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="paymentPlan" id="scholarship70">
                                    <label class="form-check-label" for="scholarship70">
                                        <strong>70% {{ __('Scholarship') }} + 2 {{ __('Installments') }}</strong><br>
                                        <small>2,400 / 2,400 — {{ __('due in 2 weeks') }}</small>
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentPlan" id="rejectScholarship">
                                    <label class="form-check-label" for="rejectScholarship">
                                        <strong>{{ __('No Scholarship') }}</strong><br>
                                        <small>{{ __('Not eligible') }}</small>
                                    </label>
                                </div>
                                <div class="mt-3">
                                    <label class="form-label">{{ __('Accounting Notes') }}</label>
                                    <textarea class="form-control" rows="2" placeholder="{{ __('e.g., Student has GitHub portfolio...') }}">Top candidate — GitHub: github.com/ahmedsamir — recommend full scholarship.</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <div class="btn-group">
                    <button type="button" class="btn btn-warning" id="approveFinancialBtn">
                        <i class="fas fa-check me-1"></i> {{ __('Approve Plan') }}
                    </button>
                    <button type="button" class="btn btn-outline-warning dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" id="notifyAccountingBtn">
                            <i class="fas fa-envelope me-1"></i> {{ __('Notify Accounting') }}
                        </a></li>
                        <li><a class="dropdown-item" href="#" id="notifyCSBtn">
                            <i class="fas fa-user-friends me-1"></i> {{ __('Notify CS') }}
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 🔻 Coaching Modal (Embedded) -->
<div class="modal fade" id="coachingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-chalkboard-teacher me-1"></i> {{ __('Coaching Session') }}: <span id="coachingAgentName">Laila Mahmoud</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-user me-1"></i> {{ __('Agent Profile') }}
                            </div>
                            <div class="card-body text-center">
                                <div class="avatar avatar-lg mb-2">
                                    <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                </div>
                                <h5>Laila Mahmoud</h5>
                                <p class="text-muted">{{ __('Sales Agent') }}</p>
                                <div class="progress mb-1">
                                    <div class="progress-bar bg-warning" style="width:72%"></div>
                                </div>
                                <small>{{ __('Quality Score') }}: 72/100</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-lightbulb me-1"></i> {{ __('Coaching Plan') }}
                            </div>
                            <div class="card-body">
                                <h6>{{ __('Areas for Improvement') }}</h6>
                                <ul>
                                    <li><strong>{{ __('Screening Accuracy') }}:</strong> 56% {{ __('qualified rate (target: 80%)') }}</li>
                                    <li><strong>{{ __('Objection Handling') }}:</strong> {{ __('Struggles with price objections') }}</li>
                                    <li><strong>{{ __('Call Pacing') }}:</strong> {{ __('Speaks too fast (avg. 180 wpm)') }}</li>
                                </ul>
                                <h6 class="mt-3">{{ __('Action Plan') }}</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="action1" checked>
                                    <label class="form-check-label" for="action1">
                                        {{ __('Review screening script (15 min)') }}
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="action2" checked>
                                    <label class="form-check-label" for="action2">
                                        {{ __('Role-play price objection scenarios (20 min)') }}
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="action3">
                                    <label class="form-check-label" for="action3">
                                        {{ __('Practice pacing with recorder (homework)') }}
                                    </label>
                                </div>
                                <div class="mt-3">
                                    <label class="form-label">{{ __('Next Session') }}</label>
                                    <input type="datetime-local" class="form-control" value="2025-12-28T14:00">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="button" class="btn btn-warning" id="startCoachingBtn">
                    <i class="fas fa-play me-1"></i> {{ __('Start Session') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Toast Container -->
<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

<style>
.funnel-dashboard {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 10px 0;
}
.funnel-step {
    width: 100%;
    text-align: center;
    padding: 12px 0;
    margin: 4px 0;
    position: relative;
    border-radius: 6px;
    cursor: pointer;
    transition: transform 0.2s ease;
}
.funnel-step:hover {
    transform: scale(1.02);
}
.funnel-step:not(:last-child)::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 25%;
    width: 50%;
    height: 16px;
    background: inherit;
    clip-path: polygon(20% 0%, 80% 0%, 100% 100%, 0% 100%);
}
.funnel-label { font-weight: 600; font-size: 0.875rem; }
.funnel-value { font-size: 1.2rem; font-weight: 700; }
@keyframes pulseHighlight {
    0%, 100% { background-color: transparent; }
    50% { background-color: rgba(255, 255, 255, 0.3); }
}
.animate-pulse {
    animation: pulseHighlight 0.6s ease-out;
}
@media (prefers-reduced-motion: reduce) {
    .animate-pulse { animation: none !important; }
}
</style>

@endsection

@push('scripts')
@push('scripts')
<script>
// ======== TOAST HELPER ========
function showToast(message, type = 'info') {
    const colors = {
        success: 'bg-success',
        warning: 'bg-warning text-dark',
        info:    'bg-info text-white',
        error:   'bg-danger'
    };
    const el = document.createElement('div');
    el.className = `toast align-items-center ${colors[type] || 'bg-info text-white'} border-0`;
    el.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
    const container = document.getElementById('toastContainer');
    container.innerHTML = ''; // one toast at a time (cleaner UX)
    container.appendChild(el);
    new bootstrap.Toast(el, { delay: 3500 }).show();
}

// ======== POLYFILL FOR :contains (FOR OLDER BROWSERS) ========
if (!CSS.supports?.('selector(:has(*))')) {
    HTMLElement.prototype.containsText = function(text) {
        return this.innerText.includes(text);
    };
    const origQuery = document.querySelectorAll;
    document.querySelectorAll = function(selector) {
        if (selector.includes(':contains(')) {
            const [base, txt] = selector.split(':contains(');
            const text = txt.slice(0, -1).replace(/['"]/g, '');
            return Array.from(origQuery.call(document, base)).filter(el => el.containsText(text));
        }
        return origQuery.call(document, selector);
    };
}

// ======== DYNAMIC DATA (SIMULATED — REPLACE WITH LARAVEL DATA LATER) ========
const escalationData = {
    2: { student: "Ahmed Samir", agent: "Noura Abdelrahman", type: "financial", program: "Python Bootcamp" }
};

// ======== REAL-TIME STATE TRACKER ========
const state = {
    urgentItems: {
        2: true, // Ahmed Samir financial
        3: true  // Laila coaching
    },
    agents: {
        'Laila': { quality: 56, qualified: 2, row: null }
    }
};

// ======== UPDATE UI BASED ON STATE ========
function updateUI() {
    // Update urgent count badge
    const activeUrgent = Object.values(state.urgentItems).filter(v => v).length;
    const badge = document.querySelector('.card-header.bg-danger .badge');
    if (badge) badge.textContent = activeUrgent;

    // Hide/show priority banner
    const banner = document.getElementById('priorityBanner');
    if (banner) banner.style.display = activeUrgent > 0 ? 'block' : 'none';

    // Update pending reviews KPI
    const pendingEl = document.getElementById('pendingReviews');
    if (pendingEl) pendingEl.textContent = activeUrgent;

    // Update Laila’s row if exists
    const lailaRow = document.querySelector('tr:contains("Laila")');
    if (lailaRow && state.agents.Laila) {
        const badge = lailaRow.querySelector('.badge');
        badge.textContent = `${state.agents.Laila.quality}%`;
        badge.className = `badge ${state.agents.Laila.quality >= 80 ? 'bg-success' : state.agents.Laila.quality >= 70 ? 'bg-warning text-dark' : 'bg-danger'}`;
        lailaRow.className = `table-${state.agents.Laila.quality >= 80 ? 'success' : state.agents.Laila.quality >= 70 ? 'warning' : 'danger'}`;
    }
}

// ======== DOM READY ========
document.addEventListener('DOMContentLoaded', function () {

    // 🔹 FILTER TO PENDING REVIEWS
    document.getElementById('filterPendingBtn')?.addEventListener('click', function() {
        showToast(__('🔍 Filtering to ":section"...', { section: __('Pending Reviews') }), 'info');
        setTimeout(() => window.location.href = "{{ route('sales.manager.pending-reviews', ['locale' => app()->getLocale()]) }}", 800);
    });

    // 🔹 FINANCIAL ESCALATION BUTTONS
    document.querySelectorAll('.financial-escalation').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = parseInt(this.dataset.id);
            const data = escalationData[id];
            if (data) {
                document.getElementById('financialEscalationStudent').textContent = data.student;
                document.getElementById('financialStudentName').textContent = data.student;
            }
            new bootstrap.Modal(document.getElementById('financialEscalationModal')).show();
        });
    });

    // 🔹 COACHING BUTTONS
    document.querySelectorAll('.start-coaching').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('coachingAgentName').textContent = "Laila Mahmoud";
            new bootstrap.Modal(document.getElementById('coachingModal')).show();
        });
    });

    // 🔹 APPROVE FINANCIAL PLAN
    document.getElementById('approveFinancialBtn')?.addEventListener('click', function() {
        const student = "Ahmed Samir";
        
        // ✅ Hide from urgent list
        state.urgentItems[2] = false;
        const urgentItem = document.querySelector('.list-group-item:contains("Ahmed Samir")');
        if (urgentItem) urgentItem.style.display = 'none';
        
        // ✅ Update UI
        updateUI();
        
        // ✅ Show toasts
        showToast(__('✅ :student\'s scholarship approved', { student }), 'success');
        setTimeout(() => showToast(__('📧 Accounting & Customer Success notified'), 'info'), 1000);
        
        // ✅ Close modal
        bootstrap.Modal.getInstance(document.getElementById('financialEscalationModal'))?.hide();
    });

    // 🔹 NOTIFY ACCOUNTING (from dropdown)
    document.getElementById('notifyAccountingBtn')?.addEventListener('click', function(e) {
        e.preventDefault();
        showToast(__('📧 Scholarship request sent to Accounting (:student)', { student: 'Ahmed Hassan' }), 'info');
    });

    // 🔹 NOTIFY CUSTOMER SUCCESS
    document.getElementById('notifyCSBtn')?.addEventListener('click', function(e) {
        e.preventDefault();
        showToast(__('📧 Student profile sent to Customer Success'), 'info');
    });

    // 🔹 START COACHING SESSION
    document.getElementById('startCoachingBtn')?.addEventListener('click', function() {
        // ✅ Simulate coaching effect
        state.agents.Laila.quality = 75;
        state.agents.Laila.qualified = 4;
        state.urgentItems[3] = false;

        // ✅ Update UI
        updateUI();

        // ✅ Toasts
        showToast(__('✅ Coaching session started for :agent', { agent: 'Laila Mahmoud' }), 'success');
        setTimeout(() => {
            showToast(__('📈 :agent\'s quality score improved to :score%!', { agent: 'Laila', score: 75 }), 'success');
            // Update avg quality in KPI
            const avgEl = document.getElementById('avgQuality');
            if (avgEl) avgEl.textContent = '4.5';
        }, 1500);

        // ✅ Close modal
        bootstrap.Modal.getInstance(document.getElementById('coachingModal'))?.hide();
    });

    // 🔹 CREATE WEEKEND GROUP
    document.getElementById('createWeekendGroupBtn')?.addEventListener('click', function() {
        showToast(__('✅ Weekend group ":name" created (:current/:required)', { name: 'Python Sat AM', current: 5, required: 8 }), 'success');
        setTimeout(() => {
            showToast(__('📧 :count students and others notified', { count: 5, others: 'Karim Fawzy' }), 'info');
        }, 800);
    });

    // 🔹 PUBLISH SCRIPT
    document.querySelectorAll('.publish-script-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            showToast(__('✅ :script published to all agents', { script: 'Data Science Script v1.9' }), 'success');
        });
    });

    // 🔹 LATER / CANCEL BUTTONS
    document.querySelectorAll('.btn-outline-secondary, .btn-secondary').forEach(btn => {
        if (btn.textContent.includes('Later') || btn.textContent.includes('Cancel')) {
            btn.addEventListener('click', function() {
                const modal = this.closest('.modal');
                if (modal) bootstrap.Modal.getInstance(modal)?.hide();
            });
        }
    });

    // 🔹 FUNNEL STEP CLICK (DRILL-DOWN)
    document.querySelectorAll('.funnel-step').forEach(step => {
        step.addEventListener('click', function() {
            const stage = this.querySelector('.funnel-label')?.textContent?.trim();
            const value = this.querySelector('.funnel-value')?.textContent?.trim();
            showToast(`<strong>${stage}</strong><br>${__(':count leads in this stage', { count: value.split(' ')[0] })}`, 'info');
        });
    });

    // 🔹 INITIAL UI SYNC
    setTimeout(updateUI, 100);
});

// 🔧 Laravel-style __() helper for JS (supports placeholders like {name})
window.__ = function (key, replacements = {}) {
    let text = key;
    try {
        // Try Laravel translation first (if blade injected)
        @if (isset($__env))
            const trans = @json(__('js'));
            if (trans && trans[key]) text = trans[key];
        @endif
    } catch (e) {}
    
    // Fallback: simple placeholder replace
    Object.entries(replacements).forEach(([key, value]) => {
        text = text.replace(new RegExp(`:${key}`, 'g'), value);
    });
    return text;
};
</script>
@endpush