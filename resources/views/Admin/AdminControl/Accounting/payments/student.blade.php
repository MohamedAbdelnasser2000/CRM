@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('accounting.payments') }}">مراجعة المدفوعات</a></li>
    <li class="breadcrumb-item active">مدفوعات الطالب: أحمد سمير</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Urgent Alert (if overdue) --> 
    <div class="alert alert-danger alert-dismissible fade show border-0 rounded mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
            <div>
                <strong>⚠️ دفعة متأخرة!</strong><br>
                <small class="opacity-75">
                    الدفعة الثانية (EGP 2,400) — متأخرة منذ 3 أيام
                </small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div> 

    <!-- 📋 Student Header -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="avatar avatar-xl me-3">
                    <img src="/dist/img/person.png" alt="أحمد سمير" class="avatar-img rounded-circle">
                </div>
                <div>
                    <h4 class="mb-1">أحمد سمير</h4>
                    <p class="text-muted mb-1">
                        <span class="badge bg-info">بايثون — نورا عبد الرحمن</span> •  
                        <span class="badge bg-success">مؤهل</span>
                    </p>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-warning text-dark me-2">خطة: 3 أقساط</span>
                        <i class="fas fa-exclamation-triangle text-danger me-1"></i>
                        <small class="text-danger">دفع متأخر (3 أيام)</small>
                    </div>
                </div>
                <div class="ms-auto text-end">
                    <div class="display-5 text-danger">EGP 2,400</div>
                    <small class="text-muted">المستحق الآن</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📊 Payment Summary -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">EGP 3,200</h5>
                    <small class="text-muted">المدفوع</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">EGP 2,400</h5>
                    <small>المستحق</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">EGP 2,400</h5>
                    <small>المتبقي</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">EGP 8,000</h5>
                    <small>الإجمالي</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 💰 Payment Plan & Actions -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-alt me-1"></i> خطة الدفع
                    </h5>
                    <div class="btn-group">
                        <button class="btn btn-sm btn-outline-primary" id="modifyPlanBtn">
                            <i class="fas fa-edit me-1"></i> تعديل الخطة
                        </button>
                        <a href="#" class="btn btn-sm btn-outline-secondary" target="_blank">
                            <i class="fas fa-file-pdf me-1"></i> عرض نموذج PDF
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>المبلغ</th>
                                    <th>الحالة</th>
                                    <th>تاريخ الاستحقاق</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-success">
                                    <td>1</td>
                                    <td><strong>EGP 3,200</strong></td>
                                    <td><span class="badge bg-success">مدفوع</span></td>
                                    <td>Dec 1, 2025</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-secondary view-receipt" data-id="1">
                                            <i class="fas fa-file-invoice me-1"></i> إثبات
                                        </button>
                                    </td>
                                </tr>
                                <tr class="table-danger">
                                    <td>2</td>
                                    <td><strong class="text-danger">EGP 2,400</strong></td>
                                    <td><span class="badge bg-danger">متأخرة (3 أيام)</span></td>
                                    <td>Dec 28, 2025</td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-warning record-payment" data-installment="2">
                                                <i class="fas fa-coins me-1"></i> تسجيل دفعة
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning dropdown-toggle dropdown-toggle-split"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                <span class="visually-hidden">خيارات</span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item send-reminder" href="#" data-installment="2">
                                                    <i class="fas fa-bell me-1"></i> تذكير
                                                </a></li>
                                                <li><a class="dropdown-item escalate-payment" href="#" data-installment="2">
                                                    <i class="fas fa-exclamation-triangle me-1"></i> تصعيد
                                                </a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td><strong>EGP 2,400</strong></td>
                                    <td><span class="badge bg-light text-dark">في الانتظار</span></td>
                                    <td>Jan 27, 2026</td>
                                    <td>—</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-lightbulb me-1"></i> خيارات الإجراء السريع
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-warning record-payment" data-installment="2">
                            <i class="fas fa-coins me-1"></i> تسجيل دفعة (EGP 2,400)
                        </button>
                        <button class="btn btn-outline-info" id="sendReminderAllBtn">
                            <i class="fas fa-bell me-1"></i> إرسال تذكير (الدفعة 2)
                        </button>
                        <button class="btn btn-outline-primary" id="modifyPlanQuickBtn">
                            <i class="fas fa-sync-alt me-1"></i> تعديل خطة الدفع
                        </button>
                        <button class="btn btn-outline-secondary" id="viewHistoryBtn">
                            <i class="fas fa-history me-1"></i> سجل المدفوعات
                        </button>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-file-contract me-1"></i> شروط الدفع
                </div>
                <div class="card-body small">
                    <ul class="mb-0">
                        <li>الدفعة المبكرة: خصم 5% إذا دُفعت خلال 48 ساعة</li>
                        <li>التأخير >3 أيام: غرامة 5% <strong>على قيمة القسط المتأخر</strong> (تُحسب مرة واحدة)</li>
                        <li>التأخير >7 أيام: تصعيد تلقائي <strong>+ غرامة إضافية 2% أسبوعيًا</strong></li>
                        <li>الإلغاء: يُسترد 50% قبل بدء البرنامج</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 📜 Payment History -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-history me-1"></i> سجل المدفوعات
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>التاريخ والوقت</th>
                            <th>الدفعة</th>
                            <th>المبلغ</th>
                            <th>الحالة</th>
                            <th>الوكيل</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td>1 ديسمبر 2025 — 10:30 م</td>
                            <td>1 / 3</td>
                            <td>EGP 3,200</td>
                            <td><span class="badge bg-success">مدفوعة</span></td>
                            <td>نورا عبد الرحمن</td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary view-receipt" data-id="1">
                                    <i class="fas fa-file-invoice me-1"></i> عرض
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>—</td>
                            <td>2 / 3</td>
                            <td>EGP 2,400</td>
                            <td><span class="badge bg-warning text-dark">مستحقة</span></td>
                            <td>—</td>
                            <td>—</td>
                        </tr>
                        <tr>
                            <td>—</td>
                            <td>3 / 3</td>
                            <td>EGP 2,400</td>
                            <td><span class="badge bg-light text-dark">في الانتظار</span></td>
                            <td>—</td>
                            <td>—</td>
                        </tr>
                    </tbody>
                </table>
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
                    <i class="fas fa-coins me-1"></i> تسجيل دفعة: <span id="modalStudentName">أحمد سمير</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    هذه الدفعة <strong>متأخرة</strong>. سيتم تطبيق غرامة 5% (EGP 120) تلقائيًا.
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم الدفعة</label>
                    <input type="text" class="form-control" id="modalInstallmentNum" value="2 / 3" disabled>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">المبلغ المستحق</label>
                        <input type="text" class="form-control" value="EGP 2,400" id="dueAmount" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">الغرامة</label>
                        <input type="text" class="form-control" value="EGP 120" id="lateFee" disabled>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">المبلغ الإجمالي (محسوب تلقائيًا)</label>
                    <div class="input-group">
                        <span class="input-group-text">EGP</span>
                        <input type="number" class="form-control" id="totalAmount" value="2520" readonly>
                        <span class="input-group-text">
                            <i class="fas fa-lock" title="القيمة محسوبة تلقائيًا ولا يمكن تعديلها"></i>
                        </span>
                    </div>
                    <div class="form-text text-muted">
                        ⚠️ لتعديل المبلغ، يُرجى استخدام خاصية "تعديل الخطة" أولًا، أو الحصول على موافقة مدير الحسابات.
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">طريقة الدفع</label>
                    <select class="form-select">
                        <option>حوالة بنكية</option>
                        <option selected>فوري</option>
                        <option>Vodafone Cash</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم المرجع (اختياري لكن مُوصى به)</label>
                    <input type="text" class="form-control" id="referenceNumber" placeholder="مثل: Fawry #123, Vodafone 9876">
                    <div class="form-text">يُستخدم للمراجعة والتدقيق — يمنع التكرار</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">إثبات الدفع <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" id="receiptInput" accept="image/*,.pdf" required>
                    <div class="form-text">PDF أو صورة (حتى 5MB)</div>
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

<!-- باقي الـ Modals (receiptPreviewModal, reminderModal) كما هم — بدون تعديل -->
<!-- Modal: Upload Receipt Preview -->
<div class="modal fade" id="receiptPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إثبات الدفع: <span id="previewStudentName">أحمد سمير</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="/dist/img/receipt-sample.jpg" alt="إيصال دفع" class="img-fluid rounded shadow" id="receiptImage">
                <div class="mt-3">
                    <button class="btn btn-outline-primary me-1" id="downloadReceiptBtn">
                        <i class="fas fa-download me-1"></i> تنزيل
                    </button>
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        إغلاق
                    </button>
                </div>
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
                    <i class="fas fa-bell me-1"></i> إرسال تذكير: <span id="reminderStudent">أحمد سمير</span>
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
                <div class="alert alert-light mt-3 mb-0">
                    <i class="fas fa-info-circle me-1"></i> سيتم حفظ هذا الإجراء في سجل المتابعة.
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
// === Simulated Student Data ===
const studentData = {
    id: 1,
    name: "أحمد سمير",
    program: "بايثون",
    agent: "نورا عبد الرحمن",
    plan: "3,200 / 2,400 / 2,400",
    paid: 3200,
    due: 2400,
    remaining: 2400,
    total: 8000,
    has_overdue: true,
    installments: [
        { num: 1, amount: 3200, status: 'paid', date: 'Dec 1, 2025', receipt: '/dist/img/receipt-sample.jpg' },
        { num: 2, amount: 2400, status: 'overdue', date: 'Dec 28, 2025', days: 3 },
        { num: 3, amount: 2400, status: 'pending', date: 'Jan 27, 2026' }
    ]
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
    const toastEl = new bootstrap.Toast(container.querySelector('.toast'), { delay: 3000 });
    toastEl.show();
}

// === Event: Record Payment (Quick Button) ===
document.querySelectorAll('.record-payment').forEach(btn => {
    btn.addEventListener('click', function() {
        const installment = this.dataset.installment || '2';
        document.getElementById('modalStudentName').textContent = studentData.name;
        const modal = new bootstrap.Modal(document.getElementById('recordPaymentModal'));
        modal.show();
    });
});

// === Event: Confirm Payment ===
document.getElementById('confirmPaymentBtn')?.addEventListener('click', function() {
    const amount = document.getElementById('totalAmount').value;
    const receipt = document.getElementById('receiptInput').files[0];
    const reference = document.getElementById('referenceNumber').value?.trim();

    if (!receipt) {
        showToast('⚠️ يرجى رفع إثبات الدفع', 'warning');
        return;
    }

    // Close modals
    bootstrap.Modal.getInstance(document.getElementById('recordPaymentModal')).hide();

    // Update UI
    const overdueRow = document.querySelector('tr.table-danger');
    if (overdueRow) {
        overdueRow.classList.remove('table-danger');
        overdueRow.classList.add('table-success');
        overdueRow.querySelector('td:nth-child(3)').innerHTML = `<strong class="text-success">EGP ${amount}</strong>`;
        overdueRow.querySelector('td:nth-child(4)').innerHTML = '<span class="badge bg-success">مدفوع</span>';
        overdueRow.querySelector('td:nth-child(5)').textContent = '1 يناير 2026 — 2:15 م'; // Updated with time
        overdueRow.querySelector('td:nth-child(6)').innerHTML = `
            <button class="btn btn-sm btn-outline-secondary view-receipt" data-id="2">
                <i class="fas fa-file-invoice me-1"></i> إثبات
            </button>`;
    }

    // Update summary cards
    document.querySelector('.col-md-3:nth-child(1) .display-5').textContent = 'EGP 5,720'; // 3200 + 2520
    document.querySelector('.col-md-3:nth-child(2) .display-5').textContent = 'EGP 0'; 
    document.querySelector('.col-md-3:nth-child(3) .display-5').textContent = 'EGP 2,400';

    // Success message with reference
    let msg = `✅ تم تسجيل دفعة بقيمة EGP ${amount} بنجاح`;
    if (reference) msg += ` — المرجع: ${reference}`;
    showToast(msg, 'success');

    setTimeout(() => {
        showToast(`📧 تم إرسال إشعار لفريق خدمة العملاء`, 'info');
    }, 800);
});

// === Event: View Receipt ===
document.querySelectorAll('.view-receipt').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const student = studentData.name;
        document.getElementById('previewStudentName').textContent = student;
        const modal = new bootstrap.Modal(document.getElementById('receiptPreviewModal'));
        modal.show();
    });
});

// === Event: Send Reminder (All) ===
document.getElementById('sendReminderAllBtn')?.addEventListener('click', function() {
    document.getElementById('reminderStudent').textContent = studentData.name;
    const modal = new bootstrap.Modal(document.getElementById('reminderModal'));
    modal.show();
});

// === Event: Confirm Send Reminder ===
document.getElementById('sendReminderConfirmBtn')?.addEventListener('click', function() {
    const student = document.getElementById('reminderStudent').textContent;
    bootstrap.Modal.getInstance(document.getElementById('reminderModal')).hide();
    showToast(`🔔 تم إرسال تذكير لـ ${student} عبر الواتساب والبريد`, 'warning');
    // Update badge
    document.querySelector('tr.table-danger .badge').textContent = 'تذكير مُرسل';
    document.querySelector('tr.table-danger .badge').className = 'badge bg-info';
});

// === Event: Modify Plan ===
document.querySelectorAll('#modifyPlanBtn, #modifyPlanQuickBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        showToast('🛠 جاري فتح نافذة تعديل خطة الدفع...', 'info');
        setTimeout(() => {
            showToast('✏️ يمكنك الآن تغيير عدد الأقساط أو المبالغ — أي تعديل سيُحسب الغرامات تلقائيًا', 'info');
        }, 800);
    });
});

// === Event: Export Plan ===
// No JS needed — link is now direct

// === Initialize ===
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('modalStudentName').textContent = studentData.name;
    document.getElementById('reminderStudent').textContent = studentData.name;
    document.getElementById('previewStudentName').textContent = studentData.name;
});
</script>
@endpush