@props(['title' => 'Sign in'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} · {{ config('core.brand.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@900&family=Instrument+Sans:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,400;6..72,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
<div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
    <section class="relative hidden overflow-hidden bg-forest text-cream lg:flex lg:flex-col lg:justify-between lg:p-12">
        <div class="absolute inset-0 opacity-60" style="background:radial-gradient(60% 50% at 20% 10%,rgba(166,255,94,.22),transparent 70%),radial-gradient(50% 40% at 90% 90%,rgba(75,95,53,.7),transparent 70%)"></div>
        <div class="absolute inset-0 opacity-[.07]" style="background-image:radial-gradient(#a6ff5e 1.5px,transparent 1.5px);background-size:22px 22px"></div>
        <a href="{{ route('website.home') }}" class="relative z-10 flex items-center gap-3"><span class="logo-word text-[30px] leading-none">WASSABII</span><span class="border-l border-white/20 pl-3 text-[10.5px] font-semibold uppercase leading-tight tracking-[.14em] text-cream/60">Software<br>Studio</span></a>
        <div class="relative z-10 max-w-lg">
            <p class="eyebrow !text-sage">Your project, in one place</p>
            <h2 class="mt-4 font-serif text-[56px] leading-[.98] tracking-tight">Clear plans.<br>Visible progress.</h2>
            <p class="mt-5 max-w-md text-[17px] text-cream/70">Follow your project phase by phase, request changes, and keep your invoices and payments together.</p>
        </div>
        <p class="relative z-10 text-xs text-cream/50">© {{ date('Y') }} {{ config('core.brand.name') }}</p>
    </section>
    <section class="flex items-center justify-center px-5 py-12 sm:px-10">
        <div class="w-full max-w-[420px]">
            <a href="{{ route('website.home') }}" class="mb-10 flex items-center gap-3 lg:hidden"><span class="logo-word rounded bg-forest px-2 py-1 text-[24px] leading-none">WASSABII</span></a>
            {{ $slot }}
        </div>
    </section>
</div>
</body>
</html>
