<x-core::layouts.dashboard :title="'Invoice '.$invoice->number" area="client">
    <x-core::page-header :title="'Invoice '.$invoice->number" eyebrow="Billing" :back="route('client.invoices.index')">
        <x-slot:actions><button onclick="window.print()" class="btn btn-soft"><x-core::icon name="printer" class="size-4" /> Print / save PDF</button></x-slot:actions>
    </x-core::page-header>
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">@include('core::invoice-document', ['invoice' => $invoice])</div>
        <div class="space-y-6 no-print">
            <div class="card card-pad"><p class="text-[13px] font-semibold text-muted">Balance due</p><p class="mt-1 font-serif text-5xl tracking-tight">{{ money($invoice->balance) }}</p><div class="mt-3"><x-core::badge :status="$invoice->status" /></div>
                @if($invoice->status->isPayable())<p class="mt-4 text-sm text-muted">Due {{ $invoice->due_date->format('F j, Y') }}. Payment details are at the bottom of the invoice.</p>@endif</div>
            <div class="card"><div class="card-head"><h2 class="card-title">Payments</h2></div><ul class="divide-line">
                @forelse($invoice->payments as $p)<li class="px-6 py-3.5"><p class="font-semibold">{{ money($p->amount) }}</p><p class="text-xs text-muted">{{ $p->paid_at->format('M j, Y') }} · {{ $p->method->label() }}</p></li>@empty<li class="px-6 py-6 text-sm text-muted">No payments yet.</li>@endforelse
            </ul></div>
        </div>
    </div>
</x-core::layouts.dashboard>
