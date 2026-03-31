@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('cs.student.profile', $student->id) }}">الملف المالي — {{ $student->name }}</a></li>
    <li class="breadcrumb-item active">إرسال تذكير دفع</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🎯 Student Context Banner -->
    <div class="alert alert-info alert-dismissible fade show border-0 rounded mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-user-graduate fa-lg me-2"></i>
            <div>
                <strong>{{ $student->name }} ({{ $student->code }})</strong><br>
                <small class="opacity-75">
                    {{ $student->program }} • آخر دفعة: <strong>متأخرة 3 أيام</strong>
                </small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-bell me-1"></i> إرسال تذكير دفع — الدفعة الثانية
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border mb-4">
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>تنبيه:</strong> سيتم إرسال التذكير عبر <strong>الواتساب + الإيميل</strong> حسب سياسة ENSKIPA.  
                        بعد 48 ساعة من عدم الرد، سيُصعّد الطلب تلقائيًا لفريق المحاسبة.
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-light h-100">
                                <div class="card-body">
                                    <h6 class="text-muted">تفاصيل الدفعة</h6>
                                    <ul class="mb-0">
                                        <li><strong>المبلغ:</strong> EGP 2,400</li>
                                        <li><strong>تاريخ الاستحقاق:</strong> 28 ديسمبر 2025</li>
                                        <li><strong>التأخير:</strong> 3 أيام</li>
                                        <li><strong>الغرامة المطبقة:</strong> EGP 120 (5%)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light h-100">
                                <div class="card-body">
                                    <h6 class="text-muted">بيانات التواصل</h6>
                                    <ul class="mb-0">
                                        <li><i class="fab fa-whatsapp text-success me-1"></i> {{ $student->phone }}</li>
                                        <li><i class="fas fa-envelope text-primary me-1"></i> {{ $student->email }}</li>
                                        <li><i class="fas fa-clock me-1"></i> آخر تواصل: 1 يناير (تذكير يدوي)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form id="reminderForm">
                        <div class="mb-3">
                            <label class="form-label">نوع التذكير</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="typeStandard" value="standard" checked>
                                <label class="form-check-label" for="typeStandard">
                                    <strong>قياسي</strong> — "تذكير بدفع قيمته EGP 2,520"
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="typeUrgent" value="urgent">
                                <label class="form-check-label" for="typeUrgent">
                                    <strong>عاجل</strong> — "تحذير: سيتم إيقاف الدخول بعد 14 يوم تأخير"
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="typeFlexible" value="flexible">
                                <label class="form-check-label" for="typeFlexible">
                                    <strong>مرن</strong> — "نقدّر ظروفك — هل ترغب في خطة دفع جديدة؟"
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ملاحظات إضافية (اختياري)</label>
                            <textarea class="form-control" rows="2" 
                                      placeholder="مثال: الطالب واعد يدفع اليوم"></textarea>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="autoEscalate" checked>
                            <label class="form-check-label" for="autoEscalate">
                                <strong>تصعيد تلقائي</strong> بعد 48 ساعة من عدم الرد
                            </label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" 
                                    onclick="history.back()">
                                <i class="fas fa-arrow-left me-1"></i> رجوع
                            </button>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-paper-plane me-1"></i> إرسال التذكير
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-file-contract me-1"></i> سياسة التذكير
                </div>
                <div class="card-body small">
                    <ul class="mb-0">
                        <li>✅ التذكير الأول: قبل 3 أيام من الاستحقاق</li>
                        <li>✅ التذكير الثاني: في يوم الاستحقاق</li>
                        <li>⚠️ التذكير الثالث: بعد 3 أيام (مع غرامة)</li>
                        <li>🚨 التصعيد: بعد 7 أيام (لفريق التحصيل)</li>
                    </ul>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-history me-1"></i> سجل التذكيرات
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <small class="text-muted">1 يناير — 2:15 م</small><br>
                            <strong>تذكير يدوي</strong> (واتساب)
                        </li>
                        <li class="list-group-item">
                            <small class="text-muted">28 ديسمبر — 10:00 ص</small><br>
                            <strong>تذكير تلقائي</strong> (بريد)
                        </li>
                    </ul>
                </div>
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
const student = {
    id: 187,
    code: "#STU-2026-0187",
    name: "أحمد سمير",
    email: "ahmed.samy@example.com",
    phone: "+201001234567",
    program: "بايثون — المستوى المتقدم"
};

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

document.getElementById('reminderForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const type = document.querySelector('input[name="type"]:checked').value;
    let msg = '';
    
    if (type === 'standard') {
        msg = '✅ تم إرسال تذكير قياسي (رقم: #REM-2026-001) لـ أحمد سمير';
    } else if (type === 'urgent') {
        msg = '🚨 تم إرسال تذكير عاجل (رقم: #REM-2026-002) — تم تفعيل التصعيد التلقائي';
    } else {
        msg = '✅ تم إرسال تذكير مرن (رقم: #REM-2026-003) — طلب خطة دفع جديدة';
    }
    
    showToast(msg, type === 'urgent' ? 'danger' : 'info');
    
    setTimeout(() => {
        window.location.href = "{{ route('cs.student.profile', $student->id) }}";
    }, 1500);
});
</script>
@endpush