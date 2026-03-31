@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.staff.index', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.StaffManagement') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ $staff->first_name }} {{ $staff->last_name }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-user me-1"></i> {{ $staff->first_name }} {{ $staff->last_name }}
                    </h4>
                    <div class="btn-group" role="group">
                        <a href="{{ route('HR.manager.staff.index', ['locale' => app()->getLocale()]) }}" 
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> {{ __('hr.BackToList') }}
                        </a>
                        <a href="{{ route('HR.manager.staff.edit', [$staff->id, 'locale' => app()->getLocale()]) }}" 
                           class="btn btn-warning">
                            <i class="fas fa-edit"></i> {{ __('hr.Edit') }}
                        </a>
                        <form action="{{ route('HR.manager.staff.destroy', $staff->id) }}" 
                              method="POST" class="d-inline" 
                              onsubmit="return confirm('{{ __('hr.ConfirmDeleteStaff', ['name' => $staff->first_name]) }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> {{ __('hr.Delete') }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- العمود الأيسر: المعلومات الأساسية -->
                        <div class="col-md-8">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-info-circle me-1"></i> {{ __('hr.PersonalInformation') }}
                                </div>
                                <div class="card-body">
                                    <p><strong>{{ __('hr.FullName') }}:</strong> {{ $staff->first_name }} {{ $staff->last_name }}</p>
                                    <p><strong>{{ __('hr.Email') }}:</strong> {{ $staff->email }}</p>
                                    <p><strong>{{ __('hr.Phone') }}:</strong> {{ $staff->phone ?? __('hr.NotProvided') }}</p>
                                    <p><strong>{{ __('hr.EmployeeNumber') }}:</strong> {{ $staff->employee_number ?? __('hr.NotProvided') }}</p>
                                    <p><strong>{{ __('hr.HireDate') }}:</strong> {{ $staff->hire_date?->format('Y-m-d') }}</p>
                                    <p><strong>{{ __('hr.EmploymentType') }}:</strong> 
                                        @if($staff->employment_type == 'full_time')
                                            <span class="badge bg-success">{{ __('hr.FullTime') }}</span>
                                        @elseif($staff->employment_type == 'part_time')
                                            <span class="badge bg-warning">{{ __('hr.PartTime') }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ __('hr.Contractor') }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <i class="fas fa-money-bill-wave me-1"></i> {{ __('hr.SalaryInformation') }}
                                </div>
                                <div class="card-body">
                                    <p><strong>{{ __('hr.SalaryAmount') }}:</strong> {{ number_format($staff->salary_amount, 2) }} EGP</p>
                                    <p><strong>{{ __('hr.SalaryType') }}:</strong> 
                                        @if($staff->salary_type == 'hourly')
                                            {{ __('hr.Hourly') }}
                                        @elseif($staff->salary_type == 'daily')
                                            {{ __('hr.Daily') }}
                                        @elseif($staff->salary_type == 'weekly')
                                            {{ __('hr.Weekly') }}
                                        @else
                                            {{ __('hr.Monthly') }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- العمود الأيمن: QR Code + حالة النظام والقسم -->
                        <div class="col-md-4">
                             

                            <!-- بطاقة حالة النظام -->
                            <!-- بطاقة QR Code -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <i class="fas fa-qrcode me-1"></i> {{ __('hr.AttendanceQR') }}
    </div>
    <div class="card-body text-center">
        @if($staff->employee_number)
            @php
                // ✅ توليد اسم الملف بنفس طريقة الـ Controller
                $firstName = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($staff->first_name));
                $lastName = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($staff->last_name));
                $baseFileName = strtolower(trim($firstName . '_' . $lastName));
                
                // إذا كان الاسم فارغاً، نستخدم employee_number كبديل
                if (empty($baseFileName)) {
                    $baseFileName = 'staff_' . $staff->employee_number;
                }
                
                // مسار الملف في storage
                $qrDir = storage_path('app/public/qr_codes');
                $qrFileName = $baseFileName . '.png';
                $qrFilePath = $qrDir . '/' . $qrFileName;
                
                // رابط العرض العام (بعد تنفيذ: php artisan storage:link)
                $qrPublicUrl = asset('storage/qr_codes/' . $qrFileName);
                
                // ✅ البحث عن الملف: الاسم الأساسي أو مع أرقام في حال التكرار
                $qrUrl = null;
                $counter = 0;
                do {
                    $searchFileName = $counter === 0 
                        ? $qrFileName 
                        : $baseFileName . '_' . $counter . '.png';
                    $searchPath = $qrDir . '/' . $searchFileName;
                    
                    if (file_exists($searchPath) || \Storage::disk('public')->exists('qr_codes/' . $searchFileName)) {
                        $qrUrl = asset('storage/qr_codes/' . $searchFileName);
                        break;
                    }
                    $counter++;
                } while ($counter <= 10); // حد أقصى 10 محاولات
            @endphp
            
            @if($qrUrl)
                {{-- ✅ عرض الـ QR بنجاح --}}
                <img src="{{ $qrUrl }}" 
                     alt="QR Code for {{ $staff->first_name }} {{ $staff->last_name }}" 
                     class="img-fluid mb-3" 
                     style="max-width: 200px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"
                     onerror="this.style.display='none'; document.getElementById('qr-error').style.display='block';">
                
                <div id="qr-error" style="display:none;" class="alert alert-warning small">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    {{ __('hr.QRImageLoadError') }}
                </div>
                
                <p class="text-muted small mb-2">
                    <i class="fas fa-info-circle me-1"></i>
                    {{ __('hr.ScanThisQRAtReception') }}
                </p>
                
                <p class="small text-muted mb-2">
                    <strong>{{ __('hr.EmployeeNumber') }}:</strong> {{ $staff->employee_number }}
                </p>
                
                {{-- أزرار الإجراءات --}}
                <div class="d-grid gap-2">
                    <a href="{{ $qrUrl }}" 
                       download="{{ $qrFileName }}"
                       class="btn btn-primary btn-sm"
                       target="_blank">
                        <i class="fas fa-download me-1"></i> {{ __('hr.DownloadQR') }}
                    </a>
                    
                    <button type="button" 
                            class="btn btn-outline-secondary btn-sm"
                            data-bs-toggle="modal" 
                            data-bs-target="#qrModal">
                        <i class="fas fa-expand me-1"></i> {{ __('hr.ViewLarge') }}
                    </button>
                </div>
                
            @else
                {{-- ❌ الـ QR غير موجود --}}
                <div class="alert alert-warning mb-3">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    {{ __('hr.QRNotGenerated') }}
                </div>
                
                <p class="small text-muted mb-3">
                    {{ __('hr.QRWillBeGeneratedOnNextUpdate') }}
                </p>
                
                {{-- زر إعادة التوليد (يتطلب Route مخصص) --}}
                 
            @endif
            
        @else
            {{-- ⚠️ لا يوجد employee_number --}}
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-1"></i>
                {{ __('hr.NoEmployeeNumber') }}
            </div>
            <p class="small text-muted">
                {{ __('hr.QRRequiresEmployeeNumber') }}
            </p>
        @endif
    </div>
</div>

<!-- ✅ Modal لعرض الـ QR بحجم كبير -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrModalLabel">
                    {{ __('hr.QRCodeFor') }}: {{ $staff->first_name }} {{ $staff->last_name }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                @if($qrUrl)
                    <img src="{{ $qrUrl }}" 
                         alt="Large QR Code" 
                         class="img-fluid" 
                         style="max-width: 100%; height: auto;">
                    <p class="mt-3 text-muted small">
                        {{ __('hr.EmployeeNumber') }}: <strong>{{ $staff->employee_number }}</strong>
                    </p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    {{ __('hr.Close') }}
                </button>
                @if($qrUrl)
                <a href="{{ $qrUrl }}" download="{{ $qrFileName }}" class="btn btn-primary">
                    <i class="fas fa-download me-1"></i> {{ __('hr.Download') }}
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

                            <!-- بطاقة القسم -->
                            <div class="card">
                                <div class="card-header">
                                    <i class="fas fa-building me-1"></i> {{ __('hr.Department') }}
                                </div>
                                <div class="card-body text-center">
                                    @if($staff->department)
                                        <div class="badge bg-primary fs-6 px-3 py-2">{{ $staff->department->name }}</div>
                                        @if($staff->department->head)
                                            <p class="mt-2 mb-0"><small>{{ __('hr.DepartmentHead') }}:</small></p>
                                            <p class="text-muted">{{ $staff->department->head->name }}</p>
                                        @endif
                                    @else
                                        <p class="text-muted">{{ __('hr.NoDepartmentAssigned') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 🔹 قسم التقويم: الحضور والغياب والإجازات -->
                    <div class="col-12 mt-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-alt me-2"></i> 
                                    {{ __('hr.AttendanceCalendar') }}
                                </h5>
                                
                                <!-- أزرار التنقل بين الأشهر -->
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('HR.manager.staff.show', [
                                        $staff->id, 
                                        'year' => $month == 1 ? $year - 1 : $year,
                                        'month' => $month == 1 ? 12 : $month - 1,
                                        'locale' => app()->getLocale()
                                    ]) }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-chevron-right"></i> {{ __('hr.PreviousMonth') }}
                                    </a>
                                    <a href="{{ route('HR.manager.staff.show', [
                                        $staff->id,
                                        'locale' => app()->getLocale()
                                    ]) }}" class="btn btn-outline-primary">
                                        {{ __('hr.Today') }}
                                    </a>
                                    <a href="{{ route('HR.manager.staff.show', [
                                        $staff->id,
                                        'year' => $month == 12 ? $year + 1 : $year,
                                        'month' => $month == 12 ? 1 : $month + 1,
                                        'locale' => app()->getLocale()
                                    ]) }}" class="btn btn-outline-secondary">
                                        {{ __('hr.NextMonth') }} <i class="fas fa-chevron-left"></i>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <!-- عنوان الشهر -->
                                <h4 class="text-center mb-4 text-primary">
                                    {{ $calendarData['month_name'] }} {{ $calendarData['year'] }}
                                </h4>
                                
                                <!-- إحصائيات سريعة -->
                                <div class="row text-center mb-4 g-2">
                                    <div class="col-6 col-md-2">
                                        <div class="p-2 bg-success bg-opacity-10 rounded border border-success">
                                            <h5 class="text-success mb-0 fw-bold">{{ $calendarData['stats']['present'] }}</h5>
                                            <small>{{ __('hr.Present') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <div class="p-2 bg-warning bg-opacity-10 rounded border border-warning">
                                            <h5 class="text-warning mb-0 fw-bold">{{ $calendarData['stats']['late'] }}</h5>
                                            <small>{{ __('hr.Late') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <div class="p-2 bg-danger bg-opacity-10 rounded border border-danger">
                                            <h5 class="text-danger mb-0 fw-bold">{{ $calendarData['stats']['absent'] }}</h5>
                                            <small>{{ __('hr.Absent') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <div class="p-2 bg-info bg-opacity-10 rounded border border-info">
                                            <h5 class="text-info mb-0 fw-bold">{{ $calendarData['stats']['on_leave'] }}</h5>
                                            <small>{{ __('hr.OnLeave') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <div class="p-2 bg-success bg-opacity-10 rounded border border-success">
                                            <h5 class="text-success mb-0 fw-bold">{{ $calendarData['stats']['worked_days'] }}</h5>
                                            <small>{{ __('hr.WorkedDays') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <div class="p-2 bg-primary bg-opacity-10 rounded border border-primary">
                                            <h5 class="text-primary mb-0 fw-bold">{{ $calendarData['stats']['total_days'] }}</h5>
                                            <small>{{ __('hr.TotalDays') }}</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- شبكة التقويم -->
                                <div class="table-responsive">
                                    <table class="table table-bordered text-center mb-0" style="min-width: 800px;">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-muted">{{ __('hr.Sun') }}</th>
                                                <th class="text-muted">{{ __('hr.Mon') }}</th>
                                                <th class="text-muted">{{ __('hr.Tue') }}</th>
                                                <th class="text-muted">{{ __('hr.Wed') }}</th>
                                                <th class="text-muted">{{ __('hr.Thu') }}</th>
                                                <th class="text-muted">{{ __('hr.Fri') }}</th>
                                                <th class="text-muted">{{ __('hr.Sat') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $firstDayOffset = $calendarData['first_day_offset'];
                                                $days = $calendarData['days'];
                                            @endphp
                                            
                                            @for ($week = 0; $week < 6; $week++)
                                                <tr>
                                                    @for ($day = 0; $day < 7; $day++)
                                                        @php
                                                            $cellDayNum = $week * 7 + $day - $firstDayOffset + 1;
                                                            $dayData = $days[$cellDayNum] ?? null;
                                                        @endphp
                                                        
                                                        <td class="p-1" style="width: 14.28%; height: 75px; vertical-align: middle;">
                                                            @if($dayData)
                                                                <div class="position-relative h-100 d-flex flex-column justify-content-center" 
                                                                     data-bs-toggle="tooltip" 
                                                                     data-bs-placement="top" 
                                                                     title="{{ $dayData['tooltip'] }}">
                                                                    
                                                                    <!-- رقم اليوم -->
                                                                    <span class="fw-bold {{ $dayData['is_today'] ? 'text-primary fs-5' : 'fs-6' }}">
                                                                        {{ $dayData['day_num'] }}
                                                                    </span>
                                                                    
                                                                    <!-- شارة الحالة -->
                                                                    @if($dayData['status'] && $dayData['status'] !== 'future')
                                                                        <span class="badge {{ $dayData['badge_class'] }} badge-sm mt-1">
                                                                            @if($dayData['status'] === 'present') ✅
                                                                            @elseif($dayData['status'] === 'late') ⚠️
                                                                            @elseif($dayData['status'] === 'absent') ❌
                                                                            @elseif($dayData['status'] === 'on_leave') 📅
                                                                            @elseif($dayData['status'] === 'holiday') 🎉
                                                                            @endif
                                                                        </span>
                                                                        
                                                                        <!-- شارة مدفوع/غير مدفوع -->
                                                                        @if(in_array($dayData['status'], ['on_leave', 'holiday']))
                                                                            <span class="badge {{ $dayData['is_paid'] ? 'bg-success' : 'bg-secondary' }} badge-sm mt-1" style="font-size: 0.6rem;">
                                                                                {{ $dayData['is_paid'] ? __('hr.Paid') : __('hr.Unpaid') }}
                                                                            </span>
                                                                        @endif
                                                                    @endif
                                                                    
                                                                    <!-- تمييز اليوم الحالي -->
                                                                    @if($dayData['is_today'])
                                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" style="font-size: 0.6rem;">
                                                                            {{ __('hr.Today') }}
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            @else
                                                                <span class="text-muted small">&nbsp;</span>
                                                            @endif
                                                        </td>
                                                    @endfor
                                                </tr>
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- مفتاح الألوان (Legend) -->
                                <div class="d-flex flex-wrap justify-content-center gap-3 mt-4 pt-3 border-top">
                                    <span class="badge bg-success px-3 py-2">
                                        <i class="fas fa-check-circle me-1"></i> {{ __('hr.Present') }}
                                    </span>
                                    <span class="badge bg-warning text-dark px-3 py-2">
                                        <i class="fas fa-exclamation-triangle me-1"></i> {{ __('hr.Late') }}
                                    </span>
                                    <span class="badge bg-danger px-3 py-2">
                                        <i class="fas fa-times-circle me-1"></i> {{ __('hr.Absent') }}
                                    </span>
                                    <span class="badge bg-info px-3 py-2">
                                        <i class="fas fa-umbrella-beach me-1"></i> {{ __('hr.OnLeave') }}
                                    </span>
                                    <span class="badge bg-secondary px-3 py-2">
                                        <i class="fas fa-calendar-star me-1"></i> {{ __('hr.Holiday') }}
                                    </span>
                                    <span class="badge bg-light text-dark border px-3 py-2">
                                        <i class="fas fa-hourglass me-1"></i> {{ __('hr.FutureDate') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- 🔹 نهاية قسم التقويم -->
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge-sm {
        font-size: 0.7rem;
        padding: 0.2rem 0.4rem;
        min-width: 24px;
    }
    .table td {
        vertical-align: middle;
        height: 75px;
    }
    .table td:hover {
        background-color: #f8f9fa !important;
        cursor: default;
    }
    [data-bs-toggle="tooltip"] {
        cursor: help;
    }
    [dir="rtl"] .badge-sm {
        margin-right: 0;
    }
    [dir="rtl"] .start-100 {
        right: 100% !important;
        left: auto !important;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // تفعيل Tooltips Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            trigger: 'hover',
            placement: 'top',
            container: 'body'
        });
    });
});
</script>
@endpush