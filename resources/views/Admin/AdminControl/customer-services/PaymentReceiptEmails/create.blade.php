@extends('layouts.Dashboard')

@section('title', __('إرسال إيصال دفع'))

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

    {{-- ✅ عرض أخطاء التحقق --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>{{ __('يرجى تصحيح الأخطاء التالية:') }}</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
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
            <li class="breadcrumb-item">
                <a href="{{ route('customer-services.payment-receipts.students-list') }}">
                    {{ __('الطلاب') }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ __('إرسال إيصال') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-receipt text-primary me-2"></i>
                {{ __('إرسال إيصال دفع') }}
            </h4>
            <p class="text-muted mb-0">{{ $student->lead->full_name ?? __('غير متوفر') }}</p>
        </div>
        <div>
            <a href="{{ route('customer-services.payment-receipts.students-list') }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i>
                {{ __('عودة') }}
            </a>
        </div>
    </div>

    <div class="row">
        {{-- ✅ العمود الأيمن: معلومات الطالب والمدفوعات --}}
        <div class="col-lg-5">
            
            {{-- بطاقة معلومات الطالب --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-user-graduate me-2"></i>
                        {{ __('معلومات الطالب') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar avatar-xl bg-secondary bg-gradient rounded-circle mb-2">
                            <span class="avatar-initial fs-4">
                                {{ substr($student->lead->full_name ?? 'N/A', 0, 1) }}
                            </span>
                        </div>
                        <h5 class="mb-1">{{ $student->lead->full_name ?? __('غير متوفر') }}</h5>
                        @if(!$student->is_active)
                            <span class="badge bg-secondary">{{ __('غير نشط') }}</span>
                        @endif
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="text-muted small">{{ __('البريد الإلكتروني') }}</label>
                            <p class="fw-bold mb-0">{{ $student->lead->email ?? '-' }}</p>
                            @if(empty($student->lead->email))
                                <span class="badge bg-warning text-dark mt-1">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ __('لا يوجد بريد إلكتروني') }}
                                </span>
                            @endif
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('رقم الهاتف') }}</label>
                            <p class="mb-0">{{ $student->lead->phone ?? '-' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('الجامعة') }}</label>
                            <p class="mb-0">{{ $student->lead->university ?? '-' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('الكلية') }}</label>
                            <p class="mb-0">{{ $student->lead->faculty ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- بطاقة آخر المدفوعات --}}
            @if($recentPayments->count() > 0)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        {{ __('آخر المدفوعات') }}
                        <span class="badge bg-success ms-2">{{ $recentPayments->count() }}</span>
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($recentPayments as $payment)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-success">
                                        {{ number_format($payment->amount, 2) }} ج.م
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($payment->transferred_at)->format('Y-m-d') }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-{{ $payment->payment_method == 'cash' ? 'success' : 'info' }} mb-1">
                                        {{ __($payment->payment_method) }}
                                    </span>
                                    <br>
                                    <small class="text-muted" title="{{ $payment->id }}">
                                        {{ Str::limit($payment->id, 12) }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @else
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ __('لا توجد مدفوعات مسجلة لهذا الطالب') }}
            </div>
            @endif

            {{-- بطاقة الإحصائيات السريعة --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>
                        {{ __('إحصائيات سريعة') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-2 bg-light rounded">
                                <div class="text-muted small">{{ __('الكورسات') }}</div>
                                <div class="fw-bold text-primary">{{ $student->enrollments->count() }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-2 bg-light rounded">
                                <div class="text-muted small">{{ __('المدفوعات') }}</div>
                                <div class="fw-bold text-success">{{ $totalPaidCount }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ✅ العمود الأيسر: نموذج الإرسال --}}
        <div class="col-lg-7">
            <form action="{{ route('customer-services.payment-receipts.send', $student->id) }}" 
                  method="POST" 
                  id="receiptForm">
                @csrf
                
                {{-- بطاقة نوع الإيصال --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-receipt me-2"></i>
                            {{ __('نوع الإيصال') }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('اختر نوع الإيصال') }}</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="receipt_type" 
                                       id="typeInstallment" value="installment" checked>
                                <label class="btn btn-outline-primary" for="typeInstallment">
                                    <i class="fas fa-receipt me-1"></i>
                                    {{ __('إيصال قسط') }}
                                </label>
                                
                                <input type="radio" class="btn-check" name="receipt_type" 
                                       id="typeGeneral" value="general">
                                <label class="btn btn-outline-primary" for="typeGeneral">
                                    <i class="fas fa-file-invoice-dollar me-1"></i>
                                    {{ __('إيصال عام') }}
                                </label>
                            </div>
                            <div class="form-text mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                {{ __('إيصال القسط: يُرسل لقسط محدد مسدد | الإيصال العام: يُرسل لجميع مدفوعات الطالب في الكورس') }}
                            </div>
                        </div>

                        {{-- قسم إيصال القسط --}}
                        <div id="installmentSection">
                            <div class="mb-3">
                                <label class="form-label">{{ __('اختر القسط المسدد') }}</label>
                                <select name="installment_id" class="form-select @error('installment_id') is-invalid @enderror" id="installmentSelect">
                                    <option value="">{{ __('-- اختر قسطاً مسدداً --') }}</option>
                                    @php
                                        $hasPaidInstallments = false;
                                    @endphp
                                    @foreach($student->enrollments as $enrollment)
                                        @foreach($enrollment->financialPlan?->installments ?? [] as $installment)
                                            @if($installment->status === 'paid')
                                                @php $hasPaidInstallments = true; @endphp
                                                <option value="{{ $installment->id }}" 
                                                        data-amount="{{ $installment->amount }}"
                                                        data-course="{{ $enrollment->courseInstance->course->title_ar ?? '' }}"
                                                        data-number="{{ $installment->installment_number }}">
                                                    {{ $enrollment->courseInstance->course->title_ar ?? $enrollment->courseInstance->course->title_en }} - 
                                                    {{ __('قسط') }} #{{ $installment->installment_number }} - 
                                                    {{ number_format($installment->amount, 2) }} ج.م
                                                </option>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </select>
                                @error('installment_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if(!$hasPaidInstallments)
                                    <div class="alert alert-warning mt-2 mb-0">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        {{ __('لا توجد أقساط مسددة لهذا الطالب. يمكنك استخدام الإيصال العام.') }}
                                    </div>
                                @endif
                                <div class="form-text">{{ __('اختر قسطاً مسدداً لإرسال إيصال له') }}</div>
                            </div>
                        </div>

                        {{-- قسم الإيصال العام --}}
                        <div id="generalSection" style="display: none;">
                            <div class="alert alert-info mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>{{ __('الإيصال العام') }}</strong>: {{ __('سيشمل جميع المدفوعات المكتملة للطالب في الكورسات المعين عليها') }}
                            </div>

                            {{-- عرض جميع المدفوعات --}}
                            @if($allPayments->count() > 0)
                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-header bg-light py-2">
                                        <h6 class="mb-0">
                                            <i class="fas fa-list me-2"></i>
                                            {{ __('المدفوعات المسجلة') }}
                                            <span class="badge bg-success ms-2">{{ $allPayments->count() }}</span>
                                        </h6>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover mb-0">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th class="ps-3">{{ __('#') }}</th>
                                                        <th>{{ __('تاريخ الدفع') }}</th>
                                                        <th>{{ __('المبلغ') }}</th>
                                                        <th>{{ __('طريقة الدفع') }}</th>
                                                        <th>{{ __('المحفظة') }}</th>
                                                        <th>{{ __('الحالة') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($allPayments as $index => $payment)
                                                    <tr>
                                                        <td class="ps-3">{{ $index + 1 }}</td>
                                                        <td>
                                                            <small>
                                                                {{ $payment->transferred_at ? \Carbon\Carbon::parse($payment->transferred_at)->format('Y-m-d') : '-' }}
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <span class="fw-bold text-success">
                                                                {{ number_format($payment->amount, 2) }} ج.م
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-{{ $payment->payment_method == 'cash' ? 'success' : 'info' }}">
                                                                {{ __($payment->payment_method) }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <small>{{ $payment->toWallet?->name_ar ?? '-' }}</small>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-success">{{ __('مكتمل') }}</span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot class="bg-light">
                                                    <tr>
                                                        <th colspan="2" class="ps-3">{{ __('الإجمالي') }}</th>
                                                        <th colspan="4" class="text-success">
                                                            <strong>{{ number_format($totalPaid, 2) }} ج.م</strong>
                                                        </th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- ملخص سريع --}}
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="card border-0 bg-success bg-opacity-10">
                                            <div class="card-body text-center">
                                                <div class="text-success mb-1">
                                                    <i class="fas fa-wallet fa-2x"></i>
                                                </div>
                                                <div class="text-muted small">{{ __('عدد المدفوعات') }}</div>
                                                <div class="fw-bold text-success">{{ $totalPaidCount }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card border-0 bg-primary bg-opacity-10">
                                            <div class="card-body text-center">
                                                <div class="text-primary mb-1">
                                                    <i class="fas fa-money-bill-wave fa-2x"></i>
                                                </div>
                                                <div class="text-muted small">{{ __('إجمالي المدفوع') }}</div>
                                                <div class="fw-bold text-primary">{{ number_format($totalPaid, 2) }} ج.م</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card border-0 bg-info bg-opacity-10">
                                            <div class="card-body text-center">
                                                <div class="text-info mb-1">
                                                    <i class="fas fa-calendar-check fa-2x"></i>
                                                </div>
                                                <div class="text-muted small">{{ __('آخر دفع') }}</div>
                                                <div class="fw-bold text-info">
                                                    {{ $allPayments->first()?->transferred_at ? \Carbon\Carbon::parse($allPayments->first()->transferred_at)->format('Y-m-d') : '-' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name="amount" value="{{ $totalPaid }}">
                                <input type="hidden" name="payment_method" value="multiple">

                            @else
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    {{ __('لا توجد مدفوعات مكتملة لهذا الطالب. لا يمكن إنشاء إيصال عام.') }}
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('ملاحظات إضافية') }}</label>
                            <textarea name="admin_notes" class="form-control @error('admin_notes') is-invalid @enderror" rows="2" 
                                      placeholder="{{ __('أضف أي ملاحظات تظهر في الإيصال...') }}">{{ old('admin_notes') }}</textarea>
                            @error('admin_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- بطاقة معاينة الإيصال --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-eye me-2"></i>
                            {{ __('معاينة الإيصال') }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-light mb-3">
                            <p class="mb-2"><strong>{{ __('سيتم إرسال إيصال يحتوي على:') }}</strong></p>
                            <ul class="mb-0 small">
                                <li>🧾 {{ __('رقم إيصال فريد تلقائي') }}</li>
                                <li>💰 {{ __('المبلغ المدفوع') }}</li>
                                <li>📅 {{ __('تاريخ الدفع') }}</li>
                                <li>📚 {{ __('اسم الكورس') }} ({{ __('إن وجد') }})</li>
                                <li>👤 {{ __('اسم الطالب وبياناته') }}</li>
                                <li>🏢 {{ __('معلومات الشركة للتواصل') }}</li>
                            </ul>
                        </div>
                        
                        {{-- معاينة حية --}}
                        <div class="border rounded p-3 bg-light" id="receiptPreview">
                            <div class="text-center mb-3">
                                <h5 class="text-primary mb-1">{{ config('app.name', 'إنسكيبا') }}</h5>
                                <small class="text-muted">{{ __('إيصال دفع إلكتروني') }}</small>
                            </div>
                            <div class="row g-2 small">
                                <div class="col-6">
                                    <strong>{{ __('النوع:') }}</strong>
                                    <span id="previewType">---</span>
                                </div>
                                <div class="col-6">
                                    <strong>{{ __('الطالب:') }}</strong>
                                    <span id="previewStudent">{{ $student->lead->full_name }}</span>
                                </div>
                                <div class="col-6">
                                    <strong>{{ __('البريد:') }}</strong>
                                    <span id="previewEmail">{{ $student->lead->email ?? '-' }}</span>
                                </div>
                                <div class="col-6">
                                    <strong>{{ __('المبلغ:') }}</strong>
                                    <span id="previewAmount" class="text-success">---</span>
                                </div>
                                <div class="col-6">
                                    <strong>{{ __('الكورس:') }}</strong>
                                    <span id="previewCourse">---</span>
                                </div>
                                <div class="col-6">
                                    <strong>{{ __('رقم القسط/المدفوعات:') }}</strong>
                                    <span id="previewInstallment">---</span>
                                </div>
                                <div class="col-6">
                                    <strong>{{ __('طريقة الدفع:') }}</strong>
                                    <span id="previewMethod">---</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- بطاقة التأكيد --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="alert alert-info mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>{{ __('معلومات الإرسال:') }}</strong>
                            <ul class="mb-0 mt-2 small">
                                <li>{{ __('البريد المستلم:') }} <strong>{{ $student->lead->email ?? __('لا يوجد') }}</strong></li>
                                <li>{{ __('القالب:') }} <strong>{{ __('إيصال دفع احترافي') }}</strong></li>
                                <li>{{ __('اللغة:') }} <strong>{{ __('العربية') }}</strong></li>
                            </ul>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                @if(empty($student->lead->email))
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        {{ __('تنبيه: الطالب ليس لديه بريد إلكتروني') }}
                                    </span>
                                @else
                                    <small class="text-muted">
                                        <i class="fas fa-check-circle me-1 text-success"></i>
                                        {{ __('جاهز للإرسال إلى:') }} 
                                        <strong>{{ $student->lead->email }}</strong>
                                    </small>
                                @endif
                            </div>
                            <div class="btn-group" role="group">
                                <a href="{{ route('customer-services.payment-receipts.students-list') }}" 
                                   class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>
                                    {{ __('إلغاء') }}
                                </a>
                                <button type="submit" class="btn btn-primary" 
                                        {{ empty($student->lead->email) ? 'disabled' : '' }}>
                                    <i class="fas fa-paper-plane me-1"></i>
                                    {{ __('إرسال الإيصال') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ==================== تبديل نوع الإيصال ====================
    const typeRadios = document.querySelectorAll('input[name="receipt_type"]');
    const installmentSection = document.getElementById('installmentSection');
    const generalSection = document.getElementById('generalSection');
    const installmentSelect = document.getElementById('installmentSelect');
    
    function toggleReceiptType() {
        const selected = document.querySelector('input[name="receipt_type"]:checked')?.value;
        
        if (selected === 'installment') {
            installmentSection.style.display = 'block';
            generalSection.style.display = 'none';
            if (installmentSelect) installmentSelect.required = true;
        } else {
            installmentSection.style.display = 'none';
            generalSection.style.display = 'block';
            if (installmentSelect) installmentSelect.required = false;
        }
        updatePreview();
    }
    
    typeRadios.forEach(radio => {
        radio.addEventListener('change', toggleReceiptType);
    });
    toggleReceiptType();
    
    // ==================== تحديث المعاينة عند اختيار القسط ====================
    if (installmentSelect) {
        installmentSelect.addEventListener('change', updatePreview);
    }
    
    // ==================== دالة تحديث المعاينة ====================
    function updatePreview() {
        const type = document.querySelector('input[name="receipt_type"]:checked')?.value;
        const previewAmount = document.getElementById('previewAmount');
        const previewCourse = document.getElementById('previewCourse');
        const previewInstallment = document.getElementById('previewInstallment');
        const previewMethod = document.getElementById('previewMethod');
        const previewType = document.getElementById('previewType');
        
        if (type === 'installment' && installmentSelect) {
            const option = installmentSelect.options[installmentSelect.selectedIndex];
            if (option.value) {
                previewAmount.textContent = option.dataset.amount + ' ج.م';
                previewCourse.textContent = option.dataset.course || '---';
                previewInstallment.textContent = '#' + (option.dataset.number || '---');
                previewMethod.textContent = '---';
                previewType.textContent = 'إيصال قسط';
            } else {
                previewAmount.textContent = '---';
                previewCourse.textContent = '---';
                previewInstallment.textContent = '---';
                previewMethod.textContent = '---';
                previewType.textContent = '---';
            }
        } else if (type === 'general') {
            // الإيصال العام - عرض الإجمالي
            const totalAmount = '{{ number_format($totalPaid, 2) }}';
            const paymentsCount = '{{ $totalPaidCount }}';
            previewAmount.textContent = totalAmount + ' ج.م';
            previewCourse.textContent = '---';
            previewInstallment.textContent = paymentsCount + ' دفعة';
            previewMethod.textContent = 'متعدد';
            previewType.textContent = 'إيصال عام';
        }
    }
    
    // ==================== تأكيد قبل الإرسال ====================
    const form = document.getElementById('receiptForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const email = '{{ $student->lead->email ?? "" }}';
            const type = document.querySelector('input[name="receipt_type"]:checked')?.value;
            
            if (!email) {
                e.preventDefault();
                alert('{{ __('يرجى إضافة بريد إلكتروني للطالب قبل إرسال الإيصال.') }}');
                return false;
            }
            
            if (type === 'installment' && (!installmentSelect?.value)) {
                e.preventDefault();
                alert('{{ __('يرجى اختيار قسط مسدد لإرسال الإيصال.') }}');
                return false;
            }
            
            if (type === 'general' && {{ $totalPaidCount }} <= 0) {
                e.preventDefault();
                alert('{{ __('لا توجد مدفوعات مكتملة لإرسال إيصال عام.') }}');
                return false;
            }
            
            if (!confirm('{{ __('هل أنت متأكد من إرسال إيصال الدفع لهذا الطالب؟') }}')) {
                e.preventDefault();
                return false;
            }
        });
    }
    
    // ==================== تفعيل Tooltips ====================
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
});
</script>
@endsection

@section('styles')
<style>
.avatar {
    width: 48px;
    height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}
.avatar-xl {
    width: 80px;
    height: 80px;
    font-size: 32px;
}
.card {
    border-radius: 12px;
}
.btn-check:checked + .btn {
    background-color: #667eea;
    color: #fff;
    border-color: #667eea;
}
#receiptPreview {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}
.list-group-item {
    transition: all 0.2s ease;
}
.list-group-item:hover {
    background-color: #f8f9fa;
}
</style>
@endsection