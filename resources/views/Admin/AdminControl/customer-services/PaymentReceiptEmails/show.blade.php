@extends('layouts.Dashboard')

@section('title', __('تفاصيل إيصال الدفع') . ' #' . $receipt->receipt_number)

@section('content')
<div class="container-fluid px-4 py-4">
    
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-receipt text-primary me-2"></i>
                {{ __('تفاصيل إيصال الدفع') }}
            </h4>
            <p class="text-muted mb-0 small">#{{ $receipt->receipt_number }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('customer-services.payment-receipts.index') }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i> {{ __('العودة للقائمة') }}
            </a>
            @if($receipt->status !== 'failed')
            <button type="button" 
                    class="btn btn-primary" 
                    data-bs-toggle="modal" 
                    data-bs-target="#resendReceiptModal">
                <i class="fas fa-redo me-1"></i> {{ __('إعادة الإرسال') }}
            </button>
            @endif
            <a href="{{ route('customer-services.payment-receipts.export', ['receipt_id' => $receipt->id]) }}" 
               class="btn btn-success">
                <i class="fas fa-download me-1"></i> {{ __('تصدير') }}
            </a>
        </div>
    </div>

    {{-- Status Badge Alert --}}
    @php
        $statusConfig = [
            'sent' => ['class' => 'bg-primary', 'icon' => 'fa-paper-plane', 'label' => __('تم الإرسال')],
            'delivered' => ['class' => 'bg-info', 'icon' => 'fa-check-circle', 'label' => __('تم التسليم')],
            'opened' => ['class' => 'bg-success', 'icon' => 'fa-eye', 'label' => __('تم الفتح')],
            'failed' => ['class' => 'bg-danger', 'icon' => 'fa-exclamation-circle', 'label' => __('فشل الإرسال')],
            'pending' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-clock', 'label' => __('قيد الانتظار')],
        ];
        $currentStatus = $statusConfig[$receipt->status] ?? $statusConfig['pending'];
    @endphp
    <div class="alert {{ $currentStatus['class'] }} text-white mb-4">
        <div class="d-flex align-items-center">
            <i class="fas {{ $currentStatus['icon'] }} fa-lg me-3"></i>
            <div>
                <strong>{{ __('حالة الإيصال') }}:</strong> {{ $currentStatus['label'] }}
                @if($receipt->error_message && $receipt->status === 'failed')
                    <br><small class="d-block mt-1">{{ $receipt->error_message }}</small>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">
        
        {{-- Receipt Basic Info Card --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        {{ __('معلومات الإيصال') }}
                    </h6>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-6">{{ __('رقم الإيصال') }}</dt>
                        <dd class="col-6 text-end">{{ $receipt->receipt_number }}</dd>

                        <dt class="col-6">{{ __('الموضوع') }}</dt>
                        <dd class="col-6 text-end small">{{ Str::limit($receipt->subject, 30) }}</dd>

                        <dt class="col-6">{{ __('القالب المستخدم') }}</dt>
                        <dd class="col-6 text-end">
                            <span class="badge bg-light text-dark">
                                {{ $receipt->template_used }}
                            </span>
                        </dd>

                        <dt class="col-6">{{ __('المبلغ') }}</dt>
                        <dd class="col-6 text-end fw-bold text-success">
                            {{ number_format($receipt->receipt_amount, 2) }} ج.م
                        </dd>

                        <dt class="col-6">{{ __('تاريخ الإرسال') }}</dt>
                        <dd class="col-6 text-end">
                            {{ $receipt->sent_at?->format('Y-m-d H:i') ?? '-' }}
                        </dd>

                        @if($receipt->delivered_at)
                        <dt class="col-6">{{ __('تاريخ التسليم') }}</dt>
                        <dd class="col-6 text-end">
                            {{ $receipt->delivered_at->format('Y-m-d H:i') }}
                        </dd>
                        @endif

                        @if($receipt->opened_at)
                        <dt class="col-6">{{ __('تاريخ الفتح') }}</dt>
                        <dd class="col-6 text-end">
                            {{ $receipt->opened_at->format('Y-m-d H:i') }}
                        </dd>
                        @endif

                        <dt class="col-6">{{ __('Message ID') }}</dt>
                        <dd class="col-6 text-end small text-muted">
                            {{ Str::limit($receipt->message_id, 20) }}
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Student Info Card --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-user-graduate text-primary me-2"></i>
                        {{ __('بيانات الطالب') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar bg-primary-subtle text-primary rounded-circle p-3 d-inline-block mb-2">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <h6 class="mb-1">{{ $receipt->student->lead->full_name ?? __('غير متاح') }}</h6>
                        @if($receipt->student->lead->university || $receipt->student->lead->faculty)
                            <small class="text-muted d-block">
                                @if($receipt->student->lead->university)
                                    {{ $receipt->student->lead->university }}
                                @endif
                                @if($receipt->student->lead->faculty)
                                    - {{ $receipt->student->lead->faculty }}
                                @endif
                            </small>
                        @endif
                    </div>
                    
                    <hr>
                    
                    <dl class="row mb-0">
                        <dt class="col-5">{{ __('البريد الإلكتروني') }}</dt>
                        <dd class="col-7 text-end">
                            <a href="mailto:{{ $receipt->recipient_email }}" class="text-decoration-none">
                                {{ $receipt->recipient_email }}
                            </a>
                        </dd>

                        <dt class="col-5">{{ __('رقم الهاتف') }}</dt>
                        <dd class="col-7 text-end">
                            <a href="tel:{{ $receipt->student->lead->phone }}" class="text-decoration-none">
                                {{ $receipt->student->lead->phone ?? '-' }}
                            </a>
                        </dd>

                        <dt class="col-5">{{ __('معرف الطالب') }}</dt>
                        <dd class="col-7 text-end small text-muted">
                            {{ $receipt->student_id }}
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Sender Info Card --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-user-tie text-primary me-2"></i>
                        {{ __('أرسل بواسطة') }}
                    </h6>
                </div>
                <div class="card-body">
                    @if($receipt->sender)
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar bg-secondary-subtle text-secondary rounded-circle p-2 me-3">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $receipt->sender->name }}</h6>
                                <small class="text-muted">{{ $receipt->sender->position ?? __('مشرف') }}</small>
                            </div>
                        </div>
                        <hr>
                        <dl class="row mb-0">
                            <dt class="col-4">{{ __('البريد') }}</dt>
                            <dd class="col-8 text-end small">
                                {{ $receipt->sender->email }}
                            </dd>
                            <dt class="col-4">{{ __('المعرف') }}</dt>
                            <dd class="col-8 text-end small text-muted">
                                {{ Str::limit($receipt->sender->id, 15) }}
                            </dd>
                        </dl>
                    @else
                        <p class="text-muted text-center mb-0">{{ __('بيانات المرسل غير متاحة') }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Payment Details Card --}}
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-credit-card text-primary me-2"></i>
                        {{ __('تفاصيل الدفع') }}
                    </h6>
@if(data_get($receipt->meta_data, 'receipt_type'))
                        <span class="badge bg-{{ $receipt->meta_data['receipt_type'] === 'installment' ? 'info' : 'primary' }}-subtle text-{{ $receipt->meta_data['receipt_type'] === 'installment' ? 'info' : 'primary' }}">
                            {{ $receipt->meta_data['receipt_type'] === 'installment' ? __('قسط محدد') : __('دفع عام') }}
                        </span>
                    @endif
                </div>
                <div class="card-body">
                    
@if($receipt->installment && data_get($receipt->meta_data, 'receipt_type') === 'installment')
                        {{-- Installment Payment Details --}}
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="border-bottom pb-2 mb-3">{{ __('بيانات القسط') }}</h6>
                                <dl class="row">
                                    <dt class="col-5">{{ __('رقم القسط') }}</dt>
                                    <dd class="col-7 text-end">
                                        #{{ $receipt->installment->installment_number }}
                                    </dd>
                                    
                                    <dt class="col-5">{{ __('اسم الكورس') }}</dt>
                                    <dd class="col-7 text-end">
                                        {{ $receipt->installment->financialPlan?->enrollment?->courseInstance?->course?->title_ar ?? '-' }}
                                    </dd>
                                    
                                    @if($receipt->installment->financialPlan?->policy)
                                    <dt class="col-5">{{ __('سياسة الدفع') }}</dt>
                                    <dd class="col-7 text-end">
                                        {{ $receipt->installment->financialPlan->policy->name_ar }}
                                        <span class="badge bg-light text-dark ms-1">
                                            {{ $receipt->installment->financialPlan->policy->policy_type }}
                                        </span>
                                    </dd>
                                    @endif
                                </dl>
                            </div>
                            <div class="col-md-6">
                                <h6 class="border-bottom pb-2 mb-3">{{ __('ملخص الدفع') }}</h6>
                                <div class="bg-light rounded p-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>{{ __('نوع الإيصال') }}:</span>
                                        <strong>{{ __('قسط دراسي') }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>{{ __('عدد المدفوعات') }}:</span>
                                        <strong>1</strong>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-bold">{{ __('إجمالي المبلغ') }}:</span>
                                        <strong class="text-success fs-5">
                                            {{ number_format($receipt->receipt_amount, 2) }} ج.م
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </div>

@elseif(data_get($receipt->meta_data, 'receipt_type') === 'general' && data_get($receipt->meta_data, 'payment_details'))                        {{-- General Payment Details --}}
                        <div class="mb-3">
                            <h6 class="border-bottom pb-2">{{ __('سجل المدفوعات') }}</h6>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('المبلغ') }}</th>
                                            <th>{{ __('التاريخ') }}</th>
                                            <th>{{ __('طريقة الدفع') }}</th>
                                            <th>{{ __('المحفظة') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(($receipt->meta_data['payment_details']['payments'] ?? []) as $index => $payment)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td class="text-success fw-bold">
                                                {{ number_format($payment['amount'], 2) }} ج.م
                                            </td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($payment['date'])->format('Y-m-d H:i') }}
                                            </td>
                                            <td>{{ $payment['method'] ?? '-' }}</td>
                                            <td>{{ $payment['wallet'] ?? '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="1" class="text-end">{{ __('الإجمالي') }}:</th>
                                            <th colspan="4" class="text-success">
                                                {{ number_format($receipt->receipt_amount, 2) }} ج.م
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    @else
                        <p class="text-muted text-center mb-0">
                            {{ __('لا توجد تفاصيل دفع متاحة لهذا الإيصال') }}
                        </p>
                    @endif

                </div>
            </div>
        </div>

        {{-- Email Content Card --}}
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-envelope text-primary me-2"></i>
                        {{ __('محتوى البريد الإلكتروني') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('الموضوع') }}</label>
                        <input type="text" 
                               class="form-control bg-light" 
                               value="{{ $receipt->subject }}" 
                               readonly>
                    </div>
                    <div>
                        <label class="form-label fw-bold">{{ __('نص الرسالة') }}</label>
                        <div class="border rounded p-3 bg-light" style="min-height: 150px; white-space: pre-wrap;">
                            {{ $receipt->message_body }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Meta Data & Notes Card --}}
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-database text-primary me-2"></i>
                        {{ __('بيانات إضافية') }}
                    </h6>
                </div>
                <div class="card-body">
                    @if($receipt->meta_data)
                        <div class="small">
                            <pre class="bg-light p-3 rounded mb-0" style="max-height: 200px; overflow-y: auto; direction: ltr;">
{{ json_encode($receipt->meta_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                            </pre>
                        </div>
                    @else
                        <p class="text-muted mb-0">{{ __('لا توجد بيانات إضافية') }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-sticky-note text-primary me-2"></i>
                        {{ __('ملاحظات المشرف') }}
                    </h6>
                </div>
                <div class="card-body">
                    @if($receipt->admin_notes)
                        <p class="mb-0">{{ nl2br(e($receipt->admin_notes)) }}</p>
                    @else
                        <p class="text-muted mb-0">{{ __('لا توجد ملاحظات') }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- System Info Card --}}
        <div class="col-12">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body py-3">
                    <div class="row small text-muted">
                        <div class="col-md-4 mb-2 mb-md-0">
                            <i class="fas fa-clock me-1"></i>
                            {{ __('تم الإنشاء') }}: {{ $receipt->created_at->format('Y-m-d H:i:s') }}
                        </div>
                        <div class="col-md-4 mb-2 mb-md-0">
                            <i class="fas fa-sync me-1"></i>
                            {{ __('آخر تحديث') }}: {{ $receipt->updated_at->format('Y-m-d H:i:s') }}
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-fingerprint me-1"></i>
                            ID: <code class="small">{{ $receipt->id }}</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Resend Receipt Modal --}}
<div class="modal fade" id="resendReceiptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('customer-services.payment-receipts.resend', $receipt->id) }}" 
                  method="POST" 
                  id="resendForm">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-redo me-2"></i> {{ __('تأكيد إعادة الإرسال') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>{{ __('هل أنت متأكد من رغبتك في إعادة إرسال إيصال الدفع هذا إلى:') }}</p>
                    <p class="fw-bold text-primary">{{ $receipt->recipient_email }}</p>
                    <p class="small text-muted mb-0">
                        {{ __('سيتم تحديث حالة الإيصال وتسجيل وقت الإرسال الجديد') }}
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        {{ __('إلغاء') }}
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i> {{ __('نعم، إعادة الإرسال') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle form submission with loading state
    const resendForm = document.getElementById('resendForm');
    if (resendForm) {
        resendForm.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> {{ __("جاري الإرسال...") }}';
        });
    }

    // Copy to clipboard functionality for IDs
    document.querySelectorAll('[data-copy]').forEach(el => {
        el.addEventListener('click', function() {
            const text = this.dataset.copy;
            navigator.clipboard.writeText(text).then(() => {
                // Show toast or feedback
                const originalIcon = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i>';
                setTimeout(() => {
                    this.innerHTML = originalIcon;
                }, 2000);
            });
        });
    });
});
</script>
@endpush