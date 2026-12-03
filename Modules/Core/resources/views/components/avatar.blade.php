@props(['name' => '', 'size' => 'size-9', 'dark' => false])
@php($initials = collect(explode(' ', trim($name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode(''))
<span {{ $attributes->class([$size, 'inline-flex shrink-0 items-center justify-center rounded-full font-semibold text-[12px]', $dark ? 'bg-lime text-night' : 'bg-sage text-olive-dark']) }}>{{ $initials ?: '?' }}</span>
