@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Agent Training</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Agent Training</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newMaterialModal">
                <i class="fas fa-plus-circle me-1"></i> Add Training Material
            </button>
        </div>

        <div class="card-body">
            <!-- Filter & Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">12</h5>
                            <small class="text-muted">Active Agents</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">8</h5>
                            <small>Completed Training</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">4</h5>
                            <small>Pending Review</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">0</h5>
                            <small>Not Started</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Training Materials Table -->
            <div class="table-responsive">
                <table
                    id="trainingMaterialsTable"
                    class="display table table-striped table-hover"
                >
                    <thead>
                        <tr>
                            <th>Material</th>
                            <th>Type</th>
                            <th>Target</th>
                            <th>Duration</th>
                            <th>Required</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>How to Assess Academic Level</strong></td>
                            <td><span class="badge bg-info">Video</span></td>
                            <td>Sales Agents</td>
                            <td>8 min</td>
                            <td><span class="badge bg-success">Yes</span></td>
                            <td>Dec 20, 2025</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="View">
                                    <i class="fas fa-play"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>ENSKIPA Value Proposition Script</strong></td>
                            <td><span class="badge bg-secondary">PDF</span></td>
                            <td>Sales Agents</td>
                            <td>5 pages</td>
                            <td><span class="badge bg-success">Yes</span></td>
                            <td>Dec 18, 2025</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="Download">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Handling Price Objections</strong></td>
                            <td><span class="badge bg-success">Text</span></td>
                            <td>Sales Agents</td>
                            <td>3 min read</td>
                            <td><span class="badge bg-warning text-dark">Optional</span></td>
                            <td>Dec 15, 2025</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="Read">
                                    <i class="fas fa-book-open"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Screening Form Walkthrough</strong></td>
                            <td><span class="badge bg-info">Video</span></td>
                            <td>New Agents</td>
                            <td>12 min</td>
                            <td><span class="badge bg-success">Yes</span></td>
                            <td>Dec 22, 2025</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="View">
                                    <i class="fas fa-play"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Agent Progress -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">Agent Training Progress</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Agent Name</th>
                                    <th>Materials Completed</th>
                                    <th>Status</th>
                                    <th>Last Activity</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Ahmed Ali</td>
                                    <td>4 / 4</td>
                                    <td><span class="badge bg-success">Completed</span></td>
                                    <td>Dec 25, 2025</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-info">View Details</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Sara Mohamed</td>
                                    <td>3 / 4</td>
                                    <td><span class="badge bg-warning text-dark">In Progress</span></td>
                                    <td>Dec 26, 2025</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">Send Reminder</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Omar Hassan</td>
                                    <td>0 / 4</td>
                                    <td><span class="badge bg-danger">Not Started</span></td>
                                    <td>—</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger">Assign</button>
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

<!-- Modal: Add/Edit Training Material -->
<div class="modal fade" id="newMaterialModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Training Material</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="e.g., How to Assess Academic Level" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="materialType" required>
                            <option value="">Select type...</option>
                            <option value="video">Video</option>
                            <option value="pdf">PDF Document</option>
                            <option value="text">Text Guide</option>
                            <option value="quiz">Quiz</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Target Audience <span class="text-danger">*</span></label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="targetSales" checked>
                        <label class="form-check-label" for="targetSales">Sales Agents</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="targetNew">
                        <label class="form-check-label" for="targetNew">New Agents (First 30 Days)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="targetCS">
                        <label class="form-check-label" for="targetCS">Customer Service</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <div id="videoUpload" class="d-none">
                        <label>YouTube/Vimeo URL or Upload</label>
                        <input type="text" class="form-control" placeholder="https://youtube.com/...">
                    </div>
                    <div id="pdfUpload" class="d-none">
                        <label>Upload PDF</label>
                        <input type="file" class="form-control" accept=".pdf">
                    </div>
                    <div id="textEditor" class="d-none">
                        <label>Content</label>
                        <textarea class="form-control" rows="6" placeholder="Enter training text..."></textarea>
                    </div>
                    <div id="quizBuilder" class="d-none">
                        <label>Quiz Questions (Max 5)</label>
                        <div class="border p-3 rounded bg-light">
                            <div class="mb-2">
                                <input type="text" class="form-control mb-1" placeholder="Question 1">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="q1" required>
                                    <label class="form-check-label">Option A</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="q1" required>
                                    <label class="form-check-label">Option B</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Duration / Length</label>
                        <input type="text" class="form-control" placeholder="e.g., 8 min, 5 pages">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Required?</label>
                        <select class="form-select">
                            <option value="yes">Yes (Mandatory)</option>
                            <option value="optional">Optional</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">Description (Visible to Agents)</label>
                    <textarea class="form-control" rows="2" placeholder="e.g., Watch this before your first call."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Save Material
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // تبديل حقول المحتوى حسب نوع المادة
    document.getElementById('materialType')?.addEventListener('change', function() {
        const type = this.value;
        ['videoUpload', 'pdfUpload', 'textEditor', 'quizBuilder'].forEach(id => {
            document.getElementById(id).classList.add('d-none');
        });
        if (type) {
            document.getElementById(type + 'Upload' || (type === 'text' ? 'textEditor' : type === 'quiz' ? 'quizBuilder' : '')).classList.remove('d-none');
        }
    });
</script>
@endsection