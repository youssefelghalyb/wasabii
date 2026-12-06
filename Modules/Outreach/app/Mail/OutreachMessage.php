<?php

namespace Modules\Outreach\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Modules\Outreach\Models\OutreachEmail;

/**
 * Reusable outreach template. The recipient is NEVER set here; OutreachMailService sets the single
 * (test) recipient. The intended contact is only displayed in the test banner.
 */
class OutreachMessage extends Mailable
{
    public function __construct(public OutreachEmail $email, public string $testRecipient) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '[TEST → '.$this->email->intended_recipient.'] '.$this->email->subject);
    }

    public function content(): Content
    {
        return new Content(view: 'outreach::mail.outreach', with: [
            'email' => $this->email,
            'body' => $this->email->body,
            'intended' => $this->email->intended_recipient,
            'actual' => $this->testRecipient,
            'previewUrl' => $this->email->landingPage?->previewUrl(),
        ]);
    }
}
