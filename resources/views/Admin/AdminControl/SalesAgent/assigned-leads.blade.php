@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}">
            Sales Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active">Assigned Leads</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-user-check me-1"></i> Assigned Leads
            </h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignNewModal">
                <i class="fas fa-user-plus me-1"></i> Assign New
            </button>
        </div>

        <div class="card-body">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1"><span id="assignedCount">22</span></h5>
                            <small class="text-muted">Assigned Leads</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1"><span id="qualifiedCount">8</span></h5>
                            <small>Qualified</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1"><span id="paymentPendingCount">5</span></h5>
                            <small>Payment Pending</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1"><span id="atRiskCount">2</span></h5>
                            <small>At Risk</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Agent</label>
                    <select class="form-select" id="filterAgent">
                        <option value="all">All Agents</option>
                        <option value="omar">Omar Hassan</option>
                        <option value="laila">Laila Mahmoud</option>
                        <option value="noura">Noura Abdelrahman</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="filterStatus">
                        <option value="all">All Statuses</option>
                        <option value="in-progress">In Progress</option>
                        <option value="qualified">Qualified</option>
                        <option value="payment-pending">Payment Pending</option>
                        <option value="at-risk">At Risk</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-outline-primary w-100" id="applyFilter">
                        <i class="fas fa-filter me-1"></i> Apply
                    </button>
                </div>
            </div>

            <!-- Assigned Leads Table -->
            <div class="table-responsive">
                <table class="table table-striped" id="assignedLeadsTable">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Agent</th>
                            <th>Program</th>
                            <th>Status</th>
                            <th>Last Contact</th>
                            <th>Next Step</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-warning" data-agent="omar" data-status="in-progress">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Ahmed Samir</strong>
                                </div>
                            </td>
                            <td>Omar Hassan</td>
                            <td>Python Bootcamp</td>
                            <td><span class="badge bg-warning text-dark">In Progress</span></td>
                            <td>Today, 10:15 AM</td>
                            <td>Send Syllabus</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary update-lead" data-id="1">
                                    <i class="fas fa-edit me-1"></i> Update
                                </button>
                            </td>
                        </tr>
                        <tr class="table-danger" data-agent="laila" data-status="at-risk">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Mohamed Ali</strong>
                                </div>
                            </td>
                            <td>Laila Mahmoud</td>
                            <td>Data Science</td>
                            <td><span class="badge bg-danger">At Risk</span></td>
                            <td>3 days ago</td>
                            <td>Follow-up Call</td>
                            <td>
                                <button class="btn btn-sm btn-danger escalate-lead" data-id="2">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Escalate
                                </button>
                            </td>
                        </tr>
                        <tr class="table-success" data-agent="noura" data-status="qualified">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Sara Hassan</strong>
                                </div>
                            </td>
                            <td>Noura Abdelrahman</td>
                            <td>Frontend Dev</td>
                            <td><span class="badge bg-success">Qualified</span></td>
                            <td>Yesterday</td>
                            <td>Schedule Assessment</td>
                            <td>
                                <button class="btn btn-sm btn-success handoff-cs" data-id="3">
                                    <i class="fas fa-user-friends me-1"></i> Handoff to CS
                                </button>
                            </td>
                        </tr>
                        <tr class="table-warning" data-agent="omar" data-status="payment-pending">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Karim Fawzy</strong>
                                </div>
                            </td>
                            <td>Omar Hassan</td>
                            <td>Python Bootcamp</td>
                            <td><span class="badge bg-warning text-dark">Payment Pending</span></td>
                            <td>Today, 11:30 AM</td>
                            <td>Confirm Payment</td>
                            <td>
                                <button class="btn btn-sm btn-warning confirm-payment" data-id="4">
                                    <i class="fas fa-money-check me-1"></i> Confirm Payment
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Agent Workload -->
            <div class="card mt-4">
                <div class="card-header">
                    <i class="fas fa-tasks me-1"></i> Agent Workload
                </div>
                <div class="card-body">
                    <div class="progress mb-2">
                        <div class="progress-bar bg-success" style="width: 75%" id="omarProgress">Omar Hassan (15/20)</div>
                    </div>
                    <div class="progress mb-2">
                        <div class="progress-bar bg-warning" style="width: 90%" id="lailaProgress">Laila Mahmoud (18/20)</div>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 60%" id="nouraProgress">Noura Abdelrahman (12/20)</div>
                    </div>
                    <small class="text-muted mt-2">Max: 20 leads/agent</small>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal: Assign New Lead -->
<div class="modal fade" id="assignNewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-1"></i> Assign New Lead
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Student Name</label>
                    <input type="text" class="form-control" id="newStudentName" placeholder="e.g., Ahmed Samir">
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="tel" class="form-control" id="newStudentPhone" placeholder="+20 100 123 4567">
                </div>
                <div class="mb-3">
                    <label class="form-label">Program</label>
                    <select class="form-select" id="newProgram">
                        <option value="Python Bootcamp">Python Bootcamp</option>
                        <option value="Data Science">Data Science</option>
                        <option value="Frontend Dev">Frontend Dev</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Source</label>
                    <select class="form-select" id="newSource">
                        <option value="whatsapp">WhatsApp</option>
                        <option value="website">Website</option>
                        <option value="event">Event</option>
                        <option value="facebook">Facebook</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Assign To</label>
                    <select class="form-select" id="newAgent">
                        <option value="Omar Hassan">Omar Hassan</option>
                        <option value="Laila Mahmoud">Laila Mahmoud</option>
                        <option value="Noura Abdelrahman">Noura Abdelrahman</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Initial Note</label>
                    <textarea class="form-control" id="newNote" rows="2" placeholder="e.g., Student requested evening sessions..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveNewLeadBtn">
                    <i class="fas fa-save me-1"></i> Save & Assign
                </button>
            </div>
        </div>
    </div>
</div>



<!-- Modal: Confirm Payment -->
<div class="modal fade" id="confirmPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-money-check me-1"></i> Confirm Payment: <span id="paymentStudentName">Karim Fawzy</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Confirm that <strong>Karim Fawzy</strong> has paid the first installment.
                </div>

                <div class="mb-3">
                    <label class="form-label">Amount Paid</label>
                    <input type="text" class="form-control" value="3,200" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select class="form-select">
                        <option>Bank Transfer</option>
                        <option>Fawry</option>
                        <option>Vodafone Cash</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Receipt</label>
                    <input type="file" class="form-control" accept="image/*,.pdf">
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="notifyCS" checked>
                    <label class="form-check-label" for="notifyCS">
                        Notify Customer Success team
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="notifyAccounting" checked>
                    <label class="form-check-label" for="notifyAccounting">
                        Notify Accounting team
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="confirmPaymentBtn">
                    <i class="fas fa-check-circle me-1"></i> Confirm Payment
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Handoff to CS -->
<div class="modal fade" id="handoffCSModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user-friends me-1"></i> Handoff to Customer Success: <span id="csStudentName">Sara Hassan</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-1"></i>
                    You are about to hand off <strong>Sara Hassan</strong> to Customer Success. 
                    <strong>Payment must be confirmed first.</strong>
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Plan</label>
                    <select class="form-select">
                        <option value="full">Full Payment (7,000 EGP)</option>
                        <option value="2" selected>2 Installments (3,500 / 3,500)</option>
                        <option value="3">3 Installments (2,800 / 2,100 / 2,100)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Special Notes for CS</label>
                    <textarea class="form-control" rows="2" placeholder="e.g., Student needs weekend schedule...">Student showed high motivation but needs support with time management.</textarea>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="notifyCS2" checked>
                    <label class="form-check-label" for="notifyCS2">
                        Notify Customer Success team
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="handoffCSBtn">
                    <i class="fas fa-paper-plane me-1"></i> Handoff to CS
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script>
// 🔹 REALISTIC ASSIGNED LEADS DATA
const assignedLeadsData = [
    {
        id: 1, name: "Ahmed Samir", agent: "Omar Hassan", program: "Python Bootcamp",
        status: "in-progress", lastContact: "Today, 10:15 AM", nextStep: "Send Syllabus",
        avatar: "/dist/img/person.png", atRisk: false
    },
    {
        id: 2, name: "Mohamed Ali", agent: "Laila Mahmoud", program: "Data Science",
        status: "at-risk", lastContact: "3 days ago", nextStep: "Follow-up Call",
        avatar: "/dist/img/person.png", atRisk: true
    },
    {
        id: 3, name: "Sara Hassan", agent: "Noura Abdelrahman", program: "Frontend Dev",
        status: "qualified", lastContact: "Yesterday", nextStep: "Schedule Assessment",
        avatar: "/dist/img/person.png", atRisk: false
    },
    {
        id: 4, name: "Karim Fawzy", agent: "Omar Hassan", program: "Python Bootcamp",
        status: "payment-pending", lastContact: "Today, 11:30 AM", nextStep: "Confirm Payment",
        avatar: "/dist/img/person.png", atRisk: false
    },
    {
        id: 5, name: "Youssef Ibrahim", agent: "Laila Mahmoud", program: "Data Science",
        status: "in-progress", lastContact: "Today, 9:20 AM", nextStep: "Send Program Details",
        avatar: "/dist/img/person.png", atRisk: false
    },
    {
        id: 6, name: "Aya Nabil", agent: "Omar Hassan", program: "Frontend Dev",
        status: "qualified", lastContact: "2 days ago", nextStep: "Confirm Payment Plan",
        avatar: "/dist/img/person.png", atRisk: false
    }
];

// 🔹 GLOBAL STATE
let currentLeadInModal = null;
let filterAgent = 'all';
let filterStatus = 'all';

// 🔹 UPDATE STATS DYNAMICALLY
function updateStats() {
    const assigned = assignedLeadsData.length;
    const qualified = assignedLeadsData.filter(l => l.status === 'qualified').length;
    const paymentPending = assignedLeadsData.filter(l => l.status === 'payment-pending').length;
    const atRisk = assignedLeadsData.filter(l => l.atRisk).length;

    document.getElementById('assignedCount').textContent = assigned;
    document.getElementById('qualifiedCount').textContent = qualified;
    document.getElementById('paymentPendingCount').textContent = paymentPending;
    document.getElementById('atRiskCount').textContent = atRisk;
}

// 🔹 UPDATE AGENT WORKLOAD
function updateWorkload() {
    const agents = {
        'Omar Hassan': { max: 20, count: 0 },
        'Laila Mahmoud': { max: 20, count: 0 },
        'Noura Abdelrahman': { max: 20, count: 0 }
    };

    assignedLeadsData.forEach(lead => {
        if (agents[lead.agent]) {
            agents[lead.agent].count++;
        }
    });

    Object.entries(agents).forEach(([name, data]) => {
        const el = document.getElementById(name.split(' ')[0].toLowerCase() + 'Progress');
        if (el) {
            const width = Math.min(100, Math.round((data.count / data.max) * 100));
            el.style.width = `${width}%`;
            el.textContent = `${name} (${data.count}/${data.max})`;
            el.className = 'progress-bar ' + (
                width < 75 ? 'bg-success' : 
                width < 90 ? 'bg-warning' : 'bg-danger'
            );
        }
    });
}

// 🔹 RENDER TABLE
function renderTable() {
    const filtered = assignedLeadsData.filter(lead => {
        const agentMatch = filterAgent === 'all' || lead.agent.toLowerCase().includes(filterAgent);
        const statusMatch = filterStatus === 'all' || lead.status === filterStatus;
        return agentMatch && statusMatch;
    });

    const tbody = document.querySelector('#assignedLeadsTable tbody');
    tbody.innerHTML = filtered.map(lead => {
        const rowClass = {
            'in-progress': 'table-warning',
            'at-risk': 'table-danger',
            'qualified': 'table-success',
            'payment-pending': 'table-warning',
            'pending-cs': 'table-info'
        }[lead.status] || '';

        let actionBtn = '';
        if (lead.status === 'in-progress') {
            actionBtn = `<button class="btn btn-sm btn-outline-primary update-lead" data-id="${lead.id}">
                <i class="fas fa-edit me-1"></i> Update
            </button>`;
        } else if (lead.status === 'at-risk') {
            actionBtn = `<button class="btn btn-sm btn-danger escalate-lead" data-id="${lead.id}">
                <i class="fas fa-exclamation-triangle me-1"></i> Escalate
            </button>`;
        } else if (lead.status === 'qualified') {
            actionBtn = `<button class="btn btn-sm btn-success handoff-cs" data-id="${lead.id}">
                <i class="fas fa-user-friends me-1"></i> Handoff to CS
            </button>`;
        } else if (lead.status === 'payment-pending') {
            actionBtn = `<button class="btn btn-sm btn-warning confirm-payment" data-id="${lead.id}">
                <i class="fas fa-money-check me-1"></i> Confirm Payment
            </button>`;
        } else if (lead.status === 'pending-cs') {
            actionBtn = `<button class="btn btn-sm btn-outline-secondary" disabled>
                Handed Off
            </button>`;
        }

        return `
        <tr class="${rowClass} fadeIn" data-agent="${lead.agent.split(' ')[0].toLowerCase()}" data-status="${lead.status}" data-id="${lead.id}">
            <td>
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2">
                        <img src="${lead.avatar}" alt="..." class="avatar-img rounded-circle">
                    </div>
                    <strong>${lead.name}</strong>
                </div>
            </td>
            <td>${lead.agent}</td>
            <td>${lead.program}</td>
            <td><span class="badge ${{
                'in-progress': 'bg-warning text-dark',
                'at-risk': 'bg-danger',
                'qualified': 'bg-success',
                'payment-pending': 'bg-warning text-dark',
                'pending-cs': 'bg-info'
            }[lead.status] || 'bg-light'}">${lead.status.split('-').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ')}</span></td>
            <td>${lead.lastContact}</td>
            <td>${lead.nextStep}</td>
            <td>${actionBtn}</td>
        </tr>`;
    }).join('');

    // Bind events
    document.querySelectorAll('.update-lead').forEach(btn => {
        btn.onclick = function() {
            const id = parseInt(this.dataset.id);
            const lead = assignedLeadsData.find(l => l.id === id);
            if (lead) showToast(`✅ ${lead.name} updated successfully`, 'success');
        };
    });

    document.querySelectorAll('.escalate-lead').forEach(btn => {
        btn.onclick = function() {
            const id = parseInt(this.dataset.id);
            const lead = assignedLeadsData.find(l => l.id === id);
            if (lead) {
                lead.status = 'escalated';
                lead.atRisk = false;
                renderTable();
                // Simulate adding to priority banner
                const banner = parent.document.getElementById('priorityBanner') || 
                              top.document.getElementById('priorityBanner');
                if (banner) {
                    banner.style.display = 'block';
                    let html = banner.querySelector('div').innerHTML;
                    if (!html.includes(lead.name)) {
                        html = html.replace(/<strong>(\d+)/, (_, n) => `<strong>${parseInt(n)+1}`);
                        html = html.replace(/<\/small>/, ` • ${lead.name} escalated</small>`);
                        banner.querySelector('div').innerHTML = html;
                    }
                }
                showToast(`⚠️ ${lead.name} escalated to Sales Manager`, 'warning');
            }
        };
    });

    document.querySelectorAll('.confirm-payment').forEach(btn => {
        btn.onclick = function() {
            const id = parseInt(this.dataset.id);
            const lead = assignedLeadsData.find(l => l.id === id);
            if (lead) {
                currentLeadInModal = lead;
                document.getElementById('paymentStudentName').textContent = lead.name;
                new bootstrap.Modal(document.getElementById('confirmPaymentModal')).show();
            }
        };
    });

    document.querySelectorAll('.handoff-cs').forEach(btn => {
        btn.onclick = function() {
            const id = parseInt(this.dataset.id);
            const lead = assignedLeadsData.find(l => l.id === id);
            if (lead) {
                currentLeadInModal = lead;
                document.getElementById('csStudentName').textContent = lead.name;
                new bootstrap.Modal(document.getElementById('handoffCSModal')).show();
            }
        };
    });
}

// 🔹 TOAST (Improved)
function showToast(message, type = 'info') {
    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center border-0 ${{
        success: 'bg-success',
        warning: 'bg-warning text-dark',
        info: 'bg-info text-white'
    }[type] || 'bg-info text-white'}`;
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
    
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        document.body.appendChild(container);
    }
    container.innerHTML = '';
    container.appendChild(toastEl);
    new bootstrap.Toast(toastEl, { delay: 3000 }).show();
}

// 🔹 CONFIRM PAYMENT
document.getElementById('confirmPaymentBtn')?.addEventListener('click', function() {
    if (!currentLeadInModal) return;
    
    const lead = currentLeadInModal;
    lead.status = 'qualified';
    lead.nextStep = 'Schedule Assessment';
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('confirmPaymentModal'))?.hide();
    
    // Update UI
    // 🔹 ASSIGN NEW LEAD
document.getElementById('saveNewLeadBtn')?.addEventListener('click', function() {
    const name = document.getElementById('newStudentName').value.trim();
    const phone = document.getElementById('newStudentPhone').value.trim();
    const program = document.getElementById('newProgram').value;
    const source = document.getElementById('newSource').value;
    const agent = document.getElementById('newAgent').value;
    const note = document.getElementById('newNote').value.trim();

    if (!name || !phone || !agent) {
        showToast('⚠️ Please fill required fields', 'warning');
        return;
    }

    // Create new lead
    const newLead = {
        id: assignedLeadsData.length + 1,
        name: name,
        agent: agent,
        program: program,
        status: 'in-progress',
        lastContact: 'Just now',
        nextStep: 'Initial Contact',
        avatar: "/dist/img/person.png",
        atRisk: false
    };

    // Add to data
    assignedLeadsData.push(newLead);

    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('assignNewModal'))?.hide();

    // Reset form
    document.getElementById('newStudentName').value = '';
    document.getElementById('newStudentPhone').value = '';
    document.getElementById('newNote').value = '';

    // Update UI
    renderTable();
    updateStats();
    updateWorkload();

    showToast(`✅ ${name} assigned to ${agent}`, 'success');
});
    renderTable();
    updateStats();
    updateWorkload();
    
    // Simulate notifications
    showToast(`✅ ${lead.name}'s payment confirmed`, 'success');
    setTimeout(() => showToast(`📧 CS and Accounting notified`, 'info'), 800);
});

// 🔹 HANDOFF TO CS
document.getElementById('handoffCSBtn')?.addEventListener('click', function() {
    if (!currentLeadInModal) return;
    
    const lead = currentLeadInModal;
    lead.status = 'pending-cs';
    lead.nextStep = 'CS Onboarding';
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('handoffCSModal'))?.hide();
    
    // Update UI
    renderTable();
    updateStats();
    updateWorkload();
    
    // Simulate system updates
    showToast(`✅ ${lead.name} handed off to Customer Success`, 'success');
    setTimeout(() => {
        showToast(`📧 CS team notified`, 'info');
        // Optional: log to dashboard recent activity
        try {
            const activityList = parent.document.querySelector('#recentActivityList') || 
                                top.document.querySelector('#recentActivityList');
            if (activityList) {
                const newItem = document.createElement('li');
                newItem.className = 'list-group-item';
                newItem.innerHTML = `<i class="fas fa-check-circle text-success me-2"></i>
                    <strong>${lead.agent}</strong> handed off <strong>${lead.name}</strong>
                    <small class="float-end text-muted">Just now</small>`;
                activityList.prepend(newItem);
            }
        } catch (e) {}
    }, 1000);
});

// 🔹 FILTER
document.getElementById('applyFilter')?.addEventListener('click', function() {
    filterAgent = document.getElementById('filterAgent').value;
    filterStatus = document.getElementById('filterStatus').value;
    renderTable();
    showToast('✅ Filter applied', 'info');
});

// 🔹 INIT
document.addEventListener('DOMContentLoaded', function() {
    renderTable();
    updateStats();
    updateWorkload();
});
</script>
@endsection