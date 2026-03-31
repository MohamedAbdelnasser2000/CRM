<?php

namespace App\Observers;

use App\Models\Blog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BlogObserver
{
    public function saved(Blog $blog): void
    {
        Log::info('🧹 Cache invalidated: blogs_all (updated)');
        Cache::forget('blogs_all');
    }

    public function deleted(Blog $blog): void
    {
        Log::info('🧹 Cache invalidated: blogs_all (deleted)');
        Cache::forget('blogs_all');
    }
}