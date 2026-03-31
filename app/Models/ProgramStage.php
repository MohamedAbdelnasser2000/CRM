<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProgramStage extends Model
{
    use HasFactory;

    protected $table = 'program_stages';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'course_id',
        'created_by',
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'order',
        'is_active',
    ];

    protected $casts = [
        'order' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = \Illuminate\Support\Str::uuid()->toString();
            }
            if (Auth::guard('admin')->check() && empty($model->created_by)) {
                $model->created_by = Auth::guard('admin')->user()->uuid;
            }
        });
    }

    // العلاقات
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }
    // ... بعد العلاقات الموجودة ...

    /**
     * علاقة مرحلة البرنامج بالمحاضرات
     */
    public function lectures(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Lecture::class, 'program_stage_id', 'id')
                    ->withTrashed(); // لدعم الـ Soft Deletes
    }

    /**
     * دالة مساعدة: جلب المحاضرات النشطة فقط
     */
    public function activeLectures()
    {
        return $this->lectures()->whereNull('deleted_at')->orderBy('start_time');
    }

    /**
     * دالة مساعدة: حساب إجمالي ساعات المحاضرات في هذه المرحلة
     */
    public function getTotalLecturesHoursAttribute()
    {
        return $this->lectures()
                    ->whereNull('deleted_at')
                    ->selectRaw('SUM(TIMESTAMPDIFF(MINUTE, start_time, end_time) / 60) as total')
                    ->value('total') ?? 0;
    }
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    // علاقة المثيلات - ✅ مُعدّلة
    public function courseInstances(): BelongsToMany
    {
        return $this->belongsToMany(
            CourseInstance::class,
            'course_instance_stages',
            'program_stage_id',
            'course_instance_id'
        )
        ->withPivot([
            'id', 
            'order', 
            'instructor_id',
            'duration_hours',
            'scheduled_start_date', 
            'scheduled_end_date',
            'actual_start_date',
            'actual_end_date',
            'status',
            'notes',
            'completion_percentage'
        ])
        ->withTimestamps()
        ->orderBy('order');
    }

    // وظائف مساعدة
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    public function scopeForCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }

    public function getTitleAttribute(): string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? $this->title_ar : $this->title_en;
    }

    public function getDescriptionAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? $this->description_ar : $this->description_en;
    }

    // التحقق مما إذا كان البرنامج مضافًا لكورس معين
    public function isAssignedTo($courseInstanceId): bool
    {
        return $this->courseInstances()
            ->where('course_instance_id', $courseInstanceId)
            ->exists();
    }

    // إضافة البرنامج إلى كورس
    public function assignToCourseInstance($courseInstanceId, array $pivotData = [])
    {
        if ($this->isAssignedTo($courseInstanceId)) {
            return false; // البرنامج موجود بالفعل
        }

        $defaultPivotData = [
            'id' => \Illuminate\Support\Str::uuid()->toString(),
            'order' => $this->order,
            'status' => 'not_started',
        ];

        return $this->courseInstances()->attach($courseInstanceId, array_merge($defaultPivotData, $pivotData));
    }

    // إزالة البرنامج من كورس
    public function removeFromCourseInstance($courseInstanceId)
    {
        return $this->courseInstances()->detach($courseInstanceId);
    }

    // تحديث بيانات البرنامج في كورس
    public function updateInCourseInstance($courseInstanceId, array $pivotData)
    {
        return $this->courseInstances()->updateExistingPivot($courseInstanceId, $pivotData);
    }
}