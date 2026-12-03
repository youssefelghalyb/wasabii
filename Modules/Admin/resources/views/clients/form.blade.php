@php($editing = $client->exists)
<x-core::layouts.dashboard :title="$editing ? 'Edit client' : 'New client'" area="admin">
    <x-core::page-header :title="$editing ? 'Edit '.$client->company : 'New client'" eyebrow="Clients" :back="$editing ? route('admin.clients.show', $client) : route('admin.clients.index')" />
    <form method="POST" action="{{ $editing ? route('admin.clients.update', $client) : route('admin.clients.store') }}" class="grid gap-6 lg:grid-cols-3">
        @csrf @if($editing) @method('PUT') @endif
        <div class="card card-pad space-y-5 lg:col-span-2">
            <h2 class="card-title">Company</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-core::field name="company" label="Company / brand"><input id="company" name="company" class="input" required value="{{ old('company', $client->company) }}"></x-core::field>
                <x-core::field name="contact_name" label="Main contact"><input id="contact_name" name="contact_name" class="input" required value="{{ old('contact_name', $client->contact_name) }}"></x-core::field>
                <x-core::field name="email" label="Email"><input id="email" name="email" type="email" class="input" required value="{{ old('email', $client->email) }}"></x-core::field>
                <x-core::field name="phone" label="Phone"><input id="phone" name="phone" class="input" value="{{ old('phone', $client->phone) }}"></x-core::field>
                <x-core::field name="website" label="Website"><input id="website" name="website" type="url" class="input" placeholder="https://" value="{{ old('website', $client->website) }}"></x-core::field>
                <x-core::field name="service_type" label="Service"><select id="service_type" name="service_type" class="input">@foreach(\Modules\Core\Enums\ServiceType::options() as $v => $l)<option value="{{ $v }}" @selected(old('service_type', $client->service_type?->value ?? $client->service_type) === $v)>{{ $l }}</option>@endforeach</select></x-core::field>
            </div>
            <x-core::field name="address" label="Address"><textarea id="address" name="address" class="input" rows="2">{{ old('address', $client->address) }}</textarea></x-core::field>
            <x-core::field name="notes" label="Internal notes" hint="Only visible to the Wassabii team."><textarea id="notes" name="notes" class="input">{{ old('notes', $client->notes) }}</textarea></x-core::field>
        </div>
        <div class="space-y-6">
            <div class="card card-pad space-y-5">
                <h2 class="card-title">Contract</h2>
                <x-core::field name="status" label="Status"><select id="status" name="status" class="input">@foreach(\Modules\Core\Enums\ClientStatus::options() as $v => $l)<option value="{{ $v }}" @selected(old('status', $client->status?->value ?? $client->status) === $v)>{{ $l }}</option>@endforeach</select></x-core::field>
                <x-core::field name="contract_reference" label="Contract reference"><input id="contract_reference" name="contract_reference" class="input" value="{{ old('contract_reference', $client->contract_reference) }}"></x-core::field>
                <x-core::field name="contract_signed_at" label="Signed on"><input id="contract_signed_at" name="contract_signed_at" type="date" class="input" value="{{ old('contract_signed_at', $client->contract_signed_at?->format('Y-m-d')) }}"></x-core::field>
            </div>
            @unless($editing)
            <div class="card card-pad">
                <label class="flex cursor-pointer items-start gap-3"><input type="checkbox" name="open_portal" value="1" class="check mt-1" @checked(old('open_portal', true))>
                    <span><b class="block">Open client dashboard</b><span class="text-sm text-muted">Create a login for the main contact and email them a link to set their password.</span></span></label>
            </div>
            @endunless
            <button class="btn btn-primary w-full py-3">{{ $editing ? 'Save changes' : 'Create client' }}</button>
        </div>
    </form>
</x-core::layouts.dashboard>
