@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">استرداد الأموال</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Urgent Alert (if overdue) --> 
    <div class="alert alert-danger alert-dismissible fade show border-0 rounded mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
            <div>
                <strong>⚠️ طلب استرداد عاجل!</strong><br>
                <small class="opacity-75">
                    أحمد سمير — 3 أيام متبقية قبل انتهاء المهلة (7 أيام)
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
                    <h5 class="mb-1"><span id="pendingRefunds">3</span></h5>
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
                    <h5 class="mb-1"><span id="approvedRefunds">2</span></h5>
                    <small>موافق عليها</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="rejectedRefunds">1</span></h5>
                    <small>مرفوضة</small>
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
            <label class="form-label">السبب</label>
            <select class="form-select" id="filterReason">
                <option value="all">جميع الأسباب</option>
                <option value="cancellation">إلغاء الالتحاق</option>
                <option value="medical">ظروف صحية</option>
                <option value="academic">صعوبات أكاديمية</option>
                <option value="financial">ظروف مالية</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100" id="applyFilter">
                <i class="fas fa-filter me-1"></i> تطبيق
            </button>
        </div>
    </div>

    <!-- 📋 Refunds Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-info text-white">
            <h4 class="mb-0">
                <i class="fas fa-hand-holding-usd me-1"></i> طلبات استرداد الأموال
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
                <table class="table table-striped" id="refundsTable">
                    <thead>
                        <tr>
                            <th>الحالة</th>
                            <th>الطالب</th>
                            <th>البرنامج</th>
                            <th>تاريخ البدء</th>
                            <th>المبلغ المدفوع</th>
                            <th>السبب</th>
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
                            data-reason="cancellation"
                            data-days="3"
                            data-student="أحمد سمير"
                            data-start-date="20 ديسمبر 2025">
                            <td>#REF-2026-001</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="أحمد سمير" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>أحمد سمير</strong>
                                </div>
                            </td>
                            <td>بايثون</td>
                            <td>20 ديسمبر 2025</td>
                            <td><strong class="text-danger">EGP 2,400</strong></td>
                            <td><span class="badge bg-danger">إلغاء الالتحاق</span></td>
                            <td><i class="fas fa-check text-success"></i></td>
                            <td><span class="badge bg-danger">3 أيام</span></td>
                            <td><span class="badge bg-danger">قيد المراجعة</span></td>
                            <td>
                                <button class="btn btn-sm btn-warning review-refund" data-id="1">
                                    <i class="fas fa-eye me-1"></i> مراجعة
                                </button>
                            </td>
                        </tr>

                        <!-- Docs Pending -->
                        <tr class="table-warning" 
                            data-status="docs-pending" 
                            data-reason="medical"
                            data-days="5"
                            data-student="سارة حسن"
                            data-start-date="15 ديسمبر 2025">
                            <td>#REF-2026-002</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="سارة حسن" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>سارة حسن</strong>
                                </div>
                            </td>
                            <td>Data Science</td>
                            <td>15 ديسمبر 2025</td>
                            <td><strong class="text-warning">EGP 3,200</strong></td>
                            <td><span class="badge bg-warning text-dark">ظروف صحية</span></td>
                            <td><i class="fas fa-times text-danger"></i></td>
                            <td><span class="badge bg-warning text-dark">5 أيام</span></td>
                            <td><span class="badge bg-warning text-dark">بانتظار المستندات</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning request-docs" data-id="2">
                                    <i class="fas fa-upload me-1"></i> طلب مستندات
                                </button>
                            </td>
                        </tr>

                        <!-- Approved (Now requires receipt upload) -->
                        <tr class="table-info" 
                            data-status="approved" 
                            data-reason="academic"
                            data-student="محمد علي"
                            data-start-date="10 ديسمبر 2025">
                            <td>#REF-2026-003</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="محمد علي" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>محمد علي</strong>
                                </div>
                            </td>
                            <td>Frontend</td>
                            <td>10 ديسمبر 2025</td>
                            <td><strong class="text-info">EGP 1,800</strong></td>
                            <td><span class="badge bg-success">صعوبات أكاديمية</span></td>
                            <td><i class="fas fa-check text-success"></i></td>
                            <td>—</td>
                            <td><span class="badge bg-info">قيد التحويل</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary upload-receipt" data-id="3">
                                    <i class="fas fa-file-upload me-1"></i> رفع إيصال
                                </button>
                            </td>
                        </tr>

                        <!-- Rejected -->
                        <tr class="table-secondary" 
                            data-status="rejected" 
                            data-reason="financial"
                            data-student="خالد إبراهيم"
                            data-start-date="5 ديسمبر 2025">
                            <td>#REF-2026-004</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="خالد إبراهيم" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>خالد إبراهيم</strong>
                                </div>
                            </td>
                            <td>بايثون</td>
                            <td>5 ديسمبر 2025</td>
                            <td><strong class="text-muted">EGP 3,200</strong></td>
                            <td><span class="badge bg-secondary">ظروف مالية</span></td>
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

    <!-- 📜 Refund Policy -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-file-contract me-1"></i> سياسة استرداد الأموال
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-times-circle text-danger me-1"></i> الإلغاء خلال 7 أيام</h6>
                    <ul class="mb-0">
                        <li><strong>قبل بدء البرنامج:</strong> استرداد 100%</li>
                        <li><strong>خلال الأسبوع الأول (≤7 أيام من <u>تاريخ البدء</u>):</strong> استرداد 80%</li>
                        <li><strong>بعد الأسبوع الأول:</strong> استرداد 50% (بحد أقصى)</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-heartbeat text-warning me-1"></i> الظروف الاستثنائية</h6>
                    <ul class="mb-0">
                        <li><strong>طبية:</strong> مستند طبي معتمد — 100% استرداد</li>
                        <li><strong>أكاديمية:</strong> تقرير أكاديمي — 75% استرداد</li>
                        <li><strong>وفاة:</strong> 100% استرداد</li>
                    </ul>
                </div>
            </div>
            <div class="alert alert-light mb-0 mt-3">
                <i class="fas fa-clock me-1"></i> جميع الطلبات يجب مراجعتها خلال <strong>7 أيام</strong> من الاستلام.
            </div>
        </div>
    </div>
</div>

<!-- Modal: Review Refund Request -->
<div class="modal fade" id="reviewRefundModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-hand-holding-usd me-1"></i> مراجعة طلب استرداد: 
                    <span id="reviewStudentName">أحمد سمير</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Student Info -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-user me-1"></i> بيانات الطالب
                            </div>
                            <div class="card-body text-center">
                                <img src="/dist/img/person.png" alt="أحمد سمير" 
                                     class="avatar-img rounded-circle mb-2" width="80">
                                <h5>أحمد سمير</h5>
                                <p class="text-muted">بايثون — دفع 3,200</p>
                                <!-- ✅ التعديل 2: إضافة رقم الحالة -->
                                <div class="badge bg-light text-dark mb-2">#REF-2026-001</div>
                                <div class="badge bg-danger">إلغاء الالتحاق</div>
                            </div>
                        </div>
                        <!-- Refund Calculation -->
                        <div class="card mt-3">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-calculator me-1"></i> حساب الاسترداد
                            </div>
                            <div class="card-body">
                                <table class="table table-sm mb-0">
                                    <tr><td>تاريخ بدء البرنامج</td><td><strong>20 ديسمبر 2025</strong></td></tr>
                                    <tr><td>اليوم الحالي</td><td>2 يناير 2026 (13 يومًا)</td></tr>
                                    <tr><td>المبلغ المدفوع</td><td>EGP 3,200</td></tr>
                                    <tr><td>الاسترداد (75%)</td><td class="text-success">EGP 2,400</td></tr>
                                    <tr><td class="fw-bold">المتبقي</td><td class="fw-bold text-danger">EGP 800</td></tr>
                                </table>
                                <small class="text-muted mt-2">السبب: تجاوز الأسبوع الأول (13 > 7 أيام)</small>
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
                                    <p class="mb-1">"قررت عدم الاستمرار في البرنامج بسبب التزامات عائلية طارئة."</p>
                                    <footer class="blockquote-footer">أحمد سمير, Dec 24, 2025</footer>
                                </blockquote>
                                
                                <h6 class="mt-3">الوثائق المرفوعة</h6>
                                <ul>
                                    <li><i class="fas fa-file-pdf text-success me-1"></i> إيصال دفع</li>
                                    <li><i class="fas fa-file-alt text-success me-1"></i> طلب إلكتروني</li>
                                </ul>

                                <h6 class="mt-3">سجل المتابعة</h6>
                                <ul class="small">
                                    <li><strong>Dec 24, 10:30:</strong> تم استلام الطلب من الطالب</li>
                                    <li><strong>Dec 25, 14:20:</strong> مراجعة أولية من فريق خدمة العملاء</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <i class="fas fa-tasks me-1"></i> خيارات القرار
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="decision" id="approve75" checked>
                                    <label class="form-check-label" for="approve75">
                                        ✅ <strong>الموافقة على استرداد 75%</strong> (EGP 2,400)
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="decision" id="approve100">
                                    <label class="form-check-label" for="approve100">
                                        ✅ <strong>الموافقة على استرداد 100%</strong> (EGP 3,200) — ظروف استثنائية
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="decision" id="reject">
                                    <label class="form-check-label" for="reject">
                                        ❌ <strong>الرفض</strong> — لا يتوافق مع سياسة الاسترداد
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="decision" id="requestDocs">
                                    <label class="form-check-label" for="requestDocs">
                                        📤 <strong>طلب مستندات إضافية</strong>
                                    </label>
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">ملاحظات للمحاسبة</label>
                                    <textarea class="form-control" rows="2" 
                                              placeholder="اكتب سبب القرار...">الطالب بدأ في 20 ديسمبر — اليوم 2 يناير (13 يومًا). موافقة على 75% وفق البند 2.3</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <div class="btn-group">
                    <button type="button" class="btn btn-warning" id="approveRefundBtn">
                        <i class="fas fa-check me-1"></i> الموافقة
                    </button>
                    <button type="button" class="btn btn-outline-warning dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                        <span class="visually-hidden">خيارات</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" id="notifyAccountingRefund">
                            <i class="fas fa-envelope me-1"></i> إشعار المحاسبة
                        </a></li>
                        <li><a class="dropdown-item" href="#" id="notifyCSRefund">
                            <i class="fas fa-user-friends me-1"></i> إشعار خدمة العملاء
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Upload Receipt -->
<div class="modal fade" id="uploadReceiptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-upload me-1"></i> رفع إيصال تحويل: 
                    <span id="uploadStudentName">محمد علي</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-1"></i>
                    يُرجى رفع إيصال تحويل بنكي أو فوري يُثبت استلام الطالب للمبلغ.
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم الحالة</label>
                    <input type="text" class="form-control" value="#REF-2026-003" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">المبلغ المسترد</label>
                    <div class="input-group">
                        <span class="input-group-text">EGP</span>
                        <input type="text" class="form-control" value="1,800" disabled>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">إثبات التحويل <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" id="receiptFile" accept="image/*,.pdf" required>
                    <div class="form-text">PDF أو صورة (حتى 5MB)</div>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="notifyStudent" checked>
                    <label class="form-check-label" for="notifyStudent">
                        إرسال إشعار للطالب
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-primary" id="confirmUploadBtn">
                    <i class="fas fa-check me-1"></i> تأكيد الرفع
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
                    <i class="fas fa-upload me-1"></i> طلب مستندات: <span id="docsStudentName">سارة حسن</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>أنت على وشك إرسال طلب مستندات إضافية لـ <strong>سارة حسن</strong>:</p>
                <ul>
                    <li><strong>المستندات المطلوبة:</strong></li>
                    <li>تقرير طبي معتمد من جهة حكومية</li>
                    <li>خطاب من الجامعة (إن وجد)</li>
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
                    <strong>الطلب مرفوض</strong> وفقًا لسياسة الاسترداد.
                </div>
                <h6>السبب المفصل</h6>
                <p>الطالب طلب الاسترداد لأسباب مالية بعد بدء البرنامج في <strong>5 ديسمبر 2025</strong> (28 يومًا)، ولا تتوافق الحالة مع أي بند من البنود الاستثنائية (طبية، أكاديمية، وفاة). وفقًا للبند 2.3: "لا يُسترد أكثر من 50% بعد الأسبوع الأول، ولا تُقبل أسباب مالية كمبرر للاسترداد الكامل."</p>
                <h6 class="mt-3">الإجراء الموصى به</h6>
                <ul>
                    <li>عرض خطة دفع ميسرة (3 أقساط)</li>
                    <li>تقديم دعم أكاديمي مجاني</li>
                    <li>إعادة تقييم بعد أسبوع</li>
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
// === Simulated Data ===
const refundData = {
    1: {
        student: "أحمد سمير",
        program: "بايثون",
        paid: "3,200",
        reason: "إلغاء الالتحاق",
        docs: true,
        days: 3,
        startDate: "20 ديسمبر 2025"
    },
    2: {
        student: "سارة حسن",
        program: "Data Science",
        paid: "3,600",
        reason: "ظروف صحية",
        docs: false,
        days: 5,
        startDate: "15 ديسمبر 2025"
    },
    3: {
        student: "محمد علي",
        program: "Frontend",
        paid: "2,400",
        reason: "صعوبات أكاديمية",
        docs: true,
        startDate: "10 ديسمبر 2025"
    },
    4: {
        student: "خالد إبراهيم",
        program: "بايثون",
        paid: "3,200",
        reason: "ظروف مالية",
        docs: true,
        startDate: "5 ديسمبر 2025"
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

// === Event: Review Refund ===
document.querySelectorAll('.review-refund').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const refund = refundData[id];
        document.getElementById('reviewStudentName').textContent = refund.student;
        const modal = new bootstrap.Modal(document.getElementById('reviewRefundModal'));
        modal.show();
    });
});

// === Event: Approve Refund ===
document.getElementById('approveRefundBtn')?.addEventListener('click', function() {
    const student = document.getElementById('reviewStudentName').textContent;
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('reviewRefundModal')).hide();
    
    // Update row status
    const row = document.querySelector(`#refundsTable tr[data-student="${student}"]`);
    if (row) {
        row.classList.remove('table-danger');
        row.classList.add('table-info');
        row.querySelector('td:nth-child(9)').innerHTML = '<span class="badge bg-info">قيد التحويل</span>';
        row.querySelector('td:nth-child(10)').innerHTML = `
            <button class="btn btn-sm btn-primary upload-receipt" data-id="1">
                <i class="fas fa-file-upload me-1"></i> رفع إيصال
            </button>`;
    }
    
    // Update counters
    document.getElementById('pendingRefunds').textContent = 
        parseInt(document.getElementById('pendingRefunds').textContent) - 1;
    document.getElementById('approvedRefunds').textContent = 
        parseInt(document.getElementById('approvedRefunds').textContent) + 1;
    
    showToast(`✅ تمت الموافقة على استرداد EGP 2,400 لـ ${student} — بانتظار رفع الإيصال`, 'success');
    setTimeout(() => {
        showToast(`📧 تم إرسال التفاصيل لفريق المحاسبة`, 'info');
    }, 1000);
});

// === Event: Upload Receipt ===
document.querySelectorAll('.upload-receipt').forEach(btn => {
    btn.addEventListener('click', function() {
        const student = this.closest('tr').querySelector('strong').textContent;
        document.getElementById('uploadStudentName').textContent = student;
        const modal = new bootstrap.Modal(document.getElementById('uploadReceiptModal'));
        modal.show();
    });
});

// === Event: Confirm Upload ===
document.getElementById('confirmUploadBtn')?.addEventListener('click', function() {
    const student = document.getElementById('uploadStudentName').textContent;
    const file = document.getElementById('receiptFile').files[0];
    
    if (!file) {
        showToast('⚠️ يرجى رفع إثبات التحويل', 'warning');
        return;
    }
    
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('uploadReceiptModal')).hide();
    
    // Update row
    const row = document.querySelector(`#refundsTable tr[data-student="${student}"]`);
    if (row) {
        row.classList.remove('table-info');
        row.classList.add('table-success');
        row.querySelector('td:nth-child(9)').innerHTML = '<span class="badge bg-success">تم التحويل</span>';
        row.querySelector('td:nth-child(10)').innerHTML = `
            <button class="btn btn-sm btn-outline-success" disabled>
                <i class="fas fa-check me-1"></i> مكتمل
            </button>`;
    }
    
    showToast(`✅ تم رفع إيصال تحويل لـ ${student} — الطلب مكتمل`, 'success');
    setTimeout(() => showToast(`📧 ${student}: تم تحويل المبلغ — تحقق من حسابك`, 'info'), 800);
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
    const row = document.querySelector(`#refundsTable tr[data-student="${student}"]`);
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
    const reason = document.getElementById('filterReason').value;
    
    document.querySelectorAll('#refundsTable tbody tr').forEach(row => {
        const rowStatus = row.dataset.status;
        const rowReason = row.dataset.reason;
        let show = true;
        
        if (status !== 'all' && rowStatus !== status) show = false;
        if (reason !== 'all' && rowReason !== reason) show = false;
        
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
</script>
@endpush