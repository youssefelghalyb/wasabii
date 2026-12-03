<x-core::layouts.dashboard title="Invoices" area="client">
    <x-core::page-header title="Invoices" eyebrow="Billing" />
    <div class="mb-6 grid gap-4 sm:grid-cols-2"><x-core::stat label="Balance due" :value="money($outstanding)" icon="receipt" tone="amber" /><x-core::stat label="Total paid" :value="money($paid)" icon="dollar" tone="lime" /></div>
    <div class="card"><div class="table-wrap"><table class="table">
        <thead><tr><th>Invoice</th><th>Project</th><th>Due</th><th class="text-right">Total</th><th class="text-right">Balance</th><th>Status</th></tr></thead><tbody>
        @forelse($invoices as $i)
            <tr><td><a href="{{ route('client.invoices.show', $i) }}" class="font-semibold hover:text-olive">{{ $i->number }}</a></td><td class="text-muted">{{ $i->project?->title ?? '—' }}</td><td @class(['text-danger font-semibold' => $i->isPastDue()])>{{ $i->due_date->format('M j, Y') }}</td><td class="text-right font-semibold">{{ money($i->total) }}</td><td class="text-right">{{ money($i->balance) }}</td><td><x-core::badge :status="$i->status" /></td></tr>
        @empty
            <tr><td colspan="6"><x-core::empty icon="receipt" title="No invoices yet" /></td></tr>
        @endforelse
    </tbody></table></div></div>
</x-core::layouts.dashboard>
