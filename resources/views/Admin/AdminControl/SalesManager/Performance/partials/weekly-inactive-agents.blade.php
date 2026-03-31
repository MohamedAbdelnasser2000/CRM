<div class="card-header bg-danger text-white">
    <h5 class="mb-0 fw-bold">
        <i class="fas fa-user-slash me-2"></i> {{ __('Inactive Agents') }}
        <small class="ms-2">({{ __('This Week') }})</small>
    </h5>
</div>
<div class="card-body">
    <div class="alert alert-warning mb-3">
        <i class="fas fa-bell me-1"></i> {{ __('These agents have not recorded any performance this week.') }}
    </div>
    <ul class="list-group list-group-flush">
        @foreach($inactiveAgents as $agentId)
            @php
                $agent = \App\Models\Admin::find($agentId);
            @endphp
            @if($agent)
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                <div class="d-flex align-items-center">
                    @if($agent->avatar)
                        <img src="{{ asset($agent->avatar) }}" width="35" height="35" class="rounded-circle me-2 border">
                    @else
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:35px;height:35px;">
                            <span>{{ substr($agent->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <span class="fw-medium">{{ $agent->name }}</span>
                </div>
                <span class="badge bg-danger px-3 py-2">{{ __('No Activity') }}</span>
            </li>
            @endif
        @endforeach
    </ul>
</div>