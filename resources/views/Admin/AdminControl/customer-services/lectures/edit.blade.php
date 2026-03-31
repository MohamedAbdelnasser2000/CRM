{{-- resources/views/Admin/AdminControl/customer-services/lectures/edit.blade.php --}}
@extends('layouts.Dashboard')

@section('breadcrumbs')
<li class="breadcrumb-item">
    <a href="{{ route('admin.profile.show') }}">{{ __('HR.HRDashboard') }}</a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('course-instances.index') }}">{{ __('Admin.CourseInstances') }}</a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('lectures.index', ['courseInstanceId' => $lecture->course_instance_id]) }}">{{ __('Admin.Lectures') }}</a>
</li>
<li class="breadcrumb-item active">{{ __('Admin.EditLecture') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- رأس الصفحة -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4>
                        <i class="fas fa-edit text-warning"></i>
                        {{ __('Admin.EditLecture') }}
                    </h4>
                    <p class="text-muted mb-0">
                        <i class="fas fa-book me-1"></i>
                        {{ $lecture->courseInstance->course->title ?? 'N/A' }}
                        @if($lecture->courseInstance->course->title_ar)
                            <span class="text-secondary mx-2">|</span>
                            <span dir="rtl">{{ $lecture->courseInstance->course->title_ar }}</span>
                        @endif
                    </p>
                </div>
                <div class="d-flex gap-2 mt-2 mt-md-0">
                    <a href="{{ route('lectures.show', $lecture->id) }}" class="btn btn-info">
                        <i class="fas fa-eye"></i> {{ __('عرض التفاصيل') }}
                    </a>
                    <a href="{{ route('lectures.index', ['courseInstanceId' => $lecture->course_instance_id]) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> {{ __('عودة للقائمة') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- نموذج تعديل المحاضرة -->
    <form action="{{ route('lectures.update', $lecture->id) }}" method="POST" id="lectureForm" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- العمود الرئيسي - البيانات الأساسية -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-chalkboard-teacher"></i>
                            {{ __('بيانات المحاضرة الأساسية') }}
                        </h5>
                    </div>
                    <div class="card-body">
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
                                    <option value="{{ $stage->id }}" {{ old('program_stage_id', $lecture->program_stage_id) == $stage->id ? 'selected' : '' }}>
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
                                   value="{{ old('title_ar', $lecture->title_ar) }}" 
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
                                   value="{{ old('title_en', $lecture->title_en) }}" 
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
                                       value="{{ old('start_time', $lecture->start_time?->format('Y-m-d\TH:i')) }}"
                                       required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">{{ __('يمكن تعديل وقت البداية إذا لم تبدأ المحاضرة بعد') }}</small>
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
                                       value="{{ old('end_time', $lecture->end_time?->format('Y-m-d\TH:i')) }}"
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
                                      placeholder="{{ __('أية ملاحظات إضافية للمحاضرة') }}">{{ old('notes', $lecture->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- حالة المحاضرة -->
                        <div class="mb-3">
                            <label class="form-label">{{ __('حالة المحاضرة') }}</label>
                            <div class="alert {{ $lecture->trashed() ? 'alert-danger' : 'alert-info' }} mb-0">
                                <i class="fas {{ $lecture->trashed() ? 'fa-trash' : 'fa-info-circle' }} me-1"></i>
                                @if($lecture->trashed())
                                    {{ __('هذه المحاضرة محذوفة حالياً') }}
                                @else
                                    {{ __('المحاضرة نشطة ومتاحة') }}
                                @endif
                            </div>
                        </div>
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
                                    <option value="{{ $room->id }}" {{ old('room_id', $lecture->room_id) == $room->id ? 'selected' : '' }}>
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
                                    <option value="{{ $instructor->id }}" {{ old('instructor_id', $lecture->instructor_id) == $instructor->id ? 'selected' : '' }}>
                                        {{ $instructor->name ?? ($instructor->first_name . ' ' . $instructor->last_name) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('instructor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- معلومات إضافية -->
                        <div class="alert alert-light border small">
                            <div class="mb-2">
                                <strong><i class="fas fa-calendar"></i> {{ __('تاريخ الإنشاء') }}:</strong>
                                <br>{{ $lecture->created_at?->format('Y-m-d H:i') }}
                            </div>
                            <div class="mb-2">
                                <strong><i class="fas fa-clock"></i> {{ __('آخر تحديث') }}:</strong>
                                <br>{{ $lecture->updated_at?->format('Y-m-d H:i') }}
                            </div>
                            <div>
                                <strong><i class="fas fa-user"></i> {{ __('تم الإنشاء بواسطة') }}:</strong>
                                <br>{{ $lecture->created_by ?? 'N/A' }}
                            </div>
                        </div>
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
                        <!-- هل هناك واجب -->
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="has_assignment" 
                                       id="has_assignment" 
                                       value="1" 
                                       {{ old('has_assignment', !empty($lecture->assignment_description)) ? 'checked' : '' }}>
                                <label class="form-check-label" for="has_assignment">
                                    {{ __('إضافة واجب لهذه المحاضرة') }}
                                </label>
                            </div>
                        </div>

                        <!-- تفاصيل الواجب -->
                        <div id="assignmentDetails" class="{{ old('has_assignment', !empty($lecture->assignment_description)) ? '' : 'd-none' }}">
                            <div class="mb-3">
                                <label for="assignment_description_ar" class="form-label">
                                    {{ __('وصف الواجب (عربي)') }}
                                </label>
                                <textarea name="assignment_description_ar" 
                                          id="assignment_description_ar" 
                                          class="form-control @error('assignment_description_ar') is-invalid @enderror" 
                                          rows="3" 
                                          placeholder="{{ __('وصف الواجب بالعربية') }}">{{ old('assignment_description_ar', $lecture->assignment_description_ar) }}</textarea>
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
                                          placeholder="{{ __('Assignment description in English') }}">{{ old('assignment_description_en', $lecture->assignment_description_en) }}</textarea>
                                @error('assignment_description_en')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="assignment_due_date" class="form-label">
                                    {{ __('تاريخ تسليم الواجب') }}
                                </label>
                                <input type="datetime-local" 
                                       name="assignment_due_date" 
                                       id="assignment_due_date" 
                                       class="form-control @error('assignment_due_date') is-invalid @enderror" 
                                       value="{{ old('assignment_due_date', $lecture->assignment_due_date?->format('Y-m-d\TH:i')) }}">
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
                                    value="{{ old('assignment_max_grade', $lecture->assignment_max_grade ?? 100) }}"
                                    placeholder="{{ __('أدخل الدرجة الكلية، مثال: 15، 20، 100') }}"
                                    min="0" 
                                    max="999.99" 
                                    step="0.01"
                                    {{ old('has_assignment', !empty($lecture->assignment_description)) ? 'required' : '' }}>
                                @error('assignment_max_grade')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    {{ __('هذه هي الدرجة النهائية التي سيُقيّم عليها جميع الطلاب') }}
                                </small>
                            </div>

                            <!-- إحصائيات الواجب -->
                            @php
                                $submitted = $lecture->studentTracking()->whereNotNull('assignment_submission')->count();
                                $total = $lecture->studentTracking()->count();
                                $graded = $lecture->studentTracking()->whereNotNull('assignment_grade')->count();
                            @endphp
                            @if($total > 0)
                            <div class="alert alert-light border small">
                                <div class="mb-1"><strong>{{ __('إحصائيات الواجب') }}:</strong></div>
                                <div class="d-flex justify-content-between">
                                    <span>{{ __('المسجلين') }}:</span>
                                    <span class="badge bg-primary">{{ $total }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>{{ __('المُسلمين') }}:</span>
                                    <span class="badge bg-success">{{ $submitted }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>{{ __('المُقيّمين') }}:</span>
                                    <span class="badge bg-warning text-dark">{{ $graded }}</span>
                                </div>
                                @if($lecture->assignment_max_grade)
                                <div class="d-flex justify-content-between mt-2 pt-2 border-top">
                                    <span>{{ __('الدرجة الكلية') }}:</span>
                                    <span class="badge bg-warning text-dark">{{ $lecture->assignment_max_grade }}</span>
                                </div>
                                @endif
                            </div>
                            @endif
                        </div>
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
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="notify_changes" 
                                       id="notify_changes" 
                                       value="1" 
                                       {{ old('notify_changes') ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_changes">
                                    {{ __('إشعار الطلاب بالتغييرات') }}
                                </label>
                            </div>
                            <small class="text-muted">{{ __('سيتم إرسال إيميل للطلاب المسجلين عند حفظ التغييرات') }}</small>
                        </div>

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
                    </div>
                </div>
            </div>
        </div>

        <!-- أزرار الحفظ -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        <button type="button" class="btn btn-primary btn-lg px-5" onclick="submitForm()">
                            <i class="fas fa-save me-2"></i> {{ __('حفظ التغييرات') }}
                        </button>
                        <a href="{{ route('lectures.show', $lecture->id) }}" class="btn btn-info btn-lg px-5 ms-2">
                            <i class="fas fa-eye me-2"></i> {{ __('عرض التفاصيل') }}
                        </a>
                        <a href="{{ route('lectures.index', ['courseInstanceId' => $lecture->course_instance_id]) }}" class="btn btn-secondary btn-lg px-5 ms-2">
                            <i class="fas fa-times me-2"></i> {{ __('إلغاء') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal تأكيد الحفظ -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    {{ __('تأكيد التعديل') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-edit fa-4x text-warning mb-3"></i>
                <h5>{{ __('هل أنت متأكد من حفظ هذه التغييرات؟') }}</h5>
                @if(old('notify_changes'))
                    <p class="text-muted">{{ __('سيتم إشعار الطلاب بالتغييرات إذا تم تفعيل الخيار') }}</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('إلغاء') }}</button>
                <button type="button" class="btn btn-warning" id="confirmSaveBtn">
                    <i class="fas fa-check me-1"></i> {{ __('تأكيد وحفظ') }}
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function submitForm() {
    const hasAssignment = document.getElementById('has_assignment').checked;
    const maxGradeInput = document.getElementById('assignment_max_grade');
    if (hasAssignment && maxGradeInput.value) {
        const maxGrade = parseFloat(maxGradeInput.value);
        if (maxGrade < 0 || maxGrade > 999.99) {
            showToast('{{ __('الدرجة الكلية يجب أن تكون بين 0 و 999.99') }}', 'danger');
            maxGradeInput.focus();
            return;
        }
    }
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

document.getElementById('assignment_max_grade').addEventListener('change', function() {
    const value = parseFloat(this.value);
    if (value < 0 || value > 999.99) {
        this.setCustomValidity('{{ __('الدرجة يجب أن تكون بين 0 و 999.99') }}');
        this.classList.add('is-invalid');
    } else {
        this.setCustomValidity('');
        this.classList.remove('is-invalid');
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
    const colors = { success: 'bg-success', warning: 'bg-warning text-dark', info: 'bg-info text-white', danger: 'bg-danger' };
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center ${colors[type] || 'bg-info text-white'} border-0 mb-2`;
    toastEl.setAttribute('role', 'alert');
    toastEl.innerHTML = `<div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close ${type === 'warning' ? '' : 'btn-close-white'} me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
    toastContainer.appendChild(toastEl);
    const toast = new bootstrap.Toast(toastEl, { delay: 5000 });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => { toastEl.remove(); });
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

document.getElementById('confirmModal').addEventListener('hidden.bs.modal', function() {
    const btn = document.getElementById('confirmSaveBtn');
    btn.innerHTML = '<i class="fas fa-check me-1"></i> {{ __('تأكيد وحفظ') }}';
    btn.disabled = false;
});

@if(session('success'))
document.addEventListener('DOMContentLoaded', () => { showToast("{{ session('success') }}", 'success'); });
@endif
@if(session('error'))
document.addEventListener('DOMContentLoaded', () => { showToast("{{ session('error') }}", 'danger'); });
@endif
</script>
@endpush

@push('styles')
<style>
[dir="rtl"] .breadcrumb-item::before { float: right; padding-right: 0.5rem; padding-left: 0; }
.form-check-label { margin-right: 0.5rem; }
.card-header h5 { font-size: 1rem; font-weight: 600; }
.btn-lg { min-width: 150px; }
.modal-content { border-radius: 1rem; }
.toast-container { z-index: 9999; }
input[type="datetime-local"] { direction: ltr; text-align: left; }
[dir="rtl"] input[type="datetime-local"] { direction: ltr; }
.form-control.changed, .form-select.changed, textarea.changed { border-color: #ffc107; background-color: #fffbf0; }
.badge.bg-warning { background-color: #ffc107 !important; color: #000 !important; }
</style>
@endpush