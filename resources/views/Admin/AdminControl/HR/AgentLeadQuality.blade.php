@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile
        </a>
    </li>
    <li class="breadcrumb-item active">Agent Lead Quality</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-user-friends me-1"></i> Agent Lead Quality
            </h4>
            <div class="btn-group">
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-sync-alt me-1"></i> Refresh
                </button>
                <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i> Export
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-1"></i> PDF</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel me-1"></i> Excel</a></li>
                </ul>
            </div>
        </div>

        <div class="card-body">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">78%</h5>
                            <small class="text-muted">Qualified Leads</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">65%</h5>
                            <small>Retention of Qualified</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">22%</h5>
                            <small>Needs Foundation</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">4%</h5>
                            <small>Not Suitable</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Period</label>
                    <select class="form-select">
                        <option value="dec-2025">Dec 2025</option>
                        <option value="q4-2025">Q4 2025</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Team</label>
                    <select class="form-select">
                        <option value="all">All Teams</option>
                        <option value="university">University Outreach</option>
                        <option value="graduates">Graduate Support</option>
                    </select>
                </div>
            </div>

            <!-- Quality Distribution -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-pie-chart me-1"></i> Lead Quality Distribution
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                <div class="display-5 text-success">78%</div>
                                <small>Qualified</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <div class="display-5 text-warning">22%</div>
                                <small>Needs Foundation</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <div class="display-5 text-danger">4%</div>
                                <small>Not Suitable</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Agents Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Agent</th>
                            <th>Team</th>
                            <th>Leads</th>
                            <th>Qualified</th>
                            <th>Retention</th>
                            <th>Quality Score</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Omar Hassan</strong>
                                </div>
                            </td>
                            <td>University Outreach</td>
                            <td>24</td>
                            <td>20 (83%)</td>
                            <td>18 (90%)</td>
                            <td><span class="badge bg-success">92</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-trophy me-1"></i> Top Performer
                                </button>
                            </td>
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
                            <td>University Outreach</td>
                            <td>18</td>
                            <td>12 (67%)</td>
                            <td>8 (67%)</td>
                            <td><span class="badge bg-warning text-dark">74</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-chalkboard-teacher me-1"></i> Coaching
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Noura Abdelrahman</strong>
                                </div>
                            </td>
                            <td>Graduate Support</td>
                            <td>15</td>
                            <td>14 (93%)</td>
                            <td>13 (93%)</td>
                            <td><span class="badge bg-success">95</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-trophy me-1"></i> Top Performer
                                </button>
                            </td>
                        </tr>
                        <tr class="table-danger">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <strong>Karim Fawzy</strong>
                                </div>
                            </td>
                            <td>Graduate Support</td>
                            <td>12</td>
                            <td>6 (50%)</td>
                            <td>3 (50%)</td>
                            <td><span class="badge bg-danger">62</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-user-edit me-1"></i> Retraining
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Quality Guidelines -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-check-circle me-1"></i> Quality Guidelines
                </div>
                <div class="card-body">
                    <ul>
                        <li><strong>Qualified Lead:</strong> Meets all eligibility criteria + realistic expectations</li>
                        <li><strong>Needs Foundation:</strong> Qualified but needs preparatory course</li>
                        <li><strong>Not Suitable:</strong> Does not meet minimum criteria</li>
                        <li><strong>Target Quality Score:</strong> ≥ 85</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection