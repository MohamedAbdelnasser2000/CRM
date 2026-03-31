<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Lead;
use App\Models\Lecture;
use App\Models\CourseInstance;

class LectureNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $lead;
    public $lecture;
    public $courseInstance;
    public $customMessage;

    public function __construct(Lead $lead, Lecture $lecture, CourseInstance $courseInstance, $customMessage = null)
    {
        $this->lead = $lead;
        $this->lecture = $lecture;
        $this->courseInstance = $courseInstance;
        $this->customMessage = $customMessage;
    }

    public function build()
    {
        return $this->subject('محاضرة جديدة: ' . $this->lecture->title)
                    ->view('emails.lecture_notification')
                    ->with([
                        'studentName' => $this->lead->full_name,
                        'lectureTitle' => $this->lecture->title,
                        'courseName' => $this->courseInstance->course->title ?? '',
                        'startTime' => $this->lecture->start_time->format('Y-m-d H:i'),
                        'endTime' => $this->lecture->end_time->format('H:i'),
                        'customMessage' => $this->customMessage,
                    ]);
    }
}