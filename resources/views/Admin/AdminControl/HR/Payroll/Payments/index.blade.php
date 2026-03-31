@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.SalaryPayments') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-money-bill-wave me-2 text-success"></i>
                            {{ __('HR.SalaryPayments') }}
                        </h3>
                        <div class="card-tools">
                            @if(Auth::guard('admin')->user()->hasPermission('create_salary_payments'))
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newPaymentModal">
                                    <i class="fas fa-plus"></i> {{ __('HR.NewPayment') }}
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        
                        <!-- Alerts -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Filters Form -->
                        <form method="GET" action="{{ route('HR.manager.payroll.payments.index') }}" class="mb-4" id="filterForm">
                            <div class="row g-3">
                                
                                <!-- Payment Method Filter -->
                                <div class="col-md-4">
                                    <label class="form-label" for="paymentMethodFilter">{{ __('HR.PaymentMethod') }}</label>
                                    <select name="payment_method" id="paymentMethodFilter" class="form-select" onchange="this.form.submit()">
                                        <option value="">{{ __('HR.AllMethods') }}</option>
                                        <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>{{ __('HR.BankTransfer') }}</option>
                                        <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>{{ __('HR.Cash') }}</option>
                                        <option value="cheque" {{ request('payment_method') == 'cheque' ? 'selected' : '' }}>{{ __('HR.Cheque') }}</option>
                                        <option value="wallet" {{ request('payment_method') == 'wallet' ? 'selected' : '' }}>{{ __('HR.Wallet') }}</option>
                                        <option value="other" {{ request('payment_method') == 'other' ? 'selected' : '' }}>{{ __('HR.Other') }}</option>
                                    </select>
                                </div>

                                <!-- Date From Filter -->
                                <div class="col-md-3">
                                    <label class="form-label" for="dateFromFilter">{{ __('HR.DateFrom') }}</label>
                                    <input type="date" name="date_from" id="dateFromFilter" class="form-control" value="{{ request('date_from') }}" onchange="this.form.submit()">
                                </div>

                                <!-- Date To Filter -->
                                <div class="col-md-3">
                                    <label class="form-label" for="dateToFilter">{{ __('HR.DateTo') }}</label>
                                    <input type="date" name="date_to" id="dateToFilter" class="form-control" value="{{ request('date_to') }}" onchange="this.form.submit()">
                                </div>

                                <!-- Reset Button -->
                                <div class="col-md-2 d-flex align-items-end gap-2">
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-filter me-1"></i> {{ __('HR.Filter') }}
                                    </button>
                                    <a href="{{ route('HR.manager.payroll.payments.index') }}" class="btn btn-outline-secondary" title="{{ __('HR.ResetFilters') }}" aria-label="{{ __('HR.ResetFilters') }}">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Payments Table -->
                        @if($payments->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle mb-0" role="table">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%" scope="col">#</th>
                                            <th width="20%" scope="col">{{ __('HR.Employee') }}</th>
                                            <th width="15%" scope="col">{{ __('HR.PayrollCycle') }}</th>
                                            <th width="12%" class="text-center" scope="col">{{ __('HR.PaymentMethod') }}</th>
                                            <th width="12%" class="text-end" scope="col">{{ __('HR.PaidAmount') }}</th>
                                            <th width="12%" scope="col">{{ __('HR.PaymentDate') }}</th>
                                            <th width="12%" scope="col">{{ __('HR.Reference') }}</th>
                                            <th width="12%" class="text-center" scope="col">{{ __('HR.Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($payments as $index => $payment)
                                            <tr>
                                                <td>{{ $payments->firstItem() + $index }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($payment->payslip?->staff?->avatar)
                                                            <img src="{{ asset('storage/' . $payment->payslip->staff->avatar) }}" 
                                                                 class="rounded-circle me-2" 
                                                                 width="32" height="32" 
                                                                 alt="{{ $payment->payslip->staff->first_name }}">
                                                        @else
                                                            <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center text-white" 
                                                                 style="width: 32px; height: 32px; font-size: 12px;">
                                                                {{ mb_substr($payment->payslip?->staff?->first_name ?? '?', 0, 1) }}
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold">
                                                                {{ $payment->payslip?->staff?->first_name }} {{ $payment->payslip?->staff?->last_name }}
                                                            </div>
                                                            @if($payment->payslip?->staff?->employee_number)
                                                                <small class="text-muted">#{{ $payment->payslip->staff->employee_number }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold">{{ $payment->payslip?->cycle?->name ?? '-' }}</div>
                                                    @if($payment->payslip?->cycle)
                                                        <small class="text-muted">
                                                            {{ $payment->payslip->cycle->start_date?->format('d/m/Y') }} - 
                                                            {{ $payment->payslip->cycle->end_date?->format('d/m/Y') }}
                                                        </small>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $methodBadges = [
                                                            'bank_transfer' => ['class' => 'bg-primary', 'icon' => 'fa-building-columns'],
                                                            'cash' => ['class' => 'bg-success', 'icon' => 'fa-money-bill'],
                                                            'cheque' => ['class' => 'bg-info', 'icon' => 'fa-file-invoice'],
                                                            'wallet' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-wallet'],
                                                            'other' => ['class' => 'bg-secondary', 'icon' => 'fa-ellipsis'],
                                                        ];
                                                        $methodInfo = $methodBadges[$payment->payment_method] ?? ['class' => 'bg-secondary', 'icon' => 'fa-circle'];
                                                    @endphp
                                                    <span class="badge {{ $methodInfo['class'] }}">
                                                        <i class="fas {{ $methodInfo['icon'] }} me-1" aria-hidden="true"></i>
                                                        {{ __('HR.' . ucfirst($payment->payment_method)) }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <span class="badge bg-success fs-6">
                                                        {{ number_format($payment->paid_amount, 2) }} {{ __('HR.EGP') }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <small class="d-block fw-bold">
                                                        {{ $payment->payment_date?->format('d/m/Y') }}
                                                    </small>
                                                    @if($payment->payment_date?->isToday())
                                                        <span class="badge bg-warning text-dark">{{ __('HR.Today') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($payment->reference_number)
                                                        <small class="text-monospace">{{ Str::limit($payment->reference_number, 15) }}</small>
                                                    @else
                                                        <span class="text-muted">{{ __('HR.NotSet') }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group" aria-label="{{ __('HR.Actions') }}">
                                                        <!-- View -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('view_salary_payments'))
                                                            <a href="{{ route('HR.manager.payroll.payments.show', $payment->id) }}" 
                                                               class="btn btn-sm btn-info" 
                                                               title="{{ __('HR.View') }}"
                                                               aria-label="{{ __('HR.View') }} - {{ $payment->payslip?->staff?->first_name }}">
                                                                <i class="fas fa-eye" aria-hidden="true"></i>
                                                            </a>
                                                        @endif
                                                        
                                                        <!-- Print Receipt -->
                                                        @if(Auth::guard('admin')->user()->hasPermission('print_payslip'))
                                                            <a href="{{ route('HR.manager.payroll.payslips.print', $payment->payslip_id) }}" 
                                                               class="btn btn-sm btn-secondary" 
                                                               title="{{ __('HR.PrintReceipt') }}"
                                                               target="_blank"
                                                               aria-label="{{ __('HR.PrintReceipt') }}">
                                                                <i class="fas fa-print" aria-hidden="true"></i>
                                                            </a>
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
                                        <strong>{{ $payments->firstItem() }}</strong> 
                                        {{ __('HR.To') }} 
                                        <strong>{{ $payments->lastItem() }}</strong> 
                                        {{ __('HR.Of') }} 
                                        <strong>{{ $payments->total() }}</strong> 
                                        {{ __('HR.Records') }}
                                    </small>
                                    <nav class="mt-2 mt-md-0" aria-label="{{ __('HR.Pagination') }}">
                                        {{ $payments->links('pagination::bootstrap-5') }}
                                    </nav>
                                </div>
                            </div>

                        @else
                            <!-- Empty State -->
                            <div class="text-center py-5">
                                <i class="fas fa-money-bill-transfer fa-4x text-muted mb-3" aria-hidden="true"></i>
                                <h5 class="text-muted">{{ __('HR.NoPaymentsFound') }}</h5>
                                <p class="text-muted">{{ __('HR.NoPaymentsMessage') }}</p>
                                @if(Auth::guard('admin')->user()->hasPermission('create_salary_payments'))
                                    <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#newPaymentModal">
                                        <i class="fas fa-plus me-2" aria-hidden="true"></i> {{ __('HR.RecordFirstPayment') }}
                                    </button>
                                @endif
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Modal: إضافة دفع جديد -->
<div class="modal fade" id="newPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form action="{{ route('HR.manager.payroll.payments.store') }}" method="POST" id="paymentForm">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-money-bill-wave me-2"></i>
                        {{ __('HR.RecordPayment') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    
                    <!-- Payslip Selection -->
                    <div class="mb-4">
                        <label class="form-label" for="payslipSelect">{{ __('HR.SelectPayslip') }} *</label>
                        <select name="payslip_id" id="payslipSelect" class="form-select @error('payslip_id') is-invalid @enderror" required>
                            <option value="">{{ __('HR.SelectPayslipHint') }}</option>
                            @php
                                $approvedPayslips = \App\Models\Payslip::with('staff')
                                    ->where('status', 'approved')
                                    ->whereDoesntHave('payment')
                                    ->orderBy('net_salary', 'desc')
                                    ->get();
                            @endphp
                            @foreach($approvedPayslips as $payslip)
                                <option value="{{ $payslip->id }}" {{ old('payslip_id') == $payslip->id ? 'selected' : '' }}>
                                    {{ $payslip->staff?->first_name }} {{ $payslip->staff?->last_name }} 
                                    - {{ number_format($payslip->net_salary, 2) }} {{ __('HR.EGP') }}
                                    @if($payslip->cycle) ({{ $payslip->cycle->name }}) @endif
                                </option>
                            @endforeach
                        </select>
                        @error('payslip_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">{{ __('HR.SelectPayslipHint') }}</small>
                    </div>

                    <!-- Payment Details -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="paidAmount">{{ __('HR.PaidAmount') }} (EGP) *</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ __('HR.EGP') }}</span>
                                <input type="number" step="0.01" name="paid_amount" id="paidAmount" 
                                       class="form-control @error('paid_amount') is-invalid @enderror"
                                       value="{{ old('paid_amount') }}" required min="0.01" max="999999999.99"
                                       placeholder="0.00">
                            </div>
                            @error('paid_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="paymentMethod">{{ __('HR.PaymentMethod') }} *</label>
                            <select name="payment_method" id="paymentMethod" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="">{{ __('HR.SelectPaymentMethod') }}</option>
                                <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>{{ __('HR.BankTransfer') }}</option>
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>{{ __('HR.Cash') }}</option>
                                <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>{{ __('HR.Cheque') }}</option>
                                <option value="wallet" {{ old('payment_method') == 'wallet' ? 'selected' : '' }}>{{ __('HR.Wallet') }}</option>
                                <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>{{ __('HR.Other') }}</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Bank Details (shown for bank_transfer/cheque) -->
                    <div id="bankDetails" class="mt-3" style="display: none;">
                        <div class="card border-info">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0"><i class="fas fa-building-columns me-2"></i> {{ __('HR.BankDetails') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="bankName">{{ __('HR.BankName') }}</label>
                                        <input type="text" name="bank_name" id="bankName" class="form-control" 
                                               value="{{ old('bank_name') }}" maxlength="255"
                                               placeholder="{{ __('HR.EnterBankName') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="accountNumber">{{ __('HR.AccountNumber') }}</label>
                                        <input type="text" name="account_number" id="accountNumber" class="form-control" 
                                               value="{{ old('account_number') }}" maxlength="255"
                                               placeholder="{{ __('HR.EnterAccountNumber') }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reference & Date -->
                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label" for="referenceNumber">{{ __('HR.ReferenceNumber') }}</label>
                            <input type="text" name="reference_number" id="referenceNumber" class="form-control" 
                                   value="{{ old('reference_number') }}" maxlength="255"
                                   placeholder="{{ __('HR.EnterReferenceNumber') }}">
                            <small class="form-text text-muted">{{ __('HR.ReferenceNumberHint') }}</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="paymentDate">{{ __('HR.PaymentDate') }} *</label>
                            <input type="date" name="payment_date" id="paymentDate" 
                                   class="form-control @error('payment_date') is-invalid @enderror"
                                   value="{{ old('payment_date', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}">
                            @error('payment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">{{ __('HR.PaymentDateHint') }}</small>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="mt-3">
                        <label class="form-label" for="paymentNotes">{{ __('HR.Notes') }}</label>
                        <textarea name="notes" id="paymentNotes" class="form-control" rows="3" maxlength="1000"
                                  placeholder="{{ __('HR.EnterPaymentNotes') }}">{{ old('notes') }}</textarea>
                        <small class="form-text text-muted">
                            {{ __('HR.NotesHint') }}
                            <span class="float-end"><span id="notesCharCount">0</span>/1000</span>
                        </small>
                    </div>

                    <!-- Payslip Preview (hidden by default) -->
                    <div id="payslipPreview" class="mt-4" style="display: none;">
                        <div class="alert alert-light border">
                            <h6 class="mb-2"><i class="fas fa-file-invoice me-2 text-primary"></i> {{ __('HR.PayslipPreview') }}</h6>
                            <div id="payslipPreviewContent"></div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> {{ __('HR.Cancel') }}
                    </button>
                    <button type="submit" class="btn btn-success" id="submitPaymentBtn">
                        <i class="fas fa-save me-1"></i> {{ __('HR.RecordPayment') }}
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
    
    const paymentMethod = document.getElementById('paymentMethod');
    const bankDetails = document.getElementById('bankDetails');
    const payslipSelect = document.getElementById('payslipSelect');
    const payslipPreview = document.getElementById('payslipPreview');
    const payslipPreviewContent = document.getElementById('payslipPreviewContent');
    const paymentNotes = document.getElementById('paymentNotes');
    const notesCharCount = document.getElementById('notesCharCount');
    const submitPaymentBtn = document.getElementById('submitPaymentBtn');
    const paymentForm = document.getElementById('paymentForm');
    const paymentDate = document.getElementById('paymentDate');

    // === إظهار/إخفاء تفاصيل البنك حسب طريقة الدفع ===
    function toggleBankDetails() {
        const method = paymentMethod?.value;
        if (bankDetails) {
            if (method === 'bank_transfer' || method === 'cheque') {
                bankDetails.style.display = 'block';
            } else {
                bankDetails.style.display = 'none';
            }
        }
    }

    if (paymentMethod) {
        paymentMethod.addEventListener('change', toggleBankDetails);
        toggleBankDetails();
    }

    // === معاينة قسيمة الراتب عند الاختيار ===
    if (payslipSelect) {
        payslipSelect.addEventListener('change', function() {
            const payslipId = this.value;
            if (!payslipId) {
                if (payslipPreview) payslipPreview.style.display = 'none';
                return;
            }
            
            // جلب تفاصيل القسيمة عبر AJAX
            fetch(`/HRdashboard/api/payslips/${payslipId}/summary`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (payslipPreview && payslipPreviewContent) {
                    payslipPreviewContent.innerHTML = `
                        <div class="row">
                            <div class="col-6">
                                <strong>${data.employee?.name || '-'}</strong><br>
                                <small class="text-muted">${data.employee?.number || ''}</small>
                            </div>
                            <div class="col-6 text-end">
                                <span class="badge bg-success">${data.financials?.net || 0} {{ __('HR.EGP') }}</span>
                            </div>
                        </div>
                        <hr class="my-2">
                        <small class="text-muted">${data.cycle?.name || ''}</small>
                    `;
                    payslipPreview.style.display = 'block';
                    
                    // تحديث حقل المبلغ المدفوع تلقائياً
                    const paidAmount = document.getElementById('paidAmount');
                    if (paidAmount && !paidAmount.value && data.financials?.net) {
                        paidAmount.value = data.financials.net;
                    }
                }
            })
            .catch(error => {
                console.error('Error fetching payslip:', error);
            });
        });
    }

    // === عداد أحرف الملاحظات ===
    if (paymentNotes && notesCharCount) {
        notesCharCount.textContent = paymentNotes.value.length;
        
        paymentNotes.addEventListener('input', function() {
            const length = this.value.length;
            notesCharCount.textContent = length;
            
            if (length > 900) {
                notesCharCount.classList.add('text-warning');
            } else {
                notesCharCount.classList.remove('text-warning');
            }
            
            if (length >= 1000) {
                this.value = this.value.substring(0, 1000);
                notesCharCount.textContent = 1000;
            }
        });
    }

    // === منع اختيار تاريخ في المستقبل ===
    if (paymentDate) {
        paymentDate.max = new Date().toISOString().split('T')[0];
    }

    // === التحقق قبل الإرسال ===
    if (paymentForm) {
        paymentForm.addEventListener('submit', function(e) {
            const payslipId = payslipSelect?.value;
            const paidAmount = document.getElementById('paidAmount')?.value;
            const paymentMethod = document.getElementById('paymentMethod')?.value;
            
            if (!payslipId) {
                e.preventDefault();
                showToast('{{ __("HR.PleaseSelectPayslip") }}', 'error');
                payslipSelect?.focus();
                return false;
            }
            
            if (!paidAmount || parseFloat(paidAmount) <= 0) {
                e.preventDefault();
                showToast('{{ __("HR.PaidAmountRequired") }}', 'error');
                document.getElementById('paidAmount')?.focus();
                return false;
            }
            
            if (!paymentMethod) {
                e.preventDefault();
                showToast('{{ __("HR.PleaseSelectPaymentMethod") }}', 'error');
                document.getElementById('paymentMethod')?.focus();
                return false;
            }
            
            // حالة التحميل
            if (submitPaymentBtn) {
                submitPaymentBtn.disabled = true;
                submitPaymentBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> {{ __("HR.Processing") }}...';
            }
        });
    }

    // === Toast Notification Helper ===
    function showToast(message, type = 'success') {
        const existingToast = document.getElementById('dynamicToast');
        if (existingToast) existingToast.remove();
        
        const toastContainer = document.createElement('div');
        toastContainer.id = 'dynamicToast';
        toastContainer.className = `toast align-items-center text-white bg-${type === 'error' ? 'danger' : 'success'} border-0 position-fixed top-0 end-0 m-3`;
        toastContainer.setAttribute('role', 'alert');
        toastContainer.style.zIndex = '9999';
        
        toastContainer.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        document.body.appendChild(toastContainer);
        const bsToast = new bootstrap.Toast(toastContainer, { delay: 4000 });
        bsToast.show();
        
        toastContainer.addEventListener('hidden.bs.toast', function() {
            this.remove();
        });
    }

    // === إخفاء التنبيهات تلقائياً ===
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    // === Debounce للفلتر ===
    let filterTimeout;
    document.querySelectorAll('#filterForm select, #filterForm input[type="date"]').forEach(function(el) {
        el.addEventListener('change', function() {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(() => {
                const form = document.getElementById('filterForm');
                if (form) form.submit();
            }, 300);
        });
    });

    // === اختصارات لوحة المفاتيح ===
    document.addEventListener('keydown', function(e) {
        // N لفتح مودال الدفع الجديد
        if (e.key.toLowerCase() === 'n' && !e.ctrlKey && !e.metaKey && !e.altKey) {
            const activeElement = document.activeElement;
            const isInput = activeElement.tagName === 'INPUT' || 
                           activeElement.tagName === 'TEXTAREA' || 
                           activeElement.tagName === 'SELECT';
            
            if (!isInput) {
                e.preventDefault();
                const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('newPaymentModal'));
                modal.show();
            }
        }
    });
});
</script>
@endpush