@php($editing = $member->exists)
<x-core::layouts.dashboard :title="$editing ? 'Edit member' : 'Add member'" area="admin">
    <x-core::page-header :title="$editing ? 'Edit '.$member->name : 'Add team member'" eyebrow="Workspace" :back="route('admin.team.index')" />
    <form method="POST" action="{{ $editing ? route('admin.team.update', $member) : route('admin.team.store') }}" class="card card-pad max-w-2xl space-y-5">
        @csrf @if($editing) @method('PUT') @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <x-core::field name="name" label="Full name"><input id="name" name="name" class="input" required value="{{ old('name', $member->name) }}"></x-core::field>
            <x-core::field name="email" label="Email"><input id="email" name="email" type="email" class="input" required value="{{ old('email', $member->email) }}"></x-core::field>
            <x-core::field name="job_title" label="Job title"><input id="job_title" name="job_title" class="input" value="{{ old('job_title', $member->job_title) }}"></x-core::field>
            <x-core::field name="phone" label="Phone"><input id="phone" name="phone" class="input" value="{{ old('phone', $member->phone) }}"></x-core::field>
            <x-core::field name="role" label="Role" hint="Admins manage team and delete records; team members manage day-to-day work."><select id="role" name="role" class="input"><option value="team" @selected(old('role', $member->role?->value) === 'team')>Team member</option><option value="admin" @selected(old('role', $member->role?->value) === 'admin')>Admin</option></select></x-core::field>
        </div>
        <input type="hidden" name="is_active" value="0"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="check" @checked(old('is_active', $member->is_active))> Account active</label>
        @unless($editing)<p class="rounded-lg bg-cream p-3 text-sm text-muted">They will receive an email with a link to set their password.</p>@endunless
        <button class="btn btn-primary">{{ $editing ? 'Save changes' : 'Add & invite' }}</button>
    </form>
</x-core::layouts.dashboard>
