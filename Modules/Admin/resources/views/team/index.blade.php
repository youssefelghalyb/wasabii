<x-core::layouts.dashboard title="Team" area="admin">
    <x-core::page-header title="Team" eyebrow="Workspace"><x-slot:actions><a href="{{ route('admin.team.create') }}" class="btn btn-primary"><x-core::icon name="plus" class="size-4" /> Add member</a></x-slot:actions></x-core::page-header>
    <div class="card"><div class="table-wrap"><table class="table"><thead><tr><th>Member</th><th>Role</th><th>Last sign-in</th><th>Status</th><th></th></tr></thead><tbody>
        @foreach($members as $m)
            <tr><td><div class="flex items-center gap-3"><x-core::avatar :name="$m->name" /><span><b class="block">{{ $m->name }}</b><span class="text-xs text-muted">{{ $m->email }} @if($m->job_title)· {{ $m->job_title }}@endif</span></span></div></td>
            <td><x-core::badge :status="$m->role" /></td><td class="text-muted">{{ $m->last_login_at?->diffForHumans() ?? 'Never' }}</td>
            <td>@if($m->is_active)<x-core::badge tone="olive">Active</x-core::badge>@else<x-core::badge tone="red">Disabled</x-core::badge>@endif</td>
            <td class="text-right"><a href="{{ route('admin.team.edit', $m) }}" class="btn btn-soft btn-sm">Edit</a></td></tr>
        @endforeach
    </tbody></table></div></div>
</x-core::layouts.dashboard>
