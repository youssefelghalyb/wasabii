<x-core::layouts.dashboard title="Inquiries" area="admin">
    <x-core::page-header title="Website inquiries" eyebrow="Leads" />
    <div class="mb-5 flex flex-wrap gap-2">
        <a href="{{ route('admin.inquiries.index') }}" @class(['tab border border-line bg-paper', 'active' => ! request('status')])>All</a>
        @foreach(\Modules\Core\Enums\InquiryStatus::options() as $v => $l)<a href="{{ route('admin.inquiries.index', ['status' => $v]) }}" @class(['tab border border-line bg-paper', 'active' => request('status') === $v])>{{ $l }}</a>@endforeach
    </div>
    <div class="card"><ul class="divide-line">
        @forelse($inquiries as $q)
            <li><a href="{{ route('admin.inquiries.show', $q) }}" class="flex items-start gap-4 px-6 py-4 hover:bg-cream/50"><x-core::avatar :name="$q->name" size="size-10" />
                <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-2"><b>{{ $q->name }}</b><x-core::badge tone="olive">{{ $q->need }}</x-core::badge><x-core::badge :status="$q->status" /></div><p class="truncate text-sm text-muted">{{ $q->details }}</p></div>
                <span class="shrink-0 text-xs text-muted">{{ $q->created_at->diffForHumans() }}</span></a></li>
        @empty
            <li><x-core::empty icon="inbox" title="No inquiries" text="Messages from the website contact form appear here." /></li>
        @endforelse
    </ul></div>
    <div class="mt-5">{{ $inquiries->links() }}</div>
</x-core::layouts.dashboard>
