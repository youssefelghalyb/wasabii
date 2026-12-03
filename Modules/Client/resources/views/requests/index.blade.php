<x-core::layouts.dashboard title="Requests" area="client">
    <x-core::page-header title="My requests" eyebrow="Updates & changes">
        <x-slot:actions>
            @if($projects->count() === 1)<button class="btn btn-primary" data-modal-open="req-modal"><x-core::icon name="plus" class="size-4" /> New request</button>@endif
        </x-slot:actions>
    </x-core::page-header>
    @if($projects->count() > 1)<p class="mb-5 text-sm text-muted">To send a new request, open the relevant project and choose “Request an update or change”.</p>@endif
    <div class="space-y-4">
        @forelse($requests as $r)
            <a href="{{ route('client.requests.show', $r) }}" class="card card-pad block transition hover:shadow-lg hover:shadow-ink/5">
                <div class="flex flex-wrap items-center gap-2"><x-core::badge :status="$r->type" /><x-core::badge :status="$r->status" /><span class="text-xs text-muted">{{ $r->project->title }}</span><span class="ml-auto text-xs text-muted">{{ $r->created_at->format('M j, Y') }}</span></div>
                <h4 class="mt-2 font-serif text-xl">{{ $r->title }}</h4>
                @if($r->admin_response)<p class="mt-2 line-clamp-2 border-l-2 border-olive pl-3 text-sm text-muted">{{ $r->admin_response }}</p>@endif
            </a>
        @empty
            <div class="card"><x-core::empty icon="chat" title="No requests yet" text="Open a project to ask for an update or a change." /></div>
        @endforelse
    </div>
    @if($projects->count() === 1)@include('client::requests.modal', ['project' => $projects->first()])@endif
</x-core::layouts.dashboard>
