<?php

namespace App\Observers;

use App\Models\CallReview;
use App\Models\SalesAgentDailyPerformance;
use App\Jobs\UpdateDailyPerformanceRank; // ← أضف هذا السطر
class CallReviewObserver
{
    /**
     * Handle the CallReview "created" event.
     */
    public function created(CallReview $review)
    {
        $this->updateAgentQualityScore($review);
    }

    /**
     * Handle the CallReview "updated" event.
     */
    public function updated(CallReview $review)
    {
        if ($review->wasChanged(['quality_score', 'is_resolved'])) {
            $this->updateAgentQualityScore($review);
        }
    }

    /**
     * تحديث درجة الجودة للوكيل
     */ 
    private function updateAgentQualityScore(CallReview $review)
    {
        try {
            $callRecord = $review->callRecord;
            
            // التحقق من وجود سجل المكالمة
            if (!$callRecord) {
                \Log::warning('Call record not found for review', ['review_id' => $review->id]);
                return;
            }
            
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
                    'conversion_rate' => 0,
                    'avg_call_duration_seconds' => 0,
                    'quality_score' => 0,
                    'successful_calls' => 0,
                    'missed_calls' => 0,
                    'total_contacts' => 0,
                    'converted_leads' => 0,
                    'revenue_generated' => 0,
                    'commission_earned' => 0,
                    'customer_satisfaction_score' => null,
                    'daily_notes' => null,
                    'daily_rank' => null,
                    'calls_reviewed' => 0,
                ]
            );
            
            // ✅ جلب جميع المراجعات ليوم الأداء مع تصفية القيم الفارغة والغير صالحة
            $reviews = CallReview::whereHas('callRecord', function($query) use ($agentId, $performanceDate) {
                $query->where('agent_id', $agentId)
                    ->whereDate('ended_at', $performanceDate)
                    ->where('status', 'completed');
            })
            ->whereNotNull('quality_score')
            ->where('quality_score', '>', 0)
            ->where('quality_score', '<=', 5)
            ->get();
            
            // ✅ إذا وجدت مراجعات صالحة
            if ($reviews->count() > 0) {
                // ✅ حساب المتوسط الآمن مع التحقق من النطاق
                $validScores = $reviews->pluck('quality_score')
                    ->filter(fn($score) => $score > 0 && $score <= 5);
                
                if ($validScores->count() > 0) {
                    $avgQuality = $validScores->avg();
                    $qualityScore = round(($avgQuality / 5) * 100, 2); // تحويل من 5 إلى 100
                    
                    // تحديث درجة الجودة وعدد المراجعات
                    $performance->update([
                        'quality_score' => $qualityScore,
                        'calls_reviewed' => $reviews->count(),
                    ]);
                    
                    \Log::info('Quality score updated successfully', [
                        'agent_id' => $agentId,
                        'date' => $performanceDate,
                        'avg_quality' => $avgQuality,
                        'quality_score_percentage' => $qualityScore,
                        'reviews_count' => $reviews->count(),
                    ]);
                    
                    // ✅ تحديث الترتيب مرة واحدة فقط باستخدام Queue Job
                    dispatch(new UpdateDailyPerformanceRank($performanceDate));
                } else {
                    // إذا لم توجد درجات صالحة بعد التصفية
                    $performance->update([
                        'quality_score' => 0,
                        'calls_reviewed' => 0,
                    ]);
                    
                    \Log::warning('No valid quality scores found after filtering', [
                        'agent_id' => $agentId,
                        'date' => $performanceDate,
                        'total_reviews' => $reviews->count(),
                    ]);
                }
            } else {
                // ✅ إعادة تعيين الدرجة إلى 0 إذا لم توجد مراجعات صالحة
                $performance->update([
                    'quality_score' => 0,
                    'calls_reviewed' => 0,
                ]);
                
                \Log::info('Quality score reset to 0 (no valid reviews)', [
                    'agent_id' => $agentId,
                    'date' => $performanceDate,
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Error updating quality score from review:', [
                'review_id' => $review->id ?? 'unknown',
                'agent_id' => $review->callRecord->agent_id ?? 'unknown',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        }
    }

    /**
     * تحديث الترتيب اليومي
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

    // في نهاية CallReviewObserver
    public function deleted(CallReview $review)
    {
        if ($review->isForceDeleting()) return;
        $this->updateAgentQualityScore($review);
    }
}