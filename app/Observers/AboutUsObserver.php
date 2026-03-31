<?php

namespace App\Observers;

use App\Models\AboutUs;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AboutUsObserver
{
    public function saved(AboutUs $aboutUs): void
    {
        Log::info('🧹 Cache invalidated: about_us_features (updated)');
        Cache::forget('about_us_features');
    }

    public function deleted(AboutUs $aboutUs): void
    {
        Log::info('🧹 Cache invalidated: about_us_features (deleted)');
        Cache::forget('about_us_features');
    }
}