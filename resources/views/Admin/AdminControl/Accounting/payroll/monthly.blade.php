@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.dashboard') }}">الرئيسية</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.payroll') }}">إدارة الرواتب</a>

    </li>
    <li class="breadcrumb-item active">كشوف الرواتب الشهرية</li>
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
                    <h5 class="mb-1">EGP <span id="baseSalaries">210,000</span></h5>
                    <small>الرواتب الأساسية</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">EGP <span id="allowances">28,500</span></h5>
                    <small>البدلات</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">EGP <span id="totalPayroll">238,500</span></h5>
                    <small>الإجمالي المطلوب</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 🧾 Monthly Payroll Controls -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-calendar-alt me-1"></i> إعداد كشف رواتب جديد
                </div>
                <div class="card-body">
                    <div class="row align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">الشهر <span class="text-danger">*</span></label>
                            <select class="form-select" id="payrollMonth">
                                <option value="jan2026">يناير 2026</option>
                                <option value="feb2026">فبراير 2026</option>
                                <option value="mar2026">مارس 2026</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">تاريخ الصرف المتوقع</label>
                            <input type="date" class="form-control" value="2026-01-28" id="payDate">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100" id="generatePayrollBtn">
                                <i class="fas fa-calculator me-1"></i> توليد
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-lightbulb me-1"></i> ملاحظات هامة
                </div>
                <div class="card-body">
                    <ul class="mb-0 small">
                        <li>الحد الأقصى: 20 موظف/وكيل — حاليًا: <strong>18/20</strong></li>
                        <li>يجب مراجعة الرواتب قبل يوم <strong>25</strong> من كل شهر</li>
                        <li>أي تغييرات على الرواتب (ترقيات، إجازات) يجب إدخالها قبل <strong>20</strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Employee Payroll Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-info text-white">
            <h4 class="mb-0">
                <i class="fas fa-file-invoice-dollar me-1"></i> كشف رواتب: يناير 2026
            </h4>
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-light" id="selectAllBtn">
                    <i class="fas fa-check-square me-1"></i> تحديد الكل
                </button>
                <button class="btn btn-sm btn-outline-secondary" id="resetPayrollBtn">
                    <i class="fas fa-undo me-1"></i> إعادة تعيين
                </button>
                <button class="btn btn-sm btn-primary" id="finalizePayrollBtn">
                    <i class="fas fa-check-circle me-1"></i> اعتماد الكشف
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="payrollTable">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAllHeader"></th>
                            <th>الاسم</th>
                            <th>القسم</th>
                            <th>المنصب</th>
                            <th>الراتب الأساسي</th>
                            <th>البدلات</th>
                            <th>الإجمالي</th>
                            <th>الخصومات</th>
                            <th>الصافي</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Instructors -->
                        <tr data-department="instructors" data-status="active">
                            <td><input type="checkbox" class="employee-checkbox" checked></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="د. أحمد علي" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>د. أحمد علي</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-primary">المحاضرون</span></td>
                            <td>محاضر أول</td>
                            <td><input type="number" class="form-control form-control-sm base-salary" value="15000"></td>
                            <td>
                                <input type="number" class="form-control form-control-sm allowance" value="2500">
                                <small class="text-muted">خبرة + أداء</small>
                            </td>
                            <td class="fw-bold text-success gross-total">EGP 17,500</td>
                            <td>
                                <input type="number" class="form-control form-control-sm deduction" value="1750">
                                <small class="text-muted">ضريبة 10%</small>
                            </td>
                            <td class="fw-bold text-primary net-total">EGP 15,750</td>
                            <td>
                                <button class="btn btn-sm btn-outline-info view-details" data-id="1">
                                    <i class="fas fa-eye me-1"></i> تفاصيل
                                </button>
                            </td>
                        </tr>
                        <tr data-department="instructors" data-status="active">
                            <td><input type="checkbox" class="employee-checkbox" checked></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="د. سارة خليل" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>د. سارة خليل</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-primary">المحاضرون</span></td>
                            <td>محاضرة</td>
                            <td><input type="number" class="form-control form-control-sm base-salary" value="14000"></td>
                            <td>
                                <input type="number" class="form-control form-control-sm allowance" value="2000">
                                <small class="text-muted">أداء</small>
                            </td>
                            <td class="fw-bold text-success gross-total">EGP 16,000</td>
                            <td>
                                <input type="number" class="form-control form-control-sm deduction" value="1600">
                                <small class="text-muted">ضريبة 10%</small>
                            </td>
                            <td class="fw-bold text-primary net-total">EGP 14,400</td>
                            <td>
                                <button class="btn btn-sm btn-outline-info view-details" data-id="2">
                                    <i class="fas fa-eye me-1"></i> تفاصيل
                                </button>
                            </td>
                        </tr>

                        <!-- Sales -->
                        <tr data-department="sales" data-status="active">
                            <td><input type="checkbox" class="employee-checkbox" checked></td>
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
                            <td><input type="number" class="form-control form-control-sm base-salary" value="6000"></td>
                            <td>
                                <input type="number" class="form-control form-control-sm allowance" value="1200">
                                <small class="text-muted">عمولة</small>
                            </td>
                            <td class="fw-bold text-success gross-total">EGP 7,200</td>
                            <td>
                                <input type="number" class="form-control form-control-sm deduction" value="0">
                                <small class="text-muted">—</small>
                            </td>
                            <td class="fw-bold text-primary net-total">EGP 7,200</td>
                            <td>
                                <button class="btn btn-sm btn-outline-info view-details" data-id="3">
                                    <i class="fas fa-eye me-1"></i> تفاصيل
                                </button>
                            </td>
                        </tr>

                        <!-- CS -->
                        <tr data-department="cs" data-status="active">
                            <td><input type="checkbox" class="employee-checkbox" checked></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="محمد إبراهيم" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>محمد إبراهيم</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-info">خدمة العملاء</span></td>
                            <td>منسّق تسجيل</td>
                            <td><input type="number" class="form-control form-control-sm base-salary" value="5000"></td>
                            <td>
                                <input type="number" class="form-control form-control-sm allowance" value="800">
                                <small class="text-muted">أداء</small>
                            </td>
                            <td class="fw-bold text-success gross-total">EGP 5,800</td>
                            <td>
                                <input type="number" class="form-control form-control-sm deduction" value="0">
                                <small class="text-muted">—</small>
                            </td>
                            <td class="fw-bold text-primary net-total">EGP 5,800</td>
                            <td>
                                <button class="btn btn-sm btn-outline-info view-details" data-id="4">
                                    <i class="fas fa-eye me-1"></i> تفاصيل
                                </button>
                            </td>
                        </tr>

                        <!-- On Leave -->
                        <tr class="table-warning" data-department="ops" data-status="on-leave">
                            <td><input type="checkbox" class="employee-checkbox" checked></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="خالد فوزي" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>خالد فوزي</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-warning text-dark">العمليات</span></td>
                            <td>منسق جداول</td>
                            <td><input type="number" class="form-control form-control-sm base-salary" value="5500" disabled></td>
                            <td>
                                <input type="number" class="form-control form-control-sm allowance" value="0" disabled>
                                <small class="text-muted">في إجازة</small>
                            </td>
                            <td class="fw-bold text-muted gross-total">EGP 0</td>
                            <td>
                                <input type="number" class="form-control form-control-sm deduction" value="0" disabled>
                                <small class="text-muted">—</small>
                            </td>
                            <td class="fw-bold text-muted net-total">EGP 0</td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning return-from-leave" data-id="5">
                                    <i class="fas fa-undo me-1"></i> عودة
                                </button>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="4">المجموع:</td>
                            <td>EGP <span id="totalBase">45,500</span></td>
                            <td>EGP <span id="totalAllowances">6,500</span></td>
                            <td>EGP <span id="totalGross">52,000</span></td>
                            <td>EGP <span id="totalDeductions">3,350</span></td>
                            <td>EGP <span id="totalNet">48,650</span></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- 📊 Department Summary -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-users-cog me-1"></i> توزيع الموظفين حسب القسم
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="display-5 text-primary">2</div>
                            <small>محاضرون</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-success">1</div>
                            <small>مبيعات</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-info">1</div>
                            <small>خدمة عملاء</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-warning">1</div>
                            <small>عمليات</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-money-bill-wave me-1"></i> ملخّص الرواتب
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li><strong>الرواتب الأساسية:</strong> EGP 45,500</li>
                        <li><strong>البدلات:</strong> EGP 6,500</li>
                        <li><strong>الضرائب:</strong> EGP 3,350 (7.3%)</li>
                        <li><strong>الإجمالي:</strong> <strong class="text-success">EGP 48,650</strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 📜 Payroll Policy -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-file-contract me-1"></i> سياسة الرواتب الشهرية
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-graduation-cap text-primary me-1"></i> المحاضرون</h6>
                    <ul class="mb-0">
                        <li>الراتب الأساسي + بدل خبرة + بدل أداء</li>
                        <li>مكافأة شهرية على جودة التقييمات</li>
                        <li>5% ضريبة إضافية على الدخل > EGP 10,000</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-headset text-success me-1"></i> المبيعات وخدمة العملاء</h6>
                    <ul class="mb-0">
                        <li>الراتب الأساسي + عمولة على التحويلات</li>
                        <li>مكافأة على جودة المكالمات (>4.5/5)</li>
                        <li>لا خصم ضريبي لمن راتبه ≤ EGP 3,500</li>
                    </ul>
                </div>
            </div>
            <div class="alert alert-light mt-3 mb-0">
                <i class="fas fa-info-circle me-1"></i>
                جميع الرواتب تُحول إلى الحسابات البنكية تلقائيًا بتاريخ الصرف.
            </div>
        </div>
    </div>
</div>

<!-- Modal: Employee Details -->
<div class="modal fade" id="employeeDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user me-1"></i> تفاصيل الموظف: <span id="empDetailName">د. أحمد علي</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="avatar avatar-xl mb-3">
                            <img src="/dist/img/person.png" alt="د. أحمد علي" class="avatar-img rounded-circle">
                        </div>
                        <h5 id="empDetailFullName">د. أحمد علي</h5>
                        <p class="text-muted">محاضر أول — بايثون</p>
                        <div class="badge bg-success mb-2">نشط</div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-id-card me-1"></i> المعلومات الأساسية
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li><strong>القسم:</strong> المحاضرون</li>
                                    <li><strong>تاريخ التعيين:</strong> 1 يناير 2023</li>
                                    <li><strong>رقم الحساب:</strong> EG12 0000 1234 5678 9012 345</li>
                                    <li><strong>نوع العقد:</strong> دوام جزئي</li>
                                </ul>
                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-money-bill me-1"></i> التفاصيل المالية
                            </div>
                            <div class="card-body">
                                <table class="table table-sm mb-0">
                                    <tr><td><strong>الراتب الأساسي</strong></td><td>EGP 15,000</td></tr>
                                    <tr><td><strong>بدل خبرة</strong></td><td>EGP 1,500</td></tr>
                                    <tr><td><strong>بدل أداء</strong></td><td>EGP 1,000</td></tr>
                                    <tr><td><strong>الإجمالي قبل الخصم</strong></td><td class="text-success">EGP 17,500</td></tr>
                                    <tr><td><strong>الضريبة (10%)</strong></td><td class="text-danger">-EGP 1,750</td></tr>
                                    <tr class="fw-bold"><td><strong>الصافي</strong></td><td class="text-primary">EGP 15,750</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-chart-line me-1"></i> أداء الشهر
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li><strong>عدد الساعات:</strong> 48 ساعة</li>
                                    <li><strong>عدد الطلاب:</strong> 32</li>
                                    <li><strong>متوسط التقييم:</strong> 4.8/5</li>
                                    <li><strong>المكافأة:</strong> EGP 500</li>
                                </ul>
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
                <button type="button" class="btn btn-outline-primary edit-employee-modal" id="editFromModalBtn">
                    <i class="fas fa-edit me-1"></i> تعديل
                </button>
                <button type="button" class="btn btn-outline-danger" id="suspendEmployeeBtn">
                    <i class="fas fa-user-slash me-1"></i> تعليق
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// === Real-time Calculations ===
document.addEventListener('DOMContentLoaded', function() {
    // Auto-calculate when values change
    document.querySelectorAll('.base-salary, .allowance, .deduction').forEach(input => {
        input.addEventListener('input', recalculateRow);
    });

    // Select All
    document.getElementById('selectAllHeader').addEventListener('change', function() {
        const checked = this.checked;
        document.querySelectorAll('.employee-checkbox').forEach(cb => {
            cb.checked = checked;
        });
    });

    // Generate Payroll
    document.getElementById('generatePayrollBtn').addEventListener('click', function() {
        const month = document.getElementById('payrollMonth').options[document.getElementById('payrollMonth').selectedIndex].text;
        showToast(`✅ بدء توليد كشف رواتب ${month}...`, 'info');
        setTimeout(() => {
            document.querySelector('.card-header h4').textContent = `كشوف رواتب: ${month}`;
            showToast(`✅ كشف رواتب ${month} جاهز للمراجعة`, 'success');
        }, 1200);
    });

    // Finalize Payroll
    document.getElementById('finalizePayrollBtn').addEventListener('click', function() {
        const selected = document.querySelectorAll('.employee-checkbox:checked').length;
        if (selected === 0) {
            showToast('⚠️ لا توجد رواتب مختارة', 'warning');
            return;
        }
        if (!confirm(`هل أنت متأكد من اعتماد كشف الرواتب لـ ${selected} موظفًا؟`)) return;

        // Simulate approval
        document.querySelectorAll('.employee-checkbox:checked').forEach(cb => {
            const row = cb.closest('tr');
            row.classList.remove('table-warning');
            row.classList.add('table-success');
            row.querySelector('.net-total').innerHTML = `<strong class="text-success">${row.querySelector('.net-total').textContent}</strong>`;
        });
        
        showToast(`✅ كشف رواتب يناير 2026 مُعتمد — سيتم التحويل في 28 يناير`, 'success');
        setTimeout(() => {
            showToast(`📧 إشعار أُرسل إلى فريق الموارد البشرية والمحاسبة`, 'info');
        }, 800);
    });

    // View Details
    document.querySelectorAll('.view-details').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const names = {
                1: 'د. أحمد علي',
                2: 'د. سارة خليل',
                3: 'نورا عبد الرحمن',
                4: 'محمد إبراهيم',
                5: 'خالد فوزي'
            };
            document.getElementById('empDetailName').textContent = names[id];
            document.getElementById('empDetailFullName').textContent = names[id];
            const modal = new bootstrap.Modal(document.getElementById('employeeDetailsModal'));
            modal.show();
        });
    });

    // Return from Leave
    document.querySelectorAll('.return-from-leave').forEach(btn => {
        btn.addEventListener('click', function() {
            const row = btn.closest('tr');
            row.classList.remove('table-warning');
            row.querySelector('.base-salary, .allowance, .deduction').disabled = false;
            row.querySelector('.gross-total, .net-total').classList.remove('text-muted');
            row.querySelector('.gross-total').textContent = 'EGP 5,500';
            row.querySelector('.net-total').textContent = 'EGP 5,500';
            btn.outerHTML = `
                <button class="btn btn-sm btn-outline-info view-details" data-id="5">
                    <i class="fas fa-eye me-1"></i> تفاصيل
                </button>
            `;
            recalculateTotals();
            showToast('✅ خالد فوزي عاد من الإجازة وتم تفعيل راتبه', 'success');
        });
    });

    // Initial totals
    recalculateTotals();
});

// Recalculate single row
function recalculateRow() {
    const row = this.closest('tr');
    const base = parseFloat(row.querySelector('.base-salary').value) || 0;
    const allowance = parseFloat(row.querySelector('.allowance').value) || 0;
    const deduction = parseFloat(row.querySelector('.deduction').value) || 0;
    
    const gross = base + allowance;
    const net = gross - deduction;
    
    row.querySelector('.gross-total').textContent = `EGP ${gross.toLocaleString()}`;
    row.querySelector('.net-total').textContent = `EGP ${net.toLocaleString()}`;
    
    recalculateTotals();
}

// Recalculate all totals
function recalculateTotals() {
    let totalBase = 0, totalAllowances = 0, totalGross = 0, totalDeductions = 0, totalNet = 0;
    
    document.querySelectorAll('#payrollTable tbody tr').forEach(row => {
        const base = parseFloat(row.querySelector('.base-salary').value) || 0;
        const allowance = parseFloat(row.querySelector('.allowance').value) || 0;
        const deduction = parseFloat(row.querySelector('.deduction').value) || 0;
        
        totalBase += base;
        totalAllowances += allowance;
        totalGross += base + allowance;
        totalDeductions += deduction;
        totalNet += base + allowance - deduction;
    });
    
    document.getElementById('totalBase').textContent = totalBase.toLocaleString();
    document.getElementById('totalAllowances').textContent = totalAllowances.toLocaleString();
    document.getElementById('totalGross').textContent = totalGross.toLocaleString();
    document.getElementById('totalDeductions').textContent = totalDeductions.toLocaleString();
    document.getElementById('totalNet').textContent = totalNet.toLocaleString();
    
    // Update live stats
    document.getElementById('baseSalaries').textContent = totalBase.toLocaleString();
    document.getElementById('allowances').textContent = totalAllowances.toLocaleString();
    document.getElementById('totalPayroll').textContent = totalNet.toLocaleString();
}

// Helper: Show Toast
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
</script>
@endpush