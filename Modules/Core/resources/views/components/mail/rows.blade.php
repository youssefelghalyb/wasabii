@props(['rows' => []])
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0;">
@foreach($rows as $label => $value)
    <tr>
        <td style="padding:7px 0;width:38%;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#6a6d64;vertical-align:top;">{{ $label }}</td>
        <td style="padding:7px 0;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:600;color:#1f221c;vertical-align:top;">{{ $value }}</td>
    </tr>
@endforeach
</table>
