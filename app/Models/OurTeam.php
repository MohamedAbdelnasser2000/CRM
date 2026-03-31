<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurTeam extends Model
{
    use HasFactory;

    protected $table = 'our_team';

    protected $fillable = [
        'name_ar', 'name_en',
        'position_ar', 'position_en',
        'bio_ar', 'bio_en',
        'image',
        'facebook', 'twitter', 'linkedin', 'instagram',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function scopeSearch($query, $search)
    {
        return $query->where('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%");
    }
    // في OurTeam.php
    public function getNameAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
    }

    public function getPositionAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->position_ar : $this->position_en;
    }

    public function getBioAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->bio_ar : $this->bio_en;
    }
}   