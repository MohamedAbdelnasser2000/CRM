@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('cs.student.profile', $student->id) }}">الملف المالي — {{ $student->name }}</a></li>
    <li class="breadcrumb-item active">طلب تصعيد مالي</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🎯 Student Context Banner -->
    <div class="alert alert-warning alert-dismissible fade show border-0 rounded mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
            <div>
                <strong>⚠️ طلب عاجل مطلوب</strong><br>
                <small class="opacity-75">
                    <strong>{{ $student->name }}</strong> — دفعة متأخرة 3 أيام، والطالب يهدد بالإلغاء.
                </small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-1"></i> طلب تصعيد مالي
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border mb-4">
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>تنبيه:</strong> هذا الطلب سيُرسل فورًا إلى <strong>فريق المحاسبة</strong>.  
                        سيتم المراجعة خلال <strong>24 ساعة</strong>، وستتلقى رقم مرجعي فور الإرسال.
                    </div>

                    <!-- Student Card -->
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-lg me-3">
                                    <img src="{{ $student->avatar ?? '/dist/img/person.png' }}" 
                                         alt="{{ $student->name }}" class="avatar-img rounded-circle">
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ $student->name }} <small class="text-muted">{{ $student->code }}</small></h5>
                                    <p class="mb-1">
                                        <span class="badge bg-primary">{{ $student->program }}</span>
                                        @if($student->has_overdue)
                                            <span class="badge bg-danger">متأخر 3 أيام</span>
                                        @endif
                                    </p>
                                    <div>
                                        <i class="fas fa-phone me-1 text-success"></i> {{ $student->phone }} • 
                                        <i class="fas fa-envelope me-1 text-primary"></i> {{ $student->email }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form id="escalationForm">
                        <div class="mb-3">
                            <label class="form-label">نوع التصعيد <span class="text-danger">*</span></label>
                            <select class="form-select" id="escalationType" required>
                                <option value="">اختر النوع</option>
                                <option value="payment_dispute">نزاع على دفعة</option>
                                <option value="financial_hardship" selected>صعوبات مالية</option>
                                <option value="program_stop">طلب إيقاف البرنامج</option>
                                <option value="refund_request">طلب استرداد</option>
                                <option value="other">أخرى</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">السبب التفصيلي <span class="text-danger">*</span></label>
                            <textarea class="form-control" rows="4" id="escalationReason" 
                                      placeholder="اكتب ما قاله الطالب بالضبط. مثال: 'أنا خريج جديد، ومفيش فلوس أدفع 2400 جنيه دفعة تانية، وإلا هألغي.'" required></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">هل الطالب قدم مستندات؟</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="hasDocs" id="hasDocsYes" value="1">
                                    <label class="form-check-label" for="hasDocsYes">نعم</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="hasDocs" id="hasDocsNo" value="0" checked>
                                    <label class="form-check-label" for="hasDocsNo">لا</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">المستندات المتوفرة (إن وجدت)</label>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" id="docIncome">
                                    <label class="form-check-label" for="docIncome">إثبات دخل</label>
                                </div>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" id="docMedical">
                                    <label class="form-check-label" for="docMedical">تقرير طبي</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="docChat">
                                    <label class="form-check-label" for="docChat">لقطة شاشة محادثة</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">مرفقات (صور/مستندات)</label>
                            <input type="file" class="form-control" id="escalationFiles" multiple 
                                   accept="image/*,.pdf">
                            <div class="form-text">PDF أو صور (حتى 5MB)</div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="urgentFlag" checked>
                            <label class="form-check-label" for="urgentFlag">
                                <strong>عاجل</strong> — الطالب يهدد بالإلغاء خلال 24 ساعة
                            </label>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-lightbulb me-1"></i>
                            <strong>نصيحة:</strong> أضف ملاحظة مثل: "الطالب واعد يدفع 50% لو وافقنا على خطة 4 أقساط" — دي بتزيد فرص الموافقة.
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" 
                                    onclick="history.back()">
                                <i class="fas fa-arrow-left me-1"></i> رجوع
                            </button>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-paper-plane me-1"></i> إرسال الطلب
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-file-contract me-1"></i> إجراءات التصعيد
                </div>
                <div class="card-body small">
                    <ol class="mb-0">
                        <li>يُرسل الطلب لفريق المحاسبة فورًا</li>
                        <li>مراجعة أولية خلال 4 ساعات</li>
                        <li>اتصال بالطالب لتأكيد التفاصيل</li>
                        <li>اتخاذ قرار خلال 24 ساعة</li>
                        <li>إشعار خدمة العملاء بالنتيجة</li>
                    </ol>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-question-circle me-1"></i> أسئلة شائعة
                </div>
                <div class="card-body small">
                    <ul class="mb-0">
                        <li><strong>هل يوقف البرنامج أثناء التصعيد؟</strong><br>لا — يستمر الدخول حتى اتخاذ القرار.</li>
                        <li><strong>هل يُحتسب تأخير أثناء التصعيد؟</strong><br>لا — يتم تجميد الغرامات تلقائيًا.</li>
                        <li><strong>كم مرة أقدر أصعّد؟</strong><br>مرة واحدة لكل دفعة.</li>
                    </ul>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-history me-1"></i> التصعيدات السابقة
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <small class="text-muted">1 ديسمبر — 3:20 م</small><br>
                            <strong>تصعيد مالي</strong><br>
                            <span class="badge bg-success">موافق عليه</span>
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
    program: "بايثون — المستوى المتقدم",
    avatar: "/dist/img/1.jpg",
    email: "ahmed.samy@example.com",
    phone: "+201001234567",
    has_overdue: true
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
    new bootstrap.Toast(container.querySelector('.toast'), { delay: 4000 }).show();
}

document.getElementById('escalationForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const type = document.getElementById('escalationType').value;
    const reason = document.getElementById('escalationReason').value;
    
    if (!type || !reason) {
        showToast('⚠️ يرجى اختيار النوع وكتابة السبب', 'warning');
        return;
    }
    
    // Show loading
    const btn = document.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري الإرسال...';
    btn.disabled = true;
    
    setTimeout(() => {
        // Simulate success
        btn.innerHTML = originalText;
        btn.disabled = false;
        
        showToast('✅ تم إرسال طلب التصعيد (#FIN-2026-0094) إلى فريق المحاسبة', 'success');
        setTimeout(() => {
            window.location.href = "{{ route('cs.student.profile', $student->id) }}";
        }, 1500);
    }, 1200);
});
</script>
@endpush