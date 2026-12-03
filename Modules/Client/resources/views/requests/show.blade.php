<x-core::layouts.dashboard :title="$changeRequest->title" area="client">
    <x-core::page-header :title="$changeRequest->title" eyebrow="Request" :back="route('client.requests.index')" />
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="card card-pad"><div class="mb-3 flex flex-wrap gap-2"><x-core::badge :status="$changeRequest->type" /><x-core::badge :status="$changeRequest->priority" /><x-core::badge :status="$changeRequest->status" /></div>
                <p class="eyebrow mb-1">Your request</p><p class="prose-plain">{{ $changeRequest->description }}</p></div>
            @if($changeRequest->admin_response || $changeRequest->estimated_cost !== null)
            <div class="card card-pad border-olive/40 bg-[#eef3e4]"><p class="eyebrow mb-2">Response from the team</p>
                @if($changeRequest->admin_response)<p class="prose-plain">{{ $changeRequest->admin_response }}</p>@endif
                @if($changeRequest->estimated_cost !== null)<p class="mt-4 font-serif text-3xl">{{ money($changeRequest->estimated_cost) }}<span class="ml-2 font-sans text-sm text-muted">estimated extra cost</span></p>@endif
                @if($changeRequest->responded_at)<p class="mt-3 text-xs text-muted">{{ $changeRequest->responded_at->format('M j, Y · H:i') }}</p>@endif</div>
            @else
            <div class="card"><x-core::empty icon="clock" title="Waiting for our reply" text="We will email you as soon as there is an answer." /></div>
            @endif
        </div>
        <div class="card card-pad h-fit text-sm"><dl class="space-y-3"><div><dt class="text-muted">Project</dt><dd><a class="link" href="{{ route('client.projects.show', $changeRequest->project->slug) }}">{{ $changeRequest->project->title }}</a></dd></div><div><dt class="text-muted">Submitted by</dt><dd class="font-semibold">{{ $changeRequest->requester?->name }}</dd></div><div><dt class="text-muted">Submitted</dt><dd class="font-semibold">{{ $changeRequest->created_at->format('M j, Y') }}</dd></div></dl></div>
    </div>
</x-core::layouts.dashboard>
