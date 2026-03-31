@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Screening Forms</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-filter me-2 text-primary"></i> Screening Forms
            </h4>
            <div class="btn-group">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newFormModal">
                    <i class="fas fa-plus-circle me-1"></i> New Form
                </button>
                <button class="btn btn-outline-secondary" id="previewActiveForm" title="Preview active form as seen by agents">
                    <i class="fas fa-eye me-1"></i> Preview for Agent
                </button>
            </div>
        </div>

        <div class="card-body">
            <!-- Filter Bar -->
            <div class="row mb-4 g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Status</label>
                    <select class="form-select form-select-sm" id="filterStatus">
                        <option value="all">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="draft">Draft</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Target Role</label>
                    <select class="form-select form-select-sm" id="filterRole">
                        <option value="all">All Roles</option>
                        <option value="enrollment_agent">Enrollment Agent</option>
                        <option value="student_success">Student Success Agent</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Last Updated</label>
                    <input type="text" class="form-control form-control-sm" placeholder="e.g., Last 30 days" value="Last 30 days" disabled>
                </div>
            </div>

            <!-- Forms Table -->
            <div class="table-responsive">
                <table
                    id="screeningFormsTable"
                    class="table table-striped table-hover align-middle"
                >
                    <thead class="table-light">
                        <tr>
                            <th>Form Name</th>
                            <th>Target Role</th>
                            <th class="text-center">Questions</th>
                            <th class="text-center">Status</th>
                            <th>Last Modified</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr data-form-id="1" data-form-name="Python & AI Foundations Screening" data-role="enrollment_agent" data-status="active" data-questions="4">
                            <td><strong>Python & AI Foundations Screening</strong></td>
                            <td>
                                <span class="badge bg-primary">Enrollment Agent</span>
                            </td>
                            <td class="text-center">4</td>
                            <td class="text-center">
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td>Jan 2, 2026</td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" title="Archive">
                                    <i class="fas fa-archive"></i>
                                </button>
                            </td>
                        </tr>
                        <tr data-form-id="2" data-form-name="Digital Marketing Pre-Assessment" data-role="enrollment_agent" data-status="active" data-questions="5">
                            <td><strong>Digital Marketing Pre-Assessment</strong></td>
                            <td>
                                <span class="badge bg-primary">Enrollment Agent</span>
                            </td>
                            <td class="text-center">5</td>
                            <td class="text-center">
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td>Dec 28, 2025</td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" title="Archive">
                                    <i class="fas fa-archive"></i>
                                </button>
                            </td>
                        </tr>
                        <tr data-form-id="3" data-form-name="Full Stack Web Dev Screening" data-role="enrollment_agent" data-status="draft" data-questions="6">
                            <td><strong>Full Stack Web Dev Screening</strong></td>
                            <td>
                                <span class="badge bg-primary">Enrollment Agent</span>
                            </td>
                            <td class="text-center">6</td>
                            <td class="text-center">
                                <span class="badge bg-warning text-dark">Draft</span>
                            </td>
                            <td>Jan 1, 2026</td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-success" title="Publish">
                                    <i class="fas fa-check"></i>
                                </button>
                            </td>
                        </tr>
                        <tr data-form-id="4" data-form-name="Data Analysis Aptitude Check" data-role="student_success" data-status="draft" data-questions="3">
                            <td><strong>Data Analysis Aptitude Check</strong></td>
                            <td>
                                <span class="badge bg-info">Student Success Agent</span>
                            </td>
                            <td class="text-center">3</td>
                            <td class="text-center">
                                <span class="badge bg-warning text-dark">Draft</span>
                            </td>
                            <td>Dec 20, 2025</td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-success" title="Publish">
                                    <i class="fas fa-check"></i>
                                </button>
                            </td>
                        </tr>
                        <tr data-form-id="5" data-form-name="UI/UX Design Pre-Screen" data-role="enrollment_agent" data-status="archived" data-questions="4">
                            <td><strong>UI/UX Design Pre-Screen</strong></td>
                            <td>
                                <span class="badge bg-primary">Enrollment Agent</span>
                            </td>
                            <td class="text-center">4</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">Archived</span>
                            </td>
                            <td>Nov 15, 2025</td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-secondary me-1" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-info" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Live Preview (Card) -->
            <div class="card mt-4" id="previewCard">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fas fa-mobile-alt me-2"></i> <strong>Agent View Preview</strong>
                    </span>
                    <small class="badge bg-light text-dark">Live Preview</small>
                </div>
                <div class="card-body p-3 bg-light">
                    <div class="border rounded p-3 bg-white shadow-sm">
                        <h6 class="mb-3 text-primary"><strong>Python & AI Foundations Screening</strong></h6>
                        
                        <div class="mb-3">
                            <p class="fw-bold mb-2">Q1: What is your current academic year?</p>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="q1" id="q1-1" disabled>
                                <label class="form-check-label" for="q1-1">Year 1</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="q1" id="q1-2" disabled>
                                <label class="form-check-label" for="q1-2">Year 2</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="q1" id="q1-3" disabled>
                                <label class="form-check-label" for="q1-3">Year 3</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="q1" id="q1-4" disabled>
                                <label class="form-check-label" for="q1-4">Graduate</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <p class="fw-bold mb-2">Q2: Have you taken any programming course before?</p>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="q2" id="q2-1" disabled>
                                <label class="form-check-label" for="q2-1">No experience</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="q2" id="q2-2" disabled>
                                <label class="form-check-label" for="q2-2">Basic (e.g., HTML/CSS)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="q2" id="q2-3" disabled>
                                <label class="form-check-label" for="q2-3">Intermediate (e.g., Python/JS)</label>
                            </div>
                        </div>

                        <button class="btn btn-primary w-100" disabled>
                            Submit Screening
                        </button>
                    </div>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle me-1"></i>
                        This is how the active form appears to Enrollment Agents in their dashboard.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Create/Edit Form -->
<div class="modal fade" id="newFormModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">
                    <i class="fas fa-file-alt me-2 text-primary"></i> Create New Screening Form
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3 g-3">
                    <div class="col-md-6">
                        <label class="form-label">Form Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="e.g., Python & AI Foundations Screening" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Target Role <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select role...</option>
                            <option value="enrollment_agent" selected>Enrollment Agent</option>
                            <option value="student_success">Student Success Agent</option>
                        </select>
                    </div>
                </div>

                <label class="form-label">Description (Optional)</label>
                <textarea class="form-control" rows="2" placeholder="e.g., For engineering & CS students interested in AI track"></textarea>

                <h5 class="mt-4">Questions <small class="text-muted">(Max 6)</small></h5>
                <div id="questionsContainer">
                    <div class="question-item border p-3 rounded mb-3 bg-light position-relative">
                        <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 me-2 mt-2 remove-question">&times;</button>
                        <div class="mb-2">
                            <label class="form-label d-flex align-items-center">
                                <span class="badge bg-primary rounded-pill me-2">Q1</span>
                                Question Text <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" placeholder="e.g., What is your current academic year?" required value="What is your current academic year?">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Question Type <span class="text-danger">*</span></label>
                            <select class="form-select q-type" required>
                                <option value="radio" selected>Single Choice (Radio)</option>
                                <option value="select">Dropdown</option>
                                <option value="yesno">Yes/No</option>
                            </select>
                        </div>
                        <div class="options-container mt-2">
                            <label>Options (one per line)</label>
                            <textarea class="form-control" rows="3" placeholder="Option 1&#10;Option 2">Year 1&#10;Year 2&#10;Year 3&#10;Graduate</textarea>
                        </div>
                        <div class="mt-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input enable-scoring" id="scoring-1">
                                <label class="form-check-label" for="scoring-1">
                                    Assign score to answers (e.g., for auto-qualification)
                                </label>
                            </div>
                            <div class="scoring-rules mt-2 d-none">
                                <small class="d-block mb-1">Format: <code>Answer Text:Score</code> (e.g., <code>Graduate:10</code>)</small>
                                <textarea class="form-control" rows="2" placeholder="Graduate:10&#10;Year 4:8">Graduate:10&#10;Year 3:7&#10;Year 2:5&#10;Year 1:3</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-sm btn-outline-secondary" id="addQuestion">
                    <i class="fas fa-plus me-1"></i> Add Question
                </button>
                <small class="text-muted d-block mt-1">Tip: Use scoring to auto-qualify high-potential applicants.</small>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <div class="btn-group">
                    <button type="button" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Save as Draft
                    </button>
                    <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="visually-hidden">More options</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><button class="dropdown-item" type="button"><i class="fas fa-check me-2 text-success"></i> Publish & Activate</button></li>
                        <li><button class="dropdown-item text-muted" type="button"><i class="fas fa-archive me-2"></i> Save as Archived</button></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // ✅ Dynamic Preview: On "Preview for Agent" click → show active form preview
        document.getElementById('previewActiveForm')?.addEventListener('click', function () {
            // Find first active form
            const activeRow = document.querySelector('tr[data-status="active"]');
            if (!activeRow) {
                alert('No active form found. Please publish a form first.');
                return;
            }
            const formName = activeRow.getAttribute('data-form-name');
            const qCount = activeRow.getAttribute('data-questions');

            // Update preview card title
            const previewTitle = document.querySelector('#previewCard .card-header strong');
            if (previewTitle) previewTitle.textContent = formName;

            // Optional: Simulate updating questions dynamically (future enhancement)
            // For demo, we keep static — but structure is ready for JS-driven preview.
        });

        // ✅ Add Question
        document.getElementById('addQuestion')?.addEventListener('click', function () {
            const container = document.getElementById('questionsContainer');
            const count = container.querySelectorAll('.question-item').length + 1;
            if (count > 6) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Limit reached',
                    text: 'Maximum 6 questions allowed per form.',
                    showConfirmButton: true,
                    timer: 2000
                });
                return;
            }

            const newItem = `
            <div class="question-item border p-3 rounded mb-3 bg-light position-relative">
                <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 me-2 mt-2 remove-question">&times;</button>
                <div class="mb-2">
                    <label class="form-label d-flex align-items-center">
                        <span class="badge bg-primary rounded-pill me-2">Q${count}</span>
                        Question Text <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" placeholder="Enter question..." required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Question Type <span class="text-danger">*</span></label>
                    <select class="form-select q-type" required>
                        <option value="radio">Single Choice (Radio)</option>
                        <option value="select">Dropdown</option>
                        <option value="yesno">Yes/No</option>
                    </select>
                </div>
                <div class="options-container mt-2">
                    <label>Options (one per line)</label>
                    <textarea class="form-control" rows="3" placeholder="Option 1&#10;Option 2"></textarea>
                </div>
                <div class="mt-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input enable-scoring" id="scoring-${count}">
                        <label class="form-check-label" for="scoring-${count}">
                            Assign score to answers
                        </label>
                    </div>
                    <div class="scoring-rules mt-2 d-none">
                        <small class="d-block mb-1">Format: <code>Answer:Score</code></small>
                        <textarea class="form-control" rows="2" placeholder="Answer:Score"></textarea>
                    </div>
                </div>
            </div>`;
            container.insertAdjacentHTML('beforeend', newItem);
        });

        // ✅ Remove Question & Toggle Scoring
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-question')) {
                e.target.closest('.question-item').remove();
            }
            if (e.target.classList.contains('enable-scoring')) {
                const rulesDiv = e.target.closest('.question-item').querySelector('.scoring-rules');
                rulesDiv.classList.toggle('d-none');
            }
        });

        // ✅ Optional: Add SweetAlert if available (fallback to alert)
        if (typeof Swal === 'undefined') {
            window.Swal = {
                fire: function (opts) {
                    alert(opts.title + '\n' + (opts.text || ''));
                }
            };
        }
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ✅ Get elements
    const previewBtn = document.getElementById('previewActiveForm');
    const previewCard = document.getElementById('previewCard');
    const previewTitle = previewCard.querySelector('.card-header strong');
    const previewContent = previewCard.querySelector('.bg-white');

    // ✅ Function: Update preview with form data
    function updatePreview(formName, questions) {
        // Clear previous content
        previewContent.innerHTML = '';

        // Set title
        previewTitle.textContent = formName;

        // Generate question HTML
        questions.forEach((q, index) => {
            const qNum = index + 1;
            let optionsHTML = '';
            if (q.options && Array.isArray(q.options)) {
                optionsHTML = q.options.map(opt => `
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="radio" name="q${qNum}" id="q${qNum}-${opt.replace(/\s+/g, '-').toLowerCase()}" disabled>
                        <label class="form-check-label" for="q${qNum}-${opt.replace(/\s+/g, '-').toLowerCase()}">${opt}</label>
                    </div>
                `).join('');
            }

            const questionHTML = `
                <div class="mb-3">
                    <p class="fw-bold mb-2">Q${qNum}: ${q.text}</p>
                    ${optionsHTML}
                </div>
            `;
            previewContent.insertAdjacentHTML('beforeend', questionHTML);
        });

        // Add Submit button
        previewContent.insertAdjacentHTML('beforeend', `
            <button class="btn btn-primary w-100" disabled>
                Submit Screening
            </button>
        `);

        // Add info text
        previewContent.insertAdjacentHTML('afterend', `
            <small class="text-muted d-block mt-2">
                <i class="fas fa-info-circle me-1"></i>
                This is how the active form appears to Enrollment Agents in their dashboard.
            </small>
        `);
    }

    // ✅ Event: Click on "Preview for Agent"
    previewBtn?.addEventListener('click', function () {
        // Find first active form row
        const activeRow = document.querySelector('tr[data-status="active"]');
        if (!activeRow) {
            Swal.fire({
                icon: 'warning',
                title: 'No Active Form',
                text: 'Please publish at least one form to preview.',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Get form data from row
        const formName = activeRow.getAttribute('data-form-name');
        const formId = activeRow.getAttribute('data-form-id');

        // Simulate fetching questions from backend (in real app, this would be AJAX)
        // For demo, we'll use static data based on formId
        let questions = [];
        switch (formId) {
            case '1':
                questions = [
                    { text: 'What is your current academic year?', options: ['Year 1', 'Year 2', 'Year 3', 'Graduate'] },
                    { text: 'Have you taken any programming course before?', options: ['No experience', 'Basic (e.g., HTML/CSS)', 'Intermediate (e.g., Python/JS)'] }
                ];
                break;
            case '2':
                questions = [
                    { text: 'Which digital marketing platform are you most familiar with?', options: ['Google Ads', 'Facebook Ads', 'Instagram', 'LinkedIn'] },
                    { text: 'Do you have a portfolio or case study to share?', options: ['Yes', 'No'] }
                ];
                break;
            default:
                questions = [
                    { text: 'Sample Question 1', options: ['Option A', 'Option B'] },
                    { text: 'Sample Question 2', options: ['Yes', 'No'] }
                ];
        }

        // Update preview
        updatePreview(formName, questions);

        // Scroll to preview card
        previewCard.scrollIntoView({ behavior: 'smooth' });
    });

    // ✅ Optional: Add SweetAlert if not loaded
    if (typeof Swal === 'undefined') {
        window.Swal = {
            fire: function (opts) {
                alert(opts.title + '\n' + (opts.text || ''));
            }
        };
    }

    // ✅ Add Question (unchanged)
    document.getElementById('addQuestion')?.addEventListener('click', function () {
        const container = document.getElementById('questionsContainer');
        const count = container.querySelectorAll('.question-item').length + 1;
        if (count > 6) {
            Swal.fire({
                icon: 'warning',
                title: 'Limit reached',
                text: 'Maximum 6 questions allowed per form.',
                showConfirmButton: true,
                timer: 2000
            });
            return;
        }

        const newItem = `
        <div class="question-item border p-3 rounded mb-3 bg-light position-relative">
            <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 me-2 mt-2 remove-question">&times;</button>
            <div class="mb-2">
                <label class="form-label d-flex align-items-center">
                    <span class="badge bg-primary rounded-pill me-2">Q${count}</span>
                    Question Text <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" placeholder="Enter question..." required>
            </div>
            <div class="mb-2">
                <label class="form-label">Question Type <span class="text-danger">*</span></label>
                <select class="form-select q-type" required>
                    <option value="radio">Single Choice (Radio)</option>
                    <option value="select">Dropdown</option>
                    <option value="yesno">Yes/No</option>
                </select>
            </div>
            <div class="options-container mt-2">
                <label>Options (one per line)</label>
                <textarea class="form-control" rows="3" placeholder="Option 1&#10;Option 2"></textarea>
            </div>
            <div class="mt-3">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input enable-scoring" id="scoring-${count}">
                    <label class="form-check-label" for="scoring-${count}">
                        Assign score to answers
                    </label>
                </div>
                <div class="scoring-rules mt-2 d-none">
                    <small class="d-block mb-1">Format: <code>Answer:Score</code></small>
                    <textarea class="form-control" rows="2" placeholder="Answer:Score"></textarea>
                </div>
            </div>
        </div>`;
        container.insertAdjacentHTML('beforeend', newItem);
    });

    // ✅ Remove Question & Toggle Scoring (unchanged)
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-question')) {
            e.target.closest('.question-item').remove();
        }
        if (e.target.classList.contains('enable-scoring')) {
            const rulesDiv = e.target.closest('.question-item').querySelector('.scoring-rules');
            rulesDiv.classList.toggle('d-none');
        }
    });
});
</script>
@endsection