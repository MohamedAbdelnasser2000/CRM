<?php

namespace App\Jobs;

use App\Models\CallActivity;
use App\Models\Lead;
use App\Notifications\ActivityReminderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendActivityReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $activity;

    /**
     * إنشاء مهمة جديدة
     */
    public function __construct(CallActivity $activity)
    {
        $this->activity = $activity;
    }

    /**
     * تنفيذ المهمة
     */
    public function handle(): void
    {
        try {
            $activity = $this->activity->fresh();
            
            if (!$activity || $activity->status !== 'pending') {
                Log::info('Activity reminder skipped', [
                    'activity_id' => $this->activity->id,
                    'reason' => 'Activity not found or not pending'
                ]);
                return;
            }

            $lead = $activity->lead;
            $admin = $activity->admin;

            if (!$admin) {
                Log::warning('Activity reminder failed - admin not found', [
                    'activity_id' => $this->activity->id,
                    'admin_id' => $activity->admin_id
                ]);
                return;
            }

            // إرسال الإشعار
            $admin->notify(new ActivityReminderNotification(
                $activity,
                $lead,
                $activity->scheduled_at
            ));

            // تسجيل في السجل
            \App\Models\ActivityLog::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'admin_id' => $admin->uuid,
                'action' => 'activity_reminder_sent',
                'description' => "تم إرسال تذكير بالنشاط: {$activity->subject}",
                'metadata' => [
                    'activity_id' => $activity->id,
                    'lead_id' => $lead->id ?? null,
                    'scheduled_at' => $activity->scheduled_at->toIso8601String(),
                ],
            ]);

            Log::info('Activity reminder sent successfully', [
                'activity_id' => $this->activity->id,
                'admin_id' => $admin->uuid,
                'lead_id' => $lead->id ?? null,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send activity reminder', [
                'activity_id' => $this->activity->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        }
    }
}