<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CallQualityMetric extends Model
{
    use SoftDeletes;

    protected $table = 'call_quality_metrics';

    protected $fillable = [
        'call_review_id',
        'greeting_score',
        'product_knowledge_score',
        'communication_score',
        'objection_handling_score',
        'closing_score',
        'professionalism_score',
        'greeting_feedback',
        'product_knowledge_feedback',
        'communication_feedback',
        'objection_handling_feedback',
        'closing_feedback',
        'professionalism_feedback',
        'total_score',
        'percentage_score',
    ];

    protected $casts = [
        'greeting_score' => 'integer',
        'product_knowledge_score' => 'integer',
        'communication_score' => 'integer',
        'objection_handling_score' => 'integer',
        'closing_score' => 'integer',
        'professionalism_score' => 'integer',
        'total_score' => 'integer',
        'percentage_score' => 'decimal:2',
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

        static::saved(function ($model) {
            $model->calculateScores();
        });
    }

    // العلاقات
    public function callReview()
    {
        return $this->belongsTo(CallReview::class, 'call_review_id');
    }

    // Scopes
    public function scopeByReview($query, $reviewId)
    {
        return $query->where('call_review_id', $reviewId);
    }

    // Methods
    public function calculateScores()
    {
        $scores = [
            $this->greeting_score,
            $this->product_knowledge_score,
            $this->communication_score,
            $this->objection_handling_score,
            $this->closing_score,
            $this->professionalism_score,
        ];

        $validScores = array_filter($scores, function($score) {
            return $score !== null && $score >= 1 && $score <= 5;
        });

        if (empty($validScores)) {
            return;
        }

        // حساب المجموع (من 30)
        $totalScore = array_sum($validScores);
        
        // حساب النسبة المئوية
        $maxPossible = count($validScores) * 5;
        $percentage = ($totalScore / $maxPossible) * 100;

        $this->update([
            'total_score' => $totalScore,
            'percentage_score' => round($percentage, 2),
        ]);
    }

    public function getAverageScore()
    {
        $scores = array_filter([
            $this->greeting_score,
            $this->product_knowledge_score,
            $this->communication_score,
            $this->objection_handling_score,
            $this->closing_score,
            $this->professionalism_score,
        ]);

        if (empty($scores)) {
            return 0;
        }

        return round(array_sum($scores) / count($scores), 2);
    }

    public function getScoreBadge($score)
    {
        if ($score === null) {
            return '<span class="badge bg-secondary">غير مقيّم</span>';
        }

        if ($score >= 4) {
            return '<span class="badge bg-success">' . $score . '/5</span>';
        } elseif ($score >= 3) {
            return '<span class="badge bg-primary">' . $score . '/5</span>';
        } elseif ($score >= 2) {
            return '<span class="badge bg-warning">' . $score . '/5</span>';
        } else {
            return '<span class="badge bg-danger">' . $score . '/5</span>';
        }
    }

    public function getAllScores()
    {
        return [
            'greeting' => [
                'score' => $this->greeting_score,
                'feedback' => $this->greeting_feedback,
                'label' => __('الترحيب'),
            ],
            'product_knowledge' => [
                'score' => $this->product_knowledge_score,
                'feedback' => $this->product_knowledge_feedback,
                'label' => __('معرفة المنتج'),
            ],
            'communication' => [
                'score' => $this->communication_score,
                'feedback' => $this->communication_feedback,
                'label' => __('التواصل'),
            ],
            'objection_handling' => [
                'score' => $this->objection_handling_score,
                'feedback' => $this->objection_handling_feedback,
                'label' => __('معالجة الاعتراضات'),
            ],
            'closing' => [
                'score' => $this->closing_score,
                'feedback' => $this->closing_feedback,
                'label' => __('الإغلاق'),
            ],
            'professionalism' => [
                'score' => $this->professionalism_score,
                'feedback' => $this->professionalism_feedback,
                'label' => __('الاحترافية'),
            ],
        ];
    }

    public function getStrengthAreas()
    {
        $areas = [];
        
        foreach ($this->getAllScores() as $key => $data) {
            if ($data['score'] >= 4) {
                $areas[] = $data['label'];
            }
        }

        return $areas;
    }

    public function getImprovementAreas()
    {
        $areas = [];
        
        foreach ($this->getAllScores() as $key => $data) {
            if ($data['score'] <= 2) {
                $areas[] = $data['label'];
            }
        }

        return $areas;
    }
}