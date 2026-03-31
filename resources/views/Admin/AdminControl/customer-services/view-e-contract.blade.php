@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.student.profile', 187) }}">الملف المالي — أحمد سمير</a></li>
    <li class="breadcrumb-item active">عرض العقد الإلكتروني</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-file-contract me-1"></i> العقد الإلكتروني
                    </h5>
                    <div class="btn-group">
                        <button class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-download me-1"></i> تنزيل
                        </button>
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-print me-1"></i> طباعة
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h4 class="mb-1">عقد تسجيل في برنامج تدريبي</h4>
                        <p class="text-muted">رقم العقد: #CON-2026-0187</p>
                        <div class="border-bottom mb-3"></div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>بيانات الطالب</h6>
                            <ul class="list-unstyled">
                                <li><strong>الاسم:</strong> أحمد سمير</li>
                                <li><strong>الرقم القومي:</strong> 29912345678901</li>
                                <li><strong>الجوال:</strong> +201001234567</li>
                                <li><strong>البريد:</strong> ahmed.samy@example.com</li>
                                <li><strong>التاريخ:</strong> 1 يناير 2026</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>تفاصيل البرنامج</h6>
                            <ul class="list-unstyled">
                                <li><strong>البرنامج:</strong> بايثون — المستوى المتقدم</li>
                                <li><strong>المدة:</strong> 3 أشهر</li>
                                <li><strong>عدد الساعات:</strong> 120 ساعة</li>
                                <li><strong>تاريخ البدء:</strong> 5 يناير 2026</li>
                                <li><strong>نوع الدفع:</strong> 3 أقساط</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h6>الرسوم والدفع</h6>
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>الدفعة</th>
                                    <th>المبلغ</th>
                                    <th>تاريخ الاستحقاق</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>EGP 3,200</td>
                                    <td>1 يناير 2026</td>
                                    <td><span class="badge bg-success">مدفوع</span></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>EGP 2,400</td>
                                    <td>28 ديسمبر 2025</td>
                                    <td><span class="badge bg-danger">متأخر</span></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>EGP 2,400</td>
                                    <td>27 يناير 2026</td>
                                    <td><span class="badge bg-light text-dark">في الانتظار</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mb-4">
                        <h6>البنود الرئيسية</h6>
                        <ol>
                            <li>الطالب ملتزم بدفع المبالغ في المواعيد المحددة.</li>
                            <li>في حالة التأخير >3 أيام، تُطبق غرامة 5%.</li>
                            <li>الطالب له حق الاسترداد وفق السياسة المعلنة.</li>
                            <li>المركز غير مسؤول عن انقطاع الإنترنت لدى الطالب.</li>
                            <li>العقد ساري المفعول من تاريخ التوقيع الإلكتروني.</li>
                        </ol>
                    </div>
                    
                    <div class="border-top pt-3">
                        <div class="row">
                            <div class="col-md-6 text-center">
                                <p class="mb-1"><strong>توقيع الطالب</strong></p>
                                <div class="border p-2 mb-2">
                                    أحمد سمير<br>
                                    <small>1 يناير 2026 — 2:15 م</small>
                                </div>
                                <p class="text-muted small">تم التوقيع إلكترونيًا عبر النظام</p>
                            </div>
                            <div class="col-md-6 text-center">
                                <p class="mb-1"><strong>ختم المركز</strong></p>
                                <div class="border p-2 mb-2">
                                    <img src="/dist/img/stamp.png" alt="ختم" width="80">
                                </div>
                                <p class="text-muted small">ENSKIPA — مركز التدريب المعتمد</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.btn-outline-primary, .btn-outline-secondary').forEach(btn => {
    btn.addEventListener('click', function() {
        const action = this.querySelector('i').classList.contains('fa-download') ? 'تنزيل' : 'طباعة';
        alert(`✅ جاري ${action} العقد (#CON-2026-0187)`);
    });
});
</script>
@endpush
@endsection