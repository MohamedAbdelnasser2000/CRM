<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use App\Models\Lead;
use App\Models\Student;

class LeadConvertedToStudentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $lead;
    protected $student;
    protected $convertedBy;

    /**
     * Create a new notification instance.
     */
    public function __construct(Lead $lead, Student $student, $convertedBy = null)
    {
        $this->lead = $lead;
        $this->student = $student;
        $this->convertedBy = $convertedBy ?? auth()->user();
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['database', 'broadcast']; // يمكنك إضافة 'mail' إذا أردت إرسال بريد
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(__('New Student Registration'))
            ->greeting(__('Hello :name!', ['name' => $notifiable->name]))
            ->line(__('A new lead has been converted to a student.'))
            ->line(__('Student Name') . ': ' . $this->lead->full_name)
            ->line(__('Student Email') . ': ' . $this->lead->email)
            ->line(__('Student Phone') . ': ' . $this->lead->phone)
            ->line(__('Student ID') . ': ' . $this->student->id)
            ->line(__('Converted By') . ': ' . $this->convertedBy->name)
            ->action(__('View Student Details'), route('admin.students.show', $this->student->id))
            ->line(__('Thank you for using our application!'));
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable)
    {
        return [
            'id' => $this->id,
            'type' => 'lead_converted',
            'lead_id' => $this->lead->id,
            'lead_name' => $this->lead->full_name,
            'lead_email' => $this->lead->email,
            'lead_phone' => $this->lead->phone,
            'student_id' => $this->student->id,
            'student_name' => $this->lead->full_name,
            'converted_by_id' => $this->convertedBy->id,
            'converted_by_name' => $this->convertedBy->name,
            'converted_by_email' => $this->convertedBy->email,
            'message' => __('Lead :name has been converted to a student.', ['name' => $this->lead->full_name]),
            'icon' => 'fa-user-graduate',
            'color' => 'success',
            'url' => route('admin.students.show', $this->student->id),
            'created_at' => now()->toISOString(),
        ];
    }

    /**
     * Get the broadcast representation of the notification.
     */
    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'id' => $this->id,
            'type' => 'lead_converted',
            'lead_id' => $this->lead->id,
            'lead_name' => $this->lead->full_name,
            'student_id' => $this->student->id,
            'student_name' => $this->lead->full_name,
            'converted_by_name' => $this->convertedBy->name,
            'message' => __('Lead :name has been converted to a student.', ['name' => $this->lead->full_name]),
            'icon' => 'fa-user-graduate',
            'color' => 'success',
            'url' => route('admin.students.show', $this->student->id),
            'created_at' => now()->toISOString(),
        ]);
    }
}