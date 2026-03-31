@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.holidays.index') }}">{{ __('HR.Holidays') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.HolidayDetails') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                
                <!-- Header Card -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                            {{ __('HR.HolidayDetails') }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('HR.manager.holidays.index') }}" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-list"></i> {{ __('HR.BackToList') }}
                            </a>
                            @if(Auth::guard('admin')->user()->hasPermission('edit_holiday'))
                                <a href="{{ route('HR.manager.holidays.edit', $holiday->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> {{ __('HR.Edit') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Main Details Card -->
                <div class="card">
                    <div class="card-body">
                        
                        <!-- Holiday Name Banner -->
                        <div class="text-center mb-4 pb-3 border-bottom">
                            <h2 class="mb-1 text-primary">{{ $holiday->name_ar }}</h2>
                            <h5 class="text-muted mb-0">{{ $holiday->name_en }}</h5>
                            @if($holiday->is_recurring)
                                <span class="badge bg-success mt-2">
                                    <i class="fas fa-sync-alt me-1"></i> {{ __('HR.RecurringAnnually') }}
                                </span>
                            @endif
                        </div>

                        <!-- Details Grid -->
                        <div class="row">
                            
                            <!-- Column 1: Date Information -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-calendar-day me-2 text-info"></i>
                                            {{ __('HR.DateInformation') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.HolidayDate') }}</th>
                                                <td>
                                                    <strong>{{ $holiday->date->format('Y-m-d') }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.DayName') }}</th>
                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ $holiday->date->translatedFormat('l') }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.HijriDate') }}</th>
                                                <td id="hijriDate">
                                                    <i class="fas fa-moon me-1 text-warning"></i>
                                                    <span>{{ __('HR.Calculating') }}...</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.DaysUntil') }}</th>
                                                <td>
                                                    @php
                                                        $days = $holiday->date->diffInDays(now(), false);
                                                    @endphp
                                                    @if($days > 0)
                                                        <span class="text-success">
                                                            <i class="fas fa-clock me-1"></i>
                                                            {{ __('HR.InDays', ['count' => $days]) }}
                                                        </span>
                                                    @elseif($days == 0)
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-star me-1"></i> {{ __('HR.Today') }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">
                                                            <i class="fas fa-history me-1"></i>
                                                            {{ __('HR.DaysAgo', ['count' => abs($days)]) }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 2: Status & Settings -->
                            <div class="col-lg-6">
                                <div class="card bg-light border-0 mb-3">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">
                                            <i class="fas fa-cog me-2 text-secondary"></i>
                                            {{ __('HR.Settings') }}
                                        </h5>
                                        
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="40%" class="text-muted">{{ __('HR.IsRecurring') }}</th>
                                                <td>
                                                    @if($holiday->is_recurring)
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check me-1"></i> {{ __('HR.Yes') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            <i class="fas fa-times me-1"></i> {{ __('HR.No') }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">{{ __('HR.Status') }}</th>
                                                <td>
                                                    @if($holiday->date->isFuture())
                                                        <span class="badge bg-info">
                                                            <i class="fas fa-hourglass-start me-1"></i> {{ __('HR.Upcoming') }}
                                                        </span>
                                                    @elseif($holiday->date->isToday())
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-star me-1"></i> {{ __('HR.Ongoing') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            <i class="fas fa-check me-1"></i> {{ __('HR.Passed') }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Column 3: Notes (Full Width) -->
                            <div class="col-12">
                                @if($holiday->notes)
                                    <div class="card bg-light border-0">
                                        <div class="card-body">
                                            <h5 class="card-title mb-3">
                                                <i class="fas fa-sticky-note me-2 text-warning"></i>
                                                {{ __('HR.Notes') }}
                                            </h5>
                                            <p class="card-text mb-0" style="white-space: pre-wrap;">
                                                {{ $holiday->notes }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>

                        </div>

                        <!-- System Information -->
                        <div class="row mt-4 pt-3 border-top">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <i class="fas fa-plus-circle me-1"></i>
                                    <strong>{{ __('HR.CreatedAt') }}:</strong> 
                                    {{ $holiday->created_at->format('Y-m-d H:i') }}
                                </small>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <small class="text-muted">
                                    <i class="fas fa-edit me-1"></i>
                                    <strong>{{ __('HR.UpdatedAt') }}:</strong> 
                                    {{ $holiday->updated_at->format('Y-m-d H:i') }}
                                </small>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-center mt-4">
                    @if(Auth::guard('admin')->user()->hasPermission('edit_holiday'))
                        <a href="{{ route('HR.manager.holidays.edit', $holiday->id) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit"></i> {{ __('HR.EditHoliday') }}
                        </a>
                    @endif
                    @if(Auth::guard('admin')->user()->hasPermission('delete_holiday'))
                        <form action="{{ route('HR.manager.holidays.destroy', $holiday->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> {{ __('HR.DeleteHoliday') }}
                            </button>
                        </form>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // === حساب التاريخ الهجري (تقريبي للعرض) ===
    function calculateHijri() {
        const dateStr = "{{ $holiday->date->format('Y-m-d') }}";
        const date = new Date(dateStr);
        
        // حساب تقريبي (للإنتاج استخدم hijri.js)
        const hijriYear = Math.floor((date.getFullYear() - 622) * 1.03);
        const hijriMonths = ['محرم', 'صفر', 'ربيع الأول', 'ربيع الثاني', 'جمادى الأولى', 'جمادى الآخرة', 
                            'رجب', 'شعبان', 'رمضان', 'شوال', 'ذو القعدة', 'ذو الحجة'];
        const hijriMonth = hijriMonths[date.getMonth()];
        const hijriDay = date.getDate();
        
        const hijriElement = document.getElementById('hijriDate');
        if (hijriElement) {
            hijriElement.innerHTML = `
                <i class="fas fa-moon me-1 text-warning"></i>
                ${hijriDay} ${hijriMonth} ${hijriYear} هـ
            `;
        }
    }
    
    // تنفيذ الحساب
    calculateHijri();

    // === تأكيد الحذف ===
    window.confirmDelete = function() {
        const holidayName = "{{ $holiday->name_ar }}";
        return confirm(
            "{{ __('HR.ConfirmDelete') }}\n\n" + 
            holidayName + "\n\n" + 
            "{{ __('HR.AreYouSure') }}"
        );
    };

    // === اختصارات لوحة المفاتيح ===
    document.addEventListener('keydown', function(e) {
        // E للتعديل
        if (e.key.toLowerCase() === 'e' && !e.ctrlKey && !e.metaKey) {
            const editBtn = document.querySelector('a[href*="/edit"]');
            if (editBtn) {
                e.preventDefault();
                editBtn.click();
            }
        }
        // Delete للحذف (مع تأكيد)
        if (e.key.toLowerCase() === 'd' && !e.ctrlKey && !e.metaKey) {
            const deleteBtn = document.querySelector('button[type="submit"]');
            if (deleteBtn && confirmDelete()) {
                e.preventDefault();
                deleteBtn.closest('form').submit();
            }
        }
        // Escape للرجوع
        if (e.key === 'Escape') {
            e.preventDefault();
            window.location.href = "{{ route('HR.manager.holidays.index') }}";
        }
    });
});
</script>
@endpush