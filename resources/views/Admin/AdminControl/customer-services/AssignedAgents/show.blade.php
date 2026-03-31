@extends('layouts.Dashboard')

@section('title', 'تفاصيل الكورس - ' . $courseInstance->course->title_ar)

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-book-open me-2 text-primary"></i>
                تفاصيل الكورس
            </h1>
            <nav aria-label="breadcrumb" class="mt-2">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('customer-services.AssignedAgents.index') }}">
                            الكورسات والموظفين
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ Str::limit($courseInstance->course->title_ar, 50) }}
                    </li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            @can('create_course_instances_assigned_agents')
            <a href="{{ route('customer-services.AssignedAgents.create', $courseInstance->id) }}" 
               class="btn btn-primary btn-icon-split">
                <span class="icon text-white-50">
                    <i class="fas fa-user-plus"></i>
                </span>
                <span class="text">تعيين موظف جديد</span>
            </a>
            @endcan
            <a href="{{ route('customer-services.AssignedAgents.index') }}" 
               class="btn btn-secondary btn-icon-split">
                <span class="icon text-white-50">
                    <i class="fas fa-arrow-right"></i>
                </span>
                <span class="text">رجوع للقائمة</span>
            </a>
        </div>
    </div>

    <!-- Alerts Section -->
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
            <ul class="mb-0 me-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Course Info Cards -->
    <div class="row mb-4">
        <!-- Course Details Card -->
        <div class="col-xl-8 col-md-12 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col-auto me-3">
                            @if($courseInstance->course->image)
                                <img src="{{ asset('storage/' . $courseInstance->course->image) }}" 
                                     alt="{{ $courseInstance->course->title_ar }}"
                                     class="img-fluid rounded" style="width: 100px; height: 100px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                     style="width: 100px; height: 100px;">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col">
                            <h5 class="card-title text-primary mb-2">
                                {{ $courseInstance->course->title_ar }}
                            </h5>
                            @if($courseInstance->course->title_en)
                                <p class="text-muted small mb-2">
                                    <span class="fw-bold">EN:</span> {{ $courseInstance->course->title_en }}
                                </p>
                            @endif
                            <div class="row text-center mt-3">
                                <div class="col border-end">
                                    <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                        تاريخ البدء
                                    </div>
                                    <div class="h6 mb-0">
                                        {{ $courseInstance->start_date ? \Carbon\Carbon::parse($courseInstance->start_date)->format('Y/m/d') : 'غير محدد' }}
                                    </div>
                                </div>
                                <div class="col border-end">
                                    <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                        تاريخ الانتهاء
                                    </div>
                                    <div class="h6 mb-0">
                                        {{ $courseInstance->end_date ? \Carbon\Carbon::parse($courseInstance->end_date)->format('Y/m/d') : 'غير محدد' }}
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                        الحالة
                                    </div>
                                    <div class="h6 mb-0">
                                        <span class="badge bg-{{ $courseInstance->is_active ? 'success' : 'secondary' }}">
                                            {{ $courseInstance->is_active ? 'نشط' : 'غير نشط' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="col-xl-4 col-md-12 mb-4">
            <div class="row">
                <!-- Total Students -->
                <div class="col-12 mb-3">
                    <div class="card border-left-info shadow py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col me-2">
                                    <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                        إجمالي الطلاب
                                    </div>
                                    <div class="h4 mb-0 fw-bold text-gray-800">{{ $studentsCount }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Active Students -->
                <div class="col-12 mb-3">
                    <div class="card border-left-success shadow py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col me-2">
                                    <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                        الطلاب النشطين
                                    </div>
                                    <div class="h4 mb-0 fw-bold text-gray-800">{{ $activeStudentsCount }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-check fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Assigned Agents Count -->
                <div class="col-12">
                    <div class="card border-left-warning shadow py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col me-2">
                                    <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                        الموظفين المعينين
                                    </div>
                                    <div class="h4 mb-0 fw-bold text-gray-800">
                                        {{ $courseInstance->agents->where('pivot.is_active', true)->count() }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-headset fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assigned Agents Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">
                <i class="fas fa-list me-2"></i>
                الموظفين المعينين على هذا الكورس
            </h6>
            <span class="badge bg-primary rounded-pill">
                {{ $courseInstance->agents->where('pivot.is_active', true)->count() }}
            </span>
        </div>
        <div class="card-body">
            @if($courseInstance->agents->where('pivot.is_active', true)->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%" class="text-center">#</th>
                                <th width="25%">اسم الموظف</th>
                                <th width="25%">البريد الإلكتروني</th>
                                <th width="20%">الهاتف</th>
                                <th width="15%" class="text-center">تاريخ التعيين</th>
                                <th width="10%" class="text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = 1; @endphp
                            @foreach($courseInstance->agents as $agent)
                                @if($agent->pivot->is_active)
                                    <tr>
                                        <td class="text-center">{{ $counter++ }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle bg-primary text-white rounded-circle me-2 d-flex align-items-center justify-content-center" 
                                                     style="width: 35px; height: 35px; font-size: 14px;">
                                                    {{ mb_substr($agent->name, 0, 1) }}
                                                </div>
                                                <span class="fw-medium">{{ $agent->name }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $agent->email }}" class="text-decoration-none">
                                                {{ $agent->email }}
                                            </a>
                                        </td>
                                        <td>
                                            @if($agent->phone)
                                                <a href="tel:{{ $agent->phone }}" class="text-decoration-none">
                                                    {{ $agent->phone }}
                                                </a>
                                            @else
                                                <span class="text-muted small">غير متوفر</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <small class="text-muted">
                                                {{ $agent->pivot->assigned_at ? \Carbon\Carbon::parse($agent->pivot->assigned_at)->format('Y/m/d') : '-' }}
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                @can('delete_course_instances_assigned_agents')
                                                <form action="{{ route('customer-services.AssignedAgents.unassign', [$courseInstance->id, $agent->uuid]) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('هل أنت متأكد من إلغاء تعيين هذا الموظف من الكورس؟');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger" 
                                                            title="إلغاء التعيين">
                                                        <i class="fas fa-user-minus"></i>
                                                    </button>
                                                </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-user-slash fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">لا يوجد موظفين معينين على هذا الكورس</h5>
                    <p class="text-muted small">يمكنك تعيين موظفين جدد من خلال زر "تعيين موظف جديد"</p>
                    @can('create_course_instances_assigned_agents')
                    <a href="{{ route('customer-services.AssignedAgents.create', $courseInstance->id) }}" 
                       class="btn btn-primary mt-2">
                        <i class="fas fa-plus me-1"></i> تعيين أول موظف
                    </a>
                    @endcan
                </div>
            @endif
        </div>
    </div>

    <!-- Inactive/Previously Assigned Agents Section (Optional) -->
    @if($courseInstance->agents->where('pivot.is_active', false)->count() > 0)
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-secondary">
                <i class="fas fa-history me-2"></i>
                سجل التعيينات السابقة
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>اسم الموظف</th>
                            <th>البريد الإلكتروني</th>
                            <th class="text-center">تاريخ التعيين</th>
                            <th class="text-center">تاريخ الإلغاء</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courseInstance->agents as $agent)
                            @if(!$agent->pivot->is_active)
                                <tr class="table-light">
                                    <td>{{ $agent->name }}</td>
                                    <td>{{ $agent->email }}</td>
                                    <td class="text-center">
                                        <small class="text-muted">
                                            {{ $agent->pivot->assigned_at ? \Carbon\Carbon::parse($agent->pivot->assigned_at)->format('Y/m/d') : '-' }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <small class="text-muted">
                                            {{ $agent->pivot->updated_at ? \Carbon\Carbon::parse($agent->pivot->updated_at)->format('Y/m/d') : '-' }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        @can('create_course_instances_assigned_agents')
                                        <form action="{{ route('customer-services.AssignedAgents.reactivate', [$courseInstance->id, $agent->uuid]) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('هل تريد إعادة تعيين هذا الموظف للكورس؟');">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-success" 
                                                    title="إعادة التفعيل">
                                                <i class="fas fa-redo"></i>
                                            </button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Students Preview Section (Optional) -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">
                <i class="fas fa-users me-2"></i>
                نظرة سريعة على الطلاب المسجلين
            </h6>
            <a href="#" class="btn btn-sm btn-outline-primary">
                عرض جميع الطلاب <i class="fas fa-arrow-left me-1"></i>
            </a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <h6 class="fw-bold text-success mb-2">
                            <i class="fas fa-check-circle me-1"></i> طلاب نشطين: {{ $activeStudentsCount }}
                        </h6>
                        <div class="progress mb-2" style="height: 10px;">
                            @php
                                $activePercent = $studentsCount > 0 ? ($activeStudentsCount / $studentsCount) * 100 : 0;
                            @endphp
                            <div class="progress-bar bg-success" 
                                 role="progressbar" 
                                 style="width: {{ $activePercent }}%" 
                                 aria-valuenow="{{ $activePercent }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                        <small class="text-muted">{{ number_format($activePercent, 1) }}% من إجمالي الطلاب</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <h6 class="fw-bold text-secondary mb-2">
                            <i class="fas fa-user-clock me-1"></i> طلاب غير نشطين: {{ $studentsCount - $activeStudentsCount }}
                        </h6>
                        <div class="progress mb-2" style="height: 10px;">
                            @php
                                $inactivePercent = $studentsCount > 0 ? (($studentsCount - $activeStudentsCount) / $studentsCount) * 100 : 0;
                            @endphp
                            <div class="progress-bar bg-secondary" 
                                 role="progressbar" 
                                 style="width: {{ $inactivePercent }}%" 
                                 aria-valuenow="{{ $inactivePercent }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                        <small class="text-muted">{{ number_format($inactivePercent, 1) }}% من إجمالي الطلاب</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .border-left-primary { border-left: 4px solid #4e73df !important; }
    .border-left-success { border-left: 4px solid #1cc88a !important; }
    .border-left-info { border-left: 4px solid #36b9cc !important; }
    .border-left-warning { border-left: 4px solid #f6c23e !important; }
    
    .avatar-circle {
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .card:hover {
        transform: translateY(-2px);
        transition: transform 0.2s ease-in-out;
    }
    
    .btn-group .btn {
        margin: 0 2px;
    }
    
    @media (max-width: 768px) {
        .d-flex.gap-2 {
            flex-direction: column;
            width: 100%;
        }
        .btn {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Confirm delete actions
        document.querySelectorAll('form[method="POST"]').forEach(function(form) {
            if (form.querySelector('button[type="submit"]')) {
                form.addEventListener('submit', function(e) {
                    if (!confirm('هل أنت متأكد من تنفيذ هذه العملية؟')) {
                        e.preventDefault();
                    }
                });
            }
        });
    });
</script>
@endpush