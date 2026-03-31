@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">إعدادات الدفع والموارد البشرية</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Global Alert (if unsaved changes) -->
    <div id="unsavedAlert" class="alert alert-warning alert-dismissible fade show border-0 rounded mb-4 d-none" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
            <div>
                <strong>⚠️ لديك تعديلات غير محفوظة</strong><br>
                <small class="opacity-75">لا تنسَ حفظ التغييرات قبل المغادرة</small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <!-- 📋 Settings Navigation -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                <a class="nav-link active" id="v-pills-payment-tab" data-bs-toggle="pill" href="#v-pills-payment" role="tab">
                    <i class="fas fa-file-invoice-dollar me-2"></i> خطط الدفع
                </a>
                <a class="nav-link" id="v-pills-scholarship-tab" data-bs-toggle="pill" href="#v-pills-scholarship" role="tab">
                    <i class="fas fa-graduation-cap me-2"></i> المنح الدراسية
                </a>
                <a class="nav-link" id="v-pills-penalty-tab" data-bs-toggle="pill" href="#v-pills-penalty" role="tab">
                    <i class="fas fa-exclamation-triangle me-2"></i> الغرامات
                </a>
                <a class="nav-link" id="v-pills-refund-tab" data-bs-toggle="pill" href="#v-pills-refund" role="tab">
                    <i class="fas fa-hand-holding-usd me-2"></i> الاسترداد
                </a>
                <a class="nav-link" id="v-pills-automation-tab" data-bs-toggle="pill" href="#v-pills-automation" role="tab">
                    <i class="fas fa-robot me-2"></i> الأتمتة
                </a>
                <!-- ✅ التعديل 1: إضافة تبويب الموظفين -->
                <a class="nav-link" id="v-pills-staff-tab" data-bs-toggle="pill" href="#v-pills-staff" role="tab">
                    <i class="fas fa-users me-2"></i> الموظفين
                </a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="tab-content" id="v-pills-tabContent">
                <!-- 📝 Payment Plans -->
                <div class="tab-pane fade show active" id="v-pills-payment" role="tabpanel">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-file-invoice-dollar me-1"></i> إعدادات خطط الدفع
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">أقصى عدد للأقساط</label>
                                        <select class="form-select" id="maxInstallments">
                                            <option value="2">2 أقساط</option>
                                            <option value="3" selected>3 أقساط</option>
                                            <option value="4">4 أقساط</option>
                                        </select>
                                        <div class="form-text">الحد الأقصى المسموح به لكل طالب</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">خصم الدفع المبكر</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="earlyDiscount" value="5" min="0" max="20">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <div class="form-text">يُطبق عند الدفع خلال 48 ساعة من الاستحقاق</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">رسوم إعداد الخطة</label>
                                        <div class="input-group">
                                            <span class="input-group-text">EGP</span>
                                            <input type="number" class="form-control" id="planFee" value="0" min="0">
                                        </div>
                                        <div class="form-text">0 = بدون رسوم</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <i class="fas fa-eye me-1"></i> معاينة الخطة
                                        </div>
                                        <div class="card-body">
                                            <h6 class="mb-3">خطة دفع مثال (بايثون — EGP 8,000)</h6>
                                            <ul class="list-group">
                                                <li class="list-group-item d-flex justify-content-between">
                                                    <span>الدفعة الأولى</span>
                                                    <strong>EGP 3,200</strong>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between">
                                                    <span>الدفعة الثانية</span>
                                                    <strong>EGP 2,400</strong>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between">
                                                    <span>الدفعة الثالثة</span>
                                                    <strong>EGP 2,400</strong>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between bg-success text-white">
                                                    <span>الإجمالي</span>
                                                    <strong>EGP 8,000</strong>
                                                </li>
                                            </ul>
                                            <small class="text-muted mt-2">* الخصم المبكر: 5% = EGP 400 عند الدفع خلال 48 ساعة</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 🎓 Scholarships -->
                <div class="tab-pane fade" id="v-pills-scholarship" role="tabpanel">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-graduation-cap me-1"></i> إعدادات المنح الدراسية
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">الحد الأدنى للتقييم</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="minScholarshipScore" value="75" min="50" max="100">
                                            <span class="input-group-text">/100</span>
                                        </div>
                                        <div class="form-text">أقل تقييم مطلوب للموافقة على أي منحة</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">أقصى نسبة منحة (عام)</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="maxScholarshipGeneral" value="50" min="0" max="100">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <div class="form-text">للوكلاء ورؤساء الأقسام</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">أقصى نسبة منحة (مدير عام)</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="maxScholarshipGM" value="100" min="0" max="100">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <div class="form-text">يتطلب موافقة المدير العام</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <i class="fas fa-chart-bar me-1"></i> معايير التقييم
                                        </div>
                                        <div class="card-body">
                                            <h6 class="mb-3">توزيع النقاط (المجموع: 100)</h6>
                                            <div class="mb-3">
                                                <div class="d-flex justify-content-between">
                                                    <small>الأكاديمي</small>
                                                    <small id="academicWeight">40%</small>
                                                </div>
                                                <input type="range" class="form-range" min="20" max="60" step="5" id="academicSlider" value="40">
                                            </div>
                                            <div class="mb-3">
                                                <div class="d-flex justify-content-between">
                                                    <small>المالي</small>
                                                    <small id="financialWeight">30%</small>
                                                </div>
                                                <input type="range" class="form-range" min="10" max="50" step="5" id="financialSlider" value="30">
                                            </div>
                                            <div class="mb-3">
                                                <div class="d-flex justify-content-between">
                                                    <small>الإمكانيات</small>
                                                    <small id="potentialWeight">30%</small>
                                                </div>
                                                <input type="range" class="form-range" min="10" max="50" step="5" id="potentialSlider" value="30">
                                            </div>
                                            <div class="alert alert-info mb-0">
                                                <i class="fas fa-info-circle me-1"></i> المجموع يجب أن يكون 100%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ⚠️ Penalties -->
                <div class="tab-pane fade" id="v-pills-penalty" role="tabpanel">
                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-exclamation-triangle me-1"></i> إعدادات الغرامات
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">بداية تطبيق الغرامة</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="penaltyStartDay" value="4" min="1" max="30">
                                            <span class="input-group-text">أيام</span>
                                        </div>
                                        <div class="form-text">بعد تاريخ الاستحقاق</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">نسبة الغرامة (بعد 3 أيام)</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="penaltyRate1" value="5" min="0" max="20">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <div class="form-text">على المبلغ المستحق</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">نسبة الغرامة (بعد 7 أيام)</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="penaltyRate2" value="10" min="0" max="30">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <div class="form-text">تُضاف إلى الغرامة الأولى</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <i class="fas fa-calendar-alt me-1"></i> معاينة الغرامة
                                        </div>
                                        <div class="card-body">
                                            <h6 class="mb-3">مثال: دفعة EGP 2,400 متأخرة</h6>
                                            <ul class="list-group">
                                                <li class="list-group-item d-flex justify-content-between">
                                                    <span>في اليوم 3</span>
                                                    <strong>EGP 0</strong>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between">
                                                    <span>في اليوم 4</span>
                                                    <strong class="text-danger">EGP 120</strong> (5%)
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between">
                                                    <span>في اليوم 8</span>
                                                    <strong class="text-danger">EGP 360</strong> (5% + 10%)
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between bg-warning text-dark">
                                                    <span>الإجمالي المستحق</span>
                                                    <strong>EGP 2,760</strong>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 💰 Refunds -->
                <div class="tab-pane fade" id="v-pills-refund" role="tabpanel">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-hand-holding-usd me-1"></i> إعدادات الاسترداد
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">الاسترداد قبل البدء</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="refundBeforeStart" value="100" min="0" max="100">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <div class="form-text">قبل بدء البرنامج</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">الاسترداد خلال الأسبوع الأول</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="refundWeek1" value="80" min="0" max="100">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <div class="form-text">خلال 7 أيام من البدء</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">الاسترداد بعد الأسبوع الأول</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="refundAfterWeek1" value="50" min="0" max="100">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <div class="form-text">بحد أقصى</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <i class="fas fa-heartbeat me-1"></i> الظروف الاستثنائية
                                        </div>
                                        <div class="card-body">
                                            <h6 class="mb-3">نسبة الاسترداد الكامل (100%)</h6>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="medicalRefund" checked>
                                                <label class="form-check-label" for="medicalRefund">
                                                    أسباب طبية (بمستند معتمد)
                                                </label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="academicRefund" checked>
                                                <label class="form-check-label" for="academicRefund">
                                                    صعوبات أكاديمية (بتقرير)
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="deathRefund" checked>
                                                <label class="form-check-label" for="deathRefund">
                                                    حالة وفاة
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 🤖 Automation -->
                <div class="tab-pane fade" id="v-pills-automation" role="tabpanel">
                    <div class="card">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-robot me-1"></i> إعدادات الأتمتة
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">تذكير تلقائي</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="autoReminder" checked>
                                            <label class="form-check-label" for="autoReminder">
                                                تفعيل التذكير التلقائي
                                            </label>
                                        </div>
                                        <div class="form-text">يُرسل تذكير قبل 3 أيام من الاستحقاق</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">تصعيد تلقائي</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="autoEscalation" checked>
                                            <label class="form-check-label" for="autoEscalation">
                                                تفعيل التصعيد التلقائي
                                            </label>
                                        </div>
                                        <div class="form-text">بعد 7 أيام تأخير، يُرسل لفريق التحصيل</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">إيقاف الدخول التلقائي</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="autoLock" checked>
                                            <label class="form-check-label" for="autoLock">
                                                تفعيل الإيقاف التلقائي
                                            </label>
                                        </div>
                                        <div class="form-text">بعد 14 يوم تأخير، يُوقف الدخول للدروس</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <i class="fas fa-clock me-1"></i> جدول الأتمتة
                                        </div>
                                        <div class="card-body">
                                            <ul class="list-group">
                                                <li class="list-group-item">
                                                    <strong>اليوم -3:</strong> تذكير عبر الواتساب
                                                </li>
                                                <li class="list-group-item">
                                                    <strong>اليوم 0:</strong> تذكير عبر البريد
                                                </li>
                                                <li class="list-group-item">
                                                    <strong>اليوم +3:</strong> تطبيق غرامة 5%
                                                </li>
                                                <li class="list-group-item">
                                                    <strong>اليوم +7:</strong> تصعيد لفريق التحصيل
                                                </li>
                                                <li class="list-group-item">
                                                    <strong>اليوم +14:</strong> إيقاف الدخول للدروس
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 👥 Staff Settings (NEW) -->
                <div class="tab-pane fade" id="v-pills-staff" role="tabpanel">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-users me-1"></i> إعدادات الموظفين
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- الرواتب -->
                                <div class="col-md-6">
                                    <h6><i class="fas fa-money-bill-wave me-1"></i> الرواتب</h6>
                                    <div class="mb-3">
                                        <label class="form-label">التأمينات الاجتماعية</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="socialInsurance" value="14" min="0" max="30">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <div class="form-text">من الراتب الأساسي</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">خصم التأخير</label>
                                        <div class="input-group">
                                            <span class="input-group-text">EGP</span>
                                            <input type="number" class="form-control" id="latenessDeduction" value="50" min="0">
                                            <span class="input-group-text">/ ساعة</span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">مكافأة الحضور المثالي</label>
                                        <div class="input-group">
                                            <span class="input-group-text">EGP</span>
                                            <input type="number" class="form-control" id="perfectAttendanceBonus" value="200" min="0">
                                        </div>
                                    </div>
                                </div>

                                <!-- السلف والقروض -->
                                <div class="col-md-6">
                                    <h6><i class="fas fa-hand-holding-usd me-1"></i> السلف والقروض</h6>
                                    <div class="mb-3">
                                        <label class="form-label">الحد الأقصى للسلفة</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="maxAdvancePercentage" value="50" min="10" max="100">
                                            <span class="input-group-text">%</span>
                                            <span class="input-group-text">من الراتب</span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">مدة السداد</label>
                                        <select class="form-select" id="advanceInstallments">
                                            <option value="1">1 شهر</option>
                                            <option value="2" selected>2 شهر</option>
                                            <option value="3">3 أشهر</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">غرامة تأخير السلفة</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="advanceLateFee" value="2" min="0" max="10">
                                            <span class="input-group-text">%</span>
                                            <span class="input-group-text">شهريًا</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- العمولات -->
                                <div class="col-12 mt-4">
                                    <h6><i class="fas fa-percentage me-1"></i> عمولات المبيعات</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="card bg-light">
                                                <div class="card-body">
                                                    <h6 class="text-center">كورسات عادية</h6>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control text-center" id="commissionStandard" value="5" min="0" max="20">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-light">
                                                <div class="card-body">
                                                    <h6 class="text-center">كورسات مميزة</h6>
                                                    <small class="text-muted">> EGP 10,000</small>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control text-center" id="commissionPremium" value="7" min="0" max="25">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-light">
                                                <div class="card-body">
                                                    <h6 class="text-center">طلاب سابقون</h6>
                                                    <small class="text-muted">Alumni</small>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control text-center" id="commissionAlumni" value="1" min="0" max="5">
                                                        <span class="input-group-text">%</span>
                                                        <span class="input-group-text">إضافية</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-check mt-3">
                                        <input class="form-check-input" type="checkbox" id="commissionOnFullPayment" checked>
                                        <label class="form-check-label" for="commissionOnFullPayment">
                                            احتساب العمولة بعد سداد الطالب 100% فقط
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="allowPartialCommission" disabled>
                                        <label class="form-check-label text-muted" for="allowPartialCommission">
                                            احتساب جزئي عند سداد 50% (تحت المراجعة)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ Save Controls -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div>
                    <button class="btn btn-outline-secondary me-2" id="resetBtn">
                        <i class="fas fa-undo me-1"></i> إعادة الضبط
                    </button>
                    <button class="btn btn-outline-info" id="previewBtn">
                        <i class="fas fa-eye me-1"></i> معاينة التغييرات
                    </button>
                </div>
                <div>
                    <button class="btn btn-outline-primary me-2" id="saveDraftBtn">
                        <i class="fas fa-save me-1"></i> حفظ كمسودة
                    </button>
                    <button class="btn btn-primary" id="saveSettingsBtn">
                        <i class="fas fa-check-circle me-1"></i> حفظ الإعدادات
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 📜 Settings History & Apply to Pending (NEW) -->
    <div class="card mt-3">
        <div class="card-body small">
            <div class="row">
                <div class="col-md-6">
                    <div class="d-flex">
                        <i class="fas fa-history me-1"></i>
                        <strong>آخر تحديث:</strong> 
                        <span id="lastUpdated">2 يناير 2026 — 2:15 م</span>
                    </div>
                    <div class="mt-1 d-flex">
                        <i class="fas fa-user me-1"></i>
                        <strong>بواسطة:</strong> 
                        <span id="updatedBy">محمد سيد (مدير حسابات)</span>
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <button class="btn btn-sm btn-outline-secondary" id="viewSettingsHistory">
                        <i class="fas fa-eye me-1"></i> عرض سجل التغييرات
                    </button>
                </div>
            </div>

            <!-- ✅ التعديل 3: تطبيق على الحالات الجارية -->
            <div class="alert alert-info mt-3 d-none" id="applyToPendingAlert">
                <i class="fas fa-info-circle me-1"></i>
                <strong>ملاحظة:</strong> التغييرات في <strong>الغرامات، الاسترداد، أو خطط الدفع</strong> 
                يمكن تطبيقها على <strong>جميع الطلبات الحالية</strong>.
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" id="applyToPending" checked>
                    <label class="form-check-label" for="applyToPending">
                        تطبيق التغييرات على الحالات الجارية (طلاب ومتأخرين حاليًا)
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Preview Changes -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-eye me-1"></i> معاينة التغييرات
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light">
                        <i class="fas fa-info-circle me-1"></i>
                        هذه المعاينة تُظهر كيف ستؤثر التغييرات على مثال طالب واحد.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-history me-1"></i> الإعدادات الحالية</h6>
                            <ul class="list-group mb-3">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>أقصى أقساط</span>
                                    <strong>3</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>خصم مبكر</span>
                                    <strong>5%</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>بداية الغرامة</span>
                                    <strong>4 أيام</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>العمولة (عادي)</span>
                                    <strong>5%</strong>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-sync-alt me-1"></i> الإعدادات المقترحة</h6>
                            <ul class="list-group mb-3">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>أقصى أقساط</span>
                                    <strong id="previewMaxInstallments">3</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>خصم مبكر</span>
                                    <strong id="previewEarlyDiscount">5%</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>بداية الغرامة</span>
                                    <strong id="previewPenaltyStart">4 أيام</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>العمولة (عادي)</span>
                                    <strong id="previewCommission">5%</strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="mb-3">تأثير التغييرات</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>البند</th>
                                            <th>الحالي</th>
                                            <th>المقترح</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>الإيرادات التقديرية (شهريًا)</td>
                                            <td>EGP 120,000</td>
                                            <td id="previewRevenue">EGP 120,000</td>
                                        </tr>
                                        <tr>
                                            <td>متوسط وقت التحصيل</td>
                                            <td>2.1 يوم</td>
                                            <td id="previewCollectionTime">2.1 يوم</td>
                                        </tr>
                                        <tr>
                                            <td>تكاليف الرواتب + عمولات</td>
                                            <td>EGP 35,000</td>
                                            <td id="previewPayrollCost">EGP 35,000</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Settings History -->
    <div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-history me-1"></i> سجل تغييرات الإعدادات
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>المسؤول</th>
                                    <th>التغيير</th>
                                    <th>القيمة القديمة</th>
                                    <th>القيمة الجديدة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2 يناير 2026<br><small>2:15 م</small></td>
                                    <td>محمد سيد</td>
                                    <td>الغرامات → بداية التحصيل</td>
                                    <td>3 أيام</td>
                                    <td>4 أيام</td>
                                </tr>
                                <tr>
                                    <td>15 ديسمبر 2025<br><small>11:30 ص</small></td>
                                    <td>نورا عبد الرحمن</td>
                                    <td>المنح → الحد الأدنى للتقييم</td>
                                    <td>70</td>
                                    <td>75</td>
                                </tr>
                                <tr>
                                    <td>1 ديسمبر 2025<br><small>4:20 م</small></td>
                                    <td>محمد سيد</td>
                                    <td>العمولات → كورسات مميزة</td>
                                    <td>5%</td>
                                    <td>7%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden Toast Container -->
    <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

</div>
@endsection

@push('scripts')
<script>
// === Settings State (Updated with staff settings) ===
let settings = {
    payment: {
        maxInstallments: 3,
        earlyDiscount: 5,
        planFee: 0
    },
    scholarship: {
        minScore: 75,
        maxGeneral: 50,
        maxGM: 100,
        weights: { academic: 40, financial: 30, potential: 30 }
    },
    penalty: {
        startDay: 4,
        rate1: 5,
        rate2: 10
    },
    refund: {
        beforeStart: 100,
        week1: 80,
        afterWeek1: 50,
        exceptions: { medical: true, academic: true, death: true }
    },
    automation: {
        reminder: true,
        escalation: true,
        lock: true
    },
    // ✅ التعديل 1: إضافة إعدادات الموظفين
    staff: {
        socialInsurance: 14,
        latenessDeduction: 50,
        perfectAttendanceBonus: 200,
        maxAdvancePercentage: 50,
        advanceInstallments: 2,
        advanceLateFee: 2,
        commission: {
            standard: 5,
            premium: 7,
            alumni: 1,
            onFullPayment: true
        }
    }
};

// === Helper: Show Toast ===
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

// === Initialize Settings UI ===
document.addEventListener('DOMContentLoaded', function() {
    // Set initial values (including staff)
    document.getElementById('socialInsurance').value = settings.staff.socialInsurance;
    document.getElementById('latenessDeduction').value = settings.staff.latenessDeduction;
    document.getElementById('perfectAttendanceBonus').value = settings.staff.perfectAttendanceBonus;
    document.getElementById('maxAdvancePercentage').value = settings.staff.maxAdvancePercentage;
    document.getElementById('advanceInstallments').value = settings.staff.advanceInstallments;
    document.getElementById('advanceLateFee').value = settings.staff.advanceLateFee;
    document.getElementById('commissionStandard').value = settings.staff.commission.standard;
    document.getElementById('commissionPremium').value = settings.staff.commission.premium;
    document.getElementById('commissionAlumni').value = settings.staff.commission.alumni;
    document.getElementById('commissionOnFullPayment').checked = settings.staff.commission.onFullPayment;
    
    // Existing settings...
    document.getElementById('maxInstallments').value = settings.payment.maxInstallments;
    document.getElementById('earlyDiscount').value = settings.payment.earlyDiscount;
    document.getElementById('planFee').value = settings.payment.planFee;
    
    document.getElementById('minScholarshipScore').value = settings.scholarship.minScore;
    document.getElementById('maxScholarshipGeneral').value = settings.scholarship.maxGeneral;
    document.getElementById('maxScholarshipGM').value = settings.scholarship.maxGM;
    
    document.getElementById('penaltyStartDay').value = settings.penalty.startDay;
    document.getElementById('penaltyRate1').value = settings.penalty.rate1;
    document.getElementById('penaltyRate2').value = settings.penalty.rate2;
    
    document.getElementById('refundBeforeStart').value = settings.refund.beforeStart;
    document.getElementById('refundWeek1').value = settings.refund.week1;
    document.getElementById('refundAfterWeek1').value = settings.refund.afterWeek1;
    
    document.getElementById('autoReminder').checked = settings.automation.reminder;
    document.getElementById('autoEscalation').checked = settings.automation.escalation;
    document.getElementById('autoLock').checked = settings.automation.lock;
    
    // Slider listeners
    document.getElementById('academicSlider').addEventListener('input', updateWeights);
    document.getElementById('financialSlider').addEventListener('input', updateWeights);
    document.getElementById('potentialSlider').addEventListener('input', updateWeights);
    
    // Save buttons
    document.getElementById('saveSettingsBtn').addEventListener('click', saveSettings);
    document.getElementById('saveDraftBtn').addEventListener('click', saveDraft);
    document.getElementById('resetBtn').addEventListener('click', resetSettings);
    document.getElementById('previewBtn').addEventListener('click', previewChanges);
    document.getElementById('viewSettingsHistory').addEventListener('click', showHistory);
    
    // Unsaved changes detection
    const formInputs = document.querySelectorAll('input, select, textarea');
    formInputs.forEach(input => {
        input.addEventListener('change', markUnsaved);
        input.addEventListener('input', markUnsaved);
    });
    
    // ✅ التعديل 3: إظهار تحذير "تطبيق على الحالات الجارية" عند تغيير إعدادات حرجة
    const criticalInputs = [
        'penaltyStartDay', 'penaltyRate1', 'penaltyRate2',
        'refundWeek1', 'refundAfterWeek1',
        'maxInstallments', 'earlyDiscount'
    ];
    criticalInputs.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', function() {
                document.getElementById('applyToPendingAlert').classList.remove('d-none');
            });
        }
    });
});

// === Update Weight Sliders ===
function updateWeights() {
    const academic = parseInt(document.getElementById('academicSlider').value);
    const financial = parseInt(document.getElementById('financialSlider').value);
    const potential = 100 - academic - financial;
    
    if (potential >= 10 && potential <= 50) {
        document.getElementById('financialSlider').value = financial;
        document.getElementById('potentialSlider').value = potential;
        
        document.getElementById('academicWeight').textContent = `${academic}%`;
        document.getElementById('financialWeight').textContent = `${financial}%`;
        document.getElementById('potentialWeight').textContent = `${potential}%`;
    }
}

// === Mark Unsaved Changes ===
function markUnsaved() {
    document.getElementById('unsavedAlert').classList.remove('d-none');
}

// === Save Settings ===
function saveSettings() {
    // Update settings object
    settings.staff.socialInsurance = parseInt(document.getElementById('socialInsurance').value);
    settings.staff.latenessDeduction = parseInt(document.getElementById('latenessDeduction').value);
    settings.staff.perfectAttendanceBonus = parseInt(document.getElementById('perfectAttendanceBonus').value);
    settings.staff.maxAdvancePercentage = parseInt(document.getElementById('maxAdvancePercentage').value);
    settings.staff.advanceInstallments = parseInt(document.getElementById('advanceInstallments').value);
    settings.staff.advanceLateFee = parseInt(document.getElementById('advanceLateFee').value);
    settings.staff.commission.standard = parseInt(document.getElementById('commissionStandard').value);
    settings.staff.commission.premium = parseInt(document.getElementById('commissionPremium').value);
    settings.staff.commission.alumni = parseInt(document.getElementById('commissionAlumni').value);
    settings.staff.commission.onFullPayment = document.getElementById('commissionOnFullPayment').checked;
    
    // Existing updates...
    settings.payment.maxInstallments = parseInt(document.getElementById('maxInstallments').value);
    settings.payment.earlyDiscount = parseInt(document.getElementById('earlyDiscount').value);
    
    // Update history
    document.getElementById('lastUpdated').textContent = new Date().toLocaleString('ar-EG', {
        day: 'numeric', month: 'long', year: 'numeric',
        hour: 'numeric', minute: '2-digit'
    }).replace(',', ' —');
    document.getElementById('updatedBy').textContent = 'محمد سيد (مدير حسابات)';
    
    // Hide alerts
    document.getElementById('unsavedAlert').classList.add('d-none');
    document.getElementById('applyToPendingAlert').classList.add('d-none');
    
    showToast('✅ تم حفظ إعدادات الدفع والموارد البشرية بنجاح', 'success');
}

// === Save Draft ===
function saveDraft() {
    showToast('📥 تم حفظ التغييرات كمسودة', 'info');
    localStorage.setItem('accountingSettingsDraft', JSON.stringify(settings));
}

// === Reset Settings ===
function resetSettings() {
    if (confirm('هل أنت متأكد من إعادة الضبط؟ سيتم فقدان جميع التغييرات غير المحفوظة.')) {
        document.getElementById('unsavedAlert').classList.add('d-none');
        document.getElementById('applyToPendingAlert').classList.add('d-none');
        location.reload();
    }
}

// === Preview Changes ===
function previewChanges() {
    const modal = new bootstrap.Modal(document.getElementById('previewModal'));
    
    // Update preview values
    document.getElementById('previewMaxInstallments').textContent = 
        document.getElementById('maxInstallments').value;
    document.getElementById('previewEarlyDiscount').textContent = 
        document.getElementById('earlyDiscount').value + '%';
    document.getElementById('previewPenaltyStart').textContent = 
        document.getElementById('penaltyStartDay').value + ' أيام';
    document.getElementById('previewCommission').textContent = 
        document.getElementById('commissionStandard').value + '%';
    
    // Simple calculations
    const revenue = 120000;
    document.getElementById('previewRevenue').textContent = `EGP ${revenue.toLocaleString()}`;
    document.getElementById('previewCollectionTime').textContent = '2.1 يوم';
    document.getElementById('previewPayrollCost').textContent = `EGP 35,000`;
    
    modal.show();
}

// === Show History ===
function showHistory() {
    const modal = new bootstrap.Modal(document.getElementById('historyModal'));
    modal.show();
}
</script>
@endpush