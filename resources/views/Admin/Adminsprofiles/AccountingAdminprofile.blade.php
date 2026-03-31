@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active">لوحة التحكم — المحاسب</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Critical Alerts Banner -->
    <div id="alertsBanner" class="alert alert-warning alert-dismissible fade show border-0 rounded mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
            <div>
                <strong>⚠️ 3 إجراءات مطلوبة فورًا</strong><br>
                <small class="opacity-75">
                    أحمد سمير: تصعيد مالي (3h 12m متبقي) • 
                    سارة حسن: طلب منحة (بدون مستندات) • 
                    محمد علي: دفعة متأخرة >7 أيام
                </small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <!-- 📊 Live KPIs Row -->
    <div class="row mb-4">
        <!-- Total Revenue -->
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">
                        <span id="liveRevenue">EGP 42800</span>
                        <i class="fas fa-arrow-up text-light ms-1" style="font-size: 0.7em;"></i>
                    </h5>
                    <small>إيرادات اليوم</small>
                </div>
            </div>
        </div>
        <!-- Pending Escalations -->
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">
                        <span id="pendingEscalations">4</span>
                    </h5>
                    <small>تصعيدات مالية معلقة</small>
                </div>
            </div>
        </div>
        <!-- Scholarship Requests -->
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">
                        <span id="scholarshipRequests">2</span>
                    </h5>
                    <small>طلبات منح</small>
                </div>
            </div>
        </div>
        <!-- ✅ التعديل 3: SLA Compliance -->
        <div class="col-md-3">
            <div class="card bg-secondary text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">
                        <span id="slaCompliance">85%</span>
                        <i class="fas fa-check-circle text-success ms-1" style="font-size: 0.7em;" 
                           data-bs-toggle="tooltip" data-bs-title="الهدف: ≥80% من التصعيدات تُراجع خلال 24 ساعة"></i>
                    </h5>
                    <small>الالتزام بـ SLA</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Quick Actions & Recent Activity -->
    <div class="row mb-4">
        <!-- Left: Quick Actions -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-bolt me-1"></i> إجراءات سريعة
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-warning d-flex align-items-center justify-content-between" 
                                data-bs-toggle="modal" data-bs-target="#financialEscalationModal"
                                onclick="openEscalation(2)">
                            <span><i class="fas fa-hand-holding-usd me-1"></i> مراجعة تصعيد مالي</span>
                            <span class="badge bg-danger">2</span>
                        </button>
                        <button class="btn btn-outline-info d-flex align-items-center justify-content-between"
                                data-bs-toggle="modal" data-bs-target="#scholarshipModal"
                                onclick="openScholarship(1)">
                            <span><i class="fas fa-graduation-cap me-1"></i> مراجعة طلب منحة</span>
                            <span class="badge bg-warning text-dark">1</span>
                        </button>
                        <button class="btn btn-outline-success d-flex align-items-center justify-content-between"
                                data-bs-toggle="modal" data-bs-target="#paymentVerificationModal">
                            <span><i class="fas fa-file-invoice-dollar me-1"></i> مراجعة مدفوعات</span>
                            <span class="badge bg-info">5</span>
                        </button>
                        <button class="btn btn-outline-secondary d-flex align-items-center justify-content-between"
                                onclick="window.location.href='{{ route('accounting.reports') }}'">
                            <span><i class="fas fa-chart-pie me-1"></i> تقارير مالية</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Recent Activity -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-history me-1"></i> أحدث الأنشطة
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <strong>أحمد سمير</strong> — وافق على خطة دفع
                            </div>
                            <small class="text-muted">10:15 صباحًا</small>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-hand-holding-usd text-warning me-2"></i>
                                <strong>سارة حسن</strong> — طلب منحة (معلق)
                            </div>
                            <small class="text-muted">9:30 صباحًا</small>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-envelope text-info me-2"></i>
                                <strong>إشعار</strong> — 3 طلاب جدد مؤهلون
                            </div>
                            <small class="text-muted">8:45 صباحًا</small>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-sync-alt text-primary me-2"></i>
                                <strong>تحديث</strong> — تم مزامنة بيانات المبيعات
                            </div>
                            <small class="text-muted">8:00 صباحًا</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 📈 Financial Overview -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-chart-line me-1"></i> نظرة عامة مالية — ديسمبر 2025</span>
                    <div class="btn-group">
                        <button class="btn btn-sm btn-outline-secondary">7 أيام</button>
                        <button class="btn btn-sm btn-outline-primary active">30 يومًا</button>
                        <button class="btn btn-sm btn-outline-secondary">ربع سنوي</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="display-5 text-muted">320</div>
                            <small>إجمالي الـ Leads</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-success">85</div>
                            <small>مؤهلون</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-primary">24</div>
                            <small>مسجّلون</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-info">EGP 192,000</div>
                            <small>إيرادات</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-hand-holding-usd me-1"></i> توزيع خطط الدفع
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <small>دفع كامل (35%)</small>
                            <small class="text-success">✓</small>
                        </div>
                        <div class="progress" style="height:6px;">
                            <div class="progress-bar bg-success" style="width:35%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <small>دفعتين (25%)</small>
                            <small class="text-info">✓</small>
                        </div>
                        <div class="progress" style="height:6px;">
                            <div class="progress-bar bg-info" style="width:25%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <small>3 دفعات (40%)</small>
                            <small class="text-warning">✓</small>
                        </div>
                        <div class="progress" style="height:6px;">
                            <div class="progress-bar bg-warning" style="width:40%"></div>
                        </div>
                    </div>
                    <small class="text-muted">المتوسط: 2.3 دفعة/طالب</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Pending Financial Actions -->
    <div class="card">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <span><i class="fas fa-exclamation-triangle me-1"></i> إجراءات مالية مطلوبة</span>
            <!-- ✅ التعديل 2: فلترة سريعة -->
            <div class="btn-group btn-group-sm" role="group">
                <button class="btn btn-outline-secondary active" data-filter="all">الكل</button>
                <button class="btn btn-outline-danger" data-filter="overdue">>7 أيام</button>
                <button class="btn btn-outline-warning" data-filter="escalation">تصعيد</button>
                <button class="btn btn-outline-info" data-filter="scholarship">منحة</button>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0" id="actionsTable">
                <thead class="table-light">
                    <tr>
                        <th>الطالب</th>
                        <th>النوع</th>
                        <th>المطلوب</th>
                        <th>مُقدّم من</th>
                        <th>الوقت المتبقي</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-warning" data-type="escalation">
                        <td><strong>أحمد سمير</strong></td>
                        <td><span class="badge bg-warning text-dark">تصعيد مالي</span></td>
                        <td>موافقة على خطة دفع</td>
                        <td>نورا عبد الرحمن</td>
                        <td><span class="badge bg-danger">3h 12m</span></td>
                        <td>
                            <button class="btn btn-sm btn-warning" 
                                    onclick="openEscalation(2)">
                                <i class="fas fa-hand-holding-usd me-1"></i> مراجعة
                            </button>
                        </td>
                    </tr>
                    <tr class="table-info" data-type="scholarship">
                        <td><strong>سارة حسن</strong></td>
                        <td><span class="badge bg-info">طلب منحة</span></td>
                        <td>مراجعة المستندات</td>
                        <td>عمر حسن</td>
                        <td><span class="badge bg-warning text-dark">18h</span></td>
                        <td>
                            <button class="btn btn-sm btn-info"
                                    onclick="openScholarship(1)">
                                <i class="fas fa-graduation-cap me-1"></i> مراجعة
                            </button>
                        </td>
                    </tr>
                    <tr class="table-danger" data-type="overdue">
                        <td><strong>محمد علي</strong></td>
                        <td><span class="badge bg-danger">دفع متأخر</span></td>
                        <td>إرسال تذكير + غرامة</td>
                        <td>—</td>
                        <td><span class="badge bg-dark">+7 أيام</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-danger"
                                    id="sendReminderBtn">
                                <i class="fas fa-bell me-1"></i> تذكير
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- ✅ التعديل 2: فوتر الفلترة -->
        <div class="card-footer bg-light small text-end">
            <small>إجمالي: <span id="totalActions">3</span> إجراء</small>
        </div>
    </div>
</div>

<!-- Hidden Modals (Same as before) -->
<!-- Modal: Financial Escalation -->
<div class="modal fade" id="financialEscalationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-hand-holding-usd me-1"></i> مراجعة التصعيد المالي: <span id="escalationStudentName">أحمد سمير</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">بيانات الطالب</div>
                            <div class="card-body text-center">
                                <img src="/dist/img/1.jpg" alt="أحمد سمير" class="avatar-img rounded-circle mb-2" width="80">
                                <h5>أحمد سمير</h5>
                                <p class="text-muted">طالب طب — غير عامل</p>
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle me-1"></i> طلب منحة 100%
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">التفاصيل المالية</div>
                            <div class="card-body">
                                <table class="table">
                                    <tr><td><strong>الرسوم</strong></td><td>EGP 8,000</td></tr>
                                    <tr><td><strong>المقدم</strong></td><td>EGP 0</td></tr>
                                    <tr><td><strong>السبب</strong></td><td>خريج عاطل — محفظة أعمال ممتازة</td></tr>
                                </table>
                                <h6 class="mt-3">خيارات القرار</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="decision" id="approve50" checked>
                                    <label class="form-check-label" for="approve50">
                                        ✅ الموافقة على منحة 50% (EGP 4,000)
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="decision" id="approve100">
                                    <label class="form-check-label" for="approve100">
                                        ⚠️ الموافقة على 100% (موافقة المدير المطلوبة)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="decision" id="reject">
                                    <label class="form-check-label" for="reject">
                                        ❌ الرفض — عرض خطة دفع
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <div class="btn-group">
                    <button type="button" class="btn btn-warning" id="approveEscalationBtn">
                        <i class="fas fa-check me-1"></i> الموافقة
                    </button>
                    <button type="button" class="btn btn-outline-warning dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                        <span class="visually-hidden">خيارات</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="notifyAccounting(); return false;">
                            <i class="fas fa-envelope me-1"></i> إشعار المحاسبة
                        </a></li>
                        <li><a class="dropdown-item" href="#" onclick="notifyCS(); return false;">
                            <i class="fas fa-user-friends me-1"></i> إشعار خدمة العملاء
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Scholarship Review -->
<div class="modal fade" id="scholarshipModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-graduation-cap me-1"></i> مراجعة طلب منحة: <span id="scholarshipStudentName">سارة حسن</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-1"></i>
                    الطالبة لم ترفق: شهادة دخل / كشف درجات. المطلوب: رفع المستندات خلال 24 ساعة.
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="requestDocs">
                    <label class="form-check-label" for="requestDocs">
                        إرسال طلب مستندات للطالب (واتساب + إيميل)
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="escalateToManager">
                    <label class="form-check-label" for="escalateToManager">
                        تصعيد للمدير العام (للمنح >50%)
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-info" id="submitScholarshipBtn">
                    <i class="fas fa-paper-plane me-1"></i> إرسال الطلب
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Payment Verification -->
<div class="modal fade" id="paymentVerificationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice-dollar me-1"></i> مراجعة المدفوعات (5)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>الطالب</th>
                                <th>المبلغ</th>
                                <th>الوسيلة</th>
                                <th>الإيصال</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>أحمد سمير</td>
                                <td>EGP 3,200</td>
                                <td>حوالة بنكية</td>
                                <td><span class="text-success">✓ مرفق</span></td>
                                <td><span class="badge bg-warning text-dark">قيد المراجعة</span></td>
                                <td>
                                    <button class="btn btn-sm btn-success" onclick="approvePayment(1)">
                                        <i class="fas fa-check me-1"></i> تأكيد
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>سارة حسن</td>
                                <td>EGP 2,800</td>
                                <td>فوري</td>
                                <td><span class="text-danger">✗ غير مرفق</span></td>
                                <td><span class="badge bg-danger">مطلوب</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger" onclick="requestReceipt(2)">
                                        <i class="fas fa-upload me-1"></i> طلب إيصال
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-success" onclick="batchApprovePayments()">
                    <i class="fas fa-check-circle me-1"></i> تأكيد الكل
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Toast Container -->
<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

<style>
/* Ensure Right-to-Left support */
[dir="rtl"] .breadcrumb-item::before,
[dir="rtl"] .breadcrumb-item + .breadcrumb-item::before {
    float: right;
    padding-right: 0.5rem;
    padding-left: 0;
}
</style>

@endsection

@push('scripts')
<script>
// === Simulated Data ===
const escalations = {
    2: { student: "أحمد سمير", agent: "نورا عبد الرحمن" }
};
const scholarships = {
    1: { student: "سارة حسن", agent: "عمر حسن" }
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
 

// Initialize revenue update
updateRevenue();
setInterval(updateRevenue, 15000); // ✅ now every 15 seconds

// === Actions ===
function openEscalation(id) {
    if (escalations[id]) {
        document.getElementById('escalationStudentName').textContent = escalations[id].student;
        const modal = new bootstrap.Modal(document.getElementById('financialEscalationModal'));
        modal.show();
    }
}

function openScholarship(id) {
    if (scholarships[id]) {
        document.getElementById('scholarshipStudentName').textContent = scholarships[id].student;
        const modal = new bootstrap.Modal(document.getElementById('scholarshipModal'));
        modal.show();
    }
}

// Approve Escalation
document.getElementById('approveEscalationBtn')?.addEventListener('click', function() {
    const student = document.getElementById('escalationStudentName').textContent;
    bootstrap.Modal.getInstance(document.getElementById('financialEscalationModal')).hide();
    
    // Update UI
    document.getElementById('pendingEscalations').textContent = parseInt(document.getElementById('pendingEscalations').textContent) - 1;
    document.getElementById('alertsBanner').style.display = 'none';
    
    showToast(`✅ تمت الموافقة على طلب ${student} — تم إرسال الإشعار لفريق خدمة العملاء`, 'success');
});

// Submit Scholarship
document.getElementById('submitScholarshipBtn')?.addEventListener('click', function() {
    const student = document.getElementById('scholarshipStudentName').textContent;
    bootstrap.Modal.getInstance(document.getElementById('scholarshipModal')).hide();
    showToast(`📧 تم إرسال طلب المستندات لـ ${student} عبر الواتساب والإيميل`, 'info');
    setTimeout(() => {
        document.getElementById('scholarshipRequests').textContent = 1;
    }, 500);
});

// Approve Payment
function approvePayment(id) {
    showToast('✅ تم تأكيد الدفعة — تم تحديث حالة الطالب', 'success');
}

// Request Receipt
function requestReceipt(id) {
    showToast('📤 تم إرسال طلب رفع الإيصال لسارة حسن', 'info');
}

// Batch Approve
function batchApprovePayments() {
    showToast('✅ تم تأكيد 5 مدفوعات بنجاح', 'success');
    bootstrap.Modal.getInstance(document.getElementById('paymentVerificationModal')).hide();
}

// Notify Accounting
function notifyAccounting() {
    showToast('📧 تم إرسال تفاصيل الخطة المالية لفريق المحاسبة', 'info');
}

// Notify CS
function notifyCS() {
    showToast('📧 تم إرسال ملف الطالب لفريق خدمة العملاء', 'info');
}

// Send Reminder
document.getElementById('sendReminderBtn')?.addEventListener('click', function() {
    showToast('🔔 تم إرسال تذكير لـ محمد علي + إشعار فريق التحصيل', 'warning');
    // Update overdue count
    document.getElementById('overduePayments').textContent = 2;
});

// ✅ التعديل 2: Quick Filter
document.querySelectorAll('[data-filter]').forEach(btn => {
    btn.addEventListener('click', function() {
        // Remove active class
        document.querySelectorAll('[data-filter]').forEach(b => b.classList.remove('active'));
        // Add to clicked
        this.classList.add('active');
        
        const filter = this.dataset.filter;
        const rows = document.querySelectorAll('#actionsTable tbody tr');
        let count = 0;
        
        rows.forEach(row => {
            const type = row.dataset.type;
            if (filter === 'all' || type === filter) {
                row.style.display = '';
                count++;
            } else {
                row.style.display = 'none';
            }
        });
        
        document.getElementById('totalActions').textContent = count;
    });
});

// ✅ التعديل 3: Initialize Tooltip for SLA
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize SLA compliance (in real app, this would be from DB)
    document.getElementById('slaCompliance').textContent = '85%';
});
</script>
@endpush