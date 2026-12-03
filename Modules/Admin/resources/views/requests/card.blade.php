<article class="card card-pad">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2"><x-core::badge :status="$r->type" /><x-core::badge :status="$r->priority" /><x-core::badge :status="$r->status" /></div>
            <h4 class="mt-2 font-serif text-xl leading-tight">{{ $r->title }}</h4>
            <p class="text-xs text-muted">{{ $r->requester?->name ?? 'Client' }} · {{ $r->created_at->format('M j, Y') }}</p>
        </div>
        <button class="btn btn-soft btn-sm" data-modal-open="respond-{{ $r->id }}">{{ $r->status->value === 'pending' ? 'Respond' : 'Update' }}</button>
    </div>
    <p class="prose-plain mt-3 text-[15px] text-muted">{{ $r->description }}</p>
    @if($r->admin_response)<div class="mt-4 rounded-xl border-l-4 border-olive bg-cream p-4 text-sm"><p class="eyebrow mb-1">Our response</p><p class="prose-plain">{{ $r->admin_response }}</p>@if($r->estimated_cost !== null)<p class="mt-2 font-semibold">Estimate: {{ money($r->estimated_cost) }}</p>@endif</div>@endif
    <x-core::modal :id="'respond-'.$r->id" title="Respond to request">
        <form method="POST" action="{{ route('admin.requests.respond', $r) }}" class="space-y-5">@csrf @method('PUT')
            <x-core::field name="status" label="Status"><select name="status" class="input">@foreach(\Modules\Core\Enums\ChangeRequestStatus::options() as $v => $l)<option value="{{ $v }}" @selected($r->status->value === $v)>{{ $l }}</option>@endforeach</select></x-core::field>
            <x-core::field name="admin_response" label="Message to client"><textarea name="admin_response" class="input" rows="4">{{ $r->admin_response }}</textarea></x-core::field>
            <x-core::field name="estimated_cost" :label="'Estimated extra cost ('.config('core.currency.code').')'" hint="Leave empty if there is no extra cost."><input name="estimated_cost" type="number" step="0.01" min="0" class="input" value="{{ $r->estimated_cost }}"></x-core::field>
            <div class="flex justify-end gap-2"><button type="button" class="btn btn-soft" data-modal-close>Cancel</button><button class="btn btn-primary">Save &amp; notify client</button></div>
        </form>
    </x-core::modal>
</article>
