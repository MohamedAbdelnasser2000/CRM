@extends('layouts.SystemAdmin')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', Auth::guard('admin')->user()->uuid) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.AdminsManagement') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                        <h3 class="card-title">{{ __('Admin.AdminsManagement') }}</h3>
                        <div class="card-tools d-flex flex-wrap gap-2 mt-2 mt-md-0">
                            <!-- Search -->
                            <form action="{{ route('edit') }}" method="GET" class="d-flex">
                                <div class="input-group input-group-sm" style="width: 250px;">
                                    <input type="text" name="search" class="form-control"
                                           placeholder="{{ __('Admin.SearchByNameOrEmail') }}"
                                           value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <!-- Add Button (if allowed) -->
                            @if(Auth::guard('admin')->user()->is_super_admin)
                                <a href="{{ route('create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> {{ __('Admin.AddNewAdmin') }}
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="card-body table-responsive p-0">
                        @if($AllAdmins->isEmpty())
                            <div class="alert alert-info m-3">
                                {{ __('Admin.NoAdminsFound') }}
                            </div>
                        @else
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>{{ __('Admin.Avatar') }}</th>
                                        <th>{{ __('Admin.Name') }}</th>
                                        <th>{{ __('Admin.Email') }}</th>
                                        <th>{{ __('Admin.Position') }}</th>
                                        <th>{{ __('Admin.Status') }}</th>
                                        <th>{{ __('Admin.Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($AllAdmins as $admin)
                                        <tr>
                                            <td>
                                                @if($admin->avatar)
                                                    <img src="{{ asset('storage/' . $admin->avatar) }}"
                                                         alt="{{ $admin->name }}"
                                                         class="img-thumbnail rounded-circle"
                                                         width="40" height="40"
                                                         style="object-fit: cover;">
                                                @else
                                                    <i class="fas fa-user-circle text-muted" style="font-size: 24px;"></i>
                                                @endif
                                            </td>
                                            <td>{{ $admin->name }}</td>
                                            <td>{{ $admin->email }}</td>
                                            <td>{{ $admin->position ?? '—' }}</td>
                                            <td>
                                                @if($admin->is_active)
                                                    <span class="badge bg-success">{{ __('Admin.Active') }}</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ __('Admin.Inactive') }}</span>
                                                @endif
                                            </td>
                                            <td class="d-flex gap-1">
                                                @can('update-admin', $admin) {{-- أو استخدم شرطًا يدويًا حسب تفضيلك --}}
                                                    <a href="{{ route('update-your-profile', $admin->uuid) }}"
                                                       class="btn btn-sm btn-warning"
                                                       title="{{ __('Admin.Edit') }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endcan

                                                @can('delete-admin', $admin)
                                                    @if($admin->id !== Auth::guard('admin')->id()) {{-- لا يُسمح بحذف النفس --}}
                                                        <form action="{{ route('destroy', $admin->uuid) }}"
                                                              method="POST"
                                                              class="d-inline"
                                                              onsubmit="return confirm('{{ __('Admin.ConfirmDeleteAdmin') }}')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" title="{{ __('Admin.Delete') }}">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
 
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ✅ Highlight active nav item (مُحسّن)
document.addEventListener('DOMContentLoaded', function () {
    const currentPath = window.location.pathname.replace(/\/+$/, '');
    document.querySelectorAll('.nav-item').forEach(item => {
        const link = item.querySelector('a[href]');
        if (!link) return;
        
        let linkPath = new URL(link.href).pathname.replace(/\/+$/, '');
        
        if (linkPath === currentPath || 
            (currentPath.startsWith(linkPath) && linkPath !== '' && linkPath !== '/')) {
            item.classList.add('active');
        }
    });
});
</script>
@endpush