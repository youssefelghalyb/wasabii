@props(['active' => 'dashboard'])
<div class="mb-6 flex flex-wrap gap-2">
    @foreach(['dashboard' => ['Overview', 'admin.outreach.dashboard'], 'campaigns' => ['Campaigns', 'admin.outreach.campaigns.index'], 'companies' => ['Companies', 'admin.outreach.companies.index'], 'import' => ['Import', 'admin.outreach.imports.create'], 'ai' => ['AI settings', 'admin.outreach.ai.show']] as $key => [$label, $route])
        <a href="{{ route($route) }}" @class(['tab border border-line [&:not(.active)]:bg-paper', 'active' => $active === $key])>{{ $label }}</a>
    @endforeach
</div>
