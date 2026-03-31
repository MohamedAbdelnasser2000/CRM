<?php
namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewLeadMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Lead $lead)
    {
    }

    public function build()
    {
        return $this
            ->subject('🆕 New Lead Information')
            ->view('emails.new-lead-mail', [
                'lead' => $this->lead
            ]);
    }
}

