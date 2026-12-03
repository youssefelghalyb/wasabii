<?php

namespace Modules\Core\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Modules\Core\Models\ChangeRequest;

class ChangeRequestRespondedMail extends Mailable
{
    use SerializesModels;

    public function __construct(public ChangeRequest $request) {}

    public function envelope(): Envelope
    {
        $brand = config('core.brand.name');

        return new Envelope(
            subject: "Update on your request: {$this->request->title}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'core::mail.change-request-responded');
    }
}
