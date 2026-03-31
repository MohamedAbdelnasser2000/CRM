@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('accounting.reports') }}">التقارير المالية</a></li>
    <li class="breadcrumb-item active">سجل التدقيق</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 📊 Summary Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="totalActions">142</span></h5>
                    <small class="text-muted">إجمالي الإجراءات</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="approvals">84</span></h5>
                    <small>موافقات</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="requests">42</span></h5>
                    <small>طلبات</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="notifications">16</span></h5>
                    <small>إشعارات</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔍 Filter Bar -->
    <div class="row mb-4">
        <div class="col-md-3">
            <label class="form-label">نوع الإجراء</label>
            <select class="form-select" id="filterType">
                <option value="all">جميع الأنواع</option>
                <option value="approval">موافقة</option>
                <option value="escalation">تصعيد</option>
                <option value="refund">استرداد</option>
                <option value="payment">دفع</option>
                <option value="reminder">تذكير</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">المستخدم</label>
            <select class="form-select" id="filterUser">
                <option value="all">جميع المستخدمين</option>
                <option value="ahmed">أحمد محمد (المحاسب)</option>
                <option value="sara">سارة علي (محاسب مساعد)</option>
                <option value="system">النظام (تلقائي)</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">الفترة</label>
            <select class="form-select" id="filterPeriod">
                <option value="7">آخر 7 أيام</option>
                <option value="30" selected>آخر 30 يومًا</option>
                <option value="90">آخر 90 يومًا</option>
                <option value="custom">مخصص</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100" id="applyFilter">
                <i class="fas fa-filter me-1"></i> تطبيق
            </button>
        </div>
    </div>

    <!-- 📋 Audit Log Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-info text-white">
            <h4 class="mb-0">
                <i class="fas fa-clipboard-list me-1"></i> سجل التدقيق المالي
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
                <table class="table table-striped" id="auditTable">
                    <thead>
                        <tr>
                            <th>التاريخ والوقت</th>
                            <th>المستخدم</th>
                            <th>النوع</th>
                            <th>الطالب/العملية</th>
                            <th>التفاصيل</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Approval -->
                        <tr class="table-success">
                            <td><small>Dec 28, 2025 • 10:15</small></td>
                            <td>أحمد محمد</td>
                            <td><span class="badge bg-success">موافقة</span></td>
                            <td>أحمد سمير</td>
                            <td>الموافقة على طلب منحة 50%</td>
                            <td><span class="badge bg-success">مكتمل</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-success view-details" data-id="1">
                                    <i class="fas fa-eye me-1"></i> عرض
                                </button>
                            </td>
                        </tr>

                        <!-- Escalation -->
                        <tr class="table-warning">
                            <td><small>Dec 28, 2025 • 09:30</small></td>
                            <td>سارة علي</td>
                            <td><span class="badge bg-warning text-dark">تصعيد</span></td>
                            <td>سارة حسن</td>
                            <td>تصعيد لطلب منحة 75% — يحتاج موافقة المدير العام</td>
                            <td><span class="badge bg-warning text-dark">قيد الانتظار</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning view-details" data-id="2">
                                    <i class="fas fa-eye me-1"></i> عرض
                                </button>
                            </td>
                        </tr>

                        <!-- Refund -->
                        <tr class="table-info">
                            <td><small>Dec 27, 2025 • 14:22</small></td>
                            <td>أحمد محمد</td>
                            <td><span class="badge bg-info">استرداد</span></td>
                            <td>محمد علي</td>
                            <td>استرداد 75% (EGP 2,400) لأسباب أكاديمية</td>
                            <td><span class="badge bg-info">مُعالج</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-info view-details" data-id="3">
                                    <i class="fas fa-eye me-1"></i> عرض
                                </button>
                            </td>
                        </tr>

                        <!-- Payment -->
                        <tr class="table-success">
                            <td><small>Dec 27, 2025 • 11:45</small></td>
                            <td>النظام</td>
                            <td><span class="badge bg-success">دفع</span></td>
                            <td>خالد إبراهيم</td>
                            <td>تسجيل دفعة EGP 3,200 — حالة: مدفوعة</td>
                            <td><span class="badge bg-success">مكتمل</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-success view-details" data-id="4">
                                    <i class="fas fa-eye me-1"></i> عرض
                                </button>
                            </td>
                        </tr>

                        <!-- Reminder -->
                        <tr class="table-warning">
                            <td><small>Dec 26, 2025 • 16:00</small></td>
                            <td>النظام</td>
                            <td><span class="badge bg-warning text-dark">تذكير</span></td>
                            <td>أحمد سمير</td>
                            <td>إرسال تذكير تلقائي — الدفعة الثانية متأخرة</td>
                            <td><span class="badge bg-warning text-dark">تم الإرسال</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning view-details" data-id="5">
                                    <i class="fas fa-eye me-1"></i> عرض
                                </button>
                            </td>
                        </tr>

                        <!-- Rejection -->
                        <tr class="table-danger">
                            <td><small>Dec 25, 2025 • 13:20</small></td>
                            <td>أحمد محمد</td>
                            <td><span class="badge bg-danger">رفض</span></td>
                            <td>خالد إبراهيم</td>
                            <td>رفض طلب استرداد — لا يتوافق مع السياسة</td>
                            <td><span class="badge bg-danger">مرفوض</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger view-details" data-id="6">
                                    <i class="fas fa-eye me-1"></i> عرض
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 📜 Audit Policy -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-file-contract me-1"></i> سياسة التدقيق المالي
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-lock text-success me-1"></i> متطلبات التدقيق</h6>
                    <ul class="mb-0">
                        <li>تسجيل كل إجراء مالي (يدوي أو تلقائي)</li>
                        <li>توثيق سبب القرار (خاصة الرفض أو التصعيد)</li>
                        <li>الاحتفاظ بالسجلات لمدة 3 سنوات</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-shield-alt text-info me-1"></i> أمن السجلات</h6>
                    <ul class="mb-0">
                        <li>الوصول مقيد لـ المحاسب ومساعده فقط</li>
                        <li>لا يمكن حذف السجلات — فقط تعطيل العرض</li>
                        <li>نسخ احتياطي يومي تلقائي</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: View Audit Details -->
<div class="modal fade" id="auditDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-clipboard-list me-1"></i> تفاصيل السجل: <span id="auditTypeLabel">موافقة</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-user me-1"></i> معلومات المستخدم
                            </div>
                            <div class="card-body">
                                <p><strong>الاسم:</strong> <span id="auditUserName">أحمد محمد</span></p>
                                <p><strong>الدور:</strong> محاسب</p>
                                <p><strong>الوقت:</strong> <span id="auditTimestamp">Dec 28, 2025 • 10:15</span></p>
                                <div class="badge bg-success" id="auditStatusBadge">مكتمل</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-file-alt me-1"></i> تفاصيل الإجراء
                            </div>
                            <div class="card-body">
                                <h6>الطالب / العملية</h6>
                                <p id="auditSubject">أحمد سمير</p>
                                
                                <h6 class="mt-3">الوصف</h6>
                                <blockquote class="blockquote bg-light p-2 rounded" id="auditDescription">
                                    الموافقة على طلب منحة 50% (EGP 4,000) للطالب أحمد سمير بناءً على تفوقه الأكاديمي ومحفظته البرمجية الممتازة.
                                </blockquote>
                                
                                <h6 class="mt-3">القرار</h6>
                                <div class="alert alert-success" id="auditDecision">
                                    <i class="fas fa-check-circle me-1"></i> <strong>تمت الموافقة</strong> — سيتم إرسال التفاصيل لفريق خدمة العملاء.
                                </div>
                                
                                <h6 class="mt-3">المرفقات</h6>
                                <ul>
                                    <li><a href="#" id="auditAttachment1"><i class="fas fa-file-pdf me-1"></i> تقييم أكاديمي</a></li>
                                    <li><a href="#" id="auditAttachment2"><i class="fas fa-file-alt me-1"></i> محفظة أعمال</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <i class="fas fa-history me-1"></i> سجل التغييرات
                    </div>
                    <div class="card-body">
                        <ul class="small">
                            <li><strong>Dec 28, 10:10:</strong> استلام طلب الموافقة من سارة علي</li>
                            <li><strong>Dec 28, 10:12:</strong> مراجعة الملف الأكاديمي</li>
                            <li><strong>Dec 28, 10:15:</strong> اتخاذ قرار الموافقة</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-outline-info" id="exportAuditRecordBtn">
                    <i class="fas fa-file-export me-1"></i> تصدير السجل
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Toast Container -->
<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

@endsection

@push('scripts')
<script>
// === Simulated Audit Data ===
const auditData = {
    1: {
        type: "موافقة",
        user: "أحمد محمد",
        role: "محاسب",
        timestamp: "Dec 28, 2025 • 10:15",
        subject: "أحمد سمير",
        description: "الموافقة على طلب منحة 50% (EGP 4,000) للطالب أحمد سمير بناءً على تفوقه الأكاديمي ومحفظته البرمجية الممتازة.",
        decision: "تمت الموافقة — سيتم إرسال التفاصيل لفريق خدمة العملاء.",
        status: "مكتمل",
        statusClass: "bg-success"
    },
    2: {
        type: "تصعيد",
        user: "سارة علي",
        role: "محاسب مساعد",
        timestamp: "Dec 28, 2025 • 09:30",
        subject: "سارة حسن",
        description: "الطالب متفوق أكاديميًا (تقدير امتياز) وطلب منحة 75%. يتطلب موافقة المدير العام وفق السياسة 3.2.",
        decision: "تم التصعيد للمدير العام — في انتظار الموافقة.",
        status: "قيد الانتظار",
        statusClass: "bg-warning text-dark"
    },
    6: {
        type: "رفض",
        user: "أحمد محمد",
        role: "محاسب",
        timestamp: "Dec 25, 2025 • 13:20",
        subject: "خالد إبراهيم",
        description: "الطالب طلب الاسترداد لأسباب مالية بعد أسبوعين من بدء البرنامج. لا يتوافق مع أي بند من البنود الاستثنائية.",
        decision: "تم رفض الطلب وفق البند 2.3 من سياسة الاسترداد.",
        status: "مرفوض",
        statusClass: "bg-danger"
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

// === Event: View Audit Details ===
document.querySelectorAll('.view-details').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const record = auditData[id];
        
        if (record) {
            document.getElementById('auditTypeLabel').textContent = record.type;
            document.getElementById('auditUserName').textContent = record.user;
            document.getElementById('auditTimestamp').textContent = record.timestamp;
            document.getElementById('auditSubject').textContent = record.subject;
            document.getElementById('auditDescription').textContent = record.description;
            document.getElementById('auditDecision').innerHTML = 
                `<i class="fas fa-check-circle me-1"></i> <strong>${record.decision}</strong>`;
            
            const statusBadge = document.getElementById('auditStatusBadge');
            statusBadge.textContent = record.status;
            statusBadge.className = `badge ${record.statusClass}`;
        }
        
        const modal = new bootstrap.Modal(document.getElementById('auditDetailsModal'));
        modal.show();
    });
});

// === Event: Export Audit Record ===
document.getElementById('exportAuditRecordBtn')?.addEventListener('click', function() {
    showToast('📥 جاري تصدير سجل التدقيق كـ PDF...', 'info');
    setTimeout(() => {
        showToast('✅ تم تصدير السجل بنجاح — الملف جاهز للتنزيل', 'success');
    }, 1200);
});

// === Event: Apply Filter ===
document.getElementById('applyFilter')?.addEventListener('click', function() {
    const type = document.getElementById('filterType').value;
    const user = document.getElementById('filterUser').value;
    const period = document.getElementById('filterPeriod').value;
    
    // In a real app, this would filter server-side
    showToast(`✅ تم تطبيق الفلاتر: النوع=${type}, المستخدم=${user}, الفترة=${period}`, 'info');
});

// === Event: Refresh ===
document.getElementById('refreshBtn')?.addEventListener('click', function() {
    showToast('🔄 جاري تحديث سجل التدقيق...', 'info');
    setTimeout(() => {
        showToast('✅ تم التحديث — لا توجد إجراءات جديدة', 'success');
    }, 800);
});

// === Event: Export ===
document.getElementById('exportBtn')?.addEventListener('click', function() {
    showToast('📥 جاري تصدير سجل التدقيق (PDF/Excel)...', 'info');
    setTimeout(() => {
        showToast('✅ تم التصدير بنجاح — الملف جاهز للتنزيل', 'success');
    }, 1500);
});

// === Initialize ===
document.addEventListener('DOMContentLoaded', function() {
    // Set initial counts
    const total = document.querySelectorAll('#auditTable tbody tr').length;
    document.getElementById('totalActions').textContent = total;
    
    // Count by type
    const approvals = document.querySelectorAll('.table-success').length;
    const requests = document.querySelectorAll('.table-warning, .table-info, .table-danger').length - approvals;
    const notifications = document.querySelectorAll('td:contains("النظام")').length;
    
    document.getElementById('approvals').textContent = approvals;
    document.getElementById('requests').textContent = requests;
    document.getElementById('notifications').textContent = notifications;
});
</script>
@endpush