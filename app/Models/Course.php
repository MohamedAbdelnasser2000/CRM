<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str; // ← أضف هذا

class Course extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'title_ar', 'title_en', 'slug',
        'description_ar', 'description_en',
        'objectives_ar', 'objectives_en',
        'requirements_ar', 'requirements_en',
        'outcomes_ar', 'outcomes_en',
        'course_type_id',
        'is_certified', 'image',
        'created_by', 'is_active',
    ];

    // 👇 أضف هذا الكتلة
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
        });
    }
// في ملف App\Models\Course.php

public function getObjectivesAttribute()
{
    $locale = app()->getLocale();
    return $this->{"objectives_{$locale}"} ?? $this->objectives_en;
}

public function getRequirementsAttribute()
{
    $locale = app()->getLocale();
    return $this->{"requirements_{$locale}"} ?? $this->requirements_en;
}

public function getOutcomesAttribute()
{
    $locale = app()->getLocale();
    return $this->{"outcomes_{$locale}"} ?? $this->outcomes_en;
}
    // العلاقات
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    public function instances(): HasMany
    {
        return $this->hasMany(CourseInstance::class, 'course_id', 'id');
    }
    public function courseInstances(): HasMany
    {
        return $this->hasMany(CourseInstance::class, 'course_id', 'id');
    }

    public function courseType(): BelongsTo
    {
        return $this->belongsTo(CourseType::class, 'course_type_id', 'id');
    }

    public function stages(): HasMany
    {
        return $this->hasMany(ProgramStage::class, 'course_id', 'id');
    }

    public function getTitleAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"title_{$locale}"} ?? $this->title_en;
    }

    public function getDescriptionAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_en;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    } 
    // في نموذج App\Models\Course
    public function availableInstances(): HasMany
    {
        return $this->instances()->where('status', 'open')
                                ->where('enrolled_count', '<', DB::raw('max_students'));
    }
}