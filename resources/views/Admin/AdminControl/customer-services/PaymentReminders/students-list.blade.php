@extends('layouts.Dashboard')

@section('title', __('الطلاب - تذكيرات الدفع'))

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

    {{-- ✅ شريط التنقل --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('customer-services.dashboard') }}">
                    <i class="fas fa-home me-1"></i>
                    {{ __('HR.HRDashboard') }}
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ __('الطلاب - تذكيرات الدفع') }}
            </li>
        </ol>
    </nav>

    {{-- ✅ عنوان الصفحة --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-users text-primary me-2"></i>
                {{ __('الطلاب المعين عليهم') }}
            </h4>
            <p class="text-muted mb-0">{{ __('إرسال تذكيرات دفع للطلاب في الكورسات المعين عليها') }}</p>
        </div>
        <div>
            <a href="{{ route('customer-services.payment-reminders.index') }}" 
               class="btn btn-outline-info">
                <i class="fas fa-bell me-1"></i>
                {{ __('سجل التذكيرات') }}
            </a>
        </div>
    </div>

    @if(empty($assignedCourseIds))
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ __('You are not assigned to any course instances. Please contact your manager.') }}
        </div>
    @else
        {{-- ✅ فلتر البحث --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0">
                    <i class="fas fa-filter me-2"></i>
                    {{ __('تصفية الطلاب') }}
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('customer-services.payment-reminders.students-list') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('بحث') }}</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control"
                                       placeholder="{{ __('اسم الطالب، الهاتف، البريد') }}"
                                       value="{{ request('search') }}">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('الكورس') }}</label>
                            <select name="course_instance_id" class="form-select" onchange="this.form.submit()">
                                <option value="">{{ __('الكل') }}</option>
                                @foreach($assignedCourses as $course)
                                    <option value="{{ $course->id }}" {{ request('course_instance_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->course->title_ar ?? $course->course->title_en }}
                                        ({{ $course->start_date ? \Carbon\Carbon::parse($course->start_date)->format('Y-m-d') : '' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('خيارات سريعة') }}</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pending_only"
                                       id="pending_only" value="1" {{ request('pending_only') ? 'checked' : '' }}
                                       onchange="this.form.submit()">
                                <label class="form-check-label" for="pending_only">
                                    {{ __('أقساط مستحقة فقط') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="{{ route('customer-services.payment-reminders.students-list') }}"
                               class="btn btn-outline-secondary w-100">
                                <i class="fas fa-times me-1"></i>
                                {{ __('إعادة تعيين') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- ✅ جدول الطلاب --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-list me-2"></i>
                        {{ __('قائمة الطلاب') }}
                        <span class="badge bg-primary ms-2">{{ $students->total() }}</span>
                    </h6>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">{{ __('#') }}</th>
                                <th>{{ __('الطالب') }}</th>
                                <th>{{ __('معلومات الاتصال') }}</th>
                                <th>{{ __('الكورسات') }}</th>
                                <th>{{ __('الأقساط المستحقة') }}</th>
                                <th class="text-center">{{ __('الإجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $index => $student)
                            <tr>
                                <td class="ps-4">{{ $students->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm bg-secondary bg-gradient rounded-circle me-2">
                                            <span class="avatar-initial text-white">
                                                {{ substr($student->lead->full_name ?? 'N/A', 0, 1) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">
                                                {{ $student->lead->full_name ?? __('غير متوفر') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <div><i class="fas fa-phone me-1 text-muted"></i>{{ $student->lead->phone ?? '-' }}</div>
                                        <div><i class="fas fa-envelope me-1 text-muted"></i>{{ $student->lead->email ?? '-' }}</div>
                                    </div>
                                </td>
                                <td>
                                    @foreach($student->enrollments->take(2) as $enrollment)
                                        <span class="badge bg-info me-1 mb-1">
                                            {{ $enrollment->courseInstance->course->title_ar ?? $enrollment->courseInstance->course->title_en }}
                                        </span>
                                    @endforeach
                                    @if($student->enrollments->count() > 2)
                                        <span class="badge bg-secondary">+{{ $student->enrollments->count() - 2 }}</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $pendingCount = $student->enrollments->sum(function($enrollment) {
                                            return $enrollment->financialPlan?->installments?->where('status', 'pending')->count() ?? 0;
                                        });
                                    @endphp
                                    @if($pendingCount > 0)
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $pendingCount }}
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>
                                            {{ __('لا يوجد') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('customer-services.payment-reminders.create', $student->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="{{ __('إرسال تذكير') }}">
                                        <i class="fas fa-bell"></i>
                                    </a>
                                    <a href="{{ route('customer-services.student-financial-profile.show', $student->id) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="{{ __('الملف المالي') }}">
                                        <i class="fas fa-file-invoice-dollar"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">{{ __('لا يوجد طلاب لعرضهم') }}</h5>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($students->hasPages())
            <div class="card-footer bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        {{ __('عرض') }}
                        <strong>{{ $students->firstItem() }}</strong>
                        {{ __('إلى') }}
                        <strong>{{ $students->lastItem() }}</strong>
                        {{ __('من أصل') }}
                        <strong>{{ $students->total() }}</strong>
                    </div>
                    <div>
                        {{ $students->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    @endif

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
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
    width: 40px;
    height: 40px;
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
.card {
    border-radius: 12px;
}
</style>
@endsection