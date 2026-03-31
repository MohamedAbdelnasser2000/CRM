@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.CoursesManagement') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- 🔍 Filter & Search Bar -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form action="" method="GET" class="d-flex">
                @csrf
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="{{ __('Admin.SearchByTitleOrSlug') }}"
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-outline-primary">{{ __('بحث') }}</button>
                </div>
            </form>
        </div>
        <div class="col-md-6 d-flex justify-content-md-end">
            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> {{ __('Admin.AddNew') }}
            </a>
        </div>
    </div>

    <!-- 📊 Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $courses->total() }}</h5>
                    <small>{{ __('إجمالي الدورات') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $courses->where('is_active', true)->count() }}</h5>
                    <small>{{ __('نشط') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-secondary text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $courses->where('is_active', false)->count() }}</h5>
                    <small>{{ __('معطل') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">
                        @php
                            $avg = $courses->count();
                        @endphp
                        {{ number_format($avg, 0) }}
                     </h5>
                    <small>{{ __('عدد الدورات') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Courses Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-graduation-cap me-1"></i> {{ __('Admin.CoursesManagement') }}
            </h5>
            @if($courses->isNotEmpty())
                <span class="badge bg-light text-dark">{{ $courses->total() }} {{ __('سجل') }}</span>
            @endif
        </div>
        <div class="card-body">
            @if($courses->isEmpty())
                <div class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">{{ __('Admin.NoRecordsFound') }}</p>
                    <a href="{{ route('courses.create') }}" class="btn btn-outline-primary mt-2">
                        <i class="fas fa-plus me-1"></i> {{ __('Admin.AddNew') }}
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="coursesTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>{{ __('Admin.Title (AR)') }}</th>
                                <th>{{ __('Admin.Title (EN)') }}</th>
                                <th>{{ __('Admin.Type') }}</th>
                                <th>{{ __('Admin.Slug') }}</th>
                                <th>{{ __('Admin.Status') }}</th>
                                <th class="text-center">{{ __('الإجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courses as $index => $course)
                                <tr class="{{ $course->is_active ? '' : 'table-secondary opacity-75' }}">
                                    <td><strong>{{ $courses->firstItem() + $index }}</strong></td>
                                    <td>{{ $course->title_ar }}</td>
                                    <td>{{ $course->title_en }}</td>
                                    <td>
                                        {{ $course->courseType?->name_ar ?? __('N/A') }}
                                    </td>
                                    <td><code>{{ $course->slug }}</code></td>
                                    <td>
                                        @if($course->is_active)
                                            <span class="badge bg-success">{{ __('نشط') }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ __('معطل') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('courses.edit', $course->id) }}"
                                               class="btn btn-sm btn-warning"
                                               title="{{ __('Admin.Edit') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('courses.destroy', $course->id) }}"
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
                    {{ $courses->appends(request()->query())->links('pagination::bootstrap-5') }}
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
.table code {
    font-size: 0.85em;
    background: #f8f9fa;
    padding: 2px 6px;
    border-radius: 4px;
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

// ✅ إظهار رسالة نجاح من الجلسة
@if(session('success'))
    document.addEventListener('DOMContentLoaded', () => {
        showToast("{{ session('success') }}", 'success');
    });
@endif
</script>
@endpush
@endsection