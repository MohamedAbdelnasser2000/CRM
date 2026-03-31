@extends('layouts.Dashboard')

@section('title', 'إدارة تعيين موظفي خدمة العملاء للكورسات')

@section('styles')
<style>
    .agent-badge {
        font-size: 0.85rem;
        padding: 0.4em 0.8em;
        margin: 2px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .agent-badge .remove-agent {
        margin-left: 5px;
        color: #fff;
        opacity: 0.8;
        transition: opacity 0.2s;
    }
    .agent-badge .remove-agent:hover {
        opacity: 1;
        text-decoration: none;
    }
    .course-card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-left: 4px solid #4e73df;
    }
    .course-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    .course-card.no-agents {
        border-left-color: #f6c23e;
    }
    .search-box {
        max-width: 400px;
    }
    .filter-select {
        min-width: 200px;
    }
    .stats-card {
        border-radius: 0.5rem;
        border-left: 4px solid;
    }
    .stats-card.primary { border-left-color: #4e73df; }
    .stats-card.success { border-left-color: #1cc88a; }
    .stats-card.warning { border-left-color: #f6c23e; }
    .stats-card.danger { border-left-color: #e74a3b; }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
    
    <!-- رأس الصفحة -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-users-cog me-2 text-primary"></i>
                تعيين موظفي خدمة العملاء للكورسات
            </h1>
            <p class="text-muted small mb-0 mt-1">
                إدارة وتتبع الموظفين المسؤولين عن متابعة طلاب كل كورس
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('customer-services.AssignedAgents.agents.list') }}" 
               class="btn btn-outline-secondary">
                <i class="fas fa-list me-1"></i> عرض حسب الموظفين
            </a>
            <a href="{{ route('customer-services.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-1"></i> لوحة التحكم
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
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- بطاقات الإحصائيات السريعة -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card stats-card primary shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">إجمالي الكورسات</p>
                            <h4 class="mb-0 fw-bold">{{ $courseInstances->total() }}</h4>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-book-open text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card success shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">كورسات بها موظفين</p>
                            <h4 class="mb-0 fw-bold">
                                {{ $courseInstances->filter(fn($c) => $c->agents->count() > 0)->count() }}
                            </h4>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-user-check text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card warning shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">كورسات بدون متابعة</p>
                            <h4 class="mb-0 fw-bold">
                                {{ $courseInstances->filter(fn($c) => $c->agents->count() == 0)->count() }}
                            </h4>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-user-clock text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card danger shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">إجمالي الموظفين</p>
                            <h4 class="mb-0 fw-bold">{{ $agents->count() }}</h4>
                        </div>
                        <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-users text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- شريط البحث والفلترة -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('customer-services.AssignedAgents.index') }}" 
                  class="row g-3 align-items-end">
                
                <div class="col-md-5">
                    <label class="form-label small text-muted">البحث عن كورس</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="اكتب اسم الكورس..." 
                               value="{{ request('search') }}"
                               aria-label="البحث عن كورس">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label small text-muted">تصفية حسب الموظف</label>
                    <select name="agent_id" class="form-select filter-select">
                        <option value="">-- جميع الموظفين --</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->uuid }}" 
                                    {{ request('agent_id') == $agent->uuid ? 'selected' : '' }}>
                                {{ $agent->first_name }} {{ $agent->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-filter me-1"></i> بحث
                    </button>
                    <a href="{{ route('customer-services.AssignedAgents.index') }}" 
                       class="btn btn-outline-secondary"
                       title="إعادة تعيين الفلاتر">
                        <i class="fas fa-undo"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- جدول الكورسات -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">
                <i class="fas fa-list me-2"></i>
                قائمة الكورسات ({{ $courseInstances->count() }})
            </h6>
            @if($courseInstances->count() > 0)
                <span class="badge bg-light text-dark border">
                    صفحة {{ $courseInstances->currentPage() }} من {{ $courseInstances->lastPage() }}
                </span>
            @endif
        </div>
        <div class="card-body p-0">
            @if($courseInstances->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4" style="width: 50px;">#</th>
                                <th>اسم الكورس</th>
                                <th>تاريخ البداية</th>
                                <th>تاريخ النهاية</th>
                                <th>الموظفين المعينين</th>
                                <th class="text-center" style="width: 150px;">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courseInstances as $index => $courseInstance)
                                @php
                                    $hasAgents = $courseInstance->agents->count() > 0;
                                @endphp
                                <tr class="{{ !$hasAgents ? 'table-warning bg-opacity-10' : '' }}">
                                    <td class="ps-4 fw-bold text-muted">
                                        {{ ($courseInstances->currentPage() - 1) * $courseInstances->perPage() + $index + 1 }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($courseInstance->course->image)
                                                <img src="{{ asset('storage/' . $courseInstance->course->image) }}" 
                                                     alt="course" 
                                                     class="rounded" 
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="bg-primary bg-opacity-10 rounded d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="fas fa-book text-primary"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold">
                                                    {{ $courseInstance->course->title_ar ?? $courseInstance->course->title_en ?? 'بدون عنوان' }}
                                                </div>
                                                <small class="text-muted">
                                                    {{ $courseInstance->course->title_en ?? '' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($courseInstance->start_date)
                                            <span class="badge bg-light text-dark border">
                                                {{ \Carbon\Carbon::parse($courseInstance->start_date)->format('Y/m/d') }}
                                            </span>
                                        @else
                                            <span class="text-muted small">غير محدد</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($courseInstance->end_date)
                                            <span class="badge bg-light text-dark border">
                                                {{ \Carbon\Carbon::parse($courseInstance->end_date)->format('Y/m/d') }}
                                            </span>
                                        @else
                                            <span class="text-muted small">غير محدد</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($hasAgents)
                                            <div class="d-flex flex-wrap">
                                                @foreach($courseInstance->agents as $agent)
                                                    <span class="badge bg-primary agent-badge">
                                                        <i class="fas fa-user"></i>
                                                        {{ $agent->first_name }} {{ $agent->last_name }}
                                                        @can('view_course_instances_assigned_agents')
                                                        <form action="{{ route('customer-services.AssignedAgents.assign.unassign', [$courseInstance->id, $agent->uuid]) }}" 
                                                              method="POST" 
                                                              class="d-inline"
                                                              onsubmit="return confirm('هل أنت متأكد من إلغاء تعيين هذا الموظف من الكورس؟');">
                                                            @csrf
                                                            @method('POST')
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-link p-0 text-white remove-agent"
                                                                    title="إلغاء التعيين">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </form>
                                                        @endcan
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted small">
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                لا يوجد موظف معين
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <!-- زر العرض -->
                                            <a href="{{ route('customer-services.AssignedAgents.show', $courseInstance->id) }}" 
                                               class="btn btn-sm btn-outline-info"
                                               title="عرض التفاصيل">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- زر التعيين -->
                                            <a href="{{ route('customer-services.AssignedAgents.assign.create', $courseInstance->id) }}" 
                                               class="btn btn-sm btn-outline-primary"
                                               title="تعيين موظف">
                                                <i class="fas fa-user-plus"></i>
                                            </a>
                                            
                                            <!-- قائمة الإجراءات الإضافية -->
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                        type="button" 
                                                        data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a class="dropdown-item" 
                                                           href="{{ route('course-instances.edit', $courseInstance->id) }}">
                                                            <i class="fas fa-edit me-2"></i>تعديل الكورس
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <button class="dropdown-item text-danger" 
                                                                type="button"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#bulkAssignModal"
                                                                data-course-id="{{ $courseInstance->id }}"
                                                                data-course-name="{{ $courseInstance->course->title_ar ?? $courseInstance->course->title_en }}">
                                                            <i class="fas fa-users me-2"></i>تعيين جماعي
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- الترقيم (Pagination) -->
                <div class="card-footer bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            عرض {{ $courseInstances->firstItem() }} إلى {{ $courseInstances->lastItem() }} 
                            من أصل {{ $courseInstances->total() }} نتيجة
                        </small>
                        <div class="d-flex">
                            {{ $courseInstances->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    </div>
                </div>
                
            @else
                <!-- حالة عدم وجود نتائج -->
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-search fa-3x text-muted opacity-25"></i>
                    </div>
                    <h5 class="text-muted mb-2">لا توجد نتائج</h5>
                    <p class="text-muted small mb-4">
                        @if(request('search') || request('agent_id'))
                            لم يتم العثور على كورسات تطابق معايير البحث.<br>
                            <a href="{{ route('customer-services.AssignedAgents.index') }}" 
                               class="text-primary text-decoration-none">
                                <i class="fas fa-undo me-1"></i>إعادة تعيين الفلاتر
                            </a>
                        @else
                            لم يتم إضافة أي كورسات بعد.
                        @endif
                    </p>
                    <a href="{{ route('course-instances.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>إضافة كورس جديد
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- مودال التعيين الجماعي -->
    <div class="modal fade" id="bulkAssignModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('customer-services.AssignedAgents.bulk-assign') }}" 
                      method="POST" 
                      id="bulkAssignForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-users me-2 text-primary"></i>
                            تعيين موظف لكورسات متعددة
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">اختر الموظف</label>
                            <select name="agent_id" class="form-select" required>
                                <option value="">-- اختر موظف --</option>
                                @foreach($agents as $agent)
                                    <option value="{{ $agent->uuid }}">
                                        {{ $agent->first_name }} {{ $agent->last_name }} - {{ $agent->email }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">اختر الكورسات</label>
                            <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="selectAllCourses">
                                    <label class="form-check-label fw-bold" for="selectAllCourses">
                                        تحديد الكل
                                    </label>
                                </div>
                                @foreach($courseInstances as $ci)
                                    <div class="form-check">
                                        <input class="form-check-input course-checkbox" 
                                               type="checkbox" 
                                               name="course_instances[]" 
                                               value="{{ $ci->id }}"
                                               id="course_{{ $ci->id }}"
                                               {{ request('agent_id') && $ci->agents->contains('uuid', request('agent_id')) ? 'disabled checked' : '' }}>
                                        <label class="form-check-label small" for="course_{{ $ci->id }}">
                                            {{ $ci->course->title_ar ?? $ci->course->title_en }}
                                            @if(request('agent_id') && $ci->agents->contains('uuid', request('agent_id')))
                                                <span class="badge bg-success ms-1">معين بالفعل</span>
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                الكورسات التي بها هذا الموظف معين بالفعل لا يمكن تحديدها
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-1"></i>تعيين الموظف
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // تفعيل التلميحات (Tooltips)
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            placement: 'top',
            trigger: 'hover'
        })
    })

    // تحديد/إلغاء تحديد جميع الكورسات في المودال
    const selectAllCheckbox = document.getElementById('selectAllCourses');
    const courseCheckboxes = document.querySelectorAll('.course-checkbox');
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            courseCheckboxes.forEach(checkbox => {
                if (!checkbox.disabled) {
                    checkbox.checked = this.checked;
                }
            });
        });
    }

    // تحديث حالة "تحديد الكل" عند تغيير أي Checkbox
    courseCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (selectAllCheckbox) {
                const allChecked = Array.from(courseCheckboxes)
                    .filter(cb => !cb.disabled)
                    .every(cb => cb.checked);
                selectAllCheckbox.checked = allChecked;
            }
        });
    });

    // تمرير بيانات الكورس للمودال عند الفتح
    const bulkAssignModal = document.getElementById('bulkAssignModal');
    if (bulkAssignModal) {
        bulkAssignModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const courseId = button.getAttribute('data-course-id');
            const courseName = button.getAttribute('data-course-name');
            
            // تحديد الكورس افتراضياً في القائمة
            const courseCheckbox = document.getElementById('course_' + courseId);
            if (courseCheckbox && !courseCheckbox.disabled) {
                courseCheckbox.checked = true;
            }
        });
    }

    // تأكيد قبل إلغاء التعيين
    document.querySelectorAll('form[onsubmit*="confirm"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('هل أنت متأكد من إلغاء تعيين هذا الموظف من الكورس؟\n\nيمكنك إعادة التعيين لاحقاً إذا لزم الأمر.')) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection