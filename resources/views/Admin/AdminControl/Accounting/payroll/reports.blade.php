@extends('layouts.accounting')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('accounting.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">التقارير المالية</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 📊 Live KPIs -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="totalRevenue">EGP 192,000</span></h5>
                    <small>إجمالي الإيرادات</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="totalProfit">EGP 115,200</span></h5>
                    <small>صافي الربح (60%)</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="collectionRate">92%</span></h5>
                    <small>معدل التحصيل</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1"><span id="roi">4.2x</span></h5>
                    <small>عائد الاستثمار (ROI)</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔍 Report Controls -->
    <div class="row mb-4">
        <div class="col-md-3">
            <label class="form-label">الفترة</label>
            <select class="form-select" id="reportPeriod">
                <option value="daily">اليوم</option>
                <option value="weekly" selected>الأسبوع الحالي</option>
                <option value="monthly">الشهر الحالي</option>
                <option value="quarterly">الربع السنوي</option>
                <option value="custom">مخصص</option>
            </select>
        </div>
        <div class="col-md-3" id="customDateRange" style="display:none;">
            <label class="form-label">نطاق مخصص</label>
            <div class="input-group">
                <input type="date" class="form-control" id="startDate" value="2025-12-01">
                <span class="input-group-text">إلى</span>
                <input type="date" class="form-control" id="endDate" value="2025-12-31">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label">البرنامج</label>
            <select class="form-select" id="reportProgram">
                <option value="all">جميع البرامج</option>
                <option value="python">بايثون</option>
                <option value="data">Data Science</option>
                <option value="frontend">Frontend</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-outline-primary w-100" id="generateReportBtn">
                <i class="fas fa-sync-alt me-1"></i> تحديث التقرير
            </button>
        </div>
    </div>

    <!-- 📈 Charts Row -->
    <div class="row mb-4">
        <!-- Revenue Trend -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-1"></i> الإيرادات اليومية
                    </h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" id="exportRevenueChart">تصدير كصورة</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="200"></canvas>
                </div>
            </div>
        </div>
        <!-- Revenue Distribution -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-pie-chart me-1"></i> توزيع الإيرادات
                    </h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" id="exportPieChart">تصدير كصورة</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="revenuePieChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Summary Tables -->
    <div class="row mb-4">
        <!-- Programs -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-list me-1"></i> أداء البرامج
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>البرنامج</th>
                                    <th>الإيرادات</th>
                                    <th>الطلاب</th>
                                    <th>ROI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-success">
                                    <td><strong>بايثون</strong></td>
                                    <td><strong class="text-success">EGP 96,000</strong></td>
                                    <td>32</td>
                                    <td><span class="badge bg-success">5.1x</span></td>
                                </tr>
                                <tr>
                                    <td>Data Science</td>
                                    <td>EGP 57,600</td>
                                    <td>18</td>
                                    <td><span class="badge bg-info">4.2x</span></td>
                                </tr>
                                <tr>
                                    <td>Frontend</td>
                                    <td>EGP 38,400</td>
                                    <td>24</td>
                                    <td><span class="badge bg-warning text-dark">3.6x</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Agents -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-user-tie me-1"></i> أداء الوكلاء
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>الوكيل</th>
                                    <th>الإيرادات</th>
                                    <th>الطلاب</th>
                                    <th>التحصيل</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-success">
                                    <td><strong>نورا عبد الرحمن</strong></td>
                                    <td><strong class="text-success">EGP 72,000</strong></td>
                                    <td>24</td>
                                    <td><span class="badge bg-success">95%</span></td>
                                </tr>
                                <tr>
                                    <td>عمر حسن</td>
                                    <td>EGP 60,000</td>
                                    <td>20</td>
                                    <td><span class="badge bg-info">90%</span></td>
                                </tr>
                                <tr>
                                    <td>ليلى محمود</td>
                                    <td>EGP 60,000</td>
                                    <td>30</td>
                                    <td><span class="badge bg-warning text-dark">85%</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 📥 Export Panel -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-file-export me-1"></i> تصدير التقرير
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <h6><i class="fas fa-file-pdf text-danger me-1"></i> PDF</h6>
                    <p class="small text-muted">مناسب للطباعة والعروض التقديمية</p>
                    <button class="btn btn-outline-danger w-100" id="exportPdfBtn">
                        <i class="fas fa-download me-1"></i> تنزيل PDF
                    </button>
                </div>
                <div class="col-md-4">
                    <h6><i class="fas fa-file-excel text-success me-1"></i> Excel</h6>
                    <p class="small text-muted">للتحليل والمعالجة اللاحقة</p>
                    <button class="btn btn-outline-success w-100" id="exportExcelBtn">
                        <i class="fas fa-download me-1"></i> تنزيل Excel
                    </button>
                </div>
                <div class="col-md-4">
                    <h6><i class="fas fa-envelope text-info me-1"></i> إرسال بالبريد</h6>
                    <p class="small text-muted">أرسل التقرير للفريق أو الإدارة</p>
                    <button class="btn btn-outline-info w-100" id="emailReportBtn">
                        <i class="fas fa-paper-plane me-1"></i> إرسال
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Export Preview -->
    <div class="modal fade" id="exportPreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-file-pdf text-danger me-1"></i> معاينة التقرير (PDF)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="border rounded p-4 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">ENSKIPA</h3>
                            <div class="text-end">
                                <h5 class="mb-0">تقرير مالي</h5>
                                <small class="text-muted">الأسبوع الحالي — ديسمبر 2025</small>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-3 text-center">
                                <div class="display-6 text-success">EGP 192,000</div>
                                <small>إجمالي الإيرادات</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="display-6 text-primary">EGP 115,200</div>
                                <small>صافي الربح</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="display-6 text-info">92%</div>
                                <small>معدل التحصيل</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="display-6 text-warning">4.2x</div>
                                <small>عائد الاستثمار</small>
                            </div>
                        </div>

                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>البرنامج</th>
                                        <th>الإيرادات</th>
                                        <th>الطلاب</th>
                                        <th>ROI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>بايثون</td>
                                        <td>EGP 96,000</td>
                                        <td>32</td>
                                        <td>5.1x</td>
                                    </tr>
                                    <tr>
                                        <td>Data Science</td>
                                        <td>EGP 57,600</td>
                                        <td>18</td>
                                        <td>4.2x</td>
                                    </tr>
                                    <tr>
                                        <td>Frontend</td>
                                        <td>EGP 38,400</td>
                                        <td>24</td>
                                        <td>3.6x</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-center text-muted small">
                            تم إنشاء التقرير في: Dec 28, 2025 — 10:30 صباحًا
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="button" class="btn btn-danger" id="downloadPdfBtn">
                        <i class="fas fa-download me-1"></i> تنزيل PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden Toast Container -->
    <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
// === Simulated Data ===
const reportData = {
    daily: {
        labels: ['Dec 22', 'Dec 23', 'Dec 24', 'Dec 25', 'Dec 26', 'Dec 27', 'Dec 28'],
        revenue: [24000, 28000, 32000, 26000, 30000, 28000, 24000]
    },
    programs: {
        labels: ['بايثون', 'Data Science', 'Frontend'],
        data: [96000, 57600, 38400],
        colors: ['#28a745', '#007bff', '#ffc107']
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
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: reportData.daily.labels,
            datasets: [{
                label: 'الإيرادات اليومية',
                data: reportData.daily.revenue,
                borderColor: '#177dff',
                backgroundColor: 'rgba(23, 125, 255, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'EGP ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Pie Chart
    const pieCtx = document.getElementById('revenuePieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: reportData.programs.labels,
            datasets: [{
                data: reportData.programs.data,
                backgroundColor: reportData.programs.colors,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Toggle custom date range
    document.getElementById('reportPeriod').addEventListener('change', function() {
        const show = this.value === 'custom';
        document.getElementById('customDateRange').style.display = show ? 'block' : 'none';
    });
});

// === Event: Generate Report ===
document.getElementById('generateReportBtn').addEventListener('click', function() {
    const period = document.getElementById('reportPeriod').value;
    showToast(`🔄 جاري تحديث التقرير للفترة: ${getPeriodLabel(period)}...`, 'info');
    setTimeout(() => {
        // Simulate data update
        document.getElementById('totalRevenue').textContent = 'EGP 196,800';
        document.getElementById('totalProfit').textContent = 'EGP 118,080';
        document.getElementById('collectionRate').textContent = '93%';
        document.getElementById('roi').textContent = '4.3x';
        showToast('✅ تم تحديث التقرير بنجاح', 'success');
    }, 1200);
});

// === Event: Export Preview ===
document.querySelectorAll('#exportPdfBtn, #exportRevenueChart, #exportPieChart').forEach(btn => {
    btn.addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('exportPreviewModal'));
        modal.show();
    });
});

// === Event: Download PDF ===
document.getElementById('downloadPdfBtn').addEventListener('click', function() {
    showToast('📥 جاري إنشاء ملف PDF...', 'info');
    setTimeout(() => {
        showToast('✅ تم تنزيل التقرير المالي بنجاح', 'success');
    }, 1500);
});

// === Event: Export Excel ===
document.getElementById('exportExcelBtn').addEventListener('click', function() {
    showToast('📥 جاري تصدير البيانات إلى Excel...', 'info');
    setTimeout(() => {
        showToast('✅ تم تصدير التقرير إلى Excel بنجاح', 'success');
    }, 1200);
});

// === Event: Email Report ===
document.getElementById('emailReportBtn').addEventListener('click', function() {
    showToast('📧 جاري إرسال التقرير بالبريد الإلكتروني...', 'info');
    setTimeout(() => {
        showToast('✅ تم إرسال التقرير إلى: accounting@enskipa.com, manager@enskipa.com', 'success');
    }, 1500);
});

// === Helper: Get Period Label ===
function getPeriodLabel(period) {
    const labels = {
        daily: 'اليوم',
        weekly: 'الأسبوع الحالي',
        monthly: 'الشهر الحالي',
        quarterly: 'الربع السنوي',
        custom: 'نطاق مخصص'
    };
    return labels[period] || period;
}
</script>
@endpush