@props(['title', 'eyebrow' => null, 'back' => null])
<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div class="min-w-0">
        @if($back)<a href="{{ $back }}" class="mb-3 inline-flex items-center gap-1.5 text-[13px] font-semibold text-muted hover:text-ink"><x-core::icon name="arrow-left" class="size-4" /> Back</a>@endif
        @if($eyebrow)<p class="eyebrow mb-2">{{ $eyebrow }}</p>@endif
        <h1 class="page-title">{{ $title }}</h1>
    </div>
    @if(isset($actions))<div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>@endif
</div>
