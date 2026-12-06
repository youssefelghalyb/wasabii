<x-core::mail.layout :preheader="$email->subject" title="Website concept">
    <div style="margin:0 0 18px;padding:12px 14px;border-radius:12px;background:#fff4d6;border:1px solid #f0d58a;font-size:13px;color:#6b5200;">
        <strong>TEST MODE.</strong> This message was NOT sent to the contact. Intended recipient: <strong>{{ $intended }}</strong> · Delivered only to: <strong>{{ $actual }}</strong>
    </div>
    @foreach(preg_split("/\n{2,}/", trim($body)) as $paragraph)
        <p style="margin:0 0 14px;line-height:1.65;">{!! nl2br(e($paragraph)) !!}</p>
    @endforeach
    @if($previewUrl)
        <x-core::mail.button :url="$previewUrl">View the website concept</x-core::mail.button>
    @endif
</x-core::mail.layout>
