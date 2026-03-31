@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.dashboard') }}">{{ __('Sales Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Team Overview') }}</li>
@endsection

@section('content')
<div class="row">
    <!-- إحصائيات الفريق -->
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>{{ __('Team Statistics') }}</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="card bg-primary bg-gradient text-white border-0">
                            <div class="card-body text-center p-3">
                                <div class="display-4 fw-bold">{{ $teamStats['total_leads'] }}</div>
                                <small class="text-white-50">{{ __('Total Leads') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning bg-gradient text-white border-0">
                            <div class="card-body text-center p-3">
                                <div class="display-4 fw-bold">{{ $teamStats['new_leads'] }}</div>
                                <small class="text-white-50">{{ __('New Leads') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success bg-gradient text-white border-0">
                            <div class="card-body text-center p-3">
                                <div class="display-4 fw-bold">{{ $teamStats['confirmed_leads'] }}</div>
                                <small class="text-white-50">{{ __('Confirmed') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-secondary bg-gradient text-white border-0">
                            <div class="card-body text-center p-3">
                                <div class="display-4 fw-bold">{{ $teamStats['agents_count'] }}</div>
                                <small class="text-white-50">{{ __('Team Members') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- قائمة الوكلاء -->
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-gradient-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>{{ __('Team Members') }}</h5>
                <span class="badge bg-light text-dark" >{{ $salseteam->count() }} {{ __('Agents') }}</span>
            </div>
            <div class="card-body">
                @if($salseteam->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">{{ __('Avatar') }}</th>
                                    <th width="15%">{{ __('Name') }}</th>
                                    <th width="10%">{{ __('Position') }}</th>
                                    <th width="7%">{{ __('Total Calls') }}</th> <!-- ✅ الإجمالي -->
                                     <th width="10%">{{ __('Overall Quality') }}</th> <!-- ✅ العام --> 
                                    <th width="7%">{{ __('Conversion') }}</th>
                                    <th width="7%">{{ __('Total Leads') }}</th>
                                    <th width="8%">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($salseteam as $agent)
                                <tr>
                                    <td>
                                        @if($agent->avatar)
                                            <img src="{{ $agent->avatar_url }}" width="40" height="40" class="rounded-circle border">
                                        @else
                                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center border" style="width:40px;height:40px;">
                                                <span class="fw-bold">{{ substr($agent->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong class="text-primary">{{ $agent->name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-envelope me-1"></i>{{ $agent->email }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $agent->position ?? __('Sales Agent') }}</span>
                                    </td>
                                    <td>  
                                        <small class="text-muted">{{ $agent->total_calls }}</small>
                                    </td> 
                                    <td> <!-- ✅ تقييم الجودة العام -->
                                        @if($agent->overall_review_count > 0)
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="progress mb-1" style="height: 8px; width: 80px;">
                                                    <div class="progress-bar bg-{{ $agent->overall_performance_color }}" 
                                                        role="progressbar" 
                                                        style="width: {{ ($agent->overall_avg_quality_score / 5) * 100 }}%">
                                                    </div>
                                                </div>
                                                <span class="badge bg-{{ $agent->overall_performance_color }} fs-6" style="color: #000 !important;">
                                                    {{ $agent->overall_avg_quality_score }}/5
                                                </span>
                                                <small class="text-muted mt-1">
                                                    {{ $agent->overall_review_count }} {{ __('Reviews') }}
                                                </small>
                                            </div>
                                        @else
                                            <div class="text-center">
                                                <span class="badge bg-secondary fs-6">-</span>
                                                <br>
                                                <small class="text-muted mt-1">{{ __('No reviews') }}</small>
                                            </div>
                                        @endif
                                    </td> 
                                    <td> <!-- معدل التحويل -->
                                        @if($agent->total_calls_reviewed > 0)
                                            <span class="badge bg-{{ $agent->conversion_rate >= 40 ? 'success' : ($agent->conversion_rate >= 25 ? 'warning' : 'danger') }} fs-6">
                                                {{ $agent->conversion_rate }}%
                                            </span>
                                        @else
                                            <span class="badge bg-secondary fs-6">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary fs-6">{{ $agent->total_leads }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('sales.manager.team.agent-profile', $agent->uuid) }}"
                                        class="btn btn-sm btn-primary"
                                        title="{{ __('View Profile') }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('sales.manager.team.agent-leads', $agent->uuid) }}" 
                                        class="btn btn-sm btn-success mt-1"
                                        title="{{ __('View Leads') }}">
                                            <i class="fas fa-list"></i>
                                        </a>
                                        <a href="{{ route('sales.manager.team.agent-calls', $agent->uuid) }}" 
                                        class="btn btn-sm btn-info mt-1"
                                        title="{{ __('View All Calls') }}">
                                            <i class="fas fa-phone"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                @else
                    <div class="alert alert-warning text-center py-5">
                        <i class="fas fa-users-slash fa-3x mb-3"></i>
                        <p class="mb-0">{{ __('No team members found in this department.') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
    border-radius: 0.5rem;
}

.card-header {
    border-radius: 0.5rem 0.5rem 0 0 !important;
}

.table thead th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
}

.badge {
    font-weight: 600;
    padding: 0.5rem 0.75rem;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.bg-purple {
    background-color: #6f42c1 !important;
}

.bg-orange {
    background-color: #fd7e14 !important;
}
</style>
@endpush