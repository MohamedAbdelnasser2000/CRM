@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.agent.dashboard') }}">
            {{ __('Dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('My Leads') }}</li>
@endsection

@section('content')

<div class="col-md-12">
    <!-- Stats -->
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
            <div class="card bg-warning text-dark border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $inProgressCount }}</h5>
                    <small>{{ __('In Progress') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white border-0">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $atRiskCount }}</h5>
                    <small>{{ __('At Risk') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('MyLeads.index') }}" id="filterForm">
        <div class="row mb-4">
            <div class="col-md-3">
                <label class="form-label">{{ __('Status') }}</label>
                <select class="form-select" name="status" id="filterStatus">
                    <option value="all">{{ __('All Statuses') }}</option>
                    <option value="New" {{ request('status') == 'New' ? 'selected' : '' }}>{{ __('New') }}</option>
                    <option value="Assigned" {{ request('status') == 'Assigned' ? 'selected' : '' }}>{{ __('Assigned') }}</option>
                    <option value="Un-Assigned" {{ request('status') == 'Un-Assigned' ? 'selected' : '' }}>{{ __('Un-Assigned') }}</option>
                    <option value="Subscriber" {{ request('status') == 'Subscriber' ? 'selected' : '' }}>{{ __('Subscriber') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('Source') }}</label>
                <select class="form-select" name="source" id="filterSource">
                    <option value="all">{{ __('All Sources') }}</option>
                    @foreach($leadSources as $source)
                        <option value="{{ $source->id }}" {{ request('source') == $source->id ? 'selected' : '' }}>
                            {{ app()->getLocale() == 'ar' ? $source->name_ar : $source->name_en }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('Program') }}</label>
                <select class="form-select" name="course" id="filterProgram">
                    <option value="all">{{ __('All Programs') }}</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ request('course') == $course->id ? 'selected' : '' }}>
                            {{ app()->getLocale() == 'ar' ? $course->title_ar : $course->title_en }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="fas fa-filter me-1"></i> {{ __('Apply') }}
                </button>
            </div>
        </div>
    </form>

    <!-- Leads Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-user-friends me-1"></i> {{ __('My Leads') }}
            </h4>
            <div class="btn-group">
                <button class="btn btn-outline-secondary" onclick="location.reload();">
                    <i class="fas fa-sync-alt me-1"></i> {{ __('Refresh') }}
                </button>
                <a href="{{ route('sales.agent.leads.create') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus me-1"></i> {{ __('Add Lead') }}
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($leads->isEmpty())
                <div class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">{{ __('No leads assigned to you yet.') }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped" id="leadsTable">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="selectAll"></th>
                                <th>{{ __('Student') }}</th>
                                <th>{{ __('Source') }}</th>
                                <th>{{ __('Program') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Last Contact') }}</th>
                                <th>{{ __('Next Step') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leads as $lead)
                                <tr data-status="{{ $lead->status }}" 
                                    data-source="{{ optional($lead->leadSource)->id }}"
                                    data-program="{{ optional($lead->preferredCourse)->id }}">
                                    <td><input type="checkbox" class="lead-checkbox" data-id="{{ $lead->id }}"></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <img src="/assets/img/person.png" alt="..." class="avatar-img rounded-circle">
                                            </div>
                                            <div>
                                                <strong>{{ $lead->full_name }}</strong><br>
                                                <small class="text-muted">{{ $lead->email ?? '—' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($lead->leadSource)
                                            <span class="badge bg-success">
                                                {{ app()->getLocale() == 'ar' ? $lead->leadSource->name_ar : $lead->leadSource->name_en }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">{{ __('N/A') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($lead->preferredCourse)
                                            {{ app()->getLocale() == 'ar' ? $lead->preferredCourse->title_ar : $lead->preferredCourse->title_en }}
                                        @else
                                            {{ __('N/A') }}
                                        @endif
                                    </td>
                                    <td>{!! $lead->status_label !!}</td>
                                    <td>
                                        @if($lead->last_contacted_at)
                                            {{ $lead->last_contacted_at->diffForHumans() }}
                                        @else
                                            {{ __('—') }}
                                        @endif
                                    </td>
                                    <td>{{ $lead->next_step ?? __('—') }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('sales.agent.leads.call', $lead) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Call') }}">
                                                <i class="fas fa-phone"></i>
                                            </a>
                                            <a href="{{ route('sales.agent.leads.history', $lead) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('History') }}">
                                                <i class="fas fa-history"></i>
                                            </a>
                                            <a href="#" class="btn btn-sm btn-outline-info add-note" data-id="{{ $lead->id }}" title="{{ __('Note') }}" data-bs-toggle="modal" data-bs-target="#addNoteModal">
                                                <i class="fas fa-sticky-note"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $leads->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Tips -->
    <div class="card mt-4">
        <div class="card-header bg-warning text-dark">
            <i class="fas fa-lightbulb me-1"></i> {{ __('Agent Tips') }}
        </div>
        <div class="card-body">
            <ul class="mb-0">
                <li><strong>{{ __('First 24h:') }}</strong> {{ __('Contact new leads within 1 hour for 3x higher conversion') }}</li>
                <li><strong>{{ __('Screening:') }}</strong> {{ __('Always ask the 3 core questions (academic, coding, commitment)') }}</li>
                <li><strong>{{ __('Objections:') }}</strong> {{ __('Use the approved scripts — no improvisation on pricing/job guarantees') }}</li>
            </ul>
        </div>
    </div>
</div>

<!-- Modal: Add Note -->
<div class="modal fade" id="addNoteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Add Note') }}: <span id="noteStudentName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addNoteForm" method="POST">
                @csrf
                <input type="hidden" id="leadId" name="lead_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('Note Type') }}</label>
                        <select class="form-select" name="note_type">
                            <option value="follow_up">{{ __('Follow-up Reminder') }}</option>
                            <option value="concern">{{ __('Student Concern') }}</option>
                            <option value="technical">{{ __('Technical Issue') }}</option>
                            <option value="other">{{ __('Other') }}</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Note') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="note" rows="3" required></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="setReminder" name="set_reminder">
                        <label class="form-check-label" for="setReminder">
                            {{ __('Set follow-up reminder in 24 hours') }}
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> {{ __('Save Note') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Select All
    document.getElementById('selectAll')?.addEventListener('change', function() {
        const checked = this.checked;
        document.querySelectorAll('.lead-checkbox').forEach(cb => cb.checked = checked);
    });

    // Open Note Modal
    document.querySelectorAll('.add-note').forEach(btn => {
        btn.addEventListener('click', function() {
            const leadId = this.dataset.id;
            const studentName = this.closest('tr').querySelector('strong').textContent;
            document.getElementById('leadId').value = leadId;
            document.getElementById('noteStudentName').textContent = studentName;
        });
    });

    // Submit Note via AJAX
    document.getElementById('addNoteForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        fetch("{{ route('sales.agent.leads.add-note') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('{{ __("Note saved successfully.") }}', 'success');
                bootstrap.Modal.getInstance(document.getElementById('addNoteModal')).hide();
                this.reset();
            } else {
                showToast('{{ __("Error saving note.") }}', 'danger');
            }
        })
        .catch(() => {
            showToast('{{ __("An error occurred.") }}', 'danger');
        });
    });

    // Helper: Show toast
    function showToast(message, type = 'info') {
        const colors = {
            success: 'bg-success',
            danger: 'bg-danger',
            warning: 'bg-warning text-dark',
            info: 'bg-info text-white'
        };
        
        const toast = `
            <div class="toast align-items-center ${colors[type] || 'bg-info text-white'} border-0" 
                 role="alert" aria-live="assertive" aria-atomic="true" style="width: 350px;">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" 
                            data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>`;
        
        let container = document.getElementById('toastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toastContainer';
            container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
            document.body.appendChild(container);
        }
        container.innerHTML = toast;
        const toastEl = new bootstrap.Toast(container.querySelector('.toast'), { delay: 3000 });
        toastEl.show();
    }
</script>
@endsection