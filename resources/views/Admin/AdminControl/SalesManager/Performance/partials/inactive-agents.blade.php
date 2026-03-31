@if($inactiveAgents->count() > 0 && $selectedDate->isToday())
<div class="card mt-4">
    <div class="card-header bg-danger text-white">
        <i class="fas fa-exclamation-triangle me-1"></i> {{ __('Inactive Agents') }} - {{ __('Today') }}
    </div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            @foreach($inactiveAgents as $agentId)
                @php
                    $agent = \App\Models\Admin::find($agentId);
                @endphp
                @if($agent)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        @if($agent->avatar)
                            <img src="{{ asset($agent->avatar) }}" width="30" height="30" class="rounded-circle me-2">
                        @else
                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:30px;height:30px;">
                                <span>{{ substr($agent->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <span>{{ $agent->name }}</span>
                    </div>
                    <span class="badge bg-danger">{{ __('No Activity') }}</span>
                </li>
                @endif
            @endforeach
        </ul>
        <div class="alert alert-warning mt-3 mb-0">
            <i class="fas fa-bell me-1"></i> {{ __('These agents have not recorded any performance today.') }}
        </div>
    </div>
</div>
@endif