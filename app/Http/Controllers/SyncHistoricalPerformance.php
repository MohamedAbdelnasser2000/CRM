<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CallRecord;
use App\Models\SalesAgentDailyPerformance;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SyncHistoricalPerformance extends Command
{
    protected $signature = 'performance:sync {--start-date=} {--end-date=}';
    protected $description = 'Sync historical call data to performance table';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $startDate = $this->option('start-date') ?? now()->subMonths(3)->format('Y-m-d');
        $endDate = $this->option('end-date') ?? now()->format('Y-m-d');

        $this->info("Syncing performance data from {$startDate} to {$endDate}");

        $calls = CallRecord::whereBetween('ended_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->get();

        $this->info("Found {$calls->count()} completed calls");

        $progressBar = $this->output->createProgressBar($calls->count());
        $progressBar->start();

        $processed = 0;
        $errors = 0;

        foreach ($calls as $call) {
            try {
                $agentId = $call->agent_id;
                $performanceDate = $call->ended_at->format('Y-m-d');

                $performance = SalesAgentDailyPerformance::firstOrCreate(
                    [
                        'agent_id' => $agentId,
                        'performance_date' => $performanceDate,
                    ],
                    array_fill_keys([
                        'total_calls', 'leads_handled', 'qualified_leads',
                        'successful_calls', 'missed_calls', 'converted_leads',
                        'avg_call_duration_seconds', 'quality_score', 'calls_reviewed',
                    ], 0)
                );

                $performance->increment('total_calls');

                if (in_array($call->outcome, ['confirmed', 'interested', 'vip'])) {
                    $performance->increment('successful_calls');
                }

                if ($call->outcome === 'no_answer') {
                    $performance->increment('missed_calls');
                }

                $processed++;
            } catch (\Exception $e) {
                $errors++;
                \Log::error('Error syncing call:', [
                    'call_id' => $call->id,
                    'error' => $e->getMessage()
                ]);
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine();

        $this->info("Processed: {$processed}");
        $this->info("Errors: {$errors}");

        // تحديث معدلات التحويل والجودة
        $this->info("Updating conversion rates and quality scores...");
        $this->updateAllMetrics($startDate, $endDate);

        $this->info("Sync completed successfully!");
    }

    private function updateAllMetrics($startDate, $endDate)
    {
        $performances = SalesAgentDailyPerformance::whereBetween('performance_date', [$startDate, $endDate])
            ->get();

        foreach ($performances as $performance) {
            // تحديث عدد الليادات الفريدة
            $uniqueLeads = CallRecord::where('agent_id', $performance->agent_id)
                ->whereDate('ended_at', $performance->performance_date)
                ->where('status', 'completed')
                ->distinct('lead_id')
                ->count('lead_id');

            $qualifiedLeads = CallRecord::where('agent_id', $performance->agent_id)
                ->whereDate('ended_at', $performance->performance_date)
                ->where('status', 'completed')
                ->whereIn('outcome', ['confirmed', 'interested', 'vip'])
                ->distinct('lead_id')
                ->count('lead_id');

            $performance->update([
                'leads_handled' => $uniqueLeads,
                'qualified_leads' => $qualifiedLeads,
            ]);

            // تحديث معدل التحويل
            $performance->updateConversionRate();

            // تحديث درجة الجودة
            $reviews = \App\Models\CallReview::whereHas('callRecord', function($query) use ($performance) {
                $query->where('agent_id', $performance->agent_id)
                      ->whereDate('ended_at', $performance->performance_date);
            })->get();

            if ($reviews->count() > 0) {
                $avgQuality = $reviews->avg('quality_score');
                $qualityScore = round(($avgQuality / 5) * 100);
                $performance->update([
                    'quality_score' => $qualityScore,
                    'calls_reviewed' => $reviews->count(),
                ]);
            }

            // تحديث متوسط مدة المكالمة
            $avgDuration = CallRecord::where('agent_id', $performance->agent_id)
                ->whereDate('ended_at', $performance->performance_date)
                ->where('status', 'completed')
                ->avg('duration_seconds');

            if ($avgDuration) {
                $performance->update(['avg_call_duration_seconds' => round($avgDuration)]);
            }
        }

        // تحديث الترتيب
        $dates = SalesAgentDailyPerformance::whereBetween('performance_date', [$startDate, $endDate])
            ->distinct()
            ->pluck('performance_date');

        foreach ($dates as $date) {
            $performances = SalesAgentDailyPerformance::where('performance_date', $date)
                ->orderBy('conversion_rate', 'desc')
                ->orderBy('quality_score', 'desc')
                ->get();

            $rank = 1;
            foreach ($performances as $performance) {
                $performance->update(['daily_rank' => $rank]);
                $rank++;
            }
        }
    }
}