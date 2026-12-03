<x-core::mail.layout :preheader="$inquiry->name.' sent a new brief ('.$inquiry->need.')'" title="New inquiry">
    <x-core::mail.heading eyebrow="New inquiry">{{ $inquiry->name }} wants to talk.</x-core::mail.heading>
    <x-core::mail.panel>
        <x-core::mail.rows :rows="['Name' => $inquiry->name, 'Email' => $inquiry->email, 'Interested in' => $inquiry->need, 'Received' => $inquiry->created_at->format('M j, Y · H:i')]" />
    </x-core::mail.panel>
    <p style="margin:0 0 6px;font-size:11.5px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#6a6d64;">Project details</p>
    <div style="border-left:3px solid #4b5f35;padding:4px 0 4px 16px;color:#1f221c;white-space:pre-line;">{{ $inquiry->details }}</div>
    <x-core::mail.button :url="route('admin.inquiries.show', $inquiry)">Open in dashboard</x-core::mail.button>
    <p style="margin:12px 0 0;font-size:13.5px;color:#6a6d64;">Tip: hit reply to answer {{ strtok($inquiry->name, ' ') }} directly.</p>
</x-core::mail.layout>
