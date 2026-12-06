@php
    $guard = app(\Modules\Outreach\Support\LocalMailGuard::class)->status();
    $blocked = app(\Modules\Outreach\AI\Services\AiGateway::class)->blockedReason();
@endphp
<div class="mb-6 space-y-3">
    @if($guard['can_send'])
        <div class="flex flex-wrap items-center gap-3 rounded-xl border border-[#f0d58a] bg-[#fff4d6] px-4 py-3 text-sm text-[#6b5200]">
            <span class="rounded-full bg-[#6b5200] px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-white">Test mode</span>
            <span>Every outreach email is delivered <b>only</b> to <b>{{ $guard['recipient'] }}</b> via the <code>{{ $guard['mailer'] }}</code> mailer. Real contacts are never emailed.</span>
        </div>
    @else
        <div class="flex flex-wrap items-center gap-3 rounded-xl border border-danger/30 bg-[#f8dcd6] px-4 py-3 text-sm text-[#8a2b1c]">
            <span class="rounded-full bg-[#8a2b1c] px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-white">Sending disabled</span>
            <span>{{ $guard['problem'] }} Emails can be drafted and approved but will not be sent.</span>
        </div>
    @endif
    @if($blocked)
        <div class="flex items-start gap-3 rounded-xl border border-[#dbe7f5] bg-[#eef4fb] px-4 py-3 text-sm text-[#25507f]"><x-core::icon name="alert" class="mt-0.5 size-4 shrink-0" /><div><b>AI processing is paused.</b> {{ $blocked }} <a class="underline" href="{{ route('admin.outreach.ai.show') }}">AI settings</a></div></div>
    @endif
</div>
