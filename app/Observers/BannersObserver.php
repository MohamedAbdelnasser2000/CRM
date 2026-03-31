<?php

namespace App\Observers;

use App\Models\Banner; // Note: class names should be capitalized (Banner, not banner)
use Illuminate\Support\Facades\Cache;

class BannersObserver
{
    /**
     * Handle the banner "created" event.
     */
    public function created(Banner $banner): void
    {
        Cache::forget('banners_active');
    }

    /**
     * Handle the banner "updated" event.
     */
    public function updated(Banner $banner): void
    {
        Cache::forget('banners_active');
    }

    /**
     * Handle the banner "deleted" event.
     */
    public function deleted(Banner $banner): void
    {
        Cache::forget('banners_active');
    }

    /**
     * Handle the banner "restored" event.
     */
    public function restored(Banner $banner): void
    {
        Cache::forget('banners_active');
    }

    /**
     * Handle the banner "force deleted" event.
     */
    public function forceDeleted(Banner $banner): void
    {
        Cache::forget('banners_active');
    }
}