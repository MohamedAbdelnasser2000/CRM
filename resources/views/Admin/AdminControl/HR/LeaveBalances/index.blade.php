@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.LeaveBalances') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-balance-scale me-1"></i> {{ __('hr.LeaveBalances') }}
                    </h4>
                    @if(auth()->user()->hasPermission('create_leave_balance'))
                        <a href="{{ route('HR.manager.leave-balance.create', ['locale' => app()->getLocale()]) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> {{ __('hr.CreateNewBalance') }}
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

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            @foreach ($errors->all() as $error)
                                <div>{{ __($error) }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- شريط التصفية -->
                    <form method="GET" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">{{ __('hr.Year') }}</label>
                                <select name="year" class="form-select">
                                    @for($y = now()->year - 2; $y <= now()->year + 2; $y++)
                                        <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">{{ __('hr.Staff') }}</label>
                                <select name="staff_id" class="form-select">
                                    <option value="">{{ __('hr.AllStaff') }}</option>
                                    @foreach($staffMembers as $staff)
                                        <option value="{{ $staff->id }}" {{ request('staff_id') == $staff->id ? 'selected' : '' }}>
                                            {{ $staff->first_name . ' ' . $staff->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">{{ __('hr.LeaveType') }}</label>
                                <select name="leave_type_id" class="form-select">
                                    <option value="">{{ __('hr.AllTypes') }}</option>
                                    @foreach($leaveTypes as $type)
                                        <option value="{{ $type->id }}" {{ request('leave_type_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-filter me-1"></i> {{ __('hr.Filter') }}
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- جدول الأرصدة -->
                    @if($balances->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('hr.Employee') }}</th>
                                        <th>{{ __('hr.LeaveType') }}</th>
                                        <th>{{ __('hr.Year') }}</th>
                                        <th>{{ __('hr.TotalAllocated') }}</th>
                                        <th>{{ __('hr.Used') }}</th>
                                        <th>{{ __('hr.Remaining') }}</th>
                                        <th style="width: 120px;">{{ __('hr.Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($balances as $balance)
                                        <tr>
                                            <td>
                                                {{ $balance->staff->first_name . ' ' . $balance->staff->last_name }}<br>
                                                <small class="text-muted">{{ $balance->staff->email }}</small>
                                            </td>
                                            <td>{{ $balance->leaveType->name }}</td>
                                            <td>{{ $balance->for_year }}</td>
                                            <td>{{ number_format($balance->total_allocated, 2) }}</td>
                                            <td>{{ number_format($balance->used, 2) }}</td>
                                            <td>
                                                @php
                                                    $remaining = $balance->remaining;
                                                    $badgeClass = $remaining > 0 ? 'bg-success' : 'bg-secondary';
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">{{ number_format($remaining, 2) }}</span>
                                            </td>
                                            <td>
                                                @if(auth()->user()->hasPermission('edit_leave_balance'))
                                                    {{-- ✅ تم التصحيح: استخدام 'leaveBalance' كمفتاح للمعلمة --}}
                                                    <a href="{{ route('HR.manager.leave-balance.edit', [
                                                        'leaveBalance' => $balance->id,
                                                        'locale' => app()->getLocale()
                                                    ]) }}" class="btn btn-sm btn-warning" title="{{ __('hr.Edit') }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                                @if(auth()->user()->hasPermission('destroy_leave_balance'))
                                                    {{-- ✅ تم التصحيح: استخدام 'leaveBalance' كمفتاح للمعلمة --}}
                                                    <form action="{{ route('HR.manager.leave-balance.destroy', [
                                                            'leaveBalance' => $balance->id,
                                                            'locale' => app()->getLocale()
                                                        ]) }}" 
                                                          method="POST" 
                                                          style="display:inline;" 
                                                          onsubmit="return confirm('{{ __('hr.ConfirmDeleteBalance') }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                {{ $balance->used > 0 ? 'disabled' : '' }}
                                                                title="{{ $balance->used > 0 ? __('hr.CannotDeleteUsedBalance') : __('hr.Delete') }}">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- ترقيم الصفحات -->
                        <div class="mt-3">
                            {{ $balances->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">{{ __('hr.NoLeaveBalancesFound') }}</p>
                            @if(auth()->user()->hasPermission('manage_leave_balances'))
                                <a href="{{ route('HR.manager.leave-balance.create', ['locale' => app()->getLocale()]) }}" class="btn btn-primary mt-2">
                                    <i class="fas fa-plus me-1"></i> {{ __('hr.CreateFirstBalance') }}
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection