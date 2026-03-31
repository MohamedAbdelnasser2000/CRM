<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Enrollment;

class NewEnrollmentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $enrollment;

    public function __construct(Enrollment $enrollment)
    {
        $this->enrollment = $enrollment;
    }

    public function via($notifiable): array
    {
        return ['database', 'mail']; // يمكنك تغييرها لـ ['database'] فقط إذا أردت
    }

    // ✅ محتوى الإشعار في قاعدة البيانات (واجهة لوحة التحكم)
    public function toDatabase($notifiable)
    {
            \Log::info('✅ NewEnrollmentNotification v2 is running!');
        $student = $this->enrollment->student;
        $courseInstance = $this->enrollment->courseInstance;
        $course = $courseInstance?->course;

        return [
            'enrollment_id' => $this->enrollment->id,
            'student_id' => $student->id ?? null,
            'student_name' => $student?->name ?? __('Unknown Student'), // لاحظ: استخدمت `name` لأنك لا تملك full_name في fillable
            'course_title_en' => $course?->title_en ?? __('N/A'),
            'course_title_ar' => $course?->title_ar ?? __('غير متوفر'),
            'instance_id' => $courseInstance->id ?? null,
            'enrolled_at' => $this->enrollment->created_at->toDateTimeString(),
            'url' => route('admin.enrollments.show', $this->enrollment->id),
        ];
    }

    // ✅ محتوى البريد الإلكتروني
    public function toMail($notifiable)
    {
        $student = $this->enrollment->student;
        $courseInstance = $this->enrollment->courseInstance;
        $course = $courseInstance?->course;

        $studentName = $student?->name ?? __('Unknown');
        $courseName = app()->getLocale() === 'ar'
            ? ($course?->title_ar ?? $course?->title_en ?? __('N/A'))
            : ($course?->title_en ?? $course?->title_ar ?? __('N/A'));

        return (new MailMessage)
            ->subject(__('New Student Enrollment — :site', ['site' => config('app.name', 'ENSKIPA')]))
            ->greeting(__('Hello :name', ['name' => $notifiable->name]))
            ->line(__('A new student has enrolled in a course.'))
            ->line(__('Student Name: :name', ['name' => $studentName]))
            ->line(__('Course: :course', ['course' => $courseName]))
            ->line(__('Enrollment Time: :time', ['time' => now()->format('Y-m-d H:i:s')]))
            ->action(__('View Enrollment'), url('/admin/enrollments/' . $this->enrollment->id))
            ->salutation(__('Best regards,') . "\n" . config('app.name'));
    }

    public function toArray($notifiable)
    {
        return $this->toDatabase($notifiable);
    }
}