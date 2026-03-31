@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active">لوحة تحكم خدمة العملاء</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Alerts -->
    <div class="alert alert-warning alert-dismissible fade show border-0 rounded mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
            <div>
                <strong>⚠️ 4 طلبات عاجلة</strong><br>
                <small class="opacity-75">
                    أحمد سمير (تصعيد مالي) • سارة حسن (منحة) • محمد علي (دفع متأخر) • فاطمة (شكوى)
                </small>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <!-- 📊 KPIs -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">24</h5>
                    <small>طلاب جدد هذا الأسبوع</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">92%</h5>
                    <small>معدل الرضا</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">7</h5>
                    <small>طلبات مفتوحة</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">2</h5>
                    <small>شكاوى نشطة</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-bolt me-1"></i> إجراءات سريعة
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('customer-services.customer-financial-profile') }}" class="btn btn-outline-primary">
                            <i class="fas fa-user-graduate me-1"></i> ملف طالب جديد
                        </a>
                        <a href="{{ route('customer-services.add-new-student') }}" class="btn btn-outline-success">
                            <i class="fas fa-plus me-1"></i> إضافة طالب
                        </a>
                        <a href="{{ route('customer-services.submit-financial-escalation') }}" class="btn btn-outline-warning">
                            <i class="fas fa-exclamation-triangle me-1"></i> طلب تصعيد
                        </a>
                        <a href="{{ route('customer-services.complaints') }}" class="btn btn-outline-danger">
                            <i class="fas fa-file-contract me-1"></i> تسجيل شكوى
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-comments me-1"></i> آخر المحادثات
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <div>
                                <strong>أحمد سمير</strong><br>
                                <small class="text-muted">"أنا مدفعتش عشان مفيش فلوس"</small>
                            </div>
                            <small class="text-muted">10:15 ص</small>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <div>
                                <strong>سارة حسن</strong><br>
                                <small class="text-muted">"عايزة أغير الكورس"</small>
                            </div>
                            <small class="text-muted">9:30 ص</small>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <div>
                                <strong>محمد علي</strong><br>
                                <small class="text-muted">"الدروس مش شغالة"</small>
                            </div>
                            <small class="text-muted">8:45 ص</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 📈 Weekly Stats -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i> أداء الفريق — الأسبوع الحالي
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>الموظف</th>
                                    <th>الطلاب الجدد</th>
                                    <th>الطلبات</th>
                                    <th>المغلقة</th>
                                    <th>رضا العملاء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>نورا عبد الرحمن</strong></td>
                                    <td>8</td>
                                    <td>12</td>
                                    <td>10</td>
                                    <td><span class="badge bg-success">95%</span></td>
                                </tr>
                                <tr>
                                    <td><strong>عمر حسن</strong></td>
                                    <td>6</td>
                                    <td>9</td>
                                    <td>7</td>
                                    <td><span class="badge bg-success">92%</span></td>
                                </tr>
                                <tr>
                                    <td><strong>ليلى محمود</strong></td>
                                    <td>4</td>
                                    <td>11</td>
                                    <td>9</td>
                                    <td><span class="badge bg-warning text-dark">88%</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-star me-1"></i> أعلى تقييم
                </div>
                <div class="card-body text-center">
                    <img src="/dist/img/1.jpg" alt="نورا" class="avatar-img rounded-circle mb-2" width="60">
                    <h5>نورا عبد الرحمن</h5>
                    <div class="display-5">95%</div>
                    <small class="text-muted">رضا العملاء</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Pending Actions -->
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <i class="fas fa-tasks me-1"></i> المهام المطلوبة
        </div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>الطالب</th>
                        <th>النوع</th>
                        <th>المطلوب</th>
                        <th>المسؤول</th>
                        <th>الوقت المتبقي</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>أحمد سمير</strong></td>
                        <td><span class="badge bg-warning text-dark">تصعيد</span></td>
                        <td>مراجعة الطلب</td>
                        <td>نورا عبد الرحمن</td>
                        <td><span class="badge bg-danger">3h 12m</span></td>
                    </tr>
                    <tr>
                        <td><strong>فاطمة أحمد</strong></td>
                        <td><span class="badge bg-danger">شكوى</span></td>
                        <td>رد رسمي</td>
                        <td>ليلى محمود</td>
                        <td><span class="badge bg-dark">24h</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showToast(){} // placeholder
</script>
@endpush
@endsection