<x-core::layouts.dashboard title="Overview" area="client">
    <x-core::page-header :title="'Hello, '.strtok(auth()->user()->name, ' ').'.'" :eyebrow="auth()->user()->client->company" />

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-core::stat label="Active projects" :value="$active_projects->count()" icon="folder" :href="route('client.projects.index')" />
        <x-core::stat label="Open requests" :value="$open_requests" icon="chat" tone="blue" :href="route('client.requests.index')" hint="Being handled by the team" />
        <x-core::stat label="Balance due" :value="money($outstanding)" icon="receipt" tone="amber" :href="route('client.invoices.index')" />
        <x-core::stat label="Total paid" :value="money($paid_total)" icon="dollar" tone="lime" :href="route('client.payments.index')" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            @forelse($active_projects as $p)
                <a href="{{ route('client.projects.show', $p->slug) }}" class="card card-pad group block transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-ink/5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div><p class="eyebrow mb-1">{{ $p->type->label() }} project</p><h2 class="font-serif text-3xl leading-tight tracking-tight">{{ $p->title }}</h2></div>
                        <x-core::badge :status="$p->status" />
                    </div>
                    <div class="mt-5 flex items-center gap-4"><x-core::progress :value="$p->progress" class="flex-1" /><span class="font-serif text-2xl">{{ $p->progress }}%</span></div>
                    <div class="mt-5 grid grid-cols-2 gap-2 sm:grid-cols-5">
                        @foreach($p->phases as $ph)
                            <div @class(['rounded-lg border px-3 py-2 text-xs', 'border-olive bg-[#e4ecd6] text-olive-dark' => $ph->status->value === 'completed', 'border-olive/50 bg-paper font-semibold' => $ph->status->value === 'in_progress', 'border-line text-muted' => $ph->status->value === 'pending'])><span class="block text-[10px] uppercase tracking-wider opacity-70">{{ $ph->status->label() }}</span>{{ $ph->title }}</div>
                        @endforeach
                    </div>
                    <p class="mt-4 flex items-center gap-1 text-sm font-semibold text-olive">Open project <x-core::icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" /></p>
                </a>
            @empty
                <div class="card"><x-core::empty icon="folder" title="No active projects" text="Your projects will appear here once they are set up." /></div>
            @endforelse
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-head"><h2 class="card-title">Coming up</h2></div>
                <ul class="divide-line">
                    @forelse($upcoming_tasks as $t)
                        <li class="px-6 py-3.5"><p class="font-medium">{{ $t->title }}</p><p @class(['text-xs', 'text-danger font-semibold' => $t->isOverdue(), 'text-muted' => ! $t->isOverdue()])>{{ $t->due_date->format('M j') }} · {{ $t->project->title }}</p></li>
                    @empty
                        <li><x-core::empty icon="calendar" title="Nothing scheduled" /></li>
                    @endforelse
                </ul>
            </div>
            <div class="card">
                <div class="card-head"><h2 class="card-title">Latest updates</h2></div>
                <ul class="divide-line">
                    @forelse($updates as $u)
                        <li class="px-6 py-3.5"><p class="font-semibold">{{ $u->title }}</p><p class="text-xs text-muted">{{ $u->project->title }} · {{ $u->created_at->diffForHumans() }}</p></li>
                    @empty
                        <li><x-core::empty icon="send" title="No updates yet" /></li>
                    @endforelse
                </ul>
            </div>
            @php($unpaid = $invoices->filter(fn ($i) => $i->status->isPayable()))
            @if($unpaid->isNotEmpty())
            <div class="card">
                <div class="card-head"><h2 class="card-title">Invoices due</h2></div>
                <ul class="divide-line">@foreach($unpaid->take(4) as $i)<li><a href="{{ route('client.invoices.show', $i) }}" class="flex items-center justify-between gap-3 px-6 py-3.5 hover:bg-cream/50"><div><p class="font-semibold">{{ $i->number }}</p><p @class(['text-xs', 'text-danger font-semibold' => $i->isPastDue(), 'text-muted' => ! $i->isPastDue()])>Due {{ $i->due_date->format('M j, Y') }}</p></div><div class="text-right"><p class="font-semibold">{{ money($i->balance) }}</p><x-core::badge :status="$i->status" /></div></a></li>@endforeach</ul>
            </div>
            @endif
        </div>
    </div>
</x-core::layouts.dashboard>
