@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.LeaveRequests') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-calendar-check me-1"></i> {{ __('hr.LeaveRequests') }}
                    </h4>
                    @if(auth()->guard('admin')->user()?->hasPermission('submit_leave_request'))
                        <a href="{{ route('HR.manager.leave-request.create', ['locale' => app()->getLocale()]) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> {{ __('hr.NewRequest') }}
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ __($error) }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- شريط التصفية -->
                    <form method="GET" class="mb-4">
                        <div class="row g-3">
                            <!-- فلتر الحالة -->
                            <div class="col-md-3">
                                <label class="form-label">{{ __('hr.Status') }}</label>
                                <select name="status" class="form-select">
                                    <option value="all" {{ request('status', 'all') == 'all' ? 'selected' : '' }}>{{ __('hr.AllStatuses') }}</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('hr.Pending') }}</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('hr.Approved') }}</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('hr.Rejected') }}</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('hr.Cancelled') }}</option>
                                </select>
                            </div>
                            
                            <!-- فلتر مرحلة سير العمل (يظهر فقط لـ HR ومديري الأقسام) -->
                            @if(auth()->guard('admin')->user()?->hasPermission('review_leave_request') || auth()->guard('admin')->user()?->hasPermission('approve_leave_request'))
                            <div class="col-md-3">
                                <label class="form-label">{{ __('hr.WorkflowStage') }}</label>
                                <select name="workflow_status" class="form-select">
                                    <option value="all" {{ request('workflow_status', 'all') == 'all' ? 'selected' : '' }}>{{ __('hr.AllStages') }}</option>
                                    <option value="pending_department" {{ request('workflow_status') == 'pending_department' ? 'selected' : '' }}>{{ __('hr.PendingDepartmentReview') }}</option>
                                    <option value="pending_hr" {{ request('workflow_status') == 'pending_hr' ? 'selected' : '' }}>{{ __('hr.PendingHRReview') }}</option>
                                    <option value="approved" {{ request('workflow_status') == 'approved' ? 'selected' : '' }}>{{ __('hr.FullyApproved') }}</option>
                                </select>
                            </div>
                            @endif
                            
                            <!-- فلتر الموظف (يظهر فقط لـ HR ومديري الأقسام) -->
                            @if(auth()->guard('admin')->user()?->hasPermission('review_leave_request') || auth()->guard('admin')->user()?->hasPermission('approve_leave_request'))
                            <div class="col-md-3">
                                <label class="form-label">{{ __('hr.Staff') }}</label>
                                <select name="staff_id" class="form-select">
                                    <option value="">{{ __('hr.AllStaff') }}</option>
                                    @foreach($staffMembers as $staff)
                                        <option value="{{ $staff->id }}" {{ request('staff_id') == $staff->id ? 'selected' : '' }}>
                                            {{ $staff->first_name . ' ' . $staff->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            
                            <!-- فلتر نوع الإجازة -->
                            <div class="col-md-3">
                                <label class="form-label">{{ __('hr.LeaveType') }}</label>
                                <select name="leave_type_id" class="form-select">
                                    <option value="">{{ __('hr.AllTypes') }}</option>
                                    @foreach($leaveTypes as $type)
                                        <option value="{{ $type->id }}" {{ request('leave_type_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-filter me-1"></i> {{ __('hr.Filter') }}
                                </button>
                                <a href="{{ route('HR.manager.leave-request.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-undo me-1"></i> {{ __('hr.Reset') }}
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- جدول الطلبات -->
                    @if($requests->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('hr.Employee') }}</th>
                                        <th>{{ __('hr.LeaveType') }}</th>
                                        <th>{{ __('hr.Period') }}</th>
                                        <th>{{ __('hr.TotalDays') }}</th>
                                        <th>{{ __('hr.Status') }}</th>
                                        <th>{{ __('hr.WorkflowStage') }}</th>
                                        <th>{{ __('hr.Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($requests as $request)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($request->staff->avatar)
                                                        <img src="{{ asset('storage/' . $request->staff->avatar) }}" 
                                                             alt="{{ $request->staff->full_name }}" 
                                                             class="rounded-circle me-2" 
                                                             style="width: 32px; height: 32px; object-fit: cover;">
                                                    @endif
                                                    <span>{{ $request->staff->full_name }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $request->leaveType->name_ar }}</td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $request->start_date->format('Y-m-d') }}<br>
                                                    → {{ $request->end_date->format('Y-m-d') }}
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">{{ $request->total_days }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $badgeClass = match($request->status) {
                                                        'approved' => 'bg-success',
                                                        'rejected' => 'bg-danger',
                                                        'cancelled' => 'bg-secondary',
                                                        default => 'bg-warning text-dark'
                                                    };
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">{{ $request->status_label }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $workflowBadge = match($request->workflow_status) {
                                                        'pending_department' => ['class' => 'bg-info', 'text' => $request->workflow_status_label],
                                                        'pending_hr' => ['class' => 'bg-purple', 'text' => $request->workflow_status_label],
                                                        'approved' => ['class' => 'bg-success', 'text' => $request->workflow_status_label],
                                                        'rejected' => ['class' => 'bg-danger', 'text' => $request->workflow_status_label],
                                                        default => ['class' => 'bg-secondary', 'text' => $request->workflow_status_label]
                                                    };
                                                @endphp
                                                <span class="badge {{ $workflowBadge['class'] }}">
                                                    {{ $workflowBadge['text'] }}
                                                </span>
                                            </td>
                                            <td>
                                                {{-- ✅ زر التعديل --}}
                                                @if(auth()->guard('admin')->user()?->hasPermission('edit_leave_request') && $request->status === 'pending')
                                                    <a href="{{ route('HR.manager.leave-request.edit', ['leaveRequest' => $request, 'locale' => app()->getLocale()]) }}" 
                                                       class="btn btn-sm btn-warning" 
                                                       title="{{ __('hr.Edit') }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                                
                                                {{-- ✅ زر الطباعة --}}
                                                @if(auth()->guard('admin')->user()?->hasPermission('view_leave_request'))
                                                    <a href="{{ route('HR.manager.leave-request.print', ['leaveRequest' => $request, 'locale' => app()->getLocale()]) }}" 
                                                       target="_blank" 
                                                       class="btn btn-sm btn-info" 
                                                       title="{{ __('hr.PrintRequest') }}">
                                                        <i class="fas fa-print"></i>
                                                    </a>
                                                @endif

                                                {{-- ✅ أزرار مراجعة القسم (لمديري الأقسام) --}}
                                                @if($request->workflow_status === 'pending_department' && auth()->guard('admin')->user()?->hasPermission('review_leave_request') && $request->staff->department?->head_id === auth()->guard('admin')->user()->uuid)
                                                    <form action="{{ route('HR.manager.leave-request.review-department', ['leaveRequest' => $request, 'locale' => app()->getLocale()]) }}" 
                                                          method="POST" 
                                                          class="d-inline"
                                                          id="review-form-{{ $request->id }}">
                                                        @csrf
                                                        <input type="hidden" name="action" value="forward_to_hr" id="action-{{ $request->id }}">
                                                        <input type="hidden" name="department_notes" value="" id="notes-{{ $request->id }}">
                                                        
                                                        <div class="btn-group">
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-success" 
                                                                    onclick="submitReview('{{ $request->id }}', 'forward_to_hr')"
                                                                    title="{{ __('hr.ForwardToHR') }}">
                                                                <i class="fas fa-arrow-right"></i> {{ __('hr.Forward') }}
                                                            </button>
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-danger" 
                                                                    onclick="submitReview('{{ $request->id }}', 'reject')"
                                                                    title="{{ __('hr.Reject') }}">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </div>
                                                    </form>
                                                @endif
                                                
                                                {{-- ✅ أزرار الموافقة النهائية (للموارد البشرية) --}}
                                                @if($request->workflow_status === 'pending_hr' && auth()->guard('admin')->user()?->hasPermission('approve_leave_request'))
                                                    <button type="button" 
                                                            class="btn btn-sm btn-success approve-btn" 
                                                            data-id="{{ $request->id }}"
                                                            data-staff-id="{{ $request->staff_id }}"
                                                            data-staff-name="{{ $request->staff->full_name }}"
                                                            data-leave-type="{{ $request->leaveType->name_ar }}"
                                                            data-start-date="{{ $request->start_date->format('Y-m-d') }}"
                                                            data-end-date="{{ $request->end_date->format('Y-m-d') }}"
                                                            data-total-days="{{ $request->total_days }}"
                                                            data-is-paid="{{ (int)($request->leaveType->is_paid ?? 1) }}"
                                                            data-daily-salary="{{ $request->staff->salaryStructure?->basic_salary ?? $request->staff->salary_amount ?? 0 }}"
                                                            data-workflow-status="{{ $request->workflow_status }}"
                                                            title="{{ __('hr.ApproveFinal') }}">
                                                        <i class="fas fa-check"></i> {{ __('hr.Approve') }}
                                                    </button>
                                                @endif
                                                
                                                {{-- ✅ زر الرفض العام (لمن يملك الصلاحية) --}}
                                                @if(auth()->guard('admin')->user()?->hasPermission('reject_leave_request') && ($request->workflow_status === 'pending_department' || $request->workflow_status === 'pending_hr'))
                                                    <button type="button" 
                                                            class="btn btn-sm btn-danger reject-btn" 
                                                            data-id="{{ $request->id }}" 
                                                            title="{{ __('hr.Reject') }}">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $requests->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">{{ __('hr.NoLeaveRequestsFound') }}</h5>
                            <p class="text-muted small">{{ __('hr.TryChangingFilters') }}</p>
                            @if(auth()->guard('admin')->user()?->hasPermission('submit_leave_request'))
                                <a href="{{ route('HR.manager.leave-request.create') }}" class="btn btn-primary btn-sm mt-2">
                                    <i class="fas fa-plus me-1"></i> {{ __('hr.CreateNewRequest') }}
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✅ مودال إدخال تفاصيل الخصم المالي (لإجازات غير مدفوعة فقط) --}}
<div class="modal fade" id="deductionModal" tabindex="-1" aria-labelledby="deductionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="deductionForm" method="POST">
                @csrf
                @method('PUT')
                
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="deductionModalLabel">
                        <i class="fas fa-coins me-2"></i> {{ __('hr.DeductionDetails') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    {{-- معلومات الطلب (للعرض فقط) --}}
                    <div class="alert alert-info mb-3">
                        <strong>{{ __('hr.LeaveRequestInfo') }}:</strong><br>
                        <span id="modalStaffName" class="fw-bold"></span><br>
                        <span id="modalLeaveType"></span><br>
                        <span id="modalLeavePeriod"></span><br>
                        <span id="modalTotalDaysDisplay"></span>
                    </div>

                    {{-- تفاصيل الخصم (قابلة للتعديل) --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('hr.DeductionTitle') }} *</label>
                            <input type="text" name="title" id="deductionTitle" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('hr.DeductionType') }} *</label>
                            <select name="type" id="deductionType" class="form-select" required>
                                <option value="other">{{ __('hr.Other') }}</option>
                                <option value="loan">{{ __('hr.Loan') }}</option>
                                <option value="absence">{{ __('hr.Absence') }}</option>
                                <option value="late_arrival">{{ __('hr.LateArrival') }}</option>
                                <option value="penalty">{{ __('hr.Penalty') }}</option>
                                <option value="advance">{{ __('hr.Advance') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('hr.DailyRate') }} *</label>
                            <input type="number" name="daily_rate" id="dailyRate" 
                                   class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('hr.TotalDays') }} *</label>
                            <input type="number" name="total_days" id="modalTotalDaysInput" 
                                   class="form-control" min="1" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('hr.TotalAmount') }} *</label>
                            <input type="number" name="total_amount" id="totalAmount" 
                                   class="form-control fw-bold text-danger bg-light" step="0.01" readonly>
                        </div>
                    </div>

                    {{-- خيارات الأقساط --}}
                    <div class="card mb-3">
                        <div class="card-header py-2">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" id="isInstallment" name="is_installment" value="1">
                                <label class="form-check-label" for="isInstallment">
                                    {{ __('hr.DeductInInstallments') }}
                                </label>
                            </div>
                        </div>
                        <div class="card-body py-3" id="installmentOptions" style="display: none;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small">{{ __('hr.InstallmentsCount') }}</label>
                                    <input type="number" name="installments_count" id="installmentsCount" 
                                           class="form-control form-control-sm" min="1" value="1">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small">{{ __('hr.InstallmentValue') }}</label>
                                    <input type="number" name="installment_value" id="installmentValue" 
                                           class="form-control form-control-sm" step="0.01" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small">{{ __('hr.StartDate') }}</label>
                                    <input type="date" name="start_date" id="deductionStartDate" 
                                           class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small">{{ __('hr.EndDate') }}</label>
                                    <input type="date" name="end_date" id="deductionEndDate" 
                                           class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- السبب --}}
                    <div class="mb-3">
                        <label class="form-label">{{ __('hr.Reason') }}</label>
                        <textarea name="reason" id="deductionReason" class="form-control" rows="2" placeholder="{{ __('hr.OptionalReason') }}"></textarea>
                    </div>

                    {{-- حقول مخفية --}}
                    <input type="hidden" name="staff_id" id="modalStaffId">
                    <input type="hidden" name="leave_request_id" id="modalLeaveRequestId">
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> {{ __('hr.Cancel') }}
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i> {{ __('hr.ApproveAndDeduct') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .badge-purple {
        background-color: #6f42c1 !important;
        color: white !important;
    }
    .table td {
        vertical-align: middle;
    }
    .btn-group .btn {
        margin: 0 2px;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    // 🔹 متغيرات المودال والعناصر
    const deductionModalEl = document.getElementById('deductionModal');
    const deductionModal = deductionModalEl ? new bootstrap.Modal(deductionModalEl) : null;
    const deductionForm = document.getElementById('deductionForm');
    const isInstallmentCheckbox = document.getElementById('isInstallment');
    const installmentOptions = document.getElementById('installmentOptions');
    
    // 🔹 دالة حساب مبلغ الخصم الإجمالي
    function calculateDeductionAmount() {
        const dailyRate = parseFloat(document.getElementById('dailyRate')?.value) || 0;
        const totalDays = parseInt(document.getElementById('modalTotalDaysInput')?.value) || 0;
        const total = dailyRate * totalDays;
        
        if (document.getElementById('totalAmount')) {
            document.getElementById('totalAmount').value = total.toFixed(2);
        }
        
        if (isInstallmentCheckbox?.checked) {
            calculateInstallmentValue(total);
        }
    }
    
    // 🔹 دالة حساب قيمة القسط الواحد
    function calculateInstallmentValue(total) {
        const installmentsCount = parseInt(document.getElementById('installmentsCount')?.value) || 1;
        const installmentValue = total / installmentsCount;
        if (document.getElementById('installmentValue')) {
            document.getElementById('installmentValue').value = installmentValue.toFixed(2);
        }
    }
    
    // 🔹 إظهار/إخفاء خيارات الأقساط
    if (isInstallmentCheckbox) {
        isInstallmentCheckbox.addEventListener('change', function() {
            if (installmentOptions) {
                installmentOptions.style.display = this.checked ? '' : 'none';
            }
            if (this.checked) {
                calculateDeductionAmount();
            }
        });
    }
    
    // 🔹 إعادة الحساب عند تغيير أي حقل رقمي
    ['dailyRate', 'modalTotalDaysInput', 'installmentsCount'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', function() {
                if (id === 'installmentsCount' && isInstallmentCheckbox?.checked) {
                    const total = parseFloat(document.getElementById('totalAmount')?.value) || 0;
                    calculateInstallmentValue(total);
                } else {
                    calculateDeductionAmount();
                }
            });
        }
    });
    
    // 🔹 معالجة إرسال فورم الخصم
    if (deductionForm) {
        deductionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(deductionForm);
            const actionUrl = deductionForm.action;
            
            fetch(actionUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? ''
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (deductionModal) deductionModal.hide();
                    alert(data.success);
                    window.location.reload();
                } else {
                    alert(data.error || '{{ __("hr.ErrorOccurred") }}');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('{{ __("hr.ConnectionError") }}');
            });
        });
    }
    
    // 🔹 دالة فتح المودال وتعبئة البيانات
    function openDeductionModal(requestData) {
        const displayFields = {
            'modalStaffName': requestData.staff_name || '',
            'modalLeaveType': requestData.leave_type || '',
            'modalLeavePeriod': requestData.start_date && requestData.end_date ? 
                `${requestData.start_date} → ${requestData.end_date}` : '',
            'modalTotalDaysDisplay': requestData.total_days ? 
                `${requestData.total_days} {{ __("hr.Days") }}` : '',
        };
        Object.keys(displayFields).forEach(id => {
            const el = document.getElementById(id);
            if (el) el.textContent = displayFields[id];
        });
        
        const inputFields = {
            'modalStaffId': requestData.staff_id || '',
            'modalLeaveRequestId': requestData.id || '',
            'modalTotalDaysInput': requestData.total_days || 0,
            'dailyRate': requestData.daily_salary || 0,
            'deductionStartDate': requestData.start_date || '',
            'deductionEndDate': requestData.end_date || '',
        };
        Object.keys(inputFields).forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = inputFields[id];
        });
        
        const deductionTitle = document.getElementById('deductionTitle');
        if (deductionTitle && requestData.leave_type && requestData.total_days) {
            deductionTitle.value = `{{ __("hr.DeductionForLeave") }}: ${requestData.leave_type} - ${requestData.total_days} {{ __("hr.Days") }}`;
        }
        
        const deductionReason = document.getElementById('deductionReason');
        if (deductionReason && requestData.leave_type && requestData.total_days) {
            deductionReason.value = `خصم مقابل إجازة ${requestData.leave_type} لمدة ${requestData.total_days} يوم`;
        }
        
        calculateDeductionAmount();
        
        if (deductionModal) {
            deductionModal.show();
        }
    }
    
    // 🔹 دالة إرسال طلبات الموافقة العادية
    function sendApproveRequest(url) {
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ 
                _token: document.querySelector('meta[name="csrf-token"]')?.content ?? '' 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.success);
                window.location.reload();
            } else {
                alert(data.error || '{{ __("hr.ErrorOccurred") }}');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('{{ __("hr.ConnectionError") }}');
        });
    }
    
    // 🔹 الموافقة على الطلب
    document.querySelectorAll('.approve-btn').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            
            const requestId = this.getAttribute('data-id');
            const isPaid = parseInt(this.getAttribute('data-is-paid')) || 1;
            
            if (isPaid === 0) {
                if (!confirm('{{ __("hr.UnpaidLeaveConfirm") }}')) return;
                
                const requestData = {
                    id: requestId,
                    staff_id: this.getAttribute('data-staff-id'),
                    staff_name: this.getAttribute('data-staff-name'),
                    leave_type: this.getAttribute('data-leave-type'),
                    start_date: this.getAttribute('data-start-date'),
                    end_date: this.getAttribute('data-end-date'),
                    total_days: parseInt(this.getAttribute('data-total-days')),
                    daily_salary: parseFloat(this.getAttribute('data-daily-salary')) || 0,
                    is_paid: 0
                };
                
                if (deductionForm) {
                    deductionForm.action = `{{ route('HR.manager.leave-request.approve-with-deduction', ['leave_request' => ':id', 'locale' => app()->getLocale()]) }}`.replace(':id', requestId);
                }
                
                openDeductionModal(requestData);
            } else {
                if (!confirm('{{ __("hr.ConfirmApprove") }}')) return;
                
                const url = `{{ route('HR.manager.leave-request.approve', ['leave_request' => ':id', 'locale' => app()->getLocale()]) }}`.replace(':id', requestId);
                sendApproveRequest(url);
            }
        });
    });
    
    // 🔹 رفض الطلب
    document.querySelectorAll('.reject-btn').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            
            if (!confirm('{{ __("hr.ConfirmReject") }}')) return;
            
            const id = this.getAttribute('data-id');
            const url = "{{ route('HR.manager.leave-request.reject', ['leave_request' => ':id', 'locale' => app()->getLocale()]) }}".replace(':id', id);
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ 
                    _token: document.querySelector('meta[name="csrf-token"]')?.content ?? '' 
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.success);
                    window.location.reload();
                } else {
                    alert(data.error || '{{ __("hr.ErrorOccurred") }}');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('{{ __("hr.ConnectionError") }}');
            });
        });
    });
});

// 🔹 دالة إرسال مراجعة القسم
function submitReview(requestId, action) {
    if (action === 'reject' && !confirm('{{ __("hr.ConfirmReject") }}')) {
        return;
    }
    
    const form = document.getElementById('review-form-' + requestId);
    if (!form) return;
    
    document.getElementById('action-' + requestId).value = action;
    form.submit();
}
</script>
@endpush