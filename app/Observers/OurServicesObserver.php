<?php

namespace App\Observers;

use App\Models\OurServices;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class OurServicesObserver
{
    public function saved(OurServices $ourServices): void
    {
        Log::info('🧹 Cache invalidated: services_all (updated)');
        Cache::forget('services_all');
    }

    public function deleted(OurServices $ourServices): void
    {
        Log::info('🧹 Cache invalidated: services_all (deleted)');
        Cache::forget('services_all');
    }
}