@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Live Tests</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Live Tests</h4>
            <div class="btn-group">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTestModal">
                    <i class="fas fa-plus-circle me-1"></i> New Test
                </button>
                <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#testBankModal">
                    <i class="fas fa-database me-1"></i> Test Bank
                </button>
            </div>
        </div>

        <div class="card-body">
            <!-- Stats Summary -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">8</h5>
                            <small class="text-muted">Active Tests</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">12</h5>
                            <small>In Progress Now</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">24</h5>
                            <small>Completed Today</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">2</h5>
                            <small>Flagged for Review</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="all">All</option>
                        <option value="active" selected>Active</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Program</label>
                    <select class="form-select">
                        <option value="all">All Programs</option>
                        <option value="python">Python Bootcamp</option>
                        <option value="data">Data Science</option>
                        <option value="web">Frontend Dev</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Test Type</label>
                    <select class="form-select">
                        <option value="all">All Types</option>
                        <option value="mcq">Multiple Choice</option>
                        <option value="coding">Code Writing</option>
                        <option value="debug">Debugging</option>
                    </select>
                </div>
            </div>

            <!-- Tests Table -->
            <div class="table-responsive">
                <table
                    id="liveTestsTable"
                    class="display table table-striped table-hover"
                >
                    <thead>
                        <tr>
                            <th>Test Name</th>
                            <th>Program</th>
                            <th>Type</th>
                            <th>Duration</th>
                            <th>Questions</th>
                            <th>Status</th>
                            <th>Last Used</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Python Basics Check</strong></td>
                            <td>Python Bootcamp</td>
                            <td><span class="badge bg-success">Code Writing</span></td>
                            <td>10 min</td>
                            <td>3</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>Dec 26, 2025</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="Preview">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-info" title="Start Test" data-bs-toggle="modal" data-bs-target="#startTestModal">
                                    <i class="fas fa-play"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>JavaScript Fundamentals</strong></td>
                            <td>Frontend Dev</td>
                            <td><span class="badge bg-info">MCQ</span></td>
                            <td>8 min</td>
                            <td>5</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>Dec 25, 2025</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="Preview">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-info" title="Start Test" data-bs-toggle="modal" data-bs-target="#startTestModal">
                                    <i class="fas fa-play"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Data Types & Structures</strong></td>
                            <td>Data Science</td>
                            <td><span class="badge bg-warning text-dark">Debugging</span></td>
                            <td>12 min</td>
                            <td>2</td>
                            <td><span class="badge bg-secondary">Archived</span></td>
                            <td>Nov 30, 2025</td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary me-1" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-success" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Live Sessions Monitor -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Live Test Sessions</h6>
                    <small class="text-muted">Real-time monitoring</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Test</th>
                                    <th>Started At</th>
                                    <th>Time Left</th>
                                    <th>Progress</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-xs me-2">
                                                <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                            </div>
                                            Ahmed Samir
                                        </div>
                                    </td>
                                    <td>Python Basics Check</td>
                                    <td>10:42 AM</td>
                                    <td><span class="text-danger fw-bold">2:15</span></td>
                                    <td>
                                        <div class="progress" style="height:6px;">
                                            <div class="progress-bar bg-success" style="width: 60%"></div>
                                        </div>
                                        <small>Q2/3</small>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Monitor
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-xs me-2">
                                                <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                            </div>
                                            Noura Abdelrahman
                                        </div>
                                    </td>
                                    <td>JavaScript Fundamentals</td>
                                    <td>10:38 AM</td>
                                    <td><span class="text-success fw-bold">5:02</span></td>
                                    <td>
                                        <div class="progress" style="height:6px;">
                                            <div class="progress-bar bg-warning" style="width: 40%"></div>
                                        </div>
                                        <small>Q2/5</small>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Monitor
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Create New Test -->
<div class="modal fade" id="createTestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create Live Test</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Test Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="e.g., Python Basics Check" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Program <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select program...</option>
                            <option value="python">Python Bootcamp</option>
                            <option value="data">Data Science Track</option>
                            <option value="web">Frontend Development</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Test Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="testType" required>
                            <option value="">Select type...</option>
                            <option value="mcq">Multiple Choice</option>
                            <option value="coding">Code Writing</option>
                            <option value="debug">Debugging</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Duration <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option>5 minutes</option>
                            <option selected>10 minutes</option>
                            <option>15 minutes</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Passing Score</label>
                        <div class="input-group">
                            <input type="number" class="form-control" value="70" min="0" max="100">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Instructions (Shown to Student)</label>
                    <textarea class="form-control" rows="2" placeholder="e.g., You have 10 minutes to complete 3 coding tasks.">You have 10 minutes to complete 3 coding tasks. Write clean, working code.</textarea>
                </div>

                <!-- Questions Builder -->
                <h6 class="mt-4">Questions <small class="text-muted">(Max 5)</small></h6>
                <div id="questionsContainer">
                    <!-- MCQ Example -->
                    <div class="question-item border rounded p-3 mb-3 bg-light" data-type="mcq">
                        <div class="d-flex justify-content-between">
                            <strong>Q1: What is the output of `print(2 ** 3)` in Python?</strong>
                            <button type="button" class="btn btn-sm btn-outline-danger">&times;</button>
                        </div>
                        <div class="mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="q1" required>
                                <label class="form-check-label">6</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="q1" required>
                                <label class="form-check-label">8</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="q1" required>
                                <label class="form-check-label">9</label>
                            </div>
                        </div>
                        <div class="mt-2">
                            <label class="form-label">Correct Answer</label>
                            <select class="form-select">
                                <option>Select...</option>
                                <option>6</option>
                                <option selected>8</option>
                                <option>9</option>
                            </select>
                        </div>
                    </div>

                    <!-- Coding Question Example -->
                    <div class="question-item border rounded p-3 mb-3 bg-light" data-type="coding">
                        <div class="d-flex justify-content-between">
                            <strong>Q2: Write a function `square(x)` that returns x²</strong>
                            <button type="button" class="btn btn-sm btn-outline-danger">&times;</button>
                        </div>
                        <div class="mt-2">
                            <label class="form-label">Starter Code (Optional)</label>
                            <textarea class="form-control" rows="3" placeholder="def square(x):&#10;    # your code here">def square(x):&#10;    pass</textarea>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="form-label">Test Case 1</label>
                                <input type="text" class="form-control" placeholder="square(3) == 9">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Test Case 2 (Optional)</label>
                                <input type="text" class="form-control" placeholder="square(-2) == 4">
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-sm btn-outline-secondary" id="addQuestion">
                    <i class="fas fa-plus"></i> Add Question
                </button>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Save Test
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Start Test (for a student) -->
<div class="modal fade" id="startTestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Start Live Test</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Student</label>
                    <select class="form-select" required>
                        <option value="">Select student...</option>
                        <option>Ahmed Samir (Python Bootcamp)</option>
                        <option>Noura Abdelrahman (Data Science)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Test</label>
                    <input type="text" class="form-control" value="Python Basics Check" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Duration</label>
                    <input type="text" class="form-control" value="10 minutes" disabled>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="recordSession" checked>
                    <label class="form-check-label" for="recordSession">
                        Record session (for review)
                    </label>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-1"></i>
                    Student will receive:
                    <ul class="mb-0 mt-2">
                        <li>✅ Immediate test link via WhatsApp</li>
                        <li>⏱ Timer starts on first question</li>
                        <li>🔒 No copy/paste or tab switching (if enabled)</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">
                    <i class="fas fa-play me-1"></i> Start Test
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Test Bank (Predefined Questions) -->
<div class="modal fade" id="testBankModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Test Bank</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Reuse approved questions from our library.</p>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Program</th>
                                <th>Use</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>What does `len([1,2,3])` return?</td>
                                <td>MCQ</td>
                                <td>Python</td>
                                <td><button class="btn btn-sm btn-outline-primary">Add</button></td>
                            </tr>
                            <tr>
                                <td>Write a loop to print numbers 1 to 5</td>
                                <td>Coding</td>
                                <td>Python</td>
                                <td><button class="btn btn-sm btn-outline-primary">Add</button></td>
                            </tr>
                            <tr>
                                <td>Fix: `for i in range(5) print(i)`</td>
                                <td>Debug</td>
                                <td>Python</td>
                                <td><button class="btn btn-sm btn-outline-primary">Add</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('addQuestion')?.addEventListener('click', function() {
        const type = document.getElementById('testType').value;
        if (!type) {
            alert('Please select test type first.');
            return;
        }
        const container = document.getElementById('questionsContainer');
        const count = container.querySelectorAll('.question-item').length + 1;
        if (count > 5) {
            alert('Maximum 5 questions allowed.');
            return;
        }

        let questionHTML = '';
        if (type === 'mcq') {
            questionHTML = `
            <div class="question-item border rounded p-3 mb-3 bg-light" data-type="mcq">
                <div class="d-flex justify-content-between">
                    <strong>Q${count}: [Question text]</strong>
                    <button type="button" class="btn btn-sm btn-outline-danger">&times;</button>
                </div>
                <div class="mt-2">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="q${count}" required>
                        <label class="form-check-label">Option A</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="q${count}" required>
                        <label class="form-check-label">Option B</label>
                    </div>
                </div>
                <div class="mt-2">
                    <label class="form-label">Correct Answer</label>
                    <select class="form-select">
                        <option>Select...</option>
                        <option>Option A</option>
                        <option>Option B</option>
                    </select>
                </div>
            </div>`;
        } else if (type === 'coding') {
            questionHTML = `
            <div class="question-item border rounded p-3 mb-3 bg-light" data-type="coding">
                <div class="d-flex justify-content-between">
                    <strong>Q${count}: [Coding task]</strong>
                    <button type="button" class="btn btn-sm btn-outline-danger">&times;</button>
                </div>
                <div class="mt-2">
                    <label class="form-label">Starter Code (Optional)</label>
                    <textarea class="form-control" rows="3" placeholder="def function_name():"></textarea>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="form-label">Test Case 1</label>
                        <input type="text" class="form-control" placeholder="function() == expected">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Test Case 2 (Optional)</label>
                        <input type="text" class="form-control" placeholder="... == ...">
                    </div>
                </div>
            </div>`;
        } else if (type === 'debug') {
            questionHTML = `
            <div class="question-item border rounded p-3 mb-3 bg-light" data-type="debug">
                <div class="d-flex justify-content-between">
                    <strong>Q${count}: [Debugging task]</strong>
                    <button type="button" class="btn btn-sm btn-outline-danger">&times;</button>
                </div>
                <div class="mt-2">
                    <label class="form-label">Buggy Code</label>
                    <textarea class="form-control" rows="4" placeholder="Paste code with bug"></textarea>
                </div>
                <div class="mt-2">
                    <label class="form-label">Expected Output</label>
                    <input type="text" class="form-control" placeholder="e.g., [1, 2, 3]">
                </div>
            </div>`;
        }

        container.insertAdjacentHTML('beforeend', questionHTML);
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-outline-danger') && e.target.closest('.question-item')) {
            e.target.closest('.question-item').remove();
        }
    });
</script>
@endsection