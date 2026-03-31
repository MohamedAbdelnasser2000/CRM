@extends('layouts.Dashboard')

@section('title', __('إرسال تذكير دفع'))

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
                <a href="{{ route('customer-services.student-financial-profile.show', $student->id) }}">
                    {{ __('الملف المالي') }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ __('إرسال تذكير') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-bell text-primary me-2"></i>
                {{ __('إرسال تذكير دفع') }}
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

    {{-- ✅ ✅ ✅ FORM صحيح مع Action و CSRF --}}
    <form action="{{ route('customer-services.payment-reminders.send') }}" 
          method="POST" 
          id="reminderForm"
          enctype="multipart/form-data">
        @csrf  {{-- ✅ مهم جداً --}}
        
        <input type="hidden" name="student_id" value="{{ $student->id }}">

        <div class="row">
            {{-- ✅ العمود الأيمن: اختيار القسط والقناة --}}
            <div class="col-lg-5">
                
                {{-- بطاقة اختيار القسط --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-receipt me-2"></i>
                            {{ __('القسط المستحق') }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('اختر القسط (اختياري)') }}</label>
                            <select name="installment_id" class="form-select @error('installment_id') is-invalid @enderror" id="installmentSelect">
                                <option value="">{{ __('-- جميع الأقساط --') }}</option>
                                @foreach($pendingInstallments as $installment)
                                    <option value="{{ $installment->id }}" 
                                            data-amount="{{ $installment->amount }}"
                                            data-due="{{ $installment->due_date }}"
                                            data-course="{{ $installment->financialPlan?->enrollment?->courseInstance?->course?->title_ar }}"
                                            {{ old('installment_id') == $installment->id ? 'selected' : '' }}>
                                        {{ $installment->financialPlan?->enrollment?->courseInstance?->course?->title_ar ?? '' }}
                                        - {{ number_format($installment->amount, 2) }} ج.م
                                        ({{ \Carbon\Carbon::parse($installment->due_date)->format('Y-m-d') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('installment_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">{{ __('يمكنك ترك هذا الحقل فارغاً لإرسال تذكير عام') }}</div>
                        </div>

                        @if($pendingInstallments->count() > 0)
                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                {{ __('لديك') }} <strong>{{ $pendingInstallments->count() }}</strong> 
                                {{ __('أقساط غير مسددة لهذا الطالب') }}
                            </small>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- بطاقة قناة الإرسال --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-paper-plane me-2"></i>
                            {{ __('قناة الإرسال') }}
                            <span class="text-danger">*</span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('اختر وسيلة الإرسال') }}</label>
                            <div class="list-group">
                                <label class="list-group-item d-flex gap-3 cursor-pointer {{ old('channel') == 'email' ? 'active' : '' }}">
                                    <input class="form-check-input flex-shrink-0" type="radio" 
                                           name="channel" value="email" 
                                           {{ old('channel') == 'email' || !old('channel') ? 'checked' : '' }}>
                                    <div>
                                        <i class="fas fa-envelope text-primary me-2"></i>
                                        <strong>{{ __('البريد الإلكتروني') }}</strong>
                                        <div class="small text-muted">{{ $student->lead->email ?? '-' }}</div>
                                    </div>
                                </label>
                                <label class="list-group-item d-flex gap-3 cursor-pointer {{ old('channel') == 'whatsapp' ? 'active' : '' }}">
                                    <input class="form-check-input flex-shrink-0" type="radio" 
                                           name="channel" value="whatsapp" 
                                           {{ old('channel') == 'whatsapp' ? 'checked' : '' }}>
                                    <div>
                                        <i class="fab fa-whatsapp text-success me-2"></i>
                                        <strong>{{ __('واتساب') }}</strong>
                                        <div class="small text-muted">{{ $student->lead->phone ?? '-' }}</div>
                                    </div>
                                </label>
                                <label class="list-group-item d-flex gap-3 cursor-pointer {{ old('channel') == 'sms' ? 'active' : '' }}">
                                    <input class="form-check-input flex-shrink-0" type="radio" 
                                           name="channel" value="sms" 
                                           {{ old('channel') == 'sms' ? 'checked' : '' }}>
                                    <div>
                                        <i class="fas fa-sms text-info me-2"></i>
                                        <strong>{{ __('رسالة نصية') }}</strong>
                                        <div class="small text-muted">{{ $student->lead->phone ?? '-' }}</div>
                                    </div>
                                </label>
                                <label class="list-group-item d-flex gap-3 cursor-pointer {{ old('channel') == 'in_app' ? 'active' : '' }}">
                                    <input class="form-check-input flex-shrink-0" type="radio" 
                                           name="channel" value="in_app" 
                                           {{ old('channel') == 'in_app' ? 'checked' : '' }}>
                                    <div>
                                        <i class="fas fa-bell text-warning me-2"></i>
                                        <strong>{{ __('إشعار داخلي') }}</strong>
                                        <div class="small text-muted">{{ __('يظهر في لوحة تحكم الطالب') }}</div>
                                    </div>
                                </label>
                            </div>
                            @error('channel')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- ✅ حقل جهة الاتصال - تم التعديل --}}
                        <div id="contactField" class="mb-3">
                            <label class="form-label">{{ __('جهة الاتصال') }} <span class="text-danger">*</span></label>
                            
                            {{-- ✅ نحدد القيمة الافتراضية حسب القناة المختارة --}}
                            @php
                                $defaultContact = old('recipient_contact');
                                if (!$defaultContact) {
                                    $oldChannel = old('channel', 'email');
                                    if ($oldChannel === 'email') {
                                        $defaultContact = $student->lead->email ?? '';
                                    } else {
                                        $defaultContact = $student->lead->phone ?? '';
                                    }
                                }
                            @endphp
                            
                            <input type="text" name="recipient_contact" 
                                   class="form-control @error('recipient_contact') is-invalid @enderror" 
                                   id="recipientContact"
                                   value="{{ $defaultContact }}"
                                   placeholder="{{ __('البريد الإلكتروني أو رقم الهاتف') }}"
                                   data-email="{{ $student->lead->email ?? '' }}"
                                   data-phone="{{ $student->lead->phone ?? '' }}">
                            
                            @error('recipient_contact')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- حقل العنوان (للإيميل فقط) --}}
                        <div id="subjectField" class="mb-3">
                            <label class="form-label">{{ __('عنوان الرسالة') }} <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" 
                                   value="{{ old('subject', __('تذكير ودي: قسط مستحق')) }}"
                                   placeholder="{{ __('أدخل عنوان الرسالة') }}">
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- بطاقة توقيت الإرسال --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-clock me-2"></i>
                            {{ __('توقيت الإرسال') }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" 
                                   name="send_immediately" id="sendImmediately" 
                                   value="1" {{ old('send_immediately', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="sendImmediately">
                                {{ __('إرسال فوري') }}
                            </label>
                        </div>
                        <div id="scheduleField" class="d-none">
                            <label class="form-label">{{ __('جدولة الإرسال لـ') }}</label>
                            <input type="datetime-local" name="scheduled_for" class="form-control @error('scheduled_for') is-invalid @enderror" 
                                   value="{{ old('scheduled_for') }}">
                            @error('scheduled_for')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">{{ __('سيتم إرسال التذكير تلقائياً في الوقت المحدد') }}</div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ✅ العمود الأيسر: كتابة الرسالة --}}
            <div class="col-lg-7">
                
                {{-- بطاقة القوالب الجاهزة --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-magic me-2"></i>
                            {{ __('القوالب الجاهزة') }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('اختر قالباً (اختياري)') }}</label>
                            <select class="form-select" id="templateSelect">
                                <option value="">{{ __('-- اختر قالباً --') }}</option>
                                @foreach($templates as $template)
                                    <option value="{{ $template['id'] }}" 
                                            data-subject="{{ $template['email_subject'] ?? '' }}"
                                            data-message="{{ $template['message'] }}">
                                        {{ $template['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="alert alert-light small">
                            <i class="fas fa-lightbulb me-1"></i>
                            {{ __('يمكنك استخدام المتغيرات التالية في الرسالة:') }}
                            <code>:name</code>, <code>:amount</code>, <code>:due_date</code>, 
                            <code>:course</code>, <code>:support_phone</code>
                        </div>
                    </div>
                </div>

                {{-- بطاقة كتابة الرسالة --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            {{ __('محتوى الرسالة') }}
                            <span class="text-danger">*</span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('نص الرسالة') }}</label>
                            <textarea name="message" class="form-control @error('message') is-invalid @enderror" 
                                      rows="8" required placeholder="{{ __('اكتب رسالة التذكير هنا...') }}">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text d-flex justify-content-between">
                                <span id="charCount">0 / 1000</span>
                                <span>{{ __('يمكنك استخدام المتغيرات المذكورة أعلاه') }}</span>
                            </div>
                        </div>

                        {{-- معاينة الرسالة --}}
                        <div class="mb-3">
                            <label class="form-label">{{ __('معاينة الرسالة') }}</label>
                            <div class="border rounded p-3 bg-light" id="messagePreview">
                                <p class="mb-0 text-muted">{{ __('ستظهر الرسالة هنا بعد الكتابة...') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- بطاقة الملاحظات --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('ملاحظات إضافية (للمسؤول فقط)') }}</label>
                            <textarea name="admin_notes" class="form-control" rows="2" 
                                      placeholder="{{ __('أضف أي ملاحظات داخلية حول هذا التذكير...') }}">{{ old('admin_notes') }}</textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('customer-services.student-financial-profile.show', $student->id) }}" 
                               class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>
                                {{ __('إلغاء') }}
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>
                                {{ __('إرسال التذكير') }}
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ==================== تبديل قناة الإرسال ====================
    const channelRadios = document.querySelectorAll('input[name="channel"]');
    const contactField = document.getElementById('contactField');
    const subjectField = document.getElementById('subjectField');
    const contactInput = document.getElementById('recipientContact');
    const subjectInput = document.querySelector('input[name="subject"]');
    
    function updateChannelFields() {
        const selected = document.querySelector('input[name="channel"]:checked')?.value;
        
        if (!contactInput) return;
        
        if (selected === 'email') {
            contactField.style.display = 'block';
            subjectField.style.display = 'block';
            contactInput.placeholder = 'student@example.com';
            contactInput.type = 'email';
            // تحديث القيمة إذا لم يقم المستخدم بالتعديل
            if (contactInput.dataset.userEdited !== 'true' && contactInput.dataset.email) {
                contactInput.value = contactInput.dataset.email;
            }
            if (subjectInput) subjectInput.required = true;
        } else if (selected === 'whatsapp' || selected === 'sms') {
            contactField.style.display = 'block';
            subjectField.style.display = 'none';
            contactInput.placeholder = '01012345678';
            contactInput.type = 'tel';
            // ✅ تحديث القيمة برقم الهاتف عند اختيار واتساب/إس إم إس
            if (contactInput.dataset.userEdited !== 'true' && contactInput.dataset.phone) {
                contactInput.value = contactInput.dataset.phone;
            }
            if (subjectInput) subjectInput.required = false;
        } else if (selected === 'in_app') {
            contactField.style.display = 'none';
            subjectField.style.display = 'none';
            if (subjectInput) subjectInput.required = false;
        }
    }
    
    channelRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            // إعادة تعيين علامة التعديل عند تغيير القناة
            if (contactInput) contactInput.dataset.userEdited = 'false';
            updateChannelFields();
        });
    });
    
    // عند تعديل المستخدم للحقل يدويًا
    if (contactInput) {
        contactInput.addEventListener('input', function() {
            this.dataset.userEdited = 'true';
        });
    }
    
    // تشغيل أولي
    updateChannelFields();

    // ==================== تبديل الإرسال الفوري/المجدول ====================
    const sendImmediately = document.getElementById('sendImmediately');
    const scheduleField = document.getElementById('scheduleField');
    const scheduledInput = document.querySelector('input[name="scheduled_for"]');
    
    if (sendImmediately) {
        sendImmediately.addEventListener('change', function() {
            if (this.checked) {
                scheduleField.classList.add('d-none');
                if (scheduledInput) scheduledInput.required = false;
            } else {
                scheduleField.classList.remove('d-none');
                if (scheduledInput) scheduledInput.required = true;
                // تعيين وقت افتراضي (غداً الساعة 10 صباحاً)
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                tomorrow.setHours(10, 0, 0, 0);
                if (scheduledInput) scheduledInput.value = tomorrow.toISOString().slice(0, 16);
            }
        });
    }

    // ==================== اختيار القالب ====================
    const templateSelect = document.getElementById('templateSelect');
    const messageTextarea = document.querySelector('textarea[name="message"]');
    const subjectInputEl = document.querySelector('input[name="subject"]');
    
    if (templateSelect) {
        templateSelect.addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            const message = option.dataset.message;
            const subject = option.dataset.subject;
            
            if (message && messageTextarea) {
                messageTextarea.value = message;
                updatePreview();
                updateCharCount();
            }
            if (subject && subjectInputEl && document.querySelector('input[name="channel"]:checked')?.value === 'email') {
                subjectInputEl.value = subject;
            }
        });
    }

    // ==================== معاينة الرسالة ====================
    const messagePreview = document.getElementById('messagePreview');
    
    function updatePreview() {
        if (!messageTextarea || !messagePreview) return;
        
        let text = messageTextarea.value;
        
        // استبدال المتغيرات بعينات للعرض
        text = text.replace(/:name/g, '<strong>{{ $student->lead->full_name ?? "العميل" }}</strong>');
        text = text.replace(/:amount/g, '<strong>XXX.XX ج.م</strong>');
        text = text.replace(/:due_date/g, '<strong>YYYY-MM-DD</strong>');
        text = text.replace(/:course/g, '<strong>اسم الكورس</strong>');
        text = text.replace(/:support_phone/g, '<strong>01011880064</strong>');
        text = text.replace(/\n/g, '<br>');
        
        messagePreview.innerHTML = `<p class="mb-0">${text}</p>`;
    }
    
    if (messageTextarea) {
        messageTextarea.addEventListener('input', function() {
            updatePreview();
            updateCharCount();
        });
        // تشغيل أولي
        updatePreview();
    }

    // ==================== عدّاد الأحرف ====================
    const charCount = document.getElementById('charCount');
    
    function updateCharCount() {
        if (!messageTextarea || !charCount) return;
        
        const length = messageTextarea.value.length;
        charCount.textContent = `${length} / 1000`;
        
        if (length > 1000) {
            charCount.classList.add('text-danger');
        } else if (length > 800) {
            charCount.classList.add('text-warning');
        } else {
            charCount.classList.remove('text-danger', 'text-warning');
        }
    }
    
    if (messageTextarea) {
        messageTextarea.addEventListener('input', updateCharCount);
        updateCharCount();
    }

    // ==================== تأكيد قبل الإرسال ====================
    const form = document.getElementById('reminderForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            const channel = document.querySelector('input[name="channel"]:checked')?.value;
            const message = messageTextarea?.value.trim();
            
            if (!message) {
                e.preventDefault();
                alert('{{ __('يرجى كتابة رسالة التذكير قبل الإرسال.') }}');
                return false;
            }
            
            if (channel === 'email' && subjectInputEl && !subjectInputEl.value.trim()) {
                e.preventDefault();
                alert('{{ __('يرجى إدخال عنوان الرسالة للبريد الإلكتروني.') }}');
                return false;
            }
            
            const sendImm = document.querySelector('input[name="send_immediately"]');
            if (sendImm && !sendImm.checked) {
                const scheduled = document.querySelector('input[name="scheduled_for"]')?.value;
                if (!scheduled) {
                    e.preventDefault();
                    alert('{{ __('يرجى تحديد وقت للجدولة.') }}');
                    return false;
                }
            }
            
            if (!confirm('{{ __('هل أنت متأكد من إرسال هذا التذكير؟') }}')) {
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
.cursor-pointer {
    cursor: pointer;
}
.cursor-pointer:hover {
    background-color: #f8f9fa;
}
#messagePreview {
    min-height: 150px;
    white-space: pre-wrap;
}
</style>
@endsection