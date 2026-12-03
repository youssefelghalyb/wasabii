<x-core::layouts.dashboard :title="'Invoice '.$invoice->number" area="admin">
    <x-core::page-header :title="'Invoice '.$invoice->number" eyebrow="Billing" :back="route('admin.invoices.index')">
        <x-slot:actions>
            @if($invoice->status->value === 'draft')<form method="POST" action="{{ route('admin.invoices.send', $invoice) }}">@csrf<button class="btn btn-primary"><x-core::icon name="send" class="size-4" /> Send to client</button></form>@endif
            @if($invoice->status->isPayable())
                <button class="btn btn-primary" data-modal-open="pay-modal"><x-core::icon name="card" class="size-4" /> Record payment</button>
                <form method="POST" action="{{ route('admin.invoices.remind', $invoice) }}">@csrf<button class="btn btn-soft"><x-core::icon name="mail" class="size-4" /> Remind</button></form>
            @endif
            <a href="{{ route('admin.invoices.edit', $invoice) }}" class="btn btn-soft"><x-core::icon name="edit" class="size-4" /> Edit</a>
            <button onclick="window.print()" class="btn btn-soft"><x-core::icon name="printer" class="size-4" /> Print</button>
        </x-slot:actions>
    </x-core::page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">@include('core::invoice-document', ['invoice' => $invoice])</div>
        <div class="space-y-6 no-print">
            <div class="card card-pad">
                <p class="text-[13px] font-semibold text-muted">Balance due</p>
                <p class="mt-1 font-serif text-5xl tracking-tight">{{ money($invoice->balance) }}</p>
                <div class="mt-3"><x-core::badge :status="$invoice->status" /></div>
                <x-core::progress :value="$invoice->total > 0 ? $invoice->amount_paid / $invoice->total * 100 : 0" class="mt-5" />
                <p class="mt-2 text-xs text-muted">{{ money($invoice->amount_paid) }} paid of {{ money($invoice->total) }}</p>
            </div>
            <div class="card">
                <div class="card-head"><h2 class="card-title">Payments</h2></div>
                <ul class="divide-line">
                    @forelse($invoice->payments as $p)
                        <li class="flex items-center justify-between gap-3 px-6 py-3.5">
                            <div><p class="font-semibold">{{ money($p->amount) }}</p><p class="text-xs text-muted">{{ $p->paid_at->format('M j, Y') }} · {{ $p->method->label() }} @if($p->reference)· {{ $p->reference }}@endif</p></div>
                            @if(auth()->user()->isAdmin())<form method="POST" action="{{ route('admin.payments.destroy', $p) }}" data-confirm="Remove this payment?">@csrf @method('DELETE')<button class="btn btn-soft btn-icon btn-sm"><x-core::icon name="trash" class="size-4" /></button></form>@endif
                        </li>
                    @empty
                        <li class="px-6 py-6 text-sm text-muted">No payments recorded.</li>
                    @endforelse
                </ul>
            </div>
            @if(! in_array($invoice->status->value, ['cancelled', 'paid']))
                <form method="POST" action="{{ route('admin.invoices.cancel', $invoice) }}" data-confirm="Cancel this invoice?">@csrf<button class="btn btn-danger btn-sm">Cancel invoice</button></form>
            @endif
        </div>
    </div>

    <x-core::modal id="pay-modal" title="Record payment">
        <form method="POST" action="{{ route('admin.invoices.payments.store', $invoice) }}" class="space-y-5">@csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <x-core::field name="amount" label="Amount"><input id="amount" name="amount" type="number" step="0.01" min="0.01" max="{{ $invoice->balance }}" class="input" required value="{{ old('amount', $invoice->balance) }}"></x-core::field>
                <x-core::field name="paid_at" label="Date received"><input id="paid_at" name="paid_at" type="date" class="input" required max="{{ today()->format('Y-m-d') }}" value="{{ old('paid_at', today()->format('Y-m-d')) }}"></x-core::field>
                <x-core::field name="method" label="Method"><select id="method" name="method" class="input">@foreach(\Modules\Core\Enums\PaymentMethod::options() as $v => $l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></x-core::field>
                <x-core::field name="reference" label="Reference"><input id="reference" name="reference" class="input" placeholder="Transaction ID"></x-core::field>
            </div>
            <x-core::field name="note" label="Note"><input id="note" name="note" class="input"></x-core::field>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="send_receipt" value="1" class="check" checked> Email a receipt to the client</label>
            <div class="flex justify-end gap-2"><button type="button" class="btn btn-soft" data-modal-close>Cancel</button><button class="btn btn-primary">Record payment</button></div>
        </form>
    </x-core::modal>
</x-core::layouts.dashboard>
