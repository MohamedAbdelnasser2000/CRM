@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.ManagersAndTeamLeads') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-users-cog me-1"></i> {{ __('hr.ManagersAndTeamLeads') }}
                    </h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('HR.manager.Admins.create', ['locale' => app()->getLocale()]) }}"
                           class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i> {{ __('hr.AddNewManager') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($admins->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('hr.Name') }}</th>
                                        <th>{{ __('hr.Email') }}</th>
                                        <th>{{ __('hr.Phone') }}</th>
                                        <th>{{ __('hr.Role') }}</th>
                                        <th>{{ __('hr.Status') }}</th>
                                        <th>{{ __('hr.Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($admins as $admin)
                                        <tr>
                                            <td>
                                                <strong>{{ $admin->name }}</strong>
                                                @if($admin->avatar)
                                                    <br><img src="{{ Storage::url($admin->avatar) }}" alt="{{ $admin->name }}" class="rounded-circle" width="30" height="30">
                                                @endif
                                            </td>
                                            <td>{{ $admin->email }}</td>
                                            <td>{{ $admin->phone }}</td>
                                            <td>
                                                @foreach($admin->roles as $role)
                                                    <span class="badge bg-info me-1">{{ $role->name }}</span>
                                                @endforeach
                                            </td>
                                            <td>
                                                @if($admin->is_active)
                                                    <span class="badge bg-success">{{ __('hr.Active') }}</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ __('hr.Inactive') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('HR.manager.Admins.show', [$admin->uuid, 'locale' => app()->getLocale()]) }}"
                                                       class="btn btn-outline-primary" title="{{ __('hr.ViewProfile') }}">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('HR.manager.Admins.edit', [$admin->uuid, 'locale' => app()->getLocale()]) }}"
                                                       class="btn btn-outline-warning" title="{{ __('hr.Edit') }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $admins->links() }}
                        </div>
                    @else
                        <p class="text-muted text-center">{{ __('hr.NoManagersFound') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .table tbody tr:hover {
        background-color: #f5f7fb;
        transition: background-color 0.2s ease;
    }
    .badge {
        font-size: 0.85em;
    }
</style>
@endpush

@php
    // تحضير رسالة النجاح المترجمة مسبقاً في PHP
    $successKey = session('success') ? 'hr.' . str_replace(' ', '', ucwords(str_replace('_', ' ', session('success')))) : null;
    $translatedSuccess = $successKey ? __($successKey) : (session('success') ?? null);
@endphp

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    // استخدام المتجه الجاهز من PHP بأمان
    const message = @json($translatedSuccess);
    alert('✅ ' + message);
});
</script>
@endif

@if(session('error'))
@php
    $errorKey = session('error') ? 'hr.' . str_replace(' ', '', ucwords(str_replace('_', ' ', session('error')))) : null;
    $translatedError = $errorKey ? __($errorKey) : (session('error') ?? null);
@endphp
<script>
document.addEventListener('DOMContentLoaded', function() {
    const message = @json($translatedError);
    alert('❌ ' + message);
});
</script>
@endif

@endsection