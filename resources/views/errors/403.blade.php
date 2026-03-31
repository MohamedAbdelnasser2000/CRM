@extends('layouts.Dashboard')

@section('title', __('Access Denied'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card border-warning shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0">{{ __('Access Restricted') }}</h4>
                            <small>{{ __('Security Policy Violation') }}</small>
                        </div>
                    </div>
                </div>
                
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-user-lock fa-4x text-warning"></i>
                    </div>
                    
                    <h2 class="mb-3">{{ __('You don\'t have permission to access this page') }}</h2>
                    <p class="text-muted mb-4">
                        {{ __('Your current role does not have the required permissions to view this content.') }}
                    </p>

                    {{-- ✅ عرض الصلاحية المطلوبة --}}
                    @if(isset($requiredPermission) && $requiredPermission)
                    <div class="alert alert-warning border border-warning d-inline-block mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-key me-2"></i>
                            <div class="text-start">
                                <strong>{{ __('Required Permission:') }}</strong>
                                <br>
                                <code class="bg-dark text-warning px-2 py-1 rounded">{{ $requiredPermission }}</code>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- ✅ عرض صلاحيات المستخدم الحالية --}}
                    @if(isset($userPermissions) && $userPermissions->count() > 0)
                    <div class="alert alert-info border d-inline-block mb-4">
                        <div class="text-start">
                            <strong><i class="fas fa-shield-alt me-2"></i>{{ __('Your Current Permissions:') }}</strong>
                            <br>
                            <small class="text-muted">{{ __('You have :count permissions', ['count' => $userPermissions->count()]) }}</small>
                            <div class="mt-2" style="max-height: 150px; overflow-y: auto;">
                                @foreach($userPermissions->take(10) as $permission)
                                    <span class="badge bg-secondary me-1 mb-1">{{ $permission }}</span>
                                @endforeach
                                @if($userPermissions->count() > 10)
                                    <span class="badge bg-info">+{{ $userPermissions->count() - 10 }} more</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- ✅ عرض دور المستخدم الحالي --}}
                    @if(isset($currentUserRole) && $currentUserRole)
                    <div class="alert alert-light border d-inline-block mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-user-tag me-2 text-primary"></i>
                            <div class="text-start">
                                <strong>{{ __('Your Role:') }}</strong>
                                <br>
                                <span class="badge bg-primary">{{ __($currentUserRole) }}</span>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- ✅ رسالة التسجيل الأمني --}}
                    <div class="alert alert-light border border-warning d-inline-block">
                        <i class="fas fa-shield-alt me-2"></i>
                        {{ __('This action has been logged for security purposes') }}
                    </div>
                </div>
                
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> {{ __('Go Back') }}
                        </a>

                        @if(auth()->guard('admin')->check())
                        <a href="" class="btn btn-outline-primary">
                            <i class="fas fa-tachometer-alt me-1"></i> {{ __('Dashboard') }}
                        </a>
                        @endif
                        
                        <a href="{{ route('error.403') }}" class="btn btn-warning">
                            <i class="fas fa-home me-1"></i> {{ __('Home') }}
                        </a>
                    </div>
                </div>
            </div>
            
            {{-- ✅ قسم طلب الصلاحية --}}
            <div class="mt-4 p-4 bg-light rounded border">
                <div class="d-flex">
                    <i class="fas fa-info-circle text-info me-3 mt-1 fa-2x"></i>
                    <div class="flex-grow-1">
                        <h5 class="mb-2">{{ __('Need Access?') }}</h5>
                        <p class="text-muted mb-3">
                            {{ __('Contact your system administrator to request appropriate permissions for this section.') }}
                        </p>
                        
                        @if(isset($requiredPermission) && $requiredPermission)
                        <div class="card bg-white border mb-3">
                            <div class="card-body py-2">
                                <h6 class="mb-2">{{ __('Request Details:') }}</h6>
                                <ul class="mb-0 small text-muted">
                                    <li><strong>{{ __('Permission Needed:') }}</strong> <code>{{ $requiredPermission }}</code></li>
                                    <li><strong>{{ __('Current Role:') }}</strong> {{ __($currentUserRole ?? 'N/A') }}</li>
                                    <li><strong>{{ __('Requested URL:') }}</strong> <code class="text-break">{{ $requestedUrl ?? url()->previous() }}</code></li>
                                </ul>
                            </div>
                        </div>
                        @endif

                        <div class="d-flex gap-2 flex-wrap">
                            <a href="mailto:admin@example.com?subject={{ urlencode('Permission Request: ' . ($requiredPermission ?? 'Access Request')) }}&body={{ urlencode('I need access to: ' . ($requestedUrl ?? url()->previous()) . '\n\nRequired Permission: ' . ($requiredPermission ?? 'Unknown') . '\n\nMy Role: ' . ($currentUserRole ?? 'Unknown')) }}" 
                               class="btn btn-outline-info">
                                <i class="fas fa-envelope me-1"></i> {{ __('Contact Admin') }}
                            </a>
                            
                            @if(auth()->guard('admin')->check())
                            <button type="button" class="btn btn-outline-success" onclick="copyPermissionDetails()">
                                <i class="fas fa-copy me-1"></i> {{ __('Copy Details') }}
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ✅ جدول الصلاحيات المطلوبة حسب القسم --}}
            <div class="mt-4 card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="fas fa-list-check me-2"></i>
                        {{ __('Common Permissions by Section') }}
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>{{ __('Section') }}</th>
                                    <th>{{ __('Required Permission') }}</th>
                                    <th>{{ __('Role') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ __('Student Installments') }}</td>
                                    <td><code>view_student_payments</code></td>
                                    <td><span class="badge bg-info">Accounting</span></td>
                                </tr>
                                <tr>
                                    <td>{{ __('Course Management') }}</td>
                                    <td><code>manage_courses</code></td>
                                    <td><span class="badge bg-primary">Course Manager</span></td>
                                </tr>
                                <tr>
                                    <td>{{ __('HR Management') }}</td>
                                    <td><code>access_hr_dashboard</code></td>
                                    <td><span class="badge bg-success">HR Manager</span></td>
                                </tr>
                                <tr>
                                    <td>{{ __('Sales Reports') }}</td>
                                    <td><code>view_sales_reports</code></td>
                                    <td><span class="badge bg-warning text-dark">Sales Manager</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.card {
    border-radius: 12px;
    overflow: hidden;
}
.card-header {
    border-bottom: 2px solid #ffe69c;
}
.btn-warning {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #000;
}
.btn-warning:hover {
    background-color: #e0a800;
    border-color: #d39e00;
    color: #000;
}
code {
    font-size: 0.9em;
    background-color: #f8f9fa;
    padding: 2px 6px;
    border-radius: 4px;
}
.alert {
    border-radius: 8px;
}
</style>
@endpush

@push('scripts')
<script>
// ✅ نسخ تفاصيل الصلاحية للحافظة
function copyPermissionDetails() {
    const requiredPermission = '{{ $requiredPermission ?? 'N/A' }}';
    const currentRole = '{{ $currentUserRole ?? 'N/A' }}';
    const requestedUrl = '{{ $requestedUrl ?? url()->previous() }}';
    
    const text = `Permission Request Details:
========================
Required Permission: ${requiredPermission}
Current Role: ${currentRole}
Requested URL: ${requestedUrl}
Time: ${new Date().toLocaleString()}
`;
    
    navigator.clipboard.writeText(text).then(() => {
        // عرض رسالة نجاح
        const btn = event.target.closest('button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check me-1"></i> {{ __("Copied!") }}';
        btn.classList.remove('btn-outline-success');
        btn.classList.add('btn-success');
        
        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-success');
        }, 2000);
    }).catch(err => {
        alert('{{ __("Failed to copy details. Please copy manually.") }}');
        console.error('Copy failed:', err);
    });
}

// ✅ تسجيل محاولة الوصول في Console (للتطوير)
console.warn('⚠️ Access Denied:', {
    requiredPermission: '{{ $requiredPermission ?? 'N/A' }}',
    currentRole: '{{ $currentUserRole ?? 'N/A' }}',
    requestedUrl: '{{ $requestedUrl ?? url()->previous() }}',
    timestamp: new Date().toISOString()
});
</script>
@endpush