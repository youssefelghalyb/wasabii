<x-core::layouts.dashboard :title="$campaign->name" area="admin">
    @php($s = $campaign->status)
    <x-core::page-header :title="$campaign->name" eyebrow="Campaign" :back="route('admin.outreach.campaigns.index')">
        <x-slot:actions>
            @if(($s === \Modules\Outreach\Enums\CampaignStatus::Draft && $progress['total'] > 0) || $s === \Modules\Outreach\Enums\CampaignStatus::Failed)
                <x-outreach::admin.action :campaign="$campaign" action="start" class="btn-primary">Start processing</x-outreach::admin.action>
            @endif
            @if($s->isActive())<x-outreach::admin.action :campaign="$campaign" action="pause">Pause</x-outreach::admin.action>@endif
            @if($s === \Modules\Outreach\Enums\CampaignStatus::Paused)<x-outreach::admin.action :campaign="$campaign" action="resume" class="btn-primary">Resume</x-outreach::admin.action>@endif
            @if($progress['failed'] > 0)<x-outreach::admin.action :campaign="$campaign" action="retry">Retry failed ({{ $progress['failed'] }})</x-outreach::admin.action>@endif
            @if($s === \Modules\Outreach\Enums\CampaignStatus::ReadyForReview)
                <x-outreach::admin.action :campaign="$campaign" action="approve-all">Approve all drafts</x-outreach::admin.action>
                <x-outreach::admin.action :campaign="$campaign" action="send-approved" class="btn-lime">Send approved to test inbox</x-outreach::admin.action>
            @endif
            @if(! in_array($s, [\Modules\Outreach\Enums\CampaignStatus::Cancelled, \Modules\Outreach\Enums\CampaignStatus::Completed]))
                <x-outreach::admin.action :campaign="$campaign" action="cancel" class="btn-danger" confirm="Cancel this campaign? Pending work will stop.">Cancel</x-outreach::admin.action>
            @endif
            <a class="btn btn-soft btn-sm" href="{{ route('admin.outreach.imports.create', ['campaign' => $campaign->id]) }}">Import more</a>
        </x-slot:actions>
    </x-core::page-header>
    <x-outreach::admin.banner />

    <div class="mb-6 flex flex-wrap items-center gap-3"><x-core::badge :status="$s" />@if($campaign->status_message)<span class="text-sm text-muted">{{ $campaign->status_message }}</span>@endif @if($campaign->auto_send)<x-core::badge tone="amber">Auto-send to test inbox</x-core::badge>@endif</div>

    <div class="grid gap-4 md:grid-cols-3">
        @foreach([['Research', $progress['researched']], ['Landing pages', $progress['pages']], ['Emails drafted', $progress['emails']]] as [$label, $n])
            <div class="card card-pad"><div class="flex justify-between text-sm"><b>{{ $label }}</b><span class="text-muted">{{ $n }} / {{ $progress['total'] }}</span></div><x-core::progress class="mt-3" :value="$progress['total'] ? $n / $progress['total'] * 100 : 0" /></div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="card lg:col-span-2"><div class="card-head"><h2 class="card-title">Companies ({{ $progress['total'] }})</h2><span class="text-sm text-muted">{{ $progress['sent'] }} sent to test inbox · {{ $progress['failed'] }} failed</span></div>
            <div class="table-wrap"><table class="table"><thead><tr><th>Company</th><th>Research</th><th>Page</th><th>Email</th></tr></thead><tbody>
            @forelse($companies as $co)
                <tr><td><a class="font-semibold hover:underline" href="{{ route('admin.outreach.companies.show', $co) }}">{{ $co->name }}</a><p class="text-xs text-muted">{{ $co->primaryContact?->email }}</p></td>
                    <td><x-core::badge :status="$co->research_status" /></td><td><x-core::badge :status="$co->landing_status" /></td><td><x-core::badge :status="$co->email_status" /></td></tr>
            @empty
                <tr><td colspan="4"><x-core::empty icon="users" title="No companies yet" text="Import a spreadsheet to add companies." /></td></tr>
            @endforelse</tbody></table></div>
            <div class="p-4">{{ $companies->links() }}</div>
        </div>
        <div class="card"><div class="card-head"><h2 class="card-title">Activity</h2></div>
            <ul class="divide-y divide-line text-sm">@forelse($logs as $l)<li class="px-6 py-3"><span class="text-xs text-muted">{{ $l->created_at->diffForHumans() }} · {{ $l->stage }}</span><p @class(['text-[#8a2b1c]' => $l->level === 'error'])>{{ $l->message }}</p></li>@empty<li class="px-6 py-6 text-muted">No activity yet.</li>@endforelse</ul>
        </div>
    </div>
</x-core::layouts.dashboard>
