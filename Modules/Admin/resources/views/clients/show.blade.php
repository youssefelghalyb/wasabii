<x-core::layouts.dashboard :title="$client->company" area="admin">
    <x-core::page-header :title="$client->company" eyebrow="Client" :back="route('admin.clients.index')">
        <x-slot:actions>
            <a href="{{ route('admin.projects.create', ['client' => $client->id]) }}" class="btn btn-primary"><x-core::icon name="plus" class="size-4" /> New project</a>
            <a href="{{ route('admin.invoices.create', ['client' => $client->id]) }}" class="btn btn-soft"><x-core::icon name="receipt" class="size-4" /> Invoice</a>
            <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-soft"><x-core::icon name="edit" class="size-4" /> Edit</a>
        </x-slot:actions>
    </x-core::page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-1">
            <div class="card card-pad">
                <div class="flex items-center gap-3"><x-core::avatar :name="$client->company" size="size-12" /><div><x-core::badge :status="$client->status" /> <x-core::badge :status="$client->service_type" /></div></div>
                <dl class="mt-5 space-y-3 text-sm">
                    <div><dt class="text-muted">Contact</dt><dd class="font-semibold">{{ $client->contact_name }}</dd></div>
                    <div><dt class="text-muted">Email</dt><dd><a class="link" href="mailto:{{ $client->email }}">{{ $client->email }}</a></dd></div>
                    @if($client->phone)<div><dt class="text-muted">Phone</dt><dd class="font-semibold">{{ $client->phone }}</dd></div>@endif
                    @if($client->website)<div><dt class="text-muted">Website</dt><dd><a class="link" href="{{ $client->website }}" target="_blank" rel="noopener">{{ $client->website }}</a></dd></div>@endif
                    @if($client->contract_reference)<div><dt class="text-muted">Contract</dt><dd class="font-semibold">{{ $client->contract_reference }} @if($client->contract_signed_at)<span class="font-normal text-muted">· signed {{ $client->contract_signed_at->format('M j, Y') }}</span>@endif</dd></div>@endif
                    <div><dt class="text-muted">Outstanding balance</dt><dd class="font-serif text-2xl">{{ money($balance) }}</dd></div>
                </dl>
                @if($client->notes)<p class="prose-plain mt-4 rounded-lg bg-cream p-3 text-sm text-muted">{{ $client->notes }}</p>@endif
            </div>

            <div class="card">
                <div class="card-head"><h2 class="card-title">Portal access</h2><button class="btn btn-soft btn-sm" data-modal-open="user-modal"><x-core::icon name="plus" class="size-4" /> Add login</button></div>
                <ul class="divide-line">
                    @forelse($client->users as $u)
                        <li class="flex items-center gap-3 px-6 py-3.5">
                            <x-core::avatar :name="$u->name" />
                            <div class="min-w-0 flex-1"><p class="truncate font-semibold">{{ $u->name }}</p><p class="truncate text-xs text-muted">{{ $u->email }} · {{ $u->last_login_at ? 'last seen '.$u->last_login_at->diffForHumans() : 'never signed in' }}</p></div>
                            @unless($u->is_active)<x-core::badge tone="red">Disabled</x-core::badge>@endunless
                            <form method="POST" action="{{ route('admin.clients.invite', $client) }}">@csrf<input type="hidden" name="user_id" value="{{ $u->id }}"><button class="btn btn-soft btn-sm" title="Email a new set-password link">Invite</button></form>
                            <form method="POST" action="{{ route('admin.clients.users.toggle', [$client, $u]) }}">@csrf @method('PATCH')<button class="btn btn-soft btn-sm">{{ $u->is_active ? 'Disable' : 'Enable' }}</button></form>
                        </li>
                    @empty
                        <li><x-core::empty icon="lock" title="No dashboard access yet" text="Add a login to open this client's dashboard." /></li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <div class="card">
                <div class="card-head"><h2 class="card-title">Projects</h2></div>
                <ul class="divide-line">
                    @forelse($client->projects as $p)
                        <li><a href="{{ route('admin.projects.show', $p) }}" class="block px-6 py-4 hover:bg-cream/50"><div class="flex items-center justify-between gap-3"><p class="font-semibold">{{ $p->title }}</p><x-core::badge :status="$p->status" /></div><div class="mt-2 flex items-center gap-3"><x-core::progress :value="$p->progress" class="flex-1" /><span class="text-xs font-semibold">{{ $p->progress }}%</span></div></a></li>
                    @empty
                        <li><x-core::empty icon="folder" title="No projects yet" /></li>
                    @endforelse
                </ul>
            </div>
            <div class="card">
                <div class="card-head"><h2 class="card-title">Invoices</h2></div>
                <div class="table-wrap"><table class="table"><tbody>
                    @forelse($client->invoices as $inv)
                        <tr><td><a class="link" href="{{ route('admin.invoices.show', $inv) }}">{{ $inv->number }}</a></td><td class="text-muted">Due {{ $inv->due_date->format('M j, Y') }}</td><td class="font-semibold">{{ money($inv->total) }}</td><td><x-core::badge :status="$inv->status" /></td></tr>
                    @empty
                        <tr><td><x-core::empty icon="receipt" title="No invoices yet" /></td></tr>
                    @endforelse
                </tbody></table></div>
            </div>
            @if(auth()->user()->isAdmin())
            <form method="POST" action="{{ route('admin.clients.destroy', $client) }}" data-confirm="Delete this client, their logins and all related data?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete client</button></form>
            @endif
        </div>
    </div>

    <x-core::modal id="user-modal" title="Add portal login" :data-open-on-error="$errors->hasAny(['name','email']) ? '1' : null">
        <form method="POST" action="{{ route('admin.clients.users.store', $client) }}" class="space-y-5">@csrf
            <x-core::field name="name" label="Full name"><input id="name" name="name" class="input" required></x-core::field>
            <x-core::field name="email" label="Email" hint="They will receive an email to set their password."><input id="email" name="email" type="email" class="input" required></x-core::field>
            <x-core::field name="phone" label="Phone"><input id="phone" name="phone" class="input"></x-core::field>
            <div class="flex justify-end gap-2"><button type="button" class="btn btn-soft" data-modal-close>Cancel</button><button class="btn btn-primary">Create &amp; invite</button></div>
        </form>
    </x-core::modal>
</x-core::layouts.dashboard>
