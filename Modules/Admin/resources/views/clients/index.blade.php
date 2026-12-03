<x-core::layouts.dashboard title="Clients" area="admin">
    <x-core::page-header title="Clients" eyebrow="Relationships">
        <x-slot:actions><a href="{{ route('admin.clients.create') }}" class="btn btn-primary"><x-core::icon name="plus" class="size-4" /> New client</a></x-slot:actions>
    </x-core::page-header>
    <div class="card">
        <form class="flex flex-wrap gap-3 border-b border-line p-4" method="GET">
            <input name="q" value="{{ request('q') }}" placeholder="Search company, contact or email…" class="input max-w-xs">
            <select name="status" class="input w-auto" data-autosubmit><option value="">All statuses</option>@foreach(\Modules\Core\Enums\ClientStatus::options() as $v => $l)<option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>@endforeach</select>
            <button class="btn btn-soft">Search</button>
        </form>
        <div class="table-wrap"><table class="table">
            <thead><tr><th>Client</th><th>Service</th><th>Projects</th><th>Portal logins</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($clients as $c)
                <tr>
                    <td><a href="{{ route('admin.clients.show', $c) }}" class="flex items-center gap-3"><x-core::avatar :name="$c->company" /><span><b class="block">{{ $c->company }}</b><span class="text-xs text-muted">{{ $c->contact_name }} · {{ $c->email }}</span></span></a></td>
                    <td><x-core::badge :status="$c->service_type" /></td>
                    <td>{{ $c->projects_count }}</td>
                    <td>{{ $c->users_count }}</td>
                    <td><x-core::badge :status="$c->status" /></td>
                    <td class="text-right"><a href="{{ route('admin.clients.show', $c) }}" class="btn btn-soft btn-sm">Open</a></td>
                </tr>
            @empty
                <tr><td colspan="6"><x-core::empty icon="users" title="No clients found" text="Add your first client to open their dashboard." /></td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="p-4">{{ $clients->links() }}</div>
    </div>
</x-core::layouts.dashboard>
