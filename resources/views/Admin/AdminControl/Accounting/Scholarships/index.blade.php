@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">طلبات المنح الدراسية</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Urgent Alert (if SLA overdue) --> 
    <div class="alert alert-danger alert-dismissible fade show border-0 rounded mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
            <div>
                <strong>⚠️ طلب منحة عاجل!</strong><br>
                <small class="opacity-75">
                    سارة حسن — 2 ساعة متبقية قبل انتهاء المهلة (24 ساعة)
                </small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div> 

    <!-- 📊 Live Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="pendingScholarships">3</span></h5>
                    <small class="text-muted">قيد المراجعة</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="docsPending">1</span></h5>
                    <small>بانتظار المستندات</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="approvedScholarships">2</span></h5>
                    <small>موافق عليها</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="totalValue">EGP 12,000</span></h5>
                    <small>إجمالي القيمة</small>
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
                <option value="pending">قيد المراجعة</option>
                <option value="docs-pending">بانتظار المستندات</option>
                <option value="approved">موافق عليها</option>
                <option value="rejected">مرفوضة</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">النسبة المطلوبة</label>
            <select class="form-select" id="filterPercentage">
                <option value="all">جميع النسب</option>
                <option value="50">حتى 50%</option>
                <option value="75">حتى 75%</option>
                <option value="100">100%</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100" id="applyFilter">
                <i class="fas fa-filter me-1"></i> تطبيق
            </button>
        </div>
    </div>

    <!-- 📋 Scholarships Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-info text-white">
            <h4 class="mb-0">
                <i class="fas fa-graduation-cap me-1"></i> طلبات المنح الدراسية
            </h4>
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-light" id="refreshBtn">
                    <i class="fas fa-sync-alt me-1"></i> تحديث
                </button>
                <button class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i> تصدير
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-1"></i> PDF</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel me-1"></i> Excel</a></li>
                </ul>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="scholarshipsTable">
                    <thead>
                        <tr>
                            <th>الطلب</th>
                            <th>الطالب</th>
                            <th>التاريخ</th>
                            <th>البرنامج</th>
                            <th>النسبة المطلوبة</th>
                            <th>التقييم</th>
                            <th>المستندات</th>
                            <th>المهلة</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Urgent Pending -->
                        <tr class="table-danger" 
                            data-status="pending" 
                            data-percentage="100"
                            data-sla="2h"
                            data-student="سارة حسن"
                            data-submitted-at="2026-01-02 10:30:00">
                            <td>#SCH-2026-001</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/1.jpg" alt="سارة حسن" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>سارة حسن</strong>
                                </div>
                            </td>
                            <td>2 يناير 2026<br><small class="text-muted">10:30 م</small></td>
                            <td>Data Science</td>
                            <td><span class="badge bg-danger">100%</span></td>
                            <td>
                                <div class="progress" style="height:6px;">
                                    <div class="progress-bar bg-success" style="width:90%"></div>
                                </div>
                                <small>90/100</small>
                            </td>
                            <td><i class="fas fa-check text-success"></i></td>
                            <td><span class="badge bg-danger">2h</span><br><small class="text-muted">(10:30 م)</small></td>
                            <td><span class="badge bg-danger">قيد المراجعة</span></td>
                            <td>
                                <button class="btn btn-sm btn-warning review-scholarship" data-id="1">
                                    <i class="fas fa-eye me-1"></i> مراجعة
                                </button>
                            </td>
                        </tr>

                        <!-- Docs Pending -->
                        <tr class="table-warning" 
                            data-status="docs-pending" 
                            data-percentage="50"
                            data-sla="18h"
                            data-student="أحمد سمير"
                            data-submitted-at="2026-01-01 16:20:00">
                            <td>#SCH-2026-002</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/1.jpg" alt="أحمد سمير" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>أحمد سمير</strong>
                                </div>
                            </td>
                            <td>1 يناير 2026<br><small class="text-muted">4:20 م</small></td>
                            <td>بايثون</td>
                            <td><span class="badge bg-warning text-dark">50%</span></td>
                            <td>
                                <div class="progress" style="height:6px;">
                                    <div class="progress-bar bg-success" style="width:85%"></div>
                                </div>
                                <small>85/100</small>
                            </td>
                            <td><i class="fas fa-times text-danger"></i></td>
                            <td><span class="badge bg-warning text-dark">18h</span><br><small class="text-muted">(4:20 م)</small></td>
                            <td><span class="badge bg-warning text-dark">بانتظار المستندات</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning request-docs" data-id="2">
                                    <i class="fas fa-upload me-1"></i> طلب مستندات
                                </button>
                            </td>
                        </tr>

                        <!-- Approved -->
                        <tr class="table-success" 
                            data-status="approved" 
                            data-percentage="50"
                            data-student="محمد علي"
                            data-submitted-at="2025-12-28 09:15:00">
                            <td>#SCH-2025-098</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/3.jpg" alt="محمد علي" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>محمد علي</strong>
                                </div>
                            </td>
                            <td>28 ديسمبر 2025<br><small class="text-muted">9:15 ص</small></td>
                            <td>Frontend</td>
                            <td><span class="badge bg-success">50%</span></td>
                            <td>
                                <div class="progress" style="height:6px;">
                                    <div class="progress-bar bg-success" style="width:95%"></div>
                                </div>
                                <small>95/100</small>
                            </td>
                            <td><i class="fas fa-check text-success"></i></td>
                            <td>—</td>
                            <td><span class="badge bg-success">موافق عليها</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-success" disabled>
                                    <i class="fas fa-check me-1"></i> مكتمل
                                </button>
                            </td>
                        </tr>

                        <!-- Rejected -->
                        <tr class="table-secondary" 
                            data-status="rejected" 
                            data-percentage="75"
                            data-student="خالد إبراهيم"
                            data-submitted-at="2025-12-27 14:45:00">
                            <td>#SCH-2025-097</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/3.jpg" alt="خالد إبراهيم" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>خالد إبراهيم</strong>
                                </div>
                            </td>
                            <td>27 ديسمبر 2025<br><small class="text-muted">2:45 م</small></td>
                            <td>بايثون</td>
                            <td><span class="badge bg-secondary">75%</span></td>
                            <td>
                                <div class="progress" style="height:6px;">
                                    <div class="progress-bar bg-warning" style="width:60%"></div>
                                </div>
                                <small>60/100</small>
                            </td>
                            <td><i class="fas fa-check text-success"></i></td>
                            <td>—</td>
                            <td><span class="badge bg-secondary">مرفوضة</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary view-rejection" data-id="4">
                                    <i class="fas fa-info-circle me-1"></i> التفاصيل
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 📊 Scholarship Assessment Criteria -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-chart-bar me-1"></i> معايير التقييم
                </div>
                <div class="card-body">
                    <h6><i class="fas fa-graduation-cap text-info me-1"></i> الأكاديمي (40%)</h6>
                    <ul class="mb-2">
                        <li>التقدير الجامعي</li>
                        <li>مشاريع سابقة</li>
                        <li>اختبار القبول</li>
                    </ul>
                    <h6><i class="fas fa-hand-holding-usd text-warning me-1"></i> المالي (30%)</h6>
                    <ul class="mb-2">
                        <li>الدخل الشهري</li>
                        <li>عدد المعالين</li>
                        <li>الديون</li>
                    </ul>
                    <h6><i class="fas fa-lightbulb text-primary me-1"></i> الإمكانات (30%)</h6>
                    <ul class="mb-0">
                        <li>الشغف بالتكنولوجيا</li>
                        <li>التفاعل خلال المكالمة</li>
                        <li>خطة التطوير</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-file-contract me-1"></i> سياسة المنح
                </div>
                <div class="card-body">
                    <div class="alert alert-light mb-2">
                        <i class="fas fa-info-circle me-1"></i> <strong>حتى 50%:</strong> للمتفوقين أكاديميًا — لا يتطلب موافقة إضافية.
                    </div>
                    <div class="alert alert-warning mb-2">
                        <i class="fas fa-exclamation-triangle me-1"></i> <strong>حتى 75%:</strong> للطلاب الاستثنائيين — يتطلب موافقة رئيس قسم المبيعات + <strong>توقيع إقرار التزام</strong>.
                    </div>
                    <div class="alert alert-danger">
                        <i class="fas fa-skull me-1"></i> <strong>100%:</strong> فقط للطلاب المتميزين جدًا — يتطلب موافقة المدير العام + <strong>توقيع إقرار التزام</strong>.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Review Scholarship Request -->
<div class="modal fade" id="reviewScholarshipModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-graduation-cap me-1"></i> مراجعة طلب منحة: 
                    <span id="reviewStudentName">سارة حسن</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Student Info & Assessment -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-user me-1"></i> بيانات الطالب
                            </div>
                            <div class="card-body text-center">
                                <img src="/dist/img/2.jpg" alt="سارة حسن" 
                                     class="avatar-img rounded-circle mb-2" width="80">
                                <h5>سارة حسن</h5>
                                <p class="text-muted">Data Science — غير عاملة</p>
                                <!-- ✅ التعديل 2: إضافة رقم الطلب -->
                                <div class="badge bg-light text-dark mb-2">#SCH-2026-001</div>
                                <div class="badge bg-danger">طلب منحة 100%</div>
                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-chart-bar me-1"></i> التقييم
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <small>الأكاديمي (38/40)</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-success" style="width:95%"></div>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <small>المالي (22/30)</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-success" style="width:73%"></div>
                                    </div>
                                </div>
                                <div>
                                    <small>الإمكانيات (28/30)</small>
                                    <div class="progress" style="height:6px;">
                                        <div class="progress-bar bg-success" style="width:93%"></div>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <strong>الإجمالي: 88/100</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Request Details -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-file-alt me-1"></i> تفاصيل الطلب
                            </div>
                            <div class="card-body">
                                <h6>السبب المقدم</h6>
                                <blockquote class="blockquote bg-light p-2 rounded">
                                    <p class="mb-1">"خريجة متفوقة (تقدير امتياز) — أواجه صعوبات مالية حاليًا، وأؤمن بأن هذا البرنامج سيمكنني من بناء مستقبل مهني متميز."</p>
                                    <footer class="blockquote-footer">سارة حسن, Dec 24, 2025</footer>
                                </blockquote>
                                
                                <h6 class="mt-3">الوثائق المرفوعة</h6>
                                <ul>
                                    <li><i class="fas fa-file-pdf text-success me-1"></i> كشف الدرجات</li>
                                    <li><i class="fas fa-file-pdf text-success me-1"></i> شهادة التخرج</li>
                                    <li><i class="fas fa-file-alt text-success me-1"></i> خطاب دعم من أستاذ</li>
                                </ul>

                                <h6 class="mt-3">ملاحظات الوكيل</h6>
                                <blockquote class="blockquote bg-light p-2 rounded">
                                    <p class="mb-1">"طالبة متميزة جدًا — لديها محفظة أعمال على GitHub، وتفاعل ممتاز أثناء المكالمة. أنصح بمنح 75% كحد أدنى."</p>
                                    <footer class="blockquote-footer">نورا عبد الرحمن, Dec 24, 2025</footer>
                                </blockquote>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <i class="fas fa-tasks me-1"></i> خيارات القرار
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="decision" id="approve50" checked>
                                    <label class="form-check-label" for="approve50">
                                        ✅ <strong>الموافقة على منحة 50%</strong> (EGP 4,000)
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="decision" id="approve75">
                                    <label class="form-check-label" for="approve75">
                                        ✅ <strong>الموافقة على منحة 75%</strong> (EGP 6,000) — يحتاج موافقة رئيس المبيعات
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="decision" id="approve100">
                                    <label class="form-check-label" for="approve100">
                                        ✅ <strong>الموافقة على منحة 100%</strong> (EGP 8,000) — يحتاج موافقة المدير العام
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="decision" id="reject">
                                    <label class="form-check-label" for="reject">
                                        ❌ <strong>الرفض</strong> — لا تتوافق مع سياسة المنح
                                    </label>
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">ملاحظات للمحاسبة</label>
                                    <textarea class="form-control" rows="2" 
                                              placeholder="اكتب سبب القرار...">طالبة متميزة أكاديميًا — أوصي بمنح 75% مع طلب خطاب دعم إضافي.</textarea>
                                </div>
                            </div>

                            <div class="card-footer bg-light">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-lightbulb me-1"></i> 
                                    <strong>توصية آلية:</strong> التقييم 88/100 — مناسب لمنحة حتى 75%.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <div class="btn-group">
                    <button type="button" class="btn btn-warning" id="approveScholarshipBtn">
                        <i class="fas fa-check me-1"></i> الموافقة
                    </button>
                    <button type="button" class="btn btn-outline-warning dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                        <span class="visually-hidden">خيارات</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" id="notifySalesManager">
                            <i class="fas fa-envelope me-1"></i> إشعار رئيس المبيعات
                        </a></li>
                        <li><a class="dropdown-item" href="#" id="notifyGm">
                            <i class="fas fa-envelope me-1"></i> إشعار المدير العام
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Commitment Agreement (for 75% or 100%) -->
<div class="modal fade" id="commitmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-signature me-1"></i> إقرار التزام — منحة 75% أو 100%
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light border">
                    <p class="mb-0">
                        <strong>أقر أنا/ـي</strong> <span id="studentNameInAgreement">سارة حسن</span>، بأنني تلقيت منحة دراسية بنسبة <span id="scholarshipPercentage">100%</span> من قيمة البرنامج (<span id="programValue">EGP 8,000</span>).  
                    </p>
                    <p class="mt-2 mb-0">
                        <strong>وأتعهد بما يلي:</strong>
                    </p>
                    <ul class="mt-2 mb-0">
                        <li>إكمال البرنامج بنجاح وعدم الانسحاب إلا لأسباب قهرية.</li>
                        <li>في حالة الانسحاب لأي سبب (عدا الوفاة أو عذر طبي معتمد)، ألتزم بسداد <strong>50%</strong> من القيمة الممنوحة كمنحة.</li>
                        <li>القيمة المستردة = 50% × (النسبة الممنوحة × قيمة البرنامج).</li>
                    </ul>
                </div>

                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="agreeCheckbox" required>
                    <label class="form-check-label" for="agreeCheckbox">
                        <strong>أوافق على الشروط أعلاه، وأتحمل المسئولية القانونية في حالة المخالفة.</strong>
                    </label>
                </div>

                <div class="mt-3">
                    <label class="form-label">التوقيع الإلكتروني</label>
                    <input type="text" class="form-control" id="signatureInput" placeholder="اكتب اسمك الكامل كما في بطاقة الرقم القومي" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" id="confirmCommitmentBtn" disabled>
                    <i class="fas fa-check me-1"></i> تأكيد الالتزام
                </button>
            </div>
        </div>
    </div>
</div>

<!-- باقي المودالز (requestDocsModal, rejectionReasonModal) كما هم — بدون تعديل -->
<!-- Modal: Request Documents -->
<div class="modal fade" id="requestDocsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-upload me-1"></i> طلب مستندات: <span id="docsStudentName">أحمد سمير</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>أنت على وشك إرسال طلب مستندات إضافية لـ <strong>أحمد سمير</strong>:</p>
                <ul>
                    <li><strong>المستندات المطلوبة:</strong></li>
                    <li>كشف درجات معتمد</li>
                    <li>إثبات دخل (إقرار ضريبي أو كشف حساب)</li>
                    <li>خطاب توصية من أستاذ</li>
                </ul>
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="escalate72h" checked>
                    <label class="form-check-label" for="escalate72h">
                        تصعيد تلقائي للمدير العام بعد 72 ساعة من عدم الرد
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-warning" id="sendDocsRequestBtn">
                    <i class="fas fa-paper-plane me-1"></i> إرسال الطلب
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Rejection Reason -->
<div class="modal fade" id="rejectionReasonModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-1"></i> سبب الرفض: خالد إبراهيم
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light">
                    <i class="fas fa-ban text-danger me-1"></i>
                    <strong>الطلب مرفوض</strong> وفقًا لسياسة المنح.
                </div>
                <h6>السبب المفصل</h6>
                <p>الطالب حصل على تقييم 60/100 فقط، ولا يستوفي الحد الأدنى (75/100) لمنح 75%. التقييم الأكاديمي مقبول (25/40)، لكن التقييم المالي ضعيف (15/30) والتقييم الشخصي متوسط (20/30).</p>
                <h6 class="mt-3">الإجراء الموصى به</h6>
                <ul>
                    <li>عرض خطة دفع ميسرة (3 أقساط)</li>
                    <li>تقديم دعم أكاديمي مجاني</li>
                    <li>إعادة تقييم بعد تحسين الملف</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Toast Container -->
<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

@endsection

@push('scripts')
<script>
// === Simulated Scholarship Data ===
const scholarshipData = {
    1: {
        student: "سارة حسن",
        program: "Data Science",
        percentage: "100%",
        score: 88,
        docs: true,
        programValue: 8000
    },
    2: {
        student: "أحمد سمير",
        program: "بايثون",
        percentage: "50%",
        score: 85,
        docs: false,
        programValue: 8000
    },
    4: {
        student: "خالد إبراهيم",
        program: "بايثون",
        percentage: "75%",
        score: 60,
        programValue: 8000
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

// === Event: Review Scholarship ===
document.querySelectorAll('.review-scholarship').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const scholarship = scholarshipData[id];
        document.getElementById('reviewStudentName').textContent = scholarship.student;
        const modal = new bootstrap.Modal(document.getElementById('reviewScholarshipModal'));
        modal.show();
    });
});

// === Event: Approve Scholarship ===
document.getElementById('approveScholarshipBtn')?.addEventListener('click', function() {
    const student = document.getElementById('reviewStudentName').textContent;
    const scholarship = Object.values(scholarshipData).find(s => s.student === student);
    
    // Check if 75% or 100% → show commitment modal
    const selectedOption = document.querySelector('input[name="decision"]:checked');
    if (selectedOption && (selectedOption.id === 'approve75' || selectedOption.id === 'approve100')) {
        // Open commitment modal
        document.getElementById('studentNameInAgreement').textContent = student;
        document.getElementById('scholarshipPercentage').textContent = selectedOption.id === 'approve75' ? '75%' : '100%';
        document.getElementById('programValue').textContent = `EGP ${scholarship.programValue}`;
        
        const modal = new bootstrap.Modal(document.getElementById('commitmentModal'));
        modal.show();
        
        // Handle agreement
        document.getElementById('agreeCheckbox').addEventListener('change', function() {
            document.getElementById('confirmCommitmentBtn').disabled = !this.checked;
        });
        
        document.getElementById('confirmCommitmentBtn').onclick = function() {
            const signature = document.getElementById('signatureInput').value;
            if (!signature) {
                showToast('⚠️ يرجى إدخال التوقيع الإلكتروني', 'warning');
                return;
            }
            
            // Close modals
            bootstrap.Modal.getInstance(document.getElementById('commitmentModal')).hide();
            bootstrap.Modal.getInstance(document.getElementById('reviewScholarshipModal')).hide();
            
            // Update row
            const row = document.querySelector(`#scholarshipsTable tr[data-student="${student}"]`);
            if (row) {
                row.classList.remove('table-danger');
                row.classList.add('table-success');
                row.querySelector('td:nth-child(9)').innerHTML = '<span class="badge bg-success">موافق عليها</span>';
                row.querySelector('td:nth-child(10)').innerHTML = `
                    <button class="btn btn-sm btn-outline-success" disabled>
                        <i class="fas fa-check me-1"></i> مكتمل
                    </button>`;
            }
            
            // Update counters
            document.getElementById('pendingScholarships').textContent = 
                parseInt(document.getElementById('pendingScholarships').textContent) - 1;
            document.getElementById('approvedScholarships').textContent = 
                parseInt(document.getElementById('approvedScholarships').textContent) + 1;
            const totalValue = parseInt(document.getElementById('totalValue').textContent.replace(/[^0-9]/g, ''));
            document.getElementById('totalValue').textContent = `EGP ${totalValue + (selectedOption.id === 'approve75' ? 6000 : 8000)}`;
            
            showToast(`✅ تمت الموافقة على منحة ${selectedOption.id === 'approve75' ? '75%' : '100%'} لـ ${student}`, 'success');
            setTimeout(() => {
                showToast(`📧 تم حفظ الإقرار الإلكتروني — الطلب مكتمل`, 'info');
            }, 1000);
        };
        
        return;
    }
    
    // For 50% or reject — proceed normally
    bootstrap.Modal.getInstance(document.getElementById('reviewScholarshipModal')).hide();
    
    // Update row
    const row = document.querySelector(`#scholarshipsTable tr[data-student="${student}"]`);
    if (row) {
        row.classList.remove('table-danger');
        row.classList.add('table-success');
        row.querySelector('td:nth-child(9)').innerHTML = '<span class="badge bg-success">موافق عليها</span>';
        row.querySelector('td:nth-child(10)').innerHTML = `
            <button class="btn btn-sm btn-outline-success" disabled>
                <i class="fas fa-check me-1"></i> مكتمل
            </button>`;
    }
    
    // Update counters
    document.getElementById('pendingScholarships').textContent = 
        parseInt(document.getElementById('pendingScholarships').textContent) - 1;
    document.getElementById('approvedScholarships').textContent = 
        parseInt(document.getElementById('approvedScholarships').textContent) + 1;
    document.getElementById('totalValue').textContent = 'EGP 16,000';
    
    showToast(`✅ تمت الموافقة على منحة لـ ${student}`, 'success');
    setTimeout(() => {
        showToast(`📧 تم إرسال التفاصيل لفريق خدمة العملاء`, 'info');
    }, 1000);
});

// === Event: Request Documents ===
document.querySelectorAll('.request-docs').forEach(btn => {
    btn.addEventListener('click', function() {
        const student = this.closest('tr').querySelector('strong').textContent;
        document.getElementById('docsStudentName').textContent = student;
        const modal = new bootstrap.Modal(document.getElementById('requestDocsModal'));
        modal.show();
    });
});

// === Event: Send Docs Request ===
document.getElementById('sendDocsRequestBtn')?.addEventListener('click', function() {
    const student = document.getElementById('docsStudentName').textContent;
    bootstrap.Modal.getInstance(document.getElementById('requestDocsModal')).hide();
    
    // Update row
    const row = document.querySelector(`#scholarshipsTable tr[data-student="${student}"]`);
    if (row) {
        row.querySelector('td:nth-child(7)').innerHTML = '<i class="fas fa-spinner fa-pulse text-warning"></i>';
        row.querySelector('td:nth-child(9)').innerHTML = '<span class="badge bg-info">طلب مستندات</span>';
    }
    
    showToast(`📤 تم إرسال طلب المستندات لـ ${student}`, 'warning');
});

// === Event: View Rejection Reason ===
document.querySelectorAll('.view-rejection').forEach(btn => {
    btn.addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('rejectionReasonModal'));
        modal.show();
    });
});

// === Event: Apply Filter ===
document.getElementById('applyFilter')?.addEventListener('click', function() {
    const status = document.getElementById('filterStatus').value;
    const percentage = document.getElementById('filterPercentage').value;
    
    document.querySelectorAll('#scholarshipsTable tbody tr').forEach(row => {
        const rowStatus = row.dataset.status;
        const rowPercentage = row.dataset.percentage;
        let show = true;
        
        if (status !== 'all' && rowStatus !== status) show = false;
        if (percentage !== 'all' && parseInt(rowPercentage) > parseInt(percentage)) show = false;
        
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

// === Initialize ===
document.addEventListener('DOMContentLoaded', function() {
    const hasUrgent = document.querySelectorAll('.table-danger').length > 0;
    window.hasUrgentScholarships = hasUrgent;
});
</script>
@endpush