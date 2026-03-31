@extends('layouts.Dashboard')

@section('title', __('إيصالات الدفع الإلكترونية'))

@section('content')
<div class="container-fluid py-4">

    {{-- ✅ رسائل النجاح والخطأ --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert" style="background: linear-gradient(135deg, #198754 0%, #20c997 100%); color: white;">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fs-5 me-2"></i>
                <span class="flex-grow-1">{{ session('success') }}</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert" style="background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%); color: white;">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-circle fs-5 me-2"></i>
                <span class="flex-grow-1">{{ session('error') }}</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    {{-- ✅ شريط التنقل --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-white rounded-3 px-4 py-2 shadow-sm">
            <li class="breadcrumb-item">
                <a href="{{ route('customer-services.dashboard') }}" class="text-decoration-none text-primary fw-medium">
                    <i class="fas fa-home me-1"></i>
                    {{ __('HR.HRDashboard') }}
                </a>
            </li>
            <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">
                <i class="fas fa-chevron-left small mx-1 text-muted"></i>
                {{ __('إيصالات الدفع') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة وأزرار الإجراءات --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-gradient rounded-circle p-3 shadow-sm me-3">
                <i class="fas fa-receipt fa-lg text-white"></i>
            </div>
            <div>
                <h4 class="mb-1 fw-bold text-dark">{{ __('إيصالات الدفع الإلكترونية') }}</h4>
                <p class="text-muted mb-0 small">{{ __('إدارة ومتابعة إيصالات الدفع المرسلة للطلاب') }}</p>
            </div>
        </div>
        <div class="btn-group shadow-sm" role="group">
            <button class="btn btn-light border-0 px-3" onclick="location.reload()" title="{{ __('تحديث') }}">
                <i class="fas fa-sync-alt text-primary me-1"></i>
                <span class="d-none d-sm-inline">{{ __('تحديث') }}</span>
            </button>
            <a href="{{ route('customer-services.payment-receipts.students-list') }}" 
               class="btn btn-light border-0 px-3" title="{{ __('قائمة الطلاب') }}">
                <i class="fas fa-users text-success me-1"></i>
                <span class="d-none d-sm-inline">{{ __('قائمة الطلاب') }}</span>
            </a>
            <a href="{{ route('customer-services.payment-receipts.export', ['format' => 'csv']) }}" 
               class="btn btn-primary px-3" title="{{ __('تصدير CSV') }}">
                <i class="fas fa-file-export me-1"></i>
                <span class="d-none d-sm-inline">{{ __('تصدير') }}</span>
            </a>
        </div>
    </div>

    {{-- ✅ بطاقات الإحصائيات --}}
    <div class="row g-3 mb-4">
        @php
            $statsCards = [
                ['label' => __('إجمالي الإيصالات'), 'value' => $stats['total'], 'icon' => 'fa-receipt', 'bg' => 'primary', 'text' => 'text-primary'],
                ['label' => __('تم الإرسال'), 'value' => $stats['sent'], 'icon' => 'fa-paper-plane', 'bg' => 'info', 'text' => 'text-info'],
                ['label' => __('تم التسليم'), 'value' => $stats['delivered'], 'icon' => 'fa-check-double', 'bg' => 'success', 'text' => 'text-success'],
                ['label' => __('تم الفتح'), 'value' => $stats['opened'], 'icon' => 'fa-eye', 'bg' => 'warning', 'text' => 'text-warning'],
                ['label' => __('فشل الإرسال'), 'value' => $stats['failed'], 'icon' => 'fa-times-circle', 'bg' => 'danger', 'text' => 'text-danger'],
                ['label' => __('إجمالي المبالغ'), 'value' => number_format($stats['total_amount'], 2) . ' ج.م', 'icon' => 'fa-money-bill-wave', 'bg' => 'success', 'text' => 'text-success', 'isCurrency' => true],
            ];
        @endphp
        @foreach($statsCards as $card)
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm h-100 stat-card-hover">
                <div class="card-body py-3 px-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar bg-{{ $card['bg'] }}-subtle rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 48px; height: 48px;">
                                <i class="fas {{ $card['icon'] }} {{ $card['text'] }} fs-5"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1 text-muted small fw-medium">{{ $card['label'] }}</h6>
                            <h3 class="mb-0 fw-bold {{ $card['text'] }} {{ isset($card['isCurrency']) ? '' : 'stat-number' }}">
                                {{ $card['value'] }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ✅ فلتر البحث المتقدم --}}
    <div class="card border-0 shadow-sm mb-4 filter-card">
        <div class="card-header bg-white py-3 border-0">
            <h6 class="mb-0 fw-bold">
                <i class="fas fa-filter text-primary me-2"></i>
                {{ __('تصفية الإيصالات') }}
            </h6>
        </div>
        <div class="card-body bg-light-subtle">
            <form method="GET" action="{{ route('customer-services.payment-receipts.index') }}" id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-medium text-muted">{{ __('بحث') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0"
                                   placeholder="{{ __('رقم الإيصال أو البريد') }}"
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <label class="form-label small fw-medium text-muted">{{ __('حالة الإيصال') }}</label>
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('الكل') }}</option>
                            <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>{{ __('تم الإرسال') }}</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>{{ __('تم التسليم') }}</option>
                            <option value="opened" {{ request('status') == 'opened' ? 'selected' : '' }}>{{ __('تم الفتح') }}</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>{{ __('فشل') }}</option>
                            <option value="bounced" {{ request('status') == 'bounced' ? 'selected' : '' }}>{{ __('مرتد') }}</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <label class="form-label small fw-medium text-muted">{{ __('المرسل') }}</label>
                        <select name="sent_by" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('الكل') }}</option>
                            @foreach($senders ?? [] as $sender)
                                <option value="{{ $sender->uuid }}" {{ request('sent_by') == $sender->uuid ? 'selected' : '' }}>
                                    {{ $sender->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <label class="form-label small fw-medium text-muted">{{ __('من تاريخ') }}</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <label class="form-label small fw-medium text-muted">{{ __('إلى تاريخ') }}</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-lg-1 col-md-4 col-6">
                        <a href="{{ route('customer-services.payment-receipts.index') }}"
                           class="btn btn-outline-secondary w-100"
                           title="{{ __('إعادة تعيين') }}">
                            <i class="fas fa-rotate-left"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ✅ جدول الإيصالات --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="mb-0 fw-bold">
                    <i class="fas fa-list-ul text-primary me-2"></i>
                    {{ __('سجل الإيصالات') }}
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-2 px-3">
                        {{ $receipts->total() }}
                    </span>
                </h6>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">{{ __('عرض') }}:</span>
                    <select class="form-select form-select-sm" style="width: auto;"
                            onchange="window.location.href='?per_page='+this.value+'&{{ http_build_query(request()->except('per_page')) }}'">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 modern-table">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 text-muted small fw-medium">{{ __('#') }}</th>
                            <th class="text-muted small fw-medium">{{ __('رقم الإيصال') }}</th>
                            <th class="text-muted small fw-medium">{{ __('الطالب') }}</th>
                            <th class="text-muted small fw-medium">{{ __('الكورس') }}</th>
                            <th class="text-muted small fw-medium">{{ __('المبلغ') }}</th>
                            <th class="text-muted small fw-medium">{{ __('تاريخ الإرسال') }}</th>
                            <th class="text-muted small fw-medium">{{ __('أرسل بواسطة') }}</th>
                            <th class="text-muted small fw-medium">{{ __('الحالة') }}</th>
                            <th class="text-center text-muted small fw-medium">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($receipts as $index => $receipt)
                        <tr class="table-row-hover {{ $receipt->status === 'failed' ? 'table-danger-subtle' : '' }}
                                    {{ $receipt->status === 'delivered' ? 'table-success-subtle' : '' }}
                                    {{ $receipt->status === 'opened' ? 'table-info-subtle' : '' }}">
                            <td class="ps-4 text-muted small">{{ $receipts->firstItem() + $index }}</td>
                            <td>
                                <span class="fw-semibold text-primary" title="{{ $receipt->receipt_number }}" style="font-family: monospace;">
                                    {{ Str::limit($receipt->receipt_number, 18) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                        <span class="text-primary fw-bold small">
                                            {{ substr($receipt->student->lead->full_name ?? 'N/A', 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="fw-semibold small">{{ Str::limit($receipt->student->lead->full_name ?? __('غير متوفر'), 20) }}</div>
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            <i class="fas fa-envelope me-1"></i>
                                            {{ Str::limit($receipt->recipient_email, 22) }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($receipt->installment)
                                    <small class="d-block fw-medium">
                                        {{ Str::limit($receipt->installment->financialPlan?->enrollment?->courseInstance?->course?->title_ar ?? '-', 25) }}
                                    </small>
                                    <small class="text-muted" style="font-size: 0.75rem;">
                                        <span class="badge bg-light text-dark border">{{ __('قسط') }} #{{ $receipt->installment->installment_number ?? '?' }}</span>
                                    </small>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">{{ __('إيصال عام') }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-success">
                                    {{ number_format($receipt->receipt_amount, 2) }} <small class="text-muted">ج.م</small>
                                </span>
                            </td>
                            <td>
                                <div class="small" dir="ltr" style="font-family: monospace;">
                                    {{ $receipt->sent_at ? \Carbon\Carbon::parse($receipt->sent_at)->format('m/d H:i') : '-' }}
                                </div>
                                <small class="text-muted" style="font-size: 0.7rem;">
                                    {{ $receipt->sent_at ? \Carbon\Carbon::parse($receipt->sent_at)->diffForHumans(['short' => true]) : '-' }}
                                </small>
                            </td>
                            <td>
                                <div class="small fw-medium">{{ Str::limit($receipt->sender?->name ?? '-', 15) }}</div>
                                <small class="text-muted" style="font-size: 0.7rem;">
                                    {{ Str::limit($receipt->sender?->email ?? '', 18) }}
                                </small>
                            </td>
                            <td>
                                @php $badge = $receipt->getStatusBadge(); @endphp
                                <span class="badge {{ $badge['class'] }} px-3 py-2 small">
                                    {{ $badge['label'] }}
                                </span>
                                @if($receipt->opened_at)
                                <div class="mt-1">
                                    <small class="text-info" style="font-size: 0.7rem;">
                                        <i class="fas fa-eye me-1"></i>
                                        {{ \Carbon\Carbon::parse($receipt->opened_at)->diffForHumans(['short' => true]) }}
                                    </small>
                                </div>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('customer-services.payment-receipts.show', $receipt->id) }}"
                                       class="btn btn-outline-primary btn-sm"
                                       title="{{ __('التفاصيل') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($receipt->status !== 'failed')
                                    <form action="{{ route('customer-services.payment-receipts.resend', $receipt->id) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('{{ __('هل أنت متأكد من إعادة إرسال هذا الإيصال؟') }}')">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-warning btn-sm"
                                                title="{{ __('إعادة الإرسال') }}">
                                            <i class="fas fa-redo"></i>
                                        </button>
                                    </form>
                                    @endif
                                    
                                    <button type="button" 
                                            class="btn btn-outline-secondary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#receiptModal{{ $receipt->id }}"
                                            title="{{ __('معاينة') }}">
                                        <i class="fas fa-file-lines"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        
                        {{-- ✅ مودال معاينة الإيصال --}}
                        <div class="modal fade" id="receiptModal{{ $receipt->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg">
                                    <div class="modal-header bg-primary bg-gradient text-white">
                                        <h5 class="modal-title fw-bold">
                                            <i class="fas fa-receipt me-2"></i>
                                            {{ __('معاينة الإيصال') }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body bg-light-subtle">
                                        <div class="card border-0 shadow-sm mb-3">
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="small text-muted fw-medium">{{ __('رقم الإيصال') }}</label>
                                                        <p class="fw-bold mb-0" style="font-family: monospace;">{{ $receipt->receipt_number }}</p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="small text-muted fw-medium">{{ __('الحالة') }}</label>
                                                        <div>
                                                            @php $badge = $receipt->getStatusBadge(); @endphp
                                                            <span class="badge {{ $badge['class'] }} px-3">{{ $badge['label'] }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="small text-muted fw-medium">{{ __('الطالب') }}</label>
                                                        <p class="fw-semibold mb-0">{{ $receipt->student->lead->full_name ?? '-' }}</p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="small text-muted fw-medium">{{ __('البريد الإلكتروني') }}</label>
                                                        <p class="mb-0 small">{{ $receipt->recipient_email }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="small text-muted fw-medium">{{ __('المبلغ') }}</label>
                                                        <p class="fw-bold text-success mb-0 fs-5">{{ number_format($receipt->receipt_amount, 2) }} ج.م</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="small text-muted fw-medium">{{ __('طريقة الدفع') }}</label>
                                                        <p class="mb-0">{{ $receipt->meta_data['payment_method'] ?? '-' }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="small text-muted fw-medium">{{ __('تاريخ الإرسال') }}</label>
                                                        <p class="mb-0 small">{{ $receipt->sent_at ? \Carbon\Carbon::parse($receipt->sent_at)->format('Y-m-d H:i') : '-' }}</p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="small text-muted fw-medium">{{ __('الكورس') }}</label>
                                                        <p class="mb-0 small">{{ $receipt->installment?->financialPlan?->enrollment?->courseInstance?->course?->title_ar ?? '-' }}</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="small text-muted fw-medium">{{ __('رقم القسط') }}</label>
                                                        <p class="mb-0">{{ $receipt->installment?->installment_number ?? '-' }}</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="small text-muted fw-medium">{{ __('أرسل بواسطة') }}</label>
                                                        <p class="mb-0 small">{{ $receipt->sender?->name ?? '-' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if($receipt->error_message)
                                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                                            <i class="fas fa-triangle-exclamation me-2"></i>
                                            <div><strong>{{ __('خطأ الإرسال') }}:</strong> {{ $receipt->error_message }}</div>
                                        </div>
                                        @endif
                                        @if($receipt->admin_notes)
                                        <div class="alert alert-light border d-flex align-items-start" role="alert">
                                            <i class="fas fa-note-sticky me-2 mt-1"></i>
                                            <div><strong>{{ __('ملاحظات المسؤول') }}:</strong> {{ $receipt->admin_notes }}</div>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer bg-white border-0">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            <i class="fas fa-xmark me-1"></i>{{ __('إغلاق') }}
                                        </button>
                                        <a href="{{ route('customer-services.payment-receipts.resend', $receipt->id) }}" 
                                           class="btn btn-warning"
                                           onclick="return confirm('{{ __('هل أنت متأكد من إعادة إرسال هذا الإيصال؟') }}')">
                                            <i class="fas fa-redo me-1"></i>{{ __('إعادة الإرسال') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="py-5">
                                    <div class="bg-light-subtle rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-inbox fa-2x text-muted"></i>
                                    </div>
                                    <h5 class="text-muted fw-medium">{{ __('لا توجد إيصالات لعرضها') }}</h5>
                                    <p class="text-muted small mb-3">{{ __('جرب تغيير معايير التصفية أو أرسل إيصال جديد') }}</p>
                                    <a href="{{ route('customer-services.payment-receipts.students-list') }}" 
                                       class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>
                                        {{ __('إرسال إيصال جديد') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($receipts->hasPages())
        <div class="card-footer bg-white py-3 border-0">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-muted small">
                    {{ __('عرض') }}
                    <strong class="text-dark">{{ $receipts->firstItem() }}</strong>
                    {{ __('إلى') }}
                    <strong class="text-dark">{{ $receipts->lastItem() }}</strong>
                    {{ __('من أصل') }}
                    <strong class="text-dark">{{ $receipts->total() }}</strong>
                    {{ __('إيصال') }}
                </div>
                <div class="modern-pagination">
                    {{ $receipts->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
        @endif
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // تفعيل Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, { trigger: 'hover' });
    });

    // تأثيرات التحريك للبطاقات
    document.querySelectorAll('.stat-card-hover').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px)';
            this.style.transition = 'transform 0.2s ease';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // تأثيرات صفوف الجدول
    document.querySelectorAll('.table-row-hover').forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 2px 8px rgba(0,0,0,0.08)';
            this.style.transition = 'box-shadow 0.2s ease';
        });
        row.addEventListener('mouseleave', function() {
            this.style.boxShadow = 'none';
        });
    });
});

// تأكيد قبل إعادة الإرسال
document.querySelectorAll('form[action*="resend"]').forEach(form => {
    form.addEventListener('submit', function(e) {
        if (!confirm('{{ __('هل أنت متأكد من إعادة إرسال هذا الإيصال؟') }}')) {
            e.preventDefault();
            return false;
        }
    });
});
</script>
@endsection

@section('styles')
<style>
/* === تحسينات عامة === */
:root {
    --primary-gradient: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
    --card-shadow: 0 2px 12px rgba(0,0,0,0.08);
    --card-shadow-hover: 0 4px 20px rgba(0,0,0,0.12);
}

/* === البطاقات === */
.card {
    border-radius: 16px !important;
    transition: box-shadow 0.2s ease;
}
.card:hover {
    box-shadow: var(--card-shadow-hover) !important;
}
.card-header {
    border-radius: 16px 16px 0 0 !important;
    font-weight: 600;
}
.card-footer {
    border-radius: 0 0 16px 16px !important;
}

/* === بطاقات الإحصائيات === */
.stat-card-hover {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    cursor: default;
}
.stat-card-hover:hover {
    transform: translateY(-4px);
    box-shadow: var(--card-shadow-hover) !important;
}
.stat-number {
    font-variant-numeric: tabular-nums;
}

/* === الجدول === */
.modern-table thead th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #e9ecef !important;
    padding: 1rem 0.75rem;
}
.modern-table tbody td {
    padding: 0.85rem 0.75rem;
    border-bottom: 1px solid #f1f3f5;
    vertical-align: middle;
}
.table-row-hover {
    transition: background-color 0.15s ease, box-shadow 0.15s ease;
}
.table-row-hover:hover {
    background-color: rgba(13, 110, 253, 0.04) !important;
}

/* === الشارات === */
.badge {
    font-weight: 500;
    letter-spacing: 0.3px;
}
.badge.bg-success { background: linear-gradient(135deg, #198754, #20c997) !important; }
.badge.bg-info { background: linear-gradient(135deg, #0dcaf0, #0d94d4) !important; }
.badge.bg-warning { background: linear-gradient(135deg, #ffc107, #e0a800) !important; color: #000 !important; }
.badge.bg-danger { background: linear-gradient(135deg, #dc3545, #bb2d3b) !important; }
.badge.bg-secondary { background: linear-gradient(135deg, #6c757d, #5c636a) !important; }

/* === الأزرار === */
.btn {
    border-radius: 10px !important;
    font-weight: 500;
    transition: all 0.2s ease;
}
.btn:hover {
    transform: translateY(-1px);
}
.btn-group-sm .btn {
    border-radius: 8px !important;
    padding: 0.35rem 0.6rem;
}

/* === المودال === */
.modal-content {
    border-radius: 20px !important;
}
.modal-header {
    border-radius: 20px 20px 0 0 !important;
}

/* === التصفية === */
.filter-card .form-control,
.filter-card .form-select {
    border-radius: 10px !important;
    border: 1px solid #dee2e6 !important;
    padding: 0.5rem 0.75rem;
    font-size: 0.9rem;
}
.filter-card .form-control:focus,
.filter-card .form-select:focus {
    border-color: #0d6efd !important;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
}
.filter-card .input-group-text {
    border-radius: 10px 0 0 10px !important;
    background: #fff;
}

/* === التمرير === */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}
::-webkit-scrollbar-track {
    background: #f1f3f5;
    border-radius: 4px;
}
::-webkit-scrollbar-thumb {
    background: #c1c9d0;
    border-radius: 4px;
}
::-webkit-scrollbar-thumb:hover {
    background: #a5b0ba;
}

/* === التجاوب === */
@media (max-width: 991px) {
    .stat-card-hover { margin-bottom: 1rem; }
    .modern-table thead { display: none; }
    .modern-table, .modern-table tbody, .modern-table tr, .modern-table td {
        display: block;
        width: 100%;
    }
    .modern-table tr {
        margin-bottom: 1rem;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 0.5rem;
    }
    .modern-table td {
        border: none !important;
        padding: 0.4rem 0 !important;
        position: relative;
        padding-left: 50% !important;
        text-align: right !important;
    }
    .modern-table td::before {
        content: attr(data-label);
        position: absolute;
        left: 0.75rem;
        width: 45%;
        font-weight: 600;
        color: #6c757d;
        text-transform: uppercase;
        font-size: 0.75rem;
    }
}

/* === تأثيرات إضافية === */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.alert {
    animation: fadeIn 0.3s ease;
}
</style>
@endsection