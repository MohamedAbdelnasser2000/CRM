<?php

namespace App\Mail;

use App\Models\PaymentReceiptEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $receipt;
    public $student;
    public $installment;
    public $course;
    public $receiptData;

    public function __construct(PaymentReceiptEmail $receipt)
    {
        $this->receipt = $receipt;
        $this->student = $receipt->student;
        $this->installment = $receipt->installment;
        $this->course = $receipt->installment?->financialPlan?->enrollment?->courseInstance?->course;
        
        $this->receiptData = [
            'receipt_number' => $receipt->receipt_number,
            'amount' => $receipt->receipt_amount,
            'payment_date' => $receipt->sent_at,
            'payment_method' => $receipt->meta_data['payment_method'] ?? 'نقدي',
            'student_name' => $receipt->student->lead->full_name ?? 'عميلنا العزيز',
            'course_name' => $this->course?->title_ar ?? 'كورس',
            'installment_number' => $receipt->installment?->installment_number ?? '-',
            'company_name' => config('app.name', 'إنسكيبا'),
            'company_phone' => '01011880064',
            'company_email' => 'support@enskipa.com',
            'company_address' => 'القاهرة، مصر',
        ];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->receipt->subject ?? 'إيصال دفع - ' . $this->receiptData['company_name'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-receipt',
            with: [
                'receipt' => $this->receiptData,
                'student' => $this->student,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}