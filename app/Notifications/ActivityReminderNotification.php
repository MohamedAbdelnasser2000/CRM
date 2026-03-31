<?php

namespace App\Notifications;

use App\Models\CallActivity;
use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class ActivityReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $activity;
    protected $lead;
    protected $scheduledAt;

    /**
     * إنشاء إشعار جديد
     */
    public function __construct(CallActivity $activity, Lead $lead = null, $scheduledAt)
    {
        $this->activity = $activity;
        $this->lead = $lead;
        $this->scheduledAt = $scheduledAt;
    }

    /**
     * الحصول على أنواع التسليم المطلوبة
     */
    public function via($notifiable): array
    {
        // يمكنك إرسال عبر البريد الإلكتروني، قاعدة البيانات، أو كلاهما
        return ['database', 'mail']; // أضف 'mail' إذا كنت تريد إرسال بريد إلكتروني
    }

    /**
     * الحصول على تمثيل قاعدة البيانات للإشعار
     */
    public function toDatabase($notifiable): array
    {
        $timeUntilActivity = $this->scheduledAt->diffInMinutes(now());
        
        $timeDescription = match(true) {
            $timeUntilActivity < 60 => "{$timeUntilActivity} دقيقة",
            $timeUntilActivity < 1440 => round($timeUntilActivity / 60, 1) . ' ساعة',
            default => round($timeUntilActivity / 1440, 1) . ' يوم'
        };

        $activityTypeIcons = [
            'call' => '📞',
            'whatsapp' => '💬',
            'email' => '📧',
            'meeting' => '👥',
            'note' => '📝',
        ];

        $icon = $activityTypeIcons[$this->activity->activity_type] ?? '📌';

        return [
            'type' => 'activity_reminder',
            'icon' => $icon,
            'title' => "تذكير: {$this->activity->type_label}",
            'message' => "{$icon} {$this->activity->subject}",
            'lead_name' => $this->lead?->full_name ?? 'غير معروف',
            'lead_id' => $this->lead?->id,
            'activity_id' => $this->activity->id,
            'activity_type' => $this->activity->activity_type,
            'scheduled_at' => $this->scheduledAt->toIso8601String(),
            'time_until' => $timeUntilActivity,
            'time_description' => $timeDescription,
            'priority' => $this->activity->priority ?? 'medium',
            'description' => $this->activity->description,
            'url' => route('sales.agent.leads.show', $this->lead->id) ?? '#',
        ];
    }

    /**
     * الحصول على تمثيل البريد الإلكتروني للإشعار
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('تذكير: نشاط مجدول - ' . config('app.name'))
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('هذا تذكير بأن لديك نشاط مجدول قريباً:')
            ->line('**النوع:** ' . $this->activity->type_label)
            ->line('**الموضوع:** ' . $this->activity->subject)
            ->when($this->lead, function($mail) {
                return $mail->line('**العميل:** ' . $this->lead->full_name);
            })
            ->line('**الموعد:** ' . $this->scheduledAt->translatedFormat('l, d F Y - h:i A'))
            ->line('**الأولوية:** ' . $this->getPriorityLabel())
            ->action('عرض التفاصيل', route('sales.agent.leads.show', $this->lead->id))
            ->line('شكراً لاستخدامك ' . config('app.name') . '!')
            ->salutation('فريق ' . config('app.name'));
    }

    /**
     * الحصول على تسمية الأولوية
     */
    private function getPriorityLabel(): string
    {
        $labels = [
            'high' => '🔴 عالية',
            'medium' => '🟡 متوسطة',
            'low' => '🟢 منخفضة',
        ];
        
        return $labels[$this->activity->priority ?? 'medium'] ?? 'متوسطة';
    }
}