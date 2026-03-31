@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('accounting.payroll') }}">كشوف الرواتب</a></li>
    <li class="breadcrumb-item active">السلف والقروض الداخلية</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Alert Banner (if overdue loans exist) -->
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
                <div>
                    <strong>⚠️ سلف متأخرة!</strong><br>
                    <small class="opacity-75">
                        يوجد 1 سلف متأخرة — أقصى تأخير: 12 يوم
                    </small>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>

    <!-- 📊 Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">20000</h5>
                    <small class="text-muted">إجمالي السلف</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">10</h5>
                    <small>قيد السداد</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">5</h5>
                    <small>مسددة بالكامل</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">20</h5>
                    <small>متأخرة</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-hand-holding-usd me-1"></i> إنشاء سلفة جديدة
                    </h5>
                    <small><i class="fas fa-info-circle me-1"></i> الحد الأقصى: 50% من الراتب الشهري</small>
                </div>
                <div class="card-body">
                    <form id="newLoanForm">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">اسم الموظف <span class="text-danger">*</span></label>
                                <select class="form-select" id="employeeSelect" required>
                                    <option value="">اختر موظفًا</option>
                                    <option value="1">نورا عبد الرحمن (مبيعات)</option>
                                    <option value="2">عمر حسن (مبيعات)</option>
                                    <option value="3">ليلى محمود (خدمة عملاء)</option>
                                    <option value="4">أحمد حسن (محاسب)</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">المبلغ (EGP) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="loanAmount" placeholder="مثل: 2000" min="500" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">عدد الأشهر</label>
                                <select class="form-select" id="installments">
                                    <option value="1">1 شهر</option>
                                    <option value="2" selected>2 شهر</option>
                                    <option value="3">3 أشهر</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-plus me-1"></i> إنشاء
                                </button>
                            </div>
                        </div>
                        <div class="mt-3 alert alert-light p-2 small">
                            <i class="fas fa-calculator me-1"></i>
                            <span id="calculation">سيتم خصم <strong>EGP 1,000</strong> شهريًا لمدة 2 شهر من الراتب.</span>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-file-contract me-1"></i> شروط السلف
                </div>
                <div class="card-body small">
                    <ul class="mb-0">
                        <li>الحد الأقصى: 50% من الراتب الشهري</li>
                        <li>الحد الأدنى: EGP 500</li>
                        <li>السداد: خصم تلقائي من الراتب</li>
                        <li>التأخير >7 أيام: غرامة 2% شهريًا</li>
                        <li>يجب ألا توجد سلفة متأخرة لطلب جديد</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔍 Filter Bar -->
    <div class="row mb-3">
        <div class="col-md-3">
            <select class="form-select" id="statusFilter">
                <option value="all">جميع الحالات</option>
                <option value="pending">قيد الاعتماد</option>
                <option value="active" selected>قيد السداد</option>
                <option value="paid">مسددة</option>
                <option value="overdue">متأخرة</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="employeeFilter">
                <option value="all">جميع الموظفين</option>
                <option value="sales">فريق المبيعات</option>
                <option value="cs">خدمة العملاء</option>
                <option value="accounting">المحاسبة</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-primary w-100" id="applyFilter">
                <i class="fas fa-filter me-1"></i> تطبيق
            </button>
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-secondary w-100" id="refreshBtn">
                <i class="fas fa-sync-alt me-1"></i> تحديث
            </button>
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-success w-100" id="exportBtn">
                <i class="fas fa-file-excel me-1"></i> تصدير
            </button>
        </div>
    </div>

    <!-- 📋 Loans Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-1"></i> قائمة السلف
            </h5>
            <span class="badge bg-light text-dark">20000 طلب</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="loansTable">
                    <thead>
                        <tr>
                            <th>الموظف</th>
                            <th>المبلغ</th>
                            <th>الدفعات</th>
                            <th>المستحق</th>
                            <th>الحالة</th>
                            <th>آخر خصم</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Active Loan -->
                        <tr class="table-warning" data-status="active" data-employee="sales">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/1.jpg" alt="نورا" class="avatar-img rounded-circle">
                                    </div>
                                    <div>
                                        <strong>نورا عبد الرحمن</strong><br>
                                        <small class="text-muted">مبيعات</small>
                                    </div>
                                </div>
                            </td>
                            <td><strong>EGP 2,000</strong></td>
                            <td>2 / 2</td>
                            <td>EGP 1,000</td>
                            <td><span class="badge bg-warning text-dark">قيد السداد</span></td>
                            <td>1 يناير 2026</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary view-details" data-id="1">
                                    <i class="fas fa-eye me-1"></i> تفاصيل
                                </button>
                            </td>
                        </tr>

                        <!-- Overdue Loan -->
                        <tr class="table-danger" data-status="overdue" data-employee="cs">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/3.jpg" alt="ليلى" class="avatar-img rounded-circle">
                                    </div>
                                    <div>
                                        <strong>ليلى محمود</strong><br>
                                        <small class="text-muted">خدمة عملاء</small>
                                    </div>
                                </div>
                            </td>
                            <td><strong>EGP 1,500</strong></td>
                            <td>1 / 3</td>
                            <td>EGP 1,000</td>
                            <td>
                                <span class="badge bg-danger">متأخرة (4 أيام)</span>
                                <br>
                                <small class="text-danger">غرامة: EGP 30</small>
                            </td>
                            <td>15 ديسمبر 2025</td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-danger record-payment" data-id="2">
                                        <i class="fas fa-coins me-1"></i> خصم الآن
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger dropdown-toggle dropdown-toggle-split"
                                            data-bs-toggle="dropdown">
                                        <span class="visually-hidden">خيارات</span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item send-reminder" href="#" data-id="2">
                                            <i class="fas fa-bell me-1"></i> تذكير
                                        </a></li>
                                        <li><a class="dropdown-item freeze-loan" href="#" data-id="2">
                                            <i class="fas fa-pause-circle me-1"></i> تجميد مؤقت
                                        </a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>

                        <!-- Paid Loan -->
                        <tr class="table-success" data-status="paid" data-employee="accounting">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/4.jpg" alt="أحمد" class="avatar-img rounded-circle">
                                    </div>
                                    <div>
                                        <strong>أحمد حسن</strong><br>
                                        <small class="text-muted">محاسب</small>
                                    </div>
                                </div>
                            </td>
                            <td><strong>EGP 1,000</strong></td>
                            <td>2 / 2</td>
                            <td>—</td>
                            <td><span class="badge bg-success">مسددة</span></td>
                            <td>1 ديسمبر 2025</td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    <i class="fas fa-check me-1"></i> مكتمل
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 📉 Overdue Loans Radar -->
    @if(20 > 0)
    <div class="card mt-4">
        <div class="card-header bg-danger text-white">
            <i class="fas fa-radiation me-1"></i> تنبيه: سلف متأخرة
        </div>
        <div class="card-body">
            <div class="alert alert-light mb-0">
                <h6><i class="fas fa-clock me-1"></i> عاجل: ليلى محمود — تأخر 4 أيام</h6>
                <p>السلفة رقم #LOAN-2025-002 — سيتم تطبيق غرامة تلقائية في 3 يناير.</p>
                <button class="btn btn-sm btn-danger" id="processOverdueNow">
                    <i class="fas fa-bolt me-1"></i> معالجة فورية
                </button>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Modal: Loan Details -->
<div class="modal fade" id="loanDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice-dollar me-1"></i> تفاصيل السلفة: 
                    <span id="modalEmployeeName">نورا عبد الرحمن</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Employee Info -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <img src="/dist/img/1.jpg" alt="نورا" class="avatar-img rounded-circle mb-2" width="80">
                                <h5>نورا عبد الرحمن</h5>
                                <p class="text-muted">موظف مبيعات</p>
                                <div class="alert alert-light p-2 small">
                                    <i class="fas fa-sack-dollar me-1"></i> الراتب: EGP 4,000
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Loan Details -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-hand-holding-usd me-1"></i> تفاصيل السلفة
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <tr><td><strong>رقم السلفة</strong></td><td>#LOAN-2025-001</td></tr>
                                    <tr><td><strong>التاريخ</strong></td><td>15 ديسمبر 2025</td></tr>
                                    <tr><td><strong>المبلغ الأصلي</strong></td><td>EGP 2,000</td></tr>
                                    <tr><td><strong>عدد الأشهر</strong></td><td>2</td></tr>
                                    <tr><td><strong>القيمة الشهرية</strong></td><td>EGP 1,000</td></tr>
                                    <tr><td><strong>حالة الاعتماد</strong></td><td>
                                        <span class="badge bg-success">مُعتمدة</span>
                                        <br>
                                        <small class="text-muted">بواسطة: محمد سيد (مدير حسابات)</small>
                                    </td></tr>
                                </table>

                                <h6 class="mt-3">خطة السداد</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>الدفعة</th>
                                                <th>المستحق</th>
                                                <th>التاريخ</th>
                                                <th>الحالة</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="table-success">
                                                <td>1 / 2</td>
                                                <td>EGP 1,000</td>
                                                <td>1 يناير 2026</td>
                                                <td><span class="badge bg-success">مسددة</span></td>
                                            </tr>
                                            <tr>
                                                <td>2 / 2</td>
                                                <td>EGP 1,000</td>
                                                <td>1 فبراير 2026</td>
                                                <td><span class="badge bg-warning text-dark">مستحقة</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- ✅ Important: Who approved & when -->
                                <div class="alert alert-light border p-2 mt-3">
                                    <i class="fas fa-user-check me-1"></i>
                                    <strong>المُعتمد:</strong> محمد سيد (مدير حسابات) — 15 ديسمبر 2025، 2:30 م
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" id="printReceiptBtn">
                    <i class="fas fa-print me-1"></i> طباعة الإقرار
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Record Payment (for overdue) -->
<div class="modal fade" id="recordPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-coins me-1"></i> خصم سلفة متأخرة: 
                    <span id="paymentEmployee">ليلى محمود</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    هذه السلفة متأخرة — سيتم تطبيق غرامة 2% (EGP 30).
                </div>
                <div class="mb-3">
                    <label class="form-label">المبلغ المستحق</label>
                    <div class="input-group">
                        <span class="input-group-text">EGP</span>
                        <input type="text" class="form-control" value="1,000" disabled>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">الغرامة</label>
                    <div class="input-group">
                        <span class="input-group-text">EGP</span>
                        <input type="text" class="form-control" value="30" disabled>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">الإجمالي المُخصوم</label>
                    <div class="input-group">
                        <span class="input-group-text">EGP</span>
                        <input type="text" class="form-control" value="1,030" readonly>
                    </div>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="notifyEmployee" checked>
                    <label class="form-check-label" for="notifyEmployee">
                        إرسال إشعار للموظف
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" id="confirmPaymentBtn">
                    <i class="fas fa-check me-1"></i> تأكيد الخصم
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Toast Container -->
<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

<style>
[dir="rtl"] .breadcrumb-item::before {
    float: right;
    padding-right: 0.5rem;
    padding-left: 0;
}
</style>
@endsection

@push('scripts')
<script>
// Simulated data
const loanData = {
    1: {
        employee: "نورا عبد الرحمن",
        amount: 2000,
        installments: 2,
        paid: 1,
        due: 1000,
        lastPayment: "1 يناير 2026",
        status: "active"
    },
    2: {
        employee: "ليلى محمود",
        amount: 1500,
        installments: 3,
        paid: 1,
        due: 1000,
        lastPayment: "15 ديسمبر 2025",
        status: "overdue",
        lateDays: 4,
        penalty: 30
    }
};

function showToast(message, type = 'info') {
    const colors = {
        success: 'bg-success',
        warning: 'bg-warning text-dark',
        info: 'bg-info text-white',
        danger: 'bg-danger'
    };
    const toast = `
    <div class="toast align-items-center ${colors[type] || 'bg-info text-white'} border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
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

// Real-time calculation
document.getElementById('loanAmount')?.addEventListener('input', function() {
    const amount = parseFloat(this.value) || 0;
    const months = parseInt(document.getElementById('installments').value) || 1;
    const monthly = amount / months;
    document.getElementById('calculation').innerHTML = 
        `سيتم خصم <strong>EGP ${monthly.toLocaleString()}</strong> شهريًا لمدة ${months} شهر من الراتب.`;
});

document.getElementById('installments')?.addEventListener('change', function() {
    document.getElementById('loanAmount')?.dispatchEvent(new Event('input'));
});

// New Loan Submission
document.getElementById('newLoanForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const employee = document.getElementById('employeeSelect').value;
    const amount = document.getElementById('loanAmount').value;
    
    if (!employee || !amount) {
        showToast('⚠️ يرجى اختيار موظف وإدخال المبلغ', 'warning');
        return;
    }
    
    showToast(`✅ تم إنشاء سلفة بقيمة EGP ${amount} لـ نورا عبد الرحمن — بانتظار الاعتماد`, 'success');
    
    // Reset form
    this.reset();
    document.getElementById('calculation').textContent = 'سيتم خصم ...';
});

// View Details
document.querySelectorAll('.view-details').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const loan = loanData[id];
        if (loan) {
            document.getElementById('modalEmployeeName').textContent = loan.employee;
        }
        new bootstrap.Modal(document.getElementById('loanDetailsModal')).show();
    });
});

// Record Payment (Overdue)
document.querySelectorAll('.record-payment').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const loan = loanData[id];
        if (loan) {
            document.getElementById('paymentEmployee').textContent = loan.employee;
        }
        new bootstrap.Modal(document.getElementById('recordPaymentModal')).show();
    });
});

document.getElementById('confirmPaymentBtn')?.addEventListener('click', function() {
    const employee = document.getElementById('paymentEmployee').textContent;
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('recordPaymentModal')).hide();
    
    // Update row (simplified)
    const row = document.querySelector(`#loansTable tr[data-status="overdue"]`);
    if (row) {
        row.classList.remove('table-danger');
        row.classList.add('table-warning');
        row.querySelector('.badge').className = 'badge bg-warning text-dark';
        row.querySelector('.badge').innerHTML = 'قيد السداد';
        row.querySelector('td:nth-child(4)').textContent = 'EGP 0';
        row.querySelector('td:nth-child(6)').textContent = '3 يناير 2026';
    }
    
    showToast(`✅ تم خصم EGP 1,030 من راتب ${employee} (شامل الغرامة)`, 'success');
    setTimeout(() => showToast(`📧 ${employee}: تم خصم السلفة — رصيدك محدث`, 'info'), 800);
});

// Process Overdue Now
document.getElementById('processOverdueNow')?.addEventListener('click', function() {
    showToast('⚡ جاري معالجة السلف المتأخرة تلقائيًا...', 'info');
    setTimeout(() => {
        showToast('✅ تمت معالجة 1 سلفة متأخرة — تم إرسال الإشعارات', 'success');
        // Update counters
        document.querySelector('.col-md-3:nth-child(4) .display-5').textContent = '0';
        document.querySelector('.col-md-3:nth-child(2) .display-5').textContent = '3';
    }, 1200);
});

// Filter
document.getElementById('applyFilter')?.addEventListener('click', function() {
    showToast('✅ تم تطبيق التصفية', 'info');
});

// Export
document.getElementById('exportBtn')?.addEventListener('click', function() {
    showToast('📥 جاري تصدير قائمة السلف إلى Excel...', 'info');
    setTimeout(() => showToast('✅ تم التصدير — الملف جاهز', 'success'), 1000);
});
</script>
@endpush