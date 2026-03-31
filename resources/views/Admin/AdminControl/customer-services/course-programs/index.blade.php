@extends('layouts.Dashboard')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>برامج الكورس: {{ $courseInstance->course->title }}</h2>
            <p>مثيل الكورس: {{ $courseInstance->id }}</p>
            
            <!-- شريط التقدم -->
            <div class="progress mb-4">
                <div class="progress-bar" role="progressbar" 
                     style="width: {{ $courseInstance->getCompletionPercentage() }}%" 
                     aria-valuenow="{{ $courseInstance->getCompletionPercentage() }}" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                    {{ $courseInstance->getCompletionPercentage() }}%
                </div>
            </div>

            <div class="row">
                <!-- البرامج المضافة -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5>البرامج المضافة ({{ $courseInstance->stages()->count() }})</h5>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addStageModal">
                                    <i class="bi bi-plus"></i> إضافة برنامج
                                </button>
                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#createStageModal">
                                    <i class="bi bi-plus-circle"></i> إنشاء برنامج جديد
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($courseInstance->stages()->count() > 0)
                                <div id="stagesList" class="list-group">
                                    @foreach($courseInstance->stages as $stage)
                                        <div class="list-group-item d-flex justify-content-between align-items-center" 
                                             data-stage-id="{{ $stage->id }}">
                                            <div>
                                                <h6 class="mb-1">{{ $stage->title }}</h6>
                                                <small class="text-muted">
                                                    الترتيب: {{ $stage->pivot->order }} |
                                                    الحالة: 
                                                    <span class="badge bg-{{ $stage->pivot->status == 'completed' ? 'success' : ($stage->pivot->status == 'in_progress' ? 'warning' : ($stage->pivot->status == 'delayed' ? 'danger' : 'secondary')) }}">
                                                        {{ $stage->pivot->status }}
                                                    </span>
                                                </small>
                                                @if($stage->pivot->scheduled_start_date)
                                                    <br>
                                                    <small class="text-muted">
                                                        من: {{ $stage->pivot->scheduled_start_date }} 
                                                        @if($stage->pivot->scheduled_end_date)
                                                            إلى: {{ $stage->pivot->scheduled_end_date }}
                                                        @endif
                                                    </small>
                                                @endif
                                            </div>
                                            <div class="btn-group btn-group-sm">
                                                @if($stage->pivot->status == 'not_started')
                                                    <form action="{{ route('course-programs.start', [$courseInstance->id, $stage->id]) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-warning" title="بدء">
                                                            <i class="bi bi-play-fill"></i>
                                                        </button>
                                                    </form>
                                                @elseif($stage->pivot->status == 'in_progress')
                                                    <form action="{{ route('course-programs.complete', [$courseInstance->id, $stage->id]) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success" title="إكمال">
                                                            <i class="bi bi-check-circle"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                
                                                <button type="button" class="btn btn-info" data-bs-toggle="modal" 
                                                        data-bs-target="#editStageModal" 
                                                        data-stage-id="{{ $stage->id }}"
                                                        data-stage-title="{{ $stage->title }}"
                                                        data-order="{{ $stage->pivot->order }}"
                                                        data-status="{{ $stage->pivot->status }}"
                                                        data-start="{{ $stage->pivot->scheduled_start_date }}"
                                                        data-end="{{ $stage->pivot->scheduled_end_date }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                
                                                <form action="{{ route('course-programs.destroy', [$courseInstance->id, $stage->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد؟')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" title="حذف">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted text-center">لا توجد برامج مضافة لهذا الكورس</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- البرامج المتاحة -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>البرامج المتاحة</h5>
                        </div>
                        <div class="card-body"> 
                            @if($availableStages->count() > 0)
                                <ul class="list-group">
                                    @foreach($availableStages as $stage)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            {{ $stage->title }}
                                            <form action="{{ route('course-programs.store', $courseInstance->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="stage_id" value="{{ $stage->id }}">
                                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-plus-circle"></i> إضافة
                                                </button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                                
                                <form action="{{ route('course-programs.add-all', $courseInstance->id) }}" method="POST" class="mt-3">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success w-100">
                                        <i class="bi bi-plus-circle-fill"></i> إضافة جميع البرامج
                                    </button>
                                </form>
                            @else
                                <p class="text-muted text-center">لا توجد برامج متاحة للإضافة</p>
                                <div class="text-center mt-3">
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createStageModal">
                                        <i class="bi bi-plus-circle"></i> إنشاء برنامج جديد
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal إضافة برنامج -->
<div class="modal fade" id="addStageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('course-programs.store', $courseInstance->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">إضافة برنامج</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">البرنامج</label>
                        <select name="stage_id" class="form-select" required>
                            <option value="">اختر البرنامج</option>
                            @foreach($availableStages as $stage)
                                <option value="{{ $stage->id }}">{{ $stage->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الترتيب</label>
                        <input type="number" name="order" class="form-control" min="1">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ البدء المتوقع</label>
                            <input type="date" name="scheduled_start_date" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ الانتهاء المتوقع</label>
                            <input type="date" name="scheduled_end_date" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">إضافة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal إنشاء برنامج جديد -->
<div class="modal fade" id="createStageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('course-programs.create-stage', $courseInstance->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle-fill"></i> إنشاء برنامج جديد
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">اسم البرنامج (عربي) <span class="text-danger">*</span></label>
                            <input type="text" name="title_ar" class="form-control" required placeholder="مثال: المرحلة الأولى - المقدمة">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">اسم البرنامج (إنجليزي) <span class="text-danger">*</span></label>
                            <input type="text" name="title_en" class="form-control" required placeholder="Example: Stage 1 - Introduction">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الوصف (عربي)</label>
                            <textarea name="description_ar" class="form-control" rows="3" placeholder="وصف البرنامج بالعربية"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الوصف (إنجليزي)</label>
                            <textarea name="description_en" class="form-control" rows="3" placeholder="Program description in English"></textarea>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الترتيب</label>
                            <input type="number" name="order" class="form-control" min="1" value="{{ $availableStages->count() + $courseInstance->stages()->count() + 1 }}">
                            <small class="text-muted">سيتم إضافته تلقائيًا لهذا الكورس</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الحالة الافتراضية</label>
                            <select name="default_status" class="form-control" disabled>
                                <option value="not_started" selected>لم يبدأ</option>
                            </select>
                            <small class="text-muted">سيتم تعيينها تلقائيًا</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ البدء المتوقع</label>
                            <input type="date" name="scheduled_start_date" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ الانتهاء المتوقع</label>
                            <input type="date" name="scheduled_end_date" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> إلغاء
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> إنشاء وإضافة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal تعديل برنامج -->
<div class="modal fade" id="editStageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editStageForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">تعديل البرنامج: <span id="modalStageTitle"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editStageId" name="stage_id">
                    <div class="mb-3">
                        <label class="form-label">الترتيب</label>
                        <input type="number" name="order" id="editOrder" class="form-control" min="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الحالة</label>
                        <select name="status" id="editStatus" class="form-select">
                            <option value="not_started">لم يبدأ</option>
                            <option value="in_progress">قيد التنفيذ</option>
                            <option value="completed">مكتمل</option>
                            <option value="delayed">مؤجل</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ البدء المتوقع</label>
                            <input type="date" name="scheduled_start_date" id="editStartDate" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ الانتهاء المتوقع</label>
                            <input type="date" name="scheduled_end_date" id="editEndDate" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// تعبئة بيانات التعديل في الـ Modal
const editStageModal = document.getElementById('editStageModal');
editStageModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const stageId = button.getAttribute('data-stage-id');
    const title = button.getAttribute('data-stage-title');
    const order = button.getAttribute('data-order');
    const status = button.getAttribute('data-status');
    const startDate = button.getAttribute('data-start');
    const endDate = button.getAttribute('data-end');
    
    document.getElementById('modalStageTitle').textContent = title;
    document.getElementById('editStageId').value = stageId;
    document.getElementById('editOrder').value = order;
    document.getElementById('editStatus').value = status;
    document.getElementById('editStartDate').value = startDate || '';
    document.getElementById('editEndDate').value = endDate || '';
    
    const form = document.getElementById('editStageForm');
    form.action = `/admin/course-instances/{{ $courseInstance->id }}/programs/${stageId}`;
});

// تنظيف Modal عند إغلاقه
const createStageModal = document.getElementById('createStageModal');
createStageModal.addEventListener('hidden.bs.modal', function () {
    this.querySelector('form').reset();
});
</script>
@endpush
@endsection