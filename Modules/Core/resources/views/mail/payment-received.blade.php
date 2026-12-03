@php $invoice = $payment->invoice; @endphp
<x-core::mail.layout :preheader="'We received your payment of '.money($payment->amount).'. Thank you!'" title="Payment received">
    <x-core::mail.heading eyebrow="Payment received">Thank you — payment received.</x-core::mail.heading>
    <p style="margin:0 0 6px;">We have recorded your payment against invoice <strong>{{ $invoice->number }}</strong>.</p>
    <x-core::mail.panel>
        <p style="margin:0 0 4px;font-size:12px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#6a6d64;">Amount received</p>
        <p style="margin:0 0 14px;font-size:40px;line-height:44px;font-family:Georgia,serif;letter-spacing:-1px;color:#3a4a28;">{{ money($payment->amount) }}</p>
        <x-core::mail.rows :rows="array_filter([
            'Invoice' => $invoice->number,
            'Date' => $payment->paid_at->format('M j, Y'),
            'Method' => $payment->method->label(),
            'Reference' => $payment->reference,
            'Remaining balance' => money($invoice->balance),
        ])" />
    </x-core::mail.panel>
    <p style="margin:0;">Invoice status: <x-core::mail.pill :tone="$invoice->status->tone()">{{ $invoice->status->label() }}</x-core::mail.pill></p>
    <x-core::mail.button :url="route('client.invoices.show', $invoice)" tone="secondary">View invoice</x-core::mail.button>
</x-core::mail.layout>
