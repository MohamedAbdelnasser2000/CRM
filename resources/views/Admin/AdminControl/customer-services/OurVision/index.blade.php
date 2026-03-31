@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.OurVisionManagement') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🔍 Filter & Search Bar -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form action="{{ route('ourvision.index') }}" method="GET" class="d-flex">
                @csrf
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="{{ __('Admin.EnterAboutTitel|Description') }}"
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-outline-primary">{{ __('بحث') }}</button>
                </div>
            </form>
        </div>
        <div class="col-md-6 d-flex justify-content-md-end">
            <a href="{{ route('ourvision.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> {{ __('Admin.AddNew') }}
            </a>
        </div>
    </div>

    <!-- 📊 Summary Cards -->
    @if($ourvision->isNotEmpty())
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $ourvision->total() }}</h5>
                    <small>{{ __('إجمالي السجلات') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $ourvision->count() }}</h5>
                    <small>{{ __('معروض حاليًا') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">
                        {{ $ourvision->min('order') ?? '-' }} – {{ $ourvision->max('order') ?? '-' }}
                    </h5>
                    <small>{{ __('نطاق الترتيب') }}</small>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- 📋 Our Vision Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-gradient-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-eye me-2"></i> {{ __('Admin.OurVisionManagement') }}
            </h5>
            @if($ourvision->isNotEmpty())
                <span class="badge bg-light text-dark">{{ $ourvision->total() }} {{ __('سجل') }}</span>
            @endif
        </div>
        <div class="card-body">
            @if($ourvision->isEmpty())
                <div class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">{{ __('Admin.NoRecordsFound') }}</p>
                    <a href="{{ route('ourvision.create') }}" class="btn btn-outline-primary mt-2">
                        <i class="fas fa-plus me-1"></i> {{ __('Admin.AddNew') }}
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>{{ __('Admin.Icon') }}</th>
                                <th>{{ __('Admin.Title_En') }}</th>
                                <th>{{ __('Admin.Title_Ar') }}</th>
                                <th class="text-center">{{ __('Admin.order') }}</th>
                                <th class="text-center">{{ __('Admin.Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ourvision as $index => $item)
                                <tr>
                                    <td><strong>{{ $ourvision->firstItem() + $index }}</strong></td>
                                    <td class="text-center">
                                        @if($item->icon)
                                            <i class="{{ $item->icon }}" style="font-size: 1.2rem;"></i>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->title }}</td>
                                    <td dir="rtl">{{ $item->title_ar }}</td>
                                    <td class="text-center">{{ $item->order }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('ourvision.edit', $item->id) }}"
                                               class="btn btn-sm btn-warning"
                                               title="{{ __('Admin.Edit') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('ourvision.destroy', $item->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirmDelete(event)">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                        title="{{ __('Admin.Delete') }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $ourvision->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Hidden Toast Container -->
<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

<style>
[dir="rtl"] .breadcrumb-item::before {
    float: right;
    padding-right: 0.5rem;
    padding-left: 0;
}
</style>

@push('scripts')
<script>
function confirmDelete(event) {
    event.preventDefault();
    if (confirm('{{ __('Admin.ConfirmDelete') }}')) {
        event.target.form.submit();
    }
}

function showToast(message, type = 'info') {
    const colors = {
        success: 'bg-success',
        warning: 'bg-warning text-dark',
        info: 'bg-info text-white',
        danger: 'bg-danger'
    };
    const toastEl = document.createElement('div');
    toastEl.innerHTML = `
        <div class="toast align-items-center ${colors[type] || 'bg-info text-white'} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close ${type === 'warning' ? '' : 'btn-close-white'} me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        document.body.appendChild(container);
    }
    container.appendChild(toastEl.firstElementChild);
    const toast = new bootstrap.Toast(toastEl.firstElementChild, { delay: 3000 });
    toast.show();
}

@if(session('success'))
    document.addEventListener('DOMContentLoaded', () => {
        showToast("{{ session('success') }}", 'success');
    });
@endif
</script>
@endpush
@endsection