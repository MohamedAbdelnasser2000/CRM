@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.Admins.index') }}">
            {{ __('hr.ManagersAndTeamLeads') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.ManagerProfile') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-user-tie me-1"></i> {{ __('hr.ManagerProfile') }}: {{ $admin->name }}
                    </h4>
                    <div class="d-flex gap-2">
                        @if($admin->trashed())
                            <span class="badge bg-danger">{{ __('hr.Deleted') }}</span>
                        @endif
                        <a href="{{ route('HR.manager.Admins.edit', [$admin->uuid, 'locale' => app()->getLocale()]) }}"
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i> {{ __('hr.Edit') }}
                        </a>
                        <a href="{{ route('HR.manager.Admins.index', ['locale' => app()->getLocale()]) }}"
                           class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> {{ __('hr.BackToList') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- الصورة الشخصية -->
                        <div class="col-md-3 text-center mb-4 mb-md-0">
                            @if($admin->avatar)
                                <img src="{{ Storage::url($admin->avatar) }}" alt="{{ $admin->name }}"
                                     class="img-fluid rounded-circle border p-1" width="150" height="150"
                                     style="object-fit: cover;">
                            @else
                                <div class="bg-light border rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 150px; height: 150px;">
                                    <i class="fas fa-user fa-4x text-muted"></i>
                                </div>
                            @endif
                            <div class="mt-3">
                                @if($admin->is_active)
                                    <span class="badge bg-success">{{ __('hr.Active') }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ __('hr.Inactive') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- تفاصيل المدير -->
                        <div class="col-md-9">
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>{{ __('hr.FullName') }}:</strong></div>
                                <div class="col-sm-8">{{ $admin->name }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>{{ __('hr.Position') }}:</strong></div>
                                <div class="col-sm-8">{{ $admin->position ?? __('hr.NotSpecified') }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>{{ __('hr.Email') }}:</strong></div>
                                <div class="col-sm-8">{{ $admin->email }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>{{ __('hr.Phone') }}:</strong></div>
                                <div class="col-sm-8">{{ $admin->phone }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>{{ __('hr.Gender') }}:</strong></div>
                                <div class="col-sm-8">
                                    @if($admin->gender === 'male')
                                        {{ __('hr.Male') }}
                                    @elseif($admin->gender === 'female')
                                        {{ __('hr.Female') }}
                                    @else
                                        {{ __('hr.NotSpecified') }}
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>{{ __('hr.Roles') }}:</strong></div>
                                <div class="col-sm-8">
                                    @if($admin->roles->isNotEmpty())
                                        @foreach($admin->roles as $role)
                                            <span class="badge bg-info me-1">{{ $role->name }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">{{ __('hr.NoRolesAssigned') }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>{{ __('hr.CreatedAt') }}:</strong></div>
                                <div class="col-sm-8">
                                    {{ $admin->created_at?->format('d/m/Y H:i') ?? __('hr.NA') }}
                                </div>
                            </div>
                            @if($admin->last_login_at)
                                <div class="row mb-3">
                                    <div class="col-sm-4"><strong>{{ __('hr.LastLogin') }}:</strong></div>
                                    <div class="col-sm-8">
                                        {{ $admin->last_login_at->format('d/m/Y H:i') }}
                                        @if($admin->last_login_ip)
                                            <br><small class="text-muted">IP: {{ $admin->last_login_ip }}</small>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            @if($admin->creator)
                                <div class="row mb-3">
                                    <div class="col-sm-4"><strong>{{ __('hr.CreatedBy') }}:</strong></div>
                                    <div class="col-sm-8">
                                        {{ $admin->creator->name }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- أقسام يرأسها (إن وجدت) -->
                    @if($admin->headedDepartments->isNotEmpty())
                        <hr class="my-4">
                        <h5 class="mb-3"><i class="fas fa-sitemap me-1"></i> {{ __('hr.DepartmentsHeaded') }}</h5>
                        <ul class="list-group">
                            @foreach($admin->headedDepartments as $dept)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $dept->name }}
                                    @if($dept->is_active)
                                        <span class="badge bg-success">{{ __('hr.Active') }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ __('hr.Inactive') }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
 
 
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.card-body .row > div { line-height: 1.6; }
.list-group-item {
    border-radius: 0.375rem !important;
}
</style>
@endpush

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    alert('✅ {{ session('success') }}');
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    alert('❌ {{ session('error') }}');
});
</script>
@endif

@endsection