<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0 fw-bold">
        <i class="fas fa-list me-2"></i> {{ __('Weekly Agent Performance') }}
        <small class="ms-2">({{ $startDate->format('M d') }} - {{ $endDate->format('M d, Y') }})</small>
    </h5>
    <span class="badge bg-light text-dark fw-bold">
        <i class="fas fa-users me-1"></i> {{ count($weeklyPerformance) }} {{ __('Agents') }}
    </span>
</div>
<div class="card-body">
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>{{ __('Agent') }}</th>
                    <th class="text-center">{{ __('Calls') }}</th>
                    <th class="text-center">{{ __('L-H') }}</th>
                    <th class="text-center">{{ __('Conv.') }}</th>
                    <th class="text-center">{{ __('Rev.') }}</th>
                    <th class="text-center">{{ __('Comm.') }}</th>
                    <th class="text-center">{{ __('C-R') }}</th>
                    <th class="text-center">{{ __('Q-S') }}</th>
                    <th class="text-center">{{ __('Active Days') }}</th>
                    <th class="text-center">{{ __('Rank') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($weeklyPerformance as $perf)
                <tr class="{{ $perf->total_calls == 0 ? 'table-light' : '' }}">
                    <td>
                        <div class="d-flex align-items-center">
                            @if($perf->agent->avatar ?? false)
                                <img src="{{ asset($perf->agent->avatar) }}" width="40" height="40" class="rounded-circle me-2 border">
                            @else
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                    <span class="fw-bold">{{ substr($perf->agent->name ?? 'A', 0, 1) }}</span>
                                </div>
                            @endif
                            <div>
                                <strong>{{ $perf->agent->name ?? 'Unknown' }}</strong>
                                @if($perf->total_calls == 0)
                                    <br><span class="badge bg-light text-dark mt-1"><i class="fas fa-ban me-1"></i>{{ __('No Activity') }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-{{ $perf->total_calls > 0 ? 'primary' : 'secondary' }} px-3 py-2 fw-bold">
                            {{ $perf->total_calls }}
                        </span>
                    </td>
                    <td class="text-center">{{ $perf->leads_handled }}</td>
                    <td class="text-center">
                        <span class="badge bg-{{ $perf->converted_leads > 0 ? 'success' : 'secondary' }} px-3 py-2">
                            {{ $perf->converted_leads }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="text-{{ $perf->revenue_generated > 0 ? 'success' : 'muted' }} fw-bold">
                            {{ number_format($perf->revenue_generated, 2) }} EGP
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="text-{{ $perf->commission_earned > 0 ? 'warning' : 'muted' }} fw-bold">
                            {{ number_format($perf->commission_earned, 2) }} EGP
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-{{ $perf->conversion_rate >= 30 ? 'success' : ($perf->conversion_rate >= 15 ? 'warning' : 'danger') }} px-3 py-2 fw-bold">
                            {{ number_format($perf->conversion_rate, 1) }}%
                        </span>
                    </td>
                    <td class="text-center">
                        @if($perf->total_calls > 0 && ($perf->quality_score ?? 0) > 0)
                            <div class="progress" style="height: 20px; border-radius: 10px; overflow: hidden;">
                                <div class="progress-bar bg-{{ $perf->quality_score >= 90 ? 'success' : ($perf->quality_score >= 70 ? 'warning' : 'danger') }}"
                                    role="progressbar" style="width: {{ $perf->quality_score }}%"
                                    aria-valuenow="{{ $perf->quality_score }}" aria-valuemin="0" aria-valuemax="100">
                                    {{ $perf->quality_score }}%
                                </div>
                            </div>
                        @else
                            <span class="text-muted fst-italic">{{ __('No Reviews') }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark px-3 py-2">
                            {{ $perf->active_days ?? 0 }}/{{ 7 }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($perf->weekly_rank)
                            <span class="badge bg-{{ $perf->weekly_rank == 1 ? 'warning' : 'secondary' }} text-dark px-3 py-2 fw-bold fs-6">
                                #{{ $perf->weekly_rank }}
                                @if($perf->weekly_rank == 1)
                                    <i class="fas fa-trophy text-warning ms-1"></i>
                                @elseif($perf->weekly_rank <= 3)
                                    <i class="fas fa-medal text-info ms-1"></i>
                                @endif
                            </span>
                        @else
                            <span class="badge bg-light text-dark px-3 py-2 fw-bold fs-6">{{ __('N/A') }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-5">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle fa-2x mb-2"></i>
                            <h5 class="mb-1">{{ __('No Weekly Performance Data Available') }}</h5>
                            <p class="mb-0">{{ __('No agents found for the selected week') }}</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Performance Legend -->
    <div class="mt-4 p-3 bg-light rounded">
        <h6 class="fw-bold mb-3"><i class="fas fa-info-circle me-1"></i> {{ __('Performance Legend') }}</h6>
        <div class="d-flex flex-wrap gap-3">
            <div><span class="badge bg-success me-2"></span> {{ __('Excellent (≥30% CR / ≥90% QS)') }}</div>
            <div><span class="badge bg-warning me-2"></span> {{ __('Good (15-29% CR / 70-89% QS)') }}</div>
            <div><span class="badge bg-danger me-2"></span> {{ __('Needs Improvement (<15% CR / <70% QS)') }}</div>
            <div><span class="badge bg-light text-dark me-2"></span> {{ __('No Activity') }}</div>
        </div>
    </div>
</div>