@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">مراجعة المدفوعات</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Overdue Alert Banner --> 
    <div class="alert alert-danger alert-dismissible fade show border-0 rounded mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
            <div>
                <strong>⚠️ 3 مدفوعات متأخرة</strong><br>
                <small class="opacity-75">
                    أحمد سمير (3 أيام) • سارة حسن (2 أيام) • محمد علي (1 يوم)
                </small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div> 

    <!-- 📊 Live KPIs -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="totalPayments">28</span></h5>
                    <small class="text-muted">إجمالي المدفوعات</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="paidPayments">22</span></h5>
                    <small>مدفوعة</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="pendingPayments">3</span></h5>
                    <small>مستحقة</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="overduePayments">3</span></h5>
                    <small>متأخرة</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔍 Filter Bar -->
    <div class="row mb-4">
        <div class="col-md-3">
            <label class="form-label">الحالة</label>
            <select class="form-select" id="filterStatus">
                <option value="all">جميع الحالات</option>
                <option value="paid">مدفوعة</option>
                <option value="pending">مستحقة</option>
                <option value="overdue">متأخرة</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">الوكيل</label>
            <select class="form-select" id="filterAgent">
                <option value="all">جميع الوكلاء</option>
                <option value="noura">نورا عبد الرحمن</option>
                <option value="omar">عمر حسن</option>
                <option value="laila">ليلى محمود</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">البرنامج</label>
            <select class="form-select" id="filterProgram">
                <option value="all">جميع البرامج</option>
                <option value="python">بايثون</option>
                <option value="data">Data Science</option>
                <option value="frontend">Frontend</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100" id="applyFilter">
                <i class="fas fa-filter me-1"></i> تطبيق
            </button>
        </div>
    </div>

    <!-- 📋 Payments Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h4 class="mb-0">
                <i class="fas fa-file-invoice-dollar me-1"></i> مراجعة المدفوعات
            </h4>
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-light" id="exportBtn">
                    <i class="fas fa-download me-1"></i> تصدير
                </button>
                <button class="btn btn-sm btn-outline-light" id="refreshBtn">
                    <i class="fas fa-sync-alt me-1"></i> تحديث
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="paymentsTable">
                    <thead>
                        <tr>
                            <th>الطالب</th>
                            <th>الوكيل</th>
                            <th>البرنامج</th>
                            <th>المبلغ</th>
                            <th>الحالة</th>
                            <th>الاستحقاق → الدفع</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Overdue -->
                        <tr class="table-danger" 
                            data-id="1" 
                            data-status="overdue" 
                            data-agent="noura" 
                            data-program="python"
                            data-days="3"
                            data-student="أحمد سمير">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="أحمد سمير" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>أحمد سمير</strong>
                                </div>
                            </td>
                            <td>نورا عبد الرحمن</td>
                            <td>بايثون</td>
                            <td class="text-danger"><strong>EGP 2,400</strong></td>
                            <td><span class="badge bg-danger">متأخرة (3 أيام)</span></td>
                            <td>Dec 28, 2025 → —</td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-danger record-payment" 
                                            data-id="1" data-student="أحمد سمير">
                                        <i class="fas fa-coins me-1"></i> تسجيل دفعة
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning send-reminder" 
                                            data-id="1" data-student="أحمد سمير">
                                        <i class="fas fa-bell me-1"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary review-payment" 
                                            data-id="1" data-student="أحمد سمير">
                                        <i class="fas fa-eye me-1"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Pending -->
                        <tr class="table-warning" 
                            data-id="2" 
                            data-status="pending" 
                            data-agent="omar" 
                            data-program="data"
                            data-days="1"
                            data-student="سارة حسن">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="سارة حسن" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>سارة حسن</strong>
                                </div>
                            </td>
                            <td>عمر حسن</td>
                            <td>Data Science</td>
                            <td class="text-warning"><strong>EGP 3,600</strong></td>
                            <td><span class="badge bg-warning text-dark">مستحقة (غدًا)</span></td>
                            <td>Dec 29, 2025 → —</td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-warning record-payment" 
                                            data-id="2" data-student="سارة حسن">
                                        <i class="fas fa-coins me-1"></i> تسجيل دفعة
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary review-payment" 
                                            data-id="2" data-student="سارة حسن">
                                        <i class="fas fa-eye me-1"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Paid -->
                        <tr class="table-success" 
                            data-id="3" 
                            data-status="paid" 
                            data-agent="laila" 
                            data-program="frontend"
                            data-student="محمد علي"
                            data-paid-at="2025-12-27T14:30:00">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="محمد علي" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>محمد علي</strong>
                                </div>
                            </td>
                            <td>ليلى محمود</td>
                            <td>Frontend</td>
                            <td class="text-success"><strong>EGP 2,100</strong></td>
                            <td><span class="badge bg-success">مدفوعة</span></td>
                            <td>Dec 27, 2025 → 27 ديسمبر 2025</td>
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

    <!-- 📈 Payment Summary -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-chart-pie me-1"></i> توزيع المدفوعات
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="display-5 text-success">79%</div>
                            <small>مدفوعة</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-warning">11%</div>
                            <small>مستحقة</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-danger">10%</div>
                            <small>متأخرة</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-clock me-1"></i> متوسط وقت التحصيل
                </div>
                <div class="card-body">
                    <div class="progress mb-2" style="height: 6px;">
                        <div class="progress-bar bg-warning" style="width: 85%"></div>
                    </div>
                    <small>1.8 يوم (الهدف: ≤ 3 أيام)</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📜 Payment Policy -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-file-contract me-1"></i> سياسة الدفع والغرامات
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-hand-holding-usd text-success me-1"></i> خطط الدفع</h6>
                    <ul class="mb-0">
                        <li>3 أقصى عدد للأقساط</li>
                        <li>خصم 5% للدفع المبكر (خلال 48 ساعة)</li>
                        <li>بدون رسوم تأخير في الأيام الثلاثة الأولى</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-exclamation-triangle text-danger me-1"></i> الغرامات</h6>
                    <ul class="mb-0">
                        <li>+5% بعد 3 أيام تأخير **(على قيمة القسط فقط)**</li>
                        <li>+10% بعد 7 أيام</li>
                        <li>إيقاف الدخول للدروس بعد 14 يوم</li>
                        <li>تصعيد تلقائي لفريق التحصيل بعد 21 يوم</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Review Payment -->
<div class="modal fade" id="reviewPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice me-1"></i> مراجعة الدفعة: 
                    <span id="reviewStudentName">أحمد سمير</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-user me-1"></i> بيانات الطالب
                            </div>
                            <div class="card-body text-center">
                                <img src="/dist/img/person.png" alt="أحمد سمير" 
                                     class="avatar-img rounded-circle mb-2" width="80">
                                <h5 id="reviewStudentFullName">أحمد سمير</h5>
                                <p class="text-muted">بايثون — نورا عبد الرحمن</p>
                                <div class="badge bg-danger mb-2">متأخرة 3 أيام</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-calendar-alt me-1"></i> تفاصيل الدفعة
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <tr>
                                        <td><strong>إجمالي الخطة</strong></td>
                                        <td>EGP 8,000</td>
                                    </tr>
                                    <tr>
                                        <td><strong>الدفعة الحالية</strong></td>
                                        <td>EGP 2,400 (الثانية)</td>
                                    </tr>
                                    <tr>
                                        <td><strong>تاريخ الاستحقاق</strong></td>
                                        <td>28 ديسمبر 2025</td>
                                    </tr>
                                    <tr>
                                        <td><strong>الحالة</strong></td>
                                        <td><span class="badge bg-danger">متأخرة</span></td>
                                    </tr>
                                </table>
                                <h6 class="mt-3">سجل الدفعات</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>المبلغ</th>
                                                <th>الحالة</th>
                                                <th>الاستحقاق</th>
                                                <th>الدفع</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="table-success">
                                                <td>1</td>
                                                <td>EGP 3,200</td>
                                                <td><span class="badge bg-success">مدفوع</span></td>
                                                <td>1 ديسمبر 2025</td>
                                                <td>1 ديسمبر 2025</td>
                                            </tr>
                                            <tr class="table-danger">
                                                <td>2</td>
                                                <td><strong>EGP 2,400</strong></td>
                                                <td><span class="badge bg-danger">متأخرة</span></td>
                                                <td>28 ديسمبر 2025</td>
                                                <td>—</td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td>EGP 2,400</td>
                                                <td><span class="badge bg-light text-dark">في الانتظار</span></td>
                                                <td>27 يناير 2026</td>
                                                <td>—</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" id="modifyPlanBtn">
                    <i class="fas fa-edit me-1"></i> تعديل الخطة
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Record Payment -->
<div class="modal fade" id="recordPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-coins me-1"></i> تسجيل دفعة: 
                    <span id="paymentStudentName">أحمد سمير</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    هذه الدفعة <strong>متأخرة 3 أيام</strong>. سيتم تطبيق غرامة 5% تلقائيًا.
                </div>
                <div class="mb-3">
                    <label class="form-label">الدفعة رقم</label>
                    <input type="text" class="form-control" value="2 / 3" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">المبلغ المستحق</label>
                    <input type="text" class="form-control" value="EGP 2,400" id="dueAmount" disabled>
                </div>
                <!-- ✅ التعديل 2: إضافة حساب الغرامة -->
                <div class="mb-3">
                    <label class="form-label">الغرامة (5%)</label>
                    <input type="text" class="form-control" value="EGP 120" id="lateFee" readonly>
                    <div class="form-text text-muted">تُحسب على قيمة القسط فقط</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">الإجمالي المستحق</label>
                    <div class="input-group">
                        <span class="input-group-text">EGP</span>
                        <input type="text" class="form-control" value="2,520" id="totalAmount" readonly>
                        <span class="input-group-text">
                            <i class="fas fa-lock" title="القيمة محسوبة تلقائيًا"></i>
                        </span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">طريقة الدفع</label>
                    <select class="form-select" id="paymentMethod">
                        <option value="bank">حوالة بنكية</option>
                        <option value="fawry" selected>فوري</option>
                        <option value="vodafone">Vodafone Cash</option>
                    </select>
                </div>
                <!-- ✅ التعديل 3: إضافة رقم المرجع -->
                <div class="mb-3">
                    <label class="form-label">رقم المرجع (اختياري لكن مُوصى به)</label>
                    <input type="text" class="form-control" id="referenceNumber" 
                           placeholder="مثل: Fawry #123, Vodafone 9876">
                    <div class="form-text">يُستخدم للمراجعة والتدقيق — يمنع التكرار</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">إثبات الدفع <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" id="receiptFile" accept="image/*,.pdf" required>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="notifyCS" checked>
                    <label class="form-check-label" for="notifyCS">
                        إرسال إشعار لفريق خدمة العملاء
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-success" id="confirmPaymentBtn">
                    <i class="fas fa-check-circle me-1"></i> تأكيد الدفعة
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Send Reminder -->
<div class="modal fade" id="reminderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-bell me-1"></i> إرسال تذكير: 
                    <span id="reminderStudent">أحمد سمير</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>أنت على وشك إرسال تذكير لـ <strong>أحمد سمير</strong> عبر:</p>
                <ul>
                    <li><i class="fab fa-whatsapp text-success me-1"></i> واتساب (رقم مسجل)</li>
                    <li><i class="fas fa-envelope text-primary me-1"></i> بريد إلكتروني</li>
                </ul>
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="escalateAfter48h" checked>
                    <label class="form-check-label" for="escalateAfter48h">
                        تصعيد تلقائي لفريق التحصيل بعد 48 ساعة من عدم الرد
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-warning" id="sendReminderConfirmBtn">
                    <i class="fas fa-paper-plane me-1"></i> إرسال التذكير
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
/* Lock icon styling */
.input-group-text .fa-lock {
    font-size: 0.9em;
    cursor: help;
}
</style>
@endsection

@push('scripts')
<script>
// === Simulated Data ===
const paymentData = {
    1: {
        student: "أحمد سمير",
        agent: "نورا عبد الرحمن",
        program: "بايثون",
        amount: "2,400",
        status: "overdue",
        days: 3,
        dueDate: "2025-12-28"
    },
    2: {
        student: "سارة حسن",
        agent: "عمر حسن",
        program: "Data Science",
        amount: "3,600",
        status: "pending",
        days: 1,
        dueDate: "2025-12-29"
    },
    3: {
        student: "محمد علي",
        agent: "ليلى محمود",
        program: "Frontend",
        amount: "2,100",
        status: "paid",
        days: 0,
        dueDate: "2025-12-27",
        paidAt: "2025-12-27T14:30:00"
    }
};

// === Helper: Show Toast ===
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
    new bootstrap.Toast(container.querySelector('.toast'), { delay: 3000 }).show();
}

// === Event: Review Payment ===
document.querySelectorAll('.review-payment').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const payment = paymentData[id];
        if (payment) {
            document.getElementById('reviewStudentName').textContent = payment.student;
            document.getElementById('reviewStudentFullName').textContent = payment.student;
        }
        const modal = new bootstrap.Modal(document.getElementById('reviewPaymentModal'));
        modal.show();
    });
});

// === Event: Record Payment ===
document.querySelectorAll('.record-payment').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const student = this.dataset.student;
        document.getElementById('paymentStudentName').textContent = student;
        
        // Set due amount and calculate penalty
        if (student === 'أحمد سمير') {
            const due = 2400;
            const penalty = Math.round(due * 0.05);
            document.getElementById('dueAmount').value = `EGP ${due.toLocaleString()}`;
            document.getElementById('lateFee').value = `EGP ${penalty.toLocaleString()}`;
            document.getElementById('totalAmount').value = (due + penalty).toLocaleString();
        }
        
        const modal = new bootstrap.Modal(document.getElementById('recordPaymentModal'));
        modal.show();
    });
});

// === Event: Confirm Payment ===
document.getElementById('confirmPaymentBtn')?.addEventListener('click', function() {
    const student = document.getElementById('paymentStudentName').textContent;
    const totalAmount = document.getElementById('totalAmount').value;
    const reference = document.getElementById('referenceNumber').value?.trim();
    const receipt = document.getElementById('receiptFile').files[0];
    
    if (!receipt) {
        showToast('⚠️ يرجى رفع إثبات الدفع', 'warning');
        return;
    }
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('recordPaymentModal')).hide();
    
    // Update row
    const row = document.querySelector(`#paymentsTable tr[data-student="${student}"]`);
    if (row) {
        row.classList.remove('table-danger', 'table-warning');
        row.classList.add('table-success');
        row.querySelector('td:nth-child(5)').innerHTML = '<span class="badge bg-success">مدفوعة</span>';
        row.querySelector('td:nth-child(6)').textContent = 'Dec 28, 2025 → 2 يناير 2026'; // Updated with payment date
        row.querySelector('td:nth-child(7)').innerHTML = `
            <button class="btn btn-sm btn-outline-secondary" disabled>
                <i class="fas fa-check me-1"></i> مكتمل
            </button>`;
    }
    
    // Update counters
    document.getElementById('overduePayments').textContent = 
        parseInt(document.getElementById('overduePayments').textContent) - 1;
    document.getElementById('paidPayments').textContent = 
        parseInt(document.getElementById('paidPayments').textContent) + 1;
    
    // Success message with reference
    let msg = `✅ تم تسجيل دفعة بقيمة EGP ${totalAmount} لـ ${student}`;
    if (reference) msg += ` — المرجع: ${reference}`;
    showToast(msg, 'success');
    
    setTimeout(() => {
        showToast(`📧 تم إرسال إشعار لفريق خدمة العملاء`, 'info');
    }, 800);
});

// === Event: Send Reminder ===
document.querySelectorAll('.send-reminder').forEach(btn => {
    btn.addEventListener('click', function() {
        const student = this.dataset.student;
        document.getElementById('reminderStudent').textContent = student;
        const modal = new bootstrap.Modal(document.getElementById('reminderModal'));
        modal.show();
    });
});

// === Event: Confirm Send Reminder ===
document.getElementById('sendReminderConfirmBtn')?.addEventListener('click', function() {
    const student = document.getElementById('reminderStudent').textContent;
    bootstrap.Modal.getInstance(document.getElementById('reminderModal')).hide();
    const row = document.querySelector(`#paymentsTable tr[data-student="${student}"]`);
    if (row) {
        row.querySelector('.badge').textContent = 'تذكير مُرسل';
        row.querySelector('.badge').className = 'badge bg-info';
    }
    showToast(`🔔 تم إرسال تذكير لـ ${student} عبر الواتساب والبريد`, 'warning');
});

// === Event: Apply Filter ===
document.getElementById('applyFilter')?.addEventListener('click', function() {
    const status = document.getElementById('filterStatus').value;
    const agent = document.getElementById('filterAgent').value;
    const program = document.getElementById('filterProgram').value;
    
    document.querySelectorAll('#paymentsTable tbody tr').forEach(row => {
        const rowStatus = row.dataset.status;
        const rowAgent = row.dataset.agent;
        const rowProgram = row.dataset.program;
        let show = true;
        
        if (status !== 'all' && rowStatus !== status) show = false;
        if (agent !== 'all' && rowAgent !== agent) show = false;
        if (program !== 'all' && rowProgram !== program) show = false;
        
        row.style.display = show ? '' : 'none';
    });
    
    showToast('✅ تم تطبيق التصفية', 'info');
});

// === Event: Refresh ===
document.getElementById('refreshBtn')?.addEventListener('click', function() {
    showToast('🔄 جاري تحديث البيانات...', 'info');
    setTimeout(() => {
        showToast('✅ تم التحديث — لا توجد مدفوعات جديدة', 'success');
    }, 800);
});

// === Event: Export ===
document.getElementById('exportBtn')?.addEventListener('click', function() {
    showToast('📥 بدء تصدير المدفوعات (PDF/Excel)...', 'info');
    setTimeout(() => {
        showToast('✅ تم التصدير بنجاح — الملف جاهز للتنزيل', 'success');
    }, 1200);
});

// === Initialize ===
document.addEventListener('DOMContentLoaded', function() {
    const hasOverdue = document.querySelectorAll('.table-danger').length > 0;
    window.hasOverduePayments = hasOverdue;
});
</script>
@endpush