@php($open = $project->changeRequests->whereIn('status', [\Modules\Core\Enums\ChangeRequestStatus::Pending, \Modules\Core\Enums\ChangeRequestStatus::Approved, \Modules\Core\Enums\ChangeRequestStatus::InProgress])->count())
<x-core::layouts.dashboard :title="$project->title" area="client">
    <x-core::page-header :title="$project->title" :eyebrow="$project->type->label().' project'" :back="route('client.projects.index')">
        <x-slot:actions><button class="btn btn-primary" data-modal-open="req-modal"><x-core::icon name="plus" class="size-4" /> Request an update or change</button></x-slot:actions>
    </x-core::page-header>

    <div class="card card-pad mb-6">
        <div class="flex flex-wrap items-center gap-x-8 gap-y-4">
            <div class="min-w-48 flex-1"><div class="mb-2 flex items-center justify-between text-sm"><span class="font-semibold">Progress</span><span class="font-serif text-3xl">{{ $project->progress }}%</span></div><x-core::progress :value="$project->progress" class="!h-3" /></div>
            <dl class="flex flex-wrap gap-x-8 gap-y-3 text-sm">
                <div><dt class="text-muted">Status</dt><dd><x-core::badge :status="$project->status" /></dd></div>
                <div><dt class="text-muted">Project lead</dt><dd class="font-semibold">{{ $project->manager?->name ?? '—' }}</dd></div>
                <div><dt class="text-muted">Started</dt><dd class="font-semibold">{{ $project->start_date?->format('M j, Y') ?? '—' }}</dd></div>
                <div><dt class="text-muted">Target date</dt><dd class="font-semibold">{{ $project->due_date?->format('M j, Y') ?? 'TBC' }}</dd></div>
            </dl>
        </div>
        @if($project->description)<p class="prose-plain mt-5 border-t border-line pt-4 text-muted">{{ $project->description }}</p>@endif
    </div>

    <div>
        <div class="tabs mb-6 w-full sm:w-fit" data-tabs data-default="plan">
            <button type="button" class="tab" data-tab="plan">The plan</button>
            <button type="button" class="tab" data-tab="updates">Updates</button>
            <button type="button" class="tab" data-tab="requests">My requests @if($open)<span class="ml-1 rounded-full bg-amber px-1.5 text-[11px] text-white">{{ $open }}</span>@endif</button>
            <button type="button" class="tab" data-tab="billing">Invoices</button>
        </div>

        <section data-panel="plan" class="space-y-4">
            @forelse($project->phases as $phase)
                <div class="card overflow-hidden">
                    <div class="flex flex-wrap items-center gap-4 px-5 py-4 {{ $phase->status->value === 'completed' ? 'bg-[#e4ecd6]/60' : 'bg-cream/50' }}">
                        <span @class(['flex size-10 shrink-0 items-center justify-center rounded-full font-serif text-lg', 'bg-olive text-white' => $phase->status->value === 'completed', 'border-2 border-olive text-olive' => $phase->status->value === 'in_progress', 'border border-line text-muted' => $phase->status->value === 'pending'])>@if($phase->status->value === 'completed')<x-core::icon name="check" class="size-5" />@else{{ $loop->iteration }}@endif</span>
                        <div class="min-w-0 flex-1"><h3 class="font-serif text-xl leading-tight">{{ $phase->title }}</h3>@if($phase->description)<p class="text-sm text-muted">{{ $phase->description }}</p>@endif</div>
                        <div class="text-right"><x-core::badge :status="$phase->status" />@if($phase->start_date)<p class="mt-1 text-xs text-muted">{{ $phase->start_date->format('M j') }} → {{ $phase->end_date?->format('M j') ?? '…' }}</p>@endif</div>
                    </div>
                    @if($phase->tasks->isNotEmpty())
                    <ul class="divide-line">
                        @foreach($phase->tasks as $t)
                            <li class="flex items-center gap-3 px-5 py-3">
                                <span @class(['flex size-5 shrink-0 items-center justify-center rounded-md border-2', 'border-olive bg-olive text-white' => $t->status->value === 'done', 'border-line' => $t->status->value !== 'done'])>@if($t->status->value === 'done')<x-core::icon name="check" class="size-3.5" />@endif</span>
                                <span @class(['flex-1', 'text-muted line-through' => $t->status->value === 'done'])>{{ $t->title }}</span>
                                @if($t->due_date && $t->status->value !== 'done')<span @class(['text-xs', 'text-danger font-semibold' => $t->isOverdue(), 'text-muted' => ! $t->isOverdue()])>{{ $t->due_date->format('M j') }}</span>@endif
                                <x-core::badge :status="$t->status" />
                            </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
            @empty
                <div class="card"><x-core::empty icon="tasks" title="The plan is being prepared" text="Phases and tasks will appear here as soon as the team publishes the plan." /></div>
            @endforelse
        </section>

        <section data-panel="updates" class="space-y-4" hidden>
            @forelse($project->updates as $u)
                <article class="card card-pad"><div class="flex items-center justify-between gap-3"><h4 class="font-serif text-xl">{{ $u->title }}</h4><span class="text-xs text-muted">{{ $u->created_at->format('M j, Y') }}</span></div>@if($u->body)<p class="prose-plain mt-2 text-muted">{{ $u->body }}</p>@endif<p class="mt-3 text-xs text-muted">Posted by {{ $u->author?->name ?? 'the team' }}</p></article>
            @empty
                <div class="card"><x-core::empty icon="send" title="No updates yet" text="We will post progress updates here." /></div>
            @endforelse
        </section>

        <section data-panel="requests" class="space-y-4" hidden>
            @forelse($project->changeRequests as $r)
                <a href="{{ route('client.requests.show', $r) }}" class="card card-pad block transition hover:shadow-lg hover:shadow-ink/5">
                    <div class="flex flex-wrap items-center gap-2"><x-core::badge :status="$r->type" /><x-core::badge :status="$r->status" /><span class="ml-auto text-xs text-muted">{{ $r->created_at->format('M j, Y') }}</span></div>
                    <h4 class="mt-2 font-serif text-xl">{{ $r->title }}</h4><p class="line-clamp-2 text-sm text-muted">{{ $r->description }}</p>
                </a>
            @empty
                <div class="card"><x-core::empty icon="chat" title="No requests yet" text="Need an update or a change? Send us a request."><button class="btn btn-primary btn-sm mt-2" data-modal-open="req-modal">New request</button></x-core::empty></div>
            @endforelse
        </section>

        <section data-panel="billing" hidden>
            <div class="card"><div class="table-wrap"><table class="table"><tbody>
                @forelse($project->invoices as $inv)
                    <tr><td><a class="link" href="{{ route('client.invoices.show', $inv) }}">{{ $inv->number }}</a></td><td class="text-muted">Due {{ $inv->due_date->format('M j, Y') }}</td><td class="font-semibold">{{ money($inv->total) }}</td><td><x-core::badge :status="$inv->status" /></td></tr>
                @empty
                    <tr><td><x-core::empty icon="receipt" title="No invoices for this project" /></td></tr>
                @endforelse
            </tbody></table></div></div>
        </section>
    </div>

    @include('client::requests.modal', ['project' => $project])
</x-core::layouts.dashboard>
