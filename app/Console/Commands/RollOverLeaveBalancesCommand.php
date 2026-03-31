<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\RollOverLeaveBalances;

class RollOverLeaveBalancesCommand extends Command
{
    protected $signature = 'leave:rollover';
    protected $description = 'ترحيل أرصدة الإجازات من السنة السابقة إلى السنة الحالية';

    public function handle()
    {
        RollOverLeaveBalances::dispatch();
        $this->info('تم بدء مهمة ترحيل الأرصدة في الخلفية.');
    }
}