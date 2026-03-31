@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('cs.dashboard') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active">الملف المالي — أحمد سمير</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🚨 Alert: If student has overdue items -->
    @if($student->has_overdue)
        <div class="alert alert-warning alert-dismissible fade show border-0 rounded mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
                <div>
                    <strong>⚠️ تنبيه مالي</strong><br>
                    <small class="opacity-75">
                        الطالب لديه <strong>دفعة متأخرة</strong> (3 أيام) — يُوصى بالاتصال فورًا.
                    </small>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- 📋 Student Header -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="avatar avatar-xl me-3">
                    <img src="{{ $student->avatar ?? '/dist/img/person.png' }}" 
                         alt="{{ $student->name }}" class="avatar-img rounded-circle">
                </div>
                <div>
                    <h4 class="mb-1">{{ $student->name }} <span class="badge bg-info">{{ $student->code }}</span></h4>
                    <p class="text-muted mb-1">
                        <span class="badge bg-primary">{{ $student->program }}</span> •  
                        <span class="badge bg-success">{{ $student->status_label }}</span>
                    </p>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-light text-dark me-2">
                            <i class="fas fa-phone me-1"></i> {{ $student->phone }}
                        </span>
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-envelope me-1"></i> {{ $student->email }}
                        </span>
                    </div>
                </div>
                <div class="ms-auto text-end">
                    <div class="display-5 text-success">EGP {{ number_format($student->paid, 0) }}</div>
                    <small class="text-muted">المدفوع</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📊 Financial Summary -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-light border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">EGP {{ number_format($student->total, 0) }}</h5>
                    <small class="text-muted">إجمالي الرسوم</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card 
                @if($student->paid_ratio >= 100) bg-success text-white 
                @elseif($student->paid_ratio >= 75) bg-info text-white 
                @elseif($student->paid_ratio >= 50) bg-warning text-dark 
                @else bg-danger text-white @endif 
                border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $student->paid_ratio }}%</h5>
                    <small>نسبة السداد</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">EGP {{ number_format($student->due, 0) }}</h5>
                    <small>المستحق</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $student->installments_count }}</h5>
                    <small>عدد الدفعات</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 💳 Payment Plan -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-calendar-alt me-1"></i> خطة الدفع
                @if($student->has_overdue)
                    <span class="badge bg-danger ms-2">متأخر</span>
                @endif
            </h5>
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-secondary" id="viewContractBtn">
                    <i class="fas fa-file-contract me-1"></i> عرض العقد
                </button>
                <button class="btn btn-sm btn-outline-primary" id="sendReminderBtn">
                    <i class="fas fa-bell me-1"></i> إرسال تذكير
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>المبلغ</th>
                            <th>الحالة</th>
                            <th>تاريخ الاستحقاق</th>
                            <th>تاريخ الدفع</th>
                            <th>الإيصال</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->installments as $idx => $inst)
                            <tr class="
                                @if($inst['status'] === 'overdue') table-danger 
                                @elseif($inst['status'] === 'paid') table-success 
                                @elseif($inst['status'] === 'pending') table-warning @endif">
                                <td>{{ $idx + 1 }}</td>
                                <td><strong>EGP {{ number_format($inst['amount'], 0) }}</strong></td>
                                <td>
                                    @if($inst['status'] === 'paid')
                                        <span class="badge bg-success">مدفوع</span>
                                    @elseif($inst['status'] === 'overdue')
                                        <span class="badge bg-danger">متأخر ({{ $inst['days'] }} أيام)</span>
                                    @elseif($inst['status'] === 'pending')
                                        <span class="badge bg-warning text-dark">مستحق</span>
                                    @endif
                                </td>
                                <td>{{ $inst['due_date'] }}</td>
                                <td>{{ $inst['paid_date'] ?? '—' }}</td>
                                <td>
                                    @if($inst['receipt'])
                                        <button class="btn btn-sm btn-outline-success view-receipt" 
                                                data-receipt="{{ $inst['receipt'] }}">
                                            <i class="fas fa-file-invoice me-1"></i> عرض
                                        </button>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 📋 Financial Actions -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-lightbulb me-1"></i> إجراءات ممكنة (تتطلب موافقة محاسب)
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-warning" id="escalateBtn">
                            <i class="fas fa-exclamation-triangle me-1"></i> طلب تصعيد مالي
                        </button>
                        <button class="btn btn-outline-info" id="scholarshipBtn">
                            <i class="fas fa-graduation-cap me-1"></i> طلب منحة أولي
                        </button>
                        <button class="btn btn-outline-success" id="reissueReceiptBtn">
                            <i class="fas fa-print me-1"></i> إعادة إصدار سند استلام
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-file-contract me-1"></i> شروط الدفع الحالية
                </div>
                <div class="card-body small">
                    <ul class="mb-0">
                        <li><strong>الدفع المبكر:</strong> خصم 5% خلال 48 ساعة</li>
                        <li><strong>التأخير:</strong> غرامة 5% بعد 3 أيام</li>
                        <li><strong>الاسترداد:</strong> حتى 50% بعد الأسبوع الأول</li>
                        <li><strong>الإيقاف:</strong> بعد 14 يوم تأخير</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 📜 Recent Financial History -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-history me-1"></i> سجل المالي (آخر 10 أحداث)
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>التاريخ</th>
                            <th>الحدث</th>
                            <th>المسؤول</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2 يناير 2026<br><small>10:30 ص</small></td>
                            <td>إرسال تذكير دفع (الدفعة 2)</td>
                            <td>نورا عبد الرحمن</td>
                            <td><span class="badge bg-info">تم الإرسال</span></td>
                        </tr>
                        <tr>
                            <td>1 يناير 2026<br><small>2:15 م</small></td>
                            <td>تسجيل دفعة (EGP 3,200)</td>
                            <td>أحمد حسن (محاسب)</td>
                            <td><span class="badge bg-success">مكتمل</span></td>
                        </tr>
                        <tr>
                            <td>28 ديسمبر 2025<br><small>9:00 ص</small></td>
                            <td>طلب تصعيد مالي</td>
                            <td>نورا عبد الرحمن</td>
                            <td><span class="badge bg-warning text-dark">قيد المراجعة</span></td>
                        </tr>
                        <tr>
                            <td>24 ديسمبر 2025<br><small>4:20 م</small></td>
                            <td>إضافة طالب جديد</td>
                            <td>نورا عبد الرحمن</td>
                            <td><span class="badge bg-success">مكتمل</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: View Receipt -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice me-1"></i> سند استلام: أحمد سمير
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="/dist/img/receipt-sample.jpg" alt="إيصال دفع" 
                     class="img-fluid rounded shadow" id="receiptImage">
                <div class="mt-3">
                    <button class="btn btn-outline-primary me-1" id="downloadReceiptBtn">
                        <i class="fas fa-download me-1"></i> تنزيل
                    </button>
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        إغلاق
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Send Reminder -->
<div class="modal fade" id="sendReminderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-bell me-1"></i> إرسال تذكير دفع
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من إرسال تذكير دفع لـ <strong>أحمد سمير</strong>؟</p>
                <ul>
                    <li><i class="fab fa-whatsapp text-success me-1"></i> واتساب: {{ $student->phone }}</li>
                    <li><i class="fas fa-envelope text-primary me-1"></i> بريد: {{ $student->email }}</li>
                </ul>
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="escalateAfter48h" checked>
                    <label class="form-check-label" for="escalateAfter48h">
                        تصعيد تلقائي للمحاسب بعد 48 ساعة من عدم الرد
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-warning" id="confirmReminderBtn">
                    <i class="fas fa-paper-plane me-1"></i> إرسال التذكير
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Submit Escalation -->
<div class="modal fade" id="escalationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-1"></i> طلب تصعيد مالي
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light">
                    <i class="fas fa-info-circle me-1"></i>
                    هذا الطلب سيُرسل فورًا إلى <strong>فريق المحاسبة</strong> للمراجعة.  
                    سيتم الرد خلال 24 ساعة كحد أقصى.
                </div>
                
                <div class="mb-3">
                    <label class="form-label">نوع التصعيد <span class="text-danger">*</span></label>
                    <select class="form-select" id="escalationType" required>
                        <option value="">اختر النوع</option>
                        <option value="payment_dispute">نزاع على دفعة</option>
                        <option value="financial_hardship">صعوبات مالية</option>
                        <option value="program_stop">طلب إيقاف البرنامج</option>
                        <option value="refund_request">طلب استرداد</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">السبب التفصيلي <span class="text-danger">*</span></label>
                    <textarea class="form-control" rows="3" id="escalationReason" 
                              placeholder="اكتب ما قاله الطالب بالضبط..." required></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">مرفقات (اختياري)</label>
                    <input type="file" class="form-control" id="escalationFiles" multiple 
                           accept="image/*,.pdf">
                    <div class="form-text">صور من المحادثات، إيميلات، أو مستندات</div>
                </div>
                
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="urgentFlag" checked>
                    <label class="form-check-label" for="urgentFlag">
                        <strong>عاجل</strong> — الطالب يهدد بالإلغاء
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" id="submitEscalationBtn">
                    <i class="fas fa-paper-plane me-1"></i> إرسال الطلب
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Request Scholarship -->
<div class="modal fade" id="scholarshipModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-graduation-cap me-1"></i> طلب منحة أولي
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb me-1"></i>
                    هذا طلب أولي — سيتم مراجعته من المحاسب، وقد يُطلب مستندات إضافية.
                </div>
                
                <div class="mb-3">
                    <label class="form-label">النسبة المطلوبة <span class="text-danger">*</span></label>
                    <select class="form-select" id="scholarshipPercentage" required>
                        <option value="25">25%</option>
                        <option value="50" selected>50%</option>
                        <option value="75">75%</option>
                        <option value="100">100%</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">المبرر <span class="text-danger">*</span></label>
                    <textarea class="form-control" rows="3" id="scholarshipReason" 
                              placeholder="ماذا قال الطالب؟ ما الموقف؟" required></textarea>
                </div>
                
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="alumniFlag">
                    <label class="form-check-label" for="alumniFlag">
                        الطالب سابق في ENSKIPA (Alumni)
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-info" id="submitScholarshipBtn">
                    <i class="fas fa-paper-plane me-1"></i> إرسال الطلب
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Reissue Receipt -->
<div class="modal fade" id="reissueModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-print me-1"></i> إعادة إصدار سند استلام
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>سيتم إعادة إصدار سند استلام للدفعة التالية:</p>
                <div class="alert alert-light p-2">
                    <strong>الدفعة 1 — EGP 3,200 — 1 يناير 2026</strong>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="sendToEmail" checked>
                    <label class="form-check-label" for="sendToEmail">
                        إرسال السند على الإيميل: {{ $student->email }}
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="sendToWhatsApp">
                    <label class="form-check-label" for="sendToWhatsApp">
                        إرسال عبر الواتساب: {{ $student->phone }}
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-success" id="confirmReissueBtn">
                    <i class="fas fa-check me-1"></i> تأكيد الإصدار
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Toast Container -->
<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

<style>
[dir="rtl"] .breadcrumb-item::before {
    float: right;
    padding-right: 0.5rem;
    padding-left: 0;
}
</style>
@endsection

@push('scripts')
<script>
// Simulated Student Data (Realistic)
const studentData = {
    id: 187,
    code: "#STU-2026-0187",
    name: "أحمد سمير",
    email: "ahmed.samy@example.com",
    phone: "+201001234567",
    program: "بايثون — المستوى المتقدم",
    status: "active",
    status_label: "مؤهل",
    total: 8000,
    paid: 3200,
    due: 4800,
    paid_ratio: 40,
    installments_count: 3,
    has_overdue: true,
    avatar: "/dist/img/1.jpg",
    installments: [
        {
            amount: 3200,
            status: "paid",
            due_date: "1 ديسمبر 2025",
            paid_date: "1 يناير 2026",
            receipt: "/dist/img/receipt1.jpg"
        },
        {
            amount: 2400,
            status: "overdue",
            due_date: "28 ديسمبر 2025",
            days: 3,
            paid_date: null,
            receipt: null
        },
        {
            amount: 2400,
            status: "pending",
            due_date: "27 يناير 2026",
            paid_date: null,
            receipt: null
        }
    ]
};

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

// View Receipt
document.querySelectorAll('.view-receipt').forEach(btn => {
    btn.addEventListener('click', function() {
        const receipt = this.dataset.receipt;
        document.getElementById('receiptImage').src = receipt;
        new bootstrap.Modal(document.getElementById('receiptModal')).show();
    });
});

// Send Reminder
document.getElementById('sendReminderBtn')?.addEventListener('click', function() {
    new bootstrap.Modal(document.getElementById('sendReminderModal')).show();
});

document.getElementById('confirmReminderBtn')?.addEventListener('click', function() {
    new bootstrap.Modal(document.getElementById('sendReminderModal')).hide();
    showToast('✅ تم إرسال تذكير الدفع لـ أحمد سمير عبر الواتساب والإيميل', 'info');
    // In real app: POST to /cs/reminders
});

// Submit Escalation
document.getElementById('escalateBtn')?.addEventListener('click', function() {
    new bootstrap.Modal(document.getElementById('escalationModal')).show();
});

document.getElementById('submitEscalationBtn')?.addEventListener('click', function() {
    const type = document.getElementById('escalationType').value;
    const reason = document.getElementById('escalationReason').value;
    
    if (!type || !reason) {
        showToast('⚠️ يرجى اختيار النوع وكتابة السبب', 'warning');
        return;
    }
    
    new bootstrap.Modal(document.getElementById('escalationModal')).hide();
    showToast('📧 تم إرسال طلب التصعيد (#FIN-2026-0093) إلى فريق المحاسبة', 'info');
    setTimeout(() => {
        showToast('⏱️ سيتم الرد خلال 24 ساعة', 'info');
    }, 1000);
});

// Submit Scholarship
document.getElementById('scholarshipBtn')?.addEventListener('click', function() {
    new bootstrap.Modal(document.getElementById('scholarshipModal')).show();
});

document.getElementById('submitScholarshipBtn')?.addEventListener('click', function() {
    new bootstrap.Modal(document.getElementById('scholarshipModal')).hide();
    showToast('📧 تم إرسال طلب المنحة (#SCH-2026-0047) إلى فريق المحاسبة', 'info');
});

// Reissue Receipt
document.getElementById('reissueReceiptBtn')?.addEventListener('click', function() {
    new bootstrap.Modal(document.getElementById('reissueModal')).show();
});

document.getElementById('confirmReissueBtn')?.addEventListener('click', function() {
    new bootstrap.Modal(document.getElementById('reissueModal')).hide();
    showToast('🖨️ تم إعادة إصدار سند الاستلام — جاري الإرسال...', 'success');
    setTimeout(() => {
        showToast('✅ تم إرسال السند إلى الإيميل والواتساب', 'info');
    }, 1200);
});

// View Contract
document.getElementById('viewContractBtn')?.addEventListener('click', function() {
    showToast('📂 جاري فتح العقد (PDF)...', 'info');
    setTimeout(() => {
        showToast('📄 العقد جاهز — يحتوي على شروط الدفع والغرامات', 'info');
    }, 800);
});

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush