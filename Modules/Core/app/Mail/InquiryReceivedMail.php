<?php

namespace Modules\Core\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Modules\Core\Models\Inquiry;

class InquiryReceivedMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        $brand = config('core.brand.name');

        return new Envelope(
            subject: "New inquiry from {$this->inquiry->name} ({$this->inquiry->need})",
            replyTo: [$this->inquiry->email],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'core::mail.inquiry-received');
    }
}
