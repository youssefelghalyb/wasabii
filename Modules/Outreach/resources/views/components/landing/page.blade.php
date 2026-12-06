@props(['config', 'contactUrl' => '#contact', 'contactEmail' => null])
@php
    $b = $config['brand'];
    $fonts = ['sans' => "'Instrument Sans', system-ui, -apple-system, 'Segoe UI', sans-serif", 'serif' => "Georgia, 'Times New Roman', serif", 'display' => "'Big Shoulders Display', Impact, 'Arial Narrow', sans-serif"];
    $sections = collect($config['sections'])->where('enabled', true);
    $hex = fn ($c) => ltrim($c, '#');
    // Choose readable text colour on the primary background.
    $lum = (hexdec(substr($hex($b['primary']), 0, 2)) * 299 + hexdec(substr($hex($b['primary']), 2, 2)) * 587 + hexdec(substr($hex($b['primary']), 4, 2)) * 114) / 1000;
    $onPrimary = $lum > 150 ? '#14181a' : '#ffffff';
    $aLum = (hexdec(substr($hex($b['accent']), 0, 2)) * 299 + hexdec(substr($hex($b['accent']), 2, 2)) * 587 + hexdec(substr($hex($b['accent']), 4, 2)) * 114) / 1000;
    $onAccent = $aLum > 150 ? '#14181a' : '#ffffff';
@endphp
<style>
    .lp{--p:{{ $b['primary'] }};--a:{{ $b['accent'] }};--onp:{{ $onPrimary }};--ona:{{ $onAccent }};font-family:{!! $fonts[$b['font']] ?? $fonts['sans'] !!};color:#1b1f1d;background:#fff;line-height:1.6;-webkit-font-smoothing:antialiased}
    .lp *{box-sizing:border-box}.lp h1,.lp h2,.lp h3{line-height:1.15;margin:0;letter-spacing:-.01em}
    .lp-wrap{max-width:1080px;margin:0 auto;padding:0 24px}
    .lp-nav{display:flex;align-items:center;justify-content:space-between;padding:18px 0;gap:16px}
    .lp-brand{display:flex;align-items:center;gap:10px;font-weight:800;font-size:18px;color:inherit;text-decoration:none}
    .lp-brand img{height:34px;width:auto;max-width:140px;object-fit:contain}
    .lp-btn{display:inline-block;border-radius:999px;padding:12px 24px;font-weight:700;font-size:15px;text-decoration:none;background:var(--a);color:var(--ona);border:0}
    .lp-btn.alt{background:var(--p);color:var(--onp)}
    .lp-hero{background:var(--p);color:var(--onp);padding-bottom:84px}
    .lp-hero h1{font-size:clamp(34px,6vw,64px);max-width:16ch;margin-top:64px}
    .lp-hero p{font-size:19px;max-width:56ch;opacity:.85;margin:20px 0 32px}
    .lp-eyebrow{display:inline-block;font-size:12px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--a)}
    .lp-sec{padding:76px 0}.lp-sec:nth-of-type(even){background:#f6f7f5}
    .lp-sec h2{font-size:clamp(26px,4vw,40px);margin-bottom:14px}
    .lp-lead{max-width:68ch;font-size:18px;color:#3d4440}
    .lp-grid{display:grid;gap:20px;margin-top:32px;grid-template-columns:repeat(auto-fit,minmax(240px,1fr))}
    .lp-card{background:#fff;border:1px solid #e3e6e2;border-radius:18px;padding:24px}
    .lp-card h3{font-size:19px;margin-bottom:8px}.lp-card p{margin:0;color:#4a524d;font-size:15px}
    .lp-card .n{display:inline-flex;width:32px;height:32px;border-radius:10px;background:var(--p);color:var(--onp);align-items:center;justify-content:center;font-weight:800;margin-bottom:14px}
    .lp-quote{font-size:18px;font-style:italic}.lp-quote small{display:block;margin-top:12px;font-style:normal;font-weight:700;color:#4a524d}
    .lp-cta{background:var(--p);color:var(--onp);text-align:center}.lp-cta p{opacity:.85;margin:0 auto 26px;max-width:52ch}
    .lp-foot{padding:32px 0;border-top:1px solid #e3e6e2;font-size:14px;color:#5b635e}
</style>
<div class="lp">
    @php($hero = $sections->firstWhere('type', 'hero'))
    <header class="lp-hero">
        <div class="lp-wrap">
            <div class="lp-nav">
                <span class="lp-brand">@if($b['logo_url'])<img src="{{ $b['logo_url'] }}" alt="" loading="lazy" referrerpolicy="no-referrer">@endif {{ $b['name'] }}</span>
                <a class="lp-btn" href="{{ $contactUrl }}">{{ $hero['data']['cta_label'] ?? 'Get in touch' }}</a>
            </div>
            @if($hero)
                @if(!empty($hero['data']['eyebrow']))<span class="lp-eyebrow" style="margin-top:40px">{{ $hero['data']['eyebrow'] }}</span>@endif
                <h1 style="{{ empty($hero['data']['eyebrow']) ? '' : 'margin-top:14px' }}">{{ $hero['data']['headline'] }}</h1>
                @if(!empty($hero['data']['subheadline']))<p>{{ $hero['data']['subheadline'] }}</p>@endif
                <a class="lp-btn" href="{{ $contactUrl }}">{{ $hero['data']['cta_label'] }}</a>
            @endif
        </div>
    </header>
    @foreach($sections->where('type', '!=', 'hero') as $section)
        <x-dynamic-component :component="'outreach::landing.'.$section['type']" :data="$section['data']" :contact-url="$contactUrl" :contact-email="$contactEmail" :brand="$b" />
    @endforeach
    <footer class="lp-foot"><div class="lp-wrap">© {{ date('Y') }} {{ $b['name'] }} · Website concept</div></footer>
</div>
