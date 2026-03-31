@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard') }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.StaffManagement') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-users me-1"></i> {{ __('hr.StaffManagement') }}
                    </h4>

                    <div class="d-flex flex-wrap gap-2">
                        <!-- Download Template -->
                        <a href="{{ route('HR.manager.staff.template') }}" 
                           class="btn btn-info" title="{{ __('hr.DownloadImportTemplate') }}">
                            <i class="fas fa-file-download me-1"></i> {{ __('hr.Template') }}
                        </a>

                        <!-- Export Button -->
                        <a href="{{ request()->fullUrlWithQuery(['export' => 1]) }}" 
                           class="btn btn-success" title="{{ __('hr.ExportToExcel') }}">
                            <i class="fas fa-file-excel me-1"></i> {{ __('hr.Export') }}
                        </a>

                        <!-- Import Button (opens modal or form) -->
                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#importModal">
                            <i class="fas fa-file-import me-1"></i> {{ __('hr.Import') }}
                        </button>

                        <!-- Add New Staff -->
                        <a href="{{ route('HR.manager.staff.create') }}" 
                           class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i> {{ __('hr.NewStaffMember') }}
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Search Form -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <form method="GET" class="d-flex gap-2 align-items-end">
                                <div class="flex-grow-1">
                                    <label for="department_id" class="form-label">{{ __('hr.Department') }}</label>
                                    <select name="department_id" id="department_id" class="form-control">
                                        <option value="">{{ __('hr.AllDepartments') }}</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-outline-secondary h-100">{{ __('hr.Filter') }}</button>
                                </div>
                                <div>
                                    <a href="{{ route('HR.manager.staff.index') }}" 
                                       class="btn btn-outline-secondary h-100">{{ __('hr.Reset') }}</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Staff Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5>{{ __('hr.TotalStaff') }}</h5>
                                    <p class="display-6">{{ $staff->total() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success">
                                <div class="card-body text-center">
                                    <h5>{{ __('hr.WithSystemAccess') }}</h5>
                                    <p class="display-6 text-white">{{ $staff->where('has_system_access', true)->count() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning">
                                <div class="card-body text-center">
                                    <h5>{{ __('hr.FullTime') }}</h5>
                                    <p class="display-6 text-dark">{{ $staff->where('employment_type', 'full_time')->count() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info">
                                <div class="card-body text-center">
                                    <h5>{{ __('hr.PartTime') }}</h5>
                                    <p class="display-6 text-white">{{ $staff->where('employment_type', 'part_time')->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Staff Table -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('hr.Name') }}</th>
                                    <th>{{ __('hr.Department') }}</th>
                                    <th>{{ __('hr.EmploymentType') }}</th>
                                    <th>{{ __('hr.Salary') }}</th>
                                    <th>{{ __('hr.SystemAccess') }}</th>
                                    <th>{{ __('hr.Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($staff as $member)
                                    <tr>
                                        <td>
                                            <strong>{{ $member->first_name }} {{ $member->last_name }}</strong><br>
                                            <small class="text-muted">{{ $member->email }}</small>
                                        </td>
                                        <td>
                                            @if($member->department)
                                                <span class="badge bg-primary">{{ $member->department->name }}</span>
                                            @else
                                                <span class="text-muted">{{ __('hr.NoDepartment') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($member->employment_type == 'full_time')
                                                <span class="badge bg-success">{{ __('hr.FullTime') }}</span>
                                            @elseif($member->employment_type == 'part_time')
                                                <span class="badge bg-warning">{{ __('hr.PartTime') }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ __('hr.Contractor') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ number_format($member->salaryStructure->basic_salary, 2) }} EGP / 
                                            @if($member->salary_type == 'hourly')
                                                {{ __('hr.Hour') }}
                                            @elseif($member->salary_type == 'daily')
                                                {{ __('hr.Day') }}
                                            @elseif($member->salary_type == 'weekly')
                                                {{ __('hr.Week') }}
                                            @else
                                                {{ __('hr.Month') }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($member->has_system_access)
                                                <span class="badge bg-success">{{ __('hr.Yes') }}</span>
                                                @if($member->adminAccount && $member->adminAccount->is_active)
                                                    <br><small class="text-success">{{ __('hr.AccountActive') }}</small>
                                                @else
                                                    <br><small class="text-warning">{{ __('hr.AccountInactive') }}</small>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary">{{ __('hr.No') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('HR.manager.staff.show', [$member->id]) }}" 
                                               class="btn btn-sm btn-outline-primary" title="{{ __('hr.ViewDetails') }}">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('HR.manager.staff.edit', [$member->id]) }}" 
                                               class="btn btn-sm btn-outline-warning" title="{{ __('hr.Edit') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('HR.manager.staff.destroy', $member->id) }}" 
                                                  method="POST" class="d-inline" 
                                                  onsubmit="return confirm('{{ __('hr.ConfirmDeleteStaff', ['name' => $member->first_name]) }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('hr.Delete') }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            {{ __('hr.NoStaffMembersFound') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-end mt-3">
                            {{ $staff->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">{{ __('hr.ImportStaffFromExcel') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('HR.manager.staff.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="import_file" class="form-label">{{ __('hr.SelectExcelFile') }}</label>
                        <input type="file" class="form-control" id="import_file" name="file" accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">
                            {{ __('hr.UseTemplateDownloaded') }}
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('hr.Cancel') }}</button>
                    <button type="submit" class="btn btn-warning">{{ __('hr.Import') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection