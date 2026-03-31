<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\UpdateDailyPerformanceRank;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected $commands = [
        \App\Console\Commands\SyncAgentPerformance::class,
    ];
    protected function schedule(Schedule $schedule): void
    {
        // تحديث الترتيب اليومي كل ساعة
        $schedule->job(new UpdateDailyPerformanceRank())->hourly()->timezone('Africa/Cairo');
        $schedule->command('installments:update-overdue')->dailyAt('09:00');
        // تحديث الترتيب للمسجلين الجدد يومياً عند الساعة 1 صباحاً
        $schedule->call(function () {
            $yesterday = now()->subDay()->format('Y-m-d');
            dispatch(new UpdateDailyPerformanceRank($yesterday));
        })->dailyAt('01:00')->timezone('Africa/Cairo');

        // تحديث إحصائيات مصدر الليادات كل ساعة
        $schedule->job(new \App\Jobs\RefreshLeadSourceStats)->hourly()->timezone('Africa/Cairo');

        // تسجيل اختبار كرون كل دقيقة
        $schedule->exec('echo ' . now() . ' >> storage/logs/cron_test.log')->everyMinute();

        // ترحيل رصيد الإجازات سنوياً في 1 يناير
        $schedule->command('leave:rollover')->yearlyOn(1, 1, '00:00')->timezone('Africa/Cairo');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}