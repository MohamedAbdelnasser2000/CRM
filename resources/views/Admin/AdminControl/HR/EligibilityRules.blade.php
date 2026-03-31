@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Eligibility Rules</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Eligibility Rules</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newRuleModal">
                <i class="fas fa-plus-circle me-1"></i> New Rule Set
            </button>
        </div>

        <div class="card-body">
            <!-- Filter Bar -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">Course / Program</label>
                    <select class="form-select">
                        <option value="all">All Programs</option>
                        <option value="python">Python Bootcamp</option>
                        <option value="data">Data Science Track</option>
                        <option value="web">Frontend Development</option>
                        <option value="hr">HR Career Path</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option value="all">All</option>
                        <option value="active">Active</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
            </div>

            <!-- Rules Table -->
            <div class="table-responsive">
                <table
                    id="eligibilityRulesTable"
                    class="display table table-striped table-hover"
                >
                    <thead>
                        <tr>
                            <th>Program</th>
                            <th>Min. Academic Year</th>
                            <th>Required Skill</th>
                            <th>Test Required?</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Python Bootcamp</strong></td>
                            <td>Year 2</td>
                            <td>Basic Programming Logic</td>
                            <td><span class="badge bg-success">Yes</span></td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>Dec 24, 2025</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" title="Deactivate">
                                    <i class="fas fa-toggle-off"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Data Science Track</strong></td>
                            <td>Graduate</td>
                            <td>Python + Statistics</td>
                            <td><span class="badge bg-warning text-dark">Optional</span></td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>Dec 20, 2025</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" title="Deactivate">
                                    <i class="fas fa-toggle-off"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Frontend Development</strong></td>
                            <td>Year 1</td>
                            <td>None</td>
                            <td><span class="badge bg-secondary">No</span></td>
                            <td><span class="badge bg-warning text-dark">Draft</span></td>
                            <td>Dec 26, 2025</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-success" title="Activate">
                                    <i class="fas fa-toggle-on"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- How It Works Card -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-info-circle me-2"></i> How Eligibility Rules Work
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li><strong>Step 1:</strong> Student completes <em>Screening Form</em>.</li>
                        <li><strong>Step 2:</strong> System checks answers against rules for selected program.</li>
                        <li><strong>Step 3:</strong> Auto-decision:
                            <ul>
                                <li>✅ <strong>Qualified</strong> → Proceed to enrollment</li>
                                <li>⚠️ <strong>Needs Foundation</strong> → Suggest preparatory course</li>
                                <li>❌ <strong>Not Eligible</strong> → Notify with reason</li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Create/Edit Rule Set -->
<div class="modal fade" id="newRuleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Set Eligibility Rules</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Program <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select program...</option>
                            <option value="python">Python Bootcamp</option>
                            <option value="data">Data Science Track</option>
                            <option value="web">Frontend Development</option>
                            <option value="hr">HR Career Path</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="ruleStatus" checked>
                            <label class="form-check-label" for="ruleStatus">Active</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Minimum Academic Year <span class="text-danger">*</span></label>
                        <select class="form-select" required>
                            <option value="">Select...</option>
                            <option value="year1">Year 1</option>
                            <option value="year2">Year 2</option>
                            <option value="year3">Year 3</option>
                            <option value="year4">Year 4</option>
                            <option value="graduate">Graduate</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Required Skill (Optional)</label>
                        <input type="text" class="form-control" placeholder="e.g., Basic Python, HTML/CSS">
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">Short Test Required?</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="testRequired" id="testYes" value="yes" checked>
                        <label class="form-check-label" for="testYes">Yes (Mandatory)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="testRequired" id="testOptional" value="optional">
                        <label class="form-check-label" for="testOptional">Optional (If skill unclear)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="testRequired" id="testNo" value="no">
                        <label class="form-check-label" for="testNo">No</label>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">Auto-Decision Logic</label>
                    <div class="card p-3 bg-light">
                        <div class="mb-2">
                            <label>If score ≥ <input type="number" class="form-control d-inline w-auto" style="width:80px" value="15"> → </label>
                            <select class="form-select d-inline w-auto ms-2" style="width:180px">
                                <option>✅ Qualified</option>
                                <option>⚠️ Needs Foundation</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>If score ≥ <input type="number" class="form-control d-inline w-auto" style="width:80px" value="8"> → </label>
                            <select class="form-select d-inline w-auto ms-2" style="width:180px">
                                <option>⚠️ Needs Foundation</option>
                                <option>❌ Not Eligible</option>
                            </select>
                        </div>
                        <div>
                            <label>Otherwise → </label>
                            <select class="form-select d-inline w-auto ms-2" style="width:180px">
                                <option>❌ Not Eligible</option>
                                <option>⚠️ Needs Foundation</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">Rejection Message (Shown to Student)</label>
                    <textarea class="form-control" rows="2" placeholder="e.g., You need basic programming knowledge. We recommend our 'Programming Fundamentals' course.">You need basic programming knowledge. We recommend our 'Programming Fundamentals' course.</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Save Rules
                </button>
            </div>
        </div>
    </div>
</div>

@endsection