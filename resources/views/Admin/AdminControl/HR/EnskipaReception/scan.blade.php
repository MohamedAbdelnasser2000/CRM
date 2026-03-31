@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.ReceptionAttendance') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-qrcode me-1"></i> {{ __('hr.ScanQRAttendance') }}
                    </h4>
                    <button id="btn-new-scan" class="btn btn-outline-primary btn-sm d-none">
                        <i class="fas fa-camera me-1"></i> {{ __('hr.NewScan') }}
                    </button>
                </div>

                <div class="card-body">
                    <div id="camera-section" class="text-center">
                        <video id="video" autoplay playsinline style="width: 100%; max-width: 400px; border: 2px solid #007bff; border-radius: 10px; background: #000;"></video>
                        <div id="result" class="mt-3 text-muted">
                            {{ __('hr.PointCameraAtQR') }}
                        </div>
                    </div>

                    <div id="staff-info" class="d-none mt-4" data-staff-id="">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0" id="staff-name"></h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>{{ __('hr.EmployeeNumber') }}:</strong> <span id="staff-number" class="text-primary"></span></p>
                                        <p><strong>{{ __('hr.Department') }}:</strong> <span id="staff-department"></span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>{{ __('hr.Position') }}:</strong> <span id="staff-position"></span></p>
                                        <p><strong>{{ __('hr.Status') }}:</strong> <span id="attendance-status-badge"></span></p>
                                    </div>
                                </div>
                                
                                <div id="attendance-details" class="mt-3"></div>
                                
                                <div class="d-flex justify-content-center gap-2 mt-3">
                                    <button id="btn-check-in" class="btn btn-success">
                                        <i class="fas fa-sign-in-alt me-1"></i> {{ __('hr.CheckIn') }}
                                    </button>
                                    <button id="btn-check-out" class="btn btn-danger">
                                        <i class="fas fa-sign-out-alt me-1"></i> {{ __('hr.CheckOut') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let scanning = true;
    const video = document.getElementById('video');
    const canvas = document.createElement('canvas');
    
    // ✅ إضافة willReadFrequently: true لتجنب تحذير Canvas2D
    const ctx = canvas.getContext('2d', { willReadFrequently: true });

    // طلب إذن الوصول إلى الكاميرا
    navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
        .then(stream => {
            video.srcObject = stream;
            tick(); // بدء المسح بعد تحميل الفيديو
        })
        .catch(err => {
            document.getElementById('result').innerHTML = '<span class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i> {{ __("hr.CameraAccessDenied") }}</span>';
            console.error('Camera error:', err);
        });

    function tick() {
        if (!scanning || video.readyState !== video.HAVE_ENOUGH_DATA) {
            requestAnimationFrame(tick);
            return;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const code = jsQR(imageData.data, imageData.width, imageData.height);

        if (code) {
            scanning = false;
            processQrCode(code.data);
        }

        requestAnimationFrame(tick);
    }

    // ✅ دالة مساعدة للتحقق من أن الاستجابة JSON قبل معالجتها
    async function fetchJson(response) {
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            const text = await response.text();
            console.error('Server returned non-JSON:', text.substring(0, 300));
            throw new Error('استجابة غير صالحة من السيرفر');
        }
        return response.json();
    }

    function processQrCode(employeeNumber) {
        fetch("{{ route('HR.manager.reception.verify') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({ employee_number: employeeNumber })
        })
        .then(async response => {
            if (response.redirected) {
                window.location.href = response.url;
                return;
            }
            if (!response.ok) {
                const errorData = await fetchJson(response).catch(() => ({}));
                throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            }
            return fetchJson(response);
        })
        .then(data => {
            if (data?.success) {
                showStaffInfo(data.staff, data.attendance);
            } else {
                showError(data?.message || '{{ __("hr.UnknownError") }}');
                setTimeout(() => { scanning = true; }, 3000);
            }
        })
        .catch(err => {
            console.error('❌ Verify error:', err);
            showError('⚠️ ' + (err.message || '{{ __("hr.NetworkError") }}'));
            setTimeout(() => { scanning = true; }, 3000);
        });
    }

    function showStaffInfo(staff, attendance) {
        document.getElementById('staff-name').textContent = staff.name;
        document.getElementById('staff-number').textContent = staff.employee_number;
        document.getElementById('staff-department').textContent = staff.department || '{{ __("hr.NotAssigned") }}';
        document.getElementById('staff-position').textContent = staff.position || '{{ __("hr.NotAssigned") }}';

        // تحديث حالة الحضور
        let statusHtml = '';
        let badgeClass = 'badge bg-secondary';
        
        if (attendance.check_in_time && attendance.check_out_time) {
            statusHtml = `<p class="text-success"><i class="fas fa-check-circle me-1"></i> {{ __("hr.CheckedInAndOut") }}</p>`;
            badgeClass = 'badge bg-success';
        } else if (attendance.check_in_time) {
            statusHtml = `<p class="text-info"><i class="fas fa-sign-in-alt me-1"></i> {{ __("hr.CheckedIn") }}: ${attendance.check_in_time}</p>`;
            badgeClass = 'badge bg-info';
        } else if (attendance.status === 'on_leave') {
            statusHtml = `<p class="text-warning"><i class="fas fa-umbrella-beach me-1"></i> {{ __("hr.OnLeaveToday") }}</p>`;
            badgeClass = 'badge bg-warning';
        } else {
            statusHtml = `<p class="text-muted"><i class="fas fa-clock me-1"></i> {{ __("hr.NotCheckedIn") }}</p>`;
            badgeClass = 'badge bg-secondary';
        }

        document.getElementById('attendance-status-badge').innerHTML = `<span class="${badgeClass}">${attendance.status || '{{ __("hr.Absent") }}'}</span>`;
        document.getElementById('attendance-details').innerHTML = statusHtml;

        // حفظ ID الموظف في البيانات
        document.getElementById('staff-info').dataset.staffId = staff.id;

        document.getElementById('staff-info').classList.remove('d-none');
        document.getElementById('camera-section').classList.add('d-none');
        document.getElementById('btn-new-scan').classList.remove('d-none');
    }

    function showError(message) {
        document.getElementById('result').innerHTML = `<span class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i> ${message}</span>`;
    }

    // ✅ زر Check-In مع معالجة أخطاء محسّنة
    document.getElementById('btn-check-in')?.addEventListener('click', function() {
        const staffId = document.getElementById('staff-info')?.dataset?.staffId;
        if (!staffId) {
            alert('{{ __("hr.NoStaffSelected") }}');
            return;
        }

        fetch("{{ route('HR.manager.reception.check-in', ['locale' => app()->getLocale()]) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({ staff_id: staffId })
        })
        .then(async response => {
            if (!response.ok) {
                const errorData = await fetchJson(response).catch(() => ({}));
                throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            }
            return fetchJson(response);
        })
        .then(data => {
            if (data?.success) {
                alert('{{ __("hr.Success") }}: ' + data.message);
                location.reload();
            } else {
                alert('{{ __("hr.Error") }}: ' + (data?.message || 'خطأ غير معروف'));
            }
        })
        .catch(err => {
            console.error('❌ Check-in error:', err);
            alert('⚠️ ' + (err.message || '{{ __("hr.NetworkError") }}'));
        });
    });

    // ✅ زر Check-Out مع معالجة أخطاء محسّنة
    document.getElementById('btn-check-out')?.addEventListener('click', function() {
        const staffId = document.getElementById('staff-info')?.dataset?.staffId;
        if (!staffId) {
            alert('{{ __("hr.NoStaffSelected") }}');
            return;
        }

        fetch("{{ route('HR.manager.reception.check-out', ['locale' => app()->getLocale()]) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({ staff_id: staffId })
        })
        .then(async response => {
            if (!response.ok) {
                const errorData = await fetchJson(response).catch(() => ({}));
                throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            }
            return fetchJson(response);
        })
        .then(data => {
            if (data?.success) {
                alert('{{ __("hr.Success") }}: ' + data.message);
                location.reload();
            } else {
                alert('{{ __("hr.Error") }}: ' + (data?.message || 'خطأ غير معروف'));
            }
        })
        .catch(err => {
            console.error('❌ Check-out error:', err);
            alert('⚠️ ' + (err.message || '{{ __("hr.NetworkError") }}'));
        });
    });

    // زر مسح جديد
    document.getElementById('btn-new-scan')?.addEventListener('click', function() {
        document.getElementById('staff-info').classList.add('d-none');
        document.getElementById('camera-section').classList.remove('d-none');
        document.getElementById('btn-new-scan').classList.add('d-none');
        scanning = true;
        tick();
    });
});
</script>
@endpush
@endsection