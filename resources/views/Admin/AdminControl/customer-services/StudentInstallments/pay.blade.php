{{-- 
    File: resources/views/Admin/AdminControl/Accounting/StudentInstallments/pay.blade.php
    Purpose: صفحة تسديد قسط طالب معين
--}}

@extends('layouts.Dashboard')

@section('title', __('تسديد قسط طالب'))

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

    @if($errors->any())
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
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

    {{-- ✅ بطاقة معلومات القسط --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>
                        {{ __('تفاصيل القسط المستحق') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        {{-- معلومات الطالب --}}
                        <div class="col-md-4">
                            <h6 class="text-muted mb-3">{{ __('بيانات الطالب') }}</h6>
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar avatar-xl me-3 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                                    {{ substr($installment->financialPlan->enrollment->student->lead->full_name ?? 'N/A', 0, 2) }}
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $installment->financialPlan->enrollment->student->lead->full_name ?? __('غير متاح') }}</h6>
                                    <small class="text-muted">{{ $installment->financialPlan->enrollment->student->lead->phone ?? '' }}</small>
                                </div>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-envelope text-muted me-2"></i>
                                <span>{{ $installment->financialPlan->enrollment->student->lead->email ?? __('غير متاح') }}</span>
                            </div>
                        </div>

                        {{-- معلومات الكورس --}}
                        <div class="col-md-4">
                            <h6 class="text-muted mb-3">{{ __('بيانات الكورس') }}</h6>
                            <div class="mb-2">
                                <i class="fas fa-graduation-cap text-muted me-2"></i>
                                <span>{{ $installment->financialPlan->enrollment->courseInstance->course->title_ar ?? $installment->financialPlan->enrollment->courseInstance->course->title_en ?? __('غير متاح') }}</span>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-file-invoice text-muted me-2"></i>
                                <span>{{ __('سياسة الدفع:') }} <strong>{{ $installment->financialPlan->policy->name_ar ?? $installment->financialPlan->policy->name_en ?? __('غير متاح') }}</strong></span>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-calculator text-muted me-2"></i>
                                <span>{{ __('إجمالي الخطة:') }} <strong>{{ number_format($installment->financialPlan->total_amount_after_discount, 2) }} {{ __('جنيه') }}</strong></span>
                            </div>
                        </div>

                        {{-- معلومات القسط --}}
                        <div class="col-md-4">
                            <h6 class="text-muted mb-3">{{ __('بيانات القسط') }}</h6>
                            <div class="mb-2">
                                <i class="fas fa-hashtag text-muted me-2"></i>
                                <span>{{ __('رقم القسط:') }} 
                                    @if($installment->installment_number)
                                        <strong>#{{ $installment->installment_number }} {{ __('من') }} {{ $installment->total_installments }}</strong>
                                    @else
                                        <strong>-</strong>
                                    @endif
                                </span>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-money-bill-wave text-muted me-2"></i>
                                <span>{{ __('قيمة القسط:') }} <strong class="text-primary">{{ number_format($installment->amount, 2) }} {{ __('جنيه') }}</strong></span>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-calendar-alt text-muted me-2"></i>
                                <span>{{ __('تاريخ الاستحقاق:') }} 
                                    <strong class="{{ $installment->due_date < now()->toDateString() && $installment->status == 'pending' ? 'text-danger' : 'text-success' }}">
                                        {{ \Carbon\Carbon::parse($installment->due_date)->format('Y-m-d') }}
                                    </strong>
                                </span>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-info-circle text-muted me-2"></i>
                                <span>{{ __('الحالة:') }} 
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'paid' => 'success',
                                            'overdue' => 'danger',
                                            'waived' => 'info',
                                            'cancelled' => 'secondary'
                                        ];
                                        $statusLabels = [
                                            'pending' => __('معلق'),
                                            'paid' => __('مسدد'),
                                            'overdue' => __('متأخر'),
                                            'waived' => __('معفى'),
                                            'cancelled' => __('ملغي')
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$installment->status] ?? 'secondary' }}">
                                        {{ $statusLabels[$installment->status] ?? $installment->status }}
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- تنبيه إذا كان القسط مسدد --}}
                    @if($installment->status === 'paid')
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            {{ __('هذا القسط تم سداده بالفعل في') }} 
                            <strong>{{ $installment->paid_at ? \Carbon\Carbon::parse($installment->paid_at)->format('Y-m-d H:i') : '-' }}</strong>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ نموذج التسديد --}}
    @if($installment->status !== 'paid')
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-credit-card me-2"></i>
                            {{ __('تسجيل عملية السداد') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('customer-services.student-installments.process', $installment->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row">
                                {{-- طريقة الدفع --}}
                                <div class="col-md-6 mb-3">
                                    <label for="payment_method" class="form-label">
                                        <i class="fas fa-wallet me-1"></i>
                                        {{ __('طريقة الدفع') }} <span class="text-danger">*</span>
                                    </label>
                                    <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                        <option value="">{{ __('اختر طريقة الدفع') }}</option>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>{{ __('نقدي (Cash)') }}</option>
                                        <option value="vodafone_cash" {{ old('payment_method') == 'vodafone_cash' ? 'selected' : '' }}>{{ __('فودافون كاش') }}</option>
                                        <option value="instapay" {{ old('payment_method') == 'instapay' ? 'selected' : '' }}>{{ __('إنستا باي') }}</option>
                                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>{{ __('تحويل بنكي') }}</option>
                                        <option value="visa" {{ old('payment_method') == 'visa' ? 'selected' : '' }}>{{ __('فيزا') }}</option>
                                        <option value="mastercard" {{ old('payment_method') == 'mastercard' ? 'selected' : '' }}>{{ __('ماستركارد') }}</option>
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- المحفظة المستلمة --}}
                                <div class="col-md-6 mb-3">
                                    <label for="to_wallet_id" class="form-label">
                                        <i class="fas fa-university me-1"></i>
                                        {{ __('المحفظة المستلمة') }} <span class="text-danger">*</span>
                                    </label>
                                    <select name="to_wallet_id" id="to_wallet_id" class="form-select @error('to_wallet_id') is-invalid @enderror" required>
                                        <option value="">{{ __('اختر المحفظة') }}</option>
                                        @foreach($wallets as $wallet)
                                            <option value="{{ $wallet->id }}" 
                                                {{ old('to_wallet_id') == $wallet->id ? 'selected' : ($wallet->is_default ? 'selected' : '') }}
                                                data-balance="{{ $wallet->current_balance }}">
                                                {{ $wallet->name_ar }} 
                                                @if($wallet->is_default) - {{ __('افتراضي') }} @endif
                                                ({{ __('الرصيد:') }} {{ number_format($wallet->current_balance, 2) }} {{ $wallet->currency }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('to_wallet_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- مبلغ الدفع --}}
                                <div class="col-md-6 mb-3">
                                    <label for="paid_amount" class="form-label">
                                        <i class="fas fa-money-bill me-1"></i>
                                        {{ __('مبلغ الدفع') }} <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="number" 
                                               name="paid_amount" 
                                               id="paid_amount" 
                                               class="form-control @error('paid_amount') is-invalid @enderror" 
                                               value="{{ old('paid_amount', $installment->amount) }}" 
                                               step="0.01" 
                                               min="0"
                                               readonly
                                               required>
                                        <span class="input-group-text">{{ __('جنيه') }}</span>
                                    </div>
                                    <small class="text-muted">{{ __('مبلغ القسط المستحق - لا يمكن تعديله') }}</small>
                                    @error('paid_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- رقم المعاملة --}}
                                <div class="col-md-6 mb-3">
                                    <label for="transaction_reference" class="form-label">
                                        <i class="fas fa-barcode me-1"></i>
                                        {{ __('رقم المعاملة / التحويل') }}
                                    </label>
                                    <input type="text" 
                                           name="transaction_reference" 
                                           id="transaction_reference" 
                                           class="form-control @error('transaction_reference') is-invalid @enderror" 
                                           value="{{ old('transaction_reference') }}" 
                                           placeholder="{{ __('أدخل رقم المعاملة إن وجد') }}">
                                    @error('transaction_reference')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- صورة الإيصال --}}
                                <div class="col-md-6 mb-3">
                                    <label for="receipt_image" class="form-label">
                                        <i class="fas fa-image me-1"></i>
                                        {{ __('صورة إيصال الدفع') }}
                                    </label>
                                    <input type="file" 
                                           name="receipt_image" 
                                           id="receipt_image" 
                                           class="form-control @error('receipt_image') is-invalid @enderror" 
                                           accept="image/*,.pdf">
                                    <small class="text-muted">{{ __('PNG, JPG, JPEG, PDF - الحد الأقصى 10MB') }}</small>
                                    @error('receipt_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- ملاحظات الدفع --}}
                                <div class="col-md-6 mb-3">
                                    <label for="payment_notes" class="form-label">
                                        <i class="fas fa-sticky-note me-1"></i>
                                        {{ __('ملاحظات') }}
                                    </label>
                                    <textarea name="payment_notes" 
                                              id="payment_notes" 
                                              rows="3" 
                                              class="form-control @error('payment_notes') is-invalid @enderror" 
                                              placeholder="{{ __('أية ملاحظات إضافية...') }}">{{ old('payment_notes') }}</textarea>
                                    @error('payment_notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- ملخص العملية --}}
                            <div class="card bg-light mt-4">
                                <div class="card-body">
                                    <h6 class="mb-3"><i class="fas fa-clipboard-check me-2"></i>{{ __('ملخص عملية السداد') }}</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <strong>{{ __('الطالب:') }}</strong>
                                            <p class="mb-0">{{ $installment->financialPlan->enrollment->student->lead->full_name ?? 'N/A' }}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <strong>{{ __('القسط:') }}</strong>
                                            <p class="mb-0">#{{ $installment->installment_number ?? '?' }} - {{ number_format($installment->amount, 2) }} {{ __('جنيه') }}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <strong>{{ __('المحفظة المستلمة:') }}</strong>
                                            <p class="mb-0" id="selected_wallet_name">-</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- أزرار التحكم --}}
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('customer-services.student-installments.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    {{ __('عودة للقائمة') }}
                                </a>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check-circle me-2"></i>
                                    {{ __('تأكيد وتسجيل السداد') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ✅ سجل المدفوعات السابقة للقسط --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        {{ __('سجل المدفوعات المرتبطة') }}
                    </h5>
                </div>
                <div class="card-body">
                    @if($installment->transferredFund)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('رقم التحويل') }}</th>
                                        <th>{{ __('المبلغ') }}</th>
                                        <th>{{ __('طريقة الدفع') }}</th>
                                        <th>{{ __('المحفظة') }}</th>
                                        <th>{{ __('تاريخ التحويل') }}</th>
                                        <th>{{ __('الحالة') }}</th>
                                        <th>{{ __('الإيصال') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><small>{{ Str::limit($installment->transferredFund->id, 8) }}</small></td>
                                        <td><strong>{{ number_format($installment->transferredFund->amount, 2) }} {{ __('جنيه') }}</strong></td>
                                        <td>{{ __($installment->transferredFund->payment_method) }}</td>
                                        <td>{{ $installment->transferredFund->toWallet?->name_ar ?? 'N/A' }}</td>
                                        <td>{{ $installment->transferredFund->transferred_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $installment->transferredFund->status == 'completed' ? 'success' : 'warning' }}">
                                                {{ __($installment->transferredFund->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($installment->transferredFund->receipt_image_path)
                                                <a href="{{ asset('storage/' . $installment->transferredFund->receipt_image_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @else
                                                <span class="text-muted">{{ __('غير متاح') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>{{ __('لا توجد مدفوعات مسجلة لهذا القسط بعد') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    // ✅ تحديث اسم المحفظة المختارة في الملخص
    document.getElementById('to_wallet_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const walletName = selectedOption.text.split('(')[0].trim();
        document.getElementById('selected_wallet_name').textContent = walletName;
    });

    // ✅ تأكيد قبل الإرسال
    document.querySelector('form').addEventListener('submit', function(e) {
        const confirmMsg = '{{ __('هل أنت متأكد من تسجيل هذه العملية؟ لا يمكن التراجع عنها.') }}';
        if (!confirm(confirmMsg)) {
            e.preventDefault();
        }
    });

    // ✅ معاينة صورة الإيصال قبل الرفع
    document.getElementById('receipt_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const fileSize = file.size / 1024 / 1024; // MB
            if (fileSize > 10) {
                alert('{{ __('حجم الملف يجب ألا يتجاوز 10MB') }}');
                this.value = '';
            }
        }
    });
</script>
@endsection