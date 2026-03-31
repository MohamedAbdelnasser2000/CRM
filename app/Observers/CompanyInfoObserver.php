<?php

namespace App\Observers;

use App\Models\Settings;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class settingsObserver
{
    public function saved(settings $settings): void
    {
        Log::info('🧹 Cache invalidated: company_info (updated)');
        Cache::forget('company_info');
    }

    public function created(settings $settings): void
    {
        Log::info('🧹 Cache invalidated: company_info (created)');
        Cache::forget('company_info');
    }
}