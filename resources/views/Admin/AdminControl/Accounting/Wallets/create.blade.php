@extends('layouts.Dashboard')

@section('title', 'إضافة محفظة / بنك جديد')

@section('styles')
<style>
    .form-section {
        background: #f8f9fc;
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e3e6f0;
        display: none; /* ✅ مخفي افتراضياً */
    }
    .form-section.active {
        display: block; /* ✅ يظهر عند تفعيل النوع */
        animation: fadeIn 0.3s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .form-section-title {
        font-size: 1rem;
        font-weight: 600;
        color: #4e73df;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .form-section-title i {
        font-size: 1.2rem;
    }
    
    /* ✅ بطاقات اختيار النوع */
    .type-selection-section {
        background: linear-gradient(135deg, #f8f9fc 0%, #e9ecef 100%);
        border-radius: 0.75rem;
        padding: 2rem;
        margin-bottom: 1.5rem;
        border: 2px dashed #4e73df;
    }
    .type-card {
        border: 2px solid #e3e6f0;
        border-radius: 0.75rem;
        padding: 1.5rem 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        position: relative;
        height: 100%;
        background: white;
    }
    .type-card:hover {
        border-color: #4e73df;
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(78, 115, 223, 0.2);
    }
    .type-card.selected {
        border-color: #4e73df;
        background: linear-gradient(135deg, #e8f9f3 0%, #f8f9fc 100%);
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.3);
        transform: translateY(-5px);
    }
    .type-card.selected::after {
        content: '✓';
        position: absolute;
        top: 10px;
        right: 10px;
        background: #4e73df;
        color: white;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: bold;
        animation: checkPop 0.3s ease;
    }
    @keyframes checkPop {
        0% { transform: scale(0); }
        50% { transform: scale(1.3); }
        100% { transform: scale(1); }
    }
    .type-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1rem;
        transition: all 0.3s ease;
    }
    .type-card:hover .type-icon {
        transform: scale(1.1);
    }
    .type-icon.bank { background: rgba(78, 115, 223, 0.15); color: #4e73df; }
    .type-icon.wallet { background: rgba(28, 200, 138, 0.15); color: #1cc88a; }
    .type-icon.cash { background: rgba(246, 194, 62, 0.15); color: #f6c23e; }
    .type-icon.credit_card { background: rgba(231, 74, 59, 0.15); color: #e74a3b; }
    .type-card h6 {
        margin: 0 0 0.5rem 0;
        font-size: 1rem;
        font-weight: 700;
        color: #2e3444;
    }
    .type-card small {
        font-size: 0.8rem;
        color: #6c757d;
        display: block;
        line-height: 1.4;
    }
    
    .info-box {
        background: linear-gradient(135deg, #4e73df, #224abe);
        color: white;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    .info-box i {
        font-size: 1.5rem;
        margin-right: 0.5rem;
    }
    .form-footer {
        background: #f8f9fc;
        padding: 1rem;
        border-radius: 0 0 0.5rem 0.5rem;
        margin: 0 -1.5rem -1.5rem;
    }
    
    /* ✅ شريط التقدم */
    .progress-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2rem;
        position: relative;
    }
    .progress-steps::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 3px;
        background: #e3e6f0;
        z-index: 0;
    }
    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 1;
        flex: 1;
    }
    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e3e6f0;
        color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
    }
    .step.active .step-number {
        background: #4e73df;
        color: white;
        transform: scale(1.1);
    }
    .step.completed .step-number {
        background: #1cc88a;
        color: white;
    }
    .step-label {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 500;
    }
    .step.active .step-label {
        color: #4e73df;
        font-weight: 600;
    }
    
    .required-badge {
        background: #ffebee;
        color: #c62828;
        font-size: 0.7rem;
        padding: 0.2rem 0.5rem;
        border-radius: 0.25rem;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
    
    <!-- رأس الصفحة -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus-circle me-2 text-primary"></i>
                إضافة محفظة / بنك جديد
            </h1>
            <p class="text-muted small mb-0 mt-1">
                قم بإضافة حساب بنكي، محفظة إلكترونية، أو خزنة كاش جديدة للنظام
            </p>
        </div>
        <div>
            <a href="{{ route('accounting.wallets.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i> عودة للقائمة
            </a>
        </div>
    </div>

    <!-- رسائل التنبيه -->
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
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>يرجى تصحيح الأخطاء التالية:</strong>
            <ul class="mb-0 mt-2 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- معلومات هامة -->
    <div class="info-box">
        <div class="d-flex align-items-start">
            <i class="fas fa-info-circle mt-1"></i>
            <div>
                <h6 class="mb-1">معلومات هامة قبل الإضافة</h6>
                <ul class="small mb-0 opacity-75" style="line-height: 1.6;">
                    <li>اختر نوع المحفظة أولاً، ثم ستظهر الحقول الخاصة بهذا النوع</li>
                    <li>المحفظة الافتراضية ستظهر أولاً في القوائم المنسدلة عند إنشاء التحويلات</li>
                    <li>يمكن تعديل أو إلغاء تفعيل المحفظة لاحقاً من صفحة التفاصيل</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- شريط التقدم -->
    <div class="progress-steps">
        <div class="step active" id="step1">
            <div class="step-number">1</div>
            <div class="step-label">اختيار النوع</div>
        </div>
        <div class="step" id="step2">
            <div class="step-number">2</div>
            <div class="step-label">تفاصيل الحساب</div>
        </div>
        <div class="step" id="step3">
            <div class="step-number">3</div>
            <div class="step-label">الإعدادات المالية</div>
        </div>
    </div>

    <!-- نموذج إضافة محفظة -->
    <form action="{{ route('accounting.wallets.store') }}" method="POST" id="walletForm">
        @csrf
        
        <div class="card shadow-sm">
            <div class="card-body">
                
                <!-- ✅ الخطوة 1: اختيار نوع المحفظة -->
                <div class="type-selection-section">
                    <h5 class="text-center mb-4">
                        <i class="fas fa-wallet me-2 text-primary"></i>
                        اختر نوع المحفظة <span class="required-badge">مطلوب</span>
                    </h5>
                    <div class="row g-4">
                        <div class="col-md-3">
                            <input type="radio" 
                                   name="type" 
                                   id="type_bank" 
                                   value="bank" 
                                   class="d-none type-radio"
                                   {{ old('type') === 'bank' || !old('type') ? 'checked' : '' }}
                                   required>
                            <label for="type_bank" class="type-card {{ old('type') === 'bank' || !old('type') ? 'selected' : '' }}">
                                <div class="type-icon bank">
                                    <i class="fas fa-university"></i>
                                </div>
                                <h6>حساب بنكي</h6>
                                <small>بنك تقليدي<br>IBAN / رقم حساب</small>
                            </label>
                        </div>
                        
                        <div class="col-md-3">
                            <input type="radio" 
                                   name="type" 
                                   id="type_wallet" 
                                   value="wallet" 
                                   class="d-none type-radio"
                                   {{ old('type') === 'wallet' ? 'checked' : '' }}>
                            <label for="type_wallet" class="type-card {{ old('type') === 'wallet' ? 'selected' : '' }}">
                                <div class="type-icon wallet">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <h6>محفظة إلكترونية</h6>
                                <small>فودافون كاش<br>إنستا باي</small>
                            </label>
                        </div>
                        
                        <div class="col-md-3">
                            <input type="radio" 
                                   name="type" 
                                   id="type_cash" 
                                   value="cash" 
                                   class="d-none type-radio"
                                   {{ old('type') === 'cash' ? 'checked' : '' }}>
                            <label for="type_cash" class="type-card {{ old('type') === 'cash' ? 'selected' : '' }}">
                                <div class="type-icon cash">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <h6>خزنة كاش</h6>
                                <small>نقدية في المكتب<br>صندوق النقد</small>
                            </label>
                        </div>
                        
                        <div class="col-md-3">
                            <input type="radio" 
                                   name="type" 
                                   id="type_credit_card" 
                                   value="credit_card" 
                                   class="d-none type-radio"
                                   {{ old('type') === 'credit_card' ? 'checked' : '' }}>
                            <label for="type_credit_card" class="type-card {{ old('type') === 'credit_card' ? 'selected' : '' }}">
                                <div class="type-icon credit_card">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <h6>بطاقة ائتمان</h6>
                                <small>فيزا<br>ماستركارد</small>
                            </label>
                        </div>
                    </div>
                    @error('type')
                        <div class="text-danger small mt-3 text-center">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- ✅ الخطوة 2: المعلومات الأساسية وتفاصيل الحساب -->
                <div id="section-details" class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-file-alt"></i>
                        المعلومات الأساسية وتفاصيل الحساب
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name_ar" class="form-label">
                                الاسم بالعربية <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="name_ar" 
                                   id="name_ar" 
                                   class="form-control @error('name_ar') is-invalid @enderror" 
                                   value="{{ old('name_ar') }}"
                                   placeholder="مثال: بنك القاهرة - فرع المعادي">
                            @error('name_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="name_en" class="form-label">
                                الاسم بالإنجليزية
                            </label>
                            <input type="text" 
                                   name="name_en" 
                                   id="name_en" 
                                   class="form-control @error('name_en') is-invalid @enderror" 
                                   value="{{ old('name_en') }}"
                                   placeholder="Example: Bank of Cairo - Maadi Branch">
                            @error('name_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="account_holder_name" class="form-label">
                                اسم صاحب الحساب
                            </label>
                            <input type="text" 
                                   name="account_holder_name" 
                                   id="account_holder_name" 
                                   class="form-control @error('account_holder_name') is-invalid @enderror" 
                                   value="{{ old('account_holder_name') }}"
                                   placeholder="اسم الشركة أو المؤسسة">
                            @error('account_holder_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="branch_name" class="form-label">
                                اسم الفرع / الموقع
                            </label>
                            <input type="text" 
                                   name="branch_name" 
                                   id="branch_name" 
                                   class="form-control @error('branch_name') is-invalid @enderror" 
                                   value="{{ old('branch_name') }}"
                                   placeholder="مثال: فرع المعادي، المكتب الرئيسي">
                            @error('branch_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- حقول ديناميكية حسب النوع -->
                        <div class="col-md-4 dynamic-field bank-field credit_card-field" style="display: none;">
                            <label for="account_number" class="form-label">
                                رقم الحساب
                            </label>
                            <input type="text" 
                                   name="account_number" 
                                   id="account_number" 
                                   class="form-control @error('account_number') is-invalid @enderror" 
                                   value="{{ old('account_number') }}"
                                   placeholder="123456789">
                            @error('account_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 dynamic-field bank-field" style="display: none;">
                            <label for="iban" class="form-label">
                                رقم الآيبان (IBAN)
                            </label>
                            <input type="text" 
                                   name="iban" 
                                   id="iban" 
                                   class="form-control @error('iban') is-invalid @enderror" 
                                   value="{{ old('iban') }}"
                                   placeholder="EG0123456789012345678901">
                            @error('iban')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 dynamic-field wallet-field" style="display: none;">
                            <label for="wallet_number" class="form-label">
                                رقم المحفظة
                            </label>
                            <input type="text" 
                                   name="wallet_number" 
                                   id="wallet_number" 
                                   class="form-control @error('wallet_number') is-invalid @enderror" 
                                   value="{{ old('wallet_number') }}"
                                   placeholder="01012345678">
                            @error('wallet_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="currency" class="form-label">
                                العملة <span class="text-danger">*</span>
                            </label>
                            <select name="currency" 
                                    id="currency" 
                                    class="form-select @error('currency') is-invalid @enderror"
                                    required>
                                <option value="">اختر العملة</option>
                                @foreach($currencies as $curr)
                                    <option value="{{ $curr }}" {{ old('currency') === $curr ? 'selected' : '' }}>
                                        {{ $curr }}
                                        @if($curr === 'EGP') (جنيه مصري)
                                        @elseif($curr === 'USD') (دولار أمريكي)
                                        @elseif($curr === 'EUR') (يورو)
                                        @elseif($curr === 'SAR') (ريال سعودي)
                                        @elseif($curr === 'AED') (درهم إماراتي)
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('currency')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="notes" class="form-label">
                                ملاحظات عامة
                            </label>
                            <textarea name="notes" 
                                      id="notes" 
                                      class="form-control @error('notes') is-invalid @enderror" 
                                      rows="2"
                                      placeholder="أي ملاحظات إضافية...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- ✅ الخطوة 3: الإعدادات المالية -->
                <div id="section-settings" class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-cog"></i>
                        الإعدادات المالية
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="current_balance" class="form-label">
                                الرصيد الافتتاحي
                            </label>
                            <div class="input-group">
                                <input type="number" 
                                       name="current_balance" 
                                       id="current_balance" 
                                       class="form-control @error('current_balance') is-invalid @enderror" 
                                       value="{{ old('current_balance', 0) }}"
                                       step="0.01"
                                       min="0"
                                       placeholder="0.00">
                                <span class="input-group-text bg-light">ج.م</span>
                            </div>
                            @error('current_balance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">الرصيد الحالي في هذه المحفظة عند الإنشاء</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label d-block">
                                الإعدادات الإضافية
                            </label>
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="is_default" 
                                       id="is_default" 
                                       value="1"
                                       {{ old('is_default') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_default">
                                    <strong>تعيين كمحفظة افتراضية</strong>
                                </label>
                            </div>
                            <small class="text-muted d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                المحفظة الافتراضية ستظهر أولاً في القوائم المنسدلة
                            </small>
                            @error('is_default')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

            </div>
            
            <!-- زر الإرسال -->
            <div class="form-footer d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    جميع الحقول المطلوبة محددة بـ <span class="text-danger">*</span>
                </small>
                <div class="d-flex gap-2">
                    <a href="{{ route('accounting.wallets.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> إلغاء
                    </a>
                    <button type="submit" class="btn btn-primary px-4" id="submitBtn" disabled>
                        <i class="fas fa-save me-1"></i> حفظ المحفظة
                    </button>
                </div>
            </div>
        </div>
    </form>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeRadios = document.querySelectorAll('.type-radio');
    const typeCards = document.querySelectorAll('.type-card');
    const sectionDetails = document.getElementById('section-details');
    const sectionSettings = document.getElementById('section-settings');
    const submitBtn = document.getElementById('submitBtn');
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    
    // ✅ دالة تحديث العرض بناءً على النوع المختار
    function updateFormByType(selectedType) {
        // إخفاء جميع الأقسام أولاً
        sectionDetails.classList.remove('active');
        sectionSettings.classList.remove('active');
        
        // إخفاء جميع الحقول الديناميكية
        document.querySelectorAll('.dynamic-field').forEach(field => {
            field.style.display = 'none';
        });
        
        // إزالة التحديد من جميع البطاقات
        typeCards.forEach(c => c.classList.remove('selected'));
        
        // تحديث شريط التقدم
        step1.classList.remove('active');
        step2.classList.remove('active');
        step3.classList.remove('active');
        
        // إظهار الأقسام تدريجياً
        setTimeout(() => {
            sectionDetails.classList.add('active');
            step2.classList.add('active');
        }, 100);
        
        setTimeout(() => {
            sectionSettings.classList.add('active');
            step3.classList.add('active');
        }, 200);
        
        // إظهار الحقول المناسبة للنوع المحدد
        if (selectedType === 'bank') {
            document.querySelectorAll('.bank-field').forEach(field => {
                field.style.display = 'block';
            });
            // تفعيل خطوة النوع
            step1.classList.add('completed');
        } else if (selectedType === 'wallet') {
            document.querySelectorAll('.wallet-field').forEach(field => {
                field.style.display = 'block';
            });
            step1.classList.add('completed');
        } else if (selectedType === 'cash') {
            // الخزنة لا تحتاج أرقام حسابات
            step1.classList.add('completed');
        } else if (selectedType === 'credit_card') {
            document.querySelectorAll('.credit_card-field').forEach(field => {
                field.style.display = 'block';
            });
            step1.classList.add('completed');
        }
        
        // تفعيل زر الإرسال
        submitBtn.disabled = false;
    }
    
    // ✅ تفعيل اختيار نوع المحفظة عند النقر على البطاقة
    typeRadios.forEach(radio => {
        const card = radio.nextElementSibling;
        
        card?.addEventListener('click', function() {
            // إزالة التحديد من جميع البطاقات
            typeCards.forEach(c => c.classList.remove('selected'));
            
            // تحديد البطاقة الحالية
            card.classList.add('selected');
            radio.checked = true;
            
            // تحديث العرض
            updateFormByType(radio.value);
        });
        
        // عند تغيير الراديو مباشرة
        radio.addEventListener('change', function() {
            typeCards.forEach(c => c.classList.remove('selected'));
            const selectedCard = this.nextElementSibling;
            if (selectedCard) {
                selectedCard.classList.add('selected');
            }
            updateFormByType(this.value);
        });
    });
    
    // ✅ إذا كان هناك نوع محدد مسبقاً (من old input)
    const checkedRadio = document.querySelector('.type-radio:checked');
    if (checkedRadio) {
        updateFormByType(checkedRadio.value);
        const selectedCard = checkedRadio.nextElementSibling;
        if (selectedCard) {
            selectedCard.classList.add('selected');
        }
    }
    
    // ✅ تأكيد قبل الإرسال
    const walletForm = document.getElementById('walletForm');
    if (walletForm) {
        walletForm.addEventListener('submit', function(e) {
            const nameAr = document.getElementById('name_ar').value.trim();
            const type = document.querySelector('.type-radio:checked')?.value;
            const currency = document.getElementById('currency').value;
            
            if (!nameAr || !type || !currency) {
                e.preventDefault();
                alert('يرجى ملء جميع الحقول المطلوبة (*) قبل الإرسال');
                return;
            }
            
            const typeName = document.querySelector(`#type_${type}`)?.nextElementSibling?.querySelector('h6')?.textContent;
            
            if (!confirm(`هل أنت متأكد من إضافة ${typeName} جديدة؟\n\nالاسم: ${nameAr}\nالعملة: ${currency}`)) {
                e.preventDefault();
            }
        });
    }

    // ✅ تفعيل التلميحات (Tooltips)
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            placement: 'top',
            trigger: 'hover'
        });
    });

    // ✅ تنسيق رقم الرصيد عند الكتابة
    const balanceInput = document.getElementById('current_balance');
    if (balanceInput) {
        balanceInput.addEventListener('input', function() {
            let value = parseFloat(this.value);
            if (isNaN(value) || value < 0) {
                this.value = '0.00';
            } else {
                this.value = value.toFixed(2);
            }
        });
    }
});
</script>
@endsection