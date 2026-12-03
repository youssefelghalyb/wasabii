<?php

namespace Modules\Core\Services;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Modules\Core\Enums\InvoiceStatus;
use Modules\Core\Mail\PaymentReceivedMail;
use Modules\Core\Models\Invoice;
use Modules\Core\Models\Payment;

class PaymentService extends Service
{
    public function __construct(private InvoiceService $invoices, private NotificationRecipients $recipients) {}

    public function record(Invoice $invoice, User $by, array $data, bool $sendReceipt = true): Payment
    {
        abort_if($invoice->status === InvoiceStatus::Cancelled, 422, 'This invoice is cancelled.');

        $payment = $this->transaction(function () use ($invoice, $by, $data) {
            if ($invoice->status === InvoiceStatus::Draft) {
                $invoice->forceFill(['status' => InvoiceStatus::Sent])->save();
            }

            $payment = $invoice->payments()->create($data + ['recorded_by' => $by->id]);
            $this->invoices->refreshStatus($invoice);
            $invoice->logActivity('Payment of '.money($payment->amount).' recorded', $by->id);

            return $payment;
        });

        if ($sendReceipt) {
            Mail::to($this->recipients->client($invoice->client))->send(new PaymentReceivedMail($payment->load('invoice')));
        }

        return $payment;
    }

    public function delete(Payment $payment): void
    {
        $invoice = $payment->invoice;
        $payment->delete();
        $this->invoices->refreshStatus($invoice->refresh());
    }
}
