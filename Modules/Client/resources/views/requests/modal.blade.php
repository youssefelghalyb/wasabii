<x-core::modal id="req-modal" title="Request an update or change" :data-open-on-error="$errors->hasAny(['title','description','type','priority']) ? '1' : null">
    <form method="POST" action="{{ route('client.projects.requests.store', $project->slug) }}" class="space-y-5">@csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <x-core::field name="type" label="What kind of request?"><select id="type" name="type" class="input">@foreach(\Modules\Core\Enums\ChangeRequestType::cases() as $c)<option value="{{ $c->value }}" @selected(old('type') === $c->value)>{{ $c->label() }}</option>@endforeach</select></x-core::field>
            <x-core::field name="priority" label="How urgent?"><select id="priority" name="priority" class="input">@foreach(\Modules\Core\Enums\TaskPriority::options() as $v => $l)<option value="{{ $v }}" @selected(old('priority', 'medium') === $v)>{{ $l }}</option>@endforeach</select></x-core::field>
        </div>
        <x-core::field name="title" label="Short title"><input id="title" name="title" class="input" required maxlength="180" value="{{ old('title') }}" placeholder="e.g. Add a export button to reports"></x-core::field>
        <x-core::field name="description" label="Describe what you need" hint="The more detail the better — we will reply with an answer and, if needed, an estimate."><textarea id="description" name="description" class="input" rows="5" required>{{ old('description') }}</textarea></x-core::field>
        <div class="flex justify-end gap-2"><button type="button" class="btn btn-soft" data-modal-close>Cancel</button><button class="btn btn-primary">Send request</button></div>
    </form>
</x-core::modal>
