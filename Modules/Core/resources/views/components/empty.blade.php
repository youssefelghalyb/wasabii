@props(['icon' => 'sparkle', 'title' => 'Nothing here yet', 'text' => null])
<div {{ $attributes->class(['empty']) }}>
    <span class="flex size-12 items-center justify-center rounded-full bg-sand text-olive"><x-core::icon :name="$icon" class="size-6" /></span>
    <p class="font-serif text-xl">{{ $title }}</p>
    @if($text)<p class="max-w-sm text-sm text-muted">{{ $text }}</p>@endif
    {{ $slot }}
</div>
