<x-core::layouts.dashboard :title="'Inquiry from '.$inquiry->name" area="admin">
    <x-core::page-header :title="$inquiry->name" eyebrow="Inquiry" :back="route('admin.inquiries.index')">
        <x-slot:actions>
            <a class="btn btn-primary" href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode('Re: your '.config('core.brand.name').' inquiry') }}"><x-core::icon name="mail" class="size-4" /> Reply by email</a>
            <a class="btn btn-soft" href="{{ route('admin.clients.create') }}?name={{ urlencode($inquiry->name) }}"><x-core::icon name="users" class="size-4" /> Create client</a>
        </x-slot:actions>
    </x-core::page-header>
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card card-pad lg:col-span-2"><div class="mb-4 flex flex-wrap gap-2"><x-core::badge tone="olive">{{ $inquiry->need }}</x-core::badge><x-core::badge :status="$inquiry->status" /></div>
            <p class="prose-plain text-[16px]">{{ $inquiry->details }}</p></div>
        <div class="space-y-6">
            <div class="card card-pad text-sm"><dl class="space-y-3"><div><dt class="text-muted">Email</dt><dd><a class="link" href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></dd></div><div><dt class="text-muted">Received</dt><dd class="font-semibold">{{ $inquiry->created_at->format('M j, Y · H:i') }}</dd></div></dl></div>
            <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="card card-pad space-y-3">@csrf @method('PATCH')<label class="label" for="status">Status</label><select id="status" name="status" class="input" data-autosubmit>@foreach(\Modules\Core\Enums\InquiryStatus::options() as $v => $l)<option value="{{ $v }}" @selected($inquiry->status->value === $v)>{{ $l }}</option>@endforeach</select></form>
            <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" data-confirm="Delete this inquiry?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
        </div>
    </div>
</x-core::layouts.dashboard>
