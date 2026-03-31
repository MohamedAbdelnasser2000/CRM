<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StaffAttendance;

class CalculateAttendanceHours extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // ✅ غيّر الـ signature هنا عشان يطابق الأمر اللي هتشغّله
    protected $signature = 'calculate:attendance-hours';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate hours_worked for attendance records that have check_in and check_out times';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting attendance hours calculation...');
        
        $updatedCount = 0;
        
        StaffAttendance::whereNull('hours_worked')
            ->whereNotNull('check_in_time')
            ->whereNotNull('check_out_time')
            ->chunkById(100, function ($attendances) use (&$updatedCount) {
                foreach ($attendances as $attendance) {
                    $attendance->hours_worked = $attendance->calculateDailyHours();
                    $attendance->save();
                    $updatedCount++;
                }
            });
        
        $this->info("✅ Attendance hours calculated successfully!");
        $this->info("📊 Updated records: {$updatedCount}");
        
        return Command::SUCCESS;
    }
}