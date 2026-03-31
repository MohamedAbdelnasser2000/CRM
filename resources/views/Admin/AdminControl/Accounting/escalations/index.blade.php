@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">طلبات التصعيد المالي</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Critical Alert Banner -->
    @if(session('escalation_alert'))
        <div class="alert alert-warning alert-dismissible fade show border-0 rounded mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
                <div>
                    <strong>⚠️ {{ session('escalation_alert.title') }}</strong><br>
                    <small class="opacity-75">
                        {{ session('escalation_alert.message') }} • 
                        <span class="badge bg-danger">{{ session('escalation_alert.sla') }}</span> 
                        متبقي
                    </small>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- 📊 Live Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="totalEscalations">3</span></h5>
                    <small class="text-muted">إجمالي الطلبات</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="financialEscalations">2</span></h5>
                    <small>تصعيد مالي</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="scholarshipEscalations">1</span></h5>
                    <small>طلبات منح</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="resolvedEscalations">0</span></h5>
                    <small>مُعتمدة</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔍 Filter Bar -->
    <div class="row mb-4">
        <div class="col-md-3">
            <label class="form-label">نوع التصعيد</label>
            <select class="form-select" id="filterType">
                <option value="all">جميع الأنواع</option>
                <option value="financial">تصعيد مالي</option>
                <option value="scholarship">طلب منحة</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">المُقدّم من</label>
            <select class="form-select" id="filterAgent">
                <option value="all">جميع الوكلاء</option>
                <option value="noura">نورا عبد الرحمن</option>
                <option value="omar">عمر حسن</option>
                <option value="laila">ليلى محمود</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100" id="applyFilter">
                <i class="fas fa-filter me-1"></i> تطبيق
            </button>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-secondary w-100" id="refreshBtn">
                <i class="fas fa-sync-alt me-1"></i> تحديث
            </button>
        </div>
    </div>

    <!-- 📋 Escalations Table -->
    <div class="card">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-level-up-alt me-1"></i> طلبات التصعيد المالي
            </h4>
            <span class="badge bg-light text-dark">تتطلب قرارًا خلال 24 ساعة</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="escalationsTable">
                    <thead>
                        <tr>
                            <th>الطالب</th>
                            <th>الوكيل</th>
                            <th>النوع</th>
                            <th>التفاصيل</th>
                            <th>المُقدّم في</th>
                            <th>الوقت المتبقي</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Financial Escalation -->
                        <tr class="table-warning" 
                            data-id="2" 
                            data-type="financial" 
                            data-agent="noura" 
                            data-student="أحمد سمير" 
                            data-sla="3h 45m" 
                            data-status="pending"
                            data-escalated-at="2026-01-03 09:15:00">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/1.jpg" alt="أحمد سمير" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>أحمد سمير</strong>
                                </div>
                            </td>
                            <td>نورا عبد الرحمن</td>
                            <td><span class="badge bg-warning text-dark">تصعيد مالي</span></td>
                            <td>طالب عاطل — يطلب منحة 100%</td>
                            <td>3 يناير 2026 — 9:15 ص <small class="text-muted">(قبل 12 ساعة)</small></td>
                            <td><span class="badge bg-danger">3h 45m</span></td>
                            <td><span class="badge bg-warning text-dark">قيد المراجعة</span></td>
                            <td>
                                <button class="btn btn-sm btn-warning review-escalation" 
                                        data-id="2" 
                                        data-type="financial">
                                    <i class="fas fa-hand-holding-usd me-1"></i> مراجعة
                                </button>
                            </td>
                        </tr>

                        <!-- Scholarship Request -->
                        <tr class="table-info" 
                            data-id="5" 
                            data-type="scholarship" 
                            data-agent="omar" 
                            data-student="سارة حسن" 
                            data-sla="18h" 
                            data-status="pending"
                            data-escalated-at="2026-01-02 16:20:00">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/2.jpg" alt="سارة حسن" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>سارة حسن</strong>
                                </div>
                            </td>
                            <td>عمر حسن</td>
                            <td><span class="badge bg-info">طلب منحة</span></td>
                            <td>خريجة متفوقة — تطلب منحة 50%</td>
                            <td>2 يناير 2026 — 4:20 م <small class="text-muted">(قبل 30 ساعة)</small></td>
                            <td><span class="badge bg-warning text-dark">18h</span></td>
                            <td><span class="badge bg-warning text-dark">قيد المراجعة</span></td>
                            <td>
                                <button class="btn btn-sm btn-info review-escalation" 
                                        data-id="5" 
                                        data-type="scholarship">
                                    <i class="fas fa-graduation-cap me-1"></i> مراجعة
                                </button>
                            </td>
                        </tr>

                        <!-- Financial Escalation (Low Priority) -->
                        <tr class="table-warning" 
                            data-id="1" 
                            data-type="financial" 
                            data-agent="laila" 
                            data-student="محمد علي" 
                            data-sla="42h" 
                            data-status="pending"
                            data-escalated-at="2025-12-26 14:30:00">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/3.jpg" alt="محمد علي" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>محمد علي</strong>
                                </div>
                            </td>
                            <td>ليلى محمود</td>
                            <td><span class="badge bg-warning text-dark">تصعيد مالي</span></td>
                            <td>يمكنه دفع 40% فقط — يطلب خطة دفع</td>
                            <td>26 ديسمبر 2025 — 2:30 م <small class="text-muted">(قبل 5 أيام)</small></td>
                            <td><span class="badge bg-info">42h</span></td>
                            <td><span class="badge bg-warning text-dark">قيد المراجعة</span></td>
                            <td>
                                <button class="btn btn-sm btn-warning review-escalation" 
                                        data-id="1" 
                                        data-type="financial">
                                    <i class="fas fa-hand-holding-usd me-1"></i> مراجعة
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 📊 SLA Performance Dashboard -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-clock me-1"></i> أداء SLA — التصعيد المالي
                </div>
                <div class="card-body">
                    <p><strong>الهدف:</strong> <span class="badge bg-light text-dark">≤ 24 ساعة</span></p>
                    <div class="progress mb-2" style="height: 6px;">
                        <div class="progress-bar bg-warning" style="width: 85%"></div>
                    </div>
                    <small>1/2 مُراجعة — متوسط الوقت: <strong>18 ساعة</strong></small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-chart-pie me-1"></i> توزيع الطلبات
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="display-5 text-warning">67%</div>
                            <small>تصعيد مالي</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-info">33%</div>
                            <small>طلبات منح</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 📜 Escalation Guidelines -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-file-contract me-1"></i> معايير اتخاذ القرار
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-hand-holding-usd text-warning me-1"></i> التصعيد المالي</h6>
                    <ul class="mb-0">
                        <li><strong>خطة الدفع:</strong> حتى 3 دفعات — بدون رسوم</li>
                        <li><strong>خصم مبكر:</strong> 5% عند الدفع الكامل خلال 48 ساعة</li>
                        <li><strong>إشعار فريق المحاسبة:</strong> فور الموافقة</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-graduation-cap text-info me-1"></i> طلبات المنح</h6>
                    <ul class="mb-0">
                        <li><strong>50% كحد أقصى:</strong> للطلاب المتميزين أكاديميًا</li>
                        <li><strong>100%:</strong> حالات استثنائية — تتطلب موافقة المدير العام</li>
                        <li><strong>المستندات المطلوبة:</strong> كشف درجات + إثبات دخل</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 🚨 Pending Actions Panel -->
    <div class="card mt-4">
        <div class="card-header bg-warning text-dark">
            <i class="fas fa-exclamation-triangle me-1"></i> إجراءات مطلوبة فورًا
        </div>
        <div class="card-body">
            <div class="alert alert-warning mb-0">
                <h6><i class="fas fa-clock me-1"></i> عاجل: أحمد سمير — 3h 45m متبقي</h6>
                <p>الطلب يقترب من انتهاء المهلة (24 ساعة). يُرجى المراجعة فورًا.</p>
                <div class="btn-group">
                    <button class="btn btn-sm btn-warning" id="reviewUrgentBtn">
                        <i class="fas fa-hand-holding-usd me-1"></i> مراجعة الآن
                    </button>
                    <button class="btn btn-sm btn-outline-warning dropdown-toggle dropdown-toggle-split"
                            data-bs-toggle="dropdown">
                        <span class="visually-hidden">خيارات</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="#" id="sendReminderBtn">
                                <i class="fas fa-bell me-1"></i> إرسال تذكير
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" id="escalateToManagerBtn">
                                <i class="fas fa-user-tie me-1"></i> تصعيد للمدير العام
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Financial Escalation Review -->
<div class="modal fade" id="financialEscalationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-hand-holding-usd me-1"></i> مراجعة التصعيد المالي: 
                    <span id="modalStudentName">أحمد سمير</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Student Info -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">بيانات الطالب</div>
                            <div class="card-body text-center">
                                <img src="/dist/img/1.jpg" alt="أحمد سمير" 
                                     class="avatar-img rounded-circle mb-2" width="80">
                                <h5 id="modalStudentFullName">أحمد سمير</h5>
                                <p class="text-muted">طالب طب — غير عامل</p>
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle me-1"></i> 
                                    طلب منحة 100%
                                </div>
                            </div>
                        </div>
                        <!-- Financial Assessment -->
                        <div class="card mt-3">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-chart-bar me-1"></i> التقييم المالي
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <small>القدرة على الدفع</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-danger" style="width:20%"></div>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <small>الالتزام</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-success" style="width:90%"></div>
                                    </div>
                                </div>
                                <div>
                                    <small>الإمكانيات</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-success" style="width:85%"></div>
                                    </div>
                                </div>
                                <small class="text-muted mt-2">
                                    التوصية: <strong>موافقة على منحة 50%</strong>
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Details -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">التفاصيل المالية</div>
                            <div class="card-body">
                                <table class="table">
                                    <tr><td><strong>الرسوم الكلية</strong></td><td>EGP 8,000</td></tr>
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
                                        ⚠️ الموافقة على 100% (موافقة المدير العام مطلوبة)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="decision" id="paymentPlan">
                                    <label class="form-check-label" for="paymentPlan">
                                        💳 خطة دفع (3 دفعات — بدون رسوم)
                                    </label>
                                </div>
                                <div class="mt-3">
                                    <label class="form-label">ملاحظات للمحاسبة</label>
                                    <textarea class="form-control" rows="2" 
                                              placeholder="مثال: الطالب لديه محفظة GitHub ممتازة...">طالب متميز — يُوصى بمنح 50%.</textarea>
                                </div>

                                <!-- ✅ التعديل 2: إضافة بطاقة المُوافق -->
                                <div class="alert alert-light border p-2 mt-3">
                                    <i class="fas fa-user-check me-1"></i>
                                    <strong>المُوافق:</strong> محمد سيد (مدير حسابات)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <div class="btn-group">
                    <button type="button" class="btn btn-warning" id="approveFinancialBtn">
                        <i class="fas fa-check me-1"></i> الموافقة
                    </button>
                    <button type="button" class="btn btn-outline-warning dropdown-toggle dropdown-toggle-split"
                            data-bs-toggle="dropdown">
                        <span class="visually-hidden">خيارات</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="#" id="notifyAccountingBtn">
                                <i class="fas fa-envelope me-1"></i> إشعار المحاسبة
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" id="notifyCSBtn">
                                <i class="fas fa-user-friends me-1"></i> إشعار خدمة العملاء
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Scholarship Review -->
<div class="modal fade" id="scholarshipModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-graduation-cap me-1"></i> مراجعة طلب منحة: 
                    <span id="scholarshipStudentName">سارة حسن</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-1"></i>
                    الطالبة متفوقة أكاديميًا (تقدير امتياز) — تطلب منحة 50%.
                </div>
                <div class="mb-3">
                    <label class="form-label">المستندات المرفوعة</label>
                    <ul>
                        <li><i class="fas fa-file-pdf text-success me-1"></i> كشف الدرجات</li>
                        <li><i class="fas fa-file-pdf text-success me-1"></i> شهادة التخرج</li>
                        <li><i class="fas fa-file-alt text-warning me-1"></i> خطاب دعم من أستاذ</li>
                    </ul>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="approveScholarship50" checked>
                    <label class="form-check-label" for="approveScholarship50">
                        ✅ الموافقة على منحة 50% (EGP 4,000)
                    </label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="requestMoreDocs">
                    <label class="form-check-label" for="requestMoreDocs">
                        📤 طلب مستندات إضافية (إثبات دخل، مقابلة)
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="escalateToGM">
                    <label class="form-check-label" for="escalateToGM">
                        ⚠️ تصعيد للمدير العام (للموافقة على 75%+)
                    </label>
                </div>

                <!-- ✅ التعديل 2: إضافة بطاقة المُوافق -->
                <div class="alert alert-light border p-2 mt-3">
                    <i class="fas fa-user-check me-1"></i>
                    <strong>المُوافق:</strong> محمد سيد (مدير حسابات)
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-info" id="approveScholarshipBtn">
                    <i class="fas fa-check me-1"></i> الموافقة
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
                    <i class="fas fa-bell me-1"></i> إرسال تذكير: <span id="reminderStudent">أحمد سمير</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>أنت على وشك إرسال تذكير إلى <strong>أحمد حسن (المحاسبة)</strong> بشأن:</p>
                <ul>
                    <li><strong>الطالب:</strong> <span id="reminderStudentFull">أحمد سمير</span></li>
                    <li><strong>رقم الطلب:</strong> #FIN-2025-002</li>
                    <li><strong>الوقت المتبقي:</strong> 3h 45m</li>
                </ul>
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="escalateAfter2h" checked>
                    <label class="form-check-label" for="escalateAfter2h">
                        تصعيد تلقائي للمدير العام بعد 2 ساعة من عدم الرد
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
// === Simulated Data Store ===
const escalationData = {
    1: {
        student: "محمد علي",
        agent: "ليلى محمود",
        type: "financial",
        details: "يمكنه دفع 40% فقط — يطلب خطة دفع",
        program: "Frontend Dev",
        screening: "22/25",
        amount: "8,000",
        offered: "3,200"
    },
    2: {
        student: "أحمد سمير",
        agent: "نورا عبد الرحمن",
        type: "financial",
        details: "طالب عاطل — يطلب منحة 100%",
        program: "Python Bootcamp",
        screening: "18/25",
        amount: "8,000",
        offered: "0"
    },
    5: {
        student: "سارة حسن",
        agent: "عمر حسن",
        type: "scholarship",
        details: "خريجة متفوقة — تطلب منحة 50%",
        program: "Data Science",
        screening: "24/25",
        amount: "9,000",
        offered: "4,500"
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

// === Event: Open Financial Modal ===
document.querySelectorAll('.review-escalation[data-type="financial"]').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const escalation = escalationData[id];
        if (escalation) {
            document.getElementById('modalStudentName').textContent = escalation.student;
            document.getElementById('modalStudentFullName').textContent = escalation.student;
        }
        const modal = new bootstrap.Modal(document.getElementById('financialEscalationModal'));
        modal.show();
    });
});

// === Event: Open Scholarship Modal ===
document.querySelectorAll('.review-escalation[data-type="scholarship"]').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const escalation = escalationData[id];
        if (escalation) {
            document.getElementById('scholarshipStudentName').textContent = escalation.student;
        }
        const modal = new bootstrap.Modal(document.getElementById('scholarshipModal'));
        modal.show();
    });
});

// === Event: Approve Financial ===
document.getElementById('approveFinancialBtn')?.addEventListener('click', function() {
    const student = document.getElementById('modalStudentName').textContent;
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('financialEscalationModal')).hide();
    
    // Update row in table
    const row = document.querySelector(`#escalationsTable tr[data-student="${student}"]`);
    if (row) {
        row.classList.remove('table-warning');
        row.classList.add('table-success');
        row.querySelector('.badge').className = 'badge bg-success';
        row.querySelector('.badge').textContent = 'مُعتمدة';
        row.querySelector('.btn-group').innerHTML = '<button class="btn btn-sm btn-outline-secondary" disabled>مكتمل</button>';
    }
    
    // Update counters
    document.getElementById('resolvedEscalations').textContent = 
        parseInt(document.getElementById('resolvedEscalations').textContent) + 1;
    document.getElementById('financialEscalations').textContent = 
        parseInt(document.getElementById('financialEscalations').textContent) - 1;
    
    // Show success
    showToast(`✅ تمت الموافقة على طلب ${student} — تم إرسال الإشعار لفريق المحاسبة`, 'success');
    
    // Simulate notifications
    setTimeout(() => {
        showToast(`📧 المحاسبة: تفاصيل الخطة المالية جاهزة`, 'info');
        showToast(`📧 خدمة العملاء: ملف الطالب جاهز`, 'info');
    }, 1000);
});

// === Event: Approve Scholarship ===
document.getElementById('approveScholarshipBtn')?.addEventListener('click', function() {
    const student = document.getElementById('scholarshipStudentName').textContent;
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('scholarshipModal')).hide();
    
    // Update row
    const row = document.querySelector(`#escalationsTable tr[data-student="${student}"]`);
    if (row) {
        row.classList.remove('table-info');
        row.classList.add('table-success');
        row.querySelector('.badge').className = 'badge bg-success';
        row.querySelector('.badge').textContent = 'مُعتمدة';
        row.querySelector('.btn-group').innerHTML = '<button class="btn btn-sm btn-outline-secondary" disabled>مكتمل</button>';
    }
    
    // Update counters
    document.getElementById('resolvedEscalations').textContent = 
        parseInt(document.getElementById('resolvedEscalations').textContent) + 1;
    document.getElementById('scholarshipEscalations').textContent = 
        parseInt(document.getElementById('scholarshipEscalations').textContent) - 1;
    
    showToast(`✅ تمت الموافقة على منحة ${student}`, 'success');
    setTimeout(() => showToast(`📧 الطالبة: تمت الموافقة على منحتك`, 'info'), 800);
});

// === Event: Send Reminder ===
document.getElementById('sendReminderBtn')?.addEventListener('click', function(e) {
    e.preventDefault();
    const student = document.querySelector('#escalationsTable tr[data-sla="3h 45m"] .strong')?.textContent || 'أحمد سمير';
    document.getElementById('reminderStudent').textContent = student;
    document.getElementById('reminderStudentFull').textContent = student;
    const modal = new bootstrap.Modal(document.getElementById('reminderModal'));
    modal.show();
});

document.getElementById('sendReminderConfirmBtn')?.addEventListener('click', function() {
    const student = document.getElementById('reminderStudentFull').textContent;
    bootstrap.Modal.getInstance(document.getElementById('reminderModal')).hide();
    showToast(`🔔 تم إرسال تذكير لفريق المحاسبة بشأن ${student}`, 'warning');
    // Update SLA badge
    const row = document.querySelector(`#escalationsTable tr[data-student="${student}"]`);
    if (row) {
        row.querySelector('td:nth-child(6)').innerHTML = '<span class="badge bg-info">تذكير مُرسل</span>';
    }
});

// === Event: Escalate to Manager ===
document.getElementById('escalateToManagerBtn')?.addEventListener('click', function(e) {
    e.preventDefault();
    
    // ✅ التعديل 3: تحديث الحالة فورًا في الجدول
    const urgentRow = document.querySelector('tr[data-sla="3h 45m"]');
    if (urgentRow) {
        urgentRow.querySelector('.badge').className = 'badge bg-danger';
        urgentRow.querySelector('.badge').textContent = 'مُصعّد للمدير';
        urgentRow.querySelector('.btn-group').innerHTML = `
            <button class="btn btn-sm btn-outline-secondary" disabled>تحت المراجعة</button>
        `;
        // Update counters
        document.getElementById('financialEscalations').textContent = 
            parseInt(document.getElementById('financialEscalations').textContent) - 1;
    }
    
    showToast('🆘 تم التصعيد إلى المدير العام — سيراجع الطلب خلال ساعة', 'danger');
});

// === Event: Filter ===
document.getElementById('applyFilter')?.addEventListener('click', function() {
    const type = document.getElementById('filterType').value;
    const agent = document.getElementById('filterAgent').value;
    
    document.querySelectorAll('#escalationsTable tbody tr').forEach(row => {
        const rowType = row.dataset.type;
        const rowAgent = row.dataset.agent;
        let show = true;
        
        if (type !== 'all' && rowType !== type) show = false;
        if (agent !== 'all' && rowAgent !== agent) show = false;
        
        row.style.display = show ? '' : 'none';
    });
    showToast('✅ تم تطبيق التصفية', 'info');
});

// === Event: Refresh ===
document.getElementById('refreshBtn')?.addEventListener('click', function() {
    showToast('🔄 جاري تحديث البيانات...', 'info');
    setTimeout(() => {
        showToast('✅ تم التحديث — لا توجد طلبات جديدة', 'success');
    }, 800);
});

// === Urgent Review Button ===
document.getElementById('reviewUrgentBtn')?.addEventListener('click', function() {
    const urgentRow = document.querySelector('tr[data-sla="3h 45m"]');
    if (urgentRow) {
        const btn = urgentRow.querySelector('.review-escalation');
        btn.click();
    }
});

// === Initialize ===
document.addEventListener('DOMContentLoaded', function() {
    // Set initial counts
    const total = document.querySelectorAll('#escalationsTable tbody tr').length;
    document.getElementById('totalEscalations').textContent = total;
});
</script>
@endpush