@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Permissions.Permissions') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-shield-alt me-1"></i> {{ __('Permissions.ManagePermissions') }}
                    </h4>
                    <div class="d-flex gap-2">
                        @if(auth('admin')->user()->is_super_admin)
                            <a href="{{ route('HR.manager.permissions.create', ['locale' => app()->getLocale()]) }}"
                               class="btn btn-primary">
                                <i class="fas fa-plus-circle me-1"></i> {{ __('Permissions.AddNewPermission') }}
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if($permissions->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('Permissions.Name') }}</th>
                                        <th>{{ __('Permissions.Slug') }}</th>
                                        <th>{{ __('Permissions.Module') }}</th>
                                        <th>{{ __('Permissions.Description') }}</th>
                                        <th>{{ __('Permissions.Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($permissions as $permission)
                                        <tr>
                                            <td><strong>{{ $permission->name }}</strong></td>
                                            <td><code>{{ $permission->slug }}</code></td>
                                            <td>
                                                @if($permission->module)
                                                    <span class="badge bg-secondary">{{$permission->module}}</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $permission->description ?? '—' }}
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('HR.manager.permissions.show', [$permission->id, 'locale' => app()->getLocale()]) }}"
                                                       class="btn btn-outline-info" title="{{ __('General.View') }}">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @if(auth('admin')->user()->is_super_admin)
                                                        <a href="{{ route('HR.manager.permissions.edit', [$permission->id, 'locale' => app()->getLocale()]) }}"
                                                           class="btn btn-outline-warning" title="{{ __('General.Edit') }}">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('HR.manager.permissions.destroy', [$permission->id, 'locale' => app()->getLocale()]) }}"
                                                              method="POST" class="d-inline"
                                                              onsubmit="return confirm('{{ __('Permissions.ConfirmDelete', ['name' => $permission->name]) }}');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger" title="{{ __('General.Delete') }}">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $permissions->links('pagination::bootstrap-5') }}
                        </div>
                    @else
                        <p class="text-muted text-center">{{ __('Permissions.NoPermissionsFound') }}</p>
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
    code {
        background-color: #f1f3f5;
        padding: 0.1rem 0.3rem;
        border-radius: 0.25rem;
        font-size: 0.9em;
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