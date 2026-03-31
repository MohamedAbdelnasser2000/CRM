@extends('layouts.Dashboard')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', Auth::guard('admin')->user()->uuid) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.TeamManagement') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                        <h3 class="card-title">
                            <i class="fas fa-users me-2"></i>{{ __('Admin.TeamManagement') }}
                        </h3>
                        <div class="card-tools d-flex flex-wrap gap-2 mt-2 mt-md-0">
                            <!-- Search Form -->
                            <form action="{{ route('team.search') }}" method="GET" class="d-flex">
                                <div class="input-group input-group-sm" style="width: 250px;">
                                    <input type="text" name="search" class="form-control"
                                           placeholder="{{ __('Admin.SearchByName') }}"
                                           value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <!-- Add Button -->
                            <a href="{{ route('team.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>{{ __('Admin.AddNewMember') }}
                            </a>
                        </div>
                    </div>

                    <div class="card-body table-responsive p-0">
                        @if($OurTeam->isEmpty())
                            <div class="alert alert-info m-3">
                                {{ __('Admin.NoTeamMembersFound') }}
                            </div>
                        @else
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>{{ __('Admin.Image') }}</th>
                                        <th>{{ __('Admin.Name (EN)') }}</th>
                                        <th>{{ __('Admin.Name (AR)') }}</th>
                                        <th>{{ __('Admin.Position') }}</th>
                                        <th>{{ __('Admin.SocialLinks') }}</th>
                                        <th>{{ __('Admin.Status') }}</th>
                                        <th>{{ __('Admin.Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($OurTeam as $member)
                                        <tr>
                                            <td>
                                                @if($member->image)
                                                    <img src="{{ asset('storage/team/' . $member->image) }}"
                                                         alt="{{ $member->name_ar ?? $member->name_en }}"
                                                         class="img-thumbnail rounded-circle"
                                                         width="50" height="50"
                                                         style="object-fit: cover;">
                                                @else
                                                    <i class="fas fa-user-circle text-muted" style="font-size: 28px;"></i>
                                                @endif
                                            </td>
                                            <td>{{ $member->name_en ?? '—' }}</td>
                                            <td dir="rtl">{{ $member->name_ar ?? '—' }}</td>
                                            <td dir="rtl">{{ $member->position_ar ?? $member->position_en ?? '—' }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    @if($member->facebook)
                                                        <a href="{{ $member->facebook }}" target="_blank" title="Facebook">
                                                            <i class="fab fa-facebook text-primary"></i>
                                                        </a>
                                                    @endif
                                                    @if($member->twitter)
                                                        <a href="{{ $member->twitter }}" target="_blank" title="Twitter">
                                                            <i class="fab fa-twitter text-info"></i>
                                                        </a>
                                                    @endif
                                                    @if($member->linkedin)
                                                        <a href="{{ $member->linkedin }}" target="_blank" title="LinkedIn">
                                                            <i class="fab fa-linkedin text-primary"></i>
                                                        </a>
                                                    @endif
                                                    @if($member->instagram)
                                                        <a href="{{ $member->instagram }}" target="_blank" title="Instagram">
                                                            <i class="fab fa-instagram text-danger"></i>
                                                        </a>
                                                    @endif
                                                    @if(!$member->facebook && !$member->twitter && !$member->linkedin && !$member->instagram)
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @if($member->is_active)
                                                    <span class="badge bg-success">{{ __('Admin.Active') }}</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ __('Admin.Inactive') }}</span>
                                                @endif
                                            </td>
                                            <td class="d-flex gap-1">
                                                <a href="{{ route('team.edit-item', $member->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="{{ __('Admin.Edit') }}">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('team.destroy', $member->id) }}" method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('{{ __('Admin.ConfirmDeleteTeamMember') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                            title="{{ __('Admin.Delete') }}">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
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
document.addEventListener('DOMContentLoaded', function () {
    // Highlight active nav item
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