@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('HR.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('HR.LeaveTypes') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-umbrella-beach me-1"></i> {{ __('HR.LeaveTypes') }}
                    </h4>
                    @if(auth()->user()->hasPermission('create_leave_type'))
                        <a href="{{ route('HR.manager.leave-type.create', ['locale' => app()->getLocale()]) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> {{ __('HR.CreateNewLeaveType') }}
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
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- شريط البحث -->
                    <form method="GET" class="mb-4">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="{{ __('HR.SearchByNameOrCode') }}" value="{{ request('search') }}">
                            <button class="btn btn-outline-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>

                    <!-- جدول أنواع الإجازات -->
                    @if($leaveTypes->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('HR.Name') }}</th>
                                        <th>{{ __('HR.Code') }}</th>
                                        <th>{{ __('HR.DefaultDays') }}</th>
                                        <th>{{ __('HR.IsPaid') }}</th>
                                        <th>{{ __('HR.CanAccrue') }}</th>
                                        <th>{{ __('HR.RequiresAttachment') }}</th>
                                        <th style="width: 120px;">{{ __('HR.Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($leaveTypes as $type)
                                        <tr>
                                            <td>{{ $type->name }}</td>
                                            <td><code>{{ $type->code }}</code></td>
                                            <td>{{ $type->default_days_per_year }}</td>
                                            <td>
                                                @if($type->is_paid)
                                                    <span class="badge bg-success">{{ __('HR.Yes') }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ __('HR.No') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($type->can_accrue)
                                                    <span class="badge bg-info">{{ __('HR.Yes') }}</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ __('HR.No') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($type->requires_attachment)
                                                    <span class="badge bg-warning">{{ __('HR.Yes') }}</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ __('HR.No') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if(auth()->user()->hasPermission('edit_leave_type'))
                                                    <a href="{{ route('HR.manager.leave-type.edit', $type->id) }}" 
                                                        class="btn btn-sm btn-warning" title="{{ __('HR.Edit') }}">
                                                            <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                                @if(auth()->user()->hasPermission('destroy_leave_type'))
                                                    <form action="{{ route('HR.manager.leave-type.destroy', $type->id) }}" 
                                                          method="POST" style="display:inline;" onsubmit="return confirm('{{ __('HR.ConfirmDeleteLeaveType') }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" title="{{ __('HR.Delete') }}">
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
                            {{ $leaveTypes->appends(['search' => request('search')])->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">{{ __('HR.NoLeaveTypesFound') }}</p>
                            @if(auth()->user()->hasPermission('manage_leave_types'))
                                <a href="{{ route('HR.manager.leave-type.create', ['locale' => app()->getLocale()]) }}" class="btn btn-primary mt-2">
                                    <i class="fas fa-plus me-1"></i> {{ __('HR.CreateFirstLeaveType') }}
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