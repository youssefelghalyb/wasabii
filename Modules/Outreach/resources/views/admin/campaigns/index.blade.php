<x-core::layouts.dashboard title="Campaigns" area="admin">
    <x-core::page-header title="Campaigns" eyebrow="AI Outreach">
        <x-slot:actions>
            <a href="{{ route('admin.outreach.campaigns.create') }}" class="btn btn-primary"><x-core::icon name="plus" class="size-4" /> New campaign</a>
        </x-slot:actions>
    </x-core::page-header>
    <x-outreach::admin.banner />
    <x-outreach::admin.subnav active="campaigns" />
    <form method="GET" class="mb-5 flex flex-wrap gap-3">
        <input class="input max-w-xs" name="q" value="{{ request('q') }}" placeholder="Search campaigns…">
        <select class="input max-w-[200px]" name="status" data-autosubmit><option value="">All statuses</option>@foreach($statuses as $v => $l)<option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>@endforeach</select>
    </form>
    <div class="card"><div class="table-wrap"><table class="table">
        <thead><tr><th>Campaign</th><th>Status</th><th>Companies</th><th>Created</th><th></th></tr></thead>
        <tbody>
        @forelse($campaigns as $c)
            <tr><td><a class="font-semibold hover:underline" href="{{ route('admin.outreach.campaigns.show', $c) }}">{{ $c->name }}</a></td><td><x-core::badge :status="$c->status" /></td><td>{{ $c->companies_count }}</td><td class="text-muted">{{ $c->created_at->diffForHumans() }}</td><td class="text-right"><a class="btn btn-soft btn-sm" href="{{ route('admin.outreach.campaigns.show', $c) }}">Open</a></td></tr>
        @empty
            <tr><td colspan="5"><x-core::empty icon="folder" title="No campaigns" text="Create a campaign, then import its companies." /></td></tr>
        @endforelse
        </tbody></table></div></div>
    <div class="mt-5">{{ $campaigns->links() }}</div>
</x-core::layouts.dashboard>
