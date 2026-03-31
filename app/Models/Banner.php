<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'image',
        'button_title_ar',
        'button_title_en',
        'button_link',
        'order',
        'is_active',
        'start_at',
        'end_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];
    // في Banner.php
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where(function ($q) {
                        $q->whereNull('start_at')
                        ->orWhere('start_at', '<=', now());
                    })
                    ->where(function ($q) {
                        $q->whereNull('end_at')
                        ->orWhere('end_at', '>=', now());
                    });
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function getTitleAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->title_ar : $this->title_en;
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->description_ar : $this->description_en;
    }

    public function getButtonTitleAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->button_title_ar : $this->button_title_en;
    }
    public function isValid(): bool
    {
        if (!$this->is_active) return false;
        
        if ($this->start_at && $this->start_at->isFuture()) return false;
        
        if ($this->end_at && $this->end_at->isPast()) return false;
        
        return true;
    }
}
