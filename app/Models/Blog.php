<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'titleAr',
        'content', 'contentAr',
        'image', 'video',
        'author_id',
        'is_published', 'published_at'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(Admin::class, 'author_id', 'uuid');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('titleAr', 'like', "%{$search}%");
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                    ->where('published_at', '<=', now());
    }
    // في Blog.php
    public function getTitleAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->titleAr : $this->title;
    }

    public function getContentAttribute()
    {
        return app()->getLocale() === 'ar' ? $this->contentAr : $this->content;
    }
}