<x-core::layouts.dashboard title="Invoices" area="admin">
    <x-core::page-header title="Invoices" eyebrow="Billing">
        <x-slot:actions><a href="{{ route('admin.invoices.create') }}" class="btn btn-primary"><x-core::icon name="plus" class="size-4" /> New invoice</a></x-slot:actions>
    </x-core::page-header>
    <div class="card">
        <form class="flex flex-wrap gap-3 border-b border-line p-4" method="GET">
            <input name="q" value="{{ request('q') }}" placeholder="Invoice number…" class="input max-w-[200px]">
            <select name="status" class="input w-auto" data-autosubmit><option value="">All statuses</option>@foreach(\Modules\Core\Enums\InvoiceStatus::options() as $v => $l)<option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>@endforeach</select>
            <select name="client" class="input w-auto" data-autosubmit><option value="">All clients</option>@foreach($clients as $c)<option value="{{ $c->id }}" @selected(request('client') == $c->id)>{{ $c->company }}</option>@endforeach</select>
            <button class="btn btn-soft">Filter</button>
        </form>
        <div class="table-wrap"><table class="table">
            <thead><tr><th>Invoice</th><th>Client</th><th>Issued</th><th>Due</th><th class="text-right">Total</th><th class="text-right">Balance</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($invoices as $inv)
                <tr>
                    <td><a href="{{ route('admin.invoices.show', $inv) }}" class="font-semibold hover:text-olive">{{ $inv->number }}</a><div class="text-xs text-muted">{{ $inv->project?->title }}</div></td>
                    <td>{{ $inv->client->company }}</td>
                    <td class="text-muted">{{ $inv->issue_date->format('M j, Y') }}</td>
                    <td @class(['text-danger font-semibold' => $inv->isPastDue()])>{{ $inv->due_date->format('M j, Y') }}</td>
                    <td class="text-right font-semibold">{{ money($inv->total) }}</td>
                    <td class="text-right">{{ money($inv->balance) }}</td>
                    <td><x-core::badge :status="$inv->status" /></td>
                </tr>
            @empty
                <tr><td colspan="7"><x-core::empty icon="receipt" title="No invoices found" text="Create an invoice for a client project." /></td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="p-4">{{ $invoices->links() }}</div>
    </div>
</x-core::layouts.dashboard>
