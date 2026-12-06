<x-core::layouts.dashboard title="New campaign" area="admin">
    <x-core::page-header title="New campaign" eyebrow="AI Outreach" :back="route('admin.outreach.campaigns.index')" />
    <form method="POST" action="{{ route('admin.outreach.campaigns.store') }}" class="card card-pad max-w-2xl space-y-5">@csrf
        <x-core::field label="Name" name="name"><input class="input" id="name" name="name" value="{{ old('name') }}" required maxlength="120"></x-core::field>
        <x-core::field label="Description" name="description"><textarea class="input" id="description" name="description" rows="3">{{ old('description') }}</textarea></x-core::field>
        <x-core::field label="Preview link validity (days)" name="preview_days" hint="Public preview links stop working after this many days."><input class="input" type="number" id="preview_days" name="preview_days" min="1" max="365" value="{{ old('preview_days', config('outreach.preview.default_days')) }}"></x-core::field>
        <label class="flex items-start gap-3 text-sm"><input type="checkbox" name="auto_send" value="1" class="mt-1" @checked(old('auto_send'))> <span><b>Auto-send to the test inbox</b><br><span class="text-muted">Off by default. When on, generated emails are approved and delivered to the local test inbox automatically. They are still never sent to the real contact.</span></span></label>
        <button class="btn btn-primary">Create and import companies</button>
    </form>
</x-core::layouts.dashboard>
