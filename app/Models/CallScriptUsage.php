<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CallScriptUsage extends Model
{
    protected $table = 'call_script_usages';

    protected $fillable = [
        'call_script_id',
        'course_instance_id',
        'used_by',
        'lead_id',
        'blocks_used_count',
        'blocks_used_ids',
        'script_followed',
        'script_effectiveness',
        'script_feedback',
        'used_at',
        'duration_seconds',
        'outcome',
        'quality_score',
        'notes',
    ];

    protected $casts = [
        'blocks_used_ids' => 'array',
        'script_followed' => 'boolean',
        'script_effectiveness' => 'integer',
        'quality_score' => 'decimal:1',
        'duration_seconds' => 'integer',
        'used_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    // العلاقات
    public function script()
    {
        return $this->belongsTo(CallScript::class, 'call_script_id');
    }

    public function courseInstance()
    {
        return $this->belongsTo(CourseInstance::class, 'course_instance_id');
    }

    public function usedBy()
    {
        return $this->belongsTo(Admin::class, 'used_by', 'uuid');
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id');
    }

    // Scopes
    public function scopeByAgent($query, $agentId)
    {
        return $query->where('used_by', $agentId);
    }

    public function scopeByScript($query, $scriptId)
    {
        return $query->where('call_script_id', $scriptId);
    }

    public function scopeByLead($query, $leadId)
    {
        return $query->where('lead_id', $leadId);
    }

    public function scopeByDate($query, $date)
    {
        return $query->whereDate('used_at', $date);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('used_at', [$startDate, $endDate]);
    }

    public function scopeWithHighEffectiveness($query, $minScore = 4)
    {
        return $query->where('script_effectiveness', '>=', $minScore);
    }

    public function scopeWithLowEffectiveness($query, $maxScore = 2)
    {
        return $query->where('script_effectiveness', '<=', $maxScore);
    }

    // Accessors
    public function getScriptEffectivenessStarsAttribute()
    {
        if (!$this->script_effectiveness) {
            return '';
        }

        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= $i <= $this->script_effectiveness 
                ? '<i class="fas fa-star text-warning"></i>' 
                : '<i class="far fa-star text-muted"></i>';
        }

        return $stars;
    }

    public function getEffectivenessBadgeAttribute()
    {
        if (!$this->script_effectiveness) {
            return '<span class="badge bg-secondary">غير مقيّم</span>';
        }

        $score = $this->script_effectiveness;

        if ($score >= 4) {
            return '<span class="badge bg-success">فعّال جداً</span>';
        } elseif ($score >= 3) {
            return '<span class="badge bg-primary">فعّال</span>';
        } elseif ($score >= 2) {
            return '<span class="badge bg-warning">متوسط</span>';
        } else {
            return '<span class="badge bg-danger">غير فعّال</span>';
        }
    }

    public function getQualityScorePercentageAttribute()
    {
        if (!$this->quality_score) {
            return 0;
        }

        return round(($this->quality_score / 5) * 100, 2);
    }

    public function getQualityBadgeAttribute()
    {
        if (!$this->quality_score) {
            return '<span class="badge bg-secondary">غير مقيّم</span>';
        }

        $percentage = $this->quality_score_percentage;

        if ($percentage >= 80) {
            return '<span class="badge bg-success">ممتاز</span>';
        } elseif ($percentage >= 60) {
            return '<span class="badge bg-primary">جيد</span>';
        } elseif ($percentage >= 40) {
            return '<span class="badge bg-warning">متوسط</span>';
        } else {
            return '<span class="badge bg-danger">ضعيف</span>';
        }
    }

    public function getDurationFormattedAttribute()
    {
        if (!$this->duration_seconds) {
            return '00:00';
        }

        $minutes = floor($this->duration_seconds / 60);
        $seconds = $this->duration_seconds % 60;

        return sprintf('%02d:%02d', $minutes, $seconds);
    }

    // Methods
    public function wasScriptFollowed()
    {
        return $this->script_followed === true;
    }

    public function getBlocksUsedCount()
    {
        if ($this->blocks_used_ids) {
            return count($this->blocks_used_ids);
        }

        return $this->blocks_used_count;
    }

    public function addBlockUsed($blockId)
    {
        $blocks = $this->blocks_used_ids ?? [];
        
        if (!in_array($blockId, $blocks)) {
            $blocks[] = $blockId;
            $this->update([
                'blocks_used_ids' => $blocks,
                'blocks_used_count' => count($blocks),
            ]);
        }
    }

    public function removeBlockUsed($blockId)
    {
        $blocks = $this->blocks_used_ids ?? [];
        $blocks = array_filter($blocks, function($id) use ($blockId) {
            return $id != $blockId;
        });

        $this->update([
            'blocks_used_ids' => array_values($blocks),
            'blocks_used_count' => count($blocks),
        ]);
    }

    // ========================================
    // STATISTICS METHODS - إحصائيات أداء السكريبت
    // ========================================

    /**
     * الحصول على إحصائيات شاملة لسكريبت محدد
     */
    public static function getStatsForScript($scriptId)
    {
        $query = self::where('call_script_id', $scriptId);

        $totalUsages = $query->count();
        
        // متوسط المدة
        $avgDuration = $query->whereNotNull('duration_seconds')
            ->avg('duration_seconds') ?? 0;

        // عدد التحويلات (النتائج الإيجابية)
        $conversionCount = $query->where('outcome', 'confirmed')->count();

        // معدل التحويل
        $conversionRate = $totalUsages > 0
            ? round(($conversionCount / $totalUsages) * 100, 2)
            : 0;

        // متوسط فعالية السكريبت
        $avgEffectiveness = $query->whereNotNull('script_effectiveness')
            ->avg('script_effectiveness') ?? 0;

        // متوسط جودة التقييم (من المدير)
        $avgQuality = $query->whereNotNull('quality_score')
            ->avg('quality_score') ?? 0;

        // متوسط عدد الكتل المستخدمة
        $avgBlocksUsed = $query->avg('blocks_used_count') ?? 0;

        // نسبة الامتثال للسكريبت
        $scriptFollowedCount = $query->where('script_followed', true)->count();
        $scriptFollowedRate = $totalUsages > 0
            ? round(($scriptFollowedCount / $totalUsages) * 100, 2)
            : 0;

        // عدد التقييمات
        $withEffectiveness = $query->whereNotNull('script_effectiveness')->count();
        $withQualityScore = $query->whereNotNull('quality_score')->count();

        // معدل إكمال التقييمات
        $effectivenessCompletionRate = $totalUsages > 0
            ? round(($withEffectiveness / $totalUsages) * 100, 2)
            : 0;

        $qualityCompletionRate = $totalUsages > 0
            ? round(($withQualityScore / $totalUsages) * 100, 2)
            : 0;

        // حساب النتائج المختلفة
        $outcomes = [
            'confirmed' => $query->where('outcome', 'confirmed')->count(),
            'interested' => $query->where('outcome', 'interested')->count(),
            'vip' => $query->where('outcome', 'vip')->count(),
            'maybe' => $query->where('outcome', 'maybe')->count(),
            'answer' => $query->where('outcome', 'answer')->count(),
            'no_answer' => $query->where('outcome', 'no_answer')->count(),
            'rejected' => $query->where('outcome', 'rejected')->count(),
        ];

        return [
            'total_usages' => $totalUsages,
            'avg_duration' => round($avgDuration / 60, 2), // بالدقائق
            'avg_duration_seconds' => round($avgDuration, 2),
            'conversion_rate' => $conversionRate,
            'avg_quality' => round($avgQuality, 1),
            'avg_effectiveness' => round($avgEffectiveness, 1),
            'avg_blocks_used' => round($avgBlocksUsed, 1),
            'script_followed_count' => $scriptFollowedCount,
            'script_followed_rate' => $scriptFollowedRate,
            'with_quality_score' => $withQualityScore,
            'with_effectiveness' => $withEffectiveness,
            'quality_completion_rate' => $qualityCompletionRate,
            'effectiveness_completion_rate' => $effectivenessCompletionRate,
            'total_enrolled' => $conversionCount,
            'total_interested' => $outcomes['interested'],
            'total_vip' => $outcomes['vip'],
            'total_maybe' => $outcomes['maybe'],
            'total_answered' => $outcomes['answer'],
            'total_no_answer' => $outcomes['no_answer'],
            'total_rejected' => $outcomes['rejected'],
            'outcomes' => $outcomes,
        ];
    }

    /**
     * الحصول على توزيع الكتل المستخدمة
     */
    public static function getBlocksUsage($scriptId, $limit = 10)
    {
        return \App\Models\CallScriptBlock::selectRaw(
            'call_script_blocks.id, 
             call_script_blocks.title_ar, 
             call_script_blocks.title_en,
             call_script_blocks.block_type,
             COUNT(call_script_usages.id) as usage_count'
        )
        ->leftJoin('call_script_usages', function($join) {
            $join->on('call_script_blocks.call_script_id', '=', 'call_script_usages.call_script_id')
                 ->whereRaw('FIND_IN_SET(call_script_blocks.id, call_script_usages.blocks_used_ids)');
        })
        ->where('call_script_blocks.call_script_id', $scriptId)
        ->groupBy('call_script_blocks.id', 'call_script_blocks.title_ar', 'call_script_blocks.title_en', 'call_script_blocks.block_type')
        ->orderBy('usage_count', 'desc')
        ->limit($limit)
        ->get()
        ->map(function($block) {
            return [
                'id' => $block->id,
                'title_ar' => $block->title_ar,
                'title_en' => $block->title_en,
                'usage_count' => (int) $block->usage_count,
                'block_type' => $block->block_type,
            ];
        });
    }

    /**
     * الحصول على بيانات الاتجاه (آخر 30 يوم)
     */
    public static function getTrendData($scriptId, $days = 30)
    {
        return self::where('call_script_id', $scriptId)
            ->selectRaw('DATE(used_at) as date, COUNT(*) as count')
            ->where('used_at', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function($item) {
                return [
                    'date' => \Carbon\Carbon::parse($item->date)->format('M d'),
                    'count' => $item->count,
                ];
            });
    }

    /**
     * الحصول على أفضل الوكلاء حسب أداء السكريبت
     */
    public static function getTopAgents($scriptId, $limit = 5)
    {
        return \App\Models\Admin::select([
            'admins.uuid',
            'admins.name',
            'admins.position',
            'admins.avatar',
        ])
        ->join('call_script_usages', 'admins.uuid', '=', 'call_script_usages.used_by')
        ->where('call_script_usages.call_script_id', $scriptId)
        ->whereNotNull('call_script_usages.script_effectiveness')
        ->selectRaw('COUNT(call_script_usages.id) as usage_count')
        ->selectRaw('AVG(call_script_usages.script_effectiveness) as avg_effectiveness')
        ->selectRaw('AVG(call_script_usages.blocks_used_count) as avg_blocks_used')
        ->selectRaw('SUM(CASE WHEN call_script_usages.script_followed = 1 THEN 1 ELSE 0 END) * 100.0 / COUNT(*) as compliance_rate')
        ->selectRaw('SUM(CASE WHEN call_script_usages.outcome = "confirmed" THEN 1 ELSE 0 END) as enrolled_count')
        ->selectRaw('SUM(CASE WHEN call_script_usages.outcome = "confirmed" THEN 1 ELSE 0 END) * 100.0 / COUNT(*) as conversion_rate')
        ->groupBy('admins.uuid', 'admins.name', 'admins.position', 'admins.avatar')
        ->havingRaw('COUNT(call_script_usages.id) >= 3')
        ->orderBy('avg_effectiveness', 'desc')
        ->limit($limit)
        ->get()
        ->map(function($agent) {
            $agent->effectiveness_percentage = round(($agent->avg_effectiveness / 5) * 100, 1);
            $agent->performance_level = self::getAgentPerformanceLevel($agent->avg_effectiveness);
            $agent->performance_color = self::getAgentPerformanceColor($agent->avg_effectiveness);
            return $agent;
        });
    }

    /**
     * تحديد مستوى أداء الوكيل
     */
    private static function getAgentPerformanceLevel($score)
    {
        if ($score >= 4.5) return 'excellent';
        if ($score >= 3.5) return 'good';
        if ($score >= 2.5) return 'average';
        if ($score >= 1.5) return 'poor';
        return 'very-poor';
    }

    /**
     * تحديد لون أداء الوكيل
     */
    private static function getAgentPerformanceColor($score)
    {
        if ($score >= 4.5) return 'success';
        if ($score >= 3.5) return 'info';
        if ($score >= 2.5) return 'warning';
        if ($score >= 1.5) return 'orange';
        return 'danger';
    }

    /**
     * الحصول على عدد الوكلاء النشطين
     */
    public static function getUniqueAgentsCount($scriptId)
    {
        return self::where('call_script_id', $scriptId)
            ->distinct('used_by')
            ->count('used_by');
    }

    /**
     * الحصول على آخر المكالمات
     */
    public static function getRecentCalls($scriptId, $limit = 5)
    {
        return self::with([
            'usedBy:id,uuid,name',
            'lead:id,full_name'
        ])
        ->where('call_script_id', $scriptId)
        ->latest()
        ->limit($limit)
        ->get();
    }

    /**
     * الحصول على بيانات الرسم البياني للتوزيع
     */
    public static function getOutcomesChartData($scriptId)
    {
        $outcomes = self::where('call_script_id', $scriptId)
            ->selectRaw('outcome, COUNT(*) as count')
            ->groupBy('outcome')
            ->get()
            ->pluck('count', 'outcome')
            ->toArray();

        return [
            'labels' => [
                __('Confirmed'),
                __('Interested'),
                __('VIP'),
                __('Maybe'),
                __('Answered'),
                __('No Answer'),
                __('Rejected')
            ],
            'values' => [
                $outcomes['confirmed'] ?? 0,
                $outcomes['interested'] ?? 0,
                $outcomes['vip'] ?? 0,
                $outcomes['maybe'] ?? 0,
                $outcomes['answer'] ?? 0,
                $outcomes['no_answer'] ?? 0,
                $outcomes['rejected'] ?? 0,
            ],
            'colors' => ['#4CAF50', '#2196F3', '#9C27B0', '#FF9800', '#03A9F4', '#9E9E9E', '#F44336']
        ];
    }

    /**
     * الحصول على متوسط التقييم الذاتي للوكيل
     */
    public static function getAvgAgentSelfRating($scriptId)
    {
        // ملاحظة: هذا الحقل في جدول call_records وليس call_script_usages
        return \App\Models\CallRecord::whereHas('script', function($query) use ($scriptId) {
            $query->where('id', $scriptId);
        })
        ->whereNotNull('agent_self_rating')
        ->avg('agent_self_rating') ?? 0;
    }

    /**
     * التحقق مما إذا كان السكريبت نشطاً (له استخدامات)
     */
    public static function isActive($scriptId)
    {
        return self::where('call_script_id', $scriptId)->exists();
    }

    /**
     * الحصول على أول وأخر استخدام
     */
    public static function getUsagePeriod($scriptId)
    {
        $first = self::where('call_script_id', $scriptId)
            ->orderBy('used_at', 'asc')
            ->first();

        $last = self::where('call_script_id', $scriptId)
            ->orderBy('used_at', 'desc')
            ->first();

        return [
            'first_used' => $first ? $first->used_at : null,
            'last_used' => $last ? $last->used_at : null,
            'days_active' => $first && $last ? $first->used_at->diffInDays($last->used_at) : 0,
        ];
    }
}