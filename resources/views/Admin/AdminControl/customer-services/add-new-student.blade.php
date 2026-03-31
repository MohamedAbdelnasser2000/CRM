@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">إضافة طالب جديد</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus me-1"></i> إضافة طالب جديد
                    </h5>
                </div>
                <div class="card-body">
                    <form id="newStudentForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" value="أحمد سمير">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">الرقم القومي</label>
                                <input type="text" class="form-control" value="29912345678901">
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">الجوال <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">+20</span>
                                    <input type="tel" class="form-control" value="1001234567">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" value="ahmed.samy@example.com">
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">البرنامج <span class="text-danger">*</span></label>
                                <select class="form-select">
                                    <option>اختر البرنامج</option>
                                    <option selected>بايثون — المستوى المتقدم</option>
                                    <option>Frontend Development</option>
                                    <option>Data Science</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">المستوى</label>
                                <select class="form-select">
                                    <option>مبتدئ</option>
                                    <option selected>متوسط</option>
                                    <option>متقدم</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">العنوان</label>
                            <input type="text" class="form-control" value="القاهرة، مدينة نصر، شارع التسعين">
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">تاريخ الميلاد</label>
                                <input type="date" class="form-control" value="1999-05-15">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">الجامعة / العمل</label>
                                <input type="text" class="form-control" value="جامعة عين شمس">
                            </div>
                        </div>
                        
                        <h6 class="mt-4 mb-3">خطة الدفع المقترحة</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>دفع كامل</h6>
                                        <div class="display-6 text-success">EGP 7,600</div>
                                        <small class="text-muted">-5% خصم</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>دفعتين</h6>
                                        <div class="display-6">EGP 8,000</div>
                                        <small class="text-muted">4K + 4K</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>3 أقساط</h6>
                                        <div class="display-6">EGP 8,000</div>
                                        <small class="text-muted">3.2K + 2.4K + 2.4K</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="sendContract" checked>
                            <label class="form-check-label" for="sendContract">
                                إرسال العقد الإلكتروني فور الحفظ
                            </label>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> رجوع
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check me-1"></i> حفظ الطالب
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-lightbulb me-1"></i> نصائح سريعة
                </div>
                <div class="card-body small">
                    <ul class="mb-0">
                        <li>تأكد من صحة رقم الجوال — هيستخدم في التحقق</li>
                        <li>اكتب اسم البرنامج كاملاً — مثلاً: "بايثون — المستوى المتقدم"</li>
                        <li>لو الطالب سابق، اكتب "Alumni" في ملاحظات</li>
                        <li>الدفع الكامل = خصم 5% تلقائي</li>
                    </ul>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-file-contract me-1"></i> نموذج العقد
                </div>
                <div class="card-body text-center">
                    <img src="/dist/img/contract-preview.jpg" alt="نموذج عقد" class="img-fluid rounded mb-2">
                    <button class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-1"></i> معاينة العقد
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('newStudentForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    alert('✅ تم حفظ الطالب الجديد: أحمد سمير\nرقم الطالب: #STU-2026-0188');
});
</script>
@endpush
@endsection