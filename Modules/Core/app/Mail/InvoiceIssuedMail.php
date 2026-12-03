<?php

namespace Modules\Core\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Modules\Core\Models\Invoice;

class InvoiceIssuedMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Invoice $invoice) {}

    public function envelope(): Envelope
    {
        $brand = config('core.brand.name');

        return new Envelope(
            subject: "Invoice {$this->invoice->number} from {$brand}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'core::mail.invoice-issued');
    }
}
