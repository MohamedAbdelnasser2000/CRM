@extends('layouts.Dashboard')
@section('title', 'شهادات إتمام الدورات')

@push('styles')
<style>
    .course-card {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    .course-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-left-color: #0d6efd;
    }
    .status-badge {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
    }
    .filter-section {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    .action-btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    .dropdown-menu {
        min-width: 220px;
    }
    .dropdown-item i {
        width: 16px;
        text-align: center;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-certificate me-2 text-primary"></i>
                شهادات إتمام الدورات
            </h1>
            <nav aria-label="breadcrumb" class="mt-2">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">لوحة التحكم</a></li>
                    <li class="breadcrumb-item"><a href="#">خدمات العملاء</a></li>
                    <li class="breadcrumb-item active">شهادات الإتمام</li>
                </ol>
            </nav>
        </div>
        @can('create_course_instances_assigned_agents')
            <a href="{{ route('customer-services.coursecompletioncertificate.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> إضافة شهادة جديدة
            </a>
        @endcan
    </div>

    <!-- Filters & Search Section -->
    <div class="filter-section">
        <form method="GET" action="{{ route('customer-services.coursecompletioncertificate.index') }}" id="filterForm">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">البحث باسم الدورة</label>
                    <input type="text" 
                           name="course_search" 
                           class="form-control form-control-sm" 
                           placeholder="أدخل اسم الدورة..."
                           value="{{ request('course_search') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">نوع الدورة</label>
                    <select name="course_type" class="form-select form-select-sm">
                        <option value="">الكل</option>
                        @foreach(\App\Models\CourseType::all() as $type)
                            <option value="{{ $type->id }}" {{ request('course_type') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">المدرب</label>
                    <input type="text" 
                           name="instructor_search" 
                           class="form-control form-control-sm" 
                           placeholder="اسم المدرب..."
                           value="{{ request('instructor_search') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">تاريخ البدء</label>
                    <div class="input-group input-group-sm">
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        <span class="input-group-text">إلى</span>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                </div>

                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">
                        <i class="fas fa-filter"></i> تصفية
                    </button>
                    <a href="{{ route('customer-services.coursecompletioncertificate.index') }}" 
                       class="btn btn-sm btn-secondary w-100">
                        <i class="fas fa-undo"></i> إعادة تعيين
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Export/Import Actions -->
    <div class="card mb-4">
        <div class="card-header bg-white py-2">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0 text-muted">
                    <i class="fas fa-list me-1"></i> قائمة دورات إتمام الشهادات
                </h6>
                <div class="btn-group btn-group-sm">
                    @can('export_course_instances_assigned_agents')
                        <a href="{{ route('customer-services.coursecompletioncertificate.export', request()->query()) }}" 
                           class="btn btn-outline-success">
                            <i class="fas fa-file-excel me-1"></i> تصدير Excel
                        </a>
                    @endcan
                    @can('import_course_instances_assigned_agents')
                        <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#importModal">
                            <i class="fas fa-file-import me-1"></i> استيراد
                        </button>
                    @endcan
                    <button type="button" class="btn btn-outline-secondary" id="refreshTable">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle" id="courseInstancesTable">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#</th>
                            <th>اسم الدورة</th>
                            <th>النوع</th>
                            <th>المدرب</th>
                            <th>القاعة</th>
                            <th>تاريخ البدء</th>
                            <th>تاريخ الانتهاء</th>
                            <th>الحالة</th>
                            <th width="15%">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($AllCourseInstance as $instance)
                            <tr class="course-card">
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold text-primary">{{ $instance->course ? $instance->course->title : 'غير محدد' }}</div>
                                    @if($instance->course && $instance->course->description)
                                        <small class="text-muted d-block" style="max-width: 200px;">
                                            {{ \Illuminate\Support\Str::limit($instance->course->description, 50) }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ optional($instance->course)->courseType->name ?? 'عام' }}
                                    </span>
                                </td>
                                <td>
                                    @if($instance->instructor)
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-xs rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width:28px;height:28px;">
                                                {{ substr($instance->instructor->name ?? 'A', 0, 1) }}
                                            </div>
                                            <span>{{ $instance->instructor->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-muted small">غير محدد</span>
                                    @endif
                                </td>
                                <td>
                                    <i class="fas fa-door-open text-muted me-1"></i>
                                    {{ $instance->room ? $instance->room->name : 'غير محدد' }}
                                </td>
                                <td>
                                    <div class="small">
                                        <i class="far fa-calendar text-muted me-1"></i>
                                        {{ $instance->start_date ? \Carbon\Carbon::parse($instance->start_date)->format('Y-m-d') : '-' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <i class="far fa-calendar-check text-muted me-1"></i>
                                        {{ $instance->end_date ? \Carbon\Carbon::parse($instance->end_date)->format('Y-m-d') : '-' }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $now = \Carbon\Carbon::now();
                                        $startDate = $instance->start_date ? \Carbon\Carbon::parse($instance->start_date) : null;
                                        $endDate = $instance->end_date ? \Carbon\Carbon::parse($instance->end_date) : null;
                                        
                                        if(!$startDate) {
                                            $status = 'مجدول';
                                            $badgeClass = 'bg-secondary';
                                        } elseif($now->lt($startDate)) {
                                            $status = 'قريباً';
                                            $badgeClass = 'bg-warning text-dark';
                                        } elseif($endDate && $now->between($startDate, $endDate)) {
                                            $status = 'جاري التنفيذ';
                                            $badgeClass = 'bg-primary';
                                        } elseif($endDate && $now->gt($endDate)) {
                                            $status = 'مكتمل';
                                            $badgeClass = 'bg-success';
                                        } else {
                                            $status = 'معلق';
                                            $badgeClass = 'bg-secondary';
                                        }
                                    @endphp
                                    <span class="badge status-badge {{ $badgeClass }}">{{ $status }}</span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <!-- ✅ زر الشهادات - قائمة منسدلة (موجود أصلاً) -->
                                        @can('generate_course_completion_certificate')
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button"
                                                    class="btn btn-outline-success dropdown-toggle"
                                                    data-bs-toggle="dropdown"
                                                    title="إصدار الشهادات"
                                                    data-bs-toggle="tooltip">
                                                <i class="fas fa-certificate"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item generate-certificate-single"
                                                    href="#"
                                                    data-instance-id="{{ $instance->id }}">
                                                        <i class="fas fa-user me-2 text-primary"></i> شهادة لطالب واحد
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item generate-certificate-all"
                                                    href="{{ route('customer-services.coursecompletioncertificate.download-all', $instance->id) }}"
                                                    data-instance-id="{{ $instance->id }}"
                                                    data-student-count="{{ $instance->enrollments->count() }}">
                                                        <i class="fas fa-users me-2 text-success"></i> شهادات لجميع الطلاب ({{ $instance->enrollments->count() }})
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        @endcan

                                        <!-- ✅ ✅ زر تصدير درجات الطلاب إلى Excel (جديد) -->
                                        @can('export_course_instances_assigned_agents')
                                        <a href="{{ route('customer-services.coursecompletioncertificate.export-grades', $instance->id) }}" 
                                        class="btn btn-outline-info" 
                                        title="{{ __('Export Student Grades to Excel') }}">
                                            <i class="fas fa-file-excel"></i>
                                        </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        <h5>لا توجد بيانات لعرضها</h5>
                                        <p class="mb-0">قم بإضافة دورة جديدة للبدء</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($AllCourseInstance instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted small">
                        عرض {{ $AllCourseInstance->firstItem() ?? 0 }} إلى {{ $AllCourseInstance->lastItem() ?? 0 }} 
                        من أصل {{ $AllCourseInstance->total() }} نتيجة
                    </span>
                    {{ $AllCourseInstance->withQueryString()->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Import Modal -->
@can('import_course_instances_assigned_agents')
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('customer-services.coursecompletioncertificate.import') }}" 
                  method="POST" 
                  enctype="multipart/form-data"
                  id="importForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-file-import me-2"></i>استيراد بيانات الدورات
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            <a href="{{ asset('templates/course_instances_template.xlsx') }}" 
                               class="alert-link" download>
                                تحميل قالب Excel المطلوب
                            </a>
                        </small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">اختر ملف Excel <span class="text-danger">*</span></label>
                        <input type="file" 
                               name="file" 
                               class="form-control" 
                               accept=".xlsx,.xls"
                               required>
                        @error('file')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary" id="importBtn">
                        <span class="spinner-border spinner-border-sm d-none" role="status" id="importSpinner"></span>
                        استيراد
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title">تأكيد الحذف</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
                <p class="mb-0">هل أنت متأكد من حذف هذه الدورة؟<br><small class="text-muted">لا يمكن التراجع عن هذا الإجراء</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">إلغاء</button>
                <form id="deleteConfirmForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">نعم، احذف</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Certificate Generation Modal (لشهادة طالب واحد) -->
<div class="modal fade" id="certificateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-certificate me-2 text-success"></i>إصدار شهادة إتمام
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="certificateModalBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">جاري التحميل...</span>
                    </div>
                    <p class="mt-2 text-muted">جاري تحضير بيانات الشهادة...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-success" id="downloadCertificate" disabled>
                    <i class="fas fa-download me-1"></i>تحميل الشهادة (PDF)
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal for Bulk Certificates -->
<div class="modal fade" id="bulkCertificateModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h6 class="modal-title">
                    <i class="fas fa-users me-2"></i>جاري التجهيز...
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-success mb-3" role="status" style="width: 3rem; height: 3rem;"></div>
                <p class="mb-1">جاري توليد شهادات لجميع الطلاب</p>
                <p class="text-muted small" id="bulkCertificateStatus">قد يستغرق الأمر بضع دقائق...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Delete Confirmation
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            document.getElementById('deleteConfirmForm').action = form.action;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        });
    });

    // ✅ Certificate Generation - Single Student
    document.querySelectorAll('.generate-certificate-single').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const instanceId = this.dataset.instanceId;
            const modal = new bootstrap.Modal(document.getElementById('certificateModal'));
            const modalBody = document.getElementById('certificateModalBody');
            const downloadBtn = document.getElementById('downloadCertificate');
            
            downloadBtn.disabled = true;
            modalBody.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted">جاري تحضير بيانات الشهادة...</p>
                </div>
            `;
            modal.show();

            // Fetch certificate preview (AJAX)
            fetch(`{{ route('customer-services.coursecompletioncertificate.preview', ':id') }}`.replace(':id', instanceId), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    modalBody.innerHTML = `
                        <div class="text-center">
                            <div class="border rounded p-3 bg-light mb-3">
                                <h5 class="text-primary mb-1">${data.course_name}</h5>
                                <p class="text-muted small mb-0">شهادة إتمام معتمدة</p>
                            </div>
                            <div class="alert alert-success py-2">
                                <i class="fas fa-check-circle me-1"></i>
                                الشهادة جاهزة للتحميل
                            </div>
                        </div>
                    `;
                    downloadBtn.disabled = false;
                    downloadBtn.onclick = () => {
                        window.location.href = `{{ route('customer-services.coursecompletioncertificate.download', ':id') }}`.replace(':id', instanceId);
                    };
                } else {
                    modalBody.innerHTML = `<div class="alert alert-danger">${data.message || 'حدث خطأ أثناء التحضير'}</div>`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                modalBody.innerHTML = `<div class="alert alert-danger">فشل في تحميل بيانات الشهادة</div>`;
            });
        });
    });

    // ✅ Certificate Generation - All Students (Bulk)
    document.querySelectorAll('.generate-certificate-all').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const studentCount = parseInt(this.dataset.studentCount) || 0;
            
            // تأكيد إذا كان عدد الطلاب كبير
            if (studentCount > 20) {
                e.preventDefault();
                if (!confirm(`سيتم توليد ${studentCount} شهادة، قد يستغرق الأمر بضع دقائق. هل تريد المتابعة؟`)) {
                    return;
                }
            }
            
            // عرض مودال التحميل
            const bulkModal = new bootstrap.Modal(document.getElementById('bulkCertificateModal'));
            bulkModal.show();
            
            // تحديث حالة التحميل (اختياري)
            const statusEl = document.getElementById('bulkCertificateStatus');
            if (statusEl && studentCount > 50) {
                statusEl.textContent = 'عدد الطلاب كبير، يرجى الانتظار...';
            }
            
            // السماح للرابط بالعمل بعد التأكيد
            // (الرابط موجود في href وسيعمل تلقائياً)
        });
    });

    // Import Form Handling
    const importForm = document.getElementById('importForm');
    if(importForm) {
        importForm.addEventListener('submit', function(e) {
            const importBtn = document.getElementById('importBtn');
            const spinner = document.getElementById('importSpinner');
            importBtn.disabled = true;
            spinner.classList.remove('d-none');
        });
    }

    // Refresh Table
    document.getElementById('refreshTable')?.addEventListener('click', function() {
        window.location.reload();
    });
});
</script>
@endpush