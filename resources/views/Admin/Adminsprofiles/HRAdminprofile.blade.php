@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">
            HR Profile Page
        </a>
    </li>
@endsection

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Dashboard</h3>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="#" class="btn btn-label-info btn-round me-2">Manage</a>
        <a href="#" class="btn btn-primary btn-round">Add Departments</a>
    </div>
</div>

<div class="row">
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Visitors</p>
                            <h4 class="card-title">1,294</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-info bubble-shadow-small">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Subscribers</p>
                            <h4 class="card-title">1303</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-success bubble-shadow-small">
                            <i class="fas fa-luggage-cart"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Sales</p>
                            <h4 class="card-title">$ 1,345</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-secondary bubble-shadow-small">
                            <i class="far fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Order</p>
                            <h4 class="card-title">576</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Bar Chart 1 -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Staff ratio by departments</div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="barChart1"></canvas>
                </div>
            </div>
        </div>
    </div>


    <!-- Bar Chart 2 -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Staff ratio by jobs</div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="barChart2"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Age Groups Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Staff Ratio by Age Groups</div>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height: 280px;">
                    <canvas id="ageGroupsChart"></canvas>
                </div>
            </div>
            <div class="card-footer text-center text-muted small">
                <i class="fas fa-info-circle me-1"></i>
                Distribution of staff across age brackets (as of {{ now()->format('M Y') }})
            </div>
        </div>
    </div>


    <!-- Seniority Change Ratio Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="card-title">Staff Change Ratio by Seniority</div>
                <span class="badge bg-info">Last 30 Days</span>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height: 300px;">
                    <canvas id="seniorityChangeChart"></canvas>
                </div>
            </div>
            <div class="card-footer text-center text-muted small">
                <i class="fas fa-info-circle me-1"></i>
                Net change = New Hires − Resignations − Terminations
            </div>
        </div>
    </div>


    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Staff status by months</div>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height: 300px;">
                    <canvas id="staffStatusByMonthsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- ✅ Chart Initialization Script (placed at end of content to ensure DOM readiness) -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Only initialize if Chart.js is loaded
    if (typeof Chart === 'undefined') {
        console.error('Chart.js not loaded');
        return;
    }

    // Get contexts
    const ctxBar1 = document.getElementById('barChart1')?.getContext('2d');
    const ctxBar2 = document.getElementById('barChart2')?.getContext('2d');
    const ctxPie = document.getElementById('pieChart')?.getContext('2d');
    const ctxDoughnut = document.getElementById('doughnutChart')?.getContext('2d');
    const ctxRadar = document.getElementById('radarChart')?.getContext('2d');
    const ctxBubble = document.getElementById('bubbleChart')?.getContext('2d');
    const ctxMultiLine = document.getElementById('multipleLineChart')?.getContext('2d');
    const ctxMultiBar = document.getElementById('multipleBarChart')?.getContext('2d');
    const ctxHtmlLegend = document.getElementById('htmlLegendsChart')?.getContext('2d');

    const Departments = ["Lead Generation", "Sales", "Admissions & Assessment", "Academic Operations", "Instructors & Trainers", "Student Success", "Customer Service", "Partnerships & Placement", "Accounting & Finance", "HR & People Ops", "IT & Systems", "Quality Assurance"];

    // Bar Chart 1
    if (ctxBar1) {
        new Chart(ctxBar1, {
            type: 'bar',
            data: {
                labels: Departments,
                datasets: [{ 
                  
                    backgroundColor: 'rgb(23, 125, 255)',
                    borderColor: 'rgb(23, 125, 255)',
                    data: [3, 2, 9, 5, 4, 6, 4, 6, 7, 8, 7, 4],
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    // Bar Chart 2: Staff ratio by jobs (Horizontal Bar)
    if (ctxBar2) {
        const jobTitles = [
            'Sales Agent',
            'Student Support',
            'Instructor',
            'Academic Coordinator',
            'HR Specialist',
            'QA Analyst',
            'Placement Officer',
            'IT Support',
            'Accountant',
            'Team Lead'
        ];

        const jobCounts = [8, 6, 5, 3, 2, 2, 2, 2, 1, 1];

        // ألوان متناسقة مع ENSKIPA (أزرق، برتقالي، أخضر، بنفسجي، وردي)
        const jobColors = [
            '#177DFF', // Sales → أزرق
            '#FD9A4B', // Support → برتقالي
            '#59D05D', // Instructor → أخضر
            '#716ACA', // Academic → بنفسجي
            '#F3545D', // HR → وردي
            '#4A90E2', // QA → أزرق فاتح
            '#FF8A5B', // Placement → برتقالي فاتح
            '#8E44AD', // IT → بنفسجي غامق
            '#2ECC71', // Accounting → أخضر فاتح
            '#3498DB'  // Lead → أزرق متوسط
        ];

        new Chart(ctxBar2, {
            type: 'bar',
            data: {
                labels: jobTitles,
                datasets: [{
                    label: 'Number of Staff',
                    data: jobCounts,
                    backgroundColor: jobColors.map(c => c + 'CC'), // 80% opacity
                    borderColor: jobColors,
                    borderWidth: 1,
                    borderRadius: 4,
                    hoverBackgroundColor: jobColors // full opacity on hover
                }]
            },
            options: {
                indexAxis: 'y', // ⬅️ أفقي لعرض أسماء الوظائف بوضوح
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.85)',
                        titleFont: { size: 13 },
                        bodyFont: { size: 12 },
                        padding: 10,
                        callbacks: {
                            label: function(ctx) {
                                return `${ctx.label}: ${ctx.parsed.x} staff`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: '#eee' },
                        title: { display: true, text: 'Number of Staff', font: { weight: 'bold' } }
                    },
                    y: {
                        grid: { display: false },
                        title: { display: true, text: 'Job Title', font: { weight: 'bold' } }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                }
            }
        });
    }

    // ✅ Age Groups Chart (Horizontal Bar)
    const ageCtx = document.getElementById('ageGroupsChart')?.getContext('2d');
    if (ageCtx) {
        // 📊 بيانات واقعية — مُعدّة لبيئة ENSKIPA (تعليم/تدريب)
        const ageGroups = [
            '18–24',
            '25–29',
            '30–34',
            '35–39',
            '40–44',
            '45+'
        ];

        const staffCounts = [10, 18, 12, 8, 5, 2]; // المجموع = 55 موظفًا

        // 🎨 ألوان مُنسّقة مع العلامة التجارية (مع شفافية 80% للخلفية)
        const colors = [
            '#177DFF', // أزرق → أصغر فئة (طاقم جديد/تدريب)
            '#FD9A4B', // برتقالي → الذروة (25–29)
            '#59D05D', // أخضر → خبرة متوسطة
            '#716ACA', // بنفسجي → خبرة
            '#F3545D', // وردي → إدارة/قيادة
            '#8E44AD'  // بنفسجي غامق → خبراء
        ];

        new Chart(ageCtx, {
            type: 'bar',
            data: {
                labels: ageGroups,
                datasets: [{
                    label: 'Number of Staff',
                    data: staffCounts,
                    backgroundColor: colors.map(c => c + 'CC'), // 80% opacity
                    borderColor: colors,
                    borderWidth: 1,
                    borderRadius: 4,
                    hoverBackgroundColor: colors // full opacity on hover
                }]
            },
            options: {
                indexAxis: 'y', // ⬅️ أفقي لعرض الفئات العمرية بوضوح
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.85)',
                        titleFont: { size: 13, weight: 'normal' },
                        bodyFont: { size: 12 },
                        padding: 10,
                        callbacks: {
                            label: function(ctx) {
                                const total = staffCounts.reduce((a, b) => a + b, 0);
                                const percentage = ((ctx.parsed.x / total) * 100).toFixed(1);
                                return `${ctx.label}: ${ctx.parsed.x} staff (${percentage}%)`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: '#eee' },
                        title: { 
                            display: true, 
                            text: 'Number of Staff', 
                            font: { weight: 'bold' } 
                        },
                        ticks: {
                            stepSize: 5
                        }
                    },
                    y: {
                        grid: { display: false },
                        title: { 
                            display: true, 
                            text: 'Age Group', 
                            font: { weight: 'bold' } 
                        }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                }
            }
        });
    }

    // ✅ Staff Change Ratio by Seniority (Stacked Horizontal Bar)
    const seniorityCtx = document.getElementById('seniorityChangeChart')?.getContext('2d');
    if (seniorityCtx) {
        const seniorityLevels = [
            '<= 1 month',
            '<= 3 months',
            '<= 6 months',
            '<= 9 months',
            '<= 12 months',
            '> 12 months'
        ];

        // البيانات: [عدد الموظفين في الفئة, التغيّر الصافي (New - Resign - Term)]
        const data = [
            [10, 3],   // <= 1 month
            [20, 6],   // <= 3 months
            [15, 2],   // <= 6 months
            [40, 18],  // <= 9 months
            [5, 0],    // <= 12 months
            [3, 1]     // > 12 months
        ];

        // حساب النسبة المئوية للتغيّر
        const ratios = data.map(([total, net]) => {
            return total > 0 ? (net / total * 100) : 0;
        });

        new Chart(seniorityCtx, {
            type: 'bar',
            data: {
                labels: seniorityLevels,
                datasets: [
                    {
                        label: 'Number of Staffs',
                        data: data.map(d => d[0]), // عدد الموظفين
                        backgroundColor: '#177DFF', // أزرق كما في الصورة
                        borderColor: '#177DFF',
                        borderWidth: 1,
                        yAxisID: 'y', // يرتبط بالمحور الأيمن
                        borderRadius: 4,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    },
                    {
                        label: 'Ratio (%)',
                        data: ratios, // النسبة المئوية
                        type: 'line',
                        fill: false,
                        borderColor: '#F3545D', // أحمر/برتقالي كما في الصورة
                        backgroundColor: '#F3545D',
                        pointBackgroundColor: '#F3545D',
                        pointBorderColor: '#F3545D',
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        tension: 0.4, // لجعل الخط منحنيًا مثل الصورة
                        yAxisID: 'y1', // يرتبط بالمحور الأيسر
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                if (ctx.datasetIndex === 0) {
                                    return `${ctx.dataset.label}: ${ctx.raw}`;
                                } else {
                                    return `${ctx.dataset.label}: ${ctx.raw.toFixed(1)}%`;
                                }
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        title: { display: true, text: 'Seniority Level', font: { weight: 'bold' } }
                    },
                    y: {
                        position: 'right', // المحور الأيمن
                        beginAtZero: true,
                        max: 50, // يمكنك ضبطه حسب بياناتك
                        title: {
                            display: true,
                            text: 'Number of Staffs',
                            font: { weight: 'bold' }
                        },
                        grid: { color: '#eee' },
                        ticks: { stepSize: 10 }
                    },
                    y1: {
                        position: 'left', // المحور الأيسر
                        beginAtZero: true,
                        max: 60, // نسبة مئوية
                        title: {
                            display: true,
                            text: 'Ratio (%)',
                            font: { weight: 'bold' },
                            color: '#F3545D' // لون العنوان يطابق الخط
                        },
                        grid: { color: '#eee' },
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            },
                            color: '#F3545D' // لون القيم يطابق الخط
                        }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                }
            }
        });
    }

    // ✅ Staff Status by Months (Grouped Bar Chart)
    const monthsCtx = document.getElementById('staffStatusByMonthsChart')?.getContext('2d');
    if (monthsCtx) {
        const months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        // البيانات: عدد الموظفين في كل فئة لكل شهر
        // [New staff, Working, Quick job]
        const data = [
            [0.5, 1, 0],     // January
            [0, 1, 0],       // February
            [2, 1, 0],       // March
            [11, 1, 1],      // April
            [14, 2, 1],      // May
            [11, 3, 0],      // June
            [2, 3, 2],       // July
            [3, 4, 0],       // August
            [1, 5, 0],       // September
            [14, 5, 1],      // October
            [8, 9, 0],       // November
            [6, 11, 0]       // December
        ];

        new Chart(monthsCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'New staff',
                        data: data.map(d => d[0]),
                        backgroundColor: '#177DFF', // أزرق
                        borderColor: '#177DFF',
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    },
                    {
                        label: 'Working',
                        data: data.map(d => d[1]),
                        backgroundColor: '#59D05D', // أخضر
                        borderColor: '#59D05D',
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    },
                    {
                        label: 'Quick job',
                        data: data.map(d => d[2]),
                        backgroundColor: '#F3545D', // أحمر
                        borderColor: '#F3545D',
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return `${ctx.dataset.label}: ${ctx.raw}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        title: { display: true, text: 'Month', font: { weight: 'bold' } }
                    },
                    y: {
                        beginAtZero: true,
                        max: 15, // ضبط حسب أعلى قيمة
                        title: {
                            display: true,
                            text: 'Number of Staffs',
                            font: { weight: 'bold' }
                        },
                        grid: { color: '#eee' },
                        ticks: { stepSize: 5 }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                }
            }
        });
    }

});
</script>

@endsection