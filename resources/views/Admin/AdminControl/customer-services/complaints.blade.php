@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">إدارة الشكاوى</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-file-contract me-1"></i> تسجيل شكوى جديدة
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border mb-4">
                        <i class="fas fa-info-circle me-1"></i>
                        <strong>تنبيه:</strong> الشكوى تُرسل فورًا إلى <strong>مدير الجودة</strong>، وستتلقى رقم مرجعي خلال دقيقة.
                    </div>
                    
                    <form id="complaintForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">اسم الطالب <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" value="أحمد سمير">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">رقم الطالب</label>
                                <input type="text" class="form-control" value="#STU-2026-0187">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">نوع الشكوى <span class="text-danger">*</span></label>
                            <select class="form-select" required>
                                <option value="">اختر النوع</option>
                                <option>جودة المحتوى</option>
                                <option selected>أداء المُدرّس</option>
                                <option>مشكلة تقنية</option>
                                <option>خدمة عملاء</option>
                                <option>غير ذلك</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">التفاصيل <span class="text-danger">*</span></label>
                            <textarea class="form-control" rows="4" required>الأستاذ بيشرح بسرعة كبيرة، ومفيش وقت للأسئلة. الدروس مش مفهومة.</textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">المرفقات (اختياري)</label>
                            <input type="file" class="form-control" multiple accept="image/*,.pdf">
                            <div class="form-text">لقطات شاشة، تسجيلات، مستندات</div>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="urgentComplaint" checked>
                            <label class="form-check-label" for="urgentComplaint">
                                <strong>عاجل</strong> — الطالب يهدد بالإلغاء
                            </label>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> رجوع
                            </button>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-paper-plane me-1"></i> تسجيل الشكوى
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-file-alt me-1"></i> إجراءات الشكوى
                </div>
                <div class="card-body small">
                    <ol class="mb-0">
                        <li>تسجيل الشكوى ورقم مرجعي (#COMP-2026-001)</li>
                        <li>مراجعة أولية خلال ساعة</li>
                        <li>مقابلة مع الطالب خلال 24 ساعة</li>
                        <li>اتخاذ إجراء تصحيحي خلال 72 ساعة</li>
                        <li>تقرير نهائي وإغلاق</li>
                    </ol>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-history me-1"></i> الشكاوى النشطة
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <small class="text-muted">2 يناير — 10:30</small><br>
                            <strong>أحمد سمير</strong><br>
                            <span class="badge bg-danger">قيد المراجعة</span>
                        </li>
                        <li class="list-group-item">
                            <small class="text-muted">1 يناير — 14:20</small><br>
                            <strong>سارة حسن</strong><br>
                            <span class="badge bg-success">تم الحل</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('complaintForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    alert('✅ تم تسجيل الشكوى (#COMP-2026-001)\nسيتم الاتصال بالطالب خلال ساعة');
});
</script>
@endpush
@endsection