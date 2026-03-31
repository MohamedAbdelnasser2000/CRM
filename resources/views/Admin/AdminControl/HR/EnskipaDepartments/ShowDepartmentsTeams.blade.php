@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.departments-teams.index', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.DepartmentsAndTeams') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ $departmentModel->name }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-sitemap me-1"></i> {{ $departmentModel->name }}
                    </h4>
                    <div class="btn-group" role="group">
                        <a href="{{ route('HR.manager.departments-teams.index', ['locale' => app()->getLocale()]) }}" 
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> {{ __('hr.BackToList') }}
                        </a>
                        <a href="{{ route('HR.manager.departments-teams.edit', [$departmentModel->id, 'locale' => app()->getLocale()]) }}" 
                           class="btn btn-warning">
                            <i class="fas fa-edit"></i> {{ __('hr.Edit') }}
                        </a>
                        <form action="{{ route('HR.manager.departments-teams.destroy', $departmentModel->id) }}" 
                              method="POST" class="d-inline" 
                              onsubmit="return confirm('{{ __('hr.ConfirmDelete', ['name' => $departmentModel->name]) }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> {{ __('hr.Delete') }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- العمود الأيسر: معلومات القسم الأساسية -->
                        <div class="col-md-8">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-info-circle me-1"></i> {{ __('hr.DepartmentDetails') }}
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>{{ __('hr.NameEN') }}:</strong> {{ $departmentModel->name_en }}</p>
                                            <p><strong>{{ __('hr.DescriptionEN') }}:</strong> {{ $departmentModel->description_en ?? __('hr.NoDescription') }}</p>
                                        </div>
                                        <div class="col-md-6" dir="rtl">
                                            <p><strong>{{ __('hr.NameAR') }}:</strong> {{ $departmentModel->name_ar }}</p>
                                            <p><strong>{{ __('hr.DescriptionAR') }}:</strong> {{ $departmentModel->description_ar ?? __('hr.NoDescription') }}</p>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>{{ __('hr.ParentDepartment') }}:</strong> 
                                                @if($departmentModel->parent)
                                                    <a href="{{ route('HR.manager.departments-teams.show', [$departmentModel->parent->id, 'locale' => app()->getLocale()]) }}">
                                                        {{ $departmentModel->parent->name }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">{{ __('hr.MainDepartment') }}</span>
                                                @endif
                                            </p>
                                            <p><strong>{{ __('hr.CreatedBy') }}:</strong> 
                                                {{ $departmentModel->creator?->name ?? __('hr.System') }}
                                            </p>
                                            <p><strong>{{ __('hr.UpdatedAt') }}:</strong> 
                                                {{ $departmentModel->updated_at?->format('Y-m-d H:i') ?? __('hr.Never') }}
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>{{ __('hr.BudgetAllocated') }}:</strong> {{ number_format($departmentModel->budget_allocated, 2) }} EGP</p>
                                            <p><strong>{{ __('hr.BudgetSpent') }}:</strong> {{ number_format($departmentModel->budget_spent, 2) }} EGP</p>
                                            <p><strong>{{ __('hr.EmployeeCount') }}:</strong> {{ $departmentModel->employee_count }}</p>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>{{ __('hr.EstablishedAt') }}:</strong> 
                                                {{ $departmentModel->established_at?->format('Y-m-d') ?? __('hr.NotSet') }}
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>{{ __('hr.ReviewCycle') }}:</strong> 
                                                @if($departmentModel->review_cycle_start && $departmentModel->review_cycle_end)
                                                    {{ $departmentModel->review_cycle_start->format('Y-m-d') }} → {{ $departmentModel->review_cycle_end->format('Y-m-d') }}
                                                @else
                                                    <span class="text-muted">{{ __('hr.NotSet') }}</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <span class="badge bg-{{ $departmentModel->is_active ? 'success' : 'secondary' }}">
                                            {{ $departmentModel->is_active ? __('hr.Active') : __('hr.Inactive') }}
                                        </span>
                                        <span class="badge bg-{{ $departmentModel->is_visible_in_org_chart ? 'primary' : 'light' }} text-dark">
                                            {{ $departmentModel->is_visible_in_org_chart ? __('hr.VisibleInOrgChart') : __('hr.HiddenInOrgChart') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- الأقسام الفرعية -->
                            @if($departmentModel->children->isNotEmpty())
                                <div class="card">
                                    <div class="card-header">
                                        <i class="fas fa-layer-group me-1"></i> {{ __('hr.SubDepartments') }}
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-group">
                                            @foreach($departmentModel->children as $child)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('HR.manager.departments-teams.show', [$child->id, 'locale' => app()->getLocale()]) }}">
                                                        {{ $child->name }}
                                                    </a>
                                                    <span class="badge bg-secondary">{{ $child->employee_count }} {{ __('hr.Staff') }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- العمود الأيمن: مدير القسم -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <i class="fas fa-user-tie me-1"></i> {{ __('hr.DepartmentHead') }}
                                </div>
                                <div class="card-body text-center">
                                    @if($departmentModel->head)
                                        <div class="avatar avatar-xl mb-3">
                                            <img src="{{ $departmentModel->head->avatar ? asset('storage/' . $departmentModel->head->avatar) : asset('dist/img/profile.jpg') }}"
                                                 alt="{{ $departmentModel->head->name }}"
                                                 class="avatar-img rounded-circle border">
                                        </div>
                                        <h5>{{ $departmentModel->head->name }}</h5>
                                        <p class="text-muted">{{ $departmentModel->head->position ?? __('hr.NoPosition') }}</p>
                                        <p class="text-sm">
                                            <i class="fas fa-envelope me-1"></i> {{ $departmentModel->head->email }}
                                        </p>
                                        <p class="text-sm">
                                            <i class="fas fa-phone me-1"></i> {{ $departmentModel->head->phone }}
                                        </p>
                                        <a href="{{ route('HR.manager.Admins.show', [$departmentModel->head->uuid, 'locale' => app()->getLocale()]) }}"
                                           class="btn btn-outline-primary btn-sm mt-2">
                                            <i class="fas fa-user me-1"></i> {{ __('hr.ViewProfile') }}
                                        </a>
                                    @else
                                        <div class="py-4">
                                            <i class="fas fa-exclamation-triangle text-warning fa-2x mb-2"></i>
                                            <p class="text-muted">{{ __('hr.NoHeadAssigned') }}</p>
                                            <a href="{{ route('HR.manager.departments-teams.edit', [$departmentModel->id, 'locale' => app()->getLocale()]) }}"
                                               class="btn btn-sm btn-primary">
                                                {{ __('hr.AssignHead') }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection