@extends('layouts.Dashboard')

@section('title', 'إدارة الطلاب')

@section('content')
<div class="container-fluid px-4">
    
    <!-- 🔹 العنوان + أزرار التحكم -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">👨‍🎓 إدارة الطلاب</h4>
            <small class="text-muted">عرض ومتابعة جميع الطلاب المسجلين</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('customer-services.studentsrate.export') ?? '#' }}" class="btn btn-outline-success btn-sm">
                <i class="fas fa-file-excel"></i> تصدير Excel
            </a>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="fas fa-filter"></i> فلاتر
            </button>
        </div>
    </div>

    <!-- 📊 بطاقات الإحصائيات -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-primary h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">إجمالي الطلاب</h6>
                        <h4 class="mb-0 fw-bold">{{ $stats['total'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="fas fa-user-check fa-2x text-success"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">طلاب نشطين</h6>
                        <h4 class="mb-0 fw-bold">{{ $stats['active'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-info h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="fas fa-book fa-2x text-info"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">مسجلين في كورسات</h6>
                        <h4 class="mb-0 fw-bold">{{ $stats['with_enrollments'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="fas fa-chart-line fa-2x text-warning"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">نسبة النشاط</h6>
                        <h4 class="mb-0 fw-bold">
                            {{ $stats['total'] > 0 ? round(($stats['active']/$stats['total'])*100) : 0 }}%
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔍 شريط البحث السريع -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('customer-services.studentsrate.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small text-muted">بحث باسم/إيميل/هاتف</label>
                    <input type="text" name="search" class="form-control" 
                           value="{{ request('search') }}" placeholder="أدخل كلمة البحث...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">الجامعة</label>
                    <input type="text" name="university" class="form-control" 
                           value="{{ request('university') }}" placeholder="اسم الجامعة">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">الكلية</label>
                    <input type="text" name="faculty" class="form-control" 
                           value="{{ request('faculty') }}" placeholder="اسم الكلية">
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-search"></i> بحث
                    </button>
                    <a href="{{ route('customer-services.studentsrate.index') }}" class="btn btn-outline-secondary" title="مسح الفلاتر">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- 📋 جدول الطلاب -->
    <div class="card shadow">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0">قائمة الطلاب ({{ $students->total() }})</h6>
            <span class="badge bg-secondary">{{ $students->currentPage() }} / {{ $students->lastPage() }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="studentsTable">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>الطالب</th>
                            <th>الجامعة / الكلية</th>
                            <th>السنة الدراسية</th>
                            <th>رقم الطالب</th>
                            <th>الكورسات</th>
                            <th>الحالة</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                        @php $lead = $student->lead; @endphp
                        <tr>
                            <td>{{ ($students->currentPage()-1)*$students->perPage() + $index+1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width:40px; height:40px;">
                                        <span class="fw-bold text-primary">
                                            {{ strtoupper(substr($lead->full_name ?? 'U', 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $lead->full_name ?? 'غير محدد' }}</div>
                                        <small class="text-muted d-block">{{ $lead->email ?? '-' }}</small>
                                        <small class="text-muted">{{ $lead->phone ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <div><i class="fas fa-university text-muted"></i> {{ $lead->university ?? '-' }}</div>
                                    <div class="text-muted">{{ $lead->faculty ?? '-' }}</div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $lead->academic_year ?? 'غير محدد' }}
                                </span>
                            </td>
                            <td>
                                <code class="small">{{ $student->student_id_number ?? 'N/A' }}</code>
                            </td>
                            <td>
                                @if($student->enrollments->count() > 0)
                                    <span class="badge bg-success">{{ $student->enrollments->count() }} كورس</span>
                                @else
                                    <span class="badge bg-secondary">لا يوجد</span>
                                @endif
                            </td>
                            <td>
                                @if($student->is_active)
                                    <span class="badge bg-success">✓ نشط</span>
                                @else
                                    <span class="badge bg-secondary">✗ غير نشط</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- 🔹 زر البروفايل الشامل -->
                                    <a href="{{ route('customer-services.studentsrate.profile.show', $student->id) }}" 
                                       class="btn btn-primary" 
                                       title="عرض البروفايل الشامل">
                                        <i class="fas fa-id-card"></i>
                                    </a>
                                     
                                    <!-- 🔹 قائمة منسدلة للمزيد -->
                                    <button class="btn btn-outline-secondary dropdown-toggle" 
                                            data-bs-toggle="dropdown" title="المزيد">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('customer-services.studentsrate.profile.show', $student->id) }}">
                                                <i class="fas fa-eye text-primary"></i> عرض التفاصيل
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-success" href="#">
                                                <i class="fas fa-download"></i> تصدير بيانات
                                            </a>
                                        </li>
                                        <li>
                                            <button class="dropdown-item text-danger" 
                                                    onclick="confirmDelete('{{ $student->id }}')">
                                                <i class="fas fa-trash"></i> حذف
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-users-slash fa-3x mb-3 d-block"></i>
                                لا يوجد طلاب لعرضهم
                                @if(request()->anyFilled(['search','university','faculty']))
                                    <br><small>جرب تعديل معايير البحث</small>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- 🔹 Pagination -->
        @if($students->hasPages())
        <div class="card-footer bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    عرض {{ $students->firstItem() }} - {{ $students->lastItem() }} من {{ $students->total() }}
                </small>
                {{ $students->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- 🔹 Modal الفلاتر المتقدمة -->
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">🔍 فلاتر متقدمة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="GET" action="{{ route('customer-services.studentsrate.index') }}">
                <div class="modal-body">
                    @php $params = request()->except(['page']); @endphp
                    @foreach($params as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    
                    <div class="mb-3">
                        <label class="form-label">حالة الطالب</label>
                        <select name="status" class="form-select">
                            <option value="">الكل</option>
                            <option value="active" {{ request('status')=='active'?'selected':'' }}>نشط فقط</option>
                            <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>غير نشط فقط</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">عدد الكورسات</label>
                        <select name="enrollments_count" class="form-select">
                            <option value="">الكل</option>
                            <option value="0" {{ request('enrollments_count')==='0'?'selected':'' }}>بدون كورسات</option>
                            <option value="1+" {{ request('enrollments_count')==='1+'?'selected':'' }}>كورس أو أكثر</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">ترتيب حسب</label>
                        <select name="sort_by" class="form-select">
                            <option value="latest" {{ request('sort_by')==='latest'?'selected':'' }}>الأحدث أولاً</option>
                            <option value="oldest" {{ request('sort_by')==='oldest'?'selected':'' }}>الأقدم أولاً</option>
                            <option value="name" {{ request('sort_by')==='name'?'selected':'' }}>الاسم أ-ي</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-primary">تطبيق الفلاتر</button>
                    <a href="{{ route('customer-services.studentsrate.index') }}" class="btn btn-outline-danger">مسح الكل</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // تأكيد الحذف
    function confirmDelete(studentId) {
        if(confirm('⚠️ هل أنت متأكد من حذف هذا الطالب؟\nلا يمكن التراجع عن هذا الإجراء.')) {
            // هنا يمكن إضافة كود AJAX للحذف
            alert('سيتم تنفيذ الحذف (يجب تنفيذ Backend)');
        }
    }

    // تفعيل DataTables إذا كان متاحاً
    document.addEventListener('DOMContentLoaded', function() {
        if(typeof $('#studentsTable').DataTable === 'function') {
            $('#studentsTable').DataTable({
                order: [[0, 'desc']],
                language: { url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/ar.json' },
                paging: false, // لأننا نستخدم Laravel Pagination
                info: false
            });
        }
    });
</script>
@endpush
@endsection