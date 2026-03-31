<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CallReview extends Model
{
    protected $table = 'call_reviews';

    protected $keyType = 'string';      // ← الـ ID هو نص وليس رقم
    public $incrementing = false;       // ← الـ ID لا يتزايد تلقائياً
    protected $fillable = [
        'call_record_id',
        'reviewer_id',
        'quality_score',
        'feedback',
        'recommendations',
        'is_resolved',
    ];

    protected $casts = [
        'quality_score' => 'decimal:1',
        'is_resolved' => 'boolean',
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
    public function callRecord()
    {
        return $this->belongsTo(CallRecord::class, 'call_record_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(Admin::class, 'reviewer_id', 'uuid');
    }

    public function qualityMetrics()
    {
        return $this->hasOne(CallQualityMetric::class, 'call_review_id');
    }

    // Scopes
    public function scopeByReviewer($query, $reviewerId)
    {
        return $query->where('reviewer_id', $reviewerId);
    }

    public function scopeByRecord($query, $recordId)
    {
        return $query->where('call_record_id', $recordId);
    }

    public function scopeResolved($query)
    {
        return $query->where('is_resolved', true);
    }

    public function scopeUnresolved($query)
    {
        return $query->where('is_resolved', false);
    }

    public function scopeWithHighScore($query, $minScore = 4.0)
    {
        return $query->where('quality_score', '>=', $minScore);
    }

    public function scopeWithLowScore($query, $maxScore = 2.0)
    {
        return $query->where('quality_score', '<=', $maxScore);
    }

    // Accessors
    public function getQualityScorePercentageAttribute()
    {
        if (!$this->quality_score) {
            return 0;
        }

        return round(($this->quality_score / 5) * 100, 2);
    }

    public function getQualityScoreStarsAttribute()
    {
        if (!$this->quality_score) {
            return '';
        }

        $fullStars = floor($this->quality_score);
        $halfStar = ($this->quality_score - $fullStars) >= 0.5;
        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);

        $stars = '';
        for ($i = 0; $i < $fullStars; $i++) {
            $stars .= '<i class="fas fa-star text-warning"></i>';
        }

        if ($halfStar) {
            $stars .= '<i class="fas fa-star-half-alt text-warning"></i>';
        }

        for ($i = 0; $i < $emptyStars; $i++) {
            $stars .= '<i class="far fa-star text-muted"></i>';
        }

        return $stars;
    }

    public function getQualityBadgeAttribute()
    {
        if (!$this->quality_score) {
            return '<span class="badge bg-secondary">غير مقيّم</span>';
        }

        $score = $this->quality_score;

        if ($score >= 4.0) {
            return '<span class="badge bg-success">ممتاز</span>';
        } elseif ($score >= 3.0) {
            return '<span class="badge bg-primary">جيد</span>';
        } elseif ($score >= 2.0) {
            return '<span class="badge bg-warning">متوسط</span>';
        } else {
            return '<span class="badge bg-danger">ضعيف</span>';
        }
    }

    public function getResolvedBadgeAttribute()
    {
        return $this->is_resolved 
            ? '<span class="badge bg-success">تم الحل</span>' 
            : '<span class="badge bg-warning">معلق</span>';
    }

    // Methods
    public function resolve()
    {
        $this->update(['is_resolved' => true]);
    }

    public function unresolve()
    {
        $this->update(['is_resolved' => false]);
    }

    public function hasQualityMetrics()
    {
        return $this->qualityMetrics()->exists();
    }

    public function getAverageMetricScore()
    {
        if (!$this->hasQualityMetrics()) {
            return null;
        }

        return $this->qualityMetrics->getAverageScore();
    }
    public function reviewedBy()
    {
                return $this->belongsTo(Admin::class, 'reviewer_id', 'uuid');

    }

    public function getFinalQualityScoreAttribute()
    {
        return $this->qualityMetrics?->percentage_score ?? ($this->quality_score * 20);
    }
}