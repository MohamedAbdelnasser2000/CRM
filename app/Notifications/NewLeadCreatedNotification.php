<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Lead;
use App\Models\Settings;

class NewLeadCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lead $lead)
    {
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $locale = app()->getLocale();
        $courseTitle = $locale === 'ar'
            ? ($this->lead->preferredCourse?->title_ar ?? 'غير محدد')
            : ($this->lead->preferredCourse?->title_en ?? 'Not specified');

        $appName = config('app.name', 'Enskipa Training');
        $recipientName = $notifiable->name;
        $studentName = $this->lead->full_name;
        $email = $this->lead->email;
        $phone = $this->lead->phone;
        $viewUrl = route('sales.manager.leads.show', $this->lead);

        $settings = settings::first();
        $logoUrl = $settings && $settings->navwebSiteLogo
            ? url('storage/' . $settings->navwebSiteLogo)
            : null;

        return (new MailMessage)
            ->subject(__('New Lead Registered'))
            ->view('emails.new-lead-created', [
                'appName' => $appName,
                'recipientName' => $recipientName,
                'courseTitle' => $courseTitle,
                'studentName' => $studentName,
                'email' => $email,
                'phone' => $phone,
                'viewUrl' => $viewUrl,
                'logoUrl' => $logoUrl,
            ]);
    }

    public function toArray($notifiable): array
    {
        $locale = app()->getLocale();
        $courseTitle = $locale === 'ar'
            ? ($this->lead->preferredCourse?->title_ar ?? 'غير محدد')
            : ($this->lead->preferredCourse?->title_en ?? 'Not specified');

        return [
            'lead_id' => $this->lead->id,
            'message' => __('New lead ":name" registered for ":course".', [
                'name' => $this->lead->full_name,
                'course' => $courseTitle,
            ]),
            'url' => route('sales.manager.leads.show', $this->lead),
        ];
    }
}