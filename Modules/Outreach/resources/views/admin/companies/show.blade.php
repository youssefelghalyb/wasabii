<x-core::layouts.dashboard :title="$company->name" area="admin">
    @php($r = $company->research?->result)
    <x-core::page-header :title="$company->name" eyebrow="Company" :back="route('admin.outreach.campaigns.show', $company->campaign_id)">
        <x-slot:actions>
            @if($company->failure_message)<form method="POST" action="{{ route('admin.outreach.companies.retry', $company) }}">@csrf<button class="btn btn-primary btn-sm">Retry failed step</button></form>@endif
            @if($company->landingPage)<a class="btn btn-soft btn-sm" href="{{ route('admin.outreach.pages.show', $company) }}">Landing page</a>@endif
            @if($company->email)<a class="btn btn-soft btn-sm" href="{{ route('admin.outreach.emails.show', $company) }}">Email</a>@endif
            <form method="POST" action="{{ route('admin.outreach.companies.research', $company) }}" data-confirm="Re-run research? This uses an AI request.">@csrf<button class="btn btn-soft btn-sm">Re-research</button></form>
        </x-slot:actions>
    </x-core::page-header>
    <x-outreach::admin.banner />
    @if($company->failure_message)<x-core::alert type="error" class="mb-6"><b>{{ ucfirst($company->failed_stage) }} failed:</b> {{ $company->failure_message }}</x-core::alert>@endif

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="card card-pad"><h2 class="card-title">Research</h2>
                @if($r)
                    @if($company->research->completeness !== 'complete')<x-core::alert type="info" class="mt-3"><b>Research is {{ $company->research->completeness }}.</b> {{ $company->research->incomplete_reason }}</x-core::alert>@endif
                    <p class="mt-3">{{ $r['summary'] }}</p>
                    <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                        @foreach(['Services' => $r['services'], 'Opportunities' => $r['opportunities'], 'Website strengths' => $r['existing_website']['strengths'], 'Website weaknesses' => $r['existing_website']['weaknesses'], 'Projects found' => $r['projects'], 'Unknown / not found' => $r['unknown']] as $label => $list)
                            @if($list)<div><dt class="font-semibold">{{ $label }}</dt><dd><ul class="mt-1 list-disc pl-5 text-muted">@foreach($list as $i)<li>{{ $i }}</li>@endforeach</ul></dd></div>@endif
                        @endforeach
                    </dl>
                    <p class="mt-4 text-xs text-muted">Sources: {{ implode(', ', array_map(fn ($s) => $s === 'spreadsheet' ? 'spreadsheet' : parse_url($s, PHP_URL_HOST).parse_url($s, PHP_URL_PATH), $company->research->sources ?? [])) }} · {{ $company->research->ai_model }}</p>
                @else
                    <x-core::empty icon="search" title="No research yet" text="Research runs automatically when the campaign is processing." />
                @endif
            </div>
            <div class="card"><div class="card-head"><h2 class="card-title">Activity</h2></div>
                <ul class="divide-y divide-line text-sm">@forelse($logs as $l)<li class="px-6 py-3"><span class="text-xs text-muted">{{ $l->created_at->diffForHumans() }} · {{ $l->stage }}</span><p @class(['text-[#8a2b1c]' => $l->level === 'error'])>{{ $l->message }}</p></li>@empty<li class="px-6 py-6 text-muted">No activity.</li>@endforelse</ul></div>
        </div>
        <div class="space-y-6">
            <div class="card card-pad text-sm"><h2 class="card-title">Details</h2>
                <dl class="mt-3 space-y-2"><div><dt class="text-muted">Website</dt><dd>@if($company->website)<a class="underline" href="{{ $company->website }}" target="_blank" rel="noopener noreferrer nofollow">{{ $company->website }}</a>@else —@endif</dd></div>
                <div><dt class="text-muted">Industry</dt><dd>{{ $company->industry ?? '—' }}</dd></div><div><dt class="text-muted">Country</dt><dd>{{ $company->country ?? '—' }}</dd></div>
                <div><dt class="text-muted">Internal notes</dt><dd>{{ $company->notes ?? '—' }}</dd></div>
                @foreach($company->contacts as $c)<div><dt class="text-muted">Contact</dt><dd>{{ $c->name }} · {{ $c->email }}</dd></div>@endforeach</dl></div>
            <div class="card card-pad text-sm"><h2 class="card-title">Pipeline</h2>
                <ul class="mt-3 space-y-2"><li class="flex justify-between">Research <x-core::badge :status="$company->research_status" /></li><li class="flex justify-between">Landing page <x-core::badge :status="$company->landing_status" /></li><li class="flex justify-between">Email <x-core::badge :status="$company->email_status" /></li></ul></div>
        </div>
    </div>
</x-core::layouts.dashboard>
