<x-core::layouts.dashboard :title="$company->name.' · Email'" area="admin">
    <x-core::page-header :title="$company->name" eyebrow="Outreach email" :back="route('admin.outreach.companies.show', $company)">
        <x-slot:actions>
            <form method="POST" action="{{ route('admin.outreach.emails.generate', $company) }}" data-confirm="Regenerate the email? Your edits will be replaced. This uses an AI request.">@csrf<button class="btn btn-soft btn-sm">{{ $email ? 'Regenerate' : 'Generate email' }}</button></form>
        </x-slot:actions>
    </x-core::page-header>
    <x-outreach::admin.banner />

    @if(! $email)
        <div class="card"><x-core::empty icon="mail" title="No email drafted" text="An email is drafted after research and the landing page are ready." /></div>
    @else
    @php($st = $email->status)
    <div class="grid gap-6 lg:grid-cols-3">
        <form method="POST" action="{{ route('admin.outreach.emails.update', $company) }}" class="card card-pad space-y-4 lg:col-span-2">@csrf @method('PUT')
            <div class="flex items-center justify-between"><h2 class="card-title">Review email</h2><x-core::badge :status="$st" /></div>
            <x-core::field label="Subject" name="subject"><input class="input" id="subject" name="subject" value="{{ old('subject', $email->subject) }}" maxlength="150" @readonly($st === \Modules\Outreach\Enums\EmailStatus::Sent)></x-core::field>
            <x-core::field label="Body" name="body"><textarea class="input font-mono text-[13.5px]" id="body" name="body" rows="14" @readonly($st === \Modules\Outreach\Enums\EmailStatus::Sent)>{{ old('body', $email->body) }}</textarea></x-core::field>
            @if($st !== \Modules\Outreach\Enums\EmailStatus::Sent && $st !== \Modules\Outreach\Enums\EmailStatus::Sending)<button class="btn btn-soft">Save edits</button>@endif
        </form>

        <div class="space-y-6">
            <div class="card card-pad text-sm"><h2 class="card-title">Delivery</h2>
                <dl class="mt-3 space-y-2">
                    <div><dt class="text-muted">Intended recipient (never emailed)</dt><dd class="font-semibold">{{ $email->intended_recipient }}</dd></div>
                    <div><dt class="text-muted">Actual recipient (test inbox)</dt><dd class="font-semibold">{{ $email->actual_recipient ?? $mail['recipient'] ?? '—' }}</dd></div>
                    <div><dt class="text-muted">Mailer</dt><dd>{{ $mail['mailer'] }}</dd></div>
                    <div><dt class="text-muted">Attempts</dt><dd>{{ $email->attempts }}@if($email->sent_at) · sent {{ $email->sent_at->diffForHumans() }}@endif</dd></div>
                </dl>
                @if($email->failure_message)<x-core::alert type="error" class="mt-3">{{ $email->failure_message }}</x-core::alert>@endif
                <div class="mt-4 flex flex-wrap gap-2">
                    @if(in_array($st, [\Modules\Outreach\Enums\EmailStatus::Draft, \Modules\Outreach\Enums\EmailStatus::Rejected]))<form method="POST" action="{{ route('admin.outreach.emails.decide', [$company, 'approve']) }}">@csrf<button class="btn btn-primary btn-sm">Approve</button></form>@endif
                    @if($st === \Modules\Outreach\Enums\EmailStatus::Draft)<form method="POST" action="{{ route('admin.outreach.emails.decide', [$company, 'reject']) }}">@csrf<button class="btn btn-danger btn-sm">Reject</button></form>@endif
                    @if(in_array($st, [\Modules\Outreach\Enums\EmailStatus::Approved, \Modules\Outreach\Enums\EmailStatus::Failed]) && $email->approved_at)
                        <form method="POST" action="{{ route('admin.outreach.emails.decide', [$company, 'send']) }}">@csrf<button class="btn btn-lime btn-sm" @disabled(! $mail['can_send'])>{{ $st === \Modules\Outreach\Enums\EmailStatus::Failed ? 'Retry send to test inbox' : 'Send to test inbox' }}</button></form>
                    @endif
                </div>
                @unless($mail['can_send'])<p class="mt-3 text-[#8a2b1c]">{{ $mail['problem'] }}</p>@endunless
            </div>
            <div class="card"><div class="card-head"><h2 class="card-title">History</h2></div>
                <ul class="divide-y divide-line text-sm">@foreach($email->logs as $l)<li class="px-6 py-3"><span class="text-xs text-muted">{{ $l->created_at->diffForHumans() }}</span><p><b>{{ ucfirst(str_replace('_', ' ', $l->event)) }}</b> @if($l->message)— {{ $l->message }}@endif</p></li>@endforeach</ul></div>
        </div>
    </div>
    @endif
</x-core::layouts.dashboard>
