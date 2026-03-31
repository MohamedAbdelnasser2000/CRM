@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.holidays.index') }}">{{ __('HR.Holidays') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.AddNewHoliday') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('HR.AddNewHoliday') }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.holidays.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> {{ __('HR.BackToList') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('HR.manager.holidays.store') }}" method="POST" id="holidayForm">
                            @csrf

                            <!-- الاسم ثنائي اللغة -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.NameEN') }} *</label>
                                    <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror"
                                           value="{{ old('name_en') }}" required maxlength="255"
                                           placeholder="{{ __('HR.EnterHolidayNameEn') }}">
                                    @error('name_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.NameEnHint') }}</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.NameAR') }} *</label>
                                    <input type="text" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror"
                                           value="{{ old('name_ar') }}" required maxlength="255" dir="rtl"
                                           placeholder="{{ __('HR.EnterHolidayNameAr') }}">
                                    @error('name_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.NameArHint') }}</small>
                                </div>
                            </div>

                            <!-- تاريخ العطلة -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.HolidayDate') }} *</label>
                                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                                           value="{{ old('date', date('Y-m-d')) }}" required
                                           id="holiday_date" max="{{ date('Y') + 10 }}-12-31">
                                    @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.HolidayDateHint') }}</small>
                                    
                                    <!-- معاينة التاريخ -->
                                    <div class="alert alert-info mt-2 py-2" id="datePreview" style="display: none;">
                                        <small>
                                            <i class="fas fa-calendar-check me-1"></i>
                                            <strong>{{ __('HR.SelectedDate') }}:</strong> 
                                            <span id="gregorianDisplay"></span>
                                            <br>
                                            <span class="text-muted" id="hijriDisplay"></span>
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.IsRecurring') }}</label>
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" name="is_recurring" 
                                               id="is_recurring" value="1" {{ old('is_recurring') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_recurring">
                                            {{ __('HR.RepeatAnnually') }}
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">
                                        {{ __('HR.RecurringHint') }}
                                    </small>
                                </div>
                            </div>

                            <!-- ملاحظات إضافية -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">{{ __('HR.Notes') }}</label>
                                    <textarea name="notes" class="form-control" rows="3" 
                                              maxlength="500" id="notesTextarea"
                                              placeholder="{{ __('HR.EnterNotes') }}">{{ old('notes') }}</textarea>
                                    <small class="form-text text-muted">
                                        {{ __('HR.NotesHint') }}
                                        <span class="float-end"><span id="charCount">0</span>/500</span>
                                    </small>
                                </div>
                            </div>

                            <!-- معلومات سريعة -->
                            <div class="alert alert-light border mb-4">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    {{ __('HR.HolidayInfoText') }}
                                </small>
                            </div>

                            <!-- الإجراءات -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('HR.manager.holidays.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('HR.Cancel') }}
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save"></i> {{ __('HR.SaveHoliday') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const dateInput = document.getElementById('holiday_date');
    const datePreview = document.getElementById('datePreview');
    const gregorianDisplay = document.getElementById('gregorianDisplay');
    const hijriDisplay = document.getElementById('hijriDisplay');
    const notesTextarea = document.getElementById('notesTextarea');
    const charCount = document.getElementById('charCount');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('holidayForm');

    // === معاينة التاريخ ===
    function updateDatePreview() {
        const selectedDate = dateInput.value;
        if (!selectedDate) {
            datePreview.style.display = 'none';
            return;
        }
        
        // عرض التاريخ الميلادي
        const dateObj = new Date(selectedDate);
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        gregorianDisplay.textContent = dateObj.toLocaleDateString('ar-EG', options);
        
        // حساب هجري تقريبي (للعرض فقط)
        const hijriYear = Math.floor((dateObj.getFullYear() - 622) * 1.03);
        const hijriMonths = ['محرم', 'صفر', 'ربيع الأول', 'ربيع الثاني', 'جمادى الأولى', 'جمادى الآخرة', 
                            'رجب', 'شعبان', 'رمضان', 'شوال', 'ذو القعدة', 'ذو الحجة'];
        const hijriMonth = hijriMonths[dateObj.getMonth()];
        hijriDisplay.innerHTML = `<i class="fas fa-moon me-1"></i> ${dateObj.getDate()} ${hijriMonth} ${hijriYear} هـ`;
        
        datePreview.style.display = 'block';
    }

    // تهيئة المعاينة
    if (dateInput.value) {
        updateDatePreview();
    }
    
    // تحديث عند تغيير التاريخ
    dateInput.addEventListener('change', updateDatePreview);

    // === عداد أحرف الملاحظات ===
    if (notesTextarea) {
        charCount.textContent = notesTextarea.value.length;
        
        notesTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;
            
            if (length > 450) {
                charCount.classList.add('text-warning');
            } else {
                charCount.classList.remove('text-warning');
            }
            
            if (length >= 500) {
                this.value = this.value.substring(0, 500);
                charCount.textContent = 500;
            }
        });
    }

    // === التحقق قبل الإرسال ===
    form.addEventListener('submit', function(e) {
        const nameAr = document.querySelector('[name="name_ar"]').value.trim();
        const nameEn = document.querySelector('[name="name_en"]').value.trim();
        const date = dateInput.value;
        
        if (!nameAr || !nameEn || !date) {
            e.preventDefault();
            alert('{{ __('HR.PleaseFillRequiredFields') }}');
            return false;
        }
        
        // حالة التحميل
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> {{ __('HR.Saving') }}...';
    });

    // === اختصارات لوحة المفاتيح ===
    document.addEventListener('keydown', function(e) {
        // Ctrl+S أو Cmd+S للحفظ
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            if (!submitBtn.disabled) {
                form.requestSubmit();
            }
        }
        // Escape للرجوع
        if (e.key === 'Escape') {
            e.preventDefault();
            window.location.href = "{{ route('HR.manager.holidays.index') }}";
        }
    });

    // === التركيز التلقائي على أول حقل ===
    document.querySelector('[name="name_ar"]').focus();
});
</script>
@endpush