@php($editing = $invoice->exists)
<x-core::layouts.dashboard :title="$editing ? 'Edit invoice' : 'New invoice'" area="admin">
    <x-core::page-header :title="$editing ? 'Edit '.$invoice->number : 'New invoice'" eyebrow="Billing" :back="$editing ? route('admin.invoices.show', $invoice) : route('admin.invoices.index')" />
    <form method="POST" action="{{ $editing ? route('admin.invoices.update', $invoice) : route('admin.invoices.store') }}" class="grid gap-6 lg:grid-cols-3">
        @csrf @if($editing) @method('PUT') @endif
        <div class="space-y-6 lg:col-span-2">
            <div class="card card-pad grid gap-5 sm:grid-cols-2">
                <x-core::field name="client_id" label="Client"><select id="client_id" name="client_id" class="input" required><option value="">Select client…</option>@foreach($clients as $c)<option value="{{ $c->id }}" @selected(old('client_id', $invoice->client_id) == $c->id)>{{ $c->company }}</option>@endforeach</select></x-core::field>
                <x-core::field name="project_id" label="Project (optional)"><select id="project_id" name="project_id" class="input"><option value="">No project</option>@foreach($projects as $p)<option value="{{ $p->id }}" @selected(old('project_id', $invoice->project_id) == $p->id)>{{ $p->title }}</option>@endforeach</select></x-core::field>
                <x-core::field name="issue_date" label="Issue date"><input id="issue_date" name="issue_date" type="date" class="input" required value="{{ old('issue_date', $invoice->issue_date?->format('Y-m-d')) }}"></x-core::field>
                <x-core::field name="due_date" label="Due date"><input id="due_date" name="due_date" type="date" class="input" required value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}"></x-core::field>
            </div>

            <div class="card" data-items>
                <div class="card-head"><h2 class="card-title">Line items</h2><button type="button" class="btn btn-soft btn-sm" data-add-item><x-core::icon name="plus" class="size-4" /> Add line</button></div>
                @error('items')<p class="error px-6 pt-3">{{ $message }}</p>@enderror
                <div class="hidden grid-cols-[1fr_90px_120px_110px_36px] gap-3 px-6 pt-4 text-[11px] font-semibold uppercase tracking-[.12em] text-muted sm:grid"><span>Description</span><span>Qty</span><span>Unit price</span><span class="text-right">Amount</span><span></span></div>
                <div data-items-body class="space-y-3 p-6 pt-3">
                    @foreach(old('items', $items) as $i => $it)
                        <div data-item-row class="grid items-start gap-3 sm:grid-cols-[1fr_90px_120px_110px_36px]">
                            <input name="items[{{ $i }}][description]" class="input" placeholder="Description" required value="{{ $it['description'] }}">
                            <input name="items[{{ $i }}][quantity]" data-qty type="number" step="0.01" min="0.01" class="input" required value="{{ $it['quantity'] }}">
                            <input name="items[{{ $i }}][unit_price]" data-price type="number" step="0.01" min="0" class="input" required placeholder="0.00" value="{{ $it['unit_price'] }}">
                            <p class="pt-2.5 text-right font-semibold" data-line>0.00</p>
                            <button type="button" class="btn btn-soft btn-icon btn-sm mt-0.5" data-remove-item title="Remove"><x-core::icon name="x" class="size-4" /></button>
                        </div>
                    @endforeach
                </div>
                <template>
                    <div data-item-row class="grid items-start gap-3 sm:grid-cols-[1fr_90px_120px_110px_36px]">
                        <input name="items[__i__][description]" class="input" placeholder="Description" required>
                        <input name="items[__i__][quantity]" data-qty type="number" step="0.01" min="0.01" class="input" required value="1">
                        <input name="items[__i__][unit_price]" data-price type="number" step="0.01" min="0" class="input" required placeholder="0.00">
                        <p class="pt-2.5 text-right font-semibold" data-line>0.00</p>
                        <button type="button" class="btn btn-soft btn-icon btn-sm mt-0.5" data-remove-item title="Remove"><x-core::icon name="x" class="size-4" /></button>
                    </div>
                </template>
                <div class="ml-auto w-full max-w-xs space-y-2 border-t border-line p-6 text-sm">
                    <div class="flex justify-between"><span class="text-muted">Subtotal</span><span data-subtotal>0.00</span></div>
                    <div class="flex justify-between"><span class="text-muted">Tax</span><span data-tax>0.00</span></div>
                    <div class="flex justify-between border-t border-line pt-2 font-serif text-2xl"><span>Total</span><span>{{ config('core.currency.symbol') }}<span data-total>0.00</span></span></div>
                </div>
            </div>
        </div>
        <div class="space-y-6">
            <div class="card card-pad space-y-5">
                <x-core::field name="tax_rate" label="Tax rate (%)"><input id="tax_rate" name="tax_rate" type="number" step="0.01" min="0" max="100" class="input" value="{{ old('tax_rate', $invoice->tax_rate ?? 0) }}"></x-core::field>
                <x-core::field name="notes" label="Notes to client"><textarea id="notes" name="notes" class="input" rows="4" placeholder="Payment terms, thank-you note…">{{ old('notes', $invoice->notes) }}</textarea></x-core::field>
            </div>
            <div class="space-y-2">
                @if($editing)
                    <button class="btn btn-primary w-full py-3">Save changes</button>
                @else
                    <button name="action" value="send" class="btn btn-primary w-full py-3"><x-core::icon name="send" class="size-4" /> Save &amp; email to client</button>
                    <button name="action" value="draft" class="btn btn-soft w-full py-3">Save as draft</button>
                @endif
            </div>
        </div>
    </form>
</x-core::layouts.dashboard>
