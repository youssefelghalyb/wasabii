<x-core::mail.layout :preheader="($request->requester?->name ?? 'A client').' sent a request on '.$request->project->title" title="New client request">
    <x-core::mail.heading eyebrow="Client request">{{ $request->title }}</x-core::mail.heading>
    <x-core::mail.panel>
        <x-core::mail.rows :rows="[
            'Project' => $request->project->title,
            'Client' => $request->project->client->company,
            'From' => $request->requester?->name ?? '—',
            'Type' => $request->type->label(),
            'Priority' => $request->priority->label(),
        ]" />
    </x-core::mail.panel>
    <div style="border-left:3px solid #4b5f35;padding:4px 0 4px 16px;white-space:pre-line;">{{ $request->description }}</div>
    <x-core::mail.button :url="route('admin.projects.show', ['project' => $request->project, 'tab' => 'requests'])">Review request</x-core::mail.button>
</x-core::mail.layout>
