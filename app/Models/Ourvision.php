<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OurVision extends Model
{
    protected $table = 'ourvision';

    protected $fillable = ['title', 'title_ar', 'icon', 'order'];

    protected $casts = [
        'order' => 'integer',
    ];

    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
                     ->orWhere('title_ar', 'like', "%{$search}%")
                     ->orWhere('icon', 'like', "%{$search}%");
    }

    // ✅ Accessor صحيح — بدون تكرار
    public function getTitleAttribute($value)
    {
        if (app()->getLocale() === 'ar') {
            return $this->title_ar;
        }
        return $value; // استخدم $value بدلاً من $this->title
    }
}