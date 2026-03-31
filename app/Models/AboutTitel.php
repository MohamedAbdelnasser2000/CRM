<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutTitel extends Model
{
    protected $table = 'about_titels';
    
    protected $fillable = [
        'title_en',
        'title_ar',
    ];

    // ✅ Scope للبحث
    public function scopeSearch($query, $search)
    {
        return $query->where('title_en', 'like', "%{$search}%")
                     ->orWhere('title_ar', 'like', "%{$search}%");
    }
    // في AboutTitel.php
    public function getTitleAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->title_ar : $this->title_en;
    }
}