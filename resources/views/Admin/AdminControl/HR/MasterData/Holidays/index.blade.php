@extends('layouts.Dashboard')

@section('title', __('HR.Holidays'))

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0">
                        <i class="fas fa-calendar-alt me-2 text-primary"></i>
                        {{ __('HR.Holidays') }}
                    </h2>
                    <nav aria-label="breadcrumb" class="mt-2">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('HR.manager.dashboard') }}">{{ __('HR.HRDashboard') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('HR.Holidays') }}</li>
                        </ol>
                    </nav>
                </div>
                @if(Auth::guard('admin')->user()->hasPermission('create_holiday'))
                    <a href="{{ route('HR.manager.holidays.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>{{ __('HR.AddNewHoliday') }}
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Alerts Section -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('HR.manager.holidays.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">{{ __('HR.Search') }}</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="{{ __('HR.SearchByName') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="year" class="form-label">{{ __('HR.Year') }}</label>
                        <select class="form-select" id="year" name="year">
                            <option value="">{{ __('HR.AllYears') }}</option>
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-info me-2">
                            <i class="fas fa-filter me-1"></i>{{ __('HR.Filter') }}
                        </button>
                        <a href="{{ route('HR.manager.holidays.index') }}" class="btn btn-secondary">
                            <i class="fas fa-redo me-1"></i>{{ __('HR.Reset') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Holidays Table -->
    <div class="card">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>{{ __('HR.HolidaysList') }}
                </h5>
                <span class="badge bg-primary">{{ $holidays->total() }} {{ __('HR.Records') }}</span>
            </div>
        </div>
        <div class="card-body p-0">
            @if($holidays->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="20%">{{ __('HR.NameAr') }}</th>
                                <th width="20%">{{ __('HR.NameEn') }}</th>
                                <th width="15%">{{ __('HR.Date') }}</th>
                                <th width="10%">{{ __('HR.IsRecurring') }}</th>
                                <th width="15%">{{ __('HR.CreatedAt') }}</th>
                                <th width="15%" class="text-center">{{ __('HR.Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($holidays as $index => $holiday)
                                <tr>
                                    <td>{{ $holidays->firstItem() + $index }}</td>
                                    <td>
                                        <strong>{{ $holiday->name_ar }}</strong>
                                    </td>
                                    <td>{{ $holiday->name_en }}</td>
                                    <td>
                                        <span class="badge bg-{{ $holiday->date->isPast() ? 'secondary' : 'info' }}">
                                            {{ $holiday->date->format('Y-m-d') }}
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            {{ $holiday->date->diffForHumans(['syntax' => Carbon\CarbonInterface::DIFF_ABSOLUTE]) }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        @if($holiday->is_recurring)
                                            <span class="badge bg-success">
                                                <i class="fas fa-sync-alt me-1"></i>{{ __('HR.Yes') }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times me-1"></i>{{ __('HR.No') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $holiday->created_at->format('Y-m-d H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if(Auth::guard('admin')->user()->hasPermission('view_holidays'))
                                                <a href="{{ route('HR.manager.holidays.show', $holiday->id) }}" 
                                                   class="btn btn-sm btn-info" 
                                                   title="{{ __('HR.View') }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @endif
                                            
                                            @if(Auth::guard('admin')->user()->hasPermission('edit_holiday'))
                                                <a href="{{ route('HR.manager.holidays.edit', $holiday->id) }}" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="{{ __('HR.Edit') }}">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                            
                                            @if(Auth::guard('admin')->user()->hasPermission('delete_holiday'))
                                                <form action="{{ route('HR.manager.holidays.destroy', $holiday->id) }}" 
                                                      method="POST" 
                                                      class="d-inline" 
                                                      onsubmit="return confirmDelete('{{ $holiday->name_ar }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            title="{{ __('HR.Delete') }}">
                                                        <i class="fas fa-trash"></i>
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
                <div class="card-footer bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">
                                {{ __('HR.Showing') }} 
                                <strong>{{ $holidays->firstItem() }}</strong> 
                                {{ __('HR.To') }} 
                                <strong>{{ $holidays->lastItem() }}</strong> 
                                {{ __('HR.Of') }} 
                                <strong>{{ $holidays->total() }}</strong> 
                                {{ __('HR.Records') }}
                            </small>
                        </div>
                        <div>
                            {{ $holidays->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">{{ __('HR.NoHolidaysFound') }}</h5>
                    <p class="text-muted">{{ __('HR.NoHolidaysMessage') }}</p>
                    @if(Auth::guard('admin')->user()->hasPermission('create_holiday'))
                        <a href="{{ route('HR.manager.holidays.create') }}" class="btn btn-primary mt-2">
                            <i class="fas fa-plus me-2"></i>{{ __('HR.AddFirstHoliday') }}
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .table th {
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .badge {
        font-weight: 500;
    }
    
    .btn-group .btn {
        margin: 0 1px;
    }
    
    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border: none;
        border-radius: 0.5rem;
    }
    
    .card-header {
        border-bottom: 1px solid #e9ecef;
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        content: var(--bs-breadcrumb-divider, "/");
    }
</style>
@endsection

@section('scripts')
<script>
    function confirmDelete(name) {
        return confirm("{{ __('HR.ConfirmDelete') }}\n\n" + name + "\n\n{{ __('HR.AreYouSure') }}");
    }

    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });

    // Filter form auto-submit on change (optional)
    // document.getElementById('year').addEventListener('change', function() {
    //     document.getElementById('filterForm').submit();
    // });
</script>
@endsection