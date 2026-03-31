<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lecture extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [ 
        'id',
        'course_instance_id',
        'program_stage_id',
        'instructor_id',
        'room_id',
        'title_ar',
        'title_en',
        'start_time',
        'end_time',
        'duration_hours',
        'notes',
        'assignment_description_ar',
        'assignment_description_en',
        'assignment_due_date',
        'attachment_requirements',
        'grading_criteria',
        'assignment_max_grade',
        'created_by',
    ];

    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'assignment_due_date' => 'datetime',
        'assignment_max_grade' => 'decimal:2',
        'duration_hours' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Illuminate\Support\Str::uuid();
            }
            
            // ✅ حساب duration_hours تلقائياً إذا لم يتم تحديده
            if (empty($model->duration_hours) && $model->start_time && $model->end_time) {
                $model->duration_hours = round($model->start_time->diffInMinutes($model->end_time) / 60, 2);
            }
            
            // ✅ تعيين created_by إذا لم يتم تحديده
            if (empty($model->created_by) && auth()->guard('admin')->check()) {
                $model->created_by = auth()->guard('admin')->user()->uuid;
            }
        });

        static::updating(function ($model) {
            // ✅ إعادة حساب duration_hours عند تحديث الأوقات
            if ($model->isDirty('start_time') || $model->isDirty('end_time')) {
                $model->duration_hours = round($model->start_time->diffInMinutes($model->end_time) / 60, 2);
            }
        });
    }

    // العلاقات
    public function courseInstance(): BelongsTo
    {
        return $this->belongsTo(CourseInstance::class, 'course_instance_id', 'id');
    }

    public function programStage(): BelongsTo
    {
        return $this->belongsTo(ProgramStage::class, 'program_stage_id', 'id');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'instructor_id', 'id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    public function studentTracking(): HasMany
    {
        return $this->hasMany(LectureStudentTracking::class, 'lecture_id', 'id');
    }

    // Accessors
    public function getTitleAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"title_{$locale}"} ?? $this->title_en;
    }

    public function getAssignmentDescriptionAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"assignment_description_{$locale}"} ?? $this->assignment_description_en;
    }

    // Scopes
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_time', [$startDate, $endDate]);
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('start_time', $date);
    }

    public function scopeForProgramStage($query, $programStageId)
    {
        return $query->where('program_stage_id', $programStageId);
    }

    /**
     * ✅ التحقق مما إذا كانت القاعة مطلوبة بناءً على delivery_mode
     */
    public function isRoomRequired(): bool
    {
        $courseInstance = $this->courseInstance;
        if (!$courseInstance) {
            return true; // افتراضياً مطلوبة إذا لم نجد الـ course_instance
        }
        
        // ✅ إذا كان delivery_mode = 'online' فالقاعة غير مطلوبة
        return !in_array($courseInstance->delivery_mode ?? 'offline', ['online', 'hybrid']);
    }
}