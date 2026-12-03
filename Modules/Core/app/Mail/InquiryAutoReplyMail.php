<?php

namespace Modules\Core\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Modules\Core\Models\Inquiry;

class InquiryAutoReplyMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        $brand = config('core.brand.name');

        return new Envelope(
            subject: "We got your brief — {$brand}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'core::mail.inquiry-auto-reply');
    }
}
