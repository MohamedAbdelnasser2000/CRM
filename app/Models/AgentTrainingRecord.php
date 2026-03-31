<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AgentTrainingRecord extends Model
{
    protected $table = 'agent_training_records';

    protected $fillable = [
        'agent_id',
        'trainer_id',
        'call_script_id',
        'call_record_id',
        'training_type',
        'training_notes',
        'pre_training_score',
        'post_training_score',
        'improvement_percentage',
        'completed',
        'completed_at',
    ];

    protected $casts = [
        'pre_training_score' => 'decimal:1',
        'post_training_score' => 'decimal:1',
        'improvement_percentage' => 'decimal:2',
        'completed' => 'boolean',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->id = Str::uuid();
        });

        static::saved(function ($model) {
            if ($model->pre_training_score && $model->post_training_score) {
                $model->calculateImprovement();
            }
        });
    }

    // العلاقات
    public function agent()
    {
        return $this->belongsTo(Admin::class, 'agent_id', 'uuid');
    }

    public function trainer()
    {
        return $this->belongsTo(Admin::class, 'trainer_id', 'uuid');
    }

    public function script()
    {
        return $this->belongsTo(CallScript::class, 'call_script_id');
    }

    public function callRecord()
    {
        return $this->belongsTo(CallRecord::class, 'call_record_id');
    }

    // Scopes
    public function scopeByAgent($query, $agentId)
    {
        return $query->where('agent_id', $agentId);
    }

    public function scopeByTrainer($query, $trainerId)
    {
        return $query->where('trainer_id', $trainerId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('training_type', $type);
    }

    public function scopeCompleted($query)
    {
        return $query->where('completed', true);
    }

    public function scopeIncomplete($query)
    {
        return $query->where('completed', false);
    }

    public function scopeWithImprovement($query, $minPercentage = 10)
    {
        return $query->where('improvement_percentage', '>=', $minPercentage);
    }

    // Accessors
    public function getTypeLabelAttribute()
    {
        $types = [
            'script_training' => __('تدريب على السكربت'),
            'call_coaching' => __('تدريب على المكالمات'),
            'objection_handling' => __('معالجة الاعتراضات'),
        ];

        return $types[$this->training_type] ?? $this->training_type;
    }

    public function getTypeBadgeAttribute()
    {
        $badges = [
            'script_training' => '<span class="badge bg-primary">تدريب سكربت</span>',
            'call_coaching' => '<span class="badge bg-success">تدريب مكالمات</span>',
            'objection_handling' => '<span class="badge bg-warning">اعتراضات</span>',
        ];

        return $badges[$this->training_type] ?? '<span class="badge bg-secondary">أخرى</span>';
    }

    public function getStatusBadgeAttribute()
    {
        return $this->completed 
            ? '<span class="badge bg-success">مكتمل</span>' 
            : '<span class="badge bg-warning">قيد التقدم</span>';
    }

    public function getImprovementBadgeAttribute()
    {
        if (!$this->improvement_percentage) {
            return '<span class="badge bg-secondary">غير محسوب</span>';
        }

        if ($this->improvement_percentage >= 50) {
            return '<span class="badge bg-success">🚀 تحسن ممتاز</span>';
        } elseif ($this->improvement_percentage >= 25) {
            return '<span class="badge bg-primary">📈 تحسن جيد</span>';
        } elseif ($this->improvement_percentage >= 10) {
            return '<span class="badge bg-warning">📊 تحسن</span>';
        } else {
            return '<span class="badge bg-danger">📉 ضعيف</span>';
        }
    }

    public function getPreTrainingScorePercentageAttribute()
    {
        return $this->pre_training_score ? round(($this->pre_training_score / 5) * 100, 2) : 0;
    }

    public function getPostTrainingScorePercentageAttribute()
    {
        return $this->post_training_score ? round(($this->post_training_score / 5) * 100, 2) : 0;
    }

    // Methods
    public function calculateImprovement()
    {
        if (!$this->pre_training_score || !$this->post_training_score) {
            return;
        }

        if ($this->pre_training_score == 0) {
            $improvement = 100;
        } else {
            $improvement = (($this->post_training_score - $this->pre_training_score) / $this->pre_training_score) * 100;
        }

        $this->update(['improvement_percentage' => round($improvement, 2)]);
    }

    public function markAsCompleted()
    {
        $this->update([
            'completed' => true,
            'completed_at' => now(),
        ]);
    }

    public function markAsIncomplete()
    {
        $this->update([
            'completed' => false,
            'completed_at' => null,
        ]);
    }

    public function hasImproved()
    {
        return $this->post_training_score > $this->pre_training_score;
    }

    public function getImprovementAmount()
    {
        if (!$this->pre_training_score || !$this->post_training_score) {
            return 0;
        }

        return round($this->post_training_score - $this->pre_training_score, 1);
    }

    public function getTrainingSummary()
    {
        return [
            'type' => $this->type_label,
            'agent' => $this->agent->name ?? 'Unknown',
            'trainer' => $this->trainer->name ?? 'Self',
            'pre_score' => $this->pre_training_score,
            'post_score' => $this->post_training_score,
            'improvement' => $this->improvement_percentage,
            'completed' => $this->completed,
            'completed_at' => $this->completed_at,
            'notes' => $this->training_notes,
        ];
    }
}