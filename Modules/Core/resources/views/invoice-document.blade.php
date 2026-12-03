<article class="card overflow-hidden print:border-0">
    <div class="h-1.5 bg-gradient-to-r from-olive to-lime"></div>
    <div class="p-6 sm:p-10">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <span class="logo-word inline-block rounded bg-forest px-2.5 py-1 text-[22px] leading-none">WASSABII</span>
                <p class="mt-3 whitespace-pre-line text-sm text-muted">{{ config('core.brand.address') }}</p>
            </div>
            <div class="text-right">
                <p class="font-serif text-4xl tracking-tight">Invoice</p>
                <p class="mt-1 font-semibold">{{ $invoice->number }}</p>
                <div class="mt-2"><x-core::badge :status="$invoice->status" /></div>
            </div>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-3">
            <div><p class="eyebrow mb-1">Billed to</p><p class="font-semibold">{{ $invoice->client->company }}</p><p class="text-sm text-muted">{{ $invoice->client->contact_name }}<br>{{ $invoice->client->email }}</p>@if($invoice->client->address)<p class="whitespace-pre-line text-sm text-muted">{{ $invoice->client->address }}</p>@endif</div>
            <div><p class="eyebrow mb-1">Dates</p><p class="text-sm">Issued <b>{{ $invoice->issue_date->format('M j, Y') }}</b><br>Due <b>{{ $invoice->due_date->format('M j, Y') }}</b></p></div>
            <div><p class="eyebrow mb-1">Project</p><p class="text-sm font-semibold">{{ $invoice->project?->title ?? '—' }}</p></div>
        </div>

        <div class="table-wrap mt-10"><table class="table">
            <thead><tr><th class="!px-0">Description</th><th class="text-right">Qty</th><th class="text-right">Unit price</th><th class="text-right !pr-0">Amount</th></tr></thead>
            <tbody>
            @foreach($invoice->items as $item)
                <tr><td class="!px-0">{{ $item->description }}</td><td class="text-right">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }}</td><td class="text-right">{{ money($item->unit_price) }}</td><td class="text-right font-semibold !pr-0">{{ money($item->amount) }}</td></tr>
            @endforeach
            </tbody>
        </table></div>

        <div class="ml-auto mt-6 w-full max-w-xs space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-muted">Subtotal</span><span>{{ money($invoice->subtotal) }}</span></div>
            @if($invoice->tax_amount > 0)<div class="flex justify-between"><span class="text-muted">Tax ({{ rtrim(rtrim(number_format($invoice->tax_rate, 2), '0'), '.') }}%)</span><span>{{ money($invoice->tax_amount) }}</span></div>@endif
            <div class="flex justify-between border-t border-line pt-3 font-serif text-2xl"><span>Total</span><span>{{ money($invoice->total) }}</span></div>
            @if($invoice->amount_paid > 0)<div class="flex justify-between text-olive"><span>Paid</span><span>− {{ money($invoice->amount_paid) }}</span></div>
            <div class="flex justify-between font-semibold"><span>Balance due</span><span>{{ money($invoice->balance) }}</span></div>@endif
        </div>

        @if($invoice->notes)<div class="mt-10 rounded-xl bg-cream p-4 text-sm"><p class="eyebrow mb-1">Notes</p><p class="whitespace-pre-line">{{ $invoice->notes }}</p></div>@endif
        @if(config('core.billing.payment_instructions'))<div class="mt-4 text-sm text-muted"><p class="eyebrow mb-1">How to pay</p><p class="whitespace-pre-line">{{ config('core.billing.payment_instructions') }}</p></div>@endif
    </div>
</article>
