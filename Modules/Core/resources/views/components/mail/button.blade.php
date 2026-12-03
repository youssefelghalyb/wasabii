@props(['url', 'tone' => 'primary'])
@php
    $bg = $tone === 'primary' ? '#4b5f35' : '#ffffff';
    $fg = $tone === 'primary' ? '#ffffff' : '#1f221c';
    $border = $tone === 'primary' ? '#4b5f35' : '#1f221c';
@endphp
<table role="presentation" cellpadding="0" cellspacing="0" style="margin:26px 0 8px;"><tr>
    <td style="border-radius:4px;background:{{ $bg }};border:1.5px solid {{ $border }};">
        <a href="{{ $url }}" style="display:inline-block;padding:15px 28px;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:700;color:{{ $fg }};text-decoration:none;border-radius:4px;">{{ $slot }} &nbsp;&rarr;</a>
    </td>
</tr></table>
