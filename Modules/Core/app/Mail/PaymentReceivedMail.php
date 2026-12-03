<?php

namespace Modules\Core\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Modules\Core\Models\Payment;

class PaymentReceivedMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Payment $payment) {}

    public function envelope(): Envelope
    {
        $brand = config('core.brand.name');

        return new Envelope(
            subject: "Payment received — thank you ({$this->payment->invoice->number})",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'core::mail.payment-received');
    }
}
