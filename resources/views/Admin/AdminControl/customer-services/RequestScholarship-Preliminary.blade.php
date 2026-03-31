@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('cs.student.profile', $student->id) }}">الملف المالي — {{ $student->name }}</a></li>
    <li class="breadcrumb-item active">طلب منحة أولي</li>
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
                    {{ $student->program }} • التقييم: 88/100 (متفوق أكاديميًا)
                </small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-graduation-cap me-1"></i> طلب منحة أولي
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border mb-4">
                        <i class="fas fa-lightbulb me-1"></i>
                        <strong>ملاحظة:</strong> هذا طلب أولي — سيتم مراجعته من فريق المحاسبة، وقد يُطلب مستندات إضافية.
                        لا يُعتبر موافقة نهائية.
                    </div>

                    <form id="scholarshipForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">النسبة المطلوبة <span class="text-danger">*</span></label>
                                <select class="form-select" id="percentage" required>
                                    <option value="">اختر النسبة</option>
                                    <option value="25">25%</option>
                                    <option value="50" selected>50%</option>
                                    <option value="75">75%</option>
                                    <option value="100">100%</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">السبب</label>
                                <select class="form-select" id="reason">
                                    <option value="">اختر السبب</option>
                                    <option value="academic">تميز أكاديمي</option>
                                    <option value="financial" selected>صعوبات مالية</option>
                                    <option value="medical">ظروف صحية</option>
                                    <option value="alumni">طالب سابق (Alumni)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">المبرر التفصيلي <span class="text-danger">*</span></label>
                            <textarea class="form-control" rows="4" id="details" 
                                      placeholder="اكتب ما قاله الطالب بالضبط. مثال: 'أنا خريج جديد، ومستعد أعمل مقابل تدريب، لكن معاياش مبلغ 8000 جنيه دفعة واحدة.'" required></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">هل الطالب سابق في ENSKIPA؟</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="alumni" id="alumniYes" value="1">
                                    <label class="form-check-label" for="alumniYes">نعم</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="alumni" id="alumniNo" value="0" checked>
                                    <label class="form-check-label" for="alumniNo">لا</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">المستندات المتوفرة</label>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" id="hasGrades">
                                    <label class="form-check-label" for="hasGrades">كشف درجات</label>
                                </div>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" id="hasIncome">
                                    <label class="form-check-label" for="hasIncome">إثبات دخل</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="hasRecommendation">
                                    <label class="form-check-label" for="hasRecommendation">خطاب توصية</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="urgentFlag" checked>
                            <label class="form-check-label" for="urgentFlag">
                                <strong>عاجل</strong> — الطالب يهدد بعدم الاستمرار
                            </label>
                        </div>

                        <div class="alert alert-warning mb-3">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            <strong>تنبيه:</strong> سيتم إرسال الطلب إلى المحاسب خلال دقيقة، وستتلقى رقم مرجعي فور الإرسال.
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" 
                                    onclick="history.back()">
                                <i class="fas fa-arrow-left me-1"></i> رجوع
                            </button>
                            <button type="submit" class="btn btn-info">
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
                    <i class="fas fa-file-contract me-1"></i> سياسة المنح
                </div>
                <div class="card-body small">
                    <ul class="mb-0">
                        <li><strong>حتى 50%:</strong> للمتفوقين أكاديميًا — لا يتطلب موافقة إضافية</li>
                        <li><strong>حتى 75%:</strong> للطلاب الاستثنائيين — يتطلب موافقة رئيس المبيعات</li>
                        <li><strong>100%:</strong> فقط للطلاب المتميزين جدًا — يتطلب موافقة المدير العام</li>
                        <li class="mt-2"><i class="fas fa-info-circle me-1"></i> يُوصى بتقديم مستندات داعمة لزيادة فرص الموافقة</li>
                    </ul>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-chart-bar me-1"></i> معايير التقييم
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
                            <div class="progress-bar bg-warning" style="width:73%"></div>
                        </div>
                    </div>
                    <div>
                        <small>الإمكانيات (28/30)</small>
                        <div class="progress" style="height:6px;">
                            <div class="progress-bar bg-success" style="width:93%"></div>
                        </div>
                    </div>
                    <small class="text-muted mt-2">الإجمالي: 88/100</small>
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

document.getElementById('scholarshipForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const percentage = document.getElementById('percentage').value;
    const details = document.getElementById('details').value;
    
    if (!percentage || !details) {
        showToast('⚠️ يرجى اختيار النسبة وكتابة المبرر', 'warning');
        return;
    }
    
    let msg = `✅ تم إرسال طلب منحة أولي (#SCH-2026-0048) لـ ${student.name}`;
    if (percentage === '100') {
        msg += ' — <strong>يتطلب موافقة المدير العام</strong>';
    }
    
    showToast(msg, 'info');
    
    setTimeout(() => {
        window.location.href = "{{ route('cs.student.profile', $student->id) }}";
    }, 1500);
});
</script>
@endpush