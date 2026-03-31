<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CourseInstanceStage extends Model
{
    use SoftDeletes;

    protected $table = 'course_instance_stages';

    protected $fillable = [
        'course_instance_id',
        'program_stage_id',
        'order',
        'scheduled_start_date',
        'scheduled_end_date',
        'status',
    ];

    protected $casts = [
        'order' => 'integer',
        'scheduled_start_date' => 'date',
        'scheduled_end_date' => 'date',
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

    // العلاقات
    public function courseInstance()
    {
        return $this->belongsTo(CourseInstance::class, 'course_instance_id');
    }

    public function programStage()
    {
        return $this->belongsTo(ProgramStage::class, 'program_stage_id');
    }

    // Scopes
    public function scopeByCourseInstance($query, $courseInstanceId)
    {
        return $query->where('course_instance_id', $courseInstanceId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function scopeCurrent($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'pending')
                    ->where('scheduled_start_date', '>=', today());
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'pending')
                    ->where('scheduled_start_date', '<', today());
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        $statuses = [
            'pending' => __('قيد الانتظار'),
            'in_progress' => __('قيد التنفيذ'),
            'completed' => __('مكتمل'),
            'cancelled' => __('ملغى'),
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => '<span class="badge bg-secondary">قيد الانتظار</span>',
            'in_progress' => '<span class="badge bg-primary">قيد التنفيذ</span>',
            'completed' => '<span class="badge bg-success">مكتمل</span>',
            'cancelled' => '<span class="badge bg-danger">ملغى</span>',
        ];

        return $badges[$this->status] ?? '<span class="badge bg-light">غير معروف</span>';
    }

    public function getDurationDaysAttribute()
    {
        return $this->scheduled_start_date->diffInDays($this->scheduled_end_date);
    }

    public function isStarted()
    {
        return today()->gte($this->scheduled_start_date);
    }

    public function isEnded()
    {
        return today()->gt($this->scheduled_end_date);
    }

    public function isCurrent()
    {
        return $this->status === 'in_progress' 
            && $this->isStarted() 
            && !$this->isEnded();
    }

    public function isOverdue()
    {
        return $this->status === 'pending' && today()->gt($this->scheduled_start_date);
    }

    public function getProgressPercentageAttribute()
    {
        if (!$this->isStarted() || $this->status !== 'in_progress') {
            return 0;
        }

        if ($this->isEnded()) {
            return 100;
        }

        $totalDays = $this->scheduled_start_date->diffInDays($this->scheduled_end_date);
        $elapsedDays = $this->scheduled_start_date->diffInDays(today());

        return min(round(($elapsedDays / $totalDays) * 100, 2), 100);
    }

    // Methods
    public function markAsInProgress()
    {
        $this->update(['status' => 'in_progress']);
    }

    public function markAsCompleted()
    {
        $this->update(['status' => 'completed']);
    }

    public function markAsCancelled()
    {
        $this->update(['status' => 'cancelled']);
    }

    public function markAsPending()
    {
        $this->update(['status' => 'pending']);
    }

    public function getNextStage()
    {
        return self::where('course_instance_id', $this->course_instance_id)
            ->where('order', '>', $this->order)
            ->orderBy('order')
            ->first();
    }

    public function getPreviousStage()
    {
        return self::where('course_instance_id', $this->course_instance_id)
            ->where('order', '<', $this->order)
            ->orderBy('order', 'desc')
            ->first();
    }
}