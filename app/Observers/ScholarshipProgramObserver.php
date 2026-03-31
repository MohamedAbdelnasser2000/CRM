<?php

namespace App\Observers;

use App\Models\ScholarshipProgram;
use App\Models\PaymentPolicy;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class ScholarshipProgramObserver
{
    /**
     * Handle the ScholarshipProgram "created" event.
     */
    public function created(ScholarshipProgram $program): void
    {
        Log::info('Scholarship program created', [
            'program_id' => $program->id,
            'code' => $program->code,
            'name' => $program->name
        ]);
        
        // مسح كاش الإحصائيات عشان تتحدث
        Cache::forget('scholarship_program_stats');
    }

    /**
     * Handle the ScholarshipProgram "updated" event.
     */
    public function updated(ScholarshipProgram $program): void
    {
        Log::info('Scholarship program updated', [
            'program_id' => $program->id,
            'changes' => $program->getChanges()
        ]);
        
        // لو البرنامج اتعطل، عطل السياسات المرتبطة بيه
        if ($program->isDirty('is_active') && !$program->is_active) {
            PaymentPolicy::where('scholarship_program_id', $program->id)
                ->update(['is_active' => false]);
        }
        
        // مسح كاش الإحصائيات
        Cache::forget('scholarship_program_stats');
    }

    /**
     * Handle the ScholarshipProgram "deleted" event.
     */
    public function deleted(ScholarshipProgram $program): void
    {
        Log::info('Scholarship program deleted', [
            'program_id' => $program->id,
            'code' => $program->code
        ]);
        
        // مسح الكاش
        Cache::forget('scholarship_program_stats');
    }

    /**
     * Handle the ScholarshipProgram "restored" event.
     */
    public function restored(ScholarshipProgram $program): void
    {
        Cache::forget('scholarship_program_stats');
    }

    /**
     * Handle the ScholarshipProgram "force deleted" event.
     */
    public function forceDeleted(ScholarshipProgram $program): void
    {
        Cache::forget('scholarship_program_stats');
    }
}