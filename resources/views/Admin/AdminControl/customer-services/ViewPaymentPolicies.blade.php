@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">سياسات الدفع</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 📢 Alert Banner -->
    <div class="alert alert-info alert-dismissible fade show border-0 rounded mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-bullhorn fa-lg me-2"></i>
            <div>
                <strong>📢 تحديث هام</strong><br>
                <small class="opacity-75">
                    تم تعديل سياسة الغرامات بداية من 1 يناير 2026 — انظر التفاصيل أدناه.
                </small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <div class="row">
        <!-- 💰 خطط الدفع -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-file-invoice-dollar me-1"></i> خطط الدفع
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6><i class="fas fa-check-circle text-success me-1"></i> الدفع الكامل</h6>
                        <ul class="mb-0">
                            <li>خصم 5% عند الدفع خلال 48 ساعة من القبول</li>
                            <li>مثال: EGP 8,000 → EGP 7,600</li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <h6><i class="fas fa-calendar-alt text-info me-1"></i> دفعتين</h6>
                        <ul class="mb-0">
                            <li>50% عند البدء + 50% بعد أسبوع</li>
                            <li>بدون رسوم إضافية</li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <h6><i class="fas fa-calendar-check text-warning me-1"></i> 3 أقساط</h6>
                        <ul class="mb-0">
                            <li>40% + 30% + 30%</li>
                            <li>أقصى مدة: شهر بين كل دفعة</li>
                        </ul>
                    </div>
                    <div class="alert alert-light mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>ملاحظة:</strong> لا توجد خطط بأكثر من 3 أقساط إلا بموافقة مدير عام.
                    </div>
                </div>
            </div>
        </div>

        <!-- ⚠️ الغرامات -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <i class="fas fa-exclamation-triangle me-1"></i> الغرامات
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>المدة</th>
                                    <th>النسبة</th>
                                    <th>المبلغ (مثال: EGP 2,400)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-success">
                                    <td>حتى 3 أيام</td>
                                    <td>0%</td>
                                    <td>EGP 0</td>
                                </tr>
                                <tr class="table-warning">
                                    <td>من 4 إلى 7 أيام</td>
                                    <td>5%</td>
                                    <td>EGP 120</td>
                                </tr>
                                <tr class="table-danger">
                                    <td>من 8 إلى 14 يوم</td>
                                    <td>10%</td>
                                    <td>EGP 240</td>
                                </tr>
                                <tr class="table-dark text-white">
                                    <td>أكثر من 14 يوم</td>
                                    <td>15% + إيقاف الدخول</td>
                                    <td>EGP 360</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-warning mt-3 mb-0">
                        <i class="fas fa-lightbulb me-1"></i>
                        <strong>تذكير:</strong> الغرامة تُحسب على <strong>قيمة القسط فقط</strong>، وليس الإجمالي.
                    </div>
                </div>
            </div>
        </div>

        <!-- 💸 الاسترداد -->
        <div class="col-md-6 mt-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-hand-holding-usd me-1"></i> سياسة الاسترداد
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6><i class="fas fa-times-circle text-danger me-1"></i> قبل البدء</h6>
                        <ul class="mb-0">
                            <li>استرداد 100% — بدون شروط</li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <h6><i class="fas fa-clock text-warning me-1"></i> خلال الأسبوع الأول</h6>
                        <ul class="mb-0">
                            <li>استرداد 80% — بعد خصم رسوم التسجيل</li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <h6><i class="fas fa-calendar-minus text-muted me-1"></i> بعد الأسبوع الأول</h6>
                        <ul class="mb-0">
                            <li>استرداد 50% كحد أقصى</li>
                            <li>لا يُسترد أكثر من 50% مهما كانت الظروف</li>
                        </ul>
                    </div>
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-heartbeat me-1"></i>
                        <strong>استثناءات (100% استرداد):</strong> وفاة / عذر طبي معتمد / تقرير أكاديمي.
                    </div>
                </div>
            </div>
        </div>

        <!-- 📋 أمثلة عملية -->
        <div class="col-md-6 mt-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-calculator me-1"></i> أمثلة عملية
                </div>
                <div class="card-body">
                    <h6 class="mb-3">مثال 1: دفعة متأخرة 5 أيام (EGP 2,400)</h6>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>المستحق</span>
                            <strong>EGP 2,400</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between bg-warning text-dark">
                            <span>الغرامة (5%)</span>
                            <strong>EGP 120</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>الإجمالي</span>
                            <strong class="text-danger">EGP 2,520</strong>
                        </li>
                    </ul>

                    <h6 class="mb-3">مثال 2: استرداد بعد 10 أيام (رسوم EGP 8,000)</h6>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>الرسوم الأصلية</span>
                            <strong>EGP 8,000</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between bg-success text-white">
                            <span>المسترد (50%)</span>
                            <strong>EGP 4,000</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>المحتفظ به</span>
                            <strong>EGP 4,000</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- 📜 إجراءات رسمية -->
        <div class="col-12 mt-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <i class="fas fa-file-signature me-1"></i> إجراءات رسمية
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h6><i class="fas fa-user-check text-primary me-1"></i> التحقق من الهوية</h6>
                            <p class="small">يجب تقديم بطاقة الرقم القومي عند طلب الاسترداد أو تغيير الخطة.</p>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-file-contract text-success me-1"></i> العقد الإلكتروني</h6>
                            <p class="small">يتم توقيع العقد إلكترونيًا عند القبول — ويعتبر ملزمًا قانونيًا.</p>
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-shield-alt text-info me-1"></i> الحماية القانونية</h6>
                            <p class="small">جميع السياسات متوافقة مع قانون حماية المستهلك المصري رقم 181 لسنة 2018.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 📥 تنزيل السياسات -->
    <div class="card mt-4">
        <div class="card-body text-center">
            <h5 class="mb-3">
                <i class="fas fa-download me-1"></i> تنزيل سياسات الدفع الرسمية
            </h5>
            <div class="btn-group">
                <a href="#" class="btn btn-outline-primary">
                    <i class="fas fa-file-pdf me-1"></i> PDF
                </a>
                <a href="#" class="btn btn-outline-success">
                    <i class="fas fa-file-word me-1"></i> Word
                </a>
                <a href="#" class="btn btn-outline-info">
                    <i class="fas fa-print me-1"></i> طباعة
                </a>
            </div>
            <small class="text-muted d-block mt-2">
                آخر تحديث: 1 يناير 2026 — النسخة: 3.2
            </small>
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

// Download buttons
document.querySelectorAll('.btn-outline-primary, .btn-outline-success, .btn-outline-info').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const type = this.querySelector('i').classList.contains('fa-file-pdf') ? 'PDF' : 
                     this.querySelector('i').classList.contains('fa-file-word') ? 'Word' : 'طباعة';
        
        if (type === 'طباعة') {
            window.print();
        } else {
            showToast(`📥 جاري تنزيل سياسات الدفع (${type})...`, 'info');
            setTimeout(() => {
                showToast(`✅ تم التنزيل — الملف جاهز`, 'success');
            }, 1000);
        }
    });
});
</script>
@endpush