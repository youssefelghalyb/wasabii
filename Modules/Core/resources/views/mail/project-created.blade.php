<x-core::mail.layout :preheader="'Your project '.$project->title.' is set up in your client dashboard.'" title="Project created">
    <x-core::mail.heading eyebrow="New project">Your project is set up.</x-core::mail.heading>
    <p style="margin:0 0 14px;">We have created <strong>{{ $project->title }}</strong> in your client dashboard. You can follow the plan, add requests and see invoices there as the work moves forward.</p>
    <x-core::mail.panel title="At a glance">
        <x-core::mail.rows :rows="array_filter([
            'Project' => $project->title,
            'Service' => $project->type->label(),
            'Status' => $project->status->label(),
            'Start' => $project->start_date?->format('M j, Y'),
            'Target date' => $project->due_date?->format('M j, Y'),
            'Project lead' => $project->manager?->name,
        ])" />
    </x-core::mail.panel>
    @if($project->phases->isNotEmpty())
    <p style="margin:0 0 8px;font-size:11.5px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#6a6d64;">The plan</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        @foreach($project->phases as $phase)
        <tr><td style="width:34px;padding:6px 0;vertical-align:top;font-family:Georgia,serif;font-size:20px;color:#4b5f35;">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
            <td style="padding:6px 0;border-bottom:1px solid #ece9df;"><strong>{{ $phase->title }}</strong><br><span style="color:#6a6d64;font-size:14px;">{{ $phase->description }}</span></td></tr>
        @endforeach
    </table>
    @endif
    <x-core::mail.button :url="route('client.projects.show', $project)">Open project</x-core::mail.button>
</x-core::mail.layout>
