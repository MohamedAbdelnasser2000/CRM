<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateOverdueInstallments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-overdue-installments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    // app/Console/Commands/UpdateOverdueInstallments.php
    public function handle()
    {
        $overdue = \App\Models\PaymentInstallment::overdue()->get();
        
        foreach ($overdue as $installment) {
            $installment->update(['status' => 'overdue']);
            
            // إرسال تذكير للطالب (اختياري)
            if ($installment->financialPlan?->enrollment?->student?->lead?->phone) {
                // $this->sendWhatsAppReminder($installment);
            }
        }
        
        $this->info('Updated '.$overdue->count().' overdue installments');
    }
}
