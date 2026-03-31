@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}" class="text-decoration-none">
            <i class="fas fa-home me-1"></i>{{ __('Sales Dashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">
        <i class="fas fa-file-alt me-1"></i>{{ __('Call Scripts') }}
    </li>
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom">
                    <h4 class="card-title mb-0 fw-bold">
                        <i class="fas fa-file-alt text-primary me-2"></i> {{ __('Call Scripts Management') }}
                    </h4>
                    <a href="{{ route('sales.manager.call-scripts.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> {{ __('Create New Script') }}
                    </a>
                </div>

                <div class="card-body">
                    <!-- Stats Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3 col-sm-6">
                            <div class="card border-start border-4 border-primary shadow-sm h-100">
                                <div class="card-body p-3 text-center">
                                    <h3 class="mb-1 fw-bold text-primary">{{ number_format($totalScripts) }}</h3>
                                    <small class="text-muted">{{ __('Total Scripts') }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="card border-start border-4 border-success shadow-sm h-100">
                                <div class="card-body p-3 text-center">
                                    <h3 class="mb-1 fw-bold text-success">{{ number_format($activeScripts) }}</h3>
                                    <small class="text-muted">{{ __('Active Scripts') }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="card border-start border-4 border-info shadow-sm h-100">
                                <div class="card-body p-3 text-center">
                                    <h3 class="mb-1 fw-bold text-info">{{ number_format($totalUsages) }}</h3>
                                    <small class="text-muted">{{ __('Total Usages') }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="card border-start border-4 border-warning shadow-sm h-100">
                                <div class="card-body p-3 text-center">
                                    <h3 class="mb-1 fw-bold text-warning">{{ $complianceRate }}%</h3>
                                    <small class="text-muted">{{ __('Compliance Rate') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Bar -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="searchInput" 
                                   placeholder="{{ __('Search scripts by title or description...') }}"
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="statusFilter">
                                <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>
                                    {{ __('All Status') }}
                                </option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                    {{ __('Active Only') }}
                                </option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                    {{ __('Inactive Only') }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary w-100" id="applyFilter">
                                <i class="fas fa-filter me-1"></i> {{ __('Apply Filter') }}
                            </button>
                        </div>
                        <div class="col-md-2">
                            <!-- ✅ زر التقرير العام (مصحح) -->
                            <a href="{{ route('sales.manager.call-scripts.usage-report-global') }}" 
                               class="btn btn-outline-info w-100"
                               title="{{ __('View Global Usage Report for All Scripts') }}"
                               data-bs-toggle="tooltip">
                                <i class="fas fa-chart-bar me-1"></i> {{ __('Global Report') }}
                            </a>
                        </div>
                    </div>

                    <!-- Scripts Table -->
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>{{ __('Title') }}</th> 
                                    <th>{{ __('Course Instances') }}</th>
                                    <th class="text-center">{{ __('Usages') }}</th>
                                    <th class="text-center">{{ __('Status') }}</th>
                                    <th>{{ __('Created By') }}</th>
                                    <th class="text-center">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($scripts as $script)
                                <tr>
                                    <td>
                                        <strong>{{ $script->title }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>{{ $script->created_at->format('M d, Y') }}
                                        </small>
                                    </td> 
                                    <td>
                                        @if($script->courseInstances->count() > 0)
                                            <span class="badge bg-primary">{{ $script->courseInstances->count() }} {{ __('Instances') }}</span>
                                            <div class="mt-1">
                                                @foreach($script->courseInstances->take(2) as $instance)
                                                    <span class="badge bg-light text-dark me-1">
                                                        {{ $instance->course 
                                                            ? (app()->getLocale() == 'ar' ? $instance->course->title_ar : $instance->course->title_en) 
                                                            : __('Unknown Course') }}
                                                    </span>
                                                @endforeach
                                                @if($script->courseInstances->count() > 2)
                                                    <span class="badge bg-secondary">+{{ $script->courseInstances->count() - 2 }}</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="badge bg-warning">{{ __('No Instances') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge bg-info fs-6">{{ $script->usages_count }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        {!! $script->is_active 
                                            ? '<span class="badge bg-success fs-6"><i class="fas fa-check me-1"></i>مفعل</span>' 
                                            : '<span class="badge bg-danger fs-6"><i class="fas fa-times me-1"></i>معطل</span>' !!}
                                    </td>
                                    <td class="align-middle">
                                        {{ $script->createdBy->name ?? __('System') }}
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="btn-group btn-group-sm">
                                            <!-- 📊 تقرير الاستخدام -->
                                            <a href="{{ route('sales.manager.call-scripts.usage', $script->id) }}" 
                                               class="btn btn-info" 
                                               title="{{ __('View Usage Report') }}"
                                               target="_blank"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-chart-line"></i>
                                            </a>

                                            <!-- ✏️ تعديل السكريبت -->
                                            <a href="{{ route('sales.manager.call-scripts.edit', $script) }}" 
                                               class="btn btn-warning" 
                                               title="{{ __('Edit Script') }}"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- 🔄 تفعيل/إيقاف -->
                                            <button type="button" 
                                                    class="btn btn-{{ $script->is_active ? 'success' : 'secondary' }} toggle-status"
                                                    data-id="{{ $script->id }}" 
                                                    title="{{ $script->is_active ? __('Deactivate Script') : __('Activate Script') }}"
                                                    data-bs-toggle="tooltip"
                                                    data-current-status="{{ $script->is_active ? 'active' : 'inactive' }}">
                                                <i class="fas fa-{{ $script->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                                            </button>

                                            <!-- 🗑️ حذف السكريبت -->
                                            <form action="{{ route('sales.manager.call-scripts.destroy', $script) }}" 
                                                  method="POST" 
                                                  class="d-inline delete-form"
                                                  data-script-title="{{ $script->title }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-danger" 
                                                        title="{{ __('Delete Script') }}"
                                                        data-bs-toggle="tooltip">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                                            <h5 class="text-muted mb-2">{{ __('No call scripts found.') }}</h5>
                                            <p class="text-muted mb-3">{{ __('Create your first call script to get started.') }}</p>
                                            <a href="{{ route('sales.manager.call-scripts.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i> {{ __('Create Your First Script') }}
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $scripts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Performing Scripts & Recently Used -->
    <div class="row g-3 mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white border-bottom">
                    <i class="fas fa-trophy me-2"></i> {{ __('Top Performing Scripts') }}
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($topPerformingScripts as $script)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <strong>{{ $script->title }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $script->courseInstances->count() }} {{ __('Instances') }}
                                </small>
                            </div>
                            <span class="badge bg-success fs-6 px-3 py-2">
                                {{ $script->successful_usages }} {{ __('Enrolled') }}
                            </span>
                        </li>
                        @empty
                        <li class="list-group-item text-center text-muted py-3">
                            <i class="fas fa-info-circle me-1"></i>{{ __('No data available') }}
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white border-bottom">
                    <i class="fas fa-clock me-2"></i> {{ __('Recently Used Scripts') }}
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($recentlyUsedScripts as $script)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <strong>{{ $script->title }}</strong>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i>{{ $script->usages->first()->usedBy->name ?? 'N/A' }} <
                                    
                                </small>
                            </div>
                            <span class="badge bg-primary fs-6 px-3 py-2">
                                {{ $script->usages_count }} {{ __('Usages') }}
                            </span>
                        </li>
                        @empty
                        <li class="list-group-item text-center text-muted py-3">
                            <i class="fas fa-info-circle me-1"></i>{{ __('No data available') }}
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        transition: all 0.3s ease;
        border-radius: 8px;
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .table th {
        font-weight: 600;
        background-color: #f8f9fa;
    }
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
    .badge {
        font-weight: 500;
    }
    .btn-group-sm .btn {
        padding: 0.35rem 0.5rem;
        font-size: 0.85rem;
    }
    @media (max-width: 768px) {
        .btn-group-sm .btn span {
            display: none !important;
        }
        .card-body p {
            font-size: 0.9rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    if (typeof bootstrap !== 'undefined' && typeof bootstrap.Tooltip !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl, {
                container: 'body',
                trigger: 'hover'
            });
        });
    }

    // Toggle script status
    document.querySelectorAll('.toggle-status').forEach(button => {
        button.addEventListener('click', function() {
            const scriptId = this.getAttribute('data-id');
            const currentStatus = this.getAttribute('data-current-status');
            const url = `/en/salesmanagerdashboard/call-scripts/${scriptId}/toggle-status`;
            
            const action = currentStatus === 'active' 
                ? '{{ __("Are you sure you want to deactivate this script?") }}'
                : '{{ __("Are you sure you want to activate this script?") }}';
            
            if (!confirm(action)) return;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update button UI immediately
                    if (currentStatus === 'active') {
                        this.className = 'btn btn-secondary toggle-status';
                        this.innerHTML = '<i class="fas fa-toggle-off"></i>';
                        this.setAttribute('data-current-status', 'inactive');
                        this.setAttribute('title', '{{ __("Activate Script") }}');
                    } else {
                        this.className = 'btn btn-success toggle-status';
                        this.innerHTML = '<i class="fas fa-toggle-on"></i>';
                        this.setAttribute('data-current-status', 'active');
                        this.setAttribute('title', '{{ __("Deactivate Script") }}');
                    }
                    
                    // Show success message
                    showToast(data.message || '{{ __("Status updated successfully!") }}', 'success');
                } else {
                    showToast(data.message || '{{ __("Failed to update status") }}', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('{{ __("An error occurred. Please try again.") }}', 'error');
            });
        });
    });
    
    // Delete confirmation
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const scriptTitle = this.getAttribute('data-script-title');
            
            if (confirm(`{{ __("Are you sure you want to delete this script?") }}\n\n${scriptTitle}\n\n{{ __("This action cannot be undone.") }}`)) {
                this.submit();
            }
        });
    });
    
    // Filter functionality
    document.getElementById('applyFilter').addEventListener('click', function() {
        const search = document.getElementById('searchInput').value.trim();
        const status = document.getElementById('statusFilter').value;
        let url = new URL(window.location.href);
        
        // Clear existing params
        url.searchParams.delete('search');
        url.searchParams.delete('status');
        
        // Add new params
        if (search) url.searchParams.set('search', search);
        if (status !== 'all') url.searchParams.set('status', status);
        
        window.location.href = url.toString();
    });
    
    // Enter key support for search
    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('applyFilter').click();
        }
    });
    
    // Toast notification function
    function showToast(message, type = 'info') {
        // Remove existing toasts
        const existingToast = document.getElementById('dynamic-toast');
        if (existingToast) existingToast.remove();
        
        // Create toast container if not exists
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.style.position = 'fixed';
            toastContainer.style.top = '20px';
            toastContainer.style.left = '50%';
            toastContainer.style.transform = 'translateX(-50%)';
            toastContainer.style.zIndex = '9999';
            toastContainer.style.width = '350px';
            document.body.appendChild(toastContainer);
        }
        
        // Create toast
        const toast = document.createElement('div');
        toast.id = 'dynamic-toast';
        toast.className = `alert alert-${type === 'success' ? 'success' : (type === 'error' ? 'danger' : 'info')} alert-dismissible fade show`;
        toast.role = 'alert';
        toast.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
        toast.style.borderRadius = '8px';
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${type === 'success' ? 'check-circle' : (type === 'error' ? 'exclamation-triangle' : 'info-circle')} fa-2x me-3"></i>
                <div>${message}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        toastContainer.innerHTML = '';
        toastContainer.appendChild(toast);
        
        // Auto hide after 3 seconds
        setTimeout(() => {
            toast.classList.remove('show');
            toast.classList.add('fade');
            setTimeout(() => {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 300);
        }, 3000);
    }
});
</script>
<script>
function toggleScriptStatus(scriptId, currentStatus) {
    // عرض تأكيد للمستخدم
    const action = currentStatus ? '{{ __("Deactivate") }}' : '{{ __("Activate") }}';
    const confirmMessage = `{{ __("Are you sure you want to :action this script?", ["action" => ":action"]) }}`.replace(':action', action);
    
    if (!confirm(confirmMessage)) {
        return;
    }

    // إظهار مؤشر التحميل
    const button = document.querySelector(`button[data-id="${scriptId}"]`);
    const originalHtml = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> {{ __("Processing...") }}';
    button.disabled = true;

    // إرسال طلب AJAX
    fetch('{{ route("sales.manager.scripts.toggle-status") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            id: scriptId,
            is_active: currentStatus ? 0 : 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // تحديث واجهة المستخدم
            const newStatus = data.is_active;
            const newClass = newStatus ? 'btn-success' : 'btn-secondary';
            const newIcon = newStatus ? 'toggle-on' : 'toggle-off';
            const newTitle = newStatus ? '{{ __("Deactivate Script") }}' : '{{ __("Activate Script") }}';
            const newLabel = newStatus ? '{{ __("Active") }}' : '{{ __("Inactive") }}';
            
            button.className = `btn ${newClass} toggle-status`;
            button.innerHTML = `<i class="fas fa-${newIcon}"></i> <span class="ms-2">${newLabel}</span>`;
            button.title = newTitle;
            button.dataset.currentStatus = newStatus ? 'active' : 'inactive';
            
            // إظهار رسالة نجاح
            showNotification('{{ __("Status updated successfully!") }}', 'success');
        } else {
            throw new Error(data.message || '{{ __("Failed to update status") }}');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('{{ __("An error occurred while updating the status") }}');
        // استعادة الحالة الأصلية
        button.innerHTML = originalHtml;
        button.disabled = false;
    });
}

// دالة لإظهار الإشعارات
function showNotification(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.role = 'alert';
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;
    
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    toastContainer.appendChild(toast);
    
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    // إزالة الـ toast تلقائياً بعد 3 ثوانٍ
    setTimeout(() => {
        toast.remove();
    }, 3000);
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}
</script>
@endpush