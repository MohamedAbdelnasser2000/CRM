<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseType extends Model
{
    protected $table = 'course_types';

    protected $fillable = [
        'name_ar', 'name_en', 'slug', 'description_ar', 'description_en',
        'image', 'is_active', 'order', 'created_by'
    ];
    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];
    public function courses()
    {
        return $this->hasMany(Course::class, 'course_type_id');
    }

    public function instances()
    {
        return $this->hasManyThrough(
            CourseInstance::class,
            Course::class,
            'course_type_id', // foreign key في جدول courses
            'course_id',      // foreign key في جدول course_instances
            'id',             // local key في course_types
            'id'              // local key في courses
        );
    } 
    public function creator()
    {
        return $this->belongsTo(\App\Models\Admin::class, 'created_by', 'uuid');
    }
    public function scopeSearch($query, $search)
    {
        return $query->where('name_ar', 'like', "%{$search}%")
                     ->orWhere('name_en', 'like', "%{$search}%")
                     ->orWhere('slug', 'like', "%{$search}%");
    }
    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_en;
    }
    public function getDescriptionAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_en;
    }
}