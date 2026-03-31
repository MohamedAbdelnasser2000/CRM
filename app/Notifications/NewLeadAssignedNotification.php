<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Lead;

class NewLeadAssignedNotification extends Notification implements ShouldQueue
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
        $appName = config('app.name', 'Enskipa Training');
        $settings = \App\Models\Settings::first();
        $logoUrl = $settings && $settings->navwebSiteLogo
            ? url('storage/' . $settings->navwebSiteLogo)
            : null;

        return (new MailMessage)
            ->subject('🆕 New Lead Assigned to You')
            ->view('emails.new-lead-assigned', [
                'appName' => $appName,
                'recipientName' => $notifiable->name,
                'studentName' => $this->lead->full_name,
                'courseTitle' => $this->lead->preferredCourse?->title_en ?? 'Not specified',
                'phone' => $this->lead->phone,
                'email' => $this->lead->email,
                'viewUrl' => route('sales.agent.leads.show', $this->lead), // أو أي روت مناسب للـ Agent
                'logoUrl' => $logoUrl,
            ]);
    }

    public function toArray($notifiable): array
    {
        return [
            'lead_id' => $this->lead->id,
            'message' => "You have been assigned a new lead: {$this->lead->full_name}",
            'url' => route('sales.agent.leads.show', $this->lead),
        ];
    }
}