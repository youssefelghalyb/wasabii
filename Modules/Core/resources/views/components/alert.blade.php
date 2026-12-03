@props(['type' => 'success'])
@php
    $map = ['success' => 'border-olive/30 bg-[#e4ecd6] text-olive-dark', 'error' => 'border-danger/30 bg-[#f8dcd6] text-[#8a2b1c]', 'info' => 'border-sky/30 bg-[#dbe7f5] text-[#25507f]'];
@endphp
<div {{ $attributes->class(['flex items-start gap-3 rounded-xl border px-4 py-3 text-sm font-medium', $map[$type] ?? $map['info']]) }} role="status">
    <x-core::icon :name="$type === 'error' ? 'alert' : 'check'" class="mt-0.5 size-4 shrink-0" />
    <div>{{ $slot }}</div>
</div>
