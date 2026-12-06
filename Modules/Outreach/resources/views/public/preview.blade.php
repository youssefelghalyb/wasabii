<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="referrer" content="no-referrer">
    <title>{{ $config['seo']['title'] }} · Website concept</title>
    @if(!empty($config['seo']['description']))<meta name="description" content="{{ $config['seo']['description'] }}">@endif
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@900&family=Instrument+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body{margin:0}.bar{position:sticky;top:0;z-index:50;display:flex;flex-wrap:wrap;gap:8px 16px;align-items:center;justify-content:space-between;padding:10px 20px;background:#14181a;color:#f3f1ea;font:600 13px/1.4 system-ui,sans-serif}.bar a{color:#a6ff5e;text-decoration:none}.bar span.tag{background:#a6ff5e;color:#14181a;border-radius:999px;padding:2px 10px;margin-right:8px;font-weight:800;text-transform:uppercase;letter-spacing:.08em;font-size:11px}</style>
</head>
<body>
    @unless($embedded ?? false)
    <div class="bar" role="note">
        <div><span class="tag">Website concept</span>A design idea prepared for {{ $config['brand']['name'] }} by {{ config('core.brand.name') }}. Not a live site.</div>
        <a href="mailto:{{ $contactEmail }}?subject={{ rawurlencode('Website concept for '.$config['brand']['name']) }}">Talk to {{ config('core.brand.name') }} →</a>
    </div>
    @endunless
    <x-outreach::landing.page :config="$config" :contact-email="$contactEmail" />
</body>
</html>
