<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\CourseInstance;
use Illuminate\Support\Facades\Storage; 

class NewCourseInstanceCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public CourseInstance $courseInstance)
    {
        //
    }

    // ✅ إرسال عبر قاعدة البيانات + بريد إلكتروني
    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    // ✅ تخزين في قاعدة البيانات (لعرضه في صفحة الإشعارات)
    public function toDatabase($notifiable)
    {
        return [
            'course_instance_id' => $this->courseInstance->id,
            'course_title' => $this->courseInstance->course?->title ?? 'Unknown Course',
            'instructor_name' => $this->courseInstance->instructor?->name ?? 'TBA',
            'start_date' => $this->courseInstance->start_date->format('Y-m-d'),
            'message' => 'تم إنشاء جلسة تدريبية جديدة: ' . ($this->courseInstance->course?->title ?? 'بدون عنوان'),
        ];
    }

    // ✅ إرسال بريد إلكتروني
    public function toMail($notifiable)
    {
        $appName = config('app.name', 'Enskipa Training');
        $courseTitle = $this->courseInstance->course?->title ?? 'Not specified';
        $instructorName = $this->courseInstance->instructor?->name ?? 'To be assigned';
        $startDate = $this->courseInstance->start_date->format('m/d/Y');
        $status = match($this->courseInstance->status) {
            'scheduled' => 'Scheduled',
            'open' => 'Open for registration',
            'full' => 'Full',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'on_hold' => 'On Hold',
            default => 'Unknown'
        };

        $viewUrl = url('/admin/course-instances/' . $this->courseInstance->id);
        $settings = \App\Models\Settings::first();
        $logoUrl = $settings && $settings->navwebSiteLogo
            ? url('storage/' . $settings->navwebSiteLogo)
            : null;
        return (new MailMessage)
            ->subject("🆕 New Training Session - {$courseTitle}")
            ->view('emails.new-course-instance', [
                'appName' => $appName,
                'recipientName' => $notifiable->name,
                'courseTitle' => $courseTitle,
                'instructorName' => $instructorName,
                'startDate' => $startDate,
                'status' => $status,
                'viewUrl' => $viewUrl,
                'logoUrl' => $logoUrl,

            ]);
    }
}