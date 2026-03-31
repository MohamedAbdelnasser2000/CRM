@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('HR.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.ManageAttendancePolicies') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-briefcase me-1"></i> {{ __('HR.AssignAttendancePolicies') }}
                    </h4>
                    @if(auth()->user()->hasPermission('assign_attendance_policies'))
                        <a href="{{ route('HR.manager.policy-assignments.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> {{ __('HR.AssignNew') }}
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- شريط التحكم: نوع العرض + بحث -->
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <div class="btn-group" role="group">
                            <a href="{{ route('HR.manager.policy-assignments.index', ['type' => 'staff', 'search' => request('search')]) }}"
                               class="btn {{ $type === 'staff' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                <i class="fas fa-user me-1"></i> {{ __('HR.Staff') }}
                            </a>
                            <a href="{{ route('HR.manager.policy-assignments.index', ['type' => 'department', 'search' => request('search')]) }}"
                               class="btn {{ $type === 'department' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                <i class="fas fa-building me-1"></i> {{ __('HR.Departments') }}
                            </a>
                        </div>

                        <form method="GET" class="ms-auto d-flex gap-2">
                            <input type="hidden" name="type" value="{{ $type }}">
                            <input type="text" name="search" class="form-control" placeholder="{{ __('HR.SearchByNameOrEmail') }}" value="{{ request('search') }}">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>

                    @if($items->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ $type === 'staff' ? __('HR.Employee') : __('HR.Department') }}</th>
                                        @if($type === 'staff')
                                            <th>{{ __('HR.Department') }}</th>
                                        @endif
                                        <th>{{ __('HR.CurrentPolicy') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        <tr id="row-{{ $item->id }}">
                                            <td>
                                                @if($type === 'staff')
                                                    {{ $item->first_name . ' ' . $item->last_name }}<br>
                                                    <small class="text-muted">{{ $item->email }}</small>
                                                @else
                                                    {{ $item->name }}
                                                @endif
                                            </td>
                                            @if($type === 'staff')
                                                <td>
                                                    {{ $item->department?->name ?? __('HR.NoDepartment') }}
                                                </td>
                                            @endif
                                            <td>
                                                @php
                                                    $currentPolicy = $item->attendancePolicyAssignment?->policy;
                                                @endphp
                                                @if($currentPolicy)
                                                    <span class="badge bg-info">{{ $currentPolicy->name }}</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ __('HR.DefaultPolicy') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $items->appends(['type' => $type, 'search' => request('search')])->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">
                                {{ $type === 'staff' ? __('HR.NoStaffFound') : __('HR.NoDepartmentsFound') }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // تعيين سياسة (AJAX)
    document.querySelectorAll('.assign-btn').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const type = this.getAttribute('data-type');
            const select = document.querySelector(`.policy-select[data-id="${id}"]`);
            const policyId = select.value;

            if (!policyId) {
                alert('{{ __('HR.PleaseSelectPolicy') }}');
                return;
            }

            // جلب assignable_type الفعلي
            const assignableType = type === 'staff' ? 'App\\\\Models\\\\Staff' : 'App\\\\Models\\\\Department';

            axios.post('{{ route("HR.manager.policy-assignments.store") }}', {
                _token: '{{ csrf_token() }}',
                assignable_id: id,
                assignable_type: assignableType,
                policy_id: policyId
            })
            .then(response => {
                showAlert('success', response.data.success || '{{ __("HR.AssignmentSuccess") }}');
                // تحديث واجهة المستخدم
                const row = document.getElementById(`row-${id}`);
                const currentPolicyCell = row.querySelector('td:nth-child(3)');
                const policyOption = select.options[select.selectedIndex];
                currentPolicyCell.innerHTML = `<span class="badge bg-info">${policyOption.text}</span>`;
                // تحديث زر الحذف ليستخدم ID التعيين الجديد (سيتم تحميله عند إعادة التحميل)
                // أو يمكنك إضافة زر حذف ديناميكي إذا أردت (اختياري)
            })
            .catch(error => {
                const msg = error.response?.data?.message ||
                           error.response?.data?.errors?.policy_id?.[0] ||
                           error.response?.data?.errors?.assignable_id?.[0] ||
                           '{{ __("HR.ErrorOccurred") }}';
                showAlert('error', msg);
            });
        });
    });

    // إشعار بسيط
    function showAlert(type, message) {
        let alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        let icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
        let html = `
            <div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 15px; right: 15px; z-index: 1050; max-width: 350px;">
                <i class="fas ${icon} me-2"></i> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', html);
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) alert.remove();
        }, 5000);
    }
});
</script>
@endpush

@endsection