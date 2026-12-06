<x-core::layouts.dashboard title="AI settings" area="admin">
    <x-core::page-header title="AI settings" eyebrow="AI Outreach" />
    <x-outreach::admin.banner />
    <x-outreach::admin.subnav active="ai" />
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="card card-pad"><h2 class="card-title">Provider</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-muted">Provider</dt><dd class="font-semibold">{{ $ai['provider'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Model</dt><dd class="font-semibold">{{ $ai['model'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">API key</dt><dd>@if($ai['key_configured'])<x-core::badge tone="lime">Configured (env)</x-core::badge>@else<x-core::badge tone="red">Missing — set GEMINI_API_KEY</x-core::badge>@endif</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Web research</dt><dd>{{ $ai['web_research'] ? 'Enabled' : 'Disabled' }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Max concurrent requests</dt><dd>{{ $ai['max_concurrent'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Processing</dt><dd>{!! $ai['enabled'] ? '<span class="badge badge-lime">Enabled</span>' : '<span class="badge badge-red">Disabled</span>' !!}</dd></div>
            </dl>
            @if(auth()->user()->isAdmin())
                <div class="mt-5 flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('admin.outreach.ai.update') }}">@csrf @method('PUT')<input type="hidden" name="enabled" value="{{ $ai['enabled'] ? 0 : 1 }}"><button class="btn btn-soft btn-sm">{{ $ai['enabled'] ? 'Disable AI processing' : 'Enable AI processing' }}</button></form>
                    <form method="POST" action="{{ route('admin.outreach.ai.test') }}" data-confirm="This sends one small request and counts toward today's quota.">@csrf<button class="btn btn-primary btn-sm">Test connection</button></form>
                </div>
                <p class="mt-3 text-xs text-muted">The key is read from the server environment only. It is never stored in the database or sent to the browser. Changing provider or model: edit <code>.env</code> (AI_PROVIDER, GEMINI_MODEL).</p>
            @endif
            @if($ai['last_test'])<p @class(['mt-4 text-sm', 'text-[#8a2b1c]' => ! $ai['last_test']['ok']])><b>Last test ({{ \Illuminate\Support\Carbon::parse($ai['last_test']['at'])->diffForHumans() }}):</b> {{ $ai['last_test']['message'] }}</p>@endif
        </div>
        <div class="card card-pad"><h2 class="card-title">Usage today</h2>
            <p class="mt-3 font-serif text-4xl">{{ $ai['used'] }} <span class="text-xl text-muted">/ {{ $ai['limit'] }}</span></p>
            <x-core::progress class="mt-3" :value="$ai['limit'] ? $ai['used'] / $ai['limit'] * 100 : 0" />
            <dl class="mt-4 space-y-2 text-sm"><div class="flex justify-between"><dt class="text-muted">Remaining allowance</dt><dd>{{ $ai['remaining'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Failed requests</dt><dd>{{ $ai['failed_today'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Rate-limit errors</dt><dd>{{ $ai['rate_limited_today'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Last successful request</dt><dd>{{ $ai['last_success'] ? \Illuminate\Support\Carbon::parse($ai['last_success'])->diffForHumans() : '—' }}</dd></div></dl>
            @if($ai['blocked_reason'])<x-core::alert type="info" class="mt-4">{{ $ai['blocked_reason'] }}</x-core::alert>@endif
        </div>
        <div class="card card-pad lg:col-span-2"><h2 class="card-title">Email delivery (local testing only)</h2>
            <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-4"><div><dt class="text-muted">Test mode</dt><dd class="font-semibold">{{ $mail['test_mode'] ? 'ON' : 'OFF' }}</dd></div><div><dt class="text-muted">Test recipient</dt><dd class="font-semibold">{{ $mail['recipient'] ?? 'not set' }}</dd></div><div><dt class="text-muted">Mailer</dt><dd class="font-semibold">{{ $mail['mailer'] }}</dd></div><div><dt class="text-muted">Can send</dt><dd class="font-semibold">{{ $mail['can_send'] ? 'Yes' : 'No' }}</dd></div></dl>
            @if($mail['problem'])<p class="mt-3 text-sm text-[#8a2b1c]">{{ $mail['problem'] }}</p>@endif
        </div>
    </div>
</x-core::layouts.dashboard>
