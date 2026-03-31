<?php

namespace App\Mail;

use App\Models\PaymentReminder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $reminder;
    public $student;
    public $messageContent;

    /**
     * Create a new message instance.
     */
    public function __construct(PaymentReminder $reminder)
    {
        $this->reminder = $reminder;
        $this->student = $reminder->student;
        $this->messageContent = $reminder->message;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->reminder->subject ?? 'تذكير دفع - إنسكيبا',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-reminder',
            with: [
                'reminder' => $this->reminder,
                'student' => $this->student,
                'messageContent' => $this->messageContent,
                'studentName' => $this->student->lead->full_name ?? 'عزيزي العميل',
                'supportPhone' => '01011880064',
                'supportEmail' => 'support@enskipa.com',
                'companyName' => 'إنسكيبا',
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}