<x-core::layouts.dashboard title="Projects" area="admin">
    <x-core::page-header title="Projects" eyebrow="Delivery">
        <x-slot:actions><a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><x-core::icon name="plus" class="size-4" /> New project</a></x-slot:actions>
    </x-core::page-header>
    <div class="card">
        <form class="flex flex-wrap gap-3 border-b border-line p-4" method="GET">
            <input name="q" value="{{ request('q') }}" placeholder="Search projects…" class="input max-w-xs">
            <select name="status" class="input w-auto" data-autosubmit><option value="">All statuses</option>@foreach(\Modules\Core\Enums\ProjectStatus::options() as $v => $l)<option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>@endforeach</select>
            <select name="client" class="input w-auto" data-autosubmit><option value="">All clients</option>@foreach($clients as $c)<option value="{{ $c->id }}" @selected(request('client') == $c->id)>{{ $c->company }}</option>@endforeach</select>
            <button class="btn btn-soft">Filter</button>
        </form>
        <div class="table-wrap"><table class="table">
            <thead><tr><th>Project</th><th>Client</th><th>Lead</th><th class="min-w-40">Progress</th><th>Due</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($projects as $p)
                <tr>
                    <td><a href="{{ route('admin.projects.show', $p) }}" class="font-semibold hover:text-olive">{{ $p->title }}</a><div class="mt-0.5"><x-core::badge :status="$p->type" /></div></td>
                    <td><a href="{{ route('admin.clients.show', $p->client) }}" class="hover:text-olive">{{ $p->client->company }}</a></td>
                    <td class="text-muted">{{ $p->manager?->name ?? '—' }}</td>
                    <td><div class="flex items-center gap-2"><x-core::progress :value="$p->progress" class="flex-1" /><span class="text-xs font-semibold">{{ $p->progress }}%</span></div></td>
                    <td @class(['text-danger' => $p->isOverdue()])>{{ $p->due_date?->format('M j, Y') ?? '—' }}</td>
                    <td><x-core::badge :status="$p->status" /></td>
                </tr>
            @empty
                <tr><td colspan="6"><x-core::empty icon="folder" title="No projects found" text="Create a project and plan its phases for your client." /></td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="p-4">{{ $projects->links() }}</div>
    </div>
</x-core::layouts.dashboard>
