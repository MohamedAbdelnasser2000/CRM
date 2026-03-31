@extends('layouts.Dashboard')

@section('title', __('تذكيرات الدفع'))

@section('content')
<div class="container-fluid py-4">

    {{-- ✅ رسائل النجاح والخطأ --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ✅ شريط التنقل --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('customer-services.dashboard') }}">
                    <i class="fas fa-home me-1"></i>
                    {{ __('HR.HRDashboard') }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ __('تذكيرات الدفع') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة وأزرار الإجراءات --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-bell text-primary me-2"></i>
                {{ __('تذكيرات الدفع') }}
            </h4>
            <p class="text-muted mb-0">{{ __('إدارة ومتابعة تذكيرات الدفع المرسلة للطلاب') }}</p>
        </div>
        <div class="btn-group" role="group">
            <button class="btn btn-outline-primary" onclick="location.reload()">
                <i class="fas fa-sync-alt me-1"></i>
                {{ __('تحديث') }}
            </button>
            <a href="{{ route('customer-services.payment-reminders.index') }}" 
               class="btn btn-outline-info">
                <i class="fas fa-users me-1"></i>
                {{ __('قائمة الطلاب') }}
            </a>
        </div>
    </div>

    {{-- ✅ بطاقات الإحصائيات --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-primary bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-bell"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('إجمالي التذكيرات') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ number_format($stats['total']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-info bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-paper-plane"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('تم الإرسال') }}</h6>
                            <h3 class="mb-0 fw-bold text-info">{{ number_format($stats['sent']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-success bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-check-double"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('تم التسليم') }}</h6>
                            <h3 class="mb-0 fw-bold text-success">{{ number_format($stats['delivered']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-xl bg-danger bg-gradient rounded-circle me-3">
                                <span class="avatar-initial">
                                    <i class="fas fa-times-circle"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 text-muted">{{ __('فشل الإرسال') }}</h6>
                            <h3 class="mb-0 fw-bold text-danger">{{ number_format($stats['failed']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ فلتر البحث المتقدم --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0">
                <i class="fas fa-filter me-2"></i>
                {{ __('تصفية التذكيرات') }}
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('customer-services.payment-reminders.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">{{ __('بحث باسم الطالب') }}</label>
                        <div class="input-group">
                            <input type="text" name="search" class="form-control"
                                   placeholder="{{ __('اسم الطالب أو الهاتف') }}"
                                   value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ __('حالة التذكير') }}</label>
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('الكل') }}</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('في الانتظار') }}</option>
                            <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>{{ __('تم الإرسال') }}</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>{{ __('تم التسليم') }}</option>
                            <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>{{ __('مقروء') }}</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>{{ __('فشل') }}</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ __('قناة الإرسال') }}</label>
                        <select name="channel" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('الكل') }}</option>
                            <option value="email" {{ request('channel') == 'email' ? 'selected' : '' }}>{{ __('البريد الإلكتروني') }}</option>
                            <option value="whatsapp" {{ request('channel') == 'whatsapp' ? 'selected' : '' }}>{{ __('واتساب') }}</option>
                            <option value="sms" {{ request('channel') == 'sms' ? 'selected' : '' }}>{{ __('رسالة نصية') }}</option>
                            <option value="in_app" {{ request('channel') == 'in_app' ? 'selected' : '' }}>{{ __('إشعار داخلي') }}</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ __('من تاريخ') }}</label>
                        <input type="date" name="date_from" class="form-control"
                               value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">{{ __('إلى تاريخ') }}</label>
                        <input type="date" name="date_to" class="form-control"
                               value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <a href="{{ route('customer-services.payment-reminders.index') }}"
                           class="btn btn-outline-secondary w-100"
                           title="{{ __('إعادة تعيين') }}">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ✅ جدول التذكيرات --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-list me-2"></i>
                    {{ __('سجل التذكيرات') }}
                    <span class="badge bg-primary ms-2">{{ $reminders->total() }}</span>
                </h6>
                <div>
                    <select class="form-select form-select-sm d-inline-block w-auto"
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
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">{{ __('#') }}</th>
                            <th>{{ __('الطالب') }}</th>
                            <th>{{ __('القسط') }}</th>
                            <th>{{ __('قناة الإرسال') }}</th>
                            <th>{{ __('المبلغ') }}</th>
                            <th>{{ __('الحالة') }}</th>
                            <th>{{ __('تاريخ الإرسال') }}</th>
                            <th>{{ __('تاريخ التسليم') }}</th>
                            <th>{{ __('المحاولات') }}</th>
                            <th class="text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reminders as $index => $reminder)
                        <tr class="{{ $reminder->status === 'failed' ? 'table-danger' : '' }}
                                    {{ $reminder->status === 'delivered' ? 'table-success' : '' }}">
                            <td class="ps-4">{{ $reminders->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-secondary bg-gradient rounded-circle me-2">
                                        <span class="avatar-initial text-white">
                                            {{ substr($reminder->student->lead->full_name ?? 'N/A', 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">
                                            {{ $reminder->student->lead->full_name ?? __('غير متوفر') }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-phone me-1"></i>
                                            {{ $reminder->student->lead->phone ?? '-' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($reminder->installment)
                                    <small class="d-block">
                                        {{ $reminder->installment->financialPlan?->enrollment?->courseInstance?->course?->title_ar ?? '-' }}
                                    </small>
                                    <small class="text-muted">
                                        {{ __('قسط') }} #{{ $reminder->installment->installment_number ?? '?' }}
                                    </small>
                                @else
                                    <span class="text-muted">{{ __('تذكير عام') }}</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $channelIcons = [
                                        'email' => ['icon' => 'fa-envelope', 'class' => 'text-primary', 'label' => __('البريد الإلكتروني')],
                                        'whatsapp' => ['icon' => 'fa-whatsapp', 'class' => 'text-success', 'label' => __('واتساب')],
                                        'sms' => ['icon' => 'fa-sms', 'class' => 'text-info', 'label' => __('رسالة نصية')],
                                        'in_app' => ['icon' => 'fa-bell', 'class' => 'text-warning', 'label' => __('إشعار داخلي')],
                                    ];
                                    $channel = $channelIcons[$reminder->channel] ?? ['icon' => 'fa-bell', 'class' => 'text-muted', 'label' => $reminder->channel];
                                @endphp
                                <span class="{{ $channel['class'] }}">
                                    <i class="fas {{ $channel['icon'] }} me-1"></i>
                                    {{ $channel['label'] }}
                                </span>
                                <br>
                                <small class="text-muted">
                                    {{ Str::limit($reminder->recipient_contact ?? '-', 20) }}
                                </small>
                            </td>
                            <td>
                                @if($reminder->meta_data?->installment_amount)
                                    <span class="fw-bold">
                                        {{ number_format($reminder->meta_data['installment_amount'], 2) }} ج.م
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusBadges = [
                                        'pending' => ['class' => 'bg-warning text-dark', 'icon' => 'fa-clock', 'label' => __('في الانتظار')],
                                        'sent' => ['class' => 'bg-info', 'icon' => 'fa-paper-plane', 'label' => __('تم الإرسال')],
                                        'delivered' => ['class' => 'bg-success', 'icon' => 'fa-check-double', 'label' => __('تم التسليم')],
                                        'read' => ['class' => 'bg-primary', 'icon' => 'fa-eye', 'label' => __('مقروء')],
                                        'failed' => ['class' => 'bg-danger', 'icon' => 'fa-times-circle', 'label' => __('فشل')],
                                        'bounced' => ['class' => 'bg-secondary', 'icon' => 'fa-undo', 'label' => __('مرتد')],
                                        'blocked' => ['class' => 'bg-dark', 'icon' => 'fa-ban', 'label' => __('محظور')],
                                    ];
                                    $badge = $statusBadges[$reminder->status] ?? $statusBadges['pending'];
                                @endphp
                                <span class="badge {{ $badge['class'] }} px-3 py-2">
                                    <i class="fas {{ $badge['icon'] }} me-1"></i>
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td>
                                @if($reminder->sent_at)
                                    <div dir="ltr">
                                        {{ \Carbon\Carbon::parse($reminder->sent_at)->format('Y-m-d H:i') }}
                                    </div>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($reminder->sent_at)->diffForHumans() }}
                                    </small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($reminder->delivered_at)
                                    <div dir="ltr">
                                        {{ \Carbon\Carbon::parse($reminder->delivered_at)->format('Y-m-d H:i') }}
                                    </div>
                                    <small class="text-success">
                                        <i class="fas fa-check-circle me-1"></i>
                                        {{ \Carbon\Carbon::parse($reminder->delivered_at)->diffForHumans() }}
                                    </small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($reminder->retry_count > 0)
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-redo me-1"></i>
                                        {{ $reminder->retry_count }}
                                    </span>
                                @else
                                    <span class="text-muted">0</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    {{-- زر عرض التفاصيل --}}
                                    <a href="{{ route('customer-services.payment-reminders.show', $reminder->id) }}"
                                       class="btn btn-outline-info"
                                       title="{{ __('التفاصيل') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    {{-- زر إعادة المحاولة (للفاشل فقط) --}}
                                    @if($reminder->status === 'failed' && $reminder->retry_count < 3)
                                        <form action="{{ route('customer-services.payment-reminders.retry', $reminder->id) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('{{ __('هل أنت متأكد من إعادة محاولة إرسال هذا التذكير؟') }}')">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-warning"
                                                    title="{{ __('إعادة المحاولة') }}">
                                                <i class="fas fa-redo"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    {{-- زر عرض رسالة التذكير --}}
                                    <button type="button" 
                                            class="btn btn-outline-secondary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#messageModal{{ $reminder->id }}"
                                            title="{{ __('عرض الرسالة') }}">
                                        <i class="fas fa-comment-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        
                        {{-- ✅ مودال عرض رسالة التذكير --}}
                        <div class="modal fade" id="messageModal{{ $reminder->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <i class="fas fa-comment-alt me-2"></i>
                                            {{ __('محتوى التذكير') }}
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="text-muted small">{{ __('قناة الإرسال') }}</label>
                                            <p class="fw-bold">{{ $channel['label'] }}</p>
                                        </div>
                                        @if($reminder->subject)
                                        <div class="mb-3">
                                            <label class="text-muted small">{{ __('العنوان') }}</label>
                                            <p class="fw-bold">{{ $reminder->subject }}</p>
                                        </div>
                                        @endif
                                        <div class="mb-3">
                                            <label class="text-muted small">{{ __('نص الرسالة') }}</label>
                                            <div class="border rounded p-3 bg-light">
                                                <p class="mb-0" style="white-space: pre-wrap;">{{ $reminder->message }}</p>
                                            </div>
                                        </div>
                                        @if($reminder->error_message)
                                        <div class="mb-3">
                                            <label class="text-muted small">{{ __('خطأ الإرسال') }}</label>
                                            <div class="alert alert-danger mb-0">
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                {{ $reminder->error_message }}
                                            </div>
                                        </div>
                                        @endif
                                        @if($reminder->response_data)
                                        <div class="mb-3">
                                            <label class="text-muted small">{{ __('بيانات الاستجابة') }}</label>
                                            <pre class="bg-dark text-light p-2 rounded small mb-0">{{ json_encode($reminder->response_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            {{ __('إغلاق') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('لا توجد تذكيرات لعرضها') }}</h5>
                                <p class="text-muted">{{ __('جرب تغيير معايير التصفية أو أرسل تذكير جديد') }}</p>
                                <a href="{{ route('customer-services.payment-reminders.index') }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>
                                    {{ __('إرسال تذكير جديد') }}
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($reminders->hasPages())
        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    {{ __('عرض') }}
                    <strong>{{ $reminders->firstItem() }}</strong>
                    {{ __('إلى') }}
                    <strong>{{ $reminders->lastItem() }}</strong>
                    {{ __('من أصل') }}
                    <strong>{{ $reminders->total() }}</strong>
                </div>
                <div>
                    {{ $reminders->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
        @endif
    </div>

</div>
@endsection

@section('scripts')
<script>
// ==================== تفعيل Tooltips ====================
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// ==================== تأكيد قبل إعادة المحاولة ====================
document.querySelectorAll('form[action*="retry"]').forEach(form => {
    form.addEventListener('submit', function(e) {
        if (!confirm('{{ __('هل أنت متأكد من إعادة محاولة إرسال هذا التذكير؟') }}')) {
            e.preventDefault();
            return false;
        }
    });
});

// ==================== تحديث تلقائي كل 60 ثانية ====================
// setTimeout(function() {
//     location.reload();
// }, 60000);
</script>
@endsection

@section('styles')
<style>
.avatar {
    width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 14px;
}
.avatar-xl {
    width: 48px;
    height: 48px;
    font-size: 20px;
}
.card {
    border-radius: 12px;
}
.progress {
    border-radius: 4px;
}
.badge {
    font-weight: 500;
}
.table-hover tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.05);
}
.modal-content {
    border-radius: 12px;
}
pre {
    max-height: 300px;
    overflow-y: auto;
}
</style>
@endsection