@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('accounting.escalations') }}">طلبات التصعيد</a></li>
    <li class="breadcrumb-item active">تحليل الإيرادات — التصعيد المالي</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 📊 Executive Summary -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="totalEscalations">12</span></h5>
                    <small class="text-muted">إجمالي التصعيدات</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="revenueImpact">+EGP 18,400</span></h5>
                    <small>أثر إيجابي على الإيرادات</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="scholarshipCost">EGP 12,000</span></h5>
                    <small>تكلفة المنح المُعتمدة</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="conversionRate">83%</span></h5>
                    <small>معدل التحويل بعد التصعيد</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔍 Filter Controls -->
    <div class="row mb-4">
        <div class="col-md-3">
            <label class="form-label">الفترة</label>
            <select class="form-select" id="periodFilter">
                <option value="7">آخر 7 أيام</option>
                <option value="30" selected>آخر 30 يومًا</option>
                <option value="90">آخر 90 يومًا</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">نوع التصعيد</label>
            <select class="form-select" id="typeFilter">
                <option value="all">جميع الأنواع</option>
                <option value="scholarship">منح دراسية</option>
                <option value="payment-plan">خطط دفع</option>
                <option value="both">الاثنان معًا</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100" id="applyFilter">
                <i class="fas fa-filter me-1"></i> تطبيق
            </button>
        </div>
    </div>

    <!-- 📈 Charts Row -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-1"></i> تأثير التصعيد على الإيرادات
                    </h5>
                    <small class="text-muted">المقارنة: المتوقع vs. الفعلي</small>
                </div>
                <div class="card-body">
                    <canvas id="revenueImpactChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-pie-chart me-1"></i> توزيع قرارات التصعيد
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="escalationDecisionsChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Escalation Revenue Analysis Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-info text-white">
            <h4 class="mb-0">
                <i class="fas fa-money-bill-wave me-1"></i> تحليل إيرادات التصعيد المالي
            </h4>
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-light" id="exportBtn">
                    <i class="fas fa-download me-1"></i> تصدير
                </button>
                <button class="btn btn-sm btn-outline-light" id="refreshBtn">
                    <i class="fas fa-sync-alt me-1"></i> تحديث
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="revenueAnalysisTable">
                    <thead>
                        <tr>
                            <th>الطالب</th>
                            <th>النوع</th>
                            <th>الإيرادات الأصلية</th>
                            <th>الإيرادات بعد التصعيد</th>
                            <th>الفرق</th>
                            <th>الحالة</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Scholarship -->
                        <tr class="table-info">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="أحمد سمير" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>أحمد سمير</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-info">منحة</span></td>
                            <td>EGP 8,000</td>
                            <td>EGP 4,000</td>
                            <td class="text-danger">-EGP 4,000</td>
                            <td><span class="badge bg-success">مسجّل</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-info view-details" data-id="1">
                                    <i class="fas fa-eye me-1"></i> تفاصيل
                                </button>
                            </td>
                        </tr>

                        <!-- Payment Plan -->
                        <tr class="table-warning">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="سارة حسن" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>سارة حسن</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-warning text-dark">خطة دفع</span></td>
                            <td>EGP 8,000</td>
                            <td>EGP 8,000</td>
                            <td class="text-success">+EGP 0</td>
                            <td><span class="badge bg-success">مسجّل</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning view-details" data-id="2">
                                    <i class="fas fa-eye me-1"></i> تفاصيل
                                </button>
                            </td>
                        </tr>

                        <!-- Combined -->
                        <tr class="table-primary">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="محمد علي" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>محمد علي</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-primary">منحة + دفع</span></td>
                            <td>EGP 8,000</td>
                            <td>EGP 5,600</td>
                            <td class="text-warning">-EGP 2,400</td>
                            <td><span class="badge bg-success">مسجّل</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary view-details" data-id="3">
                                    <i class="fas fa-eye me-1"></i> تفاصيل
                                </button>
                            </td>
                        </tr>

                        <!-- Rejected -->
                        <tr class="table-secondary">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="/dist/img/person.png" alt="خالد إبراهيم" class="avatar-img rounded-circle">
                                    </div>
                                    <strong>خالد إبراهيم</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-secondary">مرفوض</span></td>
                            <td>EGP 8,000</td>
                            <td>EGP 0</td>
                            <td class="text-danger">-EGP 8,000</td>
                            <td><span class="badge bg-danger">منسحب</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary view-details" data-id="4">
                                    <i class="fas fa-eye me-1"></i> تفاصيل
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 📊 Key Insights -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-lightbulb me-1"></i> رؤى رئيسية
                </div>
                <div class="card-body">
                    <ul>
                        <li><strong>المنح تقلل الإيرادات</strong> لكنها تزيد التحويل بنسبة 42%</li>
                        <li><strong>خطط الدفع</strong> تحافظ على 100% من الإيرادات مع تقليل التسرب</li>
                        <li><strong>الطلاب المرفوضون</strong> يمثلون خسارة محتملة بقيمة EGP 8,000 للطالب</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-chart-pie me-1"></i> مؤشرات الأداء
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <div class="display-5 text-success">83%</div>
                            <small>معدل التحويل بعد التصعيد</small>
                        </div>
                        <div class="col">
                            <div class="display-5 text-info">1.8x</div>
                            <small>ROI للموافقة على التصعيد</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 📜 Escalation Revenue Policy -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-file-contract me-1"></i> سياسة الإيرادات — التصعيد المالي
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-graduation-cap text-info me-1"></i> المنح الدراسية</h6>
                    <ul class="mb-0">
                        <li><strong>حتى 50%:</strong> لا يؤثر على الربحية (الطلاب المميزون)</li>
                        <li><strong>أكثر من 50%:</strong> يتطلب تحليل ROI مسبق</li>
                        <li><strong>100%:</strong> فقط للطلاب الاستثنائيين (موافقة المدير العام)</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-file-invoice-dollar text-warning me-1"></i> خطط الدفع</h6>
                    <ul class="mb-0">
                        <li><strong>3 أقصى عدد:</strong> بدون رسوم — تحافظ على الإيرادات</li>
                        <li><strong>خصم مبكر:</strong> 5% — يشجع على الدفع السريع</li>
                        <li><strong>غرامات تأخير:</strong> 5% بعد 3 أيام — تقلل التسرب</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: View Revenue Details -->
<div class="modal fade" id="revenueDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-money-bill-wave me-1"></i> تحليل إيرادات: <span id="revenueStudentName">أحمد سمير</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-5">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-user me-1"></i> بيانات الطالب
                            </div>
                            <div class="card-body text-center">
                                <img src="/dist/img/person.png" alt="أحمد سمير" 
                                     class="avatar-img rounded-circle mb-2" width="80">
                                <h5>أحمد سمير</h5>
                                <p class="text-muted">بايثون — غير عامل</p>
                                <div class="badge bg-info mb-2">منحة 50%</div>
                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-calculator me-1"></i> تحليل الربحية
                            </div>
                            <div class="card-body">
                                <table class="table table-sm mb-0">
                                    <tr><td>الإيرادات الأصلية</td><td>EGP 8,000</td></tr>
                                    <tr><td>الإيرادات بعد المنحة</td><td class="text-success">EGP 4,000</td></tr>
                                    <tr><td>التكلفة التقديرية</td><td>EGP 2,400</td></tr>
                                    <tr class="fw-bold"><td>الربح الصافي</td><td class="text-success">EGP 1,600</td></tr>
                                </table>
                                <small class="text-muted mt-2">ROI: 1.67x</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-file-alt me-1"></i> تفاصيل التصعيد
                            </div>
                            <div class="card-body">
                                <h6>السبب</h6>
                                <blockquote class="blockquote bg-light p-2 rounded">
                                    <p class="mb-1">طالب متميز أكاديميًا (محفظة أعمال على GitHub) — عاطل عن العمل.</p>
                                    <footer class="blockquote-footer">نورا عبد الرحمن, Dec 24, 2025</footer>
                                </blockquote>
                                
                                <h6 class="mt-3">القرار</h6>
                                <div class="alert alert-info">
                                    <i class="fas fa-check-circle me-1"></i> 
                                    <strong>منحة 50%</strong> — وفقًا للبند 3.1 من سياسة المنح.
                                </div>
                                
                                <h6 class="mt-3">التأثير على الإيرادات</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>السيناريو</th>
                                                <th>الإيرادات</th>
                                                <th>التحويل</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="table-light">
                                                <td>الرفض</td>
                                                <td>EGP 0</td>
                                                <td>0%</td>
                                            </tr>
                                            <tr class="table-success">
                                                <td>المنحة 50%</td>
                                                <td>EGP 4,000</td>
                                                <td>100%</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-outline-info" id="exportRevenueAnalysisBtn">
                    <i class="fas fa-file-export me-1"></i> تصدير التحليل
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Toast Container -->
<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
// === Simulated Revenue Data ===
const revenueData = {
    impact: {
        labels: ['الأسبوع 1', 'الأسبوع 2', 'الأسبوع 3', 'الأسبوع 4'],
        expected: [40000, 42000, 45000, 48000],
        actual: [38000, 43000, 47000, 50400]
    },
    decisions: {
        labels: ['خطط دفع', 'منح ≤50%', 'منح >50%', 'مرفوض'],
         [6, 4, 1, 1],
        colors: ['#ffc107', '#17a2b8', '#007bff', '#6c757d']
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

// === Initialize Charts ===
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Impact Chart
    const impactCtx = document.getElementById('revenueImpactChart').getContext('2d');
    new Chart(impactCtx, {
        type: 'bar',
         {
            labels: revenueData.impact.labels,
            datasets: [
                {
                    label: 'المتوقع',
                     revenueData.impact.expected,
                    backgroundColor: 'rgba(23, 125, 255, 0.5)',
                    borderColor: '#177dff',
                    borderWidth: 1
                },
                {
                    label: 'الفعلي',
                     revenueData.impact.actual,
                    backgroundColor: 'rgba(40, 167, 69, 0.5)',
                    borderColor: '#28a745',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'EGP ' + (value/1000) + 'K';
                        }
                    }
                }
            }
        }
    });

    // Decisions Pie Chart
    const decisionsCtx = document.getElementById('escalationDecisionsChart').getContext('2d');
    new Chart(decisionsCtx, {
        type: 'doughnut',
         {
            labels: revenueData.decisions.labels,
            datasets: [{
                 revenueData.decisions.data,
                backgroundColor: revenueData.decisions.colors,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // View Details Modal
    document.querySelectorAll('.view-details').forEach(btn => {
        btn.addEventListener('click', function() {
            const student = this.closest('tr').querySelector('strong').textContent;
            document.getElementById('revenueStudentName').textContent = student;
            const modal = new bootstrap.Modal(document.getElementById('revenueDetailsModal'));
            modal.show();
        });
    });

    // Export Revenue Analysis
    document.getElementById('exportRevenueAnalysisBtn')?.addEventListener('click', function() {
        showToast('📥 جاري تصدير تحليل الإيرادات...', 'info');
        setTimeout(() => {
            showToast('✅ تم التصدير بنجاح — الملف جاهز للتنزيل', 'success');
        }, 1200);
    });

    // Apply Filter
    document.getElementById('applyFilter')?.addEventListener('click', function() {
        const period = document.getElementById('periodFilter').value;
        const type = document.getElementById('typeFilter').value;
        showToast(`✅ تم تطبيق الفلاتر: الفترة=${period}, النوع=${type}`, 'info');
    });

    // Refresh
    document.getElementById('refreshBtn')?.addEventListener('click', function() {
        showToast('🔄 جاري تحديث تحليل الإيرادات...', 'info');
        setTimeout(() => {
            showToast('✅ تم التحديث — لا توجد بيانات جديدة', 'success');
        }, 800);
    });

    // Export
    document.getElementById('exportBtn')?.addEventListener('click', function() {
        showToast('📥 جاري تصدير تحليل الإيرادات (PDF/Excel)...', 'info');
        setTimeout(() => {
            showToast('✅ تم التصدير بنجاح — الملف جاهز للتنزيل', 'success');
        }, 1500);
    });
});
</script>
@endpush