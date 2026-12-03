@props(['label', 'value', 'icon' => 'sparkle', 'hint' => null, 'href' => null, 'tone' => 'olive'])
@php
    $tones = ['olive' => 'bg-[#e4ecd6] text-olive-dark', 'amber' => 'bg-[#fbefcf] text-[#7a5a0b]', 'red' => 'bg-[#f8dcd6] text-[#8a2b1c]', 'blue' => 'bg-[#dbe7f5] text-[#25507f]', 'lime' => 'bg-[#d5fbb3] text-[#2b4a10]'];
@endphp
@php($tag = $href ? 'a' : 'div')
<{{ $tag }} @if($href) href="{{ $href }}" @endif {{ $attributes->class(['card card-pad relative block overflow-hidden', 'transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-ink/5' => $href]) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="text-[13px] font-semibold text-muted">{{ $label }}</p>
        <span class="flex size-9 items-center justify-center rounded-xl {{ $tones[$tone] ?? $tones['olive'] }}"><x-core::icon :name="$icon" class="size-[18px]" /></span>
    </div>
    <p class="mt-3 font-serif text-[38px] leading-none tracking-tight">{{ $value }}</p>
    @if($hint)<p class="mt-2 text-[13px] text-muted">{{ $hint }}</p>@endif
</{{ $tag }}>
