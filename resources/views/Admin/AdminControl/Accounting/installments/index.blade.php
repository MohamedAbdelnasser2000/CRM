@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">خطط التقسيط</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Overdue Alert Banner -->
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
                <div>
                    <strong>⚠️ 3 طلاب متأخرون في الدفع</strong><br>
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
                    <h5 class="mb-1"><span id="totalPlans">24</span></h5>
                    <small class="text-muted">إجمالي خطط الدفع</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="activePlans">18</span></h5>
                    <small>نشطة</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="overduePlans">3</span></h5>
                    <small>متأخرة</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="completedPlans">6</span></h5>
                    <small>مكتملة</small>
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
                <option value="active">نشطة</option>
                <option value="overdue">متأخرة</option>
                <option value="completed">مكتملة</option>
                <option value="cancelled">ملغاة</option>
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

    <!-- 📋 Installments Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h4 class="mb-0">
                <i class="fas fa-calendar-alt me-1"></i> خطط التقسيط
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
                <table class="table table-striped" id="installmentsTable">
                    <thead>
                        <tr>
                            <th>الطالب</th>
                            <th>الوكيل</th>
                            <th>البرنامج</th>
                            <th>الخطة</th>
                            <th>الدفعة الحالية</th>
                            <th>المستحق</th>
                            <th>الحالة</th>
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
                            <td>3,200 / 2,400 / 2,400</td>
                            <td><strong>الثانية</strong></td>
                            <td class="text-danger"><strong>EGP 2,400</strong></td>
                            <td><span class="badge bg-danger">متأخرة (3 أيام)</span></td>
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
                                    <button class="btn btn-sm btn-outline-primary review-plan" 
                                            data-id="1" data-student="أحمد سمير">
                                        <i class="fas fa-eye me-1"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Active -->
                        <tr class="table-success" 
                            data-id="2" 
                            data-status="active" 
                            data-agent="omar" 
                            data-program="data"
                            data-days="2"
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
                            <td>4,000 / 4,000</td>
                            <td><strong>الأولى</strong></td>
                            <td class="text-success"><strong>EGP 4,000</strong></td>
                            <td><span class="badge bg-success">مستحقة في 2 أيام</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-success record-payment" 
                                            data-id="2" data-student="سارة حسن">
                                        <i class="fas fa-coins me-1"></i> تسجيل دفعة
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary review-plan" 
                                            data-id="2" data-student="سارة حسن">
                                        <i class="fas fa-eye me-1"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Completed -->
                        <tr class="table-info" 
                            data-id="3" 
                            data-status="completed" 
                            data-agent="laila" 
                            data-program="frontend"
                            data-student="محمد علي">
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
                            <td>2,800 / 2,100 / 2,100</td>
                            <td><strong>الثالثة</strong></td>
                            <td class="text-muted"><del>EGP 2,100</del></td>
                            <td><span class="badge bg-info">مكتملة</span></td>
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

    <!-- 📈 Performance Summary -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-chart-pie me-1"></i> توزيع خطط الدفع
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="display-5 text-success">75%</div>
                            <small>دفع كامل / جزئي</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-warning">12.5%</div>
                            <small>متأخرة</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-danger">12.5%</div>
                            <small>ملغاة</small>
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
                    <small>2.1 يوم (الهدف: ≤ 3 أيام)</small>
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
                        <li>+5% بعد 3 أيام تأخير</li>
                        <li>+10% بعد 7 أيام</li>
                        <li>إيقاف الدخول للدروس بعد 14 يوم</li>
                        <li>تصعيد تلقائي لفريق التحصيل بعد 21 يوم</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Review Payment Plan -->
<div class="modal fade" id="reviewPlanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice me-1"></i> مراجعة خطة الدفع: 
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
                                <i class="fas fa-calendar-alt me-1"></i> تفاصيل الخطة
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <tr>
                                        <td><strong>إجمالي الرسوم</strong></td>
                                        <td>EGP 8,000</td>
                                    </tr>
                                    <tr>
                                        <td><strong>الخطة</strong></td>
                                        <td>3,200 / 2,400 / 2,400</td>
                                    </tr>
                                    <tr>
                                        <td><strong>المدفوع</strong></td>
                                        <td>EGP 3,200</td>
                                    </tr>
                                    <tr>
                                        <td><strong>المتبقي</strong></td>
                                        <td class="text-danger">EGP 4,800</td>
                                    </tr>
                                </table>
                                <h6 class="mt-3">الدفعات</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>المبلغ</th>
                                                <th>الحالة</th>
                                                <th>التاريخ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="table-success">
                                                <td>1</td>
                                                <td>3,200</td>
                                                <td><span class="badge bg-success">مدفوع</span></td>
                                                <td>Dec 1, 2025</td>
                                            </tr>
                                            <tr class="table-danger">
                                                <td>2</td>
                                                <td><strong>2,400</strong></td>
                                                <td><span class="badge bg-danger">متأخرة</span></td>
                                                <td>Dec 28, 2025</td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td>2,400</td>
                                                <td><span class="badge bg-light text-dark">في الانتظار</span></td>
                                                <td>Jan 27, 2026</td>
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
                    هذه الدفعة <strong>متأخرة</strong>. سيتم تطبيق غرامة 5% تلقائيًا.
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم الدفعة</label>
                    <input type="text" class="form-control" value="2 / 3" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">المبلغ المستحق</label>
                    <input type="text" class="form-control" value="EGP 2,400" id="dueAmount" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">المبلغ المدفوع</label>
                    <div class="input-group">
                        <span class="input-group-text">EGP</span>
                        <input type="number" class="form-control" id="paidAmount" value="2,400">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">طريقة الدفع</label>
                    <select class="form-select">
                        <option>حوالة بنكية</option>
                        <option>فوري</option>
                        <option>Vodafone Cash</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">إثبات الدفع</label>
                    <input type="file" class="form-control" accept="image/*,.pdf">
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
</style>
@endsection

@push('scripts')
<script>
// === Simulated Data ===
const installmentData = {
    1: {
        student: "أحمد سمير",
        agent: "نورا عبد الرحمن",
        program: "بايثون",
        plan: "3,200 / 2,400 / 2,400",
        current: "الثانية",
        due: "2,400",
        status: "overdue",
        days: 3
    },
    2: {
        student: "سارة حسن",
        agent: "عمر حسن",
        program: "Data Science",
        plan: "4,000 / 4,000",
        current: "الأولى",
        due: "4,000",
        status: "active",
        days: 2
    },
    3: {
        student: "محمد علي",
        agent: "ليلى محمود",
        program: "Frontend",
        plan: "2,800 / 2,100 / 2,100",
        current: "الثالثة",
        due: "2,100",
        status: "completed",
        days: 0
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
    const toastEl = new bootstrap.Toast(container.querySelector('.toast'), { delay: 3000 });
    toastEl.show();
}

// === Event: Review Plan ===
document.querySelectorAll('.review-plan').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const plan = installmentData[id];
        if (plan) {
            document.getElementById('reviewStudentName').textContent = plan.student;
            document.getElementById('reviewStudentFullName').textContent = plan.student;
        }
        const modal = new bootstrap.Modal(document.getElementById('reviewPlanModal'));
        modal.show();
    });
});

// === Event: Record Payment ===
document.querySelectorAll('.record-payment').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const student = this.dataset.student;
        document.getElementById('paymentStudentName').textContent = student;
        // Set due amount based on student
        if (student === 'أحمد سمير') {
            document.getElementById('dueAmount').value = 'EGP 2,400';
        }
        const modal = new bootstrap.Modal(document.getElementById('recordPaymentModal'));
        modal.show();
    });
});

// === Event: Confirm Payment ===
document.getElementById('confirmPaymentBtn')?.addEventListener('click', function() {
    const student = document.getElementById('paymentStudentName').textContent;
    const amount = document.getElementById('paidAmount').value;
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('recordPaymentModal')).hide();
    
    // Update row
    const row = document.querySelector(`#installmentsTable tr[data-student="${student}"]`);
    if (row) {
        row.classList.remove('table-danger');
        row.classList.add('table-success');
        row.querySelector('td:nth-child(7)').innerHTML = '<span class="badge bg-success">مدفوع</span>';
        row.querySelector('td:nth-child(8)').innerHTML = `
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-secondary" disabled>
                    <i class="fas fa-check me-1"></i> مدفوع
                </button>
                <button class="btn btn-sm btn-outline-primary review-plan" data-id="1" data-student="${student}">
                    <i class="fas fa-eye me-1"></i>
                </button>
            </div>`;
    }
    
    // Update counters
    document.getElementById('overduePlans').textContent = 
        parseInt(document.getElementById('overduePlans').textContent) - 1;
    document.getElementById('activePlans').textContent = 
        parseInt(document.getElementById('activePlans').textContent) + 1;
    
    showToast(`✅ تم تسجيل دفعة بقيمة ${amount} لـ ${student}`, 'success');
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
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('reminderModal')).hide();
    // Update row badge
    const row = document.querySelector(`#installmentsTable tr[data-student="${student}"]`);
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
    
    document.querySelectorAll('#installmentsTable tbody tr').forEach(row => {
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
        showToast('✅ تم التحديث — لا توجد خطط جديدة', 'success');
    }, 800);
});

// === Event: Export ===
document.getElementById('exportBtn')?.addEventListener('click', function() {
    showToast('📥 بدء تصدير خطط التقسيط (PDF/Excel)...', 'info');
    setTimeout(() => {
        showToast('✅ تم التصدير بنجاح — الملف جاهز للتنزيل', 'success');
    }, 1200);
});

// === Initialize Counts ===
document.addEventListener('DOMContentLoaded', function() {
    // Update counts if needed
    const total = document.querySelectorAll('#installmentsTable tbody tr').length;
    document.getElementById('totalPlans').textContent = total;
    
    // Set flag for overdue banner
    const hasOverdue = document.querySelectorAll('.table-danger').length > 0;
    window.hasOverdue = hasOverdue;
});
</script>
@endpush