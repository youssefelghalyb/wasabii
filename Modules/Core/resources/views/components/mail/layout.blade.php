@props(['preheader' => '', 'title' => config('core.brand.name')])
@php
    $brand = config('core.brand.name');
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="supported-color-schemes" content="light">
<title>{{ $title }}</title>
<style>
    body{margin:0;padding:0;width:100%!important;background:#f3f1ea;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%}
    table{border-collapse:collapse}
    img{border:0;line-height:100%;outline:none;text-decoration:none}
    a{color:#4b5f35}
    .serif{font-family:Georgia,'Times New Roman',serif}
    @media only screen and (max-width:620px){
        .shell{width:100%!important}
        .px{padding-left:22px!important;padding-right:22px!important}
        .h1{font-size:30px!important;line-height:34px!important}
        .stack{display:block!important;width:100%!important}
    }
</style>
</head>
<body style="margin:0;padding:0;background:#f3f1ea;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">{{ $preheader }}&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f1ea;">
<tr><td align="center" style="padding:32px 14px 40px;">

    <table role="presentation" class="shell" width="600" cellpadding="0" cellspacing="0" style="width:600px;max-width:600px;">
        {{-- Wordmark --}}
        <tr><td style="padding:0 6px 18px;" align="left">
            <table role="presentation" cellpadding="0" cellspacing="0"><tr>
                <td style="background:#2b3029;border-radius:10px;padding:9px 14px 8px;">
                    <span style="font-family:'Arial Narrow',Impact,Arial,sans-serif;font-weight:900;font-size:19px;letter-spacing:2px;color:#ffffff;text-transform:uppercase;">{{ strtoupper($brand) }}</span><span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:#a6ff5e;margin-left:5px;"></span>
                </td>
                <td style="padding-left:12px;font-family:Arial,Helvetica,sans-serif;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#6a6d64;">{{ config('core.brand.tagline') }}</td>
            </tr></table>
        </td></tr>

        {{-- Card --}}
        <tr><td style="background:#fdfdf9;border:1px solid #d6d3c8;border-radius:18px;overflow:hidden;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr><td style="height:6px;background:#4b5f35;background-image:linear-gradient(90deg,#4b5f35,#a6ff5e);line-height:6px;font-size:6px;">&nbsp;</td></tr>
                <tr><td class="px" style="padding:40px 44px 36px;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:26px;color:#1f221c;">
                    {{ $slot }}
                </td></tr>
            </table>
        </td></tr>

        {{-- Footer --}}
        <tr><td class="px" style="padding:26px 18px 0;font-family:Arial,Helvetica,sans-serif;font-size:12.5px;line-height:20px;color:#6a6d64;" align="center">
            <p style="margin:0 0 6px;"><strong style="color:#1f221c;">{{ $brand }} Software &amp; Studio</strong></p>
            <p style="margin:0 0 6px;">{!! nl2br(e(config('core.brand.address'))) !!}</p>
            <p style="margin:0;"><a href="mailto:{{ config('core.brand.email') }}" style="color:#4b5f35;text-decoration:none;">{{ config('core.brand.email') }}</a> &nbsp;·&nbsp; <a href="{{ url('/') }}" style="color:#4b5f35;text-decoration:none;">{{ parse_url(url('/'), PHP_URL_HOST) }}</a></p>
            <p style="margin:14px 0 0;color:#9a9c92;">You are receiving this email because of activity on your {{ $brand }} account or enquiry.</p>
        </td></tr>
    </table>

</td></tr>
</table>
</body>
</html>
