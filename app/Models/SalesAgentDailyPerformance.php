<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class SalesAgentDailyPerformance extends Model
{
    use SoftDeletes;

    protected $table = 'salesagent_daily_performance';

    protected $fillable = [
        'agent_id',
        'performance_date',
        'total_calls',
        'leads_handled',
        'qualified_leads',
        'conversion_rate',
        'avg_call_duration_seconds',
        'quality_score',
        'successful_calls',
        'missed_calls',
        'total_contacts',
        'converted_leads',
        'revenue_generated',
        'commission_earned',
        'customer_satisfaction_score',
        'daily_notes',
        'daily_rank',
        'calls_reviewed',
    ];

    protected $casts = [
        'performance_date' => 'date',
        'total_calls' => 'integer',
        'leads_handled' => 'integer',
        'qualified_leads' => 'integer',
        'conversion_rate' => 'decimal:2',
        'avg_call_duration_seconds' => 'integer',
        'quality_score' => 'integer',
        'successful_calls' => 'integer',
        'missed_calls' => 'integer',
        'total_contacts' => 'integer',
        'converted_leads' => 'integer',
        'revenue_generated' => 'decimal:2',
        'commission_earned' => 'decimal:2',
        'customer_satisfaction_score' => 'integer',
        'daily_rank' => 'integer',
        'calls_reviewed' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }
    ///////////////////////////////////////////////////////////////////

    /**
     * الحصول على تفاصيل المكالمات ليوم معين
     */
    public function getCallDetailsAttribute()
    {
        return CallRecord::where('agent_id', $this->agent_id)
            ->whereDate('ended_at', $this->performance_date)
            ->where('status', 'completed')
            ->with(['lead', 'script'])
            ->get();
    }

    /**
     * الحصول على مراجعات اليوم
     */
    public function getReviewsAttribute()
    {
        return CallReview::whereHas('callRecord', function($query) {
            $query->where('agent_id', $this->agent_id)
                  ->whereDate('ended_at', $this->performance_date);
        })->with(['callRecord.lead', 'qualityMetrics'])
        ->get();
    }

    /**
     * حساب الهدف اليومي
     */
    public function getDailyTargetProgressAttribute()
    {
        $targets = [
            'total_calls' => 20,
            'successful_calls' => 5,
            'conversion_rate' => 25,
            'quality_score' => 80,
        ];

        $progress = [];
        foreach ($targets as $metric => $target) {
            $actual = $this->$metric ?? 0;
            $percentage = $target > 0 ? round(($actual / $target) * 100, 2) : 0;
            
            $progress[$metric] = [
                'target' => $target,
                'actual' => $actual,
                'percentage' => $percentage,
                'status' => $percentage >= 100 ? 'achieved' : ($percentage >= 80 ? 'good' : 'needs_improvement'),
            ];
        }

        return $progress;
    }

    /**
     * التوصيات بناءً على الأداء
     */
    public function getRecommendationsAttribute()
    {
        $recommendations = [];

        if ($this->conversion_rate < 20) {
            $recommendations[] = 'تحسين معدل التحويل من خلال التركيز على الليادات المؤهلة';
        }

        if ($this->quality_score < 70) {
            $recommendations[] = 'مراجعة مكالماتك مع المدير للتحسين';
        }

        if ($this->avg_call_duration_seconds < 120) {
            $recommendations[] = 'زيادة وقت المكالمة لتحسين جودة التواصل';
        }

        if ($this->successful_calls < 3) {
            $recommendations[] = 'زيادة عدد المكالمات الناجحة';
        }

        return $recommendations;
    }

    /**
     * تحديث جميع البيانات دفعة واحدة
     */
    public static function bulkUpdateForAgent($agentId, $date)
    {
        $performances = self::where('agent_id', $agentId)
            ->where('performance_date', $date)
            ->first();

        if (!$performances) {
            return;
        }

        // إعادة حساب جميع البيانات
        $calls = CallRecord::where('agent_id', $agentId)
            ->whereDate('ended_at', $date)
            ->where('status', 'completed')
            ->get();

        $totalCalls = $calls->count();
        $successfulCalls = $calls->whereIn('outcome', ['confirmed', 'interested', 'vip'])->count();
        $missedCalls = $calls->where('outcome', 'no_answer')->count();
        $uniqueLeads = $calls->unique('lead_id')->count();
        $qualifiedLeads = $calls->whereIn('outcome', ['confirmed', 'interested', 'vip'])->unique('lead_id')->count();

        $avgDuration = $calls->avg('duration_seconds') ?? 0;

        // حساب معدل التحويل
        $conversionRate = $uniqueLeads > 0 ? round(($qualifiedLeads / $uniqueLeads) * 100, 2) : 0;

        // حساب درجة الجودة
        $reviews = CallReview::whereHas('callRecord', function($query) use ($agentId, $date) {
            $query->where('agent_id', $agentId)->whereDate('ended_at', $date);
        })->get();

        $qualityScore = 0;
        $callsReviewed = 0;

        if ($reviews->count() > 0) {
            $avgQuality = $reviews->avg('quality_score');
            $qualityScore = round(($avgQuality / 5) * 100);
            $callsReviewed = $reviews->count();
        }

        $performances->update([
            'total_calls' => $totalCalls,
            'successful_calls' => $successfulCalls,
            'missed_calls' => $missedCalls,
            'leads_handled' => $uniqueLeads,
            'qualified_leads' => $qualifiedLeads,
            'conversion_rate' => $conversionRate,
            'avg_call_duration_seconds' => round($avgDuration),
            'quality_score' => $qualityScore,
            'calls_reviewed' => $callsReviewed,
        ]);

        // تحديث الترتيب
        $performances->updateDailyRank($date);
    }

    ///////////////////////////////////////////////////////////////////

    // العلاقات
    public function agent()
    {
        return $this->belongsTo(Admin::class, 'agent_id', 'uuid');
    }

    // Scopes
    public function scopeForAgent($query, $agentId)
    {
        return $query->where('agent_id', $agentId);
    }

    public function scopeForDate($query, $date)
    {
        return $query->where('performance_date', $date);
    }

    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('performance_date', [$startDate, $endDate]);
    }

    public function scopeToday($query)
    {
        return $query->where('performance_date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('performance_date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereBetween('performance_date', [now()->startOfMonth(), now()->endOfMonth()]);
    }

    public function scopeTopPerformers($query)
    {
        return $query->orderBy('conversion_rate', 'desc')
                    ->orderBy('quality_score', 'desc');
    }

    // Accessors
    public function getAvgCallDurationMinutesAttribute()
    {
        return round($this->avg_call_duration_seconds / 60, 2);
    }

    public function getAvgCallDurationFormattedAttribute()
    {
        $minutes = floor($this->avg_call_duration_seconds / 60);
        $seconds = $this->avg_call_duration_seconds % 60;

        return sprintf('%02d:%02d', $minutes, $seconds);
    }

    public function getCallSuccessRateAttribute()
    {
        if ($this->total_calls == 0) {
            return 0;
        }

        return round(($this->successful_calls / $this->total_calls) * 100, 2);
    }

    public function getQualificationRateAttribute()
    {
        if ($this->leads_handled == 0) {
            return 0;
        }

        return round(($this->qualified_leads / $this->leads_handled) * 100, 2);
    }

    public function getQualityBadgeAttribute()
    {
        if ($this->quality_score >= 90) {
            return '<span class="badge bg-success">ممتاز</span>';
        } elseif ($this->quality_score >= 75) {
            return '<span class="badge bg-primary">جيد جداً</span>';
        } elseif ($this->quality_score >= 60) {
            return '<span class="badge bg-warning">جيد</span>';
        } else {
            return '<span class="badge bg-danger">يحتاج تحسين</span>';
        }
    }

    public function getPerformanceLevelAttribute()
    {
        $score = $this->calculateCompositeScore();

        if ($score >= 85) {
            return 'excellent';
        } elseif ($score >= 70) {
            return 'good';
        } elseif ($score >= 50) {
            return 'average';
        } else {
            return 'needs_improvement';
        }
    }

    public function getPerformanceLevelLabelAttribute()
    {
        return [
            'excellent' => __('ممتاز 🌟'),
            'good' => __('جيد 👍'),
            'average' => __('متوسط ⚠️'),
            'needs_improvement' => __('يحتاج تحسين 🔧'),
        ][$this->performance_level];
    }

    public function getPerformanceBadgeAttribute()
    {
        $badges = [
            'excellent' => '<span class="badge bg-success">ممتاز 🌟</span>',
            'good' => '<span class="badge bg-primary">جيد 👍</span>',
            'average' => '<span class="badge bg-warning">متوسط ⚠️</span>',
            'needs_improvement' => '<span class="badge bg-danger">يحتاج تحسين 🔧</span>',
        ];

        return $badges[$this->performance_level];
    }

    // Methods
    public function calculateCompositeScore()
    {
        $score = 0;

        // 30% لمعدل التحويل
        $score += ($this->conversion_rate / 100) * 30;

        // 25% لجودة المكالمات
        $score += ($this->quality_score / 100) * 25;

        // 20% لمعدل نجاح المكالمات
        $score += ($this->call_success_rate / 100) * 20;

        // 15% لمعدل التأهيل
        $score += ($this->qualification_rate / 100) * 15;

        // 10% لرضا العملاء
        if ($this->customer_satisfaction_score) {
            $score += ($this->customer_satisfaction_score / 100) * 10;
        }

        return round($score, 2);
    }

    public function incrementTotalCalls($count = 1)
    {
        $this->increment('total_calls', $count);
        $this->refresh();
    }

    public function incrementSuccessfulCalls($count = 1)
    {
        $this->increment('successful_calls', $count);
        $this->refresh();
    }

    public function incrementMissedCalls($count = 1)
    {
        $this->increment('missed_calls', $count);
        $this->refresh();
    }

    public function incrementLeadsHandled($count = 1)
    {
        $this->increment('leads_handled', $count);
        $this->refresh();
    }

    public function incrementQualifiedLeads($count = 1)
    {
        $this->increment('qualified_leads', $count);
        
        // تحديث معدل التحويل تلقائياً
        $this->updateConversionRate();
    }

    public function incrementConvertedLeads($count = 1, $revenue = 0)
    {
        $this->increment('converted_leads', $count);
        $this->increment('revenue_generated', $revenue);
        
        // تحديث معدل التحويل تلقائياً
        $this->updateConversionRate();
    }

    public function updateConversionRate()
    {
        if ($this->leads_handled > 0) {
            $rate = ($this->converted_leads / $this->leads_handled) * 100;
            $this->update(['conversion_rate' => round($rate, 2)]);
        }
    }

    public function updateAvgCallDuration($newDuration)
    {
        if ($this->total_calls > 0) {
            $totalDuration = ($this->avg_call_duration_seconds * ($this->total_calls - 1)) + $newDuration;
            $avgDuration = round($totalDuration / $this->total_calls);
            
            $this->update(['avg_call_duration_seconds' => $avgDuration]);
        }
    }

    // إحصائيات إضافية
    public function getStats()
    {
        return [
            'total_calls' => $this->total_calls,
            'leads_handled' => $this->leads_handled,
            'qualified_leads' => $this->qualified_leads,
            'converted_leads' => $this->converted_leads,
            'conversion_rate' => $this->conversion_rate,
            'avg_call_duration' => $this->avg_call_duration_formatted,
            'quality_score' => $this->quality_score,
            'call_success_rate' => $this->call_success_rate,
            'qualification_rate' => $this->qualification_rate,
            'revenue_generated' => $this->revenue_generated,
            'commission_earned' => $this->commission_earned,
            'composite_score' => $this->calculateCompositeScore(),
            'performance_level' => $this->performance_level_label,
        ];
    }
}