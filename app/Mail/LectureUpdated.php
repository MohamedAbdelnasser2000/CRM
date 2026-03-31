<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Lead;
use App\Models\Lecture;

class LectureUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $lead;
    public $lecture;
    public $updateType;

    public function __construct(Lead $lead, Lecture $lecture, $updateType)
    {
        $this->lead = $lead;
        $this->lecture = $lecture;
        $this->updateType = $updateType;
    }

    public function build()
    {
        return $this->subject('تحديث المحاضرة: ' . $this->lecture->title)
                    ->view('emails.lecture_updated');
    }
}