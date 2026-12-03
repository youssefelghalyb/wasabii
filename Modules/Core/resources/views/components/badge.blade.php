@props(['tone' => 'neutral', 'status' => null])
@php($tone = $status ? $status->tone() : $tone)
<span {{ $attributes->class(['badge', 'badge-'.$tone]) }}>{{ $status ? $status->label() : $slot }}</span>
