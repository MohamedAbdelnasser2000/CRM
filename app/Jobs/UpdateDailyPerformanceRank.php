<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\SalesAgentDailyPerformance;
use Carbon\Carbon;

class UpdateDailyPerformanceRank implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $performanceDate;

    public function __construct($performanceDate = null)
    {
        $this->performanceDate = $performanceDate ?? now()->format('Y-m-d');
    }

    public function handle(): void
    {
        $performances = SalesAgentDailyPerformance::where('performance_date', $this->performanceDate)
            ->orderBy('conversion_rate', 'desc')
            ->orderBy('quality_score', 'desc')
            ->orderBy('successful_calls', 'desc')
            ->get();

        $rank = 1;
        foreach ($performances as $performance) {
            $performance->update(['daily_rank' => $rank]);
            $rank++;
        }
    }
}