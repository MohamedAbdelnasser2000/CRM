@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('HR.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.permissions.index', ['locale' => app()->getLocale()]) }}">
            {{ __('Permissions.Permissions') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('Permissions.ViewPermission') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-shield-alt me-1"></i> {{ __('Permissions.PermissionDetails') }}
                    </h4>
                    <div class="d-flex gap-2">
                        @if(auth('admin')->user()->is_super_admin)
                            <a href="{{ route('HR.manager.permissions.edit', [$permission->id, 'locale' => app()->getLocale()]) }}"
                               class="btn btn-warning">
                                <i class="fas fa-edit me-1"></i> {{ __('General.Edit') }}
                            </a>
                        @endif
                        <a href="{{ route('HR.manager.permissions.index', ['locale' => app()->getLocale()]) }}"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> {{ __('General.BackToList') }}
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>{{ __('Permissions.Name') }}:</strong>
                            <p class="mt-1">{{ $permission->name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>{{ __('Permissions.Slug') }}:</strong>
                            <p class="mt-1"><code>{{ $permission->slug }}</code></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>{{ __('Permissions.Module') }}:</strong>
                            <p class="mt-1">
                                @if($permission->module)
                                    <span class="badge bg-secondary">{{ __($permission->module) }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-12 mb-3">
                            <strong>{{ __('Permissions.Description') }}:</strong>
                            <p class="mt-1">
                                {{ $permission->description ?? '—' }}
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>{{ __('General.CreatedAt') }}:</strong>
                            <p class="mt-1">{{ $permission->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>{{ __('General.UpdatedAt') }}:</strong>
                            <p class="mt-1">{{ $permission->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
code {
    background-color: #f1f3f5;
    padding: 0.15rem 0.3rem;
    border-radius: 0.25rem;
    font-size: 0.9em;
}
</style>
@endpush

@endsection