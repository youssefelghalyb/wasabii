<x-core::mail.layout :preheader="'Invoice '.$invoice->number.' for '.money($invoice->total).' is due '.$invoice->due_date->format('M j').'.'" title="New invoice">
    <x-core::mail.heading eyebrow="New invoice">Invoice {{ $invoice->number }}</x-core::mail.heading>
    <p style="margin:0 0 6px;">Hi {{ strtok($invoice->client->contact_name, ' ') }}, a new invoice is ready{{ $invoice->project ? ' for '.$invoice->project->title : '' }}.</p>
    <x-core::mail.panel>
        <p style="margin:0 0 4px;font-size:12px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#6a6d64;">Amount due</p>
        <p style="margin:0 0 14px;font-size:40px;line-height:44px;font-family:Georgia,serif;letter-spacing:-1px;">{{ money($invoice->balance) }}</p>
        <x-core::mail.rows :rows="['Invoice' => $invoice->number, 'Issued' => $invoice->issue_date->format('M j, Y'), 'Due date' => $invoice->due_date->format('M j, Y')]" />
    </x-core::mail.panel>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:6px 0 0;">
        @foreach($invoice->items as $item)
        <tr>
            <td style="padding:9px 0;border-bottom:1px solid #ece9df;font-size:14.5px;">{{ $item->description }}<br><span style="color:#6a6d64;font-size:12.5px;">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} × {{ money($item->unit_price) }}</span></td>
            <td align="right" style="padding:9px 0;border-bottom:1px solid #ece9df;font-size:14.5px;font-weight:600;white-space:nowrap;">{{ money($item->amount) }}</td>
        </tr>
        @endforeach
        @if($invoice->tax_amount > 0)
        <tr><td style="padding:9px 0;color:#6a6d64;font-size:14px;">Tax ({{ rtrim(rtrim(number_format($invoice->tax_rate, 2), '0'), '.') }}%)</td><td align="right" style="padding:9px 0;font-size:14px;">{{ money($invoice->tax_amount) }}</td></tr>
        @endif
        <tr><td style="padding:12px 0 0;font-weight:700;">Total</td><td align="right" style="padding:12px 0 0;font-weight:700;font-size:17px;">{{ money($invoice->total) }}</td></tr>
    </table>
    <x-core::mail.button :url="route('client.invoices.show', $invoice)">View invoice</x-core::mail.button>
    @if(config('core.billing.payment_instructions'))
    <p style="margin:18px 0 0;font-size:13.5px;color:#6a6d64;white-space:pre-line;">{{ config('core.billing.payment_instructions') }}</p>
    @endif
</x-core::mail.layout>
