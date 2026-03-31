@extends('layouts.SystemAdmin')


@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', Auth::guard('admin')->user()->uuid) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.BlogsManagement') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                        <h3 class="card-title">
                            <i class="fas fa-blog me-2"></i>{{ __('Admin.BlogsManagement') }}
                        </h3>
                        <div class="card-tools d-flex flex-wrap gap-2 mt-2 mt-md-0">
                            <!-- Search Form -->
                            <form action="{{ route('blogs.edit') }}" method="GET" class="d-flex">
                                <div class="input-group input-group-sm" style="width: 250px;">
                                    <input type="text" name="search" class="form-control"
                                           placeholder="{{ __('Admin.SearchByTitle') }}"
                                           value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <!-- Add Button -->
                            <a href="{{ route('blogs.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>{{ __('Admin.AddNewBlog') }}
                            </a>
                        </div>
                    </div>

                    <div class="card-body table-responsive p-0">
                        @if($blogs->isEmpty())
                            <div class="alert alert-info m-3">
                                {{ __('Admin.NoBlogsFound') }}
                            </div>
                        @else
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>{{ __('Admin.Media') }}</th>
                                        <th>{{ __('Admin.Title (EN)') }}</th>
                                        <th>{{ __('Admin.Title (AR)') }}</th>
                                        <th>{{ __('Admin.Status') }}</th>
                                        <th>{{ __('Admin.CreatedAt') }}</th>
                                        <th>{{ __('Admin.Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($blogs as $blog)
                                        <tr>
                                            <td>
                                                @if($blog->image)
                                                    <img src="{{ asset('storage/blogs/' . $blog->image) }}"
                                                         alt="{{ $blog->title_ar ?? $blog->title_en }}"
                                                         class="img-thumbnail"
                                                         width="60"
                                                         style="object-fit: cover; border-radius: 4px;">
                                                @elseif($blog->video)
                                                    <i class="fas fa-video text-info" title="{{ __('Admin.Video') }}"></i>
                                                @else
                                                    <i class="fas fa-image text-muted" title="{{ __('Admin.NoMedia') }}"></i>
                                                @endif
                                            </td>
                                            <td>{{ $blog->title_en ?? '-' }}</td>
                                            <td dir="rtl">{{ $blog->title_ar ?? '-' }}</td>
                                            <td>
                                                @if($blog->is_active)
                                                    <span class="badge bg-success">{{ __('Admin.Published') }}</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ __('Admin.Draft') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $blog->created_at->format('Y-m-d') }}
                                                    <br>
                                                    <span title="{{ $blog->created_at->format('H:i') }}">
                                                        {{ $blog->created_at->diffForHumans() }}
                                                    </span>
                                                </small>
                                            </td>
                                            <td class="d-flex gap-1">
                                                <a href="{{ route('blogs.edit-item', $blog->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="{{ __('Admin.Edit') }}">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('{{ __('Admin.ConfirmDeleteBlog') }}')">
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

                    <div class="card-footer clearfix">
                        {{ $blogs->withQueryString()->links('pagination::bootstrap-5') }}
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
    // Highlight active nav item (مُحسّن)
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