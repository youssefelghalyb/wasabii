<x-core::layouts.dashboard :title="$company->name.' · Landing page'" area="admin">
    <x-core::page-header :title="$company->name" eyebrow="Landing page concept" :back="route('admin.outreach.companies.show', $company)">
        <x-slot:actions>
            @if($page)
                <a class="btn btn-soft btn-sm" href="{{ route('admin.outreach.pages.compare', $company) }}">Compare with current site</a>
                <form method="POST" action="{{ route('admin.outreach.pages.approve', $company) }}">@csrf<button class="btn btn-lime btn-sm" @disabled($page->status === \Modules\Outreach\Enums\PageStatus::Approved)>{{ $page->status === \Modules\Outreach\Enums\PageStatus::Approved ? 'Approved' : 'Approve page' }}</button></form>
            @endif
            <form method="POST" action="{{ route('admin.outreach.pages.generate', $company) }}" data-confirm="Regenerate the whole page? Manual edits will be replaced. This uses an AI request.">@csrf<button class="btn btn-soft btn-sm">{{ $page ? 'Regenerate page' : 'Generate page' }}</button></form>
        </x-slot:actions>
    </x-core::page-header>
    <x-outreach::admin.banner />

    @if(! $page)
        <div class="card"><x-core::empty icon="image" title="No landing page yet" text="A page is generated from saved research once research completes." /></div>
    @else
    <div class="grid gap-6 xl:grid-cols-5">
        <div class="space-y-4 xl:col-span-3">
            <div data-tabs class="flex gap-2" data-default="desktop">
                <button type="button" class="tab border border-line [&:not(.active)]:bg-paper" data-tab="desktop">Desktop</button>
                <button type="button" class="tab border border-line [&:not(.active)]:bg-paper" data-tab="mobile">Mobile</button>
            </div>
            <div data-panel="desktop" class="card overflow-hidden"><iframe title="Desktop preview" src="{{ route('admin.outreach.pages.render', $company) }}" class="h-[640px] w-full bg-white" sandbox="" loading="lazy"></iframe></div>
            <div data-panel="mobile" class="card mx-auto w-[390px] max-w-full overflow-hidden" hidden><iframe title="Mobile preview" src="{{ route('admin.outreach.pages.render', $company) }}" class="h-[640px] w-full bg-white" sandbox="" loading="lazy"></iframe></div>
        </div>

        <div class="space-y-6 xl:col-span-2">
            <div class="card card-pad text-sm"><h2 class="card-title">Public preview link</h2>
                <p class="mt-2 text-muted">Status: <x-core::badge :status="$page->status" /> · v{{ $page->version }}</p>
                @if($page->isPreviewActive())
                    <div class="mt-3 flex gap-2"><input class="input text-xs" readonly value="{{ $page->previewUrl() }}" onclick="this.select()"><button type="button" class="btn btn-soft btn-sm" data-copy="{{ $page->previewUrl() }}">Copy</button></div>
                    <p class="mt-2 text-muted">{{ $page->preview_views }} view(s) · {{ $page->last_viewed_at ? 'last '.$page->last_viewed_at->diffForHumans() : 'not opened yet' }} · expires {{ $page->preview_expires_at?->format('M j, Y') ?? 'never' }}</p>
                @else
                    <p class="mt-2 text-[#8a2b1c]">{{ $page->preview_token ? 'Link revoked or expired.' : 'No link issued yet.' }}</p>
                @endif
                <div class="mt-3 flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('admin.outreach.pages.link', [$company, 'issue']) }}" data-confirm="Issue a new link? The old link will stop working.">@csrf<button class="btn btn-soft btn-sm">{{ $page->preview_token ? 'Regenerate link' : 'Create link' }}</button></form>
                    @if($page->isPreviewActive())
                        <form method="POST" action="{{ route('admin.outreach.pages.link', [$company, 'revoke']) }}">@csrf<button class="btn btn-danger btn-sm">Revoke</button></form>
                        <form method="POST" action="{{ route('admin.outreach.pages.link', [$company, 'extend']) }}" class="flex gap-1">@csrf<input class="input w-20 py-1" type="number" name="days" value="30" min="1" max="365" aria-label="Days"><button class="btn btn-soft btn-sm">Extend</button></form>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('admin.outreach.pages.update', $company) }}" class="card card-pad space-y-4 text-sm">@csrf @method('PUT')
                <h2 class="card-title">Edit content</h2>
                <div class="grid grid-cols-2 gap-3">
                    <x-core::field label="Primary colour" name="brand.primary"><input class="input h-10 p-1" type="color" name="brand[primary]" value="{{ $config['brand']['primary'] }}"></x-core::field>
                    <x-core::field label="Accent colour" name="brand.accent"><input class="input h-10 p-1" type="color" name="brand[accent]" value="{{ $config['brand']['accent'] }}"></x-core::field>
                    <x-core::field label="Typography" name="brand.font"><select class="input" name="brand[font]">@foreach(\Modules\Outreach\Services\LandingConfigValidator::FONTS as $f)<option value="{{ $f }}" @selected($config['brand']['font'] === $f)>{{ ucfirst($f) }}</option>@endforeach</select></x-core::field>
                    <x-core::field label="Logo URL (https)" name="brand.logo_url"><input class="input" name="brand[logo_url]" value="{{ old('brand.logo_url', $config['brand']['logo_url']) }}"></x-core::field>
                </div>
                <x-core::field label="Tagline" name="brand.tagline"><input class="input" name="brand[tagline]" value="{{ old('brand.tagline', $config['brand']['tagline']) }}"></x-core::field>
                <x-core::field label="SEO title" name="seo.title"><input class="input" name="seo[title]" value="{{ old('seo.title', $config['seo']['title']) }}"></x-core::field>
                <x-core::field label="SEO description" name="seo.description"><textarea class="input" rows="2" name="seo[description]">{{ old('seo.description', $config['seo']['description']) }}</textarea></x-core::field>

                @foreach($config['sections'] as $s)
                    @php($t = $s['type'])
                    <fieldset class="rounded-xl border border-line p-4">
                        <legend class="flex items-center gap-2 px-1 font-semibold capitalize"><input type="checkbox" name="sections[{{ $t }}][enabled]" value="1" @checked($s['enabled'])> {{ $t }}</legend>
                        @foreach($s['data'] as $key => $value)
                            @continue($key === 'items' && $t === 'testimonials')
                            @if($key === 'items')
                                <x-core::field label="Items (one per line: Title | description)" name="sections.{{ $t }}.data.items_text" class="mt-2"><textarea class="input" rows="5" name="sections[{{ $t }}][data][items_text]">{{ collect($value)->map(fn ($i) => $i['title'].($i['description'] ? ' | '.$i['description'] : ''))->implode("\n") }}</textarea></x-core::field>
                            @else
                                <x-core::field :label="ucfirst(str_replace('_', ' ', $key))" name="sections.{{ $t }}.data.{{ $key }}" class="mt-2">@if(in_array($key, ['body', 'subheadline']))<textarea class="input" rows="3" name="sections[{{ $t }}][data][{{ $key }}]">{{ $value }}</textarea>@else<input class="input" name="sections[{{ $t }}][data][{{ $key }}]" value="{{ $value }}">@endif</x-core::field>
                            @endif
                        @endforeach
                        @if($t === 'testimonials')<p class="mt-2 text-muted">Verified testimonials only. Edit not available.</p>@endif
                    </fieldset>
                @endforeach
                <button class="btn btn-primary">Save changes</button>
            </form>
            <div class="card card-pad text-sm"><h2 class="card-title">Regenerate one section</h2>
                <form method="POST" action="{{ route('admin.outreach.pages.section', $company) }}" class="mt-3 flex gap-2">@csrf
                    <select class="input" name="type">@foreach(collect($config['sections'])->pluck('type')->reject(fn ($t) => $t === 'testimonials') as $t)<option value="{{ $t }}">{{ ucfirst($t) }}</option>@endforeach</select>
                    <button class="btn btn-soft btn-sm">Regenerate</button></form></div>
        </div>
    </div>
    @endif
</x-core::layouts.dashboard>
