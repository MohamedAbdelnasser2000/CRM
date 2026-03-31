@extends('layouts.Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('sales.manager.leads.index') }}">{{ __('SalesManager.AllLeads') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ $lead->full_name }}</li>
@endsection

@section('content')
<div class="col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-user me-1"></i> {{ $lead->full_name }}
                <span class="badge {{
                    $lead->status == 'new' ? 'bg-light text-dark' :
                    ($lead->status == 'contacted' ? 'bg-warning text-dark' :
                    ($lead->status == 'qualified' ? 'bg-success' :
                    ($lead->status == 'converted' ? 'bg-info' : 'bg-danger')))
                }} ms-2">
            </h4>
            <div class="btn-group">
                <a href="{{ route('sales.manager.leads.edit', $lead) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> {{ __('Edit') }}
                </a>
                <a href="{{ route('sales.manager.leads.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> {{ __('Back') }}
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <!-- الجانب الأيسر: المعلومات الأساسية -->
                <div class="col-md-6">
                    <h5 class="mb-3 border-bottom pb-2"><i class="fas fa-id-card me-1"></i> {{ __('Personal Information') }}</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><strong>{{ __('Full Name') }}:</strong> {{ $lead->full_name ?? '—' }}</li>
                        <li class="mb-2"><strong>{{ __('Phone') }}:</strong> 
                            @if($lead->phone)
                                <a href="tel:{{ $lead->phone }}" class="text-decoration-none">{{ $lead->phone }}</a>
                            @else
                                —
                            @endif
                        </li>
                        <li class="mb-2"><strong>{{ __('Email') }}:</strong> 
                            @if($lead->email)
                                <a href="mailto:{{ $lead->email }}" class="text-decoration-none">{{ $lead->email }}</a>
                            @else
                                —
                            @endif
                        </li>
                        <li class="mb-2"><strong>{{ __('Source') }}:</strong> 
                            @if($lead->leadSource)
                                <span class="badge bg-info">{{ $lead->leadSource->name }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('Manual Entry') }}</span>
                            @endif
                        </li>
                        <li class="mb-2"><strong>{{ __('Created At') }}:</strong> {{ $lead->created_at?->format('d/m/Y H:i') }}</li>
                        <li class="mb-2"><strong>{{ __('Days Since Created') }}:</strong> {{ $lead->days_since_created }}</li>
                    </ul>

                    <h5 class="mt-4 mb-3 border-bottom pb-2"><i class="fas fa-graduation-cap me-1"></i> {{ __('Academic Information') }}</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><strong>{{ __('University') }}:</strong> {{ $lead->university ?? '—' }}</li>
                        <li class="mb-2"><strong>{{ __('Faculty') }}:</strong> {{ $lead->faculty ?? '—' }}</li>
                        <li class="mb-2"><strong>{{ __('Academic Year') }}:</strong> {{ $lead->academic_year ?? '—' }}</li>
                    </ul>
                </div>

                <!-- الجانب الأيمن: التفاصيل التشغيلية -->
                <div class="col-md-6">
                    <h5 class="mb-3 border-bottom pb-2"><i class="fas fa-tasks me-1"></i> {{ __('Lead Details') }}</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><strong>{{ __('Preferred Course') }}:</strong> 
                            @if($lead->preferredCourse)
                                {{ $lead->preferredCourse->title }}
                            @else
                                —
                            @endif
                        </li>
                        <li class="mb-2"><strong>{{ __('Course Instance') }}:</strong> 
                            @if($lead->preferredInstance)
                                {{ $lead->preferredInstance->name ?? $lead->preferredInstance->id }}
                            @else
                                —
                            @endif
                        </li>
                        <li class="mb-2"><strong>{{ __('Assigned To') }}:</strong> 
                            @if($lead->assignee)
                                {{ $lead->assignee->name }}
                            @else
                                <span class="text-muted">{{ __('Unassigned') }}</span>
                            @endif
                        </li>
                        <li class="mb-2"><strong>{{ __('Created By') }}:</strong> 
                            @if($lead->creator)
                                {{ $lead->creator->name }}
                            @else
                                {{ __('System') }}
                            @endif
                        </li>
                        <li class="mb-2"><strong>{{ __('Is Active') }}:</strong> 
                            @if($lead->is_active)
                                <span class="badge bg-success">{{ __('Yes') }}</span>
                            @else
                                <span class="badge bg-danger">{{ __('No') }}</span>
                            @endif
                        </li>
                    </ul>

                    @if($lead->notes)
                        <h5 class="mt-4 mb-3 border-bottom pb-2"><i class="fas fa-sticky-note me-1"></i> {{ __('Notes') }}</h5>
                        <p class="text-muted">{{ $lead->notes }}</p>
                    @endif

                    @if($lead->has_scholarship_application)
                        <div class="alert alert-info mt-4">
                            <i class="fas fa-hand-holding-usd me-1"></i> 
                            {{ __('This lead has :count scholarship application(s).', ['count' => $lead->scholarshipApplications->count()]) }}
                            @if($lead->pending_scholarship_count > 0)
                                <span class="badge bg-warning text-dark ms-2">
                                    {{ $lead->pending_scholarship_count }} {{ __('Pending') }}
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- إجراءات سريعة -->
            <div class="mt-4 pt-3 border-top">
                <h5><i class="fas fa-bolt me-1"></i> {{ __('Quick Actions') }}</h5>
                <div class="btn-group mt-2">
                    @if(!$lead->assignee || $lead->assignee->id !== auth()->id())
                        <form action="{{ route('sales.manager.leads.assign', $lead) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="assigned_to" value="{{ auth()->id() }}">
                            <button type="submit" class="btn btn-success"
                                onclick="return confirm('{{ __('Assign this lead to yourself?') }}')">
                                <i class="fas fa-user-check me-1"></i> {{ __('Assign to Me') }}
                            </button>
                        </form>
                    @endif

                    @if(in_array($lead->status, ['new', 'contacted']))
                        <form action="{{ route('sales.manager.leads.update-status', $lead) }}" method="POST" class="d-inline ms-2">
                            @csrf
                            <input type="hidden" name="status" value="qualified">
                            <button type="submit" class="btn btn-warning"
                                onclick="return confirm('{{ __('Mark as Qualified?') }}')">
                                <i class="fas fa-thumbs-up me-1"></i> {{ __('Qualify Lead') }}
                            </button>
                        </form>
                    @endif

                    @if($lead->status === 'qualified')
                        <button class="btn btn-primary ms-2" disabled>
                            <i class="fas fa-check me-1"></i> {{ __('Ready for Handoff') }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection