@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">تتبع الطلبات</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🔍 Filter Bar -->
    <div class="row mb-4">
        <div class="col-md-3">
            <select class="form-select" id="filterType">
                <option value="all">جميع الأنواع</option>
                <option value="escalation">تصعيد مالي</option>
                <option value="scholarship">طلب منحة</option>
                <option value="refund">استرداد</option>
                <option value="receipt">سند استلام</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="filterStatus">
                <option value="all">جميع الحالات</option>
                <option value="pending">قيد المراجعة</option>
                <option value="approved">موافق عليه</option>
                <option value="rejected">مرفوض</option>
                <option value="completed">مكتمل</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control" id="searchStudent" placeholder="بحث باسم الطالب">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100" id="applyFilter">
                <i class="fas fa-filter me-1"></i> تطبيق
            </button>
        </div>
    </div>

    <!-- 📋 Requests Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-1"></i> تتبع الطلبات — يناير 2026
            </h5>
            <span class="badge bg-light text-dark">12 طلب</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="requestsTable">
                    <thead class="table-light">
                        <tr>
                            <th>الرقم</th>
                            <th>الطالب</th>
                            <th>النوع</th>
                            <th>المقدم من</th>
                            <th>التاريخ</th>
                            <th>الوقت المتبقي</th>
                            <th>الحالة</th>
                            <th>التفاصيل</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Urgent Escalation -->
                        <tr class="table-danger">
                            <td><strong>#FIN-2026-0093</strong></td>
                            <td>أحمد سمير</td>
                            <td><span class="badge bg-warning text-dark">تصعيد مالي</span></td>
                            <td>نورا عبد الرحمن</td>
                            <td>2 يناير — 10:30</td>
                            <td><span class="badge bg-danger">3h 12m</span></td>
                            <td><span class="badge bg-warning text-dark">قيد المراجعة</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning view-request" 
                                        data-id="93" data-type="escalation">
                                    <i class="fas fa-eye me-1"></i> عرض
                                </button>
                            </td>
                        </tr>

                        <!-- Scholarship Request -->
                        <tr class="table-info">
                            <td><strong>#SCH-2026-0047</strong></td>
                            <td>سارة حسن</td>
                            <td><span class="badge bg-info">طلب منحة</span></td>
                            <td>عمر حسن</td>
                            <td>2 يناير — 9:15</td>
                            <td><span class="badge bg-warning text-dark">18h</span></td>
                            <td><span class="badge bg-info">قيد المراجعة</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-info view-request" 
                                        data-id="47" data-type="scholarship">
                                    <i class="fas fa-eye me-1"></i> عرض
                                </button>
                            </td>
                        </tr>

                        <!-- Completed Refund -->
                        <tr class="table-success">
                            <td><strong>#REF-2026-0021</strong></td>
                            <td>محمد علي</td>
                            <td><span class="badge bg-success">استرداد</span></td>
                            <td>ليلى محمود</td>
                            <td>1 يناير — 14:20</td>
                            <td>—</td>
                            <td><span class="badge bg-success">مكتمل</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-success view-request" 
                                        data-id="21" data-type="refund">
                                    <i class="fas fa-eye me-1"></i> عرض
                                </button>
                            </td>
                        </tr>

                        <!-- Receipt Reissue -->
                        <tr class="table-light">
                            <td><strong>#RCPT-2026-0008</strong></td>
                            <td>أحمد سمير</td>
                            <td><span class="badge bg-secondary">سند استلام</span></td>
                            <td>نورا عبد الرحمن</td>
                            <td>1 يناير — 11:45</td>
                            <td>—</td>
                            <td><span class="badge bg-success">مكتمل</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary view-request" 
                                        data-id="8" data-type="receipt">
                                    <i class="fas fa-eye me-1"></i> عرض
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 📊 Summary Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">3</h5>
                    <small>قيد المراجعة</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">7</h5>
                    <small>مكتمل</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">1</h5>
                    <small>مرفوض</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">92%</h5>
                    <small>معدل الإنجاز</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: View Request Details -->
<div class="modal fade" id="requestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-alt me-1"></i> تفاصيل الطلب: 
                    <span id="modalRequestNumber">#FIN-2026-0093</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-user me-1"></i> معلومات الطالب
                            </div>
                            <div class="card-body">
                                <p><strong>الاسم:</strong> أحمد سمير</p>
                                <p><strong>البرنامج:</strong> بايثون</p>
                                <p><strong>الحالة:</strong> <span class="badge bg-warning text-dark">متأخر 3 أيام</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <i class="fas fa-tasks me-1"></i> مسار المراجعة
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>2 يناير — 10:30</span>
                                        <span>تم الاستلام من خدمة العملاء</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>2 يناير — 11:15</span>
                                        <span>قيد المراجعة (أحمد حسن — محاسب)</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between text-muted">
                                        <span>—</span>
                                        <span>في انتظار الموافقة/الرفض</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header bg-info text-white">
                                <i class="fas fa-comment me-1"></i> الملاحظات
                            </div>
                            <div class="card-body">
                                <blockquote class="blockquote">
                                    <p class="mb-0">"الطالب عاطل حاليًا، وطلب خطة دفع مرنة أو منحة جزئية."</p>
                                    <footer class="blockquote-footer">نورا عبد الرحمن, 2 يناير 2026</footer>
                                </blockquote>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" id="notifyCustomerBtn">
                    <i class="fas fa-envelope me-1"></i> إشعار الطالب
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

// View Request
document.querySelectorAll('.view-request').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const type = this.dataset.type;
        
        let number = '';
        if (type === 'escalation') number = '#FIN-2026-0093';
        else if (type === 'scholarship') number = '#SCH-2026-0047';
        else if (type === 'refund') number = '#REF-2026-0021';
        else if (type === 'receipt') number = '#RCPT-2026-0008';
        
        document.getElementById('modalRequestNumber').textContent = number;
        new bootstrap.Modal(document.getElementById('requestModal')).show();
    });
});

// Notify Customer
document.getElementById('notifyCustomerBtn')?.addEventListener('click', function() {
    new bootstrap.Modal(document.getElementById('requestModal')).hide();
    showToast('📧 تم إرسال تحديث الحالة لأحمد سمير', 'info');
});

// Filter
document.getElementById('applyFilter')?.addEventListener('click', function() {
    showToast('✅ تم تطبيق التصفية', 'info');
});
</script>
@endpush