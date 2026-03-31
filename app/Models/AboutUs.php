<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    protected $table = 'about_us';
    
    protected $fillable = [
        'title',
        'title_ar',
        'order',
        'icon'
    ];

    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
                     ->orWhere('title_ar', 'like', "%{$search}%")
                     ->orWhere('icon', 'like', "%{$search}%");
    }

    /**
     * Accessor for 'title' attribute: returns Arabic title when locale is 'ar'
     * Fixes infinite recursion by using $value parameter and avoiding $this->title
     */
    public function getTitleAttribute($value)
    {
        if (app()->getLocale() === 'ar') {
            return $this->title_ar; // Safe: no accessor defined for title_ar currently
        }
        return $value; // Returns original (casted) value of 'title' column - NO RECURSION
    }
}