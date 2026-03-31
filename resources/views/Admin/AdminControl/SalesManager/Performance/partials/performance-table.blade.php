<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-tachometer-alt me-1"></i> 
            {{ __('Agent Performance') }} - 
            <span class="text-muted">{{ $selectedDate->format('F d, Y') }}</span>
        </h5>
        <span class="badge bg-{{ $selectedDate->isToday() ? 'primary' : 'secondary' }}">
            {{ $selectedDate->isToday() ? __('Today') : __('Selected Date') }}
        </span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('Agent') }}</th>
                        <th>{{ __('Calls') }}</th>
                        <th>{{ __('L-H') }}</th>
                        <th>{{ __('Conversions') }}</th>
                        <th>{{ __('C-R') }}</th>
                        <th>{{ __('Q-S') }}</th>
                        <th>{{ __('R') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($todayPerformance as $perf)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($perf->agent->avatar)
                                    <img src="{{ asset($perf->agent->avatar) }}" width="35" height="35" class="rounded-circle me-2">
                                @else
                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:35px;height:35px;">
                                        <span>{{ substr($perf->agent->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <strong>{{ $perf->agent->name }}</strong>
                                @if($perf->total_calls == 0)
                                    <span class="badge bg-light text-dark ms-2">{{ __('No Activity') }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($perf->total_calls > 0)
                                <span class="badge bg-primary">{{ $perf->total_calls }}</span>
                            @else
                                <span class="badge bg-secondary">0</span>
                            @endif
                        </td>
                        <td>{{ $perf->leads_handled }}</td>
                        <td>
                            @if($perf->converted_leads > 0)
                                <span class="badge bg-success">{{ $perf->converted_leads }}</span>
                            @else
                                <span class="badge bg-secondary">0</span>
                            @endif
                        </td>
                        <td>
                            @if($perf->total_calls > 0)
                                <span class="badge bg-{{ $perf->conversion_rate >= 30 ? 'success' : ($perf->conversion_rate >= 15 ? 'warning' : 'danger') }}">
                                    {{ number_format($perf->conversion_rate, 1) }}%
                                </span>
                            @else
                                <span class="badge bg-secondary">0%</span>
                            @endif
                        </td>
                        <td>
                            @if($perf->total_calls > 0 && $perf->quality_score > 0)
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-{{ $perf->quality_score >= 90 ? 'success' : ($perf->quality_score >= 70 ? 'warning' : 'danger') }}" 
                                         role="progressbar" style="width: {{ $perf->quality_score }}%" 
                                         aria-valuenow="{{ $perf->quality_score }}" aria-valuemin="0" aria-valuemax="100">
                                        {{ $perf->quality_score }}%
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">{{ __('No Reviews') }}</span>
                            @endif
                        </td>
                        <td>
                            @if($perf->daily_rank)
                                <span class="badge bg-{{ $perf->daily_rank == 1 ? 'warning' : 'secondary' }} fs-6">
                                    #{{ $perf->daily_rank }}
                                    @if($perf->daily_rank == 1) 
                                        <i class="fas fa-trophy text-warning"></i> 
                                    @elseif($perf->daily_rank <= 3)
                                        <i class="fas fa-medal text-info"></i>
                                    @endif
                                </span>
                            @else
                                <span class="badge bg-secondary fs-6">{{ __('N/A') }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                {{ __('No agents found') }}
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>