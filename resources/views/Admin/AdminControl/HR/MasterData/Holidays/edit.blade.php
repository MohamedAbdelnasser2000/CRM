@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.holidays.index') }}">{{ __('HR.Holidays') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.holidays.show', $holiday->id) }}">{{ __('HR.HolidayDetails') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.EditHoliday') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('HR.EditHoliday') }}</h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.holidays.index') }}" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-list"></i> {{ __('HR.BackToList') }}
                            </a>
                            <a href="{{ route('HR.manager.holidays.show', $holiday->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> {{ __('HR.View') }}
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

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('HR.manager.holidays.update', $holiday->id) }}" method="POST" id="holidayForm">
                            @csrf
                            @method('PUT')

                            <!-- الاسم ثنائي اللغة -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.NameEN') }} *</label>
                                    <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror"
                                           value="{{ old('name_en', $holiday->name_en) }}" required maxlength="255"
                                           placeholder="{{ __('HR.EnterHolidayNameEn') }}">
                                    @error('name_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.NameEnHint') }}</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('HR.NameAR') }} *</label>
                                    <input type="text" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror"
                                           value="{{ old('name_ar', $holiday->name_ar) }}" required maxlength="255" dir="rtl"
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
                                           value="{{ old('date', $holiday->date->format('Y-m-d')) }}" required
                                           id="holiday_date" max="{{ date('Y') + 10 }}-12-31">
                                    @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ __('HR.HolidayDateHint') }}</small>
                                    
                                    <!-- معاينة التاريخ -->
                                    <div class="alert alert-info mt-2 py-2" id="datePreview">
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
                                               id="is_recurring" value="1" {{ old('is_recurring', $holiday->is_recurring) ? 'checked' : '' }}>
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
                                              placeholder="{{ __('HR.EnterNotes') }}">{{ old('notes', $holiday->notes) }}</textarea>
                                    <small class="form-text text-muted">
                                        {{ __('HR.NotesHint') }}
                                        <span class="float-end"><span id="charCount">0</span>/500</span>
                                    </small>
                                </div>
                            </div>

                            <!-- معلومات النظام (للقراءة فقط) -->
                            <div class="alert alert-light border mb-4">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    {{ __('HR.HolidayInfoText') }}
                                    <br>
                                    <strong>{{ __('HR.CreatedAt') }}:</strong> {{ $holiday->created_at->format('Y-m-d H:i') }}
                                    @if($holiday->created_at->ne($holiday->updated_at))
                                        | <strong>{{ __('HR.UpdatedAt') }}:</strong> {{ $holiday->updated_at->format('Y-m-d H:i') }}
                                    @endif
                                </small>
                            </div>

                            <!-- الإجراءات -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('HR.manager.holidays.show', $holiday->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> {{ __('HR.Cancel') }}
                                </a>
                                <div class="d-flex gap-2">
                                    @if(Auth::guard('admin')->user()->hasPermission('delete_holiday'))
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                            <i class="fas fa-trash"></i> {{ __('HR.Delete') }}
                                        </button>
                                    @endif
                                    <button type="submit" class="btn btn-primary" id="submitBtn">
                                        <i class="fas fa-save"></i> {{ __('HR.UpdateHoliday') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ __('HR.ConfirmDelete') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">
                    {{ __('HR.DeleteHolidayConfirm') }}
                    <br><br>
                    <strong class="text-danger">{{ $holiday->name_ar }}</strong> 
                    <small class="text-muted">({{ $holiday->name_en }})</small>
                </p>
                <p class="mt-3 mb-0 text-muted small">
                    <i class="fas fa-info-circle me-1"></i>
                    {{ __('HR.DeleteWarning') }}
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> {{ __('HR.Cancel') }}
                </button>
                <form action="{{ route('HR.manager.holidays.destroy', $holiday->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> {{ __('HR.ConfirmAndDelete') }}
                    </button>
                </form>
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

    // تهيئة المعاينة عند التحميل
    updateDatePreview();
    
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
            showToast('{{ __('HR.PleaseFillRequiredFields') }}', 'error');
            return false;
        }
        
        // حالة التحميل
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> {{ __('HR.Updating') }}...';
    });

    // === Toast Notification Helper ===
    function showToast(message, type = 'success') {
        // إزالة أي toast سابق
        const existingToast = document.getElementById('dynamicToast');
        if (existingToast) existingToast.remove();
        
        // إنشاء toast جديد
        const toastContainer = document.createElement('div');
        toastContainer.id = 'dynamicToast';
        toastContainer.className = `toast align-items-center text-white bg-${type === 'error' ? 'danger' : 'success'} border-0 position-fixed top-0 end-0 m-3`;
        toastContainer.setAttribute('role', 'alert');
        toastContainer.setAttribute('aria-live', 'assertive');
        toastContainer.setAttribute('aria-atomic', 'true');
        toastContainer.style.zIndex = '9999';
        
        toastContainer.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        document.body.appendChild(toastContainer);
        
        const bsToast = new bootstrap.Toast(toastContainer, { delay: 4000 });
        bsToast.show();
        
        toastContainer.addEventListener('hidden.bs.toast', function() {
            this.remove();
        });
    }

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
            window.location.href = "{{ route('HR.manager.holidays.show', $holiday->id) }}";
        }
    });

    // === التركيز التلقائي على أول حقل ===
    document.querySelector('[name="name_ar"]').focus();

    // === منع تغيير التاريخ إذا كانت العطلة متكررة وتاريخها ماضي ===
    @if($holiday->is_recurring && $holiday->date->isPast())
        const originalDate = "{{ $holiday->date->format('Y-m-d') }}";
        dateInput.addEventListener('change', function() {
            if (this.value !== originalDate) {
                if (!confirm("{{ __('HR.ChangeRecurringDateWarning') }}")) {
                    this.value = originalDate;
                }
            }
        });
    @endif
});
</script>
@endpush