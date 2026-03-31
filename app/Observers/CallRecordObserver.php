<?php

namespace App\Observers;

use App\Models\CallRecord;
use App\Models\SalesAgentDailyPerformance;
use Illuminate\Support\Facades\DB;
use App\Jobs\UpdateDailyPerformanceRank; // ← أضف هذا السطر

class CallRecordObserver
{
    /**
     * Handle the CallRecord "created" event.
     */
    public function created(CallRecord $callRecord)
    {
        if ($callRecord->status === 'completed') {
            $this->updateAgentPerformance($callRecord);
        }
    }

    /**
     * Handle the CallRecord "updated" event.
     */
    public function updated(CallRecord $callRecord)
    {
        if ($callRecord->wasChanged('status') && $callRecord->status === 'completed') {
            $this->updateAgentPerformance($callRecord);
        }
    }

    /**
     * تحديث أداء الوكيل عند إتمام مكالمة
     */
    private function updateAgentPerformance(CallRecord $callRecord)
    {
        try {
            $agentId = $callRecord->agent_id;
            $performanceDate = $callRecord->ended_at->format('Y-m-d');

            // الحصول على سجل الأداء أو إنشاء جديد
            $performance = SalesAgentDailyPerformance::firstOrCreate(
                [
                    'agent_id' => $agentId,
                    'performance_date' => $performanceDate,
                ],
                [
                    'total_calls' => 0,
                    'leads_handled' => 0,
                    'qualified_leads' => 0,
                    'successful_calls' => 0,
                    'missed_calls' => 0,
                    'converted_leads' => 0,
                    'avg_call_duration_seconds' => 0,
                    'quality_score' => 0,
                    'calls_reviewed' => 0,
                ]
            );

            // تحديث عدد المكالمات
            $performance->increment('total_calls');

            // تحديث المكالمات الناجحة
            if (in_array($callRecord->outcome, ['confirmed', 'interested', 'vip'])) {
                $performance->increment('successful_calls');
            }

            // تحديث المكالمات المفقودة
            if ($callRecord->outcome === 'no_answer') {
                $performance->increment('missed_calls');
            }

            // تحديث عدد الليادات المعالجة (فريدة)
            $uniqueLeadsToday = CallRecord::where('agent_id', $agentId)
                ->whereDate('ended_at', $performanceDate)
                ->where('status', 'completed')
                ->distinct('lead_id')
                ->count('lead_id');

            $performance->update(['leads_handled' => $uniqueLeadsToday]);

            // تحديث الليادات المؤهلة
            $qualifiedLeads = CallRecord::where('agent_id', $agentId)
                ->whereDate('ended_at', $performanceDate)
                ->where('status', 'completed')
                ->whereIn('outcome', ['confirmed', 'interested', 'vip'])
                ->distinct('lead_id')
                ->count('lead_id');

            $performance->update(['qualified_leads' => $qualifiedLeads]);

            // تحديث متوسط مدة المكالمة
            $this->updateAverageCallDuration($performance, $callRecord);

            // تحديث معدل التحويل
            $this->updateConversionRate($performance);

            // تحديث درجة الجودة إذا وجدت مراجعات
            $this->updateQualityScore($performance);

            // تحديث الترتيب اليومي
            $this->updateDailyRank($performanceDate);

        } catch (\Exception $e) {
            \Log::error('Error updating agent performance:', [
                'call_record_id' => $callRecord->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * تحديث متوسط مدة المكالمة
     */
    private function updateAverageCallDuration($performance, $callRecord)
    {
        $totalCalls = $performance->total_calls;
        $currentAvg = $performance->avg_call_duration_seconds;
        $newDuration = $callRecord->duration_seconds ?? 0;

        if ($totalCalls == 1) {
            $newAvg = $newDuration;
        } else {
            $totalDuration = ($currentAvg * ($totalCalls - 1)) + $newDuration;
            $newAvg = round($totalDuration / $totalCalls);
        }

        $performance->update(['avg_call_duration_seconds' => $newAvg]);
    }

    /**
     * تحديث معدل التحويل
     */
    private function updateConversionRate($performance)
    {
        if ($performance->leads_handled > 0) {
            $rate = ($performance->qualified_leads / $performance->leads_handled) * 100;
            $performance->update(['conversion_rate' => round($rate, 2)]);
        }
    }

    /**
     * تحديث درجة الجودة
     */
    private function updateQualityScore($performance)
    {
        $agentId = $performance->agent_id;
        $performanceDate = $performance->performance_date;

        // حساب متوسط درجات الجودة من المراجعات
        $reviews = \App\Models\CallReview::whereHas('callRecord', function($query) use ($agentId, $performanceDate) {
            $query->where('agent_id', $agentId)
                  ->whereDate('ended_at', $performanceDate);
        })->get();

        if ($reviews->count() > 0) {
            $avgQuality = $reviews->avg('quality_score');
            $qualityScore = round(($avgQuality / 5) * 100);

            $performance->update([
                'quality_score' => $qualityScore,
                'calls_reviewed' => $reviews->count(),
            ]);
        }
    }

    /**
     * تحديث الترتيب اليومي لجميع الوكلاء
     */
    private function updateDailyRank($performanceDate)
    {
        $performances = SalesAgentDailyPerformance::where('performance_date', $performanceDate)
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