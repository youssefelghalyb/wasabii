@php
    $taskStatuses = \Modules\Core\Enums\TaskStatus::options();
    $phaseOptions = \Modules\Core\Enums\PhaseStatus::options();
    $priorities = \Modules\Core\Enums\TaskPriority::options();
    $pending = $project->changeRequests->where('status', \Modules\Core\Enums\ChangeRequestStatus::Pending)->count();
@endphp
<x-core::layouts.dashboard :title="$project->title" area="admin">
    <x-core::page-header :title="$project->title" eyebrow="Project" :back="route('admin.projects.index')">
        <x-slot:actions>
            <a href="{{ route('admin.invoices.create', ['project' => $project->id]) }}" class="btn btn-soft"><x-core::icon name="receipt" class="size-4" /> Invoice</a>
            <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-soft"><x-core::icon name="edit" class="size-4" /> Edit</a>
        </x-slot:actions>
    </x-core::page-header>

    <div class="card card-pad mb-6">
        <div class="flex flex-wrap items-center gap-x-8 gap-y-4">
            <div class="min-w-48 flex-1">
                <div class="mb-2 flex items-center justify-between text-sm"><span class="font-semibold">Overall progress</span><span class="font-serif text-2xl">{{ $project->progress }}%</span></div>
                <x-core::progress :value="$project->progress" />
            </div>
            <dl class="flex flex-wrap gap-x-8 gap-y-3 text-sm">
                <div><dt class="text-muted">Client</dt><dd class="font-semibold"><a href="{{ route('admin.clients.show', $project->client) }}" class="hover:text-olive">{{ $project->client->company }}</a></dd></div>
                <div><dt class="text-muted">Status</dt><dd><x-core::badge :status="$project->status" /></dd></div>
                <div><dt class="text-muted">Lead</dt><dd class="font-semibold">{{ $project->manager?->name ?? '—' }}</dd></div>
                <div><dt class="text-muted">Target</dt><dd @class(['font-semibold', 'text-danger' => $project->isOverdue()])>{{ $project->due_date?->format('M j, Y') ?? '—' }}</dd></div>
                <div><dt class="text-muted">Budget</dt><dd class="font-semibold">{{ money($project->budget) }}</dd></div>
            </dl>
        </div>
    </div>

    <div>
        <div class="tabs mb-6 w-full sm:w-fit" data-tabs data-default="plan">
            <button type="button" class="tab" data-tab="plan">Plan &amp; tasks</button>
            <button type="button" class="tab" data-tab="updates">Updates ({{ $project->updates->count() }})</button>
            <button type="button" class="tab" data-tab="requests">Requests @if($pending)<span class="ml-1 rounded-full bg-amber px-1.5 text-[11px] text-white">{{ $pending }}</span>@endif</button>
            <button type="button" class="tab" data-tab="billing">Billing</button>
            <button type="button" class="tab" data-tab="about">Details</button>
        </div>

        {{-- PLAN --}}
        <section data-panel="plan" class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-muted">Phases and tasks drive the progress your client sees. Tasks hidden from the client are internal only.</p>
                <div class="flex gap-2">
                    <button class="btn btn-soft btn-sm" data-modal-open="phase-modal" data-title="Add phase" data-action="{{ route('admin.projects.phases.store', $project) }}" data-method="POST" data-fill='{"title":"","description":"","status":"pending","start_date":"","end_date":""}'><x-core::icon name="plus" class="size-4" /> Phase</button>
                    <button class="btn btn-primary btn-sm" data-modal-open="task-modal" data-title="Add task" data-action="{{ route('admin.projects.tasks.store', $project) }}" data-method="POST" data-fill='{"title":"","description":"","phase_id":"","assignee_id":"","status":"todo","priority":"medium","due_date":"","visible_to_client":true}'><x-core::icon name="plus" class="size-4" /> Task</button>
                </div>
            </div>

            @forelse($project->phases as $phase)
                <div class="card overflow-hidden">
                    <div class="flex flex-wrap items-center gap-3 border-b border-line bg-cream/50 px-5 py-4">
                        <span class="font-serif text-2xl text-olive">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="min-w-0 flex-1"><h3 class="font-serif text-xl leading-tight">{{ $phase->title }}</h3>
                            <p class="text-xs text-muted">@if($phase->start_date){{ $phase->start_date->format('M j') }} → {{ $phase->end_date?->format('M j') ?? '…' }} · @endif{{ $phase->tasks->where('status', \Modules\Core\Enums\TaskStatus::Done)->count() }}/{{ $phase->tasks->count() }} tasks</p></div>
                        <x-core::badge :status="$phase->status" />
                        <div class="flex items-center gap-1">
                            <form method="POST" action="{{ route('admin.projects.phases.move', [$project, $phase, 'up']) }}">@csrf<button class="btn btn-soft btn-icon btn-sm" title="Move up" @disabled($loop->first)>↑</button></form>
                            <form method="POST" action="{{ route('admin.projects.phases.move', [$project, $phase, 'down']) }}">@csrf<button class="btn btn-soft btn-icon btn-sm" title="Move down" @disabled($loop->last)>↓</button></form>
                            <button class="btn btn-soft btn-icon btn-sm" title="Edit phase" data-modal-open="phase-modal" data-title="Edit phase" data-action="{{ route('admin.projects.phases.update', [$project, $phase]) }}" data-method="PUT" data-fill="{{ json_encode(['title' => $phase->title, 'description' => $phase->description, 'status' => $phase->status->value, 'start_date' => $phase->start_date?->format('Y-m-d'), 'end_date' => $phase->end_date?->format('Y-m-d')]) }}"><x-core::icon name="edit" class="size-4" /></button>
                            <form method="POST" action="{{ route('admin.projects.phases.destroy', [$project, $phase]) }}" data-confirm="Delete this phase and its tasks?">@csrf @method('DELETE')<button class="btn btn-danger btn-icon btn-sm" title="Delete"><x-core::icon name="trash" class="size-4" /></button></form>
                        </div>
                    </div>
                    <ul class="divide-line">
                        @forelse($phase->tasks as $task)
                            <li class="flex flex-wrap items-center gap-3 px-5 py-3">
                                <form method="POST" action="{{ route('admin.projects.tasks.status', [$project, $task]) }}" class="shrink-0">@csrf @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $task->status->value === 'done' ? 'todo' : 'done' }}">
                                    <button class="flex size-6 items-center justify-center rounded-md border-2 transition {{ $task->status->value === 'done' ? 'border-olive bg-olive text-white' : 'border-line hover:border-olive' }}" title="Toggle done">@if($task->status->value === 'done')<x-core::icon name="check" class="size-4" />@endif</button></form>
                                <div class="min-w-0 flex-1">
                                    <p @class(['font-medium', 'line-through text-muted' => $task->status->value === 'done'])>{{ $task->title }} @unless($task->visible_to_client)<span class="badge badge-neutral ml-1">Internal</span>@endunless</p>
                                    <p class="text-xs text-muted">{{ $task->assignee?->name ?? 'Unassigned' }} @if($task->due_date)· <span @class(['text-danger font-semibold' => $task->isOverdue()])>due {{ $task->due_date->format('M j') }}</span>@endif</p>
                                </div>
                                <x-core::badge :status="$task->priority" />
                                <form method="POST" action="{{ route('admin.projects.tasks.status', [$project, $task]) }}">@csrf @method('PATCH')<select name="status" class="input !w-auto !py-1.5 !text-[13px]" data-autosubmit>@foreach($taskStatuses as $v => $l)<option value="{{ $v }}" @selected($task->status->value === $v)>{{ $l }}</option>@endforeach</select></form>
                                <button class="btn btn-soft btn-icon btn-sm" title="Edit" data-modal-open="task-modal" data-title="Edit task" data-action="{{ route('admin.projects.tasks.update', [$project, $task]) }}" data-method="PUT" data-fill="{{ json_encode(['title' => $task->title, 'description' => $task->description, 'phase_id' => $task->phase_id, 'assignee_id' => $task->assignee_id, 'status' => $task->status->value, 'priority' => $task->priority->value, 'due_date' => $task->due_date?->format('Y-m-d'), 'visible_to_client' => $task->visible_to_client]) }}"><x-core::icon name="edit" class="size-4" /></button>
                                <form method="POST" action="{{ route('admin.projects.tasks.destroy', [$project, $task]) }}" data-confirm="Delete this task?">@csrf @method('DELETE')<button class="btn btn-soft btn-icon btn-sm" title="Delete"><x-core::icon name="trash" class="size-4" /></button></form>
                            </li>
                        @empty
                            <li class="px-5 py-5 text-sm text-muted">No tasks in this phase yet.</li>
                        @endforelse
                    </ul>
                </div>
            @empty
                <div class="card"><x-core::empty icon="tasks" title="No phases planned" text="Break the project into phases, then add tasks to each." /></div>
            @endforelse

            @php($loose = $project->tasks->whereNull('phase_id'))
            @if($loose->isNotEmpty())
                <div class="card"><div class="card-head"><h3 class="card-title">Unphased tasks</h3></div>
                <ul class="divide-line">@foreach($loose as $task)<li class="flex items-center justify-between gap-3 px-5 py-3"><span>{{ $task->title }}</span><x-core::badge :status="$task->status" /></li>@endforeach</ul></div>
            @endif
        </section>

        {{-- UPDATES --}}
        <section data-panel="updates" class="grid gap-6 lg:grid-cols-3" hidden>
            <form method="POST" action="{{ route('admin.projects.updates.store', $project) }}" class="card card-pad space-y-4 self-start">@csrf
                <h3 class="card-title">Post an update</h3>
                <x-core::field name="title" label="Headline"><input id="title" name="title" class="input" required placeholder="e.g. Design approved"></x-core::field>
                <x-core::field name="body" label="Details"><textarea id="body" name="body" class="input" placeholder="What happened, what's next…"></textarea></x-core::field>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="notify_client" value="1" class="check" checked> Email the client</label>
                <button class="btn btn-primary w-full">Post update</button>
            </form>
            <div class="space-y-4 lg:col-span-2">
                @forelse($project->updates as $u)
                    <article class="card card-pad"><div class="flex items-center justify-between gap-3"><h4 class="font-serif text-xl">{{ $u->title }}</h4><span class="text-xs text-muted">{{ $u->created_at->format('M j, Y') }}</span></div>
                    @if($u->body)<p class="prose-plain mt-2 text-muted">{{ $u->body }}</p>@endif<p class="mt-3 text-xs text-muted">{{ $u->author?->name }} @if($u->notify_client)· emailed to client @endif</p></article>
                @empty
                    <div class="card"><x-core::empty icon="send" title="No updates posted" text="Keep your client in the loop with progress updates." /></div>
                @endforelse
            </div>
        </section>

        {{-- REQUESTS --}}
        <section data-panel="requests" class="space-y-4" hidden>
            @forelse($project->changeRequests as $r)
                @include('admin::requests.card', ['r' => $r])
            @empty
                <div class="card"><x-core::empty icon="chat" title="No client requests" text="Requests for updates or changes appear here." /></div>
            @endforelse
        </section>

        {{-- BILLING --}}
        <section data-panel="billing" hidden>
            <div class="card"><div class="card-head"><h3 class="card-title">Invoices</h3><a href="{{ route('admin.invoices.create', ['project' => $project->id]) }}" class="btn btn-primary btn-sm"><x-core::icon name="plus" class="size-4" /> New invoice</a></div>
            <div class="table-wrap"><table class="table"><tbody>
                @forelse($project->invoices as $inv)
                    <tr><td><a class="link" href="{{ route('admin.invoices.show', $inv) }}">{{ $inv->number }}</a></td><td class="text-muted">Due {{ $inv->due_date->format('M j, Y') }}</td><td class="font-semibold">{{ money($inv->total) }}</td><td class="text-muted">Paid {{ money($inv->amount_paid) }}</td><td><x-core::badge :status="$inv->status" /></td></tr>
                @empty
                    <tr><td><x-core::empty icon="receipt" title="No invoices for this project" /></td></tr>
                @endforelse
            </tbody></table></div></div>
        </section>

        {{-- DETAILS --}}
        <section data-panel="about" hidden>
            <div class="card card-pad"><h3 class="card-title mb-3">Scope</h3><p class="prose-plain text-muted">{{ $project->description ?: 'No description yet.' }}</p>
                @if(auth()->user()->isAdmin())<form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="mt-6" data-confirm="Delete this project?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete project</button></form>@endif</div>
        </section>
    </div>

    {{-- Phase modal --}}
    <x-core::modal id="phase-modal" title="Add phase">
        <form method="POST" action="{{ route('admin.projects.phases.store', $project) }}" class="space-y-5">@csrf<input type="hidden" name="_method" value="POST">
            <x-core::field name="title" label="Title"><input name="title" class="input" required></x-core::field>
            <x-core::field name="description" label="Description"><textarea name="description" class="input" rows="3"></textarea></x-core::field>
            <div class="grid gap-4 sm:grid-cols-3">
                <x-core::field name="status" label="Status"><select name="status" class="input">@foreach($phaseOptions as $v => $l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></x-core::field>
                <x-core::field name="start_date" label="Start"><input name="start_date" type="date" class="input"></x-core::field>
                <x-core::field name="end_date" label="End"><input name="end_date" type="date" class="input"></x-core::field>
            </div>
            <div class="flex justify-end gap-2"><button type="button" class="btn btn-soft" data-modal-close>Cancel</button><button class="btn btn-primary">Save phase</button></div>
        </form>
    </x-core::modal>

    {{-- Task modal --}}
    <x-core::modal id="task-modal" title="Add task">
        <form method="POST" action="{{ route('admin.projects.tasks.store', $project) }}" class="space-y-5">@csrf<input type="hidden" name="_method" value="POST">
            <x-core::field name="title" label="Title"><input name="title" class="input" required></x-core::field>
            <x-core::field name="description" label="Notes"><textarea name="description" class="input" rows="2"></textarea></x-core::field>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-core::field name="phase_id" label="Phase"><select name="phase_id" class="input"><option value="">No phase</option>@foreach($project->phases as $ph)<option value="{{ $ph->id }}">{{ $ph->title }}</option>@endforeach</select></x-core::field>
                <x-core::field name="assignee_id" label="Assignee"><select name="assignee_id" class="input"><option value="">Unassigned</option>@foreach($staff as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></x-core::field>
                <x-core::field name="status" label="Status"><select name="status" class="input">@foreach($taskStatuses as $v => $l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></x-core::field>
                <x-core::field name="priority" label="Priority"><select name="priority" class="input">@foreach($priorities as $v => $l)<option value="{{ $v }}" @selected($v === 'medium')>{{ $l }}</option>@endforeach</select></x-core::field>
                <x-core::field name="due_date" label="Due date"><input name="due_date" type="date" class="input"></x-core::field>
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="visible_to_client" value="1" class="check" checked> Visible to the client</label>
            <div class="flex justify-end gap-2"><button type="button" class="btn btn-soft" data-modal-close>Cancel</button><button class="btn btn-primary">Save task</button></div>
        </form>
    </x-core::modal>
</x-core::layouts.dashboard>
