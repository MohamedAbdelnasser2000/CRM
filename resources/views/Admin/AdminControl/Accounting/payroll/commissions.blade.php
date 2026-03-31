@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('accounting.payroll') }}">كشوف الرواتب</a></li>
    <li class="breadcrumb-item active">حساب العمولات</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Alert Banner (if pending commissions exist) --> 
        <div class="alert alert-info alert-dismissible fade show border-0 rounded mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-money-bill-wave fa-lg me-2"></i>
                <div>
                    <strong>💰 عمولات مستحقة!</strong><br>
                    <small class="opacity-75">
                        2 موظف — إجمالي: <strong>EGP 500</strong>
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
                    <h5 class="mb-1">1000</h5>
                    <small class="text-muted">الإجمالي (هذا الشهر)</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">500</h5>
                    <small>مسددة</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">500</h5>
                    <small>مستحقة</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">500</h5>
                    <small>الكورسات المكتملة</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔍 Filter & Actions -->
    <div class="row mb-4">
        <div class="col-md-3">
            <label class="form-label">الموظف</label>
            <select class="form-select" id="employeeFilter">
                <option value="all">جميع الموظفين</option>
                <option value="noura">نورا عبد الرحمن</option>
                <option value="omar">عمر حسن</option>
                <option value="laila">ليلى محمود</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">الكورس</label>
            <select class="form-select" id="courseFilter">
                <option value="all">جميع الكورسات</option>
                <option value="python">Python</option>
                <option value="frontend">Frontend</option>
                <option value="data">Data Science</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">الحالة</label>
            <select class="form-select" id="statusFilter">
                <option value="all">الكل</option>
                <option value="paid">تم الدفع</option>
                <option value="pending">قيد الانتظار</option>
                <option value="overdue">متأخر</option>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100" id="applyFilter">
                <i class="fas fa-filter me-1"></i> تطبيق
            </button>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <div class="btn-group w-100">
                <button class="btn btn-success" id="payAllBtn">
                    <i class="fas fa-money-bill-wave me-1"></i> صرف الكل
                </button>
                <button class="btn btn-outline-success dropdown-toggle dropdown-toggle-split"
                        data-bs-toggle="dropdown">
                    <span class="visually-hidden">خيارات</span>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" id="exportExcelBtn">
                        <i class="fas fa-file-excel me-1"></i> Excel
                    </a></li>
                    <li><a class="dropdown-item" href="#" id="exportPDFBtn">
                        <i class="fas fa-file-pdf me-1"></i> PDF
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="#" id="resetMonthBtn">
                        <i class="fas fa-redo me-1"></i> إعادة تعيين الشهر
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- 📋 Commission Table -->
    <div class="card">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-calculator me-1"></i> تفصيل العمولات — يناير 2026
            </h5>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="showOnlyPending" checked>
                <label class="form-check-label text-white" for="showOnlyPending">
                    عرض المستحقة فقط
                </label>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="commissionTable">
                    <thead class="table-light">
                        <tr>
                            <th>الطالب</th>
                            <th>الموظف</th>
                            <th>الكورس</th>
                            <th>السعر</th>
                            <th>النسبة</th>
                            <th>العمولة</th>
                            <th>حالة الدفع</th>
                            <th>تاريخ الدفع</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Paid Commission -->
                        <tr class="table-success" data-employee="noura" data-course="python" data-status="paid">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/1.jpg" alt="أحمد سمير" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>أحمد سمير</strong>
                                </div>
                            </td>
                            <td>نورا عبد الرحمن</td>
                            <td><span class="badge bg-info">Python</span></td>
                            <td>EGP 8,000</td>
                            <td>5%</td>
                            <td><strong class="text-success">EGP 400</strong></td>
                            <td><span class="badge bg-success">مدفوع</span></td>
                            <td>1 يناير 2026</td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary view-receipt" data-id="1">
                                    <i class="fas fa-file-invoice me-1"></i> إيصال
                                </button>
                            </td>
                        </tr>

                        <!-- Pending Commission (Overdue payment → no commission yet) -->
                        <tr class="table-warning" data-employee="omar" data-course="frontend" data-status="pending">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/2.jpg" alt="سارة حسن" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>سارة حسن</strong>
                                </div>
                            </td>
                            <td>عمر حسن</td>
                            <td><span class="badge bg-primary">Frontend</span></td>
                            <td>EGP 8,000</td>
                            <td>5%</td>
                            <td><strong class="text-warning">EGP 400</strong></td>
                            <td>
                                <span class="badge bg-warning text-dark">قيد الانتظار</span>
                                <br>
                                <small class="text-muted">الدفع متأخر</small>
                            </td>
                            <td>—</td>
                            <td>
                                <button class="btn btn-sm btn-outline-info check-status" data-id="2">
                                    <i class="fas fa-sync-alt me-1"></i> تحديث
                                </button>
                            </td>
                        </tr>

                        <!-- Pending Commission (Payment received → commission ready) -->
                        <tr class="table-info" data-employee="noura" data-course="data" data-status="pending">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/3.jpg" alt="محمد علي" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>محمد علي</strong>
                                </div>
                            </td>
                            <td>نورا عبد الرحمن</td>
                            <td><span class="badge bg-success">Data Science</span></td>
                            <td>EGP 9,000</td>
                            <td>5%</td>
                            <td><strong class="text-info">EGP 450</strong></td>
                            <td>
                                <span class="badge bg-info">جاهزة للصرف</span>
                                <br>
                                <small class="text-success">تم الدفع</small>
                            </td>
                            <td>3 يناير 2026</td>
                            <td>
                                <button class="btn btn-sm btn-success pay-commission" data-id="3" data-amount="450" data-employee="نورا عبد الرحمن">
                                    <i class="fas fa-hand-holding-usd me-1"></i> صرف
                                </button>
                            </td>
                        </tr>

                        <!-- Another pending -->
                        <tr class="table-info" data-employee="laila" data-course="python" data-status="pending">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/4.jpg" alt="فاطمة أحمد" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>فاطمة أحمد</strong>
                                </div>
                            </td>
                            <td>ليلى محمود</td>
                            <td><span class="badge bg-info">Python</span></td>
                            <td>EGP 8,000</td>
                            <td>5%</td>
                            <td><strong class="text-info">EGP 400</strong></td>
                            <td>
                                <span class="badge bg-info">جاهزة للصرف</span>
                                <br>
                                <small class="text-success">تم الدفع</small>
                            </td>
                            <td>2 يناير 2026</td>
                            <td>
                                <button class="btn btn-sm btn-success pay-commission" data-id="4" data-amount="400" data-employee="ليلى محمود">
                                    <i class="fas fa-hand-holding-usd me-1"></i> صرف
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 📈 Performance Radar -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-trophy me-1"></i> ترتيب الأداء — يناير 2026
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tbody>
                            <tr>
                                <td width="50"><span class="badge bg-primary">1</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs me-2">
                                            <img src="/dist/img/1.jpg" alt="نورا" class="avatar-img rounded-circle">
                                        </div>
                                        <strong>نورا عبد الرحمن</strong>
                                    </div>
                                </td>
                                <td class="text-end"><strong>EGP 850</strong></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-secondary">2</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs me-2">
                                            <img src="/dist/img/4.jpg" alt="ليلى" class="avatar-img rounded-circle">
                                        </div>
                                        <strong>ليلى محمود</strong>
                                    </div>
                                </td>
                                <td class="text-end"><strong>EGP 400</strong></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-warning text-dark">3</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs me-2">
                                            <img src="/dist/img/2.jpg" alt="عمر" class="avatar-img rounded-circle">
                                        </div>
                                        <strong>عمر حسن</strong>
                                    </div>
                                </td>
                                <td class="text-end"><strong>EGP 0</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-chart-pie me-1"></i> توزيع العمولات
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="display-5 text-primary">62%</div>
                            <small>Python</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-success">38%</div>
                            <small>Data Science</small>
                        </div>
                    </div>
                    <small class="text-muted mt-2">Frontend: 0% (لم يتم سداد أي دفعة بعد)</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📜 Commission Rules -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-file-contract me-1"></i> قواعد احتساب العمولة
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-check-circle text-success me-1"></i> مشروط بالسداد</h6>
                    <ul class="mb-0">
                        <li>✅ تُحتسب العمولة بعد سداد الطالب <strong>100%</strong></li>
                        <li>✅ لو دفع جزئيًا: تُحتسب نسبة متناسبة</li>
                        <li>❌ لا تُحتسب في حالة الاسترداد</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-percentage text-primary me-1"></i> نسب العمولة</h6>
                    <ul class="mb-0">
                        <li><strong>5%</strong> للكورسات القياسية (حتى EGP 10,000)</li>
                        <li><strong>7%</strong> للكورسات المتميزة (أكثر من EGP 10,000)</li>
                        <li><strong>+1%</strong> لكل طالب مُجدَّد (Alumni)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 🚨 Pending Action Panel --> 
    <div class="card mt-4">
        <div class="card-header bg-success text-white">
            <i class="fas fa-money-bill-wave me-1"></i> عمولات جاهزة للصرف
        </div>
        <div class="card-body">
            <div class="alert alert-light mb-0">
                <h6><i class="fas fa-user-friends me-1"></i> 2 موظف — إجمالي: <strong>EGP 850</strong></h6>
                <p>العمولات جاهزة بعد تأكيد دفع الطالب. يُرجى الصرف قبل نهاية اليوم.</p>
                <button class="btn btn-success" id="payAllPendingBtn">
                    <i class="fas fa-hand-holding-usd me-1"></i> صرف جميع العمولات الجاهزة (EGP 850)
                </button>
            </div>
        </div>
    </div> 
</div>

<!-- Modal: Pay Commission -->
<div class="modal fade" id="payCommissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-hand-holding-usd me-1"></i> صرف عمولة: 
                    <span id="modalEmployeeName">نورا عبد الرحمن</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-1"></i>
                    <strong>العمولة جاهزة للصرف</strong> بعد تأكيد دفع الطالب.
                </div>
                <div class="mb-3">
                    <label class="form-label">الطالب</label>
                    <input type="text" class="form-control" value="محمد علي" disabled>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">الكورس</label>
                        <input type="text" class="form-control" value="Data Science" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">السعر</label>
                        <input type="text" class="form-control" value="EGP 9,000" disabled>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="form-label">النسبة</label>
                        <input type="text" class="form-control" value="5%" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">المبلغ</label>
                        <div class="input-group">
                            <span class="input-group-text">EGP</span>
                            <input type="text" class="form-control" id="commissionAmount" value="450" readonly>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <label class="form-label">طريقة الصرف</label>
                    <select class="form-select">
                        <option>حوالة بنكية</option>
                        <option selected>فوري</option>
                        <option>Vodafone Cash</option>
                    </select>
                </div>
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="sendNotification" checked>
                    <label class="form-check-label" for="sendNotification">
                        إرسال إشعار للموظف
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-success" id="confirmPayBtn">
                    <i class="fas fa-check me-1"></i> تأكيد الصرف
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Receipt -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice me-1"></i> إقرار استلام عمولة
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="card">
                    <div class="card-body">
                        <p class="text-center">
                            <strong>أقر أنا/ـي</strong><br>
                            <span class="h5">نورا عبد الرحمن</span><br>
                            <small>باستلام مبلغ <strong>EGP 400</strong> عمولة عن كورس Python للطالب أحمد سمير.</small>
                        </p>
                        <hr>
                        <div class="row">
                            <div class="col-6 text-center">
                                <p>الاسم: _______________</p>
                                <p>التوقيع: _____________</p>
                            </div>
                            <div class="col-6 text-center">
                                <p>التاريخ: 3 يناير 2026</p>
                                <p>الختم: [ختم]</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" id="printReceiptBtn">
                    <i class="fas fa-print me-1"></i> طباعة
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
const commissionData = {
    1: { employee: "نورا عبد الرحمن", student: "أحمد سمير", course: "Python", amount: 8000, commission: 400, status: "paid" },
    2: { employee: "عمر حسن", student: "سارة حسن", course: "Frontend", amount: 8000, commission: 400, status: "pending" },
    3: { employee: "نورا عبد الرحمن", student: "محمد علي", course: "Data Science", amount: 9000, commission: 450, status: "ready" },
    4: { employee: "ليلى محمود", student: "فاطمة أحمد", course: "Python", amount: 8000, commission: 400, status: "ready" }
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

// Pay Commission (Single)
document.querySelectorAll('.pay-commission').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const amount = this.dataset.amount;
        const employee = this.dataset.employee;
        document.getElementById('modalEmployeeName').textContent = employee;
        document.getElementById('commissionAmount').value = amount;
        new bootstrap.Modal(document.getElementById('payCommissionModal')).show();
    });
});

// Confirm Pay
document.getElementById('confirmPayBtn')?.addEventListener('click', function() {
    const employee = document.getElementById('modalEmployeeName').textContent;
    const amount = document.getElementById('commissionAmount').value;
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('payCommissionModal')).hide();
    
    // Update row
    const row = document.querySelector(`#commissionTable tr:has(td:contains('${employee}'))`);
    if (row) {
        row.classList.remove('table-info');
        row.classList.add('table-success');
        row.querySelector('.badge').className = 'badge bg-success';
        row.querySelector('.badge').textContent = 'مدفوع';
        row.querySelector('.btn-group').innerHTML = `
            <button class="btn btn-sm btn-outline-secondary view-receipt" data-id="1">
                <i class="fas fa-file-invoice me-1"></i> إيصال
            </button>
        `;
    }
    
    // Update counters
    const pendingEl = document.querySelector('.col-md-3:nth-child(3) .display-5');
    const paidEl = document.querySelector('.col-md-3:nth-child(2) .display-5');
    if (pendingEl && paidEl) {
        let pending = parseInt(pendingEl.textContent.replace(/,/g, '')) - parseInt(amount);
        let paid = parseInt(paidEl.textContent.replace(/,/g, '')) + parseInt(amount);
        pendingEl.textContent = pending.toLocaleString();
        paidEl.textContent = paid.toLocaleString();
    }
    
    showToast(`✅ تم صرف عمولة بقيمة EGP ${amount} لـ ${employee}`, 'success');
    setTimeout(() => showToast(`📧 ${employee}: تم صرف عمولتك — تحقق من محفظتك`, 'info'), 800);
});

// Pay All Pending
document.getElementById('payAllPendingBtn')?.addEventListener('click', function() {
    showToast('✅ جاري صرف جميع العمولات الجاهزة...', 'info');
    setTimeout(() => {
        // Update UI
        document.querySelectorAll('#commissionTable tbody tr.table-info').forEach(row => {
            row.classList.remove('table-info');
            row.classList.add('table-success');
            row.querySelector('.badge').className = 'badge bg-success';
            row.querySelector('.badge').textContent = 'مدفوع';
            row.querySelector('.btn-group').innerHTML = `
                <button class="btn btn-sm btn-outline-secondary view-receipt" data-id="1">
                    <i class="fas fa-file-invoice me-1"></i> إيصال
                </button>
            `;
        });
        // Reset counters
        document.querySelector('.col-md-3:nth-child(3) .display-5').textContent = '0';
        document.querySelector('.col-md-3:nth-child(2) .display-5').textContent = '1,650';
        showToast('✅ تم صرف EGP 850 لـ 2 موظف', 'success');
    }, 1200);
});

// View Receipt
document.querySelectorAll('.view-receipt').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const commission = commissionData[id];
        if (commission) {
            // Update receipt modal if needed
        }
        new bootstrap.Modal(document.getElementById('receiptModal')).show();
    });
});

// Export
document.getElementById('exportExcelBtn')?.addEventListener('click', function() {
    showToast('📥 جاري التصدير إلى Excel...', 'info');
    setTimeout(() => showToast('✅ تم التصدير — 4 سجلات', 'success'), 800);
});

// Filter
document.getElementById('applyFilter')?.addEventListener('click', function() {
    showToast('✅ تم تطبيق التصفية', 'info');
});

// Toggle pending only
document.getElementById('showOnlyPending')?.addEventListener('change', function() {
    const showOnly = this.checked;
    document.querySelectorAll('#commissionTable tbody tr').forEach(row => {
        const status = row.dataset.status;
        if (showOnly && status !== 'pending' && status !== 'ready') {
            row.style.display = 'none';
        } else {
            row.style.display = '';
        }
    });
});
</script>
@endpush