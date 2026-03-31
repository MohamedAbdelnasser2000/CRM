@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">مكتبة المعرفة</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" placeholder="ابحث في مكتبة المعرفة...">
                        <button class="btn btn-outline-light" type="button">بحث</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><i class="fas fa-question-circle text-primary me-1"></i> كيف أغير الكورس بعد التسجيل؟</h6>
                                <small>محدث: اليوم</small>
                            </div>
                            <p class="mb-1 text-muted">يمكن تغيير الكورس خلال 72 ساعة من الدفع...</p>
                        </a>
                        
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><i class="fas fa-question-circle text-primary me-1"></i> هل يوجد خصم للأخوة؟</h6>
                                <small>محدث: 28 ديسمبر</small>
                            </div>
                            <p class="mb-1 text-muted">نعم، خصم 10% للأخ الثاني، 15% للثالث...</p>
                        </a>
                        
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><i class="fas fa-question-circle text-primary me-1"></i> ما هي خطوات طلب منحة؟</h6>
                                <small>محدث: 15 ديسمبر</small>
                            </div>
                            <p class="mb-1 text-muted">1. تواصل مع خدمة العملاء، 2. أرسل المستندات...</p>
                        </a>
                        
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><i class="fas fa-question-circle text-primary me-1"></i> كيف أسترد أموالي؟</h6>
                                <small>محدث: 10 ديسمبر</small>
                            </div>
                            <p class="mb-1 text-muted">الاسترداد متاح خلال 7 أيام من البدء...</p>
                        </a>
                        
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><i class="fas fa-question-circle text-primary me-1"></i> ما هو نظام الغرامات؟</h6>
                                <small>محدث: 1 يناير</small>
                            </div>
                            <p class="mb-1 text-muted">تبدأ الغرامة بعد 3 أيام تأخير (5%)...</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-tags me-1"></i> التصنيفات
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary btn-sm text-start">
                            <i class="fas fa-file-invoice-dollar me-2"></i> الدفع والتمويل
                        </button>
                        <button class="btn btn-outline-info btn-sm text-start">
                            <i class="fas fa-graduation-cap me-2"></i> المنح الدراسية
                        </button>
                        <button class="btn btn-outline-warning btn-sm text-start">
                            <i class="fas fa-hand-holding-usd me-2"></i> الاسترداد
                        </button>
                        <button class="btn btn-outline-danger btn-sm text-start">
                            <i class="fas fa-exclamation-triangle me-2"></i> الشكاوى
                        </button>
                        <button class="btn btn-outline-secondary btn-sm text-start">
                            <i class="fas fa-laptop-code me-2"></i> الدعم الفني
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-bolt me-1"></i> الأكثر بحثًا
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fas fa-arrow-right text-primary me-2"></i>
                            <small>كيف أحصل على خصم؟</small>
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-arrow-right text-primary me-2"></i>
                            <small>ما هي شروط المنحة؟</small>
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-arrow-right text-primary me-2"></i>
                            <small>كيف أوقف الاشتراك؟</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <i class="fas fa-plus-circle me-1"></i> إضافة محتوى جديد
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-10">
                    <input type="text" class="form-control" placeholder="اكتب سؤالاً جديداً...">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-primary w-100">
                        <i class="fas fa-plus me-1"></i> إضافة
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.list-group-item-action').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        alert('جاري فتح المقالة...\nالعنوان: ' + this.querySelector('h6').textContent.trim());
    });
});
</script>
@endpush
@endsection