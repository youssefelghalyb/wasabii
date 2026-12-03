@props(['id', 'title'])
<dialog id="{{ $id }}" class="modal" {{ $attributes }}>
    <div class="flex items-center justify-between border-b border-line px-6 py-4">
        <h3 class="font-serif text-2xl tracking-tight">{{ $title }}</h3>
        <button type="button" class="btn btn-soft btn-icon btn-sm" data-modal-close aria-label="Close"><x-core::icon name="x" class="size-4" /></button>
    </div>
    <div class="max-h-[75vh] overflow-y-auto p-6">{{ $slot }}</div>
</dialog>
