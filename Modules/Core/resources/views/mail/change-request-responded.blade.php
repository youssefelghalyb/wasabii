@php $tone = $request->status->tone(); @endphp
<x-core::mail.layout :preheader="'Your request is now '.strtolower($request->status->label()).'.'" title="Request update">
    <x-core::mail.heading eyebrow="Update on your request">{{ $request->title }}</x-core::mail.heading>
    <p style="margin:0 0 16px;">Status: <x-core::mail.pill :tone="$tone">{{ $request->status->label() }}</x-core::mail.pill> &nbsp;<span style="color:#6a6d64;font-size:14px;">on {{ $request->project->title }}</span></p>
    @if($request->admin_response)
    <x-core::mail.panel title="Our response">
        <div style="white-space:pre-line;">{{ $request->admin_response }}</div>
    </x-core::mail.panel>
    @endif
    @if($request->estimated_cost !== null)
    <x-core::mail.panel title="Estimate">
        <p style="margin:0;font-size:28px;font-family:Georgia,serif;letter-spacing:-.5px;">{{ money($request->estimated_cost) }}</p>
        <p style="margin:4px 0 0;font-size:13.5px;color:#6a6d64;">Estimated additional cost for this change.</p>
    </x-core::mail.panel>
    @endif
    <x-core::mail.button :url="route('client.requests.show', $request)">View request</x-core::mail.button>
</x-core::mail.layout>
