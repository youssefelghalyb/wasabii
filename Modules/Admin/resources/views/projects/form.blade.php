<x-core::layouts.dashboard :title="$isNew ? 'New project' : 'Edit project'" area="admin">
    <x-core::page-header :title="$isNew ? 'New project' : 'Edit '.$project->title" eyebrow="Projects" :back="$isNew ? route('admin.projects.index') : route('admin.projects.show', $project)" />
    <form method="POST" action="{{ $isNew ? route('admin.projects.store') : route('admin.projects.update', $project) }}" class="grid gap-6 lg:grid-cols-3">
        @csrf @unless($isNew) @method('PUT') @endunless
        <div class="card card-pad space-y-5 lg:col-span-2">
            <x-core::field name="title" label="Project title"><input id="title" name="title" class="input" required value="{{ old('title', $project->title) }}"></x-core::field>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-core::field name="client_id" label="Client"><select id="client_id" name="client_id" class="input" required><option value="">Select client…</option>@foreach($clients as $c)<option value="{{ $c->id }}" @selected(old('client_id', $project->client_id) == $c->id)>{{ $c->company }}</option>@endforeach</select></x-core::field>
                <x-core::field name="manager_id" label="Project lead"><select id="manager_id" name="manager_id" class="input"><option value="">Unassigned</option>@foreach($staff as $s)<option value="{{ $s->id }}" @selected(old('manager_id', $project->manager_id) == $s->id)>{{ $s->name }}</option>@endforeach</select></x-core::field>
            </div>
            <x-core::field name="description" label="Scope & description" hint="Shown to the client on their project page."><textarea id="description" name="description" class="input" rows="6">{{ old('description', $project->description) }}</textarea></x-core::field>
        </div>
        <div class="space-y-6">
            <div class="card card-pad space-y-5">
                <x-core::field name="type" label="Type"><select id="type" name="type" class="input">@foreach(['software' => 'Software', 'studio' => 'Studio'] as $v => $l)<option value="{{ $v }}" @selected(old('type', $project->type?->value ?? $project->type) === $v)>{{ $l }}</option>@endforeach</select></x-core::field>
                <x-core::field name="status" label="Status"><select id="status" name="status" class="input">@foreach(\Modules\Core\Enums\ProjectStatus::options() as $v => $l)<option value="{{ $v }}" @selected(old('status', $project->status?->value ?? $project->status) === $v)>{{ $l }}</option>@endforeach</select></x-core::field>
                <x-core::field name="budget" :label="'Budget ('.config('core.currency.code').')'"><input id="budget" name="budget" type="number" step="0.01" min="0" class="input" value="{{ old('budget', $project->budget) }}"></x-core::field>
                <div class="grid grid-cols-2 gap-3">
                    <x-core::field name="start_date" label="Start"><input id="start_date" name="start_date" type="date" class="input" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}"></x-core::field>
                    <x-core::field name="due_date" label="Target date"><input id="due_date" name="due_date" type="date" class="input" value="{{ old('due_date', $project->due_date?->format('Y-m-d')) }}"></x-core::field>
                </div>
            </div>
            @if($isNew)
            <div class="card card-pad space-y-4">
                <label class="flex cursor-pointer items-start gap-3"><input type="checkbox" name="use_template" value="1" class="check mt-1" @checked(old('use_template', true))><span><b class="block">Start with a phase template</b><span class="text-sm text-muted">Adds the standard 5 phases for the project type. You can edit them after.</span></span></label>
                <label class="flex cursor-pointer items-start gap-3"><input type="checkbox" name="notify_client" value="1" class="check mt-1" @checked(old('notify_client', true))><span><b class="block">Email the client</b><span class="text-sm text-muted">Let them know their project is set up in the dashboard.</span></span></label>
            </div>
            @endif
            <button class="btn btn-primary w-full py-3">{{ $isNew ? 'Create project' : 'Save changes' }}</button>
        </div>
    </form>
</x-core::layouts.dashboard>
