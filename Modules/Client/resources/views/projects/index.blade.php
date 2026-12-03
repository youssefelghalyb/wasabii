<x-core::layouts.dashboard title="My projects" area="client">
    <x-core::page-header title="My projects" eyebrow="Delivery" />
    <div class="grid gap-5 md:grid-cols-2">
        @forelse($projects as $p)
            <a href="{{ route('client.projects.show', $p->slug) }}" class="card card-pad block transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-ink/5">
                <div class="flex items-start justify-between gap-3"><div><p class="eyebrow mb-1">{{ $p->type->label() }}</p><h2 class="font-serif text-2xl leading-tight">{{ $p->title }}</h2></div><x-core::badge :status="$p->status" /></div>
                <div class="mt-5 flex items-center gap-3"><x-core::progress :value="$p->progress" class="flex-1" /><b>{{ $p->progress }}%</b></div>
                <p class="mt-3 text-xs text-muted">@if($p->manager)Led by {{ $p->manager->name }} · @endif Target {{ $p->due_date?->format('M j, Y') ?? 'TBC' }}</p>
            </a>
        @empty
            <div class="card md:col-span-2"><x-core::empty icon="folder" title="No projects yet" /></div>
        @endforelse
    </div>
</x-core::layouts.dashboard>
