@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}">
            {{ __('Sales Dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('Unassigned Leads') }}</li>
@endsection

@section('content')

<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-user-plus me-1"></i> {{ __('Unassigned Leads') }}
            </h4> 
        </div>

        <div class="card-body">
            <!-- Filter & Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1"><span id="totalLeads">{{ $leads->count() }}</span></h5>
                            <small class="text-muted">{{ __('Unassigned Leads') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $highPriorityCount }}</h5>
                            <small>{{ __('High Priority') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $lowPriorityCount }}</h5>
                            <small>{{ __('Low Priority') }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white border-0">
                        <div class="card-body p-3 text-center">
                            <h5 class="mb-1">{{ $over24hCount }}</h5>
                            <small>{{ __('Over 24h Old') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">{{ __('Source') }}</label>
                    <select class="form-select" id="filterSource">
                        <option value="all">{{ __('All Sources') }}</option>
                        @foreach($leadSources as $source)
                            <option value="{{ $source->id }}">
                                {{ app()->getLocale() == 'ar' ? $source->name_ar : $source->name_en }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('Priority') }}</label>
                    <select class="form-select" id="filterPriority">
                        <option value="all">{{ __('All Priorities') }}</option>
                        <option value="new">{{ __('New') }}</option>
                        <option value="high">{{ __('High') }}</option>
                        <option value="low">{{ __('Low') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('Received') }}</label>
                    <select class="form-select" id="filterTime">
                        <option value="all">{{ __('All Time') }}</option>
                        <option value="today">{{ __('Today') }}</option>
                        <option value="24h">{{ __('Last 24h') }}</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-outline-primary w-100" id="applyFilter">
                        <i class="fas fa-filter me-1"></i> {{ __('Apply') }}
                    </button>
                </div>
            </div>

            <!-- Unassigned Leads Table -->
            <div class="table-responsive">
                <table id="unassignedLeadsTable" class="table table-striped table-hover">
                    <thead>
                        <tr> 
                            <th>{{ __('Student') }}</th>
                            <th>{{ __('Source') }}</th>
                            <th>{{ __('Program') }}</th>
                            <th>{{ __('Priority') }}</th>
                            <th>{{ __('Received') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $lead)
                            @php
                                $priority = 'new';
                                $priorityLabel = __('New');
                                $badgeClass = 'badge bg-light text-dark';

                                if (in_array($lead->lead_source_id, [1, 4])) {
                                    $priority = 'high';
                                    $priorityLabel = __('High');
                                    $badgeClass = 'bg-success';
                                } elseif ($lead->created_at->lt(now()->subHours(24))) {
                                    $priority = 'low';
                                    $priorityLabel = __('Low');
                                    $badgeClass = 'bg-warning text-dark';
                                }

                                $timeFilter = 'older';
                                if ($lead->created_at->isToday()) {
                                    $timeFilter = 'today';
                                } elseif ($lead->created_at->gt(now()->subHours(24))) {
                                    $timeFilter = '24h';
                                }

                                $timeDisplay = $lead->created_at->isToday()
                                    ? __('Today, :time', ['time' => $lead->created_at->format('g:i A')])
                                    : $lead->created_at->format('M j, Y');
                            @endphp
                            <tr data-source="{{ $lead->lead_source_id }}" data-priority="{{ $priority }}" data-time="{{ $timeFilter }}">
                                 <td>
                                    <div class="d-flex align-items-center"> 
                                        <div>
                                            <strong>{{ $lead->full_name }}</strong><br>
                                            <small class="text-muted">{{ $lead->email ?? '—' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($lead->leadSource)
                                        <span class="badge bg-info">
                                            {{ app()->getLocale() == 'ar' ? $lead->leadSource->name_ar : $lead->leadSource->name_en }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('Unknown') }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $lead->preferredCourse ? (app()->getLocale() == 'ar' ? $lead->preferredCourse->title_ar : $lead->preferredCourse->title_en) : '—' }}
                                </td>
                                <td><span class="badge {{ $badgeClass }}">{{ $priorityLabel }}</span></td>
                                <td>{{ $timeDisplay }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary view-lead-btn"
                                                data-lead-id="{{ $lead->id }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#leadDetailsModal"
                                                title="{{ __('View Details') }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary dropdown-toggle dropdown-toggle-split"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                            <span class="visually-hidden">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu">
                                            @foreach($admins as $admin)
                                                <li>
                                                    <form action="{{ route('sales.manager.leads.assign', $lead) }}" method="POST" style="display: contents;">
                                                        @csrf
                                                        <input type="hidden" name="assigned_to" value="{{ $admin->id }}">
                                                        <button type="submit" class="dropdown-item"
                                                            onclick="return confirm('{{ __('Assign this lead to :agent?', ['agent' => $admin->name]) }}')">
                                                            → {{ $admin->name }}
                                                        </button>
                                                    </form>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Agent Capacity -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">{{ __('Agent Capacity & Recommendations') }}</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>{{ __('Agent Name') }}</th>
                                    <th>{{ __('Current Load') }}</th>
                                    <th>{{ __('Capacity') }}</th>
                                    <th>{{ __('Status') }}</th> 
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($admins as $admin)
                                    @php
                                        $currentLoad = $admin->assigned_leads_count;
                                        $capacity = 20; // ✅ من جدول admins

                                        $loadRatio = $capacity > 0 ? $currentLoad / $capacity : 1;

                                        if ($loadRatio >= 0.9) {
                                            $status = 'Full';
                                            $badge = 'bg-danger';
                                            $recommended = '❌ 0 leads';
                                        } elseif ($loadRatio >= 0.75) {
                                            $status = 'Near Full';
                                            $badge = 'bg-warning text-dark';
                                            $recommended = '⚠️ 1–2 leads';
                                        } else {
                                            $status = 'Available';
                                            $badge = 'bg-success';
                                            $recommended = '✅ 3+ leads';
                                        }
                                    @endphp

                                    <tr>
                                        <td>{{ $admin->name }}</td>
                                        <td>{{ $currentLoad }} / {{ $capacity }}</td>
                                        <td>{{ $capacity }}</td>
                                        <td>
                                            <span class="badge {{ $badge }}">{{ __($status) }}</span>
                                        </td>
                                     </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Priority Rules -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-lightbulb me-1"></i> {{ __('Auto-Priority Rules') }}
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-bolt text-success me-1"></i> {{ __('High Priority') }}</h6>
                            <ul class="mb-0">
                                <li>{{ __('WhatsApp lead + mentions "urgent", "soon", or "this week"') }}</li>
                                <li>{{ __('Website lead + selects "I want to start this week"') }}</li>
                                <li>{{ __('Graduate with relevant background') }}</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-clock text-warning me-1"></i> {{ __('Low Priority') }}</h6>
                            <ul class="mb-0">
                                <li>{{ __('Facebook lead + no timeline') }}</li>
                                <li>{{ __('Student year 1 or 2 (no experience)') }}</li>
                                <li>{{ __('Received > 24h ago with no auto-reminder') }}</li>
                            </ul>
                        </div>
                    </div>
                    <div class="alert alert-light mb-0 mt-3">
                        <i class="fas fa-sync-alt me-1"></i> {{ __('Priority is auto-calculated — but can be overridden manually.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: View Details -->
<div class="modal fade" id="leadDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Lead Details') }}: <span id="leadName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="leadDetailsContent">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">{{ __('Loading...') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Bulk Assign -->
<div class="modal fade" id="bulkAssignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Bulk Assign Leads') }} (<span id="selectedCount">0</span> {{ __('selected') }})</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive mb-3">
                    <table class="table">
                        <thead>
                            <tr> 
                                <th>{{ __('Student') }}</th>
                                <th>{{ __('Program') }}</th>
                                <th>{{ __('Priority') }}</th>
                            </tr>
                        </thead>
                        <tbody id="modalLeadsTable">
                        </tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Assign To') }}</label>
                        <select class="form-select" id="assignAgent">
                            @foreach($admins as $admin)
                                @php
                                    $currentLoad = $admin->assignedLeads()->whereIn('status', ['Assigned'])->count();
                                    $capacity = 20;
                                    $isFull = $currentLoad >= $capacity;
                                @endphp
                                <option value="{{ $admin->id }}" {{ $isFull ? 'disabled' : '' }}>
                                    {{ $admin->name }} ({{ $currentLoad }}/{{ $capacity }})
                                    @if($isFull) — ❌ {{ __('Full') }}
                                    @elseif($currentLoad >= 18) — ⚠️ {{ __('Near Full') }}
                                    @else — ✅ {{ __('Available') }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Next Step') }}</label>
                        <select class="form-select">
                            <option>{{ __('Send syllabus & payment link') }}</option>
                            <option>{{ __('Schedule screening call') }}</option>
                        </select>
                    </div>
                </div>

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="notifyAgent" checked>
                    <label class="form-check-label" for="notifyAgent">
                        {{ __('Notify agent via WhatsApp') }}
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="notifyStudent" checked>
                    <label class="form-check-label" for="notifyStudent">
                        {{ __('Notify student: “Your advisor will contact you shortly”') }}
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="button" class="btn btn-primary" id="assignLeadsBtn">
                    <i class="fas fa-check me-1"></i> {{ __('Assign Leads') }}
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ✅ البيانات الجاهزة من الكونترولر (لا يوجد منطق هنا)
const leadsData = @json($leadsData);

// View Details Modal
document.getElementById('leadDetailsModal').addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const leadId = button.getAttribute('data-lead-id');
    const lead = leadsData[leadId];

    document.getElementById('leadName').textContent = lead.name;
    document.getElementById('leadDetailsContent').innerHTML = `
        <div class="row">
            <div class="col-md-4 text-center">
                 
                <h5>${lead.name}</h5>
                <p class="text-muted">${lead.email}</p>
                <div class="badge ${lead.priority === 'High' ? 'bg-success' : lead.priority === 'Low' ? 'bg-warning text-dark' : 'bg-light text-dark'} mb-2">
                    ${lead.priority}
                </div>
                <div class="small text-muted">{{ __('Source') }}: ${lead.source}</div>
            </div>
            <div class="col-md-8">
                <h6>{{ __('Lead Information') }}</h6>
                <ul>
                    <li><strong>{{ __('Program') }}:</strong> ${lead.program}</li>
                    <li><strong>{{ __('Academic Year') }}:</strong> {{ __('Graduate') }}</li>
                    <li><strong>{{ __('Experience') }}:</strong> {{ __('Basic') }}</li>
                </ul>

                <h6 class="mt-3">{{ __('Initial Message') }}</h6>
                <blockquote class="blockquote bg-light p-3 rounded">
                    <p class="mb-1">${lead.message}</p>
                </blockquote>

                <h6 class="mt-3">{{ __('Call History') }}</h6>
                <div class="alert alert-info">
                    <i class="fas fa-phone me-1"></i> {{ __('No calls yet — unassigned lead.') }}
                </div>

                <div class="d-grid gap-2 d-md-block mt-3">
                    <button class="btn btn-primary" onclick="alert('{{ __('Assignment not implemented in demo.') }}')">
                        <i class="fas fa-user-plus me-1"></i> {{ __('Assign to Agent') }}
                    </button>
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    `;
});

 
 

document.querySelector('[data-bs-toggle="modal"][data-bs-target="#bulkAssignModal"]').addEventListener('click', updateModalLeads);

document.getElementById('applyFilter').addEventListener('click', function () {
    const source = document.getElementById('filterSource').value;
    const priority = document.getElementById('filterPriority').value;
    const time = document.getElementById('filterTime').value;

    document.querySelectorAll('#unassignedLeadsTable tbody tr').forEach(row => {
        const rowSource = row.dataset.source;
        const rowPriority = row.dataset.priority;
        const rowTime = row.dataset.time;

        let show = true;
        if (source !== 'all' && String(rowSource) !== String(source)) show = false;
        if (priority !== 'all' && rowPriority !== priority) show = false;
        if (time !== 'all') {
            if (time === 'today' && rowTime !== 'today') show = false;
            if (time === '24h' && !['today', '24h'].includes(rowTime)) show = false;
        }

        row.style.display = show ? '' : 'none';
    });
});

document.getElementById('assignLeadsBtn').addEventListener('click', function () {
    const selected = document.querySelectorAll('.lead-checkbox-modal:checked');
    if (selected.length === 0) {
        showToast('{{ __("Please select at least one lead.") }}', 'warning');
        return;
    }
    showToast(`✅ {{ __('Assigned :count leads.', ['count' => '${selected.length}']) }}`, 'success');
    document.querySelector('#bulkAssignModal .btn-close').click();
});

function updateModalLeads() {
    const tbody = document.getElementById('modalLeadsTable');
    tbody.innerHTML = '';
    document.querySelectorAll('.lead-checkbox:checked').forEach(cb => {
        const id = cb.dataset.id;
        const lead = leadsData[id];
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><input type="checkbox" class="lead-checkbox-modal" checked data-id="${id}"></td>
            <td>${lead.name}</td>
            <td>${lead.program}</td>
            <td><span class="badge ${lead.priority === 'High' ? 'bg-success' : lead.priority === 'Low' ? 'bg-warning text-dark' : 'bg-light text-dark'}">
                ${lead.priority}
            </span></td>
        `;
        tbody.appendChild(row);
    });
    updateSelectedCount();
}

function updateSelectedCount() {
    document.getElementById('selectedCount').textContent = 
        document.querySelectorAll('.lead-checkbox-modal:checked').length;
}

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
    const toastEl = new bootstrap.Toast(toastContainer.querySelector('.toast'), { delay: 3000 });
    toastEl.show();
}

document.addEventListener('DOMContentLoaded', function() {
    const totalCount = document.querySelectorAll('#unassignedLeadsTable tbody tr').length;
    document.getElementById('totalLeads').textContent = totalCount;
});
</script>
@endpush