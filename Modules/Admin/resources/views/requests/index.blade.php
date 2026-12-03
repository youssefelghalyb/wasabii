<x-core::layouts.dashboard title="Client requests" area="admin">
    <x-core::page-header title="Client requests" eyebrow="Support" />
    <div class="mb-5 flex flex-wrap gap-2">
        <a href="{{ route('admin.requests.index') }}" @class(['tab border border-line bg-paper', 'active' => ! request('status')])>All</a>
        @foreach(\Modules\Core\Enums\ChangeRequestStatus::options() as $v => $l)<a href="{{ route('admin.requests.index', ['status' => $v]) }}" @class(['tab border border-line bg-paper', 'active' => request('status') === $v])>{{ $l }}</a>@endforeach
    </div>
    <div class="space-y-4">
        @forelse($requests as $r)
            <div><a href="{{ route('admin.projects.show', $r->project) }}#requests" class="mb-1.5 inline-block text-xs font-semibold text-muted hover:text-ink">{{ $r->project->client->company }} · {{ $r->project->title }}</a>@include('admin::requests.card', ['r' => $r])</div>
        @empty
            <div class="card"><x-core::empty icon="chat" title="No requests" text="When clients ask for updates or changes, they land here." /></div>
        @endforelse
    </div>
    <div class="mt-5">{{ $requests->links() }}</div>
</x-core::layouts.dashboard>
