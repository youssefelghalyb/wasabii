<x-core::layouts.dashboard title="Import preview" area="admin">
    <x-core::page-header title="Import preview" eyebrow="{{ $import->original_filename }}" :back="route('admin.outreach.imports.create')" />
    <x-outreach::admin.banner />
    <div class="mb-6 grid gap-4 sm:grid-cols-4">
        <x-core::stat label="Rows" :value="$import->total_rows" icon="tasks" />
        <x-core::stat label="Valid" :value="$import->valid_rows" icon="check" tone="lime" />
        <x-core::stat label="Invalid" :value="$import->invalid_rows" icon="alert" tone="red" />
        <x-core::stat label="Duplicates" :value="$import->duplicate_rows" icon="users" tone="amber" />
    </div>

    <form method="POST" action="{{ route('admin.outreach.imports.confirm', $import) }}" class="space-y-6">@csrf
        @error('rows')<x-core::alert type="error">{{ $message }}</x-core::alert>@enderror
        <div class="card card-pad grid gap-4 md:grid-cols-2">
            @if($import->campaign_id)
                <input type="hidden" name="campaign_id" value="{{ $import->campaign_id }}"><p class="text-sm">Companies will be added to the campaign you just created.</p>
            @else
                <x-core::field label="New campaign name" name="name"><input class="input" id="name" name="name" value="{{ old('name', pathinfo($import->original_filename, PATHINFO_FILENAME)) }}" maxlength="120"></x-core::field>
                @if($campaigns->isNotEmpty())<x-core::field label="…or add to a draft campaign" name="campaign_id"><select class="input" id="campaign_id" name="campaign_id"><option value="">Create new</option>@foreach($campaigns as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></x-core::field>@endif
            @endif
        </div>

        <div class="card"><div class="card-head"><h2 class="card-title">Rows</h2><p class="text-sm text-muted">Valid rows are selected by default. Duplicates are unticked; tick them to import anyway.</p></div>
            <div class="table-wrap"><table class="table"><thead><tr><th class="w-10"></th><th>Row</th><th>Company</th><th>Contact</th><th>Email</th><th>Website</th><th>Status</th></tr></thead><tbody>
            @foreach($rows as $r)
                <tr @class(['bg-[#fdf1ee]' => ! $r->is_valid])>
                    <td><input type="checkbox" name="rows[]" value="{{ $r->id }}" @checked($r->selected) @disabled(! $r->is_valid) aria-label="Select row {{ $r->row_number }}"></td>
                    <td class="text-muted">{{ $r->row_number }}</td>
                    <td><b>{{ $r->data['company_name'] ?? '—' }}</b><p class="text-xs text-muted">{{ $r->data['industry'] ?? '' }} {{ $r->data['country'] ?? '' }}</p></td>
                    <td>{{ $r->data['contact_name'] ?? '—' }}</td><td>{{ $r->data['email'] ?? '—' }}</td><td>{{ $r->data['website'] ?? '—' }}</td>
                    <td>@if(! $r->is_valid)<x-core::badge tone="red">Invalid</x-core::badge><ul class="mt-1 text-xs text-[#8a2b1c]">@foreach($r->errors ?? [] as $m)<li>{{ $m }}</li>@endforeach</ul>
                        @elseif($r->is_duplicate)<x-core::badge tone="amber">Duplicate</x-core::badge><p class="mt-1 text-xs text-muted">{{ $r->duplicate_reason }}</p>
                        @else<x-core::badge tone="lime">Valid</x-core::badge>@endif</td></tr>
            @endforeach</tbody></table></div>
            <div class="p-4">{{ $rows->links() }}</div>
        </div>
        <div class="flex gap-3"><button class="btn btn-primary">Create campaign and start processing</button></div>
    </form>
    <form method="POST" action="{{ route('admin.outreach.imports.destroy', $import) }}" class="mt-3" data-confirm="Discard this import?">@csrf @method('DELETE')<button class="btn btn-soft btn-sm">Discard import</button></form>
</x-core::layouts.dashboard>
