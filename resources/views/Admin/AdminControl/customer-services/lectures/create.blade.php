{{-- resources/views/Admin/AdminControl/customer-services/lectures/create.blade.php --}}
@extends('layouts.Dashboard')

@section('breadcrumbs')
<li class="breadcrumb-item">
    <a href="{{ route('admin.profile.show') }}">{{ __('HR.HRDashboard') }}</a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('course-instances.index') }}">{{ __('Admin.CourseInstances') }}</a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('lectures.index', ['courseInstanceId' => $courseInstance->id]) }}">{{ __('Admin.Lectures') }}</a>
</li>
<li class="breadcrumb-item active">{{ __('Admin.AddNewLecture') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- رأس الصفحة -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4>
                        <i class="fas fa-plus-circle text-primary"></i>
                        {{ __('Admin.AddNewLecture') }}
                    </h4>
                    <p class="text-muted">
                        {{ __('Admin.ForCourse') }}: 
                        <strong class="text-primary">{{ $courseInstance->course->title ?? 'N/A' }}</strong>
                    </p>
                </div>
                <a href="{{ route('lectures.index', ['courseInstanceId' => $courseInstance->id]) }}" 
                   class="btn btn-secondary">
                    <i class="fas fa-arrow-right"></i> {{ __('عودة للقائمة') }}
                </a>
            </div>
        </div>
    </div>

    <!-- نموذج إنشاء المحاضرة -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chalkboard-teacher"></i>
                        {{ __('بيانات المحاضرة الأساسية') }}
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('lectures.store', ['courseInstanceId' => $courseInstance->id]) }}" 
                          method="POST" 
                          id="lectureForm"
                          enctype="multipart/form-data">
                        @csrf

                        <!-- ✅ مرحلة البرنامج - جديد -->
                        <div class="mb-3">
                            <label for="program_stage_id" class="form-label">
                                {{ __('مرحلة البرنامج') }}
                            </label>
                            <select name="program_stage_id" 
                                    id="program_stage_id" 
                                    class="form-select @error('program_stage_id') is-invalid @enderror">
                                <option value="">{{ __('بدون مرحلة / عامة') }}</option>
                                @foreach($programStages as $stage)
                                    <option value="{{ $stage->id }}" {{ old('program_stage_id') == $stage->id ? 'selected' : '' }}>
                                        {{ $stage->order }} - {{ $stage->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('program_stage_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">{{ __('اختر المرحلة التي تنتمي لها هذه المحاضرة (اختياري)') }}</small>
                        </div>

                        <!-- العنوان بالعربية -->
                        <div class="mb-3">
                            <label for="title_ar" class="form-label">
                                {{ __('عنوان المحاضرة (عربي)') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="title_ar" 
                                   id="title_ar" 
                                   class="form-control @error('title_ar') is-invalid @enderror" 
                                   value="{{ old('title_ar') }}" 
                                   placeholder="{{ __('أدخل عنوان المحاضرة بالعربية') }}"
                                   required>
                            @error('title_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- العنوان بالإنجليزية -->
                        <div class="mb-3">
                            <label for="title_en" class="form-label">
                                {{ __('عنوان المحاضرة (إنجليزي)') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="title_en" 
                                   id="title_en" 
                                   class="form-control @error('title_en') is-invalid @enderror" 
                                   value="{{ old('title_en') }}" 
                                   placeholder="{{ __('Enter lecture title in English') }}"
                                   required>
                            @error('title_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- تاريخ ووقت البداية -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_time" class="form-label">
                                    {{ __('تاريخ ووقت البداية') }} <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" 
                                       name="start_time" 
                                       id="start_time" 
                                       class="form-control @error('start_time') is-invalid @enderror" 
                                       value="{{ old('start_time') }}"
                                       min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                                       required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">{{ __('يجب أن يكون بعد الوقت الحالي') }}</small>
                            </div>

                            <!-- تاريخ ووقت النهاية -->
                            <div class="col-md-6 mb-3">
                                <label for="end_time" class="form-label">
                                    {{ __('تاريخ ووقت النهاية') }} <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" 
                                       name="end_time" 
                                       id="end_time" 
                                       class="form-control @error('end_time') is-invalid @enderror" 
                                       value="{{ old('end_time') }}"
                                       min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                                       required>
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">{{ __('يجب أن يكون بعد وقت البداية') }}</small>
                            </div>
                        </div>

                        <!-- الملاحظات -->
                        <div class="mb-3">
                            <label for="notes" class="form-label">
                                {{ __('ملاحظات المحاضرة') }}
                            </label>
                            <textarea name="notes" 
                                      id="notes" 
                                      class="form-control @error('notes') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="{{ __('أية ملاحظات إضافية للمحاضرة') }}">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- العمود الجانبي - التفاصيل الإضافية -->
        <div class="col-lg-4">
            <!-- القاعة والمدرب -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ __('تفاصيل المكان والمدرب') }}
                    </h5>
                </div>
                <div class="card-body">
                    <form id="detailsForm">
                        <!-- القاعة -->
                        <div class="mb-3">
                            <label for="room_id" class="form-label">
                                {{ __('القاعة') }}
                            </label>
                            <select name="room_id" 
                                    id="room_id" 
                                    class="form-select @error('room_id') is-invalid @enderror">
                                <option value="">{{ __('اختر القاعة') }}</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                        {{ $room->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('room_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- المدرب -->
                        <div class="mb-3">
                            <label for="instructor_id" class="form-label">
                                {{ __('المدرب') }}
                            </label>
                            <select name="instructor_id" 
                                    id="instructor_id" 
                                    class="form-select @error('instructor_id') is-invalid @enderror">
                                <option value="">{{ __('اختر المدرب') }}</option>
                                @foreach($instructors as $instructor)
                                    <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>
                                        {{ $instructor->name ?? ($instructor->first_name . ' ' . $instructor->last_name) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('instructor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">{{ __('سيتم تعيينك كمدرب افتراضياً إذا لم تختار') }}</small>
                        </div>
                    </form>
                </div>
            </div>

            <!-- الواجب -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-book-open"></i>
                        {{ __('الواجب الدراسي') }}
                    </h5>
                </div>
                <div class="card-body">
                    <form id="assignmentForm">
                        <!-- هل هناك واجب -->
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="has_assignment" 
                                       id="has_assignment" 
                                       value="1" 
                                       {{ old('has_assignment') ? 'checked' : '' }}>
                                <label class="form-check-label" for="has_assignment">
                                    {{ __('إضافة واجب لهذه المحاضرة') }}
                                </label>
                            </div>
                        </div>

                        <!-- تفاصيل الواجب (تظهر عند التفعيل) -->
                        <div id="assignmentDetails" class="{{ old('has_assignment') ? '' : 'd-none' }}">
                            <div class="mb-3">
                                <label for="assignment_description_ar" class="form-label">
                                    {{ __('وصف الواجب (عربي)') }}
                                </label>
                                <textarea name="assignment_description_ar" 
                                          id="assignment_description_ar" 
                                          class="form-control @error('assignment_description_ar') is-invalid @enderror" 
                                          rows="3" 
                                          placeholder="{{ __('وصف الواجب بالعربية') }}">{{ old('assignment_description_ar') }}</textarea>
                                @error('assignment_description_ar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="assignment_description_en" class="form-label">
                                    {{ __('وصف الواجب (إنجليزي)') }}
                                </label>
                                <textarea name="assignment_description_en" 
                                          id="assignment_description_en" 
                                          class="form-control @error('assignment_description_en') is-invalid @enderror" 
                                          rows="3" 
                                          placeholder="{{ __('Assignment description in English') }}">{{ old('assignment_description_en') }}</textarea>
                                @error('assignment_description_en')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="assignment_due_date" class="form-label">
                                    {{ __('تاريخ تسليم الواجب') }} <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" 
                                       name="assignment_due_date" 
                                       id="assignment_due_date" 
                                       class="form-control @error('assignment_due_date') is-invalid @enderror" 
                                       value="{{ old('assignment_due_date') }}">
                                @error('assignment_due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">{{ __('يجب أن يكون بعد وقت المحاضرة') }}</small>
                            </div>

                            <!-- الدرجة الكلية للواجب -->
                            <div class="mb-3">
                                <label for="assignment_max_grade" class="form-label">
                                    {{ __('الدرجة الكلية للواجب') }} <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                    name="assignment_max_grade" 
                                    id="assignment_max_grade" 
                                    class="form-control @error('assignment_max_grade') is-invalid @enderror" 
                                    value="{{ old('assignment_max_grade', 100) }}"
                                    placeholder="{{ __('أدخل الدرجة الكلية للواجب، مثال: 15، 20، 100') }}"
                                    min="0" 
                                    max="999.99" 
                                    step="0.01"
                                    {{ old('has_assignment') ? 'required' : '' }}>
                                @error('assignment_max_grade')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">{{ __('هذه هي الدرجة النهائية التي سيُقيّم عليها الواجب') }}</small>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- الإشعارات -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-bell"></i>
                        {{ __('إشعارات الطلاب') }}
                    </h5>
                </div>
                <div class="card-body">
                    <form id="notificationForm">
                        <!-- إشعار الطلاب -->
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="notify_students" 
                                       id="notify_students" 
                                       value="1" 
                                       {{ old('notify_students', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_students">
                                    {{ __('إرسال إشعار للطلاب') }}
                                </label>
                            </div>
                            <small class="text-muted">{{ __('سيتم إرسال إيميل للطلاب المسجلين') }}</small>
                        </div>

                        <!-- رسالة مخصصة -->
                        <div class="mb-3">
                            <label for="custom_notification" class="form-label">
                                {{ __('رسالة مخصصة (اختياري)') }}
                            </label>
                            <textarea name="custom_notification" 
                                      id="custom_notification" 
                                      class="form-control @error('custom_notification') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="{{ __('أية رسالة إضافية تريد إرسالها مع الإشعار') }}">{{ old('custom_notification') }}</textarea>
                            @error('custom_notification')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- أزرار الحفظ -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <button type="button" 
                            class="btn btn-primary btn-lg px-5" 
                            onclick="submitForm()">
                        <i class="fas fa-save me-2"></i>
                        {{ __('حفظ المحاضرة') }}
                    </button>
                    <a href="{{ route('lectures.index', ['courseInstanceId' => $courseInstance->id]) }}" 
                       class="btn btn-secondary btn-lg px-5 ms-2">
                        <i class="fas fa-times me-2"></i>
                        {{ __('إلغاء') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal تأكيد الحفظ -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ __('تأكيد الحفظ') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-chalkboard-teacher fa-4x text-primary mb-3"></i>
                <h5>{{ __('هل أنت متأكد من حفظ هذه المحاضرة؟') }}</h5>
                <p class="text-muted">{{ __('سيتم إنشاء المحاضرة وإشعار الطلاب إذا تم تفعيل الخيار') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    {{ __('إلغاء') }}
                </button>
                <button type="button" class="btn btn-primary" id="confirmSaveBtn">
                    <i class="fas fa-check me-1"></i>
                    {{ __('تأكيد وحفظ') }}
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function submitForm() {
    const mainForm = document.getElementById('lectureForm');
    const detailsForm = document.getElementById('detailsForm');
    const assignmentForm = document.getElementById('assignmentForm');
    const notificationForm = document.getElementById('notificationForm');
    
    ['room_id', 'instructor_id', 'program_stage_id'].forEach(id => {
        const el = detailsForm.querySelector(`[name="${id}"]`) || document.getElementById('program_stage_id');
        if (el && !mainForm.querySelector(`[name="${id}"]`)) {
            mainForm.appendChild(el.cloneNode(true));
        }
    });
    
    ['has_assignment', 'assignment_description_ar', 'assignment_description_en', 'assignment_due_date', 'assignment_max_grade'].forEach(id => {
        const el = assignmentForm.querySelector(`[name="${id}"]`);
        if (el && !mainForm.querySelector(`[name="${id}"]`)) {
            mainForm.appendChild(el.cloneNode(true));
        }
    });
    
    ['notify_students', 'custom_notification'].forEach(id => {
        const el = notificationForm.querySelector(`[name="${id}"]`);
        if (el && !mainForm.querySelector(`[name="${id}"]`)) {
            mainForm.appendChild(el.cloneNode(true));
        }
    });
    
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    confirmModal.show();
}

document.getElementById('confirmSaveBtn').addEventListener('click', function() {
    const btn = this;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
    btn.disabled = true;
    
    const confirmModal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
    confirmModal.hide();
    
    document.getElementById('lectureForm').submit();
});

document.getElementById('has_assignment').addEventListener('change', function() {
    const detailsDiv = document.getElementById('assignmentDetails');
    const maxGradeField = document.getElementById('assignment_max_grade');
    
    if (this.checked) {
        detailsDiv.classList.remove('d-none');
        document.getElementById('assignment_description_ar').setAttribute('required', 'required');
        document.getElementById('assignment_description_en').setAttribute('required', 'required');
        document.getElementById('assignment_due_date').setAttribute('required', 'required');
        maxGradeField.setAttribute('required', 'required');
    } else {
        detailsDiv.classList.add('d-none');
        document.getElementById('assignment_description_ar').removeAttribute('required');
        document.getElementById('assignment_description_en').removeAttribute('required');
        document.getElementById('assignment_due_date').removeAttribute('required');
        maxGradeField.removeAttribute('required');
    }
});

document.getElementById('end_time').addEventListener('change', function() {
    const startTime = document.getElementById('start_time').value;
    const endTime = this.value;
    
    if (startTime && endTime && endTime <= startTime) {
        this.setCustomValidity('{{ __('وقت النهاية يجب أن يكون بعد وقت البداية') }}');
        this.classList.add('is-invalid');
    } else {
        this.setCustomValidity('');
        this.classList.remove('is-invalid');
    }
});

document.getElementById('start_time').addEventListener('change', function() {
    const startTime = this.value;
    if (startTime) {
        document.getElementById('end_time').min = startTime;
    }
});

@if ($errors->any())
document.addEventListener('DOMContentLoaded', function() {
    @foreach ($errors->all() as $error)
        showToast("{{ $error }}", 'danger');
    @endforeach
});
@endif

function showToast(message, type = 'info') {
    const colors = {
        success: 'bg-success',
        warning: 'bg-warning text-dark',
        info: 'bg-info text-white',
        danger: 'bg-danger'
    };
    
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    
    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center ${colors[type] || 'bg-info text-white'} border-0 mb-2`;
    toastEl.setAttribute('role', 'alert');
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close ${type === 'warning' ? '' : 'btn-close-white'} me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    toastContainer.appendChild(toastEl);
    const toast = new bootstrap.Toast(toastEl, { delay: 5000 });
    toast.show();
    
    toastEl.addEventListener('hidden.bs.toast', () => {
        toastEl.remove();
    });
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

@if(session('success'))
document.addEventListener('DOMContentLoaded', () => {
    showToast("{{ session('success') }}", 'success');
});
@endif

@if(session('error'))
document.addEventListener('DOMContentLoaded', () => {
    showToast("{{ session('error') }}", 'danger');
});
@endif
</script>
@endpush

@push('styles')
<style>
[dir="rtl"] .breadcrumb-item::before {
    float: right;
    padding-right: 0.5rem;
    padding-left: 0;
}
.form-check-label { margin-right: 0.5rem; }
.card-header h5 { font-size: 1rem; font-weight: 600; }
.btn-lg { min-width: 150px; }
.modal-content { border-radius: 1rem; }
.toast-container { z-index: 9999; }
input[type="datetime-local"] { direction: ltr; text-align: left; }
[dir="rtl"] input[type="datetime-local"] { direction: ltr; }
</style>
@endpush