@php $late = $invoice->due_date->isPast(); @endphp
<x-core::mail.layout :preheader="'A friendly reminder about invoice '.$invoice->number" title="Payment reminder">
    <x-core::mail.heading eyebrow="Payment reminder">{{ $late ? 'Invoice '.$invoice->number.' is overdue.' : 'A friendly reminder.' }}</x-core::mail.heading>
    <p style="margin:0 0 6px;">Hi {{ strtok($invoice->client->contact_name, ' ') }}, this is a gentle reminder that invoice <strong>{{ $invoice->number }}</strong> {{ $late ? 'was due on '.$invoice->due_date->format('M j, Y').'.' : 'is due on '.$invoice->due_date->format('M j, Y').'.' }} If you have already paid, thank you — please ignore this note.</p>
    <x-core::mail.panel>
        <p style="margin:0 0 4px;font-size:12px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#6a6d64;">Balance outstanding</p>
        <p style="margin:0;font-size:40px;line-height:44px;font-family:Georgia,serif;letter-spacing:-1px;">{{ money($invoice->balance) }}</p>
    </x-core::mail.panel>
    <x-core::mail.button :url="route('client.invoices.show', $invoice)">View invoice</x-core::mail.button>
    @if(config('core.billing.payment_instructions'))
    <p style="margin:18px 0 0;font-size:13.5px;color:#6a6d64;white-space:pre-line;">{{ config('core.billing.payment_instructions') }}</p>
    @endif
</x-core::mail.layout>
