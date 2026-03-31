@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('HR.manager.dashboard', ['locale' => app()->getLocale()]) }}">
            {{ __('hr.HRDashboard') }}
        </a>
    </li>
    <li class="breadcrumb-item active">{{ __('hr.DeletedDepartments') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-trash me-1"></i> {{ __('hr.DeletedDepartments') }}
                    </h4>
                    <a href="{{ route('HR.manager.departments-teams.index', ['locale' => app()->getLocale()]) }}" 
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> {{ __('hr.BackToActiveDepartments') }}
                    </a>
                </div>

                <div class="card-body">
                    @if($departments->isEmpty())
                        <div class="text-center py-4">
                            <i class="fas fa-folder-open text-muted" style="font-size: 3rem;"></i>
                            <p class="mt-2 text-muted">{{ __('hr.NoDeletedDepartments') }}</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('hr.Department') }}</th>
                                        <th>{{ __('hr.Head') }}</th>
                                        <th>{{ __('hr.StaffCount') }}</th>
                                        <th>{{ __('hr.DeletedAt') }}</th>
                                        <th>{{ __('hr.Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($departments as $dept)
                                        <tr>
                                            <td>
                                                <strong>{{ $dept->name }}</strong>
                                                @if($dept->parent_id)
                                                    <br><small class="text-muted">↳ {{ $dept->parent->name ?? __('hr.Main') }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($dept->head)
                                                    {{ $dept->head->name }}<br>
                                                    <small class="text-muted">{{ $dept->head->position ?? __('hr.NoPosition') }}</small>
                                                @else
                                                    <span class="text-warning">{{ __('hr.NeedsHead') }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $dept->employee_count }}</td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $dept->deleted_at?->translatedFormat('d M Y H:i') ?? '-' }}
                                                </small>
                                            </td>
                                            <td>
                                                <!-- زر الاستعادة -->
                                                <form action="{{ route('HR.manager.departments-teams.restore', [
                                                        'department' => $dept->id,
                                                        'locale' => app()->getLocale()
                                                    ]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" 
                                                            onclick="return confirm('{{ __('hr.ConfirmRestoreDepartment', ['name' => $dept->name]) }}')">
                                                        <i class="fas fa-undo"></i> {{ __('hr.Restore') }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection