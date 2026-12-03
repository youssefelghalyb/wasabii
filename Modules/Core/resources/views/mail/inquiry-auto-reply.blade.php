<x-core::mail.layout preheader="Thanks for reaching out — a real person will reply shortly." title="We got your brief">
    <x-core::mail.heading eyebrow="Thank you">We got your brief, {{ strtok($inquiry->name, ' ') }}.</x-core::mail.heading>
    <p style="margin:0 0 14px;">Thanks for telling us about your project. Someone from the {{ config('core.brand.name') }} team will read it and come back to you within <strong>one working day</strong> with the right people and a next step.</p>
    <x-core::mail.panel title="Your message">
        <p style="margin:0 0 8px;"><x-core::mail.pill tone="olive">{{ $inquiry->need }}</x-core::mail.pill></p>
        <div style="white-space:pre-line;color:#3d4037;">{{ \Illuminate\Support\Str::limit($inquiry->details, 600) }}</div>
    </x-core::mail.panel>
    <x-core::mail.button :url="route('website.projects')" tone="secondary">See our work while you wait</x-core::mail.button>
</x-core::mail.layout>
