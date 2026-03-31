@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">تقرير أداء الموظف</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-1"></i> تقرير أداء الفريق — يناير 2026
                    </h5>
                    <div class="btn-group">
                        <button class="btn btn-sm btn-outline-light">أسبوعي</button>
                        <button class="btn btn-sm btn-outline-light active">شهري</button>
                        <button class="btn btn-sm btn-outline-light">سنوي</button>
                    </div>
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
                                    <th>معدل الحل (%)</th>
                                    <th>رضا العملاء</th>
                                    <th>الأخطاء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-success">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <img src="/dist/img/1.jpg" alt="نورا" class="avatar-img rounded-circle">
                                            </div>
                                            <strong>نورا عبد الرحمن</strong>
                                        </div>
                                    </td>
                                    <td>24</td>
                                    <td>42</td>
                                    <td>38</td>
                                    <td><span class="badge bg-success">90%</span></td>
                                    <td><span class="badge bg-success">95%</span></td>
                                    <td><span class="badge bg-light text-dark">1</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <img src="/dist/img/2.jpg" alt="عمر" class="avatar-img rounded-circle">
                                            </div>
                                            <strong>عمر حسن</strong>
                                        </div>
                                    </td>
                                    <td>18</td>
                                    <td>35</td>
                                    <td>29</td>
                                    <td><span class="badge bg-info">83%</span></td>
                                    <td><span class="badge bg-success">92%</span></td>
                                    <td><span class="badge bg-light text-dark">2</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <img src="/dist/img/3.jpg" alt="ليلى" class="avatar-img rounded-circle">
                                            </div>
                                            <strong>ليلى محمود</strong>
                                        </div>
                                    </td>
                                    <td>12</td>
                                    <td>31</td>
                                    <td>25</td>
                                    <td><span class="badge bg-warning text-dark">81%</span></td>
                                    <td><span class="badge bg-warning text-dark">88%</span></td>
                                    <td><span class="badge bg-danger">4</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-trophy me-1"></i> الترتيب الشهري
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-medal text-warning me-2"></i>
                                <strong>نورا عبد الرحمن</strong>
                            </div>
                            <span class="badge bg-success">95%</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-medal text-secondary me-2"></i>
                                <strong>عمر حسن</strong>
                            </div>
                            <span class="badge bg-success">92%</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-medal text-brown me-2"></i>
                                <strong>ليلى محمود</strong>
                            </div>
                            <span class="badge bg-warning text-dark">88%</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-exclamation-triangle me-1"></i> ملاحظات الأداء
                </div>
                <div class="card-body">
                    <div class="alert alert-light p-2 mb-2">
                        <i class="fas fa-check text-success me-1"></i>
                        <strong>نورا:</strong> أداء متميز — تواصل ممتاز مع الطلاب.
                    </div>
                    <div class="alert alert-light p-2 mb-2">
                        <i class="fas fa-info-circle text-info me-1"></i>
                        <strong>عمر:</strong> يحتاج تدريب على التعامل مع الشكاوى المعقدة.
                    </div>
                    <div class="alert alert-light p-2 mb-0">
                        <i class="fas fa-exclamation-triangle text-danger me-1"></i>
                        <strong>ليلى:</strong> 4 أخطاء في تسجيل الدفعات — مطلوب مراجعة فورية.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showToast(){} // placeholder
</script>
@endpush
@endsection