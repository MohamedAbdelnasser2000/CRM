{{-- resources/views/Admin/AdminControl/CustomerServices/Students/index.blade.php --}}

@extends('layouts.Dashboard')

@section('title', __('Students Management'))

@section('breadcrumbs')
<li class="breadcrumb-item">
    <a href="{{ route('customer-services.dashboard') }}" class="text-decoration-none text-primary">
        <i class="fas fa-home me-1"></i>{{ __('Dashboard') }}
    </a>
</li>
<li class="breadcrumb-item active">
    <i class="fas fa-user-graduate me-1 text-success"></i>{{ __('Students Management') }}
</li>
@endsection

@section('content')
<div class="container-fluid px-0 px-md-3">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <i class="fas fa-user-graduate me-2 text-primary"></i>{{ __('Students Management') }}
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('customer-services.students.export', request()->query()) }}" 
               class="btn btn-outline-success" 
               onclick="return confirm('{{ __('Export students list to Excel?') }}')">
                <i class="fas fa-file-excel me-1"></i>{{ __('Export') }}
            </a>
            <button type="button" class="btn btn-outline-primary" onclick="location.reload()">
                <i class="fas fa-sync-alt me-1"></i>{{ __('Refresh') }}
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-lg bg-primary rounded-circle text-white">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">{{ __('Total Students') }}</h6>
                            <h3 class="fw-bold mb-0">{{ number_format($stats['total'] ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-lg bg-success rounded-circle text-white">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">{{ __('Paid') }}</h6>
                            <h3 class="fw-bold mb-0">{{ number_format($stats['paid'] ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-lg bg-warning rounded-circle text-white">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">{{ __('Partial') }}</h6>
                            <h3 class="fw-bold mb-0">{{ number_format($stats['partial'] ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar avatar-lg bg-danger rounded-circle text-white">
                                <i class="fas fa-times-circle"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">{{ __('Unpaid') }}</h6>
                            <h3 class="fw-bold mb-0">{{ number_format($stats['unpaid'] ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-filter me-2 text-primary"></i>{{ __('Filters') }}
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('customer-services.students.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">{{ __('Search') }}</label>
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="{{ __('Name, Email, Phone...') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Payment Status') }}</label>
                    <select class="form-select" name="payment_status">
                        <option value="">{{ __('All') }}</option>
                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>{{ __('Paid') }}</option>
                        <option value="partial" {{ request('payment_status') == 'partial' ? 'selected' : '' }}>{{ __('Partial') }}</option>
                        <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>{{ __('Unpaid') }}</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Enrollment Status') }}</label>
                    <select class="form-select" name="enrollment_status">
                        <option value="">{{ __('All') }}</option>
                        <option value="active" {{ request('enrollment_status') == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="pending" {{ request('enrollment_status') == 'pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                        <option value="suspended" {{ request('enrollment_status') == 'suspended' ? 'selected' : '' }}>{{ __('Suspended') }}</option>
                        <option value="completed" {{ request('enrollment_status') == 'completed' ? 'selected' : '' }}>{{ __('Completed') }}</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('From Date') }}</label>
                    <input type="date" 
                           class="form-control" 
                           name="date_from" 
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('To Date') }}</label>
                    <input type="date" 
                           class="form-control" 
                           name="date_to" 
                           value="{{ request('date_to') }}">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
            @if(request()->hasAny(['search', 'payment_status', 'enrollment_status', 'date_from', 'date_to']))
            <div class="mt-3">
                <a href="{{ route('customer-services.students.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times me-1"></i>{{ __('Clear Filters') }}
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Students Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-list me-2 text-primary"></i>{{ __('Students List') }}
            </h6>
            <span class="badge bg-primary">
                {{ $students->total() }} {{ __('Records') }}
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">{{ __('#') }}</th>
                            <th>{{ __('Student Info') }}</th>
                            <th>{{ __('Contact') }}</th>
                            <th>{{ __('Course') }}</th>
                            <th>{{ __('Payment') }}</th>
                            <th>{{ __('Enrollment') }}</th>
                            <th>{{ __('Converted Date') }}</th>
                            <th class="text-center">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                        <tr>
                            <td class="ps-4">{{ $students->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-primary rounded-circle text-white me-2">
                                        {{ strtoupper(substr($student->full_name ?? '', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $student->full_name ?? __('Unknown') }}</div>
                                        <small class="text-muted">
                                            ID: {{ substr($student->id, 0, 8) }}...
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <div><i class="fas fa-phone me-1 text-muted"></i>{{ $student->phone ?? '-' }}</div>
                                    <div><i class="fas fa-envelope me-1 text-muted"></i>{{ $student->email ?? '-' }}</div>
                                </div>
                            </td>
                            <td>
                                @if($student->enrollments->first()?->courseInstance)
                                    <div class="small">
                                        <div class="fw-bold">
                                            {{ app()->getLocale() == 'ar' 
                                                ? ($student->enrollments->first()->courseInstance->course->title_ar ?? $student->enrollments->first()->courseInstance->course->title_en)
                                                : ($student->enrollments->first()->courseInstance->course->title_en ?? $student->enrollments->first()->courseInstance->course->title_ar)
                                            }}
                                        </div>
                                        @if($student->enrollments->first()->courseInstance->start_date)
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($student->enrollments->first()->courseInstance->start_date)->format('d M Y') }}
                                            </small>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">{{ __('No Enrollment') }}</span>
                                @endif
                            </td>
                            <td>
                                @if($student->enrollments->first())
                                    @php
                                        $paymentStatus = $student->enrollments->first()->payment_status;
                                        $badgeClass = match($paymentStatus) {
                                            'paid' => 'success',
                                            'partial' => 'warning',
                                            'unpaid' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">
                                        {{ __($paymentStatus) }}
                                    </span>
                                    @if($student->enrollments->first()->paid_amount > 0)
                                        <div class="small text-muted mt-1">
                                            {{ number_format($student->enrollments->first()->paid_amount, 2) }} EGP
                                        </div>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">{{ __('No Data') }}</span>
                                @endif
                            </td>
                            <td>
                                @if($student->enrollments->first())
                                    @php
                                        $enrollmentStatus = $student->enrollments->first()->enrollment_status;
                                        $badgeClass = match($enrollmentStatus) {
                                            'active' => 'success',
                                            'pending' => 'warning',
                                            'suspended' => 'danger',
                                            'completed' => 'info',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">
                                        {{ __($enrollmentStatus) }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">{{ __('No Data') }}</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $student->created_at->format('d M Y') }}
                                    <br>
                                    {{ $student->created_at->format('H:i') }}
                                </small>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    {{-- زر العرض --}}
                                    <a href="{{ route('customer-services.students.show', $student->id) }}" 
                                       class="btn btn-outline-primary" 
                                       title="{{ __('View Details') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    {{-- زر الواتساب مع دعم الجوال --}}
                                    @if($student->phone)
                                        @php
                                            // تنسيق رقم الهاتف ليناسب رابط واتساب
                                            $phone = preg_replace('/[^0-9+]/', '', $student->phone);
                                            if (str_starts_with($phone, '0')) {
                                                $phone = '20' . substr($phone, 1); // إضافة كود مصر 20
                                            }
                                            $phone = ltrim($phone, '+'); // إزالة + إن وجدت
                                        @endphp
                                        <a href="#" 
                                           onclick="return openWhatsApp('{{ $phone }}', '{{ addslashes($student->full_name ?? '') }}')" 
                                           class="btn btn-outline-success" 
                                           title="{{ __('Contact via WhatsApp') }}">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                    @else
                                        <button type="button" 
                                                class="btn btn-outline-secondary" 
                                                title="{{ __('No Phone') }}" 
                                                disabled>
                                            <i class="fab fa-whatsapp"></i>
                                        </button>
                                    @endif
                                    
                                    {{-- زر التفعيل/الإيقاف --}}
                                    <button type="button" 
                                            class="btn btn-outline-{{ $student->is_active ? 'warning' : 'success' }}" 
                                            title="{{ $student->is_active ? __('Deactivate') : __('Activate') }}"
                                            onclick="toggleStudentStatus('{{ $student->id }}', {{ $student->is_active ? 0 : 1 }})">
                                        <i class="fas fa-{{ $student->is_active ? 'ban' : 'check' }}"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">{{ __('No students found') }}</h5>
                                <p class="text-muted">{{ __('Try adjusting your search or filters') }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($students->hasPages())
        <div class="card-footer bg-transparent">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    {{ __('Showing') }} 
                    <strong>{{ $students->firstItem() }}</strong> 
                    {{ __('to') }} 
                    <strong>{{ $students->lastItem() }}</strong> 
                    {{ __('of') }} 
                    <strong>{{ $students->total() }}</strong> 
                    {{ __('entries') }}
                </div>
                <div>
                    {{ $students->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Status Toggle Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form id="statusForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h6 class="modal-title">{{ __('Confirm Action') }}</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="is_active" id="statusInput" value="1">
                    <p id="statusMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Confirm') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.avatar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 0.875rem;
}
.avatar-lg {
    width: 48px;
    height: 48px;
    font-size: 1.25rem;
}
.table > :not(caption) > * > * {
    padding: 1rem 0.75rem;
}
.badge {
    font-weight: 500;
    padding: 0.35em 0.65em;
}
</style>
@endpush

@push('scripts')
<script>
/**
 * فتح واتساب مع دعم الجوال: يحاول فتح التطبيق أولاً، ثم الويب كاحتياطي
 * @param {string} phone - رقم الهاتف بالصيغة الدولية (بدون +)
 * @param {string} studentName - اسم الطالب (اختياري للرسالة المبدئية)
 */
function openWhatsApp(phone, studentName = '') {
    // تنظيف الرقم للتأكد من صيغته
    phone = phone.replace(/[^0-9]/g, '');
    
    // رسالة مسبقة الصياغة (اختياري)
    const message = studentName 
        ? encodeURIComponent(`مرحباً ${studentName}، معك فريق الدعم من إنسكيبا 🤝`)
        : encodeURIComponent('مرحباً، معك فريق الدعم من إنسكيبا 🤝');
    
    const whatsappWeb = `https://wa.me/${phone}?text=${message}`;
    const whatsappApp = `whatsapp://send?phone=${phone}&text=${message}`;
    
    const ua = navigator.userAgent || navigator.vendor || window.opera;
    const isMobile = /android|iphone|ipad|ipod/i.test(ua);
    
    // تأكيد بسيط قبل الفتح
    if (!confirm(`{{ __("Open WhatsApp to contact") }} ${studentName || ''}?`.trim())) {
        return false;
    }
    
    if (isMobile) {
        // محاولة فتح التطبيق أولاً
        window.location.href = whatsappApp;
        
        // إذا فشل الفتح (التطبيق غير مثبت)، افتح الويب بعد 2 ثانية
        setTimeout(() => {
            window.open(whatsappWeb, '_blank');
        }, 2000);
    } else {
        // على الكمبيوتر: افتح واتساب ويب مباشرة
        window.open(whatsappWeb, '_blank');
    }
    
    return false; // منع السلوك الافتراضي للرابط
}

function toggleStudentStatus(studentId, newStatus) {
    const modal = new bootstrap.Modal(document.getElementById('statusModal'));
    const form = document.getElementById('statusForm');
    const statusInput = document.getElementById('statusInput');
    const statusMessage = document.getElementById('statusMessage');
    
    form.action = `/admin/customer-services/students/${studentId}/status`;
    statusInput.value = newStatus;
    
    if (newStatus == 1) {
        statusMessage.innerHTML = '<i class="fas fa-check-circle text-success me-2"></i>{{ __("Are you sure you want to activate this student?") }}';
    } else {
        statusMessage.innerHTML = '<i class="fas fa-exclamation-triangle text-warning me-2"></i>{{ __("Are you sure you want to deactivate this student? This will suspend active enrollments.") }}';
    }
    
    modal.show();
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
</script>
@endpush