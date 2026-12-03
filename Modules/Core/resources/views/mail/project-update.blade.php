<x-core::mail.layout :preheader="$update->title" title="Project update">
    <x-core::mail.heading :eyebrow="'Project update · '.$project->title">{{ $update->title }}</x-core::mail.heading>
    @if($update->body)
    <div style="margin:0 0 6px;white-space:pre-line;">{{ $update->body }}</div>
    @endif
    <x-core::mail.panel title="Overall progress">
        <p style="margin:0;font-size:28px;font-family:Georgia,serif;letter-spacing:-.5px;">{{ $project->progress }}%<span style="font-size:14px;font-family:Arial,sans-serif;color:#6a6d64;letter-spacing:0;"> &nbsp;complete</span></p>
        <x-core::mail.progress :value="$project->progress" />
    </x-core::mail.panel>
    <p style="margin:0;font-size:13.5px;color:#6a6d64;">Posted by {{ $update->author?->name ?? config('core.brand.name') }} · {{ $update->created_at->format('M j, Y') }}</p>
    <x-core::mail.button :url="route('client.projects.show', $project)">View project</x-core::mail.button>
</x-core::mail.layout>
