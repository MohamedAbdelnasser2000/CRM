@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('accounting.payroll') }}">إدارة الرواتب</a></li>
    <li class="breadcrumb-item active">إدارة الموظفين</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 📊 Live Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="totalEmployees">28</span></h5>
                    <small class="text-muted">إجمالي الموظفين</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">EGP <span id="totalBaseSalaries">210,000</span></h5>
                    <small>إجمالي الرواتب الأساسية</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="activeEmployees">27</span></h5>
                    <small>نشطون</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="onLeaveEmployees">1</span></h5>
                    <small>في إجازة</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔍 Controls -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                    <i class="fas fa-user-plus me-1"></i> إضافة موظف
                </button>
                <button class="btn btn-outline-secondary" id="refreshEmployeesBtn">
                    <i class="fas fa-sync-alt me-1"></i> تحديث
                </button>
            </div>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="btn-group">
                <button class="btn btn-outline-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i> تصدير
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" id="exportPdf"><i class="fas fa-file-pdf me-1"></i> PDF</a></li>
                    <li><a class="dropdown-item" href="#" id="exportExcel"><i class="fas fa-file-excel me-1"></i> Excel</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="row mb-4">
        <div class="col-md-3">
            <label class="form-label">القسم</label>
            <select class="form-select" id="filterDepartment">
                <option value="all">جميع الأقسام</option>
                <option value="instructors">المحاضرون</option>
                <option value="sales">المبيعات</option>
                <option value="cs">خدمة العملاء</option>
                <option value="ops">العمليات</option>
                <option value="tech">التقنية</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">الحالة</label>
            <select class="form-select" id="filterStatus">
                <option value="all">جميع الحالات</option>
                <option value="active">نشط</option>
                <option value="on-leave">في إجازة</option>
                <option value="inactive">معطّل</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100" id="applyFilter">
                <i class="fas fa-filter me-1"></i> تطبيق
            </button>
        </div>
    </div>

    <!-- Employees Table -->
    <div class="card">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-users-cog me-1"></i> الموظفون
            </h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="employeesTable">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>القسم</th>
                            <th>المنصب</th>
                            <th>الراتب الأساسي</th>
                            <th>البدلات</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Instructors -->
                        <tr class="table-success" data-department="instructors" data-status="active">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="د. أحمد علي" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>د. أحمد علي</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-primary">المحاضرون</span></td>
                            <td>محاضر أول — بايثون</td>
                            <td>EGP 15,000</td>
                            <td>EGP 2,500</td>
                            <td><strong class="text-success">EGP 17,500</strong></td>
                            <td><span class="badge bg-success">نشط</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-info view-employee" data-id="1">
                                        <i class="fas fa-eye me-1"></i> عرض
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning edit-employee" data-id="1">
                                        <i class="fas fa-edit me-1"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="table-success" data-department="instructors" data-status="active">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="د. سارة خليل" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>د. سارة خليل</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-primary">المحاضرون</span></td>
                            <td>محاضرة — Data Science</td>
                            <td>EGP 14,000</td>
                            <td>EGP 2,000</td>
                            <td><strong class="text-success">EGP 16,000</strong></td>
                            <td><span class="badge bg-success">نشط</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-info view-employee" data-id="2">
                                        <i class="fas fa-eye me-1"></i> عرض
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning edit-employee" data-id="2">
                                        <i class="fas fa-edit me-1"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Sales -->
                        <tr class="table-warning" data-department="sales" data-status="on-leave">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="نورا عبد الرحمن" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>نورا عبد الرحمن</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-success">المبيعات</span></td>
                            <td>وكيل مبيعات</td>
                            <td>EGP 6,000</td>
                            <td>EGP 1,200</td>
                            <td><strong class="text-success">EGP 7,200</strong></td>
                            <td><span class="badge bg-warning text-dark">في إجازة</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-info view-employee" data-id="3">
                                        <i class="fas fa-eye me-1"></i> عرض
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary return-from-leave" data-id="3">
                                        <i class="fas fa-undo me-1"></i> عودة
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- CS -->
                        <tr class="table-info" data-department="cs" data-status="active">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="محمد إبراهيم" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>محمد إبراهيم</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-info">خدمة العملاء</span></td>
                            <td>مُنسّق تسجيل</td>
                            <td>EGP 5,000</td>
                            <td>EGP 800</td>
                            <td><strong class="text-success">EGP 5,800</strong></td>
                            <td><span class="badge bg-success">نشط</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-info view-employee" data-id="4">
                                        <i class="fas fa-eye me-1"></i> عرض
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning edit-employee" data-id="4">
                                        <i class="fas fa-edit me-1"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Operations -->
                        <tr class="table-secondary" data-department="ops" data-status="inactive">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="خالد فوزي" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>خالد فوزي</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-secondary">العمليات</span></td>
                            <td>منسق جداول</td>
                            <td>EGP 5,500</td>
                            <td>EGP 0</td>
                            <td><strong class="text-muted">EGP 5,500</strong></td>
                            <td><span class="badge bg-secondary">معطّل</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    <i class="fas fa-user-slash me-1"></i> معطّل
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Department Summary -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-chart-pie me-1"></i> توزيع الموظفين حسب القسم
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="display-5 text-primary">8</div>
                            <small>محاضرون</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-success">10</div>
                            <small>مبيعات</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-info">6</div>
                            <small>خدمة عملاء</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-secondary">4</div>
                            <small>أخرى</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-money-bill-wave me-1"></i> ملخّص الرواتب الشهرية
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li><strong>الرواتب الأساسية:</strong> EGP 210,000</li>
                        <li><strong>البدلات:</strong> EGP 28,500</li>
                        <li><strong>الإجمالي:</strong> <strong class="text-success">EGP 238,500</strong></li>
                        <li><strong>متوسط الراتب:</strong> EGP 8,518</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Payroll Policy -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-file-contract me-1"></i> سياسة الرواتب
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-graduation-cap text-primary me-1"></i> المحاضرون</h6>
                    <ul class="mb-0">
                        <li>أساسي + بدل خبرة + بدل أداء</li>
                        <li>مكافأة شهرية على جودة التقييمات</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-headset text-success me-1"></i> المبيعات وخدمة العملاء</h6>
                    <ul class="mb-0">
                        <li>أساسي + عمولة على التحويلات</li>
                        <li>مكافأة على جودة المكالمات</li>
                    </ul>
                </div>
            </div>
            <div class="alert alert-light mt-3 mb-0">
                <i class="fas fa-info-circle me-1"></i>
                جميع الرواتب خاضعة لخصم 10% ضريبة دخل (لمن يزيد راتبه عن EGP 3,500)، و2% تأمين اختياري.
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Employee -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-1"></i> إضافة موظف جديد
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="empName" placeholder="مثال: د. أحمد علي">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="empEmail" placeholder="ahmed.a@example.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الهاتف</label>
                            <input type="tel" class="form-control" id="empPhone" placeholder="+2010...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">القسم <span class="text-danger">*</span></label>
                            <select class="form-select" id="empDepartment">
                                <option value="">اختر القسم...</option>
                                <option value="instructors">المحاضرون</option>
                                <option value="sales">المبيعات</option>
                                <option value="cs">خدمة العملاء</option>
                                <option value="ops">العمليات</option>
                                <option value="tech">التقنية</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">المنصب <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="empPosition" placeholder="مثال: محاضر أول">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الراتب الأساسي (EGP) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="empBaseSalary" value="5000" min="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">البدلات (EGP)</label>
                            <input type="number" class="form-control" id="empAllowances" value="0" min="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الحالة</label>
                            <select class="form-select" id="empStatus">
                                <option value="active">نشط</option>
                                <option value="on-leave">في إجازة</option>
                                <option value="inactive">معطّل</option>
                            </select>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sendWelcomeEmail" checked>
                            <label class="form-check-label" for="sendWelcomeEmail">
                                إرسال بريد ترحيبي (بتفاصيل الدخول)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-primary" id="saveEmployeeBtn">
                    <i class="fas fa-save me-1"></i> حفظ الموظف
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Employee Details -->
<div class="modal fade" id="employeeDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user me-1"></i> تفاصيل الموظف: <span id="empDetailsName">د. أحمد علي</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="avatar avatar-xl mb-3">
                            <img src="/dist/img/person.png" alt="د. أحمد علي" class="avatar-img rounded-circle">
                        </div>
                        <h5 id="empDetailsFullName">د. أحمد علي</h5>
                        <p class="text-muted" id="empDetailsPosition">محاضر أول — بايثون</p>
                        <div class="badge bg-success mb-2" id="empDetailsStatusBadge">نشط</div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-id-card me-1"></i> المعلومات الأساسية
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li><strong>القسم:</strong> <span id="empDetailsDepartment">المحاضرون</span></li>
                                    <li><strong>البريد:</strong> <span id="empDetailsEmail">ahmed.a@example.com</span></li>
                                    <li><strong>الهاتف:</strong> <span id="empDetailsPhone">+201011880064</span></li>
                                    <li><strong>تاريخ التعيين:</strong> <span id="empDetailsHireDate">1 يناير 2023</span></li>
                                    <li><strong>IBAN:</strong> <span id="empDetailsIBAN">EG12 0000 1234 5678 9012 345</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-money-bill me-1"></i> التفاصيل المالية
                            </div>
                            <div class="card-body">
                                <table class="table mb-0">
                                    <tr><td><strong>الراتب الأساسي</strong></td><td>EGP <span id="empDetailsBase">15,000</span></td></tr>
                                    <tr><td><strong>بدل خبرة</strong></td><td>EGP <span id="empDetailsExpAllowance">1,500</span></td></tr>
                                    <tr><td><strong>بدل أداء</strong></td><td>EGP <span id="empDetailsPerfAllowance">1,000</span></td></tr>
                                    <tr><td><strong>الإجمالي قبل الخصم</strong></td><td class="text-success">EGP <span id="empDetailsGross">17,500</span></td></tr>
                                    <tr><td><strong>الضريبة (10%)</strong></td><td class="text-danger">-EGP <span id="empDetailsTax">1,500</span></td></tr>
                                    <tr class="fw-bold"><td><strong>صافي الراتب</strong></td><td class="text-success">EGP <span id="empDetailsNet">16,000</span></td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-calendar-check me-1"></i> سجل الحضور والراتب
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-sm mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>الشهر</th>
                                            <th>الراتب</th>
                                            <th>الحالة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>ديسمبر 2025</td><td>EGP 16,000</td><td><span class="badge bg-success">مُصرف</span></td></tr>
                                        <tr><td>نوفمبر 2025</td><td>EGP 16,000</td><td><span class="badge bg-success">مُصرف</span></td></tr>
                                        <tr><td>أكتوبر 2025</td><td>EGP 14,500</td><td><span class="badge bg-warning text-dark">خصم غياب</span></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <i class="fas fa-file-alt me-1"></i> المستندات المطلوبة
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li><i class="fas fa-check text-success me-1"></i> عقد عمل</li>
                                    <li><i class="fas fa-check text-success me-1"></i> بطاقة ضريبية</li>
                                    <li><i class="fas fa-times text-danger me-1"></i> شهادة تأمين (مطلوب)</li>
                                    <li><i class="fas fa-check text-success me-1"></i> إقرار ضريبي</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-primary edit-employee-modal" id="editFromModalBtn">
                        <i class="fas fa-edit me-1"></i> تعديل
                    </button>
                    <button type="button" class="btn btn-outline-danger" id="terminateEmployeeBtn">
                        <i class="fas fa-user-slash me-1"></i> إنهاء الخدمة
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// === Simulated Employee Data ===
const employeeData = {
    1: {
        name: "د. أحمد علي",
        email: "ahmed.a@example.com",
        phone: "+201011880064",
        department: "المحاضرون",
        position: "محاضر أول — بايثون",
        base: "15,000",
        expAllowance: "1,500",
        perfAllowance: "1,000",
        gross: "17,500",
        tax: "1,500",
        net: "16,000",
        status: "نشط",
        iban: "EG12 0000 1234 5678 9012 345",
        hireDate: "1 يناير 2023"
    },
    2: {
        name: "د. سارة خليل",
        department: "المحاضرون",
        position: "محاضرة — Data Science",
        base: "14,000",
        gross: "16,000",
        net: "14,400",
        status: "نشط"
    },
    3: {
        name: "نورا عبد الرحمن",
        department: "المبيعات",
        position: "وكيل مبيعات",
        base: "6,000",
        gross: "7,200",
        net: "6,480",
        status: "في إجازة"
    },
    4: {
        name: "محمد إبراهيم",
        department: "خدمة العملاء",
        position: "مُنسّق تسجيل",
        base: "5,000",
        gross: "5,800",
        net: "5,220",
        status: "نشط"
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

// === View Employee ===
document.querySelectorAll('.view-employee').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const emp = employeeData[id];
        if (emp) {
            document.getElementById('empDetailsName').textContent = emp.name;
            document.getElementById('empDetailsFullName').textContent = emp.name;
            document.getElementById('empDetailsPosition').textContent = emp.position;
            document.getElementById('empDetailsDepartment').textContent = emp.department;
            document.getElementById('empDetailsEmail').textContent = emp.email || '—';
            document.getElementById('empDetailsPhone').textContent = emp.phone || '—';
            document.getElementById('empDetailsIBAN').textContent = emp.iban || '—';
            document.getElementById('empDetailsHireDate').textContent = emp.hireDate || '—';
            document.getElementById('empDetailsBase').textContent = emp.base;
            document.getElementById('empDetailsExpAllowance').textContent = emp.expAllowance || '0';
            document.getElementById('empDetailsPerfAllowance').textContent = emp.perfAllowance || '0';
            document.getElementById('empDetailsGross').textContent = emp.gross;
            document.getElementById('empDetailsTax').textContent = emp.tax || '0';
            document.getElementById('empDetailsNet').textContent = emp.net;

            const badge = document.getElementById('empDetailsStatusBadge');
            badge.textContent = emp.status;
            if (emp.status === 'نشط') {
                badge.className = 'badge bg-success';
            } else if (emp.status === 'في إجازة') {
                badge.className = 'badge bg-warning text-dark';
            } else {
                badge.className = 'badge bg-secondary';
            }
        }
        const modal = new bootstrap.Modal(document.getElementById('employeeDetailsModal'));
        modal.show();
    });
});

// === Save Employee ===
document.getElementById('saveEmployeeBtn')?.addEventListener('click', function() {
    const name = document.getElementById('empName').value;
    const email = document.getElementById('empEmail').value;
    const dept = document.getElementById('empDepartment').value;
    if (!name || !email || !dept) {
        showToast('⚠️ يرجى ملء الحقول المطلوبة', 'warning');
        return;
    }

    // Add row to table (simulated)
    const newRow = document.createElement('tr');
    newRow.className = `table-${dept === 'instructors' ? 'success' : dept === 'sales' ? 'warning' : 'info'}`;
    newRow.dataset.department = dept;
    newRow.dataset.status = 'active';
    newRow.innerHTML = `
        <td>
            <div class="d-flex align-items-center">
                <div class="avatar avatar-sm me-2">
                    <img src="/dist/img/person.png" alt="${name}" class="avatar-img rounded-circle">
                </div>
                <strong>${name}</strong>
            </div>
        </td>
        <td><span class="badge bg-${dept === 'instructors' ? 'primary' : dept === 'sales' ? 'success' : 'info'}">${dept === 'instructors' ? 'المحاضرون' : dept === 'sales' ? 'المبيعات' : 'خدمة العملاء'}</span></td>
        <td>${document.getElementById('empPosition').value}</td>
        <td>EGP ${parseInt(document.getElementById('empBaseSalary').value).toLocaleString()}</td>
        <td>EGP ${parseInt(document.getElementById('empAllowances').value).toLocaleString()}</td>
        <td><strong class="text-success">EGP ${(parseInt(document.getElementById('empBaseSalary').value) + parseInt(document.getElementById('empAllowances').value)).toLocaleString()}</strong></td>
        <td><span class="badge bg-success">نشط</span></td>
        <td>
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-info view-employee" data-id="5">
                    <i class="fas fa-eye me-1"></i> عرض
                </button>
                <button class="btn btn-sm btn-outline-warning edit-employee" data-id="5">
                    <i class="fas fa-edit me-1"></i>
                </button>
            </div>
        </td>
    `;
    document.querySelector('#employeesTable tbody').appendChild(newRow);

    // Update counts
    document.getElementById('totalEmployees').textContent = parseInt(document.getElementById('totalEmployees').textContent) + 1;
    document.getElementById('activeEmployees').textContent = parseInt(document.getElementById('activeEmployees').textContent) + 1;

    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('addEmployeeModal')).hide();
    showToast(`✅ تم إضافة ${name} بنجاح`, 'success');

    // Rebind view events
    document.querySelector('.view-employee:last-child').addEventListener('click', function() {
        // mock view
        showToast(`👁️ عرض تفاصيل ${name}`, 'info');
    });
});

// === Apply Filter ===
document.getElementById('applyFilter')?.addEventListener('click', function() {
    const dept = document.getElementById('filterDepartment').value;
    const status = document.getElementById('filterStatus').value;
    document.querySelectorAll('#employeesTable tbody tr').forEach(row => {
        const rowDept = row.dataset.department;
        const rowStatus = row.dataset.status;
        let show = true;
        if (dept !== 'all' && rowDept !== dept) show = false;
        if (status !== 'all' && rowStatus !== status) show = false;
        row.style.display = show ? '' : 'none';
    });
    showToast('✅ تم تطبيق التصفية', 'info');
});

// === Refresh ===
document.getElementById('refreshEmployeesBtn')?.addEventListener('click', function() {
    showToast('🔄 جاري تحديث بيانات الموظفين...', 'info');
    setTimeout(() => {
        showToast('✅ تم التحديث — لا توجد تغييرات جديدة', 'success');
    }, 800);
});

// === Export Buttons ===
document.getElementById('exportPdf')?.addEventListener('click', function() {
    showToast('📥 جاري إنشاء تقرير الموظفين (PDF)...', 'info');
    setTimeout(() => {
        showToast('✅ تم تنزيل تقرير الموظفين بنجاح', 'success');
    }, 1200);
});
document.getElementById('exportExcel')?.addEventListener('click', function() {
    showToast('📥 جاري تصدير بيانات الموظفين إلى Excel...', 'info');
    setTimeout(() => {
        showToast('✅ تم التصدير بنجاح', 'success');
    }, 1000);
});

// === Return from Leave ===
document.querySelectorAll('.return-from-leave').forEach(btn => {
    btn.addEventListener('click', function() {
        const row = this.closest('tr');
        row.classList.remove('table-warning');
        row.classList.add('table-success');
        row.querySelector('.badge').className = 'badge bg-success';
        row.querySelector('.badge').textContent = 'نشط';
        row.querySelector('td:last-child').innerHTML = `
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-info view-employee" data-id="${this.dataset.id}">
                    <i class="fas fa-eye me-1"></i> عرض
                </button>
                <button class="btn btn-sm btn-outline-warning edit-employee" data-id="${this.dataset.id}">
                    <i class="fas fa-edit me-1"></i>
                </button>
            </div>`;
        document.getElementById('onLeaveEmployees').textContent = '0';
        document.getElementById('activeEmployees').textContent = parseInt(document.getElementById('activeEmployees').textContent) + 1;
        showToast('✅ تم إعادة نورا عبد الرحمن إلى العمل', 'success');
    });
});

// === Initialize ===
document.addEventListener('DOMContentLoaded', function() {
    // Auto-bind new view buttons
    document.querySelectorAll('.view-employee').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const emp = employeeData[id];
            if (emp) {
                // fill modal
                document.getElementById('empDetailsName').textContent = emp.name;
                document.getElementById('empDetailsFullName').textContent = emp.name;
                document.getElementById('empDetailsPosition').textContent = emp.position;
                document.getElementById('empDetailsDepartment').textContent = emp.department;
                document.getElementById('empDetailsStatusBadge').textContent = emp.status;
                document.getElementById('empDetailsStatusBadge').className = 
                    emp.status === 'نشط' ? 'badge bg-success' : 
                    emp.status === 'في إجازة' ? 'badge bg-warning text-dark' : 'badge bg-secondary';
                const modal = new bootstrap.Modal(document.getElementById('employeeDetailsModal'));
                modal.show();
            }
        });
    });
});
</script>
@endpush