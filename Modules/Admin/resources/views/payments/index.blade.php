<x-core::layouts.dashboard title="Payments" area="admin">
    <x-core::page-header title="Payments" eyebrow="Billing"><x-slot:actions><span class="rounded-xl border border-line bg-paper px-4 py-2 text-sm text-muted">Total received <b class="ml-1 font-serif text-xl text-ink">{{ money($total) }}</b></span></x-slot:actions></x-core::page-header>
    <div class="card">
        <div class="table-wrap"><table class="table">
            <thead><tr><th>Date</th><th>Client</th><th>Invoice</th><th>Method</th><th>Reference</th><th class="text-right">Amount</th></tr></thead>
            <tbody>
            @forelse($payments as $p)
                <tr><td>{{ $p->paid_at->format('M j, Y') }}</td><td>{{ $p->invoice->client->company }}</td><td><a class="link" href="{{ route('admin.invoices.show', $p->invoice) }}">{{ $p->invoice->number }}</a></td><td>{{ $p->method->label() }}</td><td class="text-muted">{{ $p->reference ?: '—' }}</td><td class="text-right font-semibold">{{ money($p->amount) }}</td></tr>
            @empty
                <tr><td colspan="6"><x-core::empty icon="card" title="No payments yet" /></td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="p-4">{{ $payments->links() }}</div>
    </div>
</x-core::layouts.dashboard>
