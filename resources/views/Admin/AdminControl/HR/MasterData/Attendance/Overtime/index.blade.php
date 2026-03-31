@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.OvertimeManagement') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-clock me-2 text-warning"></i>
                            {{ __('HR.OvertimeManagement') }}
                        </h3>
                        <div class="card-tools">
                            @if(Auth::guard('admin')->user()->hasPermission('create_overtime'))
                                <a href="{{ route('HR.manager.overtime.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> {{ __('HR.AddOvertime') }}
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        
                        <!-- Alerts -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Filters Form -->
                        <form method="GET" action="{{ route('HR.manager.overtime.index') }}" class="mb-4" id="filterForm">
                            <div class="row g-3">
                                
                                <!-- Staff Filter -->
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('HR.Staff') }}</label>
                                    <select name="staff_id" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllStaff') }}</option>
                                        @foreach($staff as $emp)
                                            <option value="{{ $emp->id }}" {{ request('staff_id') == $emp->id ? 'selected' : '' }}>
                                                {{ $emp->first_name }} {{ $emp->last_name }} 
                                                @if($emp->employee_number) - #{{ $emp->employee_number }} @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Status Filter -->
                                <div class="col-md-3">
                                    <label class="form-label">{{ __('HR.Status') }}</label>
                                    <select name="status" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllStatuses') }}</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                            {{ __('HR.Pending') }}
                                        </option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                            {{ __('HR.Approved') }}
                                        </option>
                                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>
                                            {{ __('HR.Paid') }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Date From -->
                                <div class="col-md-2">
                                    <label class="form-label">{{ __('HR.DateFrom') }}</label>
                                    <input type="date" name="date_from" class="form-control" 
                                           value="{{ request('date_from') }}" onchange="this.form.submit()">
                                </div>

                                <!-- Date To -->
                                <div class="col-md-2">
                                    <label class="form-label">{{ __('HR.DateTo') }}</label>
                                    <input type="date" name="date_to" class="form-control" 
                                           value="{{ request('date_to') }}" onchange="this.form.submit()">
                                </div>

                                <!-- Reset Button -->
                                <div class="col-md-1 d-flex align-items-end">
                                    <a href="{{ route('HR.manager.overtime.index') }}" class="btn btn-outline-secondary w-100" title="{{ __('HR.ResetFilters') }}">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Overtime Table -->
                        @if($overtime->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="20%">{{ __('HR.Staff') }}</th>
                                            <th width="12%">{{ __('HR.Date') }}</th>
                                            <th width="10%">{{ __('HR.StartTime') }}</th>
                                            <th width="10%">{{ __('HR.EndTime') }}</th>
                                            <th width="8%">{{ __('HR.Hours') }}</th>
                                            <th width="15%">{{ __('HR.Reason') }}</th>
                                            <th width="10%">{{ __('HR.Status') }}</th>
                                            <th width="10%" class="text-center">{{ __('HR.Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($overtime as $index => $record)
                                            <tr>
                                                <td>{{ $overtime->firstItem() + $index }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($record->staff->avatar)
                                                            <img src="{{ asset('storage/' . $record->staff->avatar) }}" 
                                                                 class="rounded-circle me-2" 
                                                                 width="32" height="32" 
                                                                 alt="{{ $record->staff->first_name }}">
                                                        @else
                                                            <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center text-white" 
                                                                 style="width: 32px; height: 32px; font-size: 12px;">
                                                                {{ mb_substr($record->staff->first_name, 0, 1) }}
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold">
                                                                {{ $record->staff->first_name }} {{ $record->staff->last_name }}
                                                            </div>
                                                            @if($record->staff->employee_number)
                                                                <small class="text-muted">#{{ $record->staff->employee_number }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border" style="color: #000;">
                                                        {{ $record->overtime_date?->format('Y-m-d') ?? '-' }}
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">
                                                        {{ $record->overtime_date?->translatedFormat('l') ?? '' }}
                                                    </small>
                                                </td>
                                                <td>
                                                    <span class="text-primary fw-bold">
                                                        {{ $record->start_time ? \Carbon\Carbon::parse($record->start_time)->format('H:i') : '-' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-success fw-bold">
                                                        {{ $record->end_time ? \Carbon\Carbon::parse($record->end_time)->format('H:i') : '-' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="fas fa-hourglass-half me-1"></i>
                                                        {{ number_format($record->hours ?? 0, 2) }} {{ __('HR.Hours') }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <small class="text-muted" title="{{ $record->reason }}">
                                                        {{ \Illuminate\Support\Str::limit($record->reason ?? '', 30) }}
                                                    </small>
                                                </td>
                                                <td>
                                                    @if($record->status === 'pending')
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="fas fa-clock me-1"></i> {{ __('HR.Pending') }}
                                                        </span>
                                                    @elseif($record->status === 'approved')
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check me-1"></i> {{ __('HR.Approved') }}
                                                        </span>
                                                    @elseif($record->status === 'paid')
                                                        <span class="badge bg-info">
                                                            <i class="fas fa-money-bill me-1"></i> {{ __('HR.Paid') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            {{ $record->status ?? '-' }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <!-- View Button -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('view_overtime'))
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-info view-overtime-btn"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#viewModal"
                                                                    data-record-id="{{ $record->id }}"
                                                                    data-staff-name="{{ $record->staff->first_name }} {{ $record->staff->last_name }}"
                                                                    data-staff-number="{{ $record->staff->employee_number ?? '' }}"
                                                                    data-date="{{ $record->overtime_date?->format('Y-m-d') ?? '' }}"
                                                                    data-day="{{ $record->overtime_date?->translatedFormat('l') ?? '' }}"
                                                                    data-start="{{ $record->start_time ? \Carbon\Carbon::parse($record->start_time)->format('H:i') : '' }}"
                                                                    data-end="{{ $record->end_time ? \Carbon\Carbon::parse($record->end_time)->format('H:i') : '' }}"
                                                                    data-hours="{{ number_format($record->hours ?? 0, 2) }}"
                                                                    data-reason="{{ $record->reason ?? '' }}"
                                                                    data-status="{{ $record->status ?? '' }}"
                                                                    data-approver="{{ $record->approver?->name ?? '' }}"
                                                                    data-approved-at="{{ $record->approved_at?->format('Y-m-d H:i') ?? '' }}"
                                                                    title="{{ __('HR.View') }}">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                        @endif
                                                        
                                                        <!-- Edit (only pending) -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('edit_overtime') && $record->status === 'pending')
                                                            <a href="{{ route('HR.manager.overtime.edit', $record->id) }}" 
                                                               class="btn btn-sm btn-warning" 
                                                               title="{{ __('HR.Edit') }}">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @endif
                                                        
                                                        <!-- ✅ Approve (only pending) - Opens Bonus Modal -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('approve_overtime') && $record->status === 'pending')
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-success approve-overtime-btn"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#approveBonusModal"
                                                                    data-record-id="{{ $record->id }}"
                                                                    data-staff-id="{{ $record->staff_id }}"
                                                                    data-staff-name="{{ $record->staff->first_name }} {{ $record->staff->last_name }}"
                                                                    data-overtime-date="{{ $record->overtime_date?->format('Y-m-d') ?? '' }}"
                                                                    data-hours="{{ number_format($record->hours ?? 0, 2) }}"
                                                                    data-reason="{{ $record->reason ?? '' }}"
                                                                    title="{{ __('HR.ApproveWithBonus') }}">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        @endif
                                                        
                                                        <!-- Delete (only pending) -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('delete_overtime') && $record->status === 'pending')
                                                            <form action="{{ route('HR.manager.overtime.destroy', $record->id) }}" 
                                                                  method="POST" class="d-inline"
                                                                  onsubmit="return confirmDelete('{{ $record->staff->first_name }} {{ $record->staff->last_name }}')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                                        title="{{ __('HR.Delete') }}">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="card-footer bg-white py-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <small class="text-muted">
                                        {{ __('HR.Showing') }} 
                                        <strong>{{ $overtime->firstItem() }}</strong> 
                                        {{ __('HR.To') }} 
                                        <strong>{{ $overtime->lastItem() }}</strong> 
                                        {{ __('HR.Of') }} 
                                        <strong>{{ $overtime->total() }}</strong> 
                                        {{ __('HR.Records') }}
                                    </small>
                                    <div class="mt-2 mt-md-0">
                                        {{ $overtime->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>

                        @else
                            <!-- Empty State -->
                            <div class="text-center py-5">
                                <i class="fas fa-clock fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('HR.NoOvertimeRecordsFound') }}</h5>
                                <p class="text-muted">{{ __('HR.NoOvertimeMessage') }}</p>
                                @if(Auth::guard('admin')->user()->hasPermission('create_overtime'))
                                    <a href="{{ route('HR.manager.overtime.create') }}" class="btn btn-primary mt-2">
                                        <i class="fas fa-plus me-2"></i> {{ __('HR.AddFirstOvertime') }}
                                    </a>
                                @endif
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ✅ View Modal - Single Modal, Dynamic Content -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-clock me-2 text-warning"></i>
                    {{ __('HR.OvertimeDetails') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="40%" class="text-muted">{{ __('HR.Staff') }}</th>
                        <td>
                            <strong id="modalStaffName"></strong>
                            <br><small class="text-muted" id="modalStaffNumber"></small>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('HR.Date') }}</th>
                        <td id="modalDate"></td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('HR.Time') }}</th>
                        <td>
                            <span class="text-primary" id="modalStartTime"></span>
                            <i class="fas fa-arrow-left mx-1 text-muted small"></i>
                            <span class="text-success" id="modalEndTime"></span>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('HR.TotalHours') }}</th>
                        <td>
                            <span class="badge bg-warning text-dark fs-6" id="modalHours"></span>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('HR.Reason') }}</th>
                        <td id="modalReason"></td>
                    </tr>
                    <tr>
                        <th class="text-muted">{{ __('HR.Status') }}</th>
                        <td id="modalStatus"></td>
                    </tr>
                    <tr id="approverRow" style="display: none;">
                        <th class="text-muted">{{ __('HR.ApprovedBy') }}</th>
                        <td id="modalApprover"></td>
                    </tr>
                    <tr id="approvedAtRow" style="display: none;">
                        <th class="text-muted">{{ __('HR.ApprovedAt') }}</th>
                        <td id="modalApprovedAt"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> {{ __('HR.Close') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Approve & Add Bonus Modal -->
<div class="modal fade" id="approveBonusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <!-- ✅ Form Action will be set dynamically via JavaScript -->
            <form action="" method="POST" id="approveBonusForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-gift me-2 text-success"></i>
                        {{ __('HR.ApproveOvertimeAndAddBonus') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Overtime Info (Read Only) -->
                    <div class="alert alert-light border mb-3">
                        <h6 class="mb-2"><i class="fas fa-info-circle me-1"></i> {{ __('HR.OvertimeInfo') }}</h6>
                        <div class="row small">
                            <div class="col-md-6">
                                <strong>{{ __('HR.Staff') }}:</strong> <span id="modalBonusStaffName"></span><br>
                                <strong>{{ __('HR.Date') }}:</strong> <span id="modalBonusDate"></span>
                            </div>
                            <div class="col-md-6">
                                <strong>{{ __('HR.Hours') }}:</strong> <span id="modalBonusHours"></span><br>
                                <strong>{{ __('HR.Reason') }}:</strong> <span id="modalBonusReason"></span>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="overtime_id" id="bonusOvertimeId">
                    <input type="hidden" name="staff_id" id="bonusStaffId">

                    <!-- Bonus Details -->
                    <h6 class="mb-3"><i class="fas fa-coins me-1 text-warning"></i> {{ __('HR.BonusDetails') }}</h6>
                    
                    <div class="row g-3">
                        <!-- Bonus Title -->
                        <div class="col-md-6">
                            <label class="form-label">{{ __('HR.BonusTitle') }} <span class="text-danger">*</span></label>
                            <input type="text" name="bonus_title" class="form-control" 
                                   value="{{ __('HR.OvertimeBonus') }}" required>
                        </div>

                        <!-- Bonus Type -->
                        <div class="col-md-6">
                            <label class="form-label">{{ __('HR.BonusType') }} <span class="text-danger">*</span></label>
                            <select name="bonus_type" class="form-select" required>
                                <option value="other">{{ __('HR.Overtime') }}</option>
                            </select>
                        </div>

                        <!-- Bonus Amount -->
                        <div class="col-md-6">
                            <label class="form-label">{{ __('HR.BonusAmount') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">{{ __('HR.Currency') }}</span>
                                <input type="number" name="bonus_amount" class="form-control" 
                                       id="bonusAmount" step="0.01" min="0" placeholder="0.00" required>
                            </div>
                            <small class="text-muted">{{ __('HR.SuggestedAmount') }}: <span id="suggestedAmount">0.00</span></small>
                        </div>

                        <!-- Is Taxable -->
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" name="is_taxable" class="form-check-input" 
                                       id="isTaxable" value="1" checked>
                                <label class="form-check-label" for="isTaxable">
                                    {{ __('HR.IsTaxable') }}
                                </label>
                            </div>
                        </div>

                        <!-- Bonus Date -->
                        <div class="col-md-6">
                            <label class="form-label">{{ __('HR.BonusDate') }}</label>
                            <input type="date" name="bonus_date" class="form-control" 
                                   value="{{ date('Y-m-d') }}" required>
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label class="form-label">{{ __('HR.Description') }}</label>
                            <textarea name="bonus_description" class="form-control" rows="2" 
                                      placeholder="{{ __('HR.OptionalNotes') }}"></textarea>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="mt-3 p-3 bg-light rounded border">
                        <small class="text-muted d-block mb-1">{{ __('HR.Preview') }}:</small>
                        <strong id="bonusPreviewText"></strong>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> {{ __('HR.Cancel') }}
                    </button>
                    <button type="submit" class="btn btn-success" id="submitApproveBonus">
                        <i class="fas fa-check-circle me-1"></i> {{ __('HR.ApproveAndAddBonus') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // === View Modal - Dynamic Content Loading ===
        const viewModal = document.getElementById('viewModal');
        
        if (viewModal) {
            viewModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                
                document.getElementById('modalStaffName').textContent = button.dataset.staffName || '-';
                document.getElementById('modalStaffNumber').textContent = button.dataset.staffNumber ? '#' + button.dataset.staffNumber : '';
                document.getElementById('modalDate').textContent = (button.dataset.date || '') + ' (' + (button.dataset.day || '') + ')';
                document.getElementById('modalStartTime').textContent = button.dataset.start || '-';
                document.getElementById('modalEndTime').textContent = button.dataset.end || '-';
                document.getElementById('modalHours').textContent = button.dataset.hours + ' {{ __("HR.Hours") }}';
                document.getElementById('modalReason').textContent = button.dataset.reason || '-';
                
                // Status Badge
                const statusMap = {
                    'pending': '<span class="badge bg-warning text-dark">{{ __("HR.Pending") }}</span>',
                    'approved': '<span class="badge bg-success">{{ __("HR.Approved") }}</span>',
                    'paid': '<span class="badge bg-info">{{ __("HR.Paid") }}</span>'
                };
                document.getElementById('modalStatus').innerHTML = statusMap[button.dataset.status] || '<span class="badge bg-secondary">' + (button.dataset.status || '-') + '</span>';
                
                // Approver Info
                const approverRow = document.getElementById('approverRow');
                const approvedAtRow = document.getElementById('approvedAtRow');
                if (button.dataset.approver) {
                    document.getElementById('modalApprover').textContent = button.dataset.approver;
                    document.getElementById('modalApprovedAt').textContent = button.dataset.approvedAt || '-';
                    approverRow.style.display = '';
                    approvedAtRow.style.display = '';
                } else {
                    approverRow.style.display = 'none';
                    approvedAtRow.style.display = 'none';
                }
            });
        }

        // === Approve & Bonus Modal ===
        const approveModal = document.getElementById('approveBonusModal');
        const approveBonusForm = document.getElementById('approveBonusForm');

        if (approveModal) {
            approveModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const overtimeId = button.dataset.recordId;
                const staffId = button.dataset.staffId;
                
                // ✅ Update Form Action dynamically with correct route
                if (approveBonusForm) {
                    const baseUrl = "{{ route('HR.manager.overtime.approve', ['overtime' => '__ID__']) }}";
                    approveBonusForm.action = baseUrl.replace('__ID__', overtimeId);
                }
                
                // Populate hidden fields
                document.getElementById('bonusOvertimeId').value = overtimeId || '';
                document.getElementById('bonusStaffId').value = staffId || '';
                
                // Populate read-only info
                document.getElementById('modalBonusStaffName').textContent = button.dataset.staffName || '-';
                document.getElementById('modalBonusDate').textContent = button.dataset.overtimeDate || '-';
                document.getElementById('modalBonusHours').textContent = button.dataset.hours + ' {{ __("HR.Hours") }}';
                document.getElementById('modalBonusReason').textContent = button.dataset.reason || '-';
                
                // Calculate suggested amount (50 per hour - قابل للتعديل حسب سياسة الشركة)
                const hours = parseFloat(button.dataset.hours) || 0;
                const suggestedAmount = (hours * 50).toFixed(2);
                document.getElementById('suggestedAmount').textContent = suggestedAmount;
                
                // Auto-fill amount with suggested value if empty
                const amountInput = document.getElementById('bonusAmount');
                if (amountInput && !amountInput.value) {
                    amountInput.value = suggestedAmount;
                }
                
                // Update preview
                updateBonusPreview();
            });
        }

        // Live preview update function
        function updateBonusPreview() {
            const title = document.querySelector('input[name="bonus_title"]')?.value || '';
            const amount = document.getElementById('bonusAmount')?.value || '0';
            const typeSelect = document.querySelector('select[name="bonus_type"]');
            const type = typeSelect?.options[typeSelect?.selectedIndex]?.text || '';
            const taxable = document.getElementById('isTaxable')?.checked ? '{{ __("HR.Taxable") }}' : '{{ __("HR.NotTaxable") }}';
            
            document.getElementById('bonusPreviewText').textContent = 
                `${title} - ${amount} {{ __("HR.Currency") }} (${type}) - ${taxable}`;
        }

        // Attach live preview listeners to bonus fields
        ['bonus_title', 'bonus_amount', 'bonus_type'].forEach(fieldName => {
            const el = document.querySelector(`[name="${fieldName}"]`);
            if (el) {
                el.addEventListener('input', updateBonusPreview);
                el.addEventListener('change', updateBonusPreview);
            }
        });
        const taxableCheck = document.getElementById('isTaxable');
        if (taxableCheck) {
            taxableCheck.addEventListener('change', updateBonusPreview);
        }

        // Form submission handling - disable button and show loading
        if (approveBonusForm) {
            approveBonusForm.addEventListener('submit', function(e) {
                const submitBtn = document.getElementById('submitApproveBonus');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> {{ __("HR.Processing") }}...';
                }
            });
        }

        // === Confirm Delete ===
        window.confirmDelete = function(staffName) {
            return confirm("{{ __('HR.ConfirmDeleteOvertime') }}\n\n" + staffName + "\n\n{{ __('HR.AreYouSure') }}");
        };

        // === Auto-hide alerts after 5 seconds ===
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                if (bsAlert) bsAlert.close();
            }, 5000);
        });

        // === Debounce Filter Form Submit ===
        let filterTimeout;
        document.querySelectorAll('#filterForm select, #filterForm input[type="date"]').forEach(function(el) {
            el.addEventListener('change', function() {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(() => {
                    document.getElementById('filterForm').submit();
                }, 300);
            });
        });
    });
</script>
@endpush