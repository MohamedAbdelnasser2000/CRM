<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CallScript extends Model
{
    use SoftDeletes;

    protected $table = 'call_scripts';

    // ✅ إضافة الخصائص المهمة جداً للـ UUID
    protected $keyType = 'string';      // ← الـ ID هو نص وليس رقم
    public $incrementing = false;       // ← الـ ID لا يتزايد تلقائياً

    protected $fillable = [
        'id',
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            // إجبار إنشاء UUID جديد دائماً
            $model->id = Str::orderedUuid()->toString();
        });
    }

    // العلاقات
    public function blocks()
    {
        return $this->hasMany(CallScriptBlock::class, 'call_script_id');
    }

    public function templates()
    {
        return $this->hasMany(CallScriptTemplate::class);
    }

    public function courseInstances()
    {
        return $this->belongsToMany(
            CourseInstance::class,
            'call_script_course_instance',
            'call_script_id',
            'course_instance_id'
        )->withTimestamps()
          ->withPivot(['assigned_by', 'assigned_at']);
    }

    public function usages()
    {
        return $this->hasMany(CallScriptUsage::class, 'call_script_id');
    }

    public function records()
    {
        return $this->hasMany(CallRecord::class, 'script_id');
    }

    public function trainingRecords()
    {
        return $this->hasMany(AgentTrainingRecord::class, 'call_script_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeCreatedBy($query, $adminId)
    {
        return $query->where('created_by', $adminId);
    }

    // Accessors
    public function getTitleAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->title_ar : $this->title_en;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->description_ar : $this->description_en;
    }

    public function getActiveBadgeAttribute()
    {
        return $this->is_active 
            ? '<span class="badge bg-success">مفعل</span>' 
            : '<span class="badge bg-danger">معطل</span>';
    }

    // Mutators
    public function setTitleAttribute($value)
    {
        $this->attributes['title_ar'] = $value;
        $this->attributes['title_en'] = $value;
    }
}