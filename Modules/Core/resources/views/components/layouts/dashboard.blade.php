@props(['title' => 'Dashboard', 'area' => 'admin'])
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
@php($user = auth()->user())
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-night/60 backdrop-blur-sm lg:hidden" data-sidebar-toggle></div>
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-[272px] -translate-x-full flex-col bg-night px-3 pb-3 pt-5 text-cream transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        <a href="{{ route($user->role->homeRoute()) }}" class="mb-1 flex items-center gap-3 px-3 pb-5">
            <span class="logo-word text-[22px] leading-none">WASSABII</span>
            <span class="rounded-full border border-lime/40 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[.14em] text-lime">{{ $area === 'admin' ? 'Admin' : 'Client' }}</span>
        </a>
        <nav class="flex-1 space-y-0.5 overflow-y-auto pb-4 pr-1">
            @include($area.'::partials.nav')
        </nav>
        <div class="mt-2 rounded-xl bg-white/5 p-3">
            <div class="flex items-center gap-3">
                <x-core::avatar :name="$user->name" dark />
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                    <p class="truncate text-xs text-cream/50">{{ $area === 'client' ? ($user->client?->company ?? 'Client') : $user->role->label() }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="flex size-8 items-center justify-center rounded-lg text-cream/60 transition hover:bg-white/10 hover:text-white" title="Sign out" aria-label="Sign out"><x-core::icon name="logout" class="size-[18px]" /></button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-cream/85 px-4 backdrop-blur-md sm:px-8 no-print">
            <button type="button" class="btn btn-soft btn-icon lg:hidden" data-sidebar-toggle aria-label="Open menu"><x-core::icon name="menu" /></button>
            <p class="hidden text-sm text-muted sm:block">{{ now()->format('l, F j') }}</p>
            <div class="ml-auto flex items-center gap-2">
                <a href="{{ route('website.home') }}" target="_blank" class="btn btn-soft btn-sm"><x-core::icon name="external" class="size-4" /> <span class="hidden sm:inline">View website</span></a>
                <a href="{{ route('account.profile') }}" class="btn btn-soft btn-sm"><x-core::icon name="user" class="size-4" /> <span class="hidden sm:inline">Profile</span></a>
            </div>
        </header>
        <main class="mx-auto w-full max-w-[1280px] flex-1 px-4 py-8 sm:px-8 sm:py-10">
            <x-core::flash />
            {{ $slot }}
        </main>
        <footer class="px-8 pb-8 text-xs text-muted no-print">© {{ date('Y') }} {{ config('core.brand.name') }} · Software &amp; Studio</footer>
    </div>
</div>
</body>
</html>
