@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Waitlist Management</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Waitlist Management</h4>
            <div class="btn-group">
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-redo me-1"></i> Refresh
                </button>
            </div>
        </div>

        <div class="card-body">
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">24</h5>
                            <small class="text-muted">Total in Waitlist</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">8</h5>
                            <small>Python Bootcamp</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">6</h5>
                            <small>Data Science</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">10</h5>
                            <small>Foundation Programs</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter & Actions -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Program</label>
                    <select class="form-select" id="programFilter">
                        <option value="all">All Programs</option>
                        <option value="python">Python Bootcamp</option>
                        <option value="data">Data Science</option>
                        <option value="web">Frontend Dev</option>
                        <option value="foundation">Foundation Programs</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="all">All</option>
                        <option value="active">Active</option>
                        <option value="invited">Invited</option>
                        <option value="expired">Expired</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-outline-primary w-100">
                        <i class="fas fa-filter me-1"></i> Apply
                    </button>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#bulkInviteModal">
                        <i class="fas fa-envelope me-1"></i> Invite Selected
                    </button>
                </div>
            </div>

            <!-- Waitlist Table -->
            <div class="table-responsive">
                <table
                    id="waitlistTable"
                    class="display table table-striped table-hover"
                >
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Priority</th>
                            <th>Score</th>
                            <th>Since</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="checkbox" class="student-checkbox"></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <div>
                                        <strong>Mariam Khalil</strong><br>
                                        <small class="text-muted">mariam.k@example.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Python Bootcamp</td>
                            <td>
                                <span class="badge bg-success">High</span><br>
                                <small>Graduate + 22/25</small>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">22/25</span>
                            </td>
                            <td>Dec 20, 2025</td>
                            <td><span class="badge bg-info text-dark">Active</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-success" title="Invite to Program">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="student-checkbox" checked></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <div>
                                        <strong>Omar Fathy</strong><br>
                                        <small class="text-muted">omar.f@example.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Python Bootcamp</td>
                            <td>
                                <span class="badge bg-warning text-dark">Medium</span><br>
                                <small>Year 4 + 18/25</small>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">18/25</span>
                            </td>
                            <td>Dec 22, 2025</td>
                            <td><span class="badge bg-info text-dark">Active</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-success" title="Invite to Program">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="student-checkbox"></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <div>
                                        <strong>Laila Hassan</strong><br>
                                        <small class="text-muted">laila.h@example.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Data Science</td>
                            <td>
                                <span class="badge bg-danger">Low</span><br>
                                <small>Year 3 + 14/25</small>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">14/25</span>
                            </td>
                            <td>Dec 24, 2025</td>
                            <td><span class="badge bg-warning text-dark">Invited (2 days ago)</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" title="Resend Invite">
                                    <i class="fas fa-redo"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="student-checkbox"></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <div>
                                        <strong>Karim Ali</strong><br>
                                        <small class="text-muted">karim.a@example.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Foundation: Programming</td>
                            <td>
                                <span class="badge bg-warning text-dark">Medium</span><br>
                                <small>Year 2 + Needs Foundation</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary">—</span>
                            </td>
                            <td>Dec 25, 2025</td>
                            <td><span class="badge bg-info text-dark">Active</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-info" title="Move to Main Program">
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Priority Rules Card -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-sort-amount-down me-2"></i> How Priority Is Calculated
                </div>
                <div class="card-body">
                    <p>Students are ranked automatically by:</p>
                    <ol>
                        <li><strong>Decision Type</strong>:  
                            <span class="badge bg-success">Approved</span> >  
                            <span class="badge bg-warning text-dark">Needs Foundation</span>
                        </li>
                        <li><strong>Academic Status</strong>:  
                            Graduate > Year 4 > Year 3 > Year 2
                        </li>
                        <li><strong>Total Score</strong>: Screening + Live Test
                        </li>
                        <li><strong>Registration Date</strong>: Earlier is higher
                        </li>
                    </ol>
                    <div class="alert alert-light mb-0">
                        <i class="fas fa-sync-alt me-1"></i> Ranking updates in real-time when new students join or scores change.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Invite Student(s) -->
<div class="modal fade" id="bulkInviteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Invitations</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>You are about to invite <strong>2 students</strong> to <strong>Python Bootcamp</strong>.</p>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Priority</th>
                                <th>Seat #</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Mariam Khalil</td>
                                <td><span class="badge bg-success">High</span></td>
                                <td>1</td>
                            </tr>
                            <tr>
                                <td>Omar Fathy</td>
                                <td><span class="badge bg-warning text-dark">Medium</span></td>
                                <td>2</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mb-3">
                    <label class="form-label">Program & Cohort</label>
                    <select class="form-select">
                        <option>Python Bootcamp — Jan 2026 (Cairo)</option>
                        <option>Python Bootcamp — Feb 2026 (Online)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Message Template</label>
                    <select class="form-select">
                        <option>Standard Invitation</option>
                        <option>Urgent (48h to confirm)</option>
                        <option>Early Bird Discount</option>
                    </select>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="sendWhatsApp" checked>
                    <label class="form-check-label" for="sendWhatsApp">
                        Send via WhatsApp
                    </label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="sendEmail" checked>
                    <label class="form-check-label" for="sendEmail">
                        Send via Email
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="notifySales">
                    <label class="form-check-label" for="notifySales">
                        Notify Sales Agent (Ahmed Ali)
                    </label>
                </div>

                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-1"></i>
                    Students will have <strong>72 hours</strong> to confirm.  
                    Unconfirmed seats will be offered to the next in queue.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-paper-plane me-1"></i> Send Invitations (2)
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Student Details -->
<div class="modal fade" id="studentDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Student Details: Mariam Khalil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="avatar avatar-xl mb-3">
                            <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                        </div>
                        <h5>Mariam Khalil</h5>
                        <p class="text-muted">Graduate • Cairo University</p>
                        <p class="text-muted">mariam.k@example.com<br>+20100...</p>
                    </div>
                    <div class="col-md-8">
                        <h6>Waitlist Info</h6>
                        <ul>
                            <li><strong>Program:</strong> Python Bootcamp</li>
                            <li><strong>Added to Waitlist:</strong> Dec 20, 2025</li>
                            <li><strong>Priority Rank:</strong> #1 / 8</li>
                            <li><strong>Status:</strong> <span class="badge bg-info text-dark">Active</span></li>
                        </ul>

                        <h6>Assessment Summary</h6>
                        <ul>
                            <li><strong>Screening Score:</strong> 20/25</li>
                            <li><strong>Live Test:</strong> 22/25 (Coding: Strong)</li>
                            <li><strong>Decision:</strong> ✅ Approved</li>
                            <li><strong>Assessor Notes:</strong> "Excellent logic. Ready for intensive training."</li>
                        </ul>

                        <h6>Actions</h6>
                        <div class="btn-group">
                            <button class="btn btn-success">
                                <i class="fas fa-paper-plane me-1"></i> Invite Now
                            </button>
                            <button class="btn btn-outline-info">
                                <i class="fas fa-arrow-right me-1"></i> Move to Foundation
                            </button>
                            <button class="btn btn-outline-danger">
                                <i class="fas fa-times me-1"></i> Remove from List
                            </button>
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
    // Select all
    document.getElementById('selectAll')?.addEventListener('change', function() {
        document.querySelectorAll('.student-checkbox').forEach(cb => {
            cb.checked = this.checked;
        });
    });

    // Filter by program (basic demo)
    document.getElementById('programFilter')?.addEventListener('change', function() {
        const program = this.value;
        document.querySelectorAll('#waitlistTable tbody tr').forEach(row => {
            if (program === 'all' || row.querySelector('td:nth-child(3)').textContent.trim().includes(program.charAt(0).toUpperCase() + program.slice(1))) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection