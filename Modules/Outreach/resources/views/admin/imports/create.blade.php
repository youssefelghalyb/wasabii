<x-core::layouts.dashboard title="Import companies" area="admin">
    <x-core::page-header title="Import companies" eyebrow="AI Outreach" />
    <x-outreach::admin.banner />
    <x-outreach::admin.subnav active="import" />
    <div class="grid gap-6 lg:grid-cols-3">
        <form method="POST" action="{{ route('admin.outreach.imports.store') }}" enctype="multipart/form-data" class="card card-pad space-y-5 lg:col-span-2">@csrf
            @if($campaign)<input type="hidden" name="campaign_id" value="{{ $campaign->id }}"><p class="rounded-xl bg-sand px-4 py-3 text-sm">Adding to campaign <b>{{ $campaign->name }}</b>.</p>@endif
            <x-core::field label="Excel or CSV file" name="file" hint="Up to {{ config('outreach.import.max_rows') }} rows, {{ round(config('outreach.import.max_kb') / 1024) }} MB. You will see a validated preview before anything is created."><input class="input" type="file" id="file" name="file" accept=".xlsx,.xls,.csv" required></x-core::field>
            <button class="btn btn-primary">Upload and preview</button>
        </form>
        <div class="card card-pad text-sm">
            <h2 class="card-title">Expected columns</h2>
            <ul class="mt-3 space-y-1.5">@foreach($columns as $c)<li><code>{{ $c }}</code> @if(in_array($c, ['company_name', 'email']))<x-core::badge tone="amber">required</x-core::badge>@endif</li>@endforeach</ul>
            <p class="mt-3 text-muted">Websites may be entered as <code>example.com</code> or a full URL. Duplicates and invalid rows are flagged in the preview, never silently dropped.</p>
            <a class="btn btn-soft btn-sm mt-4" href="{{ route('admin.outreach.imports.sample') }}"><x-core::icon name="download" class="size-4" /> Download sample template</a>
        </div>
    </div>
</x-core::layouts.dashboard>
