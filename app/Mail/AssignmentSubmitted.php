<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Staff;
use App\Models\LectureStudentTracking;
use App\Models\Lecture;

class AssignmentSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public $instructor;
    public $tracking;
    public $lecture;

    public function __construct(Staff $instructor, LectureStudentTracking $tracking, Lecture $lecture)
    {
        $this->instructor = $instructor;
        $this->tracking = $tracking;
        $this->lecture = $lecture;
    }

    public function build()
    {
        return $this->subject('تسليم واجب جديد: ' . $this->lecture->title)
                    ->view('emails.assignment_submitted');
    }
}