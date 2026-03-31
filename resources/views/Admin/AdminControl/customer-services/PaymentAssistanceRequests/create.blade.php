@extends('layouts.Dashboard')

@section('title', __('تقديم طلب مساعدة مالية'))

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
                <a href="{{ route('customer-services.payment-assistance.index') }}">
                    {{ __('الطلاب') }}
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('customer-services.student-financial-profile.show', $student->id) }}">
                    {{ __('الملف المالي') }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ __('تقديم طلب مساعدة') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-hand-holding-heart text-primary me-2"></i>
                {{ __('تقديم طلب مساعدة مالية') }}
            </h4>
            <p class="text-muted mb-0">{{ $student->lead->full_name ?? __('غير متوفر') }}</p>
        </div>
        <div>
            <a href="{{ route('customer-services.student-financial-profile.show', $student->id) }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-1"></i>
                {{ __('عودة') }}
            </a>
        </div>
    </div>

    <div class="row">
        {{-- ✅ العمود الأيمن: معلومات الطالب والكورس --}}
        <div class="col-lg-4">
            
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
                            <p class="mb-0">{{ $student->lead->email ?? '-' }}</p>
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
                        <div class="col-12">
                            <label class="text-muted small">{{ __('السنة الدراسية') }}</label>
                            <p class="mb-0">{{ $student->lead->academic_year ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- بطاقة الإحصائيات المالية --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>
                        {{ __('الإحصائيات المالية') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="text-muted small">{{ __('إجمالي المدفوع') }}</label>
                            <p class="fw-bold text-success mb-0">
                                {{ number_format($financialData['total_paid'], 2) }} ج.م
                            </p>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small">{{ __('إجمالي المتبقي') }}</label>
                            <p class="fw-bold text-warning mb-0">
                                {{ number_format($financialData['total_pending'], 2) }} ج.م
                            </p>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small">{{ __('الأقساط المتأخرة') }}</label>
                            <p class="fw-bold text-danger mb-0">
                                {{ $financialData['total_overdue'] }}
                            </p>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small">{{ __('عدد الأقساط') }}</label>
                            <p class="fw-bold mb-0">
                                {{ $financialData['installments_count'] }}
                            </p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small">{{ __('نسبة الإنجاز') }}</label>
                            <div class="d-flex align-items-center">
                                <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: {{ $financialData['completion_rate'] }}%">
                                    </div>
                                </div>
                                <span class="small fw-bold">{{ $financialData['completion_rate'] }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- بطاقة الكورسات المعينة --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>
                        {{ __('الكورسات المعينة عليها') }}
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($assignedCourses as $assignment)
                        <div class="d-flex align-items-center mb-3 p-2 rounded bg-light">
                            <div class="flex-shrink-0">
                                <div class="avatar avatar-sm bg-primary bg-gradient rounded-circle">
                                    <span class="avatar-initial">
                                        <i class="fas fa-book"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-2">
                                <div class="fw-semibold small">
                                    {{ $assignment->courseInstance->course->title_ar ?? $assignment->courseInstance->course->title_en }}
                                </div>
                                <small class="text-muted">
                                    {{ $assignment->courseInstance->start_date ? \Carbon\Carbon::parse($assignment->courseInstance->start_date)->format('Y-m-d') : '-' }}
                                </small>
                            </div>
                            <span class="badge bg-{{ $assignment->courseInstance->status == 'open' ? 'success' : 'secondary' }}">
                                {{ __($assignment->courseInstance->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-muted text-center mb-0">{{ __('لا توجد كورسات معينة') }}</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- ✅ العمود الأيسر: نموذج الطلب --}}
        <div class="col-lg-8">
            <form action="{{ route('customer-services.payment-assistance.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data"
                  id="assistanceForm">
                @csrf
                
                {{-- حقل مخفي لـ student_id --}}
                <input type="hidden" name="student_id" value="{{ $student->id }}">

                {{-- ✅ اختيار الكورس --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-graduation-cap me-2"></i>
                            {{ __('اختيار الكورس') }}
                            <span class="text-danger">*</span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('الكورس') }}</label>
                            <select name="course_instance_id" class="form-select @error('course_instance_id') is-invalid @enderror" required>
                                <option value="">{{ __('-- اختر الكورس --') }}</option>
                                @foreach($assignedCourses as $assignment)
                                    <option value="{{ $assignment->course_instance_id }}" 
                                            {{ old('course_instance_id') == $assignment->course_instance_id ? 'selected' : '' }}>
                                        {{ $assignment->courseInstance->course->title_ar ?? $assignment->courseInstance->course->title_en }}
                                        ({{ $assignment->courseInstance->start_date ? \Carbon\Carbon::parse($assignment->courseInstance->start_date)->format('Y-m-d') : '' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('course_instance_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">{{ __('يمكنك اختيار أي كورس من الكورسات المعين عليها كمشرف') }}</div>
                        </div>
                    </div>
                </div>

                {{-- ✅ نوع المساعدة --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-question-circle me-2"></i>
                            {{ __('نوع المساعدة المطلوبة') }}
                            <span class="text-danger">*</span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('اختر نوع المساعدة') }}</label>
                            <select name="assistance_type" class="form-select @error('assistance_type') is-invalid @enderror" required id="assistanceType">
                                <option value="">{{ __('-- اختر نوع المساعدة --') }}</option>
                                <option value="payment_plan_change" {{ old('assistance_type') == 'payment_plan_change' ? 'selected' : '' }}>
                                    {{ __('تغيير خطة الدفع') }} - {{ __('تعديل سياسة التقسيط الحالية') }}
                                </option>
                                <option value="scholarship_request" {{ old('assistance_type') == 'scholarship_request' ? 'selected' : '' }}>
                                    {{ __('طلب منحة دراسية') }} - {{ __('تقديم طلب للحصول على خصم') }}
                                </option>
                                <option value="payment_deferral" {{ old('assistance_type') == 'payment_deferral' ? 'selected' : '' }}>
                                    {{ __('تأجيل دفع') }} - {{ __('تأجيل موعد استحقاق الأقساط') }}
                                </option>
                                <option value="installment_reduction" {{ old('assistance_type') == 'installment_reduction' ? 'selected' : '' }}>
                                    {{ __('تقليل قيمة القسط') }} - {{ __('خفض قيمة الأقساط الشهرية') }}
                                </option>
                                <option value="full_waiver" {{ old('assistance_type') == 'full_waiver' ? 'selected' : '' }}>
                                    {{ __('إعفاء كامل') }} - {{ __('إعفاء الطالب من المبلغ المتبقي') }}
                                </option>
                            </select>
                            @error('assistance_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- حقول إضافية حسب نوع المساعدة --}}
                        <div id="policyFields" class="d-none">
                            <div class="mb-3">
                                <label class="form-label">{{ __('سياسة الدفع المقترحة') }}</label>
                                <select name="proposed_policy_id" class="form-select @error('proposed_policy_id') is-invalid @enderror">
                                    <option value="">{{ __('-- اختر سياسة الدفع --') }}</option>
                                    @foreach($paymentPolicies as $policy)
                                        <option value="{{ $policy->id }}" 
                                                {{ old('proposed_policy_id') == $policy->id ? 'selected' : '' }}
                                                data-type="{{ $policy->policy_type }}"
                                                data-initial="{{ $policy->initial_payment_percent }}"
                                                data-installments="{{ $policy->number_of_installments }}">
                                            {{ $policy->name_ar }} - {{ __($policy->policy_type) }}
                                            @if($policy->initial_payment_percent)
                                                (مقدم: {{ $policy->initial_payment_percent }}%)
                                            @endif
                                            @if($policy->number_of_installments)
                                                (أقساط: {{ $policy->number_of_installments }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('proposed_policy_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div id="scholarshipFields" class="d-none">
                            <div class="mb-3">
                                <label class="form-label">{{ __('برنامج المنحة المقترح') }}</label>
                                <select name="proposed_scholarship_program_id" class="form-select @error('proposed_scholarship_program_id') is-invalid @enderror">
                                    <option value="">{{ __('-- اختر برنامج المنحة --') }}</option>
                                    @foreach($scholarshipPrograms as $program)
                                        <option value="{{ $program->id }}" 
                                                {{ old('proposed_scholarship_program_id') == $program->id ? 'selected' : '' }}
                                                data-discount="{{ $program->max_discount_percent }}">
                                            {{ $program->name_ar }} - خصم حتى {{ $program->max_discount_percent }}%
                                        </option>
                                    @endforeach
                                </select>
                                @error('proposed_scholarship_program_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div id="discountFields" class="d-none">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('نسبة الخصم المقترحة (%)') }}</label>
                                        <input type="number" name="proposed_discount_percent" 
                                               class="form-control @error('proposed_discount_percent') is-invalid @enderror"
                                               value="{{ old('proposed_discount_percent') }}"
                                               min="0" max="100" step="0.01"
                                               placeholder="مثال: 25">
                                        @error('proposed_discount_percent')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('المبلغ الجديد المقترح (ج.م)') }}</label>
                                        <input type="number" name="proposed_new_amount" 
                                               class="form-control @error('proposed_new_amount') is-invalid @enderror"
                                               value="{{ old('proposed_new_amount') }}"
                                               min="0" step="0.01"
                                               placeholder="مثال: 1500.00">
                                        @error('proposed_new_amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ✅ تفاصيل الطلب --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>
                            {{ __('تفاصيل الطلب') }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('سبب الطلب') }} <span class="text-danger">*</span></label>
                            <textarea name="reason" class="form-control @error('reason') is-invalid @enderror" 
                                      rows="4" required placeholder="{{ __('اشرح سبب تقديم هذا الطلب...') }}">{{ old('reason') }}</textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">{{ __('يرجى توضيح السبب الرئيسي وراء طلب المساعدة المالية') }}</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('الوضع المالي للطالب') }}</label>
                            <textarea name="student_financial_situation" class="form-control @error('student_financial_situation') is-invalid @enderror" 
                                      rows="3" placeholder="{{ __('صف الوضع المالي الحالي للطالب...') }}">{{ old('student_financial_situation') }}</textarea>
                            @error('student_financial_situation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('ملاحظات المشرف') }}</label>
                            <textarea name="agent_notes" class="form-control @error('agent_notes') is-invalid @enderror" 
                                      rows="3" placeholder="{{ __('أضف أي ملاحظات إضافية من وجهة نظرك...') }}">{{ old('agent_notes') }}</textarea>
                            @error('agent_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- ✅ رفع المستندات --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-paperclip me-2"></i>
                            {{ __('المستندات الداعمة') }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('إرفاق مستندات') }}</label>
                            <input type="file" name="documents[]" class="form-control @error('documents.*') is-invalid @enderror" 
                                   multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                            @error('documents.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                {{ __('يمكنك إرفاق مستندات داعمة مثل:') }}
                                <ul class="mb-0 mt-1 small">
                                    <li>{{ __('شهادات دخل أو رواتب') }}</li>
                                    <li>{{ __('وثائق مالية أو بنكية') }}</li>
                                    <li>{{ __('خطابات تبرير أو توصية') }}</li>
                                    <li>{{ __('صور الهوية أو البطاقة') }}</li>
                                </ul>
                                <strong>{{ __('الحد الأقصى: 10 ميجابايت لكل ملف') }}</strong>
                            </div>
                        </div>

                        {{-- معاينة الملفات --}}
                        <div id="filePreview" class="d-none">
                            <label class="form-label small text-muted">{{ __('المستندات المرفقة:') }}</label>
                            <div class="list-group list-group-flush" id="previewList"></div>
                        </div>
                    </div>
                </div>

                {{-- ✅ أزرار الإجراءات --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    {{ __('سيتم مراجعة طلبك من قبل قسم المحاسبة خلال 24-48 ساعة') }}
                                </small>
                            </div>
                            <div class="btn-group" role="group">
                                <a href="{{ route('customer-services.student-financial-profile.show', $student->id) }}" 
                                   class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>
                                    {{ __('إلغاء') }}
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-1"></i>
                                    {{ __('تقديم الطلب') }}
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
    
    // ==================== إظهار/إخفاء الحقول حسب نوع المساعدة ====================
    const assistanceType = document.getElementById('assistanceType');
    const policyFields = document.getElementById('policyFields');
    const scholarshipFields = document.getElementById('scholarshipFields');
    const discountFields = document.getElementById('discountFields');

    function toggleFields() {
        const type = assistanceType.value;
        
        // إخفاء جميع الحقول أولاً
        policyFields.classList.add('d-none');
        scholarshipFields.classList.add('d-none');
        discountFields.classList.add('d-none');
        
        // إظهار الحقول المناسبة
        if (type === 'payment_plan_change') {
            policyFields.classList.remove('d-none');
            discountFields.classList.remove('d-none');
        } else if (type === 'scholarship_request') {
            scholarshipFields.classList.remove('d-none');
            discountFields.classList.remove('d-none');
        } else if (type === 'payment_deferral' || type === 'installment_reduction') {
            discountFields.classList.remove('d-none');
        } else if (type === 'full_waiver') {
            discountFields.classList.remove('d-none');
        }
    }

    if (assistanceType) {
        assistanceType.addEventListener('change', toggleFields);
        // تشغيل أولي
        toggleFields();
    }

    // ==================== معاينة الملفات المرفقة ====================
    const fileInput = document.querySelector('input[name="documents[]"]');
    const filePreview = document.getElementById('filePreview');
    const previewList = document.getElementById('previewList');

    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const files = e.target.files;
            
            if (files.length > 0) {
                filePreview.classList.remove('d-none');
                previewList.innerHTML = '';
                
                Array.from(files).forEach(file => {
                    const item = document.createElement('div');
                    item.className = 'list-group-item d-flex justify-content-between align-items-center small';
                    item.innerHTML = `
                        <div>
                            <i class="fas fa-file me-2 text-muted"></i>
                            ${file.name}
                            <span class="text-muted ms-2">(${formatFileSize(file.size)})</span>
                        </div>
                        <span class="badge bg-secondary">${file.type.split('/')[1]?.toUpperCase() || 'FILE'}</span>
                    `;
                    previewList.appendChild(item);
                });
            } else {
                filePreview.classList.add('d-none');
                previewList.innerHTML = '';
            }
        });
    }

    // ==================== دالة تنسيق حجم الملف ====================
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // ==================== تأكيد قبل الإرسال ====================
    const form = document.getElementById('assistanceForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const type = assistanceType?.value;
            const course = document.querySelector('[name="course_instance_id"]').value;
            const reason = document.querySelector('[name="reason"]').value.trim();
            
            if (!type || !course || !reason) {
                e.preventDefault();
                alert('{{ __('يرجى ملء جميع الحقول المطلوبة قبل تقديم الطلب.') }}');
                return false;
            }
            
            if (!confirm('{{ __('هل أنت متأكد من تقديم هذا الطلب؟ لا يمكن التراجع بعد الإرسال.') }}')) {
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
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 14px;
}
.avatar-xl {
    width: 80px;
    height: 80px;
    font-size: 32px;
}
.card {
    border-radius: 12px;
}
.progress {
    border-radius: 4px;
}
.form-text {
    font-size: 0.875rem;
    color: #6c757d;
}
.list-group-item {
    padding: 0.5rem 1rem;
}
</style>
@endsection