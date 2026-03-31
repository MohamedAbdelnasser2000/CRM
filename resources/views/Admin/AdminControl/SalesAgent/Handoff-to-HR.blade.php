@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.agent.dashboard') }}">
            Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active">Handoff to Customer Success</li>
@endsection

@section('content')

<div class="col-md-12">
    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="readyForHandoff">5</span></h5>
                    <small class="text-muted">Ready for Handoff</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="handedOff">3</span></h5>
                    <small>Handed Off</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="enrolled">2</span></h5>
                    <small>Enrolled</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="paymentPending">1</span></h5>
                    <small>Payment Pending</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Handoff Process -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-sync-alt me-1"></i> Handoff Process
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col">
                    <div class="avatar avatar-md bg-light text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <small>1. Qualified Lead</small>
                </div>
                <div class="col">
                    <div class="avatar avatar-md bg-light text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <small>2. Payment Agreement</small>
                </div>
                <div class="col">
                    <div class="avatar avatar-md bg-light text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <small>3. Handoff to CS</small>
                </div>
                <div class="col">
                    <div class="avatar avatar-md bg-light text-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <small>4. Enrolled</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Handoff Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-exchange-alt me-1"></i> Ready for Handoff
            </h4>
            <button class="btn btn-outline-secondary" id="refreshHandoff">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="handoffTable">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Screening</th>
                            <th>Payment Plan</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td><input type="checkbox" class="lead-checkbox" data-id="1"></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Ahmed Samir</strong>
                                </div>
                            </td>
                            <td>Python Bootcamp</td>
                            <td><span class="badge bg-warning text-dark">20/25</span></td>
                            <td>3,200 / 2,400 / 2,400</td>
                            <td><span class="badge bg-success">Qualified</span></td>
                            <td>
                                <button class="btn btn-sm btn-success handoff-lead" data-id="1">
                                    <i class="fas fa-check me-1"></i> Handoff
                                </button>
                            </td>
                        </tr>
                        <tr class="table-warning">
                            <td><input type="checkbox" class="lead-checkbox" data-id="2"></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Noura Abdelrahman</strong>
                                </div>
                            </td>
                            <td>Data Science</td>
                            <td><span class="badge bg-warning text-dark">22/25</span></td>
                            <td>—</td>
                            <td><span class="badge bg-warning text-dark">Payment Pending</span></td>
                            <td>
                                <button class="btn btn-sm btn-warning confirm-payment" data-id="2">
                                    <i class="fas fa-money-check me-1"></i> Confirm Payment
                                </button>
                            </td>
                        </tr>
                        <tr class="table-info">
                            <td><input type="checkbox" class="lead-checkbox" data-id="3"></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Sara Hassan</strong>
                                </div>
                            </td>
                            <td>Frontend Dev</td>
                            <td><span class="badge bg-warning text-dark">18/25</span></td>
                            <td>—</td>
                            <td><span class="badge bg-info">Pending CS</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    Handed Off
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Handoff Preview -->
    <div class="card mt-4">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="fas fa-file-alt me-1"></i> Handoff Preview
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <i class="fas fa-user me-1"></i> Student Info
                        </div>
                        <div class="card-body">
                            <ul class="mb-0">
                                <li><strong>Name:</strong> Ahmed Samir</li>
                                <li><strong>Email:</strong> ahmed.s@example.com</li>
                                <li><strong>Phone:</strong> +201011880064</li>
                                <li><strong>Source:</strong> WhatsApp</li>
                                <li><strong>Commitment:</strong> 12+ hrs/week</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <i class="fas fa-clipboard-check me-1"></i> Screening Summary
                        </div>
                        <div class="card-body">
                            <ul class="mb-0">
                                <li><strong>Academic:</strong> Year 3</li>
                                <li><strong>Coding:</strong> Yes (Python)</li>
                                <li><strong>Goal:</strong> Get a job in tech</li>
                                <li><strong>Score:</strong> 20/25</li>
                                <li><strong>Status:</strong> Qualified</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header bg-warning text-dark">
                            <i class="fas fa-hand-holding-usd me-1"></i> Payment Details
                        </div>
                        <div class="card-body">
                            <ul class="mb-0">
                                <li><strong>Total Fee:</strong> EGP 8,000</li>
                                <li><strong>Payment Plan:</strong> 3,200 / 2,400 / 2,400</li>
                                <li><strong>Method:</strong> Bank Transfer</li>
                                <li><strong>Status:</strong> <span class="badge bg-success">Paid (1st)</span></li>
                                <li><strong>Next Due:</strong> Jan 27, 2026</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CS Requirements -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-list-check me-1"></i> Customer Success Requirements
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-check-circle text-success me-1"></i> Required Information</h6>
                    <ul class="mb-0">
                        <li>Complete screening form (all 4 questions)</li>
                        <li>Payment confirmation (receipt uploaded)</li>
                        <li>Student's main concerns/goals</li>
                        <li>Recommended next step</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-clock text-primary me-1"></i> SLA</h6>
                    <ul class="mb-0">
                        <li><strong>Handoff to CS:</strong> Within 1 hour of payment confirmation</li>
                        <li><strong>CS First Contact:</strong> Within 24 hours</li>
                        <li><strong>Course Start:</strong> Within 48 hours</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Handoff Confirmation -->
<div class="modal fade" id="handoffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-1"></i> Confirm Handoff: <span id="handoffStudentName">Ahmed Samir</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-1"></i>
                    You are about to hand off <strong id="handoffStudentFullName">Ahmed Samir</strong> to Customer Success. 
                    <strong>Payment must be confirmed first.</strong>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-user me-1"></i> Student Information
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li><strong>Program:</strong> <span id="handoffProgram">Python Bootcamp</span></li>
                                    <li><strong>Screening Score:</strong> <span id="handoffScore">20/25</span></li>
                                    <li><strong>Status:</strong> <span class="badge bg-success">Qualified</span></li>
                                </ul>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header bg-warning text-dark">
                                <i class="fas fa-hand-holding-usd me-1"></i> Payment Plan
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Total Fee</label>
                                    <input type="text" class="form-control" value="8000" disabled>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Payment Plan</label>
                                    <select class="form-select" id="paymentPlan">
                                        <option value="full">Full Payment (8,000 EGP)</option>
                                        <option value="2" selected>2 Installments (4,000 / 4,000)</option>
                                        <option value="3">3 Installments (3,200 / 2,400 / 2,400)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Payment Method</label>
                                    <select class="form-select" id="paymentMethod">
                                        <option value="bank">Bank Transfer</option>
                                        <option value="fawry">Fawry</option>
                                        <option value="vodafone">Vodafone Cash</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-upload me-1"></i> Upload Receipt
                            </div>
                            <div class="card-body">
                                <div class="upload-area" id="receiptUploadArea">
                                    <div class="upload-placeholder" id="receiptUploadPlaceholder">
                                        <i class="fas fa-file-invoice fa-2x text-muted mb-2"></i>
                                        <p class="text-muted mb-1">Drag & drop receipt or click to upload</p>
                                        <p class="small text-muted mb-0">PDF, JPG, PNG up to 5MB</p>
                                        <input type="file" id="receiptInput" accept="image/*,.pdf" class="d-none">
                                        <button class="btn btn-sm btn-outline-primary mt-2" id="browseReceiptBtn">
                                            <i class="fas fa-folder-open me-1"></i> Browse
                                        </button>
                                    </div>
                                    
                                    <div class="upload-preview d-none" id="receiptPreview">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="avatar avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-check"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <div class="d-flex justify-content-between">
                                                    <strong id="receiptFileName">receipt.pdf</strong>
                                                    <span id="receiptFileSize" class="text-muted">1.2 MB</span>
                                                </div>
                                                <small class="text-success" id="uploadStatus"><i class="fas fa-check-circle me-1"></i> Uploaded</small>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                <button class="btn btn-sm btn-outline-danger" id="removeReceiptBtn" title="Remove">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">Special Notes for CS</label>
                                    <textarea class="form-control" rows="2" placeholder="e.g., Student needs weekend schedule...">Student showed high motivation but needs support with family expectations.</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <i class="fas fa-bullseye me-1"></i> Recommended Next Step
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="nextStep" id="stepStandard" checked>
                            <label class="form-check-label" for="stepStandard">
                                <strong>Standard Onboarding</strong> — Student is ready to start
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="nextStep" id="stepCounseling">
                            <label class="form-check-label" for="stepCounseling">
                                <strong>Career Counseling</strong> — Student needs guidance before start
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="nextStep" id="stepFoundation">
                            <label class="form-check-label" for="stepFoundation">
                                <strong>Foundation Course</strong> — Student needs preparatory training
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="confirmHandoffBtn">
                    <i class="fas fa-paper-plane me-1"></i> Handoff to CS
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
                    <i class="fas fa-money-check me-1"></i> Confirm Payment: <span id="paymentStudentName">Noura Abdelrahman</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Confirm that <strong>Noura Abdelrahman</strong> has paid the first installment.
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

<style>
.upload-area {
    border: 2px dashed #e9ecef;
    border-radius: 6px;
    padding: 15px;
    cursor: pointer;
    transition: all 0.3s;
}

.upload-area:hover {
    border-color: #007bff;
    background-color: #f8f9fa;
}

.upload-placeholder {
    text-align: center;
    padding: 20px 10px;
}

.upload-placeholder:hover {
    opacity: 0.8;
}

.upload-preview {
    padding: 10px;
}

#receiptUploadArea.dragover {
    border-color: #28a745;
    background-color: #f1f8e9;
}
</style>

@endsection

@section('scripts')
<script>
    // Update counts
    function updateHandoffCounts() {
        const ready = document.querySelectorAll('#handoffTable tbody tr.table-success').length;
        document.getElementById('readyForHandoff').textContent = ready;
    }

    // Select All
    document.getElementById('selectAll')?.addEventListener('change', function() {
        const checked = this.checked;
        document.querySelectorAll('.lead-checkbox').forEach(cb => {
            cb.checked = checked;
        });
    });

    // Refresh Handoff
    document.getElementById('refreshHandoff')?.addEventListener('click', function() {
        showToast('✅ Handoff list refreshed successfully', 'success');
    });

    // Handoff Lead
    document.querySelectorAll('.handoff-lead').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const student = this.closest('tr').querySelector('strong').textContent;
            const program = this.closest('tr').querySelectorAll('td')[2].textContent;
            const score = this.closest('tr').querySelector('.badge').textContent;
            
            document.getElementById('handoffStudentName').textContent = student;
            document.getElementById('handoffStudentFullName').textContent = student;
            document.getElementById('handoffProgram').textContent = program;
            document.getElementById('handoffScore').textContent = score;
            
            const modal = new bootstrap.Modal(document.getElementById('handoffModal'));
            modal.show();
        });
    });

    // Confirm Handoff
    document.getElementById('confirmHandoffBtn')?.addEventListener('click', function() {
        const student = document.getElementById('handoffStudentFullName').textContent;
        
        // Close modal
        bootstrap.Modal.getInstance(document.getElementById('handoffModal')).hide();
        
        // Update row status
        const rows = document.querySelectorAll('#handoffTable tbody tr');
        for (let row of rows) {
            if (row.querySelector('strong')?.textContent === student) {
                row.classList.remove('table-success');
                row.classList.add('table-info');
                row.querySelector('td:nth-child(6)').innerHTML = '<span class="badge bg-info">Pending CS</span>';
                row.querySelector('td:nth-child(7)').innerHTML = '<button class="btn btn-sm btn-outline-secondary" disabled>Handed Off</button>';
                break;
            }
        }
        
        // Update counts
        updateHandoffCounts();
        const handedOff = parseInt(document.getElementById('handedOff').textContent) + 1;
        document.getElementById('handedOff').textContent = handedOff;
        
        // Notify Accounting
        showToast(`✅ ${student} handed off to Customer Success`, 'success');
        setTimeout(() => {
            showToast(`📧 Accounting notified about payment plan`, 'info');
        }, 1000);
    });

    // Confirm Payment
    document.querySelectorAll('.confirm-payment').forEach(btn => {
        btn.addEventListener('click', function() {
            const student = this.closest('tr').querySelector('strong').textContent;
            document.getElementById('paymentStudentName').textContent = student;
            
            const modal = new bootstrap.Modal(document.getElementById('confirmPaymentModal'));
            modal.show();
        });
    });

    // Confirm Payment Button
    document.getElementById('confirmPaymentBtn')?.addEventListener('click', function() {
        const student = document.getElementById('paymentStudentName').textContent;
        
        // Close modal
        bootstrap.Modal.getInstance(document.getElementById('confirmPaymentModal')).hide();
        
        // Update row status
        const rows = document.querySelectorAll('#handoffTable tbody tr');
        for (let row of rows) {
            if (row.querySelector('strong')?.textContent === student) {
                row.classList.remove('table-warning');
                row.classList.add('table-success');
                row.querySelector('td:nth-child(5)').textContent = '3,200 / 2,400 / 2,400';
                row.querySelector('td:nth-child(6)').innerHTML = '<span class="badge bg-success">Qualified</span>';
                row.querySelector('td:nth-child(7)').innerHTML = '<button class="btn btn-sm btn-success handoff-lead" data-id="2"><i class="fas fa-check me-1"></i> Handoff</button>';
                break;
            }
        }
        
        // Update counts
        const paymentPending = parseInt(document.getElementById('paymentPending').textContent) - 1;
        document.getElementById('paymentPending').textContent = paymentPending;
        
        showToast(`💰 ${student}'s payment confirmed. Ready for handoff.`, 'success');
    });

    // Receipt Upload
    document.getElementById('receiptUploadArea')?.addEventListener('click', function(e) {
        if (!e.target.closest('#removeReceiptBtn')) {
            document.getElementById('receiptInput').click();
        }
    });

    document.getElementById('browseReceiptBtn')?.addEventListener('click', function(e) {
        e.stopPropagation();
        document.getElementById('receiptInput').click();
    });

    document.getElementById('receiptInput')?.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            if (file.size > 5 * 1024 * 1024) {
                showToast('⚠️ File size must be less than 5MB', 'warning');
                return;
            }
            
            document.getElementById('receiptFileName').textContent = file.name;
            document.getElementById('receiptFileSize').textContent = (file.size / 1024).toFixed(0) + ' KB';
            document.getElementById('receiptUploadPlaceholder').classList.add('d-none');
            document.getElementById('receiptPreview').classList.remove('d-none');
            document.getElementById('uploadStatus').innerHTML = '<i class="fas fa-check-circle me-1"></i> Uploaded';
        }
    });

    document.getElementById('removeReceiptBtn')?.addEventListener('click', function() {
        document.getElementById('receiptInput').value = '';
        document.getElementById('receiptUploadPlaceholder').classList.remove('d-none');
        document.getElementById('receiptPreview').classList.add('d-none');
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateHandoffCounts();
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