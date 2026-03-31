@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.SalaryStructures') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-money-bill-wave me-2 text-success"></i>
                            {{ __('HR.SalaryStructures') }}
                        </h3>
                        <div class="card-tools">
                            @if(Auth::guard('admin')->user()->hasPermission('create_salary_structures'))
                                <a href="{{ route('HR.manager.payroll.structures.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> {{ __('HR.AddSalaryStructure') }}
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
                        <form method="GET" action="{{ route('HR.manager.payroll.structures.index') }}" class="mb-4" id="filterForm">
                            <div class="row g-3">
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
                                <div class="col-md-3">
                                    <label class="form-label">{{ __('HR.Frequency') }}</label>
                                    <select name="payment_frequency" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllFrequencies') }}</option>
                                        <option value="monthly" {{ request('payment_frequency') == 'monthly' ? 'selected' : '' }}>{{ __('HR.Monthly') }}</option>
                                        <option value="weekly" {{ request('payment_frequency') == 'weekly' ? 'selected' : '' }}>{{ __('HR.Weekly') }}</option>
                                        <option value="daily" {{ request('payment_frequency') == 'daily' ? 'selected' : '' }}>{{ __('HR.Daily') }}</option>
                                        <option value="hourly" {{ request('payment_frequency') == 'hourly' ? 'selected' : '' }}>{{ __('HR.Hourly') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">{{ __('HR.Status') }}</label>
                                    <select name="is_active" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllStatuses') }}</option>
                                        <option value="active" {{ request('is_active') == 'active' ? 'selected' : '' }}>{{ __('HR.Active') }}</option>
                                        <option value="inactive" {{ request('is_active') == 'inactive' ? 'selected' : '' }}>{{ __('HR.Inactive') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end gap-2">
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-filter me-1"></i> {{ __('HR.Filter') }}
                                    </button>
                                    <a href="{{ route('HR.manager.payroll.structures.index') }}" class="btn btn-outline-secondary" title="{{ __('HR.ResetFilters') }}">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Salary Structures Table -->
                        @if($structures->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="18%">{{ __('HR.Staff') }}</th>
                                            <th width="8%" class="text-center">{{ __('HR.Frequency') }}</th>
                                            <th width="10%" class="text-end">{{ __('HR.BasicSalary') }}</th>
                                            <th width="10%" class="text-end">{{ __('HR.Allowances') }}</th>
                                            <th width="10%" class="text-end">{{ __('HR.Deductions') }}</th>
                                            <th width="12%" class="text-end">{{ __('HR.NetSalary') }}</th>
                                            <th width="8%" class="text-center">{{ __('HR.Status') }}</th>
                                            <th width="12%" class="text-center">{{ __('HR.Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($structures as $index => $structure)
                                            <tr>
                                                <td>{{ $structures->firstItem() + $index }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($structure->staff?->avatar)
                                                            <img src="{{ asset('storage/' . $structure->staff->avatar) }}" class="rounded-circle me-2" width="32" height="32" alt="{{ $structure->staff->first_name }}">
                                                        @else
                                                            <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; font-size: 12px;">
                                                                {{ mb_substr($structure->staff?->first_name ?? '?', 0, 1) }}
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold">
                                                                {{ $structure->staff?->first_name ?? __('HR.Unknown') }} {{ $structure->staff?->last_name ?? '' }}
                                                            </div>
                                                            @if($structure->staff?->employee_number)
                                                                <small class="text-muted">#{{ $structure->staff->employee_number }}</small>
                                                            @endif
                                                            @if($structure->staff?->department)
                                                                <br><small class="text-muted">{{ $structure->staff->department->name_ar ?? $structure->staff->department->name_en }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-{{ $structure->payment_frequency === 'monthly' ? 'primary' : ($structure->payment_frequency === 'weekly' ? 'info' : ($structure->payment_frequency === 'daily' ? 'success' : 'warning')) }}">
                                                        {{ $structure->frequency_label }}
                                                    </span>
                                                    @if($structure->payment_frequency === 'hourly' && $structure->hourly_rate)
                                                        <br><small class="text-muted">{{ number_format($structure->hourly_rate, 2) }}/{{ __('HR.Hour') }}</small>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <span class="fw-bold text-dark">{{ number_format($structure->basic_salary ?? 0, 2) }}</span>
                                                    <br><small class="text-muted">{{ __('HR.EGP') }}</small>
                                                </td>
                                                <td class="text-end">
                                                    @php $totalAllowances = ($structure->housing_allowance ?? 0) + ($structure->transport_allowance ?? 0) + ($structure->other_allowances ?? 0); @endphp
                                                    <span class="text-success">+{{ number_format($totalAllowances, 2) }}</span>
                                                    <br><small class="text-muted">@if($structure->housing_allowance > 0) {{ __('HR.Housing') }}: {{ number_format($structure->housing_allowance, 0) }} @endif</small>
                                                </td>
                                                <td class="text-end">
                                                    @if($structure->fixed_deductions > 0)
                                                        <span class="text-danger">-{{ number_format($structure->fixed_deductions, 2) }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    @php $netSalary = ($structure->basic_salary ?? 0) + $totalAllowances - ($structure->fixed_deductions ?? 0); @endphp
                                                    <span class="badge bg-primary fs-6">{{ number_format($netSalary, 2) }} {{ __('HR.EGP') }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if($structure->is_active)
                                                        <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> {{ __('HR.Active') }}</span>
                                                    @else
                                                        <span class="badge bg-secondary"><i class="fas fa-times-circle me-1"></i> {{ __('HR.Inactive') }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group">
                                                        @if(Auth::guard('admin')->user()->hasPermission('view_salary_structures'))
                                                            <button type="button" class="btn btn-sm btn-info preview-btn" data-bs-toggle="modal" data-bs-target="#previewSalaryModal" data-staff-id="{{ $structure->staff_id }}" data-staff-name="{{ $structure->staff?->first_name }} {{ $structure->staff?->last_name }}" data-frequency="{{ $structure->payment_frequency }}" data-hourly-rate="{{ $structure->hourly_rate ?? 0 }}" title="{{ __('HR.PreviewSalary') }}">
                                                                <i class="fas fa-calculator"></i>
                                                            </button>
                                                        @endif
                                                        @if(Auth::guard('admin')->user()->hasPermission('view_salary_structures'))
                                                            <a href="{{ route('HR.manager.payroll.structures.show', $structure->id) }}" class="btn btn-sm btn-info" title="{{ __('HR.View') }}"><i class="fas fa-eye"></i></a>
                                                        @endif
                                                        @if(Auth::guard('admin')->user()->hasPermission('edit_salary_structures'))
                                                            <a href="{{ route('HR.manager.payroll.structures.edit', $structure->id) }}" class="btn btn-sm btn-warning" title="{{ __('HR.Edit') }}"><i class="fas fa-edit"></i></a>
                                                        @endif
                                                        @if(Auth::guard('admin')->user()->hasPermission('delete_salary_structures'))
                                                            @if($structure->payslips()->exists())
                                                                <button type="button" class="btn btn-sm btn-secondary" title="{{ __('HR.CannotDeleteHasPayslips') }}" disabled><i class="fas fa-lock"></i></button>
                                                            @else
                                                                <form action="{{ route('HR.manager.payroll.structures.destroy', $structure->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete('{{ $structure->staff?->first_name }} {{ $structure->staff?->last_name }}')">
                                                                    @csrf @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-danger" title="{{ __('HR.Delete') }}"><i class="fas fa-trash"></i></button>
                                                                </form>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer bg-white py-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <small class="text-muted">
                                        {{ __('HR.Showing') }} <strong>{{ $structures->firstItem() }}</strong> {{ __('HR.To') }} <strong>{{ $structures->lastItem() }}</strong> {{ __('HR.Of') }} <strong>{{ $structures->total() }}</strong> {{ __('HR.Records') }}
                                    </small>
                                    <div class="mt-2 mt-md-0">{{ $structures->links('pagination::bootstrap-5') }}</div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-money-bill-wave fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('HR.NoSalaryStructuresFound') }}</h5>
                                <p class="text-muted">{{ __('HR.NoSalaryStructuresMessage') }}</p>
                                @if(Auth::guard('admin')->user()->hasPermission('create_salary_structures'))
                                    <a href="{{ route('HR.manager.payroll.structures.create') }}" class="btn btn-primary mt-2"><i class="fas fa-plus me-2"></i> {{ __('HR.AddFirstStructure') }}</a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview Salary Modal -->
<div class="modal fade" id="previewSalaryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-calculator me-2"></i> {{ __('HR.PreviewSalary') }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light border mb-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-circle fa-2x text-primary me-3"></i>
                        <div>
                            <h6 class="mb-0" id="previewStaffName">-</h6>
                            <small class="text-muted" id="previewFrequency">-</small>
                        </div>
                    </div>
                </div>
                <form id="previewForm" class="mb-4">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('HR.StartDate') }} *</label>
                            <input type="date" name="start_date" id="previewStartDate" class="form-control" value="{{ date('Y-m-01') }}" required>
                            <small class="form-text text-muted">{{ __('HR.StartDateHint') }}</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('HR.EndDate') }} *</label>
                            <input type="date" name="end_date" id="previewEndDate" class="form-control" value="{{ date('Y-m-t') }}" required>
                            <small class="form-text text-muted">{{ __('HR.EndDateHint') }}</small>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="button" class="btn btn-primary" id="calculatePreviewBtn"><i class="fas fa-calculator me-1"></i> {{ __('HR.Calculate') }}</button>
                        <button type="button" class="btn btn-outline-secondary" id="resetPreviewBtn"><i class="fas fa-redo me-1"></i> {{ __('HR.Reset') }}</button>
                    </div>
                </form>
                <div id="previewLoading" class="text-center py-4" style="display: none;">
                    <div class="spinner-border text-primary" role="status"><span class="visually-hidden">{{ __('HR.Loading') }}...</span></div>
                    <p class="mt-2 text-muted">{{ __('HR.Calculating') }}...</p>
                </div>
                <div id="previewResult" style="display: none;">
                    <div class="card border-success mb-3">
                        <div class="card-header bg-success text-white"><h6 class="mb-0"><i class="fas fa-check-circle me-2"></i> {{ __('HR.SalaryBreakdown') }}</h6></div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr><td class="text-muted">{{ __('HR.HoursWorked') }}:</td><td class="text-end fw-bold" id="resultHours">0</td></tr>
                                        <tr><td class="text-muted">{{ __('HR.OvertimeHours') }}:</td><td class="text-end fw-bold text-warning" id="resultOvertime">0</td></tr>
                                        <tr><td class="text-muted">{{ __('HR.BasicPay') }}:</td><td class="text-end fw-bold" id="resultBasic">0.00 {{ __('HR.EGP') }}</td></tr>
                                        <tr><td class="text-muted">{{ __('HR.Allowances') }}:</td><td class="text-end fw-bold text-success" id="resultAllowances">+0.00 {{ __('HR.EGP') }}</td></tr>
                                        <tr><td class="text-muted">{{ __('HR.Deductions') }}:</td><td class="text-end fw-bold text-danger" id="resultDeductions">-0.00 {{ __('HR.EGP') }}</td></tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-4 bg-light rounded text-center h-100 d-flex flex-column justify-content-center">
                                        <small class="text-muted mb-2">{{ __('HR.NetSalary') }}</small>
                                        <h2 class="text-success mb-0" id="resultNet">0.00 {{ __('HR.EGP') }}</h2>
                                        <small class="text-muted mt-2" id="resultPeriod"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card border-info mb-3">
                        <div class="card-header bg-info text-white"><h6 class="mb-0"><i class="fas fa-clipboard-list me-2"></i> {{ __('HR.AttendanceSummary') }}</h6></div>
                        <div class="card-body" id="attendanceDetails"></div>
                    </div>
                    <div id="hourlyWarning" class="alert alert-warning mb-0" style="display: none;">
                        <i class="fas fa-exclamation-triangle me-2"></i><strong>{{ __('HR.Note') }}:</strong> {{ __('HR.HourlySalaryNote') }}
                    </div>
                </div>
                <div id="previewError" class="alert alert-danger" style="display: none;">
                    <i class="fas fa-exclamation-circle me-2"></i><span id="errorText"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i> {{ __('HR.Close') }}</button>
                <a href="#" id="generatePayslipBtn" class="btn btn-success" style="display: none;"><i class="fas fa-file-invoice me-1"></i> {{ __('HR.GeneratePayslip') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentStaffId = null;
    let currentFrequency = null;

    const frequencyLabels = {
        'monthly': '{{ __("HR.Monthly") }}',
        'weekly': '{{ __("HR.Weekly") }}',
        'daily': '{{ __("HR.Daily") }}',
        'hourly': '{{ __("HR.Hourly") }}'
    };

    const hourLabels = {
        'hours': '{{ __("HR.Hours") }}',
        'hour': '{{ __("HR.Hour") }}',
        'egp': '{{ __("HR.EGP") }}',
        'frequency': '{{ __("HR.Frequency") }}',
        'daysPresent': '{{ __("HR.DaysPresent") }}',
        'overtimeHours': '{{ __("HR.OvertimeHours") }}',
        'totalHours': '{{ __("HR.TotalHours") }}',
        'date': '{{ __("HR.Date") }}',
        'noAttendance': '{{ __("HR.NoAttendanceRecords") }}'
    };

    const previewModal = document.getElementById('previewSalaryModal');
    const previewStaffName = document.getElementById('previewStaffName');
    const previewFrequency = document.getElementById('previewFrequency');
    const previewLoading = document.getElementById('previewLoading');
    const previewResult = document.getElementById('previewResult');
    const previewError = document.getElementById('previewError');
    const errorText = document.getElementById('errorText');
    const generatePayslipBtn = document.getElementById('generatePayslipBtn');
    const hourlyWarning = document.getElementById('hourlyWarning');
    const attendanceDetails = document.getElementById('attendanceDetails');
    const resultHours = document.getElementById('resultHours');
    const resultOvertime = document.getElementById('resultOvertime');
    const resultBasic = document.getElementById('resultBasic');
    const resultAllowances = document.getElementById('resultAllowances');
    const resultDeductions = document.getElementById('resultDeductions');
    const resultNet = document.getElementById('resultNet');
    const resultPeriod = document.getElementById('resultPeriod');
    const calculatePreviewBtn = document.getElementById('calculatePreviewBtn');
    const resetPreviewBtn = document.getElementById('resetPreviewBtn');
    const previewStartDate = document.getElementById('previewStartDate');
    const previewEndDate = document.getElementById('previewEndDate');

    document.querySelectorAll('.preview-btn').forEach(button => {
        button.addEventListener('click', function() {
            currentStaffId = this.dataset.staffId;
            currentFrequency = this.dataset.frequency;
            const staffName = this.dataset.staffName;
            const hourlyRate = this.dataset.hourlyRate;
            
            if (previewStaffName) previewStaffName.textContent = staffName;
            
            let frequencyText = frequencyLabels[currentFrequency] || currentFrequency;
            if (currentFrequency === 'hourly') {
                frequencyText += ' (' + hourlyRate + ' ' + hourLabels.egp + '/' + hourLabels.hour + ')';
            }
            
            if (previewFrequency) previewFrequency.textContent = hourLabels.frequency + ': ' + frequencyText;
            
            if (hourlyWarning) {
                hourlyWarning.style.display = currentFrequency === 'hourly' ? 'block' : 'none';
            }
            
            resetPreview();
        });
    });

    if (calculatePreviewBtn) {
        calculatePreviewBtn.addEventListener('click', function() {
            if (!currentStaffId) return;
            
            const startDate = previewStartDate?.value;
            const endDate = previewEndDate?.value;
            
            if (!startDate || !endDate) {
                showError('{{ __("HR.PleaseSelectDateRange") }}');
                return;
            }
            
            if (previewLoading) previewLoading.style.display = 'block';
            if (previewResult) previewResult.style.display = 'none';
            if (previewError) previewError.style.display = 'none';
            if (generatePayslipBtn) generatePayslipBtn.style.display = 'none';
            
            const url = `/HRdashboard/api/payroll/preview/${currentStaffId}?start=${startDate}&end=${endDate}`;
            
            // ✅ المسار الصحيح بعد التعديل
            fetch(`/HRdashboard/payroll/preview/${currentStaffId}?start=${startDate}&end=${endDate}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (previewLoading) previewLoading.style.display = 'none';
                
                if (data.error) {
                    showError(data.error);
                    return;
                }
                
                if (resultHours) resultHours.textContent = data.hours_worked + ' ' + hourLabels.hours;
                if (resultOvertime) resultOvertime.textContent = data.overtime_hours + ' ' + hourLabels.hours;
                if (resultBasic) resultBasic.textContent = data.basic_pay + ' ' + hourLabels.egp;
                if (resultAllowances) resultAllowances.textContent = '+' + data.allowances + ' ' + hourLabels.egp;
                if (resultDeductions) resultDeductions.textContent = '-' + data.deductions + ' ' + hourLabels.egp;
                if (resultNet) resultNet.textContent = data.net_salary + ' ' + hourLabels.egp;
                if (resultPeriod) resultPeriod.textContent = startDate + ' {{ __("HR.To") }} ' + endDate;
                
                if (attendanceDetails && data.working_days_details) {
                    let attendanceHtml = '<div class="table-responsive"><table class="table table-sm table-bordered mb-0">';
                    attendanceHtml += '<thead class="table-light"><tr><th>' + hourLabels.date + '</th><th class="text-end">' + hourLabels.hours + '</th></tr></thead><tbody>';
                    
                    if (data.working_days_details.length > 0) {
                        data.working_days_details.forEach(day => {
                            attendanceHtml += '<tr><td>' + day.date + '</td><td class="text-end fw-bold">' + day.hours + ' ' + hourLabels.hours + '</td></tr>';
                        });
                    } else {
                        attendanceHtml += '<tr><td colspan="2" class="text-center text-muted">' + hourLabels.noAttendance + '</td></tr>';
                    }
                    
                    attendanceHtml += '</tbody></table></div>';
                    attendanceDetails.innerHTML = attendanceHtml;
                }
                
                if (previewResult) previewResult.style.display = 'block';
                if (generatePayslipBtn) {
                    generatePayslipBtn.style.display = 'inline-block';
                    generatePayslipBtn.href = `/HRdashboard/payroll/payslips/create?staff_id=${currentStaffId}&start=${startDate}&end=${endDate}`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (previewLoading) previewLoading.style.display = 'none';
                showError('{{ __("HR.ErrorCalculatingSalary") }}: ' + error.message);
            });
        });
    }

    if (resetPreviewBtn) {
        resetPreviewBtn.addEventListener('click', resetPreview);
    }

    function resetPreview() {
        if (previewResult) previewResult.style.display = 'none';
        if (previewError) previewError.style.display = 'none';
        if (generatePayslipBtn) generatePayslipBtn.style.display = 'none';
        if (resultHours) resultHours.textContent = '0 ' + hourLabels.hours;
        if (resultOvertime) resultOvertime.textContent = '0 ' + hourLabels.hours;
        if (resultBasic) resultBasic.textContent = '0.00 ' + hourLabels.egp;
        if (resultAllowances) resultAllowances.textContent = '+0.00 ' + hourLabels.egp;
        if (resultDeductions) resultDeductions.textContent = '-0.00 ' + hourLabels.egp;
        if (resultNet) resultNet.textContent = '0.00 ' + hourLabels.egp;
        if (attendanceDetails) attendanceDetails.innerHTML = '';
    }

    function showError(message) {
        if (previewError) previewError.style.display = 'block';
        if (errorText) errorText.textContent = message;
    }

    window.confirmDelete = function(staffName) {
        return confirm("{{ __('HR.ConfirmDeleteStructure') }}\n\n" + staffName + "\n\n{{ __('HR.AreYouSure') }}");
    };

    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    let filterTimeout;
    document.querySelectorAll('#filterForm select').forEach(function(el) {
        el.addEventListener('change', function() {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(() => {
                const form = document.getElementById('filterForm');
                if (form) form.submit();
            }, 300);
        });
    });
});
</script>
@endpush