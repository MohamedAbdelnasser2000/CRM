@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile.show', ['locale' => app()->getLocale()]) }}">{{ __('HR.HRDashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Admin.CourseInstances') }}</li>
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
                           placeholder="{{ __('Admin.SearchByCourseOrInstructor') }}"
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-outline-primary">{{ __('بحث') }}</button>
                </div>
            </form>
        </div>
        <div class="col-md-6 d-flex justify-content-md-end">
            <a href="{{ route('course-instances.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> {{ __('Admin.AddNewInstance') }}
            </a>
        </div>
    </div>

    <!-- 📊 Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $instances->total() }}</h5>
                    <small>{{ __('الإجمالي') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $instances->where('status', 'open')->count() }}</h5>
                    <small>{{ __('مفتوح') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $instances->where('status', 'completed')->count() }}</h5>
                    <small>{{ __('مكتمل') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white border-0 h-100">
                <div class="card-body p-3 text-center">
                    <h5 class="mb-1">{{ $instances->where('status', 'cancelled')->count() }}</h5>
                    <small>{{ __('ملغى') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 Course Instances Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-calendar-alt me-1"></i> {{ __('Admin.CourseInstancesManagement') }}
            </h5>
            @if($instances->isNotEmpty())
                <span class="badge bg-light text-dark">{{ $instances->total() }} {{ __('سجل') }}</span>
            @endif
        </div>
        <div class="card-body">
            @if($instances->isEmpty())
                <div class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">{{ __('Admin.NoCourseInstancesFound') }}</p>
                    <a href="{{ route('course-instances.create') }}" class="btn btn-outline-primary mt-2">
                        <i class="fas fa-plus me-1"></i> {{ __('Admin.AddNewInstance') }}
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="instancesTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>{{ __('Admin.Course') }}</th>
                                <th>{{ __('Admin.Instructor') }}</th>
                                <th>{{ __('Admin.Dates') }}</th>
                                <th>{{ __('Admin.Price') }}</th>
                                <th>{{ __('Admin.Enrolled') }}</th>
                                <th>{{ __('Admin.Status') }}</th>
                                <th>{{ __('Admin.Mode') }}</th>
                                <th class="text-center">{{ __('الإجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($instances as $index => $instance)
                                <tr>
                                    <td><strong>{{ $instances->firstItem() + $index }}</strong></td>
                                    <td>
                                        <strong>{{ $instance->course?->title_en }}</strong>
                                        @if($instance->course?->title_ar)
                                            <br><small dir="rtl">{{ $instance->course->title_ar }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ optional($instance->instructor)->first_name . ' ' . optional($instance->instructor)->last_name ?: '—' }}
                                    </td>
                                    <td>
                                        {{ $instance->start_date->format('d/m/Y') }}
                                        @if($instance->end_date)
                                            <br>→ {{ $instance->end_date->format('d/m/Y') }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($instance->discounted_price)
                                            <del class="text-muted">{{ number_format($instance->price, 2) }}</del>
                                            <strong class="text-success">{{ number_format($instance->discounted_price, 2) }}</strong>
                                        @else
                                            {{ number_format($instance->price, 2) }}
                                        @endif
                                        {{ __('EGP') }}
                                    </td>
                                    <td>
                                        {{ $instance->enrolled_count }} / {{ $instance->max_students }}
                                        @if($instance->enrolled_count >= $instance->max_students)
                                            <span class="badge bg-warning">{{ __('ممتلئ') }}</span>
                                        @elseif($instance->enrolled_count >= $instance->min_students)
                                            <span class="badge bg-success">{{ __('مفتوح') }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ __('قيد الانتظار') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusMap = [
                                                'scheduled' => ['bg-info', __('مجدول')],
                                                'open' => ['bg-success', __('مفتوح')],
                                                'full' => ['bg-warning', __('ممتلئ')],
                                                'in_progress' => ['bg-primary', __('قيد التنفيذ')],
                                                'completed' => ['bg-success', __('مكتمل')],
                                                'cancelled' => ['bg-danger', __('ملغى')],
                                                'on_hold' => ['bg-secondary', __('معلق')],
                                            ];
                                            [$badgeClass, $statusText] = $statusMap[$instance->status] ?? ['bg-light', $instance->status];
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $modeMap = [
                                                'online' => ['text-primary', 'fas fa-laptop', __('أونلاين')],
                                                'offline' => ['text-info', 'fas fa-building', __('وجاهي')],
                                                'hybrid' => ['text-warning', 'fas fa-sync-alt', __('هجين')],
                                            ];
                                            [$modeClass, $modeIcon, $modeText] = $modeMap[$instance->delivery_mode] ?? ['text-muted', 'fas fa-question', $instance->delivery_mode];
                                        @endphp
                                        <i class="{{ $modeIcon }} {{ $modeClass }}"></i> {{ $modeText }}
                                    </td>
                                    <td class="text-center">
    <div class="btn-group" role="group">
        
        {{-- ✅ زر عرض المحاضرات (جديد) --}}
        @can('view_lectures')
        <a href="{{ route('lectures.index', ['courseInstanceId' => $instance->id]) }}"
           class="btn btn-sm btn-info"
           title="{{ __('Admin.ViewLectures') }}">
            <i class="fas fa-chalkboard-teacher"></i>
        </a>
        @endcan

        {{-- زر تعديل الكورس --}}
        <a href="{{ route('course-instances.edit', $instance->id) }}"
           class="btn btn-sm btn-warning"
           title="{{ __('Admin.Edit') }}">
            <i class="fas fa-edit"></i>
        </a>
        
        {{-- زر إدارة البرامج --}}
        <a href="{{ route('course-programs.index', $instance->id) }}"
           class="btn btn-sm btn-warning"
           title="{{ __('Admin.ManagePrograms') }}"
           style="background-color: #6610f2 !important; border-color: #6610f2 !important;">
            <i class="fas fa-layer-group"></i>
        </a>
        
        {{-- زر الحذف --}}
        @if(!$instance->trashed())
            <form action="{{ route('course-instances.destroy', $instance->id) }}"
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
        @endif
    </div>
</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $instances->appends(request()->query())->links('pagination::bootstrap-5') }}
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
    if (confirm('{{ __('Admin.ConfirmDeleteInstance') }}')) {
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