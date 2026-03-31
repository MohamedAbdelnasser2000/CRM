<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Lead;
use App\Models\LectureStudentTracking;
use App\Models\Lecture;

class AssignmentGraded extends Mailable
{
    use Queueable, SerializesModels;

    public $lead;
    public $tracking;
    public $lecture;

    public function __construct(Lead $lead, LectureStudentTracking $tracking, Lecture $lecture)
    {
        $this->lead = $lead;
        $this->tracking = $tracking;
        $this->lecture = $lecture;
    }

    public function build()
    {
        return $this->subject('تقييم الواجب: ' . $this->lecture->title)
                    ->view('emails.assignment_graded')
                    ->with([
                        'grade' => $this->tracking->assignment_grade,
                        'feedback' => $this->tracking->instructor_feedback,
                    ]);
    }
}