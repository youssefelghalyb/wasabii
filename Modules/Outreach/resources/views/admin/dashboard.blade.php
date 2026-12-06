<x-core::layouts.dashboard title="AI Outreach" area="admin">
    <x-core::page-header title="AI Outreach" eyebrow="Prospecting">
        <x-slot:actions>
            <a href="{{ route('admin.outreach.imports.create') }}" class="btn btn-primary"><x-core::icon name="plus" class="size-4" /> Import companies</a>
        </x-slot:actions>
    </x-core::page-header>
    <x-outreach::admin.banner />
    <x-outreach::admin.subnav active="dashboard" />

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-core::stat label="Campaigns" :value="$stats['campaigns']" icon="folder" :href="route('admin.outreach.campaigns.index')" />
        <x-core::stat label="Companies" :value="$stats['companies']" icon="users" tone="blue" :href="route('admin.outreach.companies.index')" :hint="$stats['researched'].' researched'" />
        <x-core::stat label="Landing pages" :value="$stats['pages']" icon="image" tone="lime" :hint="$stats['views'].' preview views'" />
        <x-core::stat label="Emails awaiting review" :value="$stats['drafts']" icon="mail" tone="amber" :hint="$stats['approved'].' approved · '.$stats['sent'].' sent to test inbox'" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="card lg:col-span-2">
            <div class="card-head"><h2 class="card-title">Recent campaigns</h2><a class="btn btn-soft btn-sm" href="{{ route('admin.outreach.campaigns.index') }}">All campaigns</a></div>
            <ul class="divide-y divide-line">
                @forelse($campaigns as $c)
                    <li><a href="{{ route('admin.outreach.campaigns.show', $c) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-cream/50">
                        <div class="min-w-0 flex-1"><b>{{ $c->name }}</b><p class="text-sm text-muted">{{ $c->companies_count }} companies · {{ $c->created_at->diffForHumans() }}</p></div>
                        <x-core::badge :status="$c->status" />
                    </a></li>
                @empty
                    <li><x-core::empty icon="folder" title="No campaigns yet" text="Import a spreadsheet of companies to start your first campaign."><a href="{{ route('admin.outreach.imports.create') }}" class="btn btn-primary btn-sm mt-2">Import companies</a></x-core::empty></li>
                @endforelse
            </ul>
        </div>

        <div class="space-y-6">
            <div class="card card-pad">
                <h2 class="card-title">AI usage today</h2>
                <p class="mt-3 font-serif text-3xl">{{ $ai['used'] }} <span class="text-lg text-muted">/ {{ $ai['limit'] }}</span></p>
                <x-core::progress class="mt-3" :value="$ai['limit'] ? $ai['used'] / $ai['limit'] * 100 : 0" />
                <p class="mt-3 text-sm text-muted">{{ $ai['provider'] }} · {{ $ai['model'] }}<br>{{ $ai['remaining'] }} requests remaining · {{ $ai['failed_today'] }} failed</p>
                <a href="{{ route('admin.outreach.ai.show') }}" class="btn btn-soft btn-sm mt-4">AI settings</a>
            </div>
            <div class="card">
                <div class="card-head"><h2 class="card-title">Needs attention <span class="ml-1 text-muted">({{ $stats['failed'] }})</span></h2></div>
                <ul class="divide-y divide-line">
                    @forelse($failures as $f)
                        <li class="px-6 py-3 text-sm"><a class="font-semibold hover:underline" href="{{ route('admin.outreach.companies.show', $f) }}">{{ $f->name }}</a><p class="line-clamp-2 text-muted">{{ $f->failure_message }}</p></li>
                    @empty
                        <li class="px-6 py-6 text-sm text-muted">Nothing failed. 🎉</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-core::layouts.dashboard>
