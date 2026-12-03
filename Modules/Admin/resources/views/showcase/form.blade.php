@php($editing = $project->exists)
<x-core::layouts.dashboard :title="$editing ? 'Edit project' : 'Add project'" area="admin">
    <x-core::page-header :title="$editing ? 'Edit '.$project->title : 'Add website project'" eyebrow="Public portfolio" :back="route('admin.showcase.index')" />
    <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.showcase.update', $project) : route('admin.showcase.store') }}" class="grid gap-6 lg:grid-cols-3">
        @csrf @if($editing) @method('PUT') @endif
        <div class="card card-pad space-y-5 lg:col-span-2">
            <x-core::field name="title" label="Title"><input id="title" name="title" class="input" required value="{{ old('title', $project->title) }}"></x-core::field>
            <x-core::field name="summary" label="Short summary" hint="Shown on the card (max 500 characters)."><textarea id="summary" name="summary" class="input" rows="3" required>{{ old('summary', $project->summary) }}</textarea></x-core::field>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-core::field name="client_name" label="Client / label"><input id="client_name" name="client_name" class="input" value="{{ old('client_name', $project->client_name) }}" placeholder="e.g. Acme Logistics"></x-core::field>
                <x-core::field name="url" label="Project link"><input id="url" name="url" type="url" class="input" value="{{ old('url', $project->url) }}" placeholder="https://"></x-core::field>
                <x-core::field name="tags" label="Tags" hint="Comma separated."><input id="tags" name="tags" class="input" value="{{ old('tags', implode(', ', $project->tags ?? [])) }}"></x-core::field>
                <x-core::field name="disclaimer" label="Guardrail note"><input id="disclaimer" name="disclaimer" class="input" value="{{ old('disclaimer', $project->disclaimer) }}" placeholder="e.g. Shown with client approval"></x-core::field>
            </div>
        </div>
        <div class="space-y-6">
            <div class="card card-pad space-y-5">
                <x-core::field name="category" label="Category"><select id="category" name="category" class="input">@foreach(['software' => 'Software', 'studio' => 'Studio'] as $v => $l)<option value="{{ $v }}" @selected(old('category', $project->category) === $v)>{{ $l }}</option>@endforeach</select></x-core::field>
                <x-core::field name="image" label="Cover image" hint="JPG or PNG, max 4MB."><input id="image" name="image" type="file" accept="image/*" class="input"></x-core::field>
                @if($project->image_url)<img src="{{ $project->image_url }}" alt="" class="rounded-lg border border-line">@endif
                <x-core::field name="scene" label="Illustration (if no image)"><select id="scene" name="scene" class="input"><option value="">None</option>@foreach(['app' => 'Mobile app', 'erp' => 'ERP dashboard', 'web' => 'Web portal', 'studio' => 'Studio photo'] as $v => $l)<option value="{{ $v }}" @selected(old('scene', $project->scene) === $v)>{{ $l }}</option>@endforeach</select></x-core::field>
                <x-core::field name="position" label="Order"><input id="position" name="position" type="number" min="0" class="input" value="{{ old('position', $project->position) }}"></x-core::field>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" class="check" @checked(old('is_published', $project->is_published))> Published on the website</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" class="check" @checked(old('is_featured', $project->is_featured))> Feature on the home page</label>
            </div>
            <button class="btn btn-primary w-full py-3">{{ $editing ? 'Save changes' : 'Add project' }}</button>
        </div>
    </form>
</x-core::layouts.dashboard>
