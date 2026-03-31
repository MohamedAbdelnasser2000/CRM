@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.DepartmentsAndTeams') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-sitemap me-1"></i> {{ __('hr.DepartmentsAndTeams') }}
                    </h4>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('HR.manager.departments-teams.trashed', ['locale' => app()->getLocale()]) }}" 
                           class="btn btn-outline-warning">
                            <i class="fas fa-trash me-1"></i> {{ __('hr.ViewDeletedDepartments') }}
                        </a>

                        <a href="{{ route('HR.manager.departments-teams.create', ['locale' => app()->getLocale()]) }}" 
                           class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i> {{ __('hr.NewDepartment') }}
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Organizational Chart -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-project-diagram me-1"></i> {{ __('hr.OrganizationalChart') }}
                            </h5>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="download-png">
                                    <i class="fas fa-file-image me-1"></i> {{ __('hr.SaveAsImage') }}
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="download-pdf">
                                    <i class="fas fa-file-pdf me-1"></i> {{ __('hr.SaveAsPDF') }}
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            @php
                                $mainDepartments = $departments->filter(function ($dept) {
                                    return $dept->parent_id === null && $dept->deleted_at === null;
                                });
                                $chartLabels = [];
                                $chartData = [];

                                foreach ($mainDepartments as $dept) {
                                    $chartLabels[] = $dept->name;
                                    $chartData[] = $dept->getTotalEmployeeCount();
                                }
                            @endphp

                            @if($mainDepartments->isNotEmpty())
                                <div class="chart-container" style="height: 350px; position: relative;">
                                    <canvas id="orgChartBar"></canvas>
                                </div>
                            @else
                                <p class="text-muted text-center">{{ __('hr.NoDepartmentsYet') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Departments Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-departments">
                            <thead>
                                <tr>
                                    <th>{{ __('hr.Department') }}</th>
                                    <th>{{ __('hr.Head') }}</th>
                                    <th>{{ __('hr.StaffCount') }}</th>
                                    <th>{{ __('hr.Status') }}</th>
                                    <th>{{ __('hr.Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($departments as $dept)
                                    @if($dept->trashed()) @continue @endif
                                    <tr>
                                        <td>
                                            <strong>{{ $dept->name }}</strong>
                                            @if($dept->parent_id)
                                                <br><small class="text-muted">↳ {{ $dept->parent?->name ?? __('hr.Main') }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($dept->head)
                                                {{ $dept->head->name }}<br>
                                                <small class="text-muted">{{ $dept->head->position ?? __('hr.NoPosition') }}</small>
                                            @else
                                                <span class="text-warning">{{ __('hr.NeedsHead') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $dept->employee_count }}</td>
                                        <td>
                                            @if($dept->is_active)
                                                <span class="badge bg-success">{{ __('hr.Active') }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ __('hr.Inactive') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('HR.manager.departments-teams.show', [$dept->id, 'locale' => app()->getLocale()]) }}" 
                                                   class="btn btn-outline-primary" title="{{ __('hr.ViewDetails') }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('HR.manager.departments-teams.edit', [$dept->id, 'locale' => app()->getLocale()]) }}" 
                                                    class="btn btn-outline-warning" title="{{ __('hr.Edit') }}">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('HR.manager.departments-teams.destroy', [$dept->id, 'locale' => app()->getLocale()]) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-outline-danger" 
                                                            title="{{ __('hr.Delete') }}"
                                                            onclick="return confirm('{{ __('hr.ConfirmDelete', ['name' => $dept->name]) }}')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            {{ __('hr.NoDepartmentsFound') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Statistics Card (اختياري) -->
                    @if(isset($stats) && count($stats) > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-chart-bar me-1"></i> {{ __('hr.DepartmentStatistics') }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-3 col-6 mb-3">
                                            <div class="stat-box p-3 border rounded bg-light">
                                                <h3 class="text-primary">{{ $stats['total_departments'] ?? 0 }}</h3>
                                                <p class="text-muted mb-0">{{ __('hr.TotalDepartments') }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-6 mb-3">
                                            <div class="stat-box p-3 border rounded bg-light">
                                                <h3 class="text-success">{{ $stats['active_departments'] ?? 0 }}</h3>
                                                <p class="text-muted mb-0">{{ __('hr.ActiveDepartments') }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-6 mb-3">
                                            <div class="stat-box p-3 border rounded bg-light">
                                                <h3 class="text-warning">{{ $stats['departments_without_head'] ?? 0 }}</h3>
                                                <p class="text-muted mb-0">{{ __('hr.DepartmentsWithoutHead') }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-6 mb-3">
                                            <div class="stat-box p-3 border rounded bg-light">
                                                <h3 class="text-info">{{ number_format($stats['total_budget_allocated'] ?? 0) }}</h3>
                                                <p class="text-muted mb-0">{{ __('hr.TotalBudget') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .chart-container {
        position: relative;
        height: 350px;
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        border: 1px solid #e3e6f0;
    }
    
    .table-departments tbody tr:hover {
        background-color: #f5f7fb;
        transition: background-color 0.2s ease;
    }
    
    .table-departments td {
        vertical-align: middle;
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    .stat-box {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .stat-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .stat-box h3 {
        font-weight: bold;
        margin-bottom: 0.5rem;
    }
    
    .department-tree {
        position: relative;
        padding-left: 20px;
    }
    
    .department-tree:before {
        content: "";
        position: absolute;
        left: 5px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e0e0e0;
    }
    
    .department-tree-item {
        position: relative;
        padding: 5px 0;
    }
    
    .department-tree-item:before {
        content: "";
        position: absolute;
        left: -15px;
        top: 15px;
        width: 10px;
        height: 2px;
        background: #e0e0e0;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartContainer = document.querySelector('.chart-container');
    if (!chartContainer) return;

    const canvas = document.getElementById('orgChartBar');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    // جلب البيانات من Laravel
    const labels = @json($chartLabels);
    const dataValues = @json($chartData);

    if (labels.length === 0 || dataValues.length === 0 || dataValues.every(v => v === 0)) {
        chartContainer.innerHTML = '<p class="text-muted text-center">{{ __("hr.NoStaffInMainDepartments") }}</p>';
        return;
    }

    const backgroundColors = [
        '#177DFF', '#FD9A4B', '#59D05D', '#716ACA', '#F3545D',
        '#4A90E2', '#FF8A5B', '#8E44AD', '#2ECC71', '#3498DB'
    ];

    // ترجمة النصوص للـ Chart.js
    const staffLabel = '{{ __("hr.StaffCount") }}';
    const numberOfStaffLabel = '{{ __("hr.NumberOfStaff") }}';
    const departmentLabel = '{{ __("hr.Department") }}';
    const staffWord = '{{ __("hr.staff") }}';

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: staffLabel,
                data: dataValues,
                backgroundColor: backgroundColors.map(c => c + 'CC'),
                borderColor: backgroundColors,
                borderWidth: 1,
                borderRadius: 4,
                hoverBackgroundColor: backgroundColors
            }]
        },
        options: {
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
                        label: function(context) {
                            return context.label + ': ' + context.raw + ' ' + staffWord;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#eee' },
                    title: {
                        display: true,
                        text: numberOfStaffLabel,
                        font: { weight: 'bold' }
                    },
                    ticks: {
                        callback: function(value) {
                            if (Number.isInteger(value)) {
                                return value;
                            }
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    title: {
                        display: true,
                        text: departmentLabel,
                        font: { weight: 'bold' }
                    },
                    ticks: {
                        autoSkip: false,
                        maxRotation: 45,
                        minRotation: 0
                    }
                }
            },
            animation: {
                duration: 800,
                easing: 'easeOutQuart'
            }
        }
    });

    // === Save as Image / PDF ===
    const { jsPDF } = window.jspdf;

    const chartDownloadedMsg = '{{ __("hr.ChartDownloadedSuccessfully") }}';
    const errorDownloadingChartMsg = '{{ __("hr.ErrorDownloadingChart") }}';
    const pdfDownloadedMsg = '{{ __("hr.PDFDownloadedSuccessfully") }}';
    const errorDownloadingPDFMsg = '{{ __("hr.ErrorDownloadingPDF") }}';

    document.getElementById('download-png')?.addEventListener('click', async () => {
        try {
            const canvasEl = await html2canvas(chartContainer, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#fff',
                logging: false
            });
            const link = document.createElement('a');
            link.download = 'organizational-chart-' + new Date().toISOString().split('T')[0] + '.png';
            link.href = canvasEl.toDataURL('image/png');
            link.click();
            showNotification(chartDownloadedMsg, 'success');
        } catch (error) {
            console.error('Error downloading PNG:', error);
            showNotification(errorDownloadingChartMsg, 'error');
        }
    });

    document.getElementById('download-pdf')?.addEventListener('click', async () => {
        try {
            const canvasEl = await html2canvas(chartContainer, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#fff',
                logging: false
            });
            const imgData = canvasEl.toDataURL('image/png');
            const pdf = new jsPDF('landscape', 'mm', 'a4');
            const imgWidth = 297;
            const imgHeight = (canvasEl.height * imgWidth) / canvasEl.width;
            
            pdf.setFontSize(16);
            pdf.text('Organizational Chart - ' + new Date().toLocaleDateString(), 20, 15);
            pdf.addImage(imgData, 'PNG', 0, 20, imgWidth, imgHeight);
            pdf.save('organizational-chart-' + new Date().toISOString().split('T')[0] + '.pdf');
            
            showNotification(pdfDownloadedMsg, 'success');
        } catch (error) {
            console.error('Error downloading PDF:', error);
            showNotification(errorDownloadingPDFMsg, 'error');
        }
    });

    function showNotification(message, type = 'info') {
        if (type === 'success') {
            alert('✅ ' + message);
        } else if (type === 'error') {
            alert('❌ ' + message);
        } else {
            alert('ℹ️ ' + message);
        }
    }

    // تحسينات إضافية للجدول
    const table = document.querySelector('.table-departments');
    if (table) {
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach((row, index) => {
            row.style.animationDelay = (index * 0.05) + 's';
            row.classList.add('animate__animated', 'animate__fadeIn');
        });

        const viewButtons = table.querySelectorAll('.btn-outline-primary');
        viewButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                console.log('View department:', this.closest('tr').querySelector('strong').textContent);
            });
        });
    }
});
</script>
@endpush

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    const msg = '{{ session("success") }}';
    showNotification(msg, 'success');
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    const msg = '{{ session("error") }}';
    showNotification(msg, 'error');
});
</script>
@endif

@endsection