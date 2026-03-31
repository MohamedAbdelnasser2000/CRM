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
    <li class="breadcrumb-item active">{{ __('Permissions.AddNewPermission') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-shield-alt me-1"></i> {{ __('Permissions.AddNewPermission') }}
                    </h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('HR.manager.permissions.store', ['locale' => app()->getLocale()]) }}" method="POST">
                        @csrf

                        <!-- الاسم -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Permissions.Name') }} *</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" placeholder="{{ __('Permissions.EnterPermissionName') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Permissions.Slug') }} *</label>
                                <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror"
                                       value="{{ old('slug') }}" placeholder="{{ __('Permissions.EnterUniqueSlug') }}" required>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- الوحدة -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Permissions.Module') }}</label>
                                <input type="text" name="module" class="form-control"
                                       value="{{ old('module') }}" placeholder="{{ __('Permissions.OptionalModuleGrouping') }}">
                                <small class="form-text text-muted">
                                    {{ __('Permissions.ModuleHelp') }}
                                </small>
                            </div>
                        </div>

                        <!-- الوصف -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">{{ __('Permissions.Description') }}</label>
                                <textarea name="description" class="form-control" rows="3"
                                          placeholder="{{ __('Permissions.OptionalDescription') }}">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <!-- الإجراءات -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('HR.manager.permissions.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> {{ __('General.Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus-circle"></i> {{ __('Permissions.CreatePermission') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// اختياري: تحويل الـ name تلقائيًا إلى slug (مثل Laravel Nova)
document.querySelector('input[name="name"]').addEventListener('keyup', function() {
    let slug = this.value
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_-]+/g, '_')
        .replace(/^-+|-+$/g, '');
    document.querySelector('input[name="slug"]').value = slug;
});
</script>
@endpush

@endsection