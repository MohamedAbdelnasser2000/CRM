<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OurVisionTitel extends Model
{
    protected $table = 'ourvision_titels';

    protected $fillable = ['title_en', 'title_ar'];

    public function scopeSearch($query, $search)
    {
        return $query->where('title_en', 'like', "%{$search}%")
                     ->orWhere('title_ar', 'like', "%{$search}%");
    }
    // في OurVisionTitel.php
    public function getTitleAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->title_ar : $this->title_en;
    }
}