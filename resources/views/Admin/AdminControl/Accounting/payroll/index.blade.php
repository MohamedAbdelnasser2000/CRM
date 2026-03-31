@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">إدارة الرواتب</li>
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
                    <h5 class="mb-1">EGP <span id="totalPayroll">142,000</span></h5>
                    <small>إجمالي الرواتب الشهرية</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="pendingPayroll">1</span></h5>
                    <small>مستحقات لم تُصرف</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">Dec 2025</h5>
                    <small>آخر صرف</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newPayrollModal">
                    <i class="fas fa-plus-circle me-1"></i> إنشاء كشوف رواتب
                </button>
                <button class="btn btn-outline-secondary" id="viewEmployeesBtn">
                    <i class="fas fa-users me-1"></i> إدارة الموظفين
                </button>
            </div>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-outline-success" id="exportPayrollBtn">
                <i class="fas fa-file-export me-1"></i> تصدير كشوفات 2025
            </button>
        </div>
    </div>

    <!-- 📅 Monthly Payroll History -->
    <div class="card">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-file-invoice-dollar me-1"></i> سجل الرواتب الشهرية
            </h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="payrollTable">
                    <thead>
                        <tr>
                            <th>الشهر</th>
                            <th>الموظفون</th>
                            <th>إجمالي الرواتب</th>
                            <th>الضرائب</th>
                            <th>الصافي</th>
                            <th>تاريخ الصرف</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <td>Dec 2025</td>
                            <td>28</td>
                            <td>EGP 142,000</td>
                            <td>EGP 14,200</td>
                            <td><strong class="text-success">EGP 127,800</strong></td>
                            <td>Dec 28, 2025</td>
                            <td><span class="badge bg-success">مُصرف</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-info view-invoice" data-month="dec2025">
                                    <i class="fas fa-eye me-1"></i> عرض
                                </button>
                            </td>
                        </tr>
                        <tr class="table-warning">
                            <td>Jan 2026</td>
                            <td>28</td>
                            <td>EGP 142,000</td>
                            <td>EGP 14,200</td>
                            <td><strong class="text-success">EGP 127,800</strong></td>
                            <td>—</td>
                            <td><span class="badge bg-warning text-dark">قيد الإعداد</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-warning finalize-payroll" data-month="jan2026">
                                        <i class="fas fa-check me-1"></i> اعتماد
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                                        <span class="visually-hidden">خيارات</span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item edit-payroll" href="#">تعديل</a></li>
                                        <li><a class="dropdown-item view-details" href="#">التفاصيل</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 📜 Payroll Policy -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-file-contract me-1"></i> سياسة الرواتب
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-calendar-check text-success me-1"></i> مواعيد الصرف</h6>
                    <ul class="mb-0">
                        <li>يوم 28 من كل شهر (أو أول يوم عمل تالي)</li>
                        <li>يُرسل إشعار للموظفين قبل 3 أيام</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-percentage text-warning me-1"></i> الاقتطاعات</h6>
                    <ul class="mb-0">
                        <li><strong>الضريبة:</strong> 10% على الرواتب > EGP 3,500</li>
                        <li><strong>تأمين:</strong> 2% (اختياري)</li>
                        <li><strong>سلف:</strong> تُخصم تلقائيًا</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: New Payroll Creation -->
<div class="modal fade" id="newPayrollModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-1"></i> إنشاء كشف رواتب جديد
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">الشهر <span class="text-danger">*</span></label>
                        <select class="form-select" id="payrollMonth">
                            <option value="jan2026">يناير 2026</option>
                            <option value="feb2026">فبراير 2026</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">تاريخ الصرف المتوقع</label>
                        <input type="date" class="form-control" value="2026-01-28">
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-users me-1"></i> تجميع الرواتب تلقائيًا
                    </div>
                    <div class="card-body">
                        <p>
                            سيتم تحميل جميع الموظفين النشطين تلقائيًا مع رواتبهم الأساسية.
                            يمكنك لاحقًا:
                        </p>
                        <ul>
                            <li>تعديل الرواتب (زيادات مؤقتة أو علاوات)</li>
                            <li>إضافة بدلات (ساعات إضافية، تدريس خارجي)</li>
                            <li>خصم السلف أو الغياب</li>
                        </ul>
                        <div class="alert alert-light">
                            <i class="fas fa-info-circle me-1"></i>
                            آخر تحديث للرواتب: <strong>Dec 15, 2025</strong> — <a href="#" class="text-primary">تحديث الآن</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-primary" id="generatePayrollBtn">
                    <i class="fas fa-calculator me-1"></i> توليد الكشف
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Payroll Invoice Preview -->
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice me-1"></i> فاتورة صرف رواتب: ديسمبر 2025
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="border rounded p-4 bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="mb-0">ENSKIPA</h3>
                        <div class="text-end">
                            <h5 class="mb-0">فاتورة صرف رواتب</h5>
                            <small class="text-muted">ديسمبر 2025</small>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-3 text-center">
                            <div class="display-5 text-success">28</div>
                            <small>موظف</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="display-5 text-primary">EGP 142,000</div>
                            <small>إجمالي الرواتب</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="display-5 text-warning">EGP 14,200</div>
                            <small>الضرائب</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="display-5 text-info">EGP 127,800</div>
                            <small>الصافي</small>
                        </div>
                    </div>

                    <h6>البنود المفصلة</h6>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>الاسم</th>
                                    <th>القسم</th>
                                    <th>الراتب</th>
                                    <th>الضرائب</th>
                                    <th>الصافي</th>
                                    <th>التوقيع</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>د. أحمد علي</td>
                                    <td>المحاضرين</td>
                                    <td>EGP 25,000</td>
                                    <td>EGP 2,500</td>
                                    <td><strong>EGP 22,500</strong></td>
                                    <td>—</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>نورا عبد الرحمن</td>
                                    <td>المبيعات</td>
                                    <td>EGP 8,000</td>
                                    <td>EGP 450</td>
                                    <td><strong>EGP 7,550</strong></td>
                                    <td>✓</td>
                                </tr>
                                <!-- ... 26 more -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-outline-primary">
                    <i class="fas fa-print me-1"></i> طباعة
                </button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-download me-1"></i> تنزيل PDF
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // View Invoice
    document.querySelectorAll('.view-invoice').forEach(btn => {
        btn.addEventListener('click', function() {
            const modal = new bootstrap.Modal(document.getElementById('invoiceModal'));
            modal.show();
        });
    });

    // Finalize Payroll
    document.querySelectorAll('.finalize-payroll').forEach(btn => {
        btn.addEventListener('click', function() {
            const month = this.dataset.month;
            if (confirm(`هل أنت متأكد من اعتماد رواتب ${month}؟ سيتم تأمين الكشف ولا يمكن التعديل لاحقًا.`)) {
                // Update row
                const row = this.closest('tr');
                row.classList.remove('table-warning');
                row.classList.add('table-success');
                row.querySelector('td:nth-child(6)').textContent = 'Jan 28, 2026'; // simulated
                row.querySelector('td:nth-child(7)').innerHTML = '<span class="badge bg-success">معتمد</span>';
                row.querySelector('td:nth-child(8)').innerHTML = `
                    <button class="btn btn-sm btn-outline-info view-invoice" data-month="${month}">
                        <i class="fas fa-eye me-1"></i> عرض
                    </button>
                    <button class="btn btn-sm btn-success ms-1 disburse-payroll" data-month="${month}">
                        <i class="fas fa-hand-holding-usd me-1"></i> صرف
                    </button>
                `;

                showToast('✅ تم اعتماد كشف الرواتب بنجاح', 'success');
            }
        });
    });

    // Disburse Payroll
    document.addEventListener('click', function(e) {
        if (e.target.closest('.disburse-payroll')) {
            const month = e.target.closest('.disburse-payroll').dataset.month;
            showToast('✅ جاري تحويل الرواتب إلى الحسابات البنكية...', 'info');
            setTimeout(() => {
                const row = e.target.closest('tr');
                if (row) {
                    row.querySelector('td:nth-child(7)').innerHTML = '<span class="badge bg-success">مُصرف</span>';
                    row.querySelector('td:nth-child(8)').innerHTML = `
                        <button class="btn btn-sm btn-outline-info view-invoice" data-month="${month}">
                            <i class="fas fa-eye me-1"></i> عرض
                        </button>
                    `;
                    document.getElementById('pendingPayroll').textContent = '0';
                }
                showToast('✅ تم صرف رواتب يناير 2026 بنجاح', 'success');
            }, 1500);
        }
    });

    // Generate Payroll
    document.getElementById('generatePayrollBtn')?.addEventListener('click', function() {
        const month = document.getElementById('payrollMonth').value;
        bootstrap.Modal.getInstance(document.getElementById('newPayrollModal')).hide();
        showToast(`✅ بدء توليد كشف الرواتب لشهر ${month}...`, 'info');
        setTimeout(() => {
            showToast(`✅ كشف رواتب ${month} جاهز للمراجعة`, 'success');
            // Add new row
            const table = document.getElementById('payrollTable').querySelector('tbody');
            const newRow = document.createElement('tr');
            newRow.className = 'table-warning';
            newRow.innerHTML = `
                <td>يناير 2026</td>
                <td>28</td>
                <td>EGP 142,000</td>
                <td>EGP 14,200</td>
                <td><strong class="text-success">EGP 127,800</strong></td>
                <td>—</td>
                <td><span class="badge bg-warning text-dark">قيد الإعداد</span></td>
                <td>
                    <div class="btn-group">
                        <button class="btn btn-sm btn-warning finalize-payroll" data-month="jan2026">
                            <i class="fas fa-check me-1"></i> اعتماد
                        </button>
                        <button class="btn btn-sm btn-outline-warning dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                            <span class="visually-hidden">خيارات</span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item edit-payroll" href="#">تعديل</a></li>
                            <li><a class="dropdown-item view-details" href="#">التفاصيل</a></li>
                        </ul>
                    </div>
                </td>
            `;
            table.insertBefore(newRow, table.firstChild);

            // Rebind events
            document.querySelectorAll('.finalize-payroll').forEach(btn => {
                btn.removeEventListener('click', arguments.callee);
                // Re-add listener (or better: use event delegation)
            });
        }, 1200);
    });
});

// Helper: Toast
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