@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active">{{ __('SalesManager.AllLeads') }}</li>
@endsection

@section('content')
<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-users me-1"></i> {{ __('SalesManager.AllLeads') }}
            </h4>
            <div class="btn-group">
                <a href="{{ route('sales.manager.leads.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> {{ __('SalesManager.AddNewLead') }}
                </a>
                <button class="btn btn-outline-secondary" id="refreshBtn" onclick="location.reload()">
                    <i class="fas fa-sync-alt me-1"></i> {{ __('Refresh') }}
                </button>
            </div>
        </div>

        <div class="card-body">
            <!-- 📊 Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $totalLeads }}</h5>
                            <small class="text-muted">{{ __('Total Leads') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $qualifiedCount }}</h5>
                            <small>{{ __('Qualified') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $assignedCount }}</h5>
                            <small>{{ __('Assigned') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $unassignedCount }}</h5>
                            <small>{{ __('Unassigned') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 🔍 Filter Form -->
            <form method="GET" class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">{{ __('Status') }}</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">{{ __('All Statuses') }}</option>
                        <option value="New" {{ request('status') == 'New' ? 'selected' : '' }}>{{ __('New') }}</option>
                        <option value="Contacted" {{ request('status') == 'Contacted' ? 'selected' : '' }}>{{ __('Contacted') }}</option>
                        <option value="Qualified" {{ request('status') == 'Qualified' ? 'selected' : '' }}>{{ __('Qualified') }}</option>
                        <option value="Converted" {{ request('status') == 'Converted' ? 'selected' : '' }}>{{ __('Converted') }}</option>
                        <option value="Lost" {{ request('status') == 'Lost' ? 'selected' : '' }}>{{ __('Lost') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('Source') }}</label>
                    <select name="source" class="form-select" onchange="this.form.submit()">
                        <option value="">{{ __('All Sources') }}</option>
                        @foreach($leadSources as $source)
                            <option value="{{ $source->id }}" {{ request('source') == $source->id ? 'selected' : '' }}>
                                {{ app()->getLocale() == 'ar' ? $source->name_ar : $source->name_en }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('Assigned To') }}</label>
                    <select name="assigned_to" class="form-select" onchange="this.form.submit()">
                        <option value="">{{ __('All Agents') }}</option>
                        @foreach($admins as $admin)
                            <option value="{{ $admin->id }}" {{ request('assigned_to') == $admin->id ? 'selected' : '' }}>
                                {{ $admin->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if(request()->anyFilled(['status', 'source', 'assigned_to']))
                    <div class="col-md-3 d-flex align-items-end">
                        <a href="{{ route('sales.manager.leads') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-times me-1"></i> {{ __('Clear Filters') }}
                        </a>
                    </div>
                @endif
            </form>

            <!-- 📋 Leads Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>{{ __('Student') }}</th>
                            <th>{{ __('Source') }}</th>
                            <th>{{ __('Program') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Assigned To') }}</th>
                            <th>{{ __('Created At') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leads as $lead)
                            @php
                                // ✅ تحميل جميع العلاقات بما فيها الكورس المرتبط بالـ instance
                                $leadData = $lead->loadMissing([
                                    'leadSource', 
                                    'preferredCourse', 
                                    'preferredInstance', // ← تحميل الـ instance
                                    'preferredInstance.course', // ← تحميل الكورس المرتبط
                                    'assignee:id,uuid,name,email', 
                                    'creator:id,uuid,name,email'
                                ])->toArray();
                                
                                // ✅ دعم اللغة العربية
                                $leadJson = json_encode($leadData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
                            @endphp
                            <tr class="@if($lead->status == 'qualified') table-success @elseif($lead->status == 'lost') table-danger @elseif($lead->status == 'contacted') table-warning @endif">
                                <td>
                                    <strong>{{ $lead->full_name }}</strong><br>
                                    <small class="text-muted">{{ $lead->phone }} | {{ $lead->email }}</small>
                                </td>
                                <td>
                                    @if($lead->leadSource)
                                        <span class="badge bg-info">{{ $lead->leadSource->name }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('Unknown') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($lead->preferredCourse)
                                        {{ $lead->preferredCourse->title }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{!! $lead->status_label !!}</td>
                                <td>
                                    @if($lead->assignee)
                                        {{ $lead->assignee->name }}
                                    @else
                                        <span class="text-muted">{{ __('Unassigned') }}</span>
                                    @endif
                                </td>
                                <td>{{ $lead->created_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    <!-- زر العين مع تخزين البيانات بشكل آمن -->
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary view-lead-btn" 
                                            data-lead='{{ $leadJson }}'
                                            data-bs-toggle="modal" 
                                            data-bs-target="#leadDetailsModal">
                                        <i class="fas fa-eye me-1"></i>
                                    </button>
                                    @if(!$lead->assignee)
                                        <div class="btn-group">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-success dropdown-toggle"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                <i class="fas fa-user-check me-1"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                @foreach($admins as $admin)
                                                    <li>
                                                        <form action="{{ route('sales.manager.leads.assign', $lead) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="assigned_to" value="{{ $admin->id }}">
                                                            <button type="submit"
                                                                class="dropdown-item d-flex align-items-center"
                                                                onclick="return confirm('{{ __('Assign this lead to') }} {{ $admin->name }} ?')">
                                                                <i class="fas fa-user me-2 text-muted"></i>
                                                                {{ $admin->name }}
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endforeach

                                                @if($admins->isEmpty())
                                                    <li class="dropdown-item text-muted text-center">
                                                        {{ __('No Sales Agents Available') }}
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox me-2"></i> {{ __('No leads found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $leads->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="leadDetailsModal" tabindex="-1" aria-labelledby="leadDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header bg-gradient-primary text-white py-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-graduate fa-2x me-3"></i>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="leadDetailsModalLabel">{{ __('Lead Details') }}</h5>
                        <small class="opacity-75" id="leadDetailsSubtitle"></small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-0">
                <!-- Lead Details Content (No loading spinner needed) -->
                <div id="leadDetailsData">
                    <div class="container-fluid py-4">
                        <!-- Top Row - Key Info -->
                        <div class="row mb-4">
                            <div class="col-md-4 mb-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle">
                                                <i class="fas fa-id-badge text-primary fs-5"></i>
                                            </div>
                                            <div class="ms-3">
                                                <small class="text-muted text-uppercase fw-bold">{{ __('Lead ID') }}</small>
                                                <h6 class="mb-0 fw-bold" id="lead_id"></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-success bg-opacity-10 p-2 rounded-circle">
                                                <i class="fas fa-user text-success fs-5"></i>
                                            </div>
                                            <div class="ms-3">
                                                <small class="text-muted text-uppercase fw-bold">{{ __('Full Name') }}</small>
                                                <h6 class="mb-0 fw-bold" id="lead_full_name"></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-info bg-opacity-10 p-2 rounded-circle">
                                                <i class="fas fa-envelope text-info fs-5"></i>
                                            </div>
                                            <div class="ms-3">
                                                <small class="text-muted text-uppercase fw-bold">{{ __('Email') }}</small>
                                                <h6 class="mb-0 fw-bold" id="lead_email_main"></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact & Status Row -->
                        <div class="row mb-4">
                            <div class="col-lg-6 mb-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold text-primary mb-3">
                                            <i class="fas fa-address-card me-2"></i>{{ __('Contact Information') }}
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Phone') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-phone text-muted me-2"></i>
                                                    <span id="lead_phone"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Email') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-envelope text-muted me-2"></i>
                                                    <span id="lead_email"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Status') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-circle text-muted me-2"></i>
                                                    <span id="lead_status_badge"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Active') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-toggle-on text-muted me-2"></i>
                                                    <span id="lead_is_active"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold text-success mb-3">
                                            <i class="fas fa-graduation-cap me-2"></i>{{ __('Academic Information') }}
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('University') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-university text-muted me-2"></i>
                                                    <span id="lead_university"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Faculty') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-book text-muted me-2"></i>
                                                    <span id="lead_faculty"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Academic Year') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-calendar-alt text-muted me-2"></i>
                                                    <span id="lead_academic_year"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Major') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-award text-muted me-2"></i>
                                                    <span id="lead_major"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Course & Source Row -->
                        <div class="row mb-4">
                            <div class="col-lg-6 mb-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold text-info mb-3">
                                            <i class="fas fa-book-open me-2"></i>{{ __('Course Preferences') }}
                                        </h6>
                                        <div class="mb-3">
                                            <label class="text-muted small mb-1">{{ __('Preferred Course') }}</label>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-bookmark text-muted me-2"></i>
                                                <span id="lead_preferred_course"></span>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="text-muted small mb-1">{{ __('Preferred Instance') }}</label>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-calendar-check text-muted me-2"></i>
                                                <span id="lead_preferred_instance"></span>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="text-muted small mb-1">{{ __('Lead Source') }}</label>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-bullhorn text-muted me-2"></i>
                                                <span id="lead_lead_source"></span>
                                            </div>
                                        </div>
                                        <div class="mb-0">
                                            <label class="text-muted small mb-1">{{ __('Source Details') }}</label>
                                            <div class="bg-light p-3 rounded">
                                                <pre id="lead_source" style="font-size: 0.85rem; margin-bottom: 0; max-height: 100px; overflow-y: auto;"></pre>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold text-warning mb-3">
                                            <i class="fas fa-share-alt me-2"></i>{{ __('Referral Information') }}
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Referral Code') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-qrcode text-muted me-2"></i>
                                                    <span class="fw-bold text-primary" id="lead_referral_code"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Referred By') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-user-friends text-muted me-2"></i>
                                                    <span id="lead_referred_by"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Referral Level') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-level-up-alt text-muted me-2"></i>
                                                    <span id="lead_referral_level"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Direct Referrals') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-users text-muted me-2"></i>
                                                    <span class="fw-bold text-success" id="lead_direct_referrals_count"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Total Referrals') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-sitemap text-muted me-2"></i>
                                                    <span class="fw-bold text-info" id="lead_total_referrals_count"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('First Referral') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-clock text-muted me-2"></i>
                                                    <span id="lead_first_referral_at"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3 pt-3 border-top">
                                            <label class="text-muted small mb-2">{{ __('Referral Tree') }}</label>
                                            <div class="bg-light p-3 rounded">
                                                <pre id="lead_tree_data" style="font-size: 0.8rem; max-height: 150px; overflow-y: auto; margin-bottom: 0;"></pre>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Assignment & Notes Row -->
                        <div class="row mb-4">
                            <div class="col-lg-6 mb-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold text-secondary mb-3">
                                            <i class="fas fa-user-tie me-2"></i>{{ __('Assignment Information') }}
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Assigned To') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-user-check text-muted me-2"></i>
                                                    <span id="lead_assigned_to"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Created By') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-user-plus text-muted me-2"></i>
                                                    <span id="lead_created_by"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold text-dark mb-3">
                                            <i class="fas fa-sticky-note me-2"></i>{{ __('Notes') }}
                                        </h6>
                                        <div class="bg-light p-3 rounded">
                                            <p id="lead_notes" style="white-space: pre-wrap; line-height: 1.6; margin-bottom: 0; min-height: 60px;"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Timestamps Row -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold text-muted mb-3">
                                            <i class="fas fa-clock me-2"></i>{{ __('Timestamps') }}
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Created At') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-plus-circle text-primary me-2"></i>
                                                    <span id="lead_created_at"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Updated At') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-sync-alt text-info me-2"></i>
                                                    <span id="lead_updated_at"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="text-muted small mb-1">{{ __('Deleted At') }}</label>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-trash text-danger me-2"></i>
                                                    <span id="lead_deleted_at"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer bg-light py-3">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>{{ __('Close') }}
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Gradient Background for Header */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    /* Card Styling */
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 12px;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(102, 126, 234, 0.25);
    }

    /* Badge Styling */
    .lead-status-badge {
        padding: 0.45rem 0.9rem;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-new {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
    }

    .badge-contacted {
        background: linear-gradient(135deg, #f093fb, #f5576c);
        color: white;
        box-shadow: 0 3px 10px rgba(240, 147, 251, 0.3);
    }

    .badge-qualified {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        color: white;
        box-shadow: 0 3px 10px rgba(79, 172, 254, 0.3);
    }

    .badge-converted {
        background: linear-gradient(135deg, #43e97b, #38f9d7);
        color: white;
        box-shadow: 0 3px 10px rgba(67, 233, 123, 0.3);
    }

    .badge-lost {
        background: linear-gradient(135deg, #fa709a, #fee140);
        color: white;
        box-shadow: 0 3px 10px rgba(250, 112, 154, 0.3);
    }

    /* Preformatted Text */
    pre {
        background: rgba(248, 249, 250, 0.8);
        border-radius: 8px;
        padding: 12px;
        font-family: 'SF Mono', 'Consolas', 'Monaco', monospace;
        overflow-x: auto;
        font-size: 0.85rem;
        line-height: 1.5;
        border: 1px solid #e9ecef;
    }

    /* Modal Body Padding */
    .modal-body {
        max-height: 75vh;
        overflow-y: auto;
    }

    /* Scrollbar Styling */
    .modal-body::-webkit-scrollbar {
        width: 8px;
    }

    .modal-body::-webkit-scrollbar-track {
        background: #f8f9fa;
        border-radius: 4px;
    }

    .modal-body::-webkit-scrollbar-thumb {
        background: #adb5bd;
        border-radius: 4px;
        transition: background 0.3s;
    }

    .modal-body::-webkit-scrollbar-thumb:hover {
        background: #6c757d;
    }

    /* Section Headers */
    h6 {
        letter-spacing: 0.5px;
        color: #495057;
    }

    /* Empty State */
    .empty-state {
        font-style: italic;
        color: #adb5bd !important;
        font-weight: 500;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .modal-dialog {
            max-width: 98%;
            margin: 1rem auto;
        }
        
        .modal-header {
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            padding: 1.25rem;
        }
        
        .modal-title {
            font-size: 1.25rem;
        }
        
        .container-fluid.py-4 {
            padding: 1rem !important;
        }
        
        .card-body {
            padding: 1rem !important;
        }
        
        .row.mb-4 {
            margin-bottom: 1rem !important;
        }
    }
    
    /* Animation for modal entrance */
    .modal.fade .modal-dialog {
        transform: translate(0, -50px);
        transition: transform 0.3s ease-out;
    }
    .modal.show .modal-dialog {
        transform: translate(0, 0);
    }
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('leadDetailsModal');
    
    // عند فتح الـ modal
    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const leadData = JSON.parse(button.getAttribute('data-lead'));
        
        // تحديث العنوان الفرعي
        const subtitle = document.getElementById('leadDetailsSubtitle');
        if (subtitle) {
            subtitle.textContent = leadData.full_name || '';
        }
        
        // ملء البيانات في الـ modal
        loadLeadDetails(leadData);
    });
    
    // عند إغلاق الـ modal - إعادة التعيين
    modal.addEventListener('hidden.bs.modal', function () {
        // إعادة تعيين جميع الحقول
        const elements = document.querySelectorAll('#leadDetailsData [id^="lead_"]');
        elements.forEach(el => {
            if (el.tagName === 'PRE') {
                el.textContent = '';
            } else {
                el.innerHTML = '<span class="empty-state">—</span>';
            }
        });
        document.getElementById('leadDetailsSubtitle').textContent = '';
    });
});

// Helper function to format status badges
function getStatusBadge(status) {
    if (!status) return 'badge-secondary';
    
    const statusLower = status.toLowerCase().trim();
    const badges = {
        'new': 'badge-new',
        'contacted': 'badge-contacted',
        'qualified': 'badge-qualified',
        'converted': 'badge-converted',
        'lost': 'badge-lost'
    };
    return badges[statusLower] || 'badge-secondary';
}

// Helper function to format boolean values
function formatBoolean(value) {
    const boolValue = value === true || value === 1 || value === '1' || value === 'true' || value === 'active';
    if (boolValue) {
        return '<span class="text-success fw-bold"><i class="fas fa-check-circle me-1"></i>Active</span>';
    } else {
        return '<span class="text-danger fw-bold"><i class="fas fa-times-circle me-1"></i>Inactive</span>';
    }
}

// Helper function to format dates
function formatDate(dateString) {
    if (!dateString || dateString === 'null' || dateString === '' || dateString === '0000-00-00 00:00:00') {
        return '<span class="empty-state">—</span>';
    }
    
    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) {
            return '<span class="empty-state">Invalid date</span>';
        }
        
        return date.toLocaleString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    } catch (e) {
        return '<span class="empty-state">Error</span>';
    }
}

// Helper function to get element safely
function safeSetElement(id, value, defaultValue = '<span class="empty-state">—</span>') {
    const element = document.getElementById(id);
    if (element) {
        element.innerHTML = value !== null && value !== undefined && value !== '' && value !== 'null' ? value : defaultValue;
    }
}

// Function to load lead details
function loadLeadDetails(leadData) {
    if (!leadData) {
        console.error('No lead data provided');
        return;
    }

    // Update basic fields
    safeSetElement('lead_id', leadData.id);
    safeSetElement('lead_full_name', leadData.full_name);
    safeSetElement('lead_email', leadData.email);
    safeSetElement('lead_email_main', leadData.email);
    safeSetElement('lead_phone', leadData.phone || leadData.mobile || '<span class="empty-state">—</span>');
    safeSetElement('lead_university', leadData.university || '<span class="empty-state">—</span>');
    safeSetElement('lead_faculty', leadData.faculty || '<span class="empty-state">—</span>');
    safeSetElement('lead_academic_year', leadData.academic_year || '<span class="empty-state">—</span>');
    safeSetElement('lead_major', leadData.major || '<span class="empty-state">—</span>');
    safeSetElement('lead_referral_code', leadData.referral_code || '<span class="empty-state">—</span>');
    safeSetElement('lead_referred_by', leadData.referred_by || '<span class="empty-state">—</span>');
    safeSetElement('lead_referral_level', leadData.referral_level !== undefined && leadData.referral_level !== null ? leadData.referral_level : '<span class="empty-state">—</span>');
    safeSetElement('lead_direct_referrals_count', leadData.direct_referrals_count !== undefined && leadData.direct_referrals_count !== null ? leadData.direct_referrals_count : '0');
    safeSetElement('lead_total_referrals_count', leadData.total_referrals_count !== undefined && leadData.total_referrals_count !== null ? leadData.total_referrals_count : '0');
    safeSetElement('lead_notes', leadData.notes || '<span class="empty-state">No notes available</span>');

    // Format preferred course
    if (leadData.preferred_course_id && leadData.preferredCourse) {
        safeSetElement('lead_preferred_course', `${leadData.preferredCourse.title || leadData.preferred_course_id}`);
    } else {
        safeSetElement('lead_preferred_course', leadData.preferred_course_id || '<span class="empty-state">—</span>');
    }

    // ✅ Format preferred instance (with relationship if available)
    if (leadData.preferred_instance_id && leadData.preferredInstance) {
        let instanceText = '';
        
        // ✅ عرض اسم الكورس بالعربية أولاً
        if (leadData.preferredInstance.course) {
            instanceText = leadData.preferredInstance.course.title_ar || 
                          leadData.preferredInstance.course.title || 
                          leadData.preferredInstance.course.title_en || '';
        }
        
        // ✅ إضافة تاريخ البدء إذا كان موجوداً
        if (leadData.preferredInstance.start_date) {
            try {
                const date = new Date(leadData.preferredInstance.start_date);
                if (!isNaN(date.getTime())) {
                    const formattedDate = date.toLocaleDateString('en-US', {
                        month: 'short',
                        day: 'numeric',
                        year: 'numeric'
                    });
                    instanceText = instanceText ? `${instanceText} (${formattedDate})` : formattedDate;
                }
            } catch (e) {
                // تجاهل الخطأ
            }
        }
        
        // ✅ إذا لم توجد معلومات، استخدم الـ ID
        if (!instanceText.trim()) {
            instanceText = leadData.preferred_instance_id;
        }
        
        safeSetElement('lead_preferred_instance', instanceText);
    } else {
        safeSetElement('lead_preferred_instance', leadData.preferred_instance_id || '<span class="empty-state">—</span>');
    }

    // Format lead source
    if (leadData.lead_source_id && leadData.leadSource) {
        safeSetElement('lead_lead_source', `${leadData.leadSource.name || leadData.lead_source_id}`);
    } else {
        safeSetElement('lead_lead_source', leadData.lead_source_id || '<span class="empty-state">—</span>');
    }

    // Format source details (JSON)
    const sourceElement = document.getElementById('lead_source');
    if (sourceElement) {
        try {
            if (leadData.source && typeof leadData.source === 'object') {
                sourceElement.textContent = JSON.stringify(leadData.source, null, 2);
            } else if (leadData.source) {
                sourceElement.textContent = leadData.source;
            } else {
                sourceElement.textContent = '—';
            }
        } catch (e) {
            sourceElement.textContent = leadData.source || '—';
        }
    }

    // Format tree data (JSON)
    const treeDataElement = document.getElementById('lead_tree_data');
    if (treeDataElement) {
        try {
            if (leadData.tree_data && typeof leadData.tree_data === 'object') {
                treeDataElement.textContent = JSON.stringify(leadData.tree_data, null, 2);
            } else if (leadData.tree_data) {
                treeDataElement.textContent = leadData.tree_data;
            } else {
                treeDataElement.textContent = 'No referral tree data available';
            }
        } catch (e) {
            treeDataElement.textContent = leadData.tree_data || 'No referral tree data available';
        }
    }

    // Format status badge
    const statusBadge = document.getElementById('lead_status_badge');
    if (statusBadge && leadData.status) {
        statusBadge.innerHTML = `<span class="lead-status-badge ${getStatusBadge(leadData.status)}">${leadData.status.charAt(0).toUpperCase() + leadData.status.slice(1)}</span>`;
    } else if (statusBadge) {
        safeSetElement('lead_status_badge', '<span class="empty-state">—</span>');
    }

    // Format is_active
    safeSetElement('lead_is_active', formatBoolean(leadData.is_active));

    // Format assigned to
    if (leadData.assigned_to && leadData.assignee) {
        safeSetElement('lead_assigned_to', `<strong>${leadData.assignee.name}</strong><br><small class="text-muted">${leadData.assignee.email || ''}</small>`);
    } else {
        safeSetElement('lead_assigned_to', '<span class="text-warning fw-bold">Unassigned</span>');
    }

    // Format created by
    if (leadData.created_by && leadData.creator) {
        safeSetElement('lead_created_by', `<strong>${leadData.creator.name}</strong><br><small class="text-muted">${leadData.creator.email || ''}</small>`);
    } else {
        safeSetElement('lead_created_by', leadData.created_by || '<span class="empty-state">—</span>');
    }

    // Format timestamps
    safeSetElement('lead_created_at', formatDate(leadData.created_at));
    safeSetElement('lead_updated_at', formatDate(leadData.updated_at));
    safeSetElement('lead_deleted_at', formatDate(leadData.deleted_at));
    safeSetElement('lead_first_referral_at', formatDate(leadData.first_referral_at));
}
</script>
@endpush