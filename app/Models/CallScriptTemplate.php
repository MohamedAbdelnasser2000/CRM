<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CallScriptTemplate extends Model
{
    use SoftDeletes;

    protected $table = 'call_script_templates';

    protected $fillable = [
        'name_ar',
        'name_en',
        'category',
        'description_ar',
        'description_en',
        'blocks_template',
        'estimated_duration_minutes',
        'is_active',
        'usage_count',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'blocks_template' => 'array',
        'estimated_duration_minutes' => 'integer',
        'usage_count' => 'integer',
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
    public function createdBy()
    {
        return $this->belongsTo(Admin::class, 'created_by', 'uuid');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopePopular($query)
    {
        return $query->orderBy('usage_count', 'desc');
    }

    // Accessors
    public function getNameAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->name_ar : $this->name_en;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->description_ar : $this->description_en;
    }

    public function getCategoryLabelAttribute()
    {
        $categories = [
            'sales' => __('مبيعات'),
            'support' => __('دعم'),
            'follow_up' => __('متابعة'),
            'objection_handling' => __('معالجة الاعتراضات'),
        ];

        return $categories[$this->category] ?? $this->category;
    }

    public function getCategoryBadgeAttribute()
    {
        $badges = [
            'sales' => '<span class="badge bg-success">مبيعات</span>',
            'support' => '<span class="badge bg-info">دعم</span>',
            'follow_up' => '<span class="badge bg-warning">متابعة</span>',
            'objection_handling' => '<span class="badge bg-danger">اعتراضات</span>',
        ];

        return $badges[$this->category] ?? '<span class="badge bg-secondary">أخرى</span>';
    }

    // Methods
    public function incrementUsage()
    {
        $this->increment('usage_count');
    }

    public function decrementUsage()
    {
        if ($this->usage_count > 0) {
            $this->decrement('usage_count');
        }
    }
}