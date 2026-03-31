@extends('layouts.Dashboard')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', Auth::guard('admin')->user()->uuid) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.Banners') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                        <h3 class="card-title">{{ __('Admin.BannersManagement') }}</h3>
                        <div class="card-tools d-flex flex-wrap gap-2 mt-2 mt-md-0">
                            <!-- Search Form -->
                            <form action="{{ route('banners.index') }}" method="GET" class="d-flex">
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

                            <!-- Create Button -->
                            <a href="{{ route('banners.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> {{ __('Admin.AddNew') }}
                            </a>
                        </div>
                    </div>

                    <div class="card-body table-responsive p-0">
                        @if($banners->isEmpty())
                            <div class="alert alert-info m-3">
                                {{ __('Admin.NoRecordsFound') }}
                            </div>
                        @else
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>{{ __('Admin.Image') }}</th>
                                        <th>{{ __('Admin.Title (EN)') }}</th>
                                        <th>{{ __('Admin.Title (AR)') }}</th>
                                        <th>{{ __('Admin.Status') }}</th>
                                        <th>{{ __('Admin.Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($banners as $banner)
                                        <tr>
                                            <td>
                                                @if($banner->image)
                                                    <img src="{{ asset('storage/' . $banner->image) }}"
                                                         alt="{{ $banner->name_ar ?? $banner->name_en }}"
                                                         class="img-thumbnail"
                                                         width="60"
                                                         style="object-fit: cover; border-radius: 4px;">
                                                @else
                                                    <span class="text-muted">{{ __('N/A') }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $banner->title_en ?? '-' }}</td>
                                            <td dir="rtl">{{ $banner->title_ar ?? '-' }}</td>
                                            <td>
                                                @if($banner->is_active)
                                                    <span class="badge bg-success">{{ __('Admin.Active') }}</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ __('Admin.Inactive') }}</span>
                                                @endif
                                            </td>
                                            <td class="d-flex gap-1">
                                                <a href="{{ route('banners.edit', $banner->id) }}" class="btn btn-sm btn-warning" title="{{ __('Admin.Edit') }}">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('banners.destroy', $banner->id) }}" method="POST" class="d-inline" 
                                                      onsubmit="return confirm('{{ __('Admin.ConfirmDeleteBanner') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="{{ __('Admin.Delete') }}">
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

                    <div class="card-footer clearfix">
                        {{ $banners->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection