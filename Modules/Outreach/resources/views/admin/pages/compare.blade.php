<x-core::layouts.dashboard :title="$company->name.' · Compare'" area="admin">
    <x-core::page-header :title="$company->name" eyebrow="Existing website vs concept" :back="route('admin.outreach.pages.show', $company)" />
    <x-outreach::admin.banner />
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="card overflow-hidden"><div class="card-head"><h2 class="card-title">Current website</h2>@if($company->website)<a class="btn btn-soft btn-sm" href="{{ $company->website }}" target="_blank" rel="noopener noreferrer nofollow">Open site ↗</a>@endif</div>
            @if($company->website)
                <iframe title="Current website" src="{{ $company->website }}" class="h-[620px] w-full bg-white" sandbox="allow-scripts" referrerpolicy="no-referrer" loading="lazy"></iframe>
                <p class="border-t border-line px-6 py-3 text-sm text-muted">Some sites forbid embedding and will show blank or refuse to connect. Use <b>Open site</b> to view it in a new tab.</p>
            @else
                <x-core::empty icon="external" title="No website supplied" text="This company did not have a website in the spreadsheet." />
            @endif
        </div>
        <div class="card overflow-hidden"><div class="card-head"><h2 class="card-title">Concept</h2></div>
            @if($page)<iframe title="Concept" src="{{ route('admin.outreach.pages.render', $company) }}" class="h-[620px] w-full bg-white" sandbox="" loading="lazy"></iframe>@else<x-core::empty icon="image" title="No concept yet" />@endif</div>
    </div>
    @if($company->research)
        @php($w = $company->research->result['existing_website'] ?? [])
        <div class="card card-pad mt-6 grid gap-6 text-sm md:grid-cols-2">
            <div><h3 class="font-semibold">Strengths of the current site</h3><ul class="mt-2 list-disc pl-5 text-muted">@forelse($w['strengths'] ?? [] as $i)<li>{{ $i }}</li>@empty<li>Nothing recorded.</li>@endforelse</ul></div>
            <div><h3 class="font-semibold">Opportunities</h3><ul class="mt-2 list-disc pl-5 text-muted">@forelse(array_merge($w['weaknesses'] ?? [], $company->research->result['opportunities'] ?? []) as $i)<li>{{ $i }}</li>@empty<li>Nothing recorded.</li>@endforelse</ul></div>
        </div>
    @endif
</x-core::layouts.dashboard>
