<?php

namespace App\Observers;

use App\Models\OurTeam;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class OurTeamObserver
{
    public function saved(OurTeam $ourTeam): void
    {
        Log::info('🧹 Cache invalidated: our_team_all (updated)');
        Cache::forget('our_team_all');
    }

    public function deleted(OurTeam $ourTeam): void
    {
        Log::info('🧹 Cache invalidated: our_team_all (deleted)');
        Cache::forget('our_team_all');
    }
}