<x-core::layouts.dashboard title="Website projects" area="admin">
    <x-core::page-header title="Website projects" eyebrow="Public portfolio">
        <x-slot:actions><a href="{{ route('website.projects') }}" target="_blank" class="btn btn-soft"><x-core::icon name="external" class="size-4" /> View page</a><a href="{{ route('admin.showcase.create') }}" class="btn btn-primary"><x-core::icon name="plus" class="size-4" /> Add project</a></x-slot:actions>
    </x-core::page-header>
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($projects as $p)
            <article class="card overflow-hidden">
                <div class="relative aspect-[16/10] bg-forest">
                    @if($p->image_url)<img src="{{ $p->image_url }}" alt="" class="size-full object-cover">
                    @elseif($p->scene && $p->scene !== 'studio')<div class="size-full"><svg class="size-full" viewBox="0 0 800 560" preserveAspectRatio="xMidYMid slice"><use href="#scene-{{ $p->scene }}"/></svg></div>
                    @elseif($p->scene === 'studio')<div class="size-full bg-cover bg-center" style="background-image:url('{{ asset('images/studio.jpg') }}')"></div>
                    @else<div class="flex size-full items-center justify-center text-cream/40"><x-core::icon name="image" class="size-10" /></div>@endif
                    <div class="absolute left-3 top-3 flex gap-1.5"><x-core::badge :tone="$p->category === 'software' ? 'olive' : 'violet'">{{ ucfirst($p->category) }}</x-core::badge>@unless($p->is_published)<x-core::badge tone="amber">Hidden</x-core::badge>@endunless</div>
                </div>
                <div class="p-5"><h3 class="font-serif text-xl">{{ $p->title }}</h3><p class="mt-1 line-clamp-2 text-sm text-muted">{{ $p->summary }}</p>
                    <div class="mt-4 flex gap-2"><a href="{{ route('admin.showcase.edit', $p) }}" class="btn btn-soft btn-sm">Edit</a><form method="POST" action="{{ route('admin.showcase.destroy', $p) }}" data-confirm="Remove from the website?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form></div></div>
            </article>
        @empty
            <div class="card sm:col-span-2 xl:col-span-3"><x-core::empty icon="image" title="No projects on the website" text="Add projects to show them on the public Projects page." /></div>
        @endforelse
    </div>
    @include('website::partials.scenes')
</x-core::layouts.dashboard>
