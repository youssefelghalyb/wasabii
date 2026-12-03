@props(['title' => null])
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:22px 0;background:#f3f1ea;border:1px solid #e0ddd1;border-radius:12px;">
<tr><td style="padding:20px 22px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:24px;color:#1f221c;">
    @if($title)<p style="margin:0 0 10px;font-size:11.5px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#6a6d64;">{{ $title }}</p>@endif
    {{ $slot }}
</td></tr>
</table>
