@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.lead-sources.index') }}">{{ __('SalesManager.trashedSources') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('SalesManager.TrashedtrashedSources') }}</li>
@endsection

@section('content')
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">{{ __('SalesManager.TrashedtrashedSources') }}</h3>
                        <a href="{{ route('sales.manager.lead-sources.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> {{ __('SalesManager.BackToActiveList') }}
                        </a>
                    </div>
                    <div class="card-body">
                        @if($trashedSources->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">{{ __('SalesManager.NoTrashedtrashedSources') }}</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{ __('SalesManager.Name') }}</th>
                                            <th>{{ __('SalesManager.Category') }}</th>
                                            <th>{{ __('SalesManager.DeletedAt') }}</th>
                                            <th class="text-end">{{ __('SalesManager.Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($trashedSources as $source)
                                            <tr>
                                                <td>
                                                    <strong dir="auto">
                                                        @if(app()->getLocale() == 'ar')
                                                            {{ $source->name_ar ?? $source->name_en }}
                                                        @else
                                                            {{ $source->name_en ?? $source->name_ar }}
                                                        @endif
                                                    </strong>
                                                    @if($source->is_active)
                                                        <span class="badge bg-success ms-1">{{ __('SalesManager.Active') }}</span>
                                                    @else
                                                        <span class="badge bg-secondary ms-1">{{ __('SalesManager.Inactive') }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $source->category ?: '-' }}</td>
                                                <td>
                                                    <small class="text-muted">{{ $source->deleted_at?->format('d/m/Y H:i') }}</small>
                                                </td>
                                                <td class="text-end">
                                                    <!-- استعادة -->
                                                    <form action="{{ route('sales.manager.lead-sources.restore', $source) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-primary"
                                                                onclick="return confirm('{{ __('SalesManager.ConfirmRestore') }}')">
                                                            <i class="fas fa-trash-restore"></i> {{ __('SalesManager.Restore') }}
                                                        </button>
                                                    </form>

                                                    <!-- حذف نهائي -->
                                                    <form action="{{ route('sales.manager.lead-sources.force-delete', $source) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger ms-1"
                                                                onclick="return confirm('{{ __('SalesManager.ConfirmForceDelete') }}')">
                                                            <i class="fas fa-eraser"></i> {{ __('SalesManager.ForceDelete') }}
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                {{ $trashedSources->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection