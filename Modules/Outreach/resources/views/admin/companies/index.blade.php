<x-core::layouts.dashboard title="Companies" area="admin">
    <x-core::page-header title="Companies" eyebrow="AI Outreach" />
    <x-outreach::admin.banner />
    <x-outreach::admin.subnav active="companies" />
    <form method="GET" class="mb-5 grid gap-3 md:grid-cols-6">
        <input class="input md:col-span-2" name="q" value="{{ request('q') }}" placeholder="Search name, domain, email, industry…">
        <select class="input" name="campaign" data-autosubmit><option value="">All campaigns</option>@foreach($campaigns as $c)<option value="{{ $c->id }}" @selected(request('campaign') == $c->id)>{{ $c->name }}</option>@endforeach</select>
        <select class="input" name="research" data-autosubmit><option value="">Research: any</option>@foreach(\Modules\Outreach\Enums\StageStatus::options() as $v => $l)<option value="{{ $v }}" @selected(request('research') === $v)>Research: {{ $l }}</option>@endforeach</select>
        <select class="input" name="email" data-autosubmit><option value="">Email: any</option>@foreach(\Modules\Outreach\Enums\EmailStatus::options() as $v => $l)<option value="{{ $v }}" @selected(request('email') === $v)>Email: {{ $l }}</option>@endforeach</select>
        <select class="input" name="sort" data-autosubmit>@foreach(['created' => 'Newest', 'name' => 'Name', 'country' => 'Country', 'industry' => 'Industry', 'updated' => 'Recently updated'] as $v => $l)<option value="{{ $v }}" @selected(request('sort', 'created') === $v)>Sort: {{ $l }}</option>@endforeach</select>
    </form>
    <div class="card"><div class="table-wrap"><table class="table"><thead><tr><th>Company</th><th>Contact</th><th>Campaign</th><th>Research</th><th>Page</th><th>Email</th></tr></thead><tbody>
    @forelse($companies as $co)
        <tr><td><a class="font-semibold hover:underline" href="{{ route('admin.outreach.companies.show', $co) }}">{{ $co->name }}</a><p class="text-xs text-muted">{{ $co->domain ?? 'no website' }} @if($co->industry)· {{ $co->industry }}@endif @if($co->country)· {{ $co->country }}@endif</p></td>
            <td class="text-sm">{{ $co->primaryContact?->name }}<p class="text-xs text-muted">{{ $co->primaryContact?->email }}</p></td>
            <td><a class="text-sm hover:underline" href="{{ route('admin.outreach.campaigns.show', $co->campaign_id) }}">{{ $co->campaign?->name }}</a></td>
            <td><x-core::badge :status="$co->research_status" /></td><td><x-core::badge :status="$co->landing_status" /></td><td><x-core::badge :status="$co->email_status" /></td></tr>
    @empty
        <tr><td colspan="6"><x-core::empty icon="users" title="No companies match" text="Try clearing the filters or import a spreadsheet." /></td></tr>
    @endforelse</tbody></table></div></div>
    <div class="mt-5">{{ $companies->links() }}</div>
</x-core::layouts.dashboard>
