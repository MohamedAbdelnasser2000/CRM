@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('cs.student.profile', $student->id) }}">الملف المالي — {{ $student->name }}</a></li>
    <li class="breadcrumb-item active">إعادة إصدار سند استلام</li>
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
                    {{ $student->program }} • طلب: سند استلام الدفعة الأولى
                </small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-print me-1"></i> إعادة إصدار سند استلام
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border mb-4">
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>تنبيه:</strong> سيتم إصدار سند استلام جديد وموثّق، وسيُرسل مباشرةً للطالب.  
                        لا يمكن إلغاء الطلب بعد التأكيد.
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-file-invoice me-1"></i> تفاصيل الدفعة المطلوبة
                        </div>
                        <div class="card-body">
                            <table class="table mb-0">
                                <tr>
                                    <td width="30%"><strong>رقم الدفعة</strong></td>
                                    <td>1 / 3</td>
                                </tr>
                                <tr>
                                    <td><strong>المبلغ</strong></td>
                                    <td>EGP 3,200</td>
                                </tr>
                                <tr>
                                    <td><strong>تاريخ الدفع</strong></td>
                                    <td>1 يناير 2026</td>
                                </tr>
                                <tr>
                                    <td><strong>وسيلة الدفع</strong></td>
                                    <td>حوالة بنكية</td>
                                </tr>
                                <tr>
                                    <td><strong>رقم العملية</strong></td>
                                    <td>BNK-2026-00187-01</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <form id="reissueForm">
                        <div class="mb-3">
                            <label class="form-label">سبب الطلب <span class="text-danger">*</span></label>
                            <select class="form-select" id="reason" required>
                                <option value="">اختر السبب</option>
                                <option value="lost">فقد الإيصال الأصلي</option>
                                <option value="damaged">تالف الإيصال</option>
                                <option value="missing">لم يستلم الإيصال من الأساس</option>
                                <option value="other">أخرى</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">السبب التفصيلي (إذا اخترت "أخرى")</label>
                            <textarea class="form-control" rows="2" id="details" placeholder="اكتب التفاصيل هنا..."></textarea>
                        </div>

                        <h6 class="mt-4 mb-3">طرق الإرسال</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="sendEmail" checked>
                            <label class="form-check-label" for="sendEmail">
                                <i class="fas fa-envelope text-primary me-1"></i> 
                                إرسال على الإيميل: <strong>{{ $student->email }}</strong>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="sendWhatsApp" checked>
                            <label class="form-check-label" for="sendWhatsApp">
                                <i class="fab fa-whatsapp text-success me-1"></i> 
                                إرسال عبر الواتساب: <strong>{{ $student->phone }}</strong>
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="printCopy">
                            <label class="form-check-label" for="printCopy">
                                طباعة نسخة ورقية لتسليمها يدويًا
                            </label>
                        </div>

                        <div class="alert alert-info mt-3">
                            <i class="fas fa-shield-alt me-1"></i>
                            <strong>مصادقة:</strong> السند الجديد سيحتوي على ختم إلكتروني ورقم مرجعي فريد (#RCPT-2026-0009).
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" 
                                    onclick="history.back()">
                                <i class="fas fa-arrow-left me-1"></i> رجوع
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check me-1"></i> تأكيد الإصدار
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-file-contract me-1"></i> سياسة سندات الاستلام
                </div>
                <div class="card-body small">
                    <ul class="mb-0">
                        <li>✅ يُصدر سند استلام لكل دفعة مستلمة</li>
                        <li>✅ يحتوي على: التاريخ، المبلغ، الرقم المرجعي، ختم المركز</li>
                        <li>✅ يمكن إعادة الإصدار مجانًا حتى مرتين</li>
                        <li>⚠️ بعد المرتين: رسوم رمزية EGP 20</li>
                    </ul>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-light text-dark">
                    <i class="fas fa-history me-1"></i> سجل الإصدار
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <small class="text-muted">1 يناير — 2:20 م</small><br>
                            <strong>إيصال أولي</strong> (مرسل عبر الإيميل)
                        </li>
                        <li class="list-group-item">
                            <small class="text-muted">25 ديسمبر — 10:00 ص</small><br>
                            <strong>إيصال مؤقت</strong> (مرسل عبر الواتساب)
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
    phone: "+201001234567"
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

document.getElementById('reissueForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const reason = document.getElementById('reason').value;
    if (!reason) {
        showToast('⚠️ يرجى اختيار سبب الطلب', 'warning');
        return;
    }
    
    showToast('🖨️ جاري إصدار سند الاستلام (#RCPT-2026-0009)...', 'info');
    
    setTimeout(() => {
        showToast('✅ تم إصدار السند وإرساله إلى الإيميل والواتساب', 'success');
        setTimeout(() => {
            window.location.href = "{{ route('cs.student.profile', $student->id) }}";
        }, 1000);
    }, 1200);
});
</script>
@endpush