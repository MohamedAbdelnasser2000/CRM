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
    <!-- Stats - الحالات الشائعة --> 
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card bg-success text-white border-0">
                <div class="card-body p-2 text-center">
                    <h6 class="mb-0">{{ $stats['confirmed'] ?? 0 }}</h6>
                    <small><i class="fas fa-check-circle me-1"></i>{{ __('Confirmed') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-primary text-white border-0">
                <div class="card-body p-2 text-center">
                    <h6 class="mb-0">{{ $stats['interested'] ?? 0 }}</h6>
                    <small><i class="fas fa-thumbs-up me-1"></i>{{ __('Interested') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-purple text-white border-0" style="background-color: #3a2828;">
                <div class="card-body p-2 text-center">
                    <h6 class="mb-0">{{ $stats['vip'] ?? 0 }}</h6>
                    <small><i class="fas fa-crown me-1"></i>{{ __('VIP') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-warning text-dark border-0">
                <div class="card-body p-2 text-center">
                    <h6 class="mb-0">{{ $stats['maybe'] ?? 0 }}</h6>
                    <small><i class="fas fa-question-circle me-1"></i>{{ __('Maybe') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-danger text-white border-0">
                <div class="card-body p-2 text-center">
                    <h6 class="mb-0">{{ $stats['rejected'] ?? 0 }}</h6>
                    <small><i class="fas fa-times-circle me-1"></i>{{ __('Rejected') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-secondary text-white border-0">
                <div class="card-body p-2 text-center">
                    <h6 class="mb-0">{{ $stats['no_answer'] ?? 0 }}</h6>
                    <small><i class="fas fa-phone-slash me-1"></i>{{ __('No Answer') }}</small>
                </div>
            </div>
        </div>
    </div>
    <!-- Filter Form --> 
    <form method="GET" action="" id="filterForm">
        <div class="row mb-4">
            <div class="col-md-3">
                <label class="form-label">{{ __('Call Status') }}</label>
                <select class="form-select" name="status" id="filterStatus">
                    <option value="all">{{ __('All Statuses') }}</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                        <i class="fas fa-check-circle me-1"></i>{{ __('Confirmed') }}
                    </option>
                    <option value="interested" {{ request('status') == 'interested' ? 'selected' : '' }}>
                        <i class="fas fa-thumbs-up me-1"></i>{{ __('Interested') }}
                    </option>
                    <option value="vip" {{ request('status') == 'vip' ? 'selected' : '' }}>
                        <i class="fas fa-crown me-1"></i>{{ __('VIP') }}
                    </option>
                    <option value="maybe" {{ request('status') == 'maybe' ? 'selected' : '' }}>
                        <i class="fas fa-question-circle me-1"></i>{{ __('Maybe') }}
                    </option>
                    <option value="answer" {{ request('status') == 'answer' ? 'selected' : '' }}>
                        <i class="fas fa-phone me-1"></i>{{ __('Answered') }}
                    </option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                        <i class="fas fa-times-circle me-1"></i>{{ __('Rejected') }}
                    </option>
                    <option value="no_answer" {{ request('status') == 'no_answer' ? 'selected' : '' }}>
                        <i class="fas fa-phone-slash me-1"></i>{{ __('No Answer') }}
                    </option>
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
                <div class="btn-group w-100">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i> {{ __('Apply Filter') }}
                    </button>
                    <a href="{{ route('sales.agent.my-leads.index') }}" class="btn btn-outline-secondary" title="{{ __('Reset') }}">
                        <i class="fas fa-undo"></i>
                    </a>
                </div>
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
                <a href="" class="btn btn-primary">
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
                                <th>{{ __('Student') }}</th>
                                <th>{{ __('Source') }}</th>
                                <th>{{ __('Program') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Last Contact') }}</th>
                                <th>{{ __('Next Call') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leads as $lead)
                                <tr data-status="{{ $lead->status }}" 
                                    data-source="{{ optional($lead->leadSource)->id }}"
                                    data-program="{{ optional($lead->preferredCourse)->id }}">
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
                                    <!-- في عمود Status -->
                                    <td>
                                        @php
                                            $status = $lead->call_status ?? $lead->status;
                                            $statusClass = match($status) {
                                                'Subscriber' => 'bg-success',
                                                'Interested' => 'bg-info',
                                                'Callback Requested' => 'bg-warning text-dark',
                                                'Not Interested' => 'bg-danger',
                                                'Assigned' => 'bg-secondary',
                                                'New' => 'bg-info',
                                                default => 'bg-secondary'
                                            };
                                            
                                            $statusIcon = match($status) {
                                                'Subscriber' => 'fas fa-check-circle',
                                                'Interested' => 'fas fa-thumbs-up',
                                                'Callback Requested' => 'fas fa-clock',
                                                'Not Interested' => 'fas fa-times-circle',
                                                'Assigned' => 'fas fa-user',
                                                'New' => 'fas fa-plus',
                                                default => 'fas fa-question'
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }}">
                                            <i class="{{ $statusIcon }} me-1"></i> {{ __($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($lead->last_contact_date)
                                            <span class="text-success">{{ $lead->last_contact_date->format('M d, Y H:i') }}</span>
                                            <br><small class="text-muted">{{ $lead->last_contact_date->diffForHumans() }}</small>
                                        @else
                                            <span class="text-muted">{{ __('Never contacted') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($lead->next_call_date)
                                            @php
                                                $now = now();
                                                $nextCall = $lead->next_call_date;
                                                $isOverdue = $nextCall->isPast();
                                            @endphp
                                            <span class="{{ $isOverdue ? 'text-danger fw-bold' : 'text-primary' }}">
                                                {{ $nextCall->format('M d, Y H:i') }}
                                            </span>
                                            @if($isOverdue)
                                                <br><small class="text-danger">{{ __('Overdue!') }}</small>
                                            @else
                                                <br><small class="text-muted">{{ $nextCall->diffForHumans() }}</small>
                                            @endif
                                        @else
                                            <span class="text-muted">{{ __('No follow-up scheduled') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('sales.agent.call-records.start', $lead) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Call') }}">
                                                <i class="fas fa-phone"></i>
                                            </a>
                                            <a href="{{ route('sales.agent.call-records.history', $lead) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('History') }}">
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
                <li><strong>{{ __('Follow-up:') }}</strong> {{ __('Always schedule next call before ending current call') }}</li>
                <li><strong>{{ __('Quality:') }}</strong> {{ __('Record every call for quality assurance and training') }}</li>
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
        fetch("", {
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