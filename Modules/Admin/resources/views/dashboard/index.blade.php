<x-core::layouts.dashboard title="Overview" area="admin">
    <x-core::page-header :title="'Good '.(now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening')).', '.strtok(auth()->user()->name, ' ')" eyebrow="Overview">
        <x-slot:actions>
            <a href="{{ route('admin.clients.create') }}" class="btn btn-soft"><x-core::icon name="plus" class="size-4" /> New client</a>
            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><x-core::icon name="plus" class="size-4" /> New project</a>
        </x-slot:actions>
    </x-core::page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-core::stat label="Active clients" :value="$stats['clients']" icon="users" :href="route('admin.clients.index')" hint="With open contracts" />
        <x-core::stat label="Open projects" :value="$stats['projects']" icon="folder" :href="route('admin.projects.index')" tone="blue" :hint="$stats['pending_requests'].' client request'.($stats['pending_requests'] == 1 ? '' : 's').' waiting'" />
        <x-core::stat label="Outstanding" :value="money($stats['outstanding'])" icon="receipt" :href="route('admin.invoices.index')" tone="amber" :hint="$stats['overdue_invoices'].' overdue invoice'.($stats['overdue_invoices'] == 1 ? '' : 's')" />
        <x-core::stat :label="'Revenue '.now()->year" :value="money($stats['revenue'])" icon="dollar" tone="lime" :href="route('admin.payments.index')" hint="Payments received" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card xl:col-span-2">
            <div class="card-head"><h2 class="card-title">Revenue, last 6 months</h2><span class="text-sm text-muted">Payments received</span></div>
            @php($max = max(1, $revenue_chart->max('total')))
            <div class="flex h-56 items-end gap-3 px-6 pb-5 pt-8 sm:gap-5">
                @foreach($revenue_chart as $m)
                    <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-xs font-semibold text-muted opacity-0 transition group-hover:opacity-100">{{ money($m['total'], false) }}</span>
                        <div class="w-full max-w-14 rounded-t-lg bg-olive/85 transition group-hover:bg-olive" style="height:{{ max(4, $m['total'] / $max * 100) }}%"></div>
                        <span class="text-xs font-medium text-muted">{{ $m['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h2 class="card-title">Needs attention</h2></div>
            <ul class="divide-line">
                <li><a href="{{ route('admin.requests.index', ['status' => 'pending']) }}" class="flex items-center justify-between px-6 py-4 hover:bg-cream/50"><span class="flex items-center gap-3"><x-core::icon name="chat" class="size-5 text-amber" /> Pending client requests</span><b>{{ $stats['pending_requests'] }}</b></a></li>
                <li><a href="{{ route('admin.inquiries.index', ['status' => 'new']) }}" class="flex items-center justify-between px-6 py-4 hover:bg-cream/50"><span class="flex items-center gap-3"><x-core::icon name="inbox" class="size-5 text-sky" /> New website inquiries</span><b>{{ $stats['new_inquiries'] }}</b></a></li>
                <li><a href="{{ route('admin.invoices.index', ['status' => 'overdue']) }}" class="flex items-center justify-between px-6 py-4 hover:bg-cream/50"><span class="flex items-center gap-3"><x-core::icon name="alert" class="size-5 text-danger" /> Overdue invoices</span><b>{{ $stats['overdue_invoices'] }}</b></a></li>
                @forelse($overdue_tasks as $task)
                    <li><a href="{{ route('admin.projects.show', $task->project) }}#plan" class="block px-6 py-3 hover:bg-cream/50"><p class="truncate text-sm font-semibold">{{ $task->title }}</p><p class="text-xs text-danger">Due {{ $task->due_date->diffForHumans() }} · {{ $task->project->title }}</p></a></li>
                @empty
                @endforelse
            </ul>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="card">
            <div class="card-head"><h2 class="card-title">Active projects</h2><a href="{{ route('admin.projects.index') }}" class="link text-sm">View all</a></div>
            <ul class="divide-line">
                @forelse($projects as $p)
                    <li><a href="{{ route('admin.projects.show', $p) }}" class="block px-6 py-4 hover:bg-cream/50">
                        <div class="flex items-center justify-between gap-3"><p class="truncate font-semibold">{{ $p->title }}</p><x-core::badge :status="$p->status" /></div>
                        <p class="mb-2 text-xs text-muted">{{ $p->client->company }}@if($p->due_date) · due {{ $p->due_date->format('M j') }}@endif</p>
                        <div class="flex items-center gap-3"><x-core::progress :value="$p->progress" class="flex-1" /><span class="w-9 text-right text-xs font-semibold">{{ $p->progress }}%</span></div>
                    </a></li>
                @empty
                    <li><x-core::empty icon="folder" title="No open projects" /></li>
                @endforelse
            </ul>
        </div>

        <div class="card">
            <div class="card-head"><h2 class="card-title">Invoices to chase</h2><a href="{{ route('admin.invoices.index') }}" class="link text-sm">View all</a></div>
            <ul class="divide-line">
                @forelse($invoices as $inv)
                    <li><a href="{{ route('admin.invoices.show', $inv) }}" class="flex items-center justify-between gap-3 px-6 py-3.5 hover:bg-cream/50">
                        <div class="min-w-0"><p class="truncate font-semibold">{{ $inv->number }} <span class="font-normal text-muted">· {{ $inv->client->company }}</span></p><p class="text-xs text-muted">Due {{ $inv->due_date->format('M j, Y') }}</p></div>
                        <div class="text-right"><p class="font-semibold">{{ money($inv->balance) }}</p><x-core::badge :status="$inv->status" /></div>
                    </a></li>
                @empty
                    <li><x-core::empty icon="check" title="All caught up" text="No unpaid invoices." /></li>
                @endforelse
            </ul>
        </div>

        <div class="card">
            <div class="card-head"><h2 class="card-title">New inquiries</h2><a href="{{ route('admin.inquiries.index') }}" class="link text-sm">View all</a></div>
            <ul class="divide-line">
                @forelse($inquiries as $q)
                    <li><a href="{{ route('admin.inquiries.show', $q) }}" class="flex items-start gap-3 px-6 py-3.5 hover:bg-cream/50"><x-core::avatar :name="$q->name" /><div class="min-w-0"><p class="font-semibold">{{ $q->name }} <x-core::badge tone="olive" class="ml-1">{{ $q->need }}</x-core::badge></p><p class="truncate text-sm text-muted">{{ $q->details }}</p></div></a></li>
                @empty
                    <li><x-core::empty icon="inbox" title="No new inquiries" /></li>
                @endforelse
            </ul>
        </div>

        <div class="card">
            <div class="card-head"><h2 class="card-title">Recent activity</h2></div>
            <ul class="divide-line">
                @forelse($activity as $a)
                    <li class="flex gap-3 px-6 py-3"><span class="mt-2 size-2 shrink-0 rounded-full bg-olive"></span><div><p class="text-sm">{{ $a->description }}</p><p class="text-xs text-muted">{{ $a->user?->name ?? 'System' }} · {{ $a->created_at->diffForHumans() }}</p></div></li>
                @empty
                    <li><x-core::empty icon="clock" title="No activity yet" /></li>
                @endforelse
            </ul>
        </div>
    </div>
</x-core::layouts.dashboard>
