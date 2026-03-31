@extends('layouts.accounting')

@section('breadcrumbs')
<li class="breadcrumb-item">
    <a href="{{ route('accounting.payroll') }}">إدارة الرواتب</a>

</li>
<li class="breadcrumb-item active">فاتورة رواتب ديسمبر 2025</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-6">
            <i class="fas fa-file-invoice-dollar text-primary me-2"></i>
            فاتورة رواتب: ديسمبر 2025
        </h1>
        <div>
            <button class="btn btn-outline-primary me-2" id="printBtn">
                <i class="fas fa-print me-1"></i> طباعة
            </button>
            <button class="btn btn-success" id="downloadPdfBtn">
                <i class="fas fa-download me-1"></i> تنزيل PDF
            </button>
        </div>
    </div>

    <!-- Invoice Preview Card -->
    <div class="card border-0 shadow-lg">
        <div class="card-body p-0">
            <div class="border-bottom p-4 bg-light">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <img src="/dist/img/logo-dark.png" alt="ENSKIPA" height="40">
                        <p class="text-muted mb-1 mt-2">شركة إن سكيبا للتعليم البرمجي</p>
                        <small class="text-muted">
                            26 شارع خاتم المرسلين، العمرانية، الجيزة<br>
                            manager@enskipa.com • +201011880064
                        </small>
                    </div>
                    <div class="text-end">
                        <h4 class="mb-0">فاتورة راتب شهرية</h4>
                        <p class="text-muted mb-1">رقم الفاتورة: <strong>PAY-DEC2025-001</strong></p>
                        <p class="mb-0 text-muted">التاريخ: <strong>28 ديسمبر 2025</strong></p>
                    </div>
                </div>
            </div>

            <div class="p-4">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-muted small">اسم الجهة:</h6>
                        <p class="mb-1"><strong>ENSKIPA - قسم الموارد البشرية</strong></p>
                        <p class="text-muted small mb-0">لتحويل رواتب الموظفين</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-uppercase text-muted small">الفترة:</h6>
                        <p class="mb-1"><strong>1 ديسمبر 2025 — 31 ديسمبر 2025</strong></p>
                        <p class="text-muted small mb-0">إجمالي الموظفين: <strong>28</strong></p>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="table-responsive">
                <table class="table table-borderless mb-0" id="invoiceItemsTable">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%">#</th>
                            <th>الاسم</th>
                            <th>القسم</th>
                            <th class="text-end">الراتب الأساسي</th>
                            <th class="text-end">البدلات</th>
                            <th class="text-end">الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $employees = [
                                ['name' => 'د. أحمد علي', 'dept' => 'المحاضرون', 'base' => 15000, 'allowances' => 2500],
                                ['name' => 'د. سارة خليل', 'dept' => 'المحاضرون', 'base' => 14000, 'allowances' => 2000],
                                ['name' => 'نورا عبد الرحمن', 'dept' => 'المبيعات', 'base' => 6000, 'allowances' => 1200],
                                ['name' => 'عمر حسن', 'dept' => 'المبيعات', 'base' => 6000, 'allowances' => 1000],
                                ['name' => 'ليلى محمود', 'dept' => 'المبيعات', 'base' => 6000, 'allowances' => 800],
                                ['name' => 'محمد إبراهيم', 'dept' => 'خدمة العملاء', 'base' => 5000, 'allowances' => 800],
                                ['name' => 'خالد فوزي', 'dept' => 'العمليات', 'base' => 5500, 'allowances' => 500],
                            ];
                        @endphp

                        @foreach($employees as $index => $emp)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $emp['name'] }}</strong></td>
                            <td><span class="badge bg-primary">{{ $emp['dept'] }}</span></td>
                            <td class="text-end">EGP {{ number_format($emp['base']) }}</td>
                            <td class="text-end">EGP {{ number_format($emp['allowances']) }}</td>
                            <td class="text-end"><strong>EGP {{ number_format($emp['base'] + $emp['allowances']) }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-light fw-bold">
                        <tr>
                            <td colspan="3" class="text-end">المجموع:</td>
                            <td class="text-end">EGP 57,500</td>
                            <td class="text-end">EGP 8,800</td>
                            <td class="text-end">EGP 66,300</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Summary -->
            <div class="p-4 bg-light border-top">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-muted small mb-2">التفاصيل المالية</h6>
                        <ul class="mb-0 ps-3 small">
                            <li>الرواتب الأساسية: <strong>EGP 57,500</strong></li>
                            <li>البدلات (أداء، خبرة، مواصلات): <strong>EGP 8,800</strong></li>
                            <li>الضرائب (10% على > EGP 3,500): <strong class="text-danger">-EGP 5,800</strong></li>
                            <li>التأمين الاختياري (2%): <strong class="text-warning">-EGP 1,326</strong></li>
                        </ul>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h5 class="mb-1">الإجمالي المستحق للتحويل</h5>
                        <h2 class="text-success mb-0">EGP 59,174</h2>
                        <p class="text-muted small mb-0">(تسعة وخمسون ألف ومئة وأربعة وسبعون جنيهًا مصريًا)</p>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="p-4 border-top">
                <div class="row">
                    <div class="col-md-4">
                        <p class="mb-0"><strong>التوقيع:</strong></p>
                        <p class="text-muted mb-0">_________________</p>
                        <p class="mb-0 small">أحمد محمد — المحاسب</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <p class="mb-0"><strong>الموافقة:</strong></p>
                        <p class="text-muted mb-0">_________________</p>
                        <p class="mb-0 small">سارة علي — مسؤول مالي</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <p class="mb-0"><strong>الختم:</strong></p>
                        <img src="/dist/img/stamp.png" alt="ختم" height="40" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes & Policy -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <i class="fas fa-info-circle me-1"></i> ملاحظات وشروط
        </div>
        <div class="card-body">
            <ul class="mb-0">
                <li>يتم التحويل خلال 3 أيام عمل من تاريخ إصدار الفاتورة.</li>
                <li>أي تأخير يُعرض الفريق المالي لغرامة داخلية (2% يوميًا).</li>
                <li>البيانات خاضعة للمراجعة من قسم التدقيق المالي (Audit Log #AUD-2025-12-28-001).</li>
                <li>لا تُعتبر الفاتورة نهائية حتى توقيع جميع الأطراف.</li>
            </ul>
        </div>
    </div>
</div>

<!-- Hidden Modal for PDF Generation (Optional) -->
<div class="modal fade" id="pdfGenerationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">جاري التحميل...</span>
                </div>
                <h5>جاري إنشاء ملف PDF...</h5>
                <p class="text-muted small">
                    <i class="fas fa-lock me-1"></i>
                    يتم تشفير الملف حسب معايير الأمان المالية
                </p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Print Button
    document.getElementById('printBtn')?.addEventListener('click', function() {
        showToast('🖨️ جاري فتح نافذة الطباعة...', 'info');
        setTimeout(() => {
            window.print();
        }, 800);
    });

    // Download PDF Button
    document.getElementById('downloadPdfBtn')?.addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('pdfGenerationModal'));
        modal.show();

        // Simulate PDF generation
        setTimeout(() => {
            modal.hide();
            showToast('✅ تم تنزيل فاتورة الرواتب بنجاح', 'success');
            // In real app: window.location.href = '/api/payroll/invoice/dec2025/download'
        }, 2000);
    });

    // Helper: Show Toast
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
});
</script>

<style>
/* Ensure RTL compatibility */
[dir="rtl"] .breadcrumb-item::before {
    float: right;
    padding-right: 0.5rem;
    padding-left: 0;
}
@media print {
    .breadcrumb, .main-header, .sidebar, .btn {
        display: none !important;
    }
    .container-fluid {
        padding: 0 !important;
    }
    .card {
        border: none;
        box-shadow: none;
    }
}
</style>
@endpush