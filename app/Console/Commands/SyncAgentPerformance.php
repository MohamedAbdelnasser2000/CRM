<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SalesAgentDailyPerformance;
use App\Models\CallReview;
use App\Models\CallRecord;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SyncAgentPerformance extends Command
{
    protected $signature = 'performance:sync 
                            {--start-date= : تاريخ البدء بصيغة Y-m-d} 
                            {--end-date= : تاريخ النهاية بصيغة Y-m-d} 
                            {--agent= : معرف الوكيل المحدد (اختياري)}';

    protected $description = 'إعادة مزامنة وحساب أداء الوكلاء بناءً على مراجعات المكالمات';

    public function handle()
    {
        $startDate = $this->option('start-date') ?? Carbon::now()->subMonth()->format('Y-m-d');
        $endDate = $this->option('end-date') ?? Carbon::now()->format('Y-m-d');
        $agentId = $this->option('agent');

        $this->info("جارٍ مزامنة الأداء من {$startDate} إلى {$endDate}" . ($agentId ? " للوكيل #{$agentId}" : ''));

        // الحصول على جميع التواريخ الفريدة في النطاق
        $dates = CallRecord::when($agentId, fn($q) => $q->where('agent_id', $agentId))
            ->whereBetween('ended_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->select(DB::raw('DATE(ended_at) as call_date'))
            ->distinct()
            ->pluck('call_date')
            ->toArray();

        if (empty($dates)) {
            $this->warn('لم يتم العثور على مكالمات في النطاق المحدد.');
            return Command::FAILURE;
        }

        $bar = $this->output->createProgressBar(count($dates));
        $bar->start();

        foreach ($dates as $date) {
            $this->syncDate($date, $agentId);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("✓ تمت مزامنة الأداء بنجاح لـ " . count($dates) . " يوم.");

        return Command::SUCCESS;
    }

    private function syncDate(string $date, ?string $agentId = null)
    {
        // الحصول على جميع الوكلاء النشطين في هذا اليوم
        $agents = CallRecord::when($agentId, fn($q) => $q->where('agent_id', $agentId))
            ->whereDate('ended_at', $date)
            ->where('status', 'completed')
            ->distinct('agent_id')
            ->pluck('agent_id')
            ->toArray();

        foreach ($agents as $agent) {
            $this->calculateAgentDailyPerformance($agent, $date);
        }
    }

    private function calculateAgentDailyPerformance(string $agentId, string $date)
    {
        // جلب جميع المراجعات الصالحة ليوم محدد
        $reviews = CallReview::whereHas('callRecord', function($query) use ($agentId, $date) {
            $query->where('agent_id', $agentId)
                  ->whereDate('ended_at', $date)
                  ->where('status', 'completed');
        })
        ->whereNotNull('quality_score')
        ->whereBetween('quality_score', [1, 5])
        ->get();

        $qualityScore = 0;
        $callsReviewed = 0;

        if ($reviews->count() > 0) {
            $validScores = $reviews->pluck('quality_score')
                ->filter(fn($s) => $s >= 1 && $s <= 5);
            
            if ($validScores->count() > 0) {
                $avgQuality = $validScores->avg();
                $qualityScore = round(($avgQuality / 5) * 100, 2);
                $callsReviewed = $reviews->count();
            }
        }

        // تحديث أو إنشاء سجل الأداء
        SalesAgentDailyPerformance::updateOrCreate(
            [
                'agent_id' => $agentId,
                'performance_date' => $date,
            ],
            [
                'quality_score' => $qualityScore,
                'calls_reviewed' => $callsReviewed,
            ]
        );
    }
}