@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('HR.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('Roles.RolesManagement') }}</li>
@endsection

@section('content')
@php
    $user = auth('admin')->user();
@endphp

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-user-tag me-1"></i> {{ __('Roles.ManageRoles') }}
                    </h4>
                    @if($user->hasPermission('create_role'))
                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                            <i class="fas fa-plus-circle me-1"></i> {{ __('Roles.CreateNewRole') }}
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @if($roles->isEmpty())
                        <p class="text-muted text-center">{{ __('Roles.NoRolesFound') }}</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('Roles.Name') }}</th>
                                        <th>{{ __('Roles.Slug') }}</th>
                                        <th>{{ __('Roles.PermissionsCount') }}</th>
                                        <th>{{ __('Roles.Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                        <tr>
                                            <td><strong>{{ $role->name }}</strong></td>
                                            <td><code>{{ $role->slug }}</code></td>
                                            <td>
                                                @if($role->permissions->count() > 0)
                                                    <span class="badge bg-info">{{ $role->permissions->count() }}</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    @if($user->hasPermission('view_roles'))
                                                        <button type="button" class="btn btn-outline-info"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#viewRoleModal{{ $role->id }}"
                                                                title="{{ __('Roles.View') }}">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    @endif

                                                    @if($user->hasPermission('edit_role') && $role->slug !== 'super_admin')
                                                        <button type="button" class="btn btn-outline-warning"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editRoleModal{{ $role->id }}"
                                                                title="{{ __('Roles.Edit') }}">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    @endif

                                                    @if($user->hasPermission('delete_role') && $role->slug !== 'super_admin')
                                                        <form action="{{ route('HR.manager.roles.destroy', [$role->id, 'locale' => app()->getLocale()]) }}"
                                                              method="POST" class="d-inline"
                                                              onsubmit="return confirm('{{ __('Roles.ConfirmDelete', ['name' => $role->name]) }}');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger" title="{{ __('Roles.Delete') }}">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>

                                        {{-- Modal: عرض التفاصيل --}}
                                        <div class="modal fade" id="viewRoleModal{{ $role->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{ __('Roles.RoleDetails') }}: {{ $role->name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><strong>{{ __('Roles.Slug') }}:</strong> <code>{{ $role->slug }}</code></p>
                                                        <p><strong>{{ __('Roles.Description') }}:</strong> {{ $role->description ?? '—' }}</p>
                                                        <hr>
                                                        <h6>{{ __('Roles.AssignedPermissions') }} ({{ $role->permissions->count() }}):</h6>
                                                        @if($role->permissions->isNotEmpty())
                                                            <ul class="list-unstyled">
                                                                @foreach($role->permissions as $perm)
                                                                    <li><code>{{ $perm->slug }}</code> — {{ $perm->name }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            <p class="text-muted">{{ __('Roles.NoPermissionsAssigned') }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Roles.Close') }}</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Modal: تعديل الدور --}}
                                        @if($user->hasPermission('edit_role') && $role->slug !== 'super_admin')
                                        <div class="modal fade" id="editRoleModal{{ $role->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <form action="{{ route('HR.manager.roles.update', [$role->id, 'locale' => app()->getLocale()]) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-header bg-warning text-white">
                                                            <h5 class="modal-title">
                                                                <i class="fas fa-edit me-2"></i> {{ __('Roles.EditRole') }}: {{ $role->name }}
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!-- المعلومات الأساسية -->
                                                            <div class="card mb-4">
                                                                <div class="card-header">
                                                                    <h6 class="mb-0">{{ __('Roles.BasicInfo') }}</h6>
                                                                </div>
                                                                <div class="card-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">{{ __('Roles.Name') }} *</label>
                                                                            <input type="text" name="name" class="form-control" value="{{ $role->name }}" required>
                                                                        </div>
                                                                        <div class "col-md-6 mb-3">
                                                                            <label class="form-label">{{ __('Roles.Slug') }} *</label>
                                                                            <input type="text" name="slug" class="form-control" value="{{ $role->slug }}" required>
                                                                            <small class="form-text text-muted">{{ __('Roles.SlugHelp') }}</small>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">{{ __('Roles.Description') }}</label>
                                                                        <textarea name="description" class="form-control" rows="2">{{ $role->description }}</textarea>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- تعيين الصلاحيات -->
                                                            <div class="card">
                                                                <div class="card-header d-flex justify-content-between align-items-center">
                                                                    <h6 class="mb-0">{{ __('Roles.AssignPermissions') }}</h6>
                                                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAllPermissionsEdit(this, {{ $role->id }})">
                                                                        {{ __('Roles.SelectAll') }}
                                                                    </button>
                                                                </div>
                                                                <div class="card-body">
                                                                    @if($permissions->isEmpty())
                                                                        <p class="text-muted text-center">{{ __('Roles.NoPermissionsAvailable') }}</p>
                                                                    @else
                                                                        @php
                                                                            $permissionsCollection = collect($permissions);
                                                                            $grouped = $permissionsCollection->groupBy('module');
                                                                            $noModule = $grouped->get(null, collect());
                                                                        @endphp

                                                                        @if($noModule->isNotEmpty())
                                                                            <h6 class="fw-bold mb-2">{{ __('Roles.General') }}</h6>
                                                                            <div class="row mb-4">
                                                                                @foreach($noModule as $perm)
                                                                                    <div class="col-md-6 mb-2">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input permission-checkbox-edit-{{ $role->id }}" type="checkbox" 
                                                                                                   name="permissions[]" value="{{ $perm->id }}"
                                                                                                   id="perm_edit_{{ $role->id }}_{{ $perm->id }}"
                                                                                                   {{ $role->permissions->contains($perm->id) ? 'checked' : '' }}>
                                                                                            <label class="form-check-label" for="perm_edit_{{ $role->id }}_{{ $perm->id }}">
                                                                                                {{ $perm->name }}
                                                                                                <small class="text-muted d-block">{{ $perm->slug }}</small>
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        @endif

                                                                        @foreach($grouped as $module => $perms)
                                                                            @if($module)
                                                                                <h6 class="fw-bold mt-4 mb-2">{{$module}}</h6>
                                                                                <div class="row mb-3">
                                                                                    @foreach($perms as $perm)
                                                                                        <div class="col-md-6 mb-2">
                                                                                            <div class="form-check">
                                                                                                <input class="form-check-input permission-checkbox-edit-{{ $role->id }}" type="checkbox" 
                                                                                                       name="permissions[]" value="{{ $perm->id }}"
                                                                                                       id="perm_edit_{{ $role->id }}_{{ $perm->id }}"
                                                                                                       {{ $role->permissions->contains($perm->id) ? 'checked' : '' }}>
                                                                                                <label class="form-check-label" for="perm_edit_{{ $role->id }}_{{ $perm->id }}">
                                                                                                    {{ $perm->name }}
                                                                                                    <small class="text-muted d-block">{{ $perm->slug }}</small>
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                <i class="fas fa-times me-1"></i> {{ __('Roles.Cancel') }}
                                                            </button>
                                                            <button type="submit" class="btn btn-warning">
                                                                <i class="fas fa-save me-1"></i> {{ __('Roles.Update') }}
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal: إنشاء دور جديد --}}
@if($user->hasPermission('create_role'))
<div class="modal fade" id="createRoleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('HR.manager.roles.store', ['locale' => app()->getLocale()]) }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-user-tag me-2"></i> {{ __('Roles.CreateNewRole') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- المعلومات الأساسية -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">{{ __('Roles.BasicInfo') }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Roles.Name') }} *</label>
                                    <input type="text" name="name" class="form-control" required
                                           placeholder="{{ __('Roles.EnterRoleName') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('Roles.Slug') }} *</label>
                                    <input type="text" name="slug" class="form-control" required
                                           placeholder="{{ __('Roles.EnterUniqueSlug') }}">
                                    <small class="form-text text-muted">{{ __('Roles.SlugHelp') }}</small>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('Roles.Description') }}</label>
                                <textarea name="description" class="form-control" rows="2"
                                          placeholder="{{ __('Roles.OptionalDescription') }}"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- تعيين الصلاحيات -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">{{ __('Roles.AssignPermissions') }}</h6>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAllPermissionsCreate(this)">
                                {{ __('Roles.SelectAll') }}
                            </button>
                        </div>
                        <div class="card-body">
                            @if($permissions->isEmpty())
                                <p class="text-muted text-center">{{ __('Roles.NoPermissionsAvailable') }}</p>
                            @else
                                @php
                                    $permissionsCollection = collect($permissions);
                                    $grouped = $permissionsCollection->groupBy('module');
                                    $noModule = $grouped->get(null, collect());
                                @endphp

                                @if($noModule->isNotEmpty())
                                    <h6 class="fw-bold mb-2">{{ __('Roles.General') }}</h6>
                                    <div class="row mb-4">
                                        @foreach($noModule as $perm)
                                            <div class="col-md-6 mb-2">
                                                <div class="form-check">
                                                    <input class="form-check-input permission-checkbox-create" type="checkbox" 
                                                           name="permissions[]" value="{{ $perm->id }}"
                                                           id="perm_create_{{ $perm->id }}">
                                                    <label class="form-check-label" for="perm_create_{{ $perm->id }}">
                                                        {{ $perm->name }}
                                                        <small class="text-muted d-block">{{ $perm->slug }}</small>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @foreach($grouped as $module => $perms)
                                    @if($module)
                                        <h6 class="fw-bold mt-4 mb-2">{{$module}}</h6>
                                        <div class="row mb-3">
                                            @foreach($perms as $perm)
                                                <div class="col-md-6 mb-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input permission-checkbox-create" type="checkbox" 
                                                               name="permissions[]" value="{{ $perm->id }}"
                                                               id="perm_create_{{ $perm->id }}">
                                                        <label class="form-check-label" for="perm_create_{{ $perm->id }}">
                                                            {{ $perm->name }}
                                                            <small class="text-muted d-block">{{ $perm->slug }}</small>
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> {{ __('Roles.Cancel') }}
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> {{ __('Roles.CreateRole') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('styles')
<style>
code {
    background-color: #f1f3f5;
    padding: 0.15rem 0.3rem;
    border-radius: 0.25rem;
    font-size: 0.9em;
}
.table tbody tr:hover {
    background-color: #f5f7fb;
    transition: background-color 0.2s ease;
}
</style>
@endpush

@push('scripts')
<script>
function toggleAllPermissionsCreate(button) {
    const checkboxes = document.querySelectorAll('.permission-checkbox-create');
    const isChecked = button.textContent === '{{ __('Roles.SelectAll') }}';
    checkboxes.forEach(cb => cb.checked = isChecked);
    button.textContent = isChecked 
        ? '{{ __('Roles.DeselectAll') }}' 
        : '{{ __('Roles.SelectAll') }}';
}

function toggleAllPermissionsEdit(button, roleId) {
    const checkboxes = document.querySelectorAll(`.permission-checkbox-edit-${roleId}`);
    const isChecked = button.textContent === '{{ __('Roles.SelectAll') }}';
    checkboxes.forEach(cb => cb.checked = isChecked);
    button.textContent = isChecked 
        ? '{{ __('Roles.DeselectAll') }}' 
        : '{{ __('Roles.SelectAll') }}';
}
</script>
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