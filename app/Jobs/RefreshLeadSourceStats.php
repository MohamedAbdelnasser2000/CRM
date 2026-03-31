<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\LeadSource;

class RefreshLeadSourceStats implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    public function handle(): void
    {
        // جلب جميع المصادر النشطة والقابلة للتتبع
        $sources = LeadSource::active()->trackable()->get();

        foreach ($sources as $source) {
            $source->refreshFromLeads(); // هذه الدالة موجودة بالفعل في نموذج LeadSource
        }
    }
}