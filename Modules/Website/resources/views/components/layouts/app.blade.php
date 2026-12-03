@props(['title' => null, 'description' => null, 'active' => 'home'])
@php
    $brand = config('core.brand.name');
    $pageTitle = $title ? $title.' · '.$brand : $brand.' — Software & Studio';
    $desc = $description ?? 'Wassabii builds software — mobile apps, ERP systems and web platforms — and runs studios for podcasts, filming and post-production.';
    $links = ['home' => ['Home', route('website.home')], 'about' => ['About', route('website.about')], 'services' => ['Services', route('website.services')], 'projects' => ['Projects', route('website.projects')], 'contact' => ['Contact', route('website.contact')]];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $desc }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:type" content="website">
<meta name="theme-color" content="#f3f1ea">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@900&family=Instrument+Sans:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,400;6..72,500&display=swap" rel="stylesheet">
<style>:root{--img-studio:url("{{ asset('images/studio.jpg') }}")}</style>
@vite(['resources/css/website.css', 'resources/js/website.js'])
</head>
<body id="top">
@include('website::partials.scenes')
<div class="progress" id="progress"></div>
<div class="ring" id="ring"></div>
<a class="sr" href="#main">Skip to content</a>

<header class="nav" id="nav">
  <div class="nav-in">
    <a class="logo" href="{{ route('website.home') }}" aria-label="{{ $brand }} home">
      <span class="lw" id="navlogo" aria-hidden="true">@foreach(str_split(strtoupper($brand)) as $i => $ch)<span style="--i:{{ $i }}">{{ $ch }}</span>@endforeach</span>
      <small>Software · Studio</small>
    </a>
    <ul id="links">
      @foreach($links as $key => [$label, $url])
        <li><a href="{{ $url }}" @class(['on' => $active === $key])>{{ $label }}</a></li>
      @endforeach
    </ul>
    <div class="nav-r">
      @auth
        <a class="nav-login" href="{{ route(auth()->user()->role->homeRoute()) }}">Dashboard</a>
      @else
        <a class="nav-login" href="{{ route('login') }}">Client login</a>
      @endauth
      <a class="btn" href="{{ route('website.contact') }}">Start a project</a>
      <button class="burger" id="burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="menu"><i></i><i></i></button>
    </div>
  </div>
</header>
<div class="menu" id="menu" aria-hidden="true">
  <nav aria-label="Mobile">
    @foreach($links as $key => [$label, $url])
      <a class="lnk @if($active === $key) on @endif" style="--d:{{ $loop->index }}" href="{{ $url }}"><b>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</b>{{ $label }}</a>
    @endforeach
  </nav>
  <div class="m-foot"><a class="btn primary" href="{{ route('website.contact') }}">Start a project</a>
    @auth <a class="link" href="{{ route(auth()->user()->role->homeRoute()) }}">Dashboard</a>
    @else <a class="link" href="{{ route('login') }}">Client login</a> @endauth
  </div>
</div>

<main id="main">
{{ $slot }}
</main>

<footer class="foot">
  <div class="wrap">
    <div class="foot-wm"><svg id="wm-foot" viewBox="0 0 1400 300" aria-hidden="true"></svg></div>
    <div class="foot-cols">
      <div><h5>{{ $brand }}</h5><ul>
        @foreach($links as [$label, $url])<li><a href="{{ $url }}">{{ $label }}</a></li>@endforeach
        <li><a href="{{ route('login') }}">Client login</a></li></ul></div>
      <div><h5>Software</h5><ul><li><a href="{{ route('website.services') }}#software">Mobile apps</a></li><li><a href="{{ route('website.services') }}#software">ERP systems</a></li><li><a href="{{ route('website.services') }}#software">Web platforms and portals</a></li><li><a href="{{ route('website.services') }}#software">Integrations and support</a></li></ul></div>
      <div><h5>Studio</h5><ul><li><a href="{{ route('website.services') }}#studio">Podcast sets</a></li><li><a href="{{ route('website.services') }}#studio">Studio rental</a></li><li><a href="{{ route('website.services') }}#studio">Filming and photography</a></li><li><a href="{{ route('website.services') }}#studio">Sound, live and post-production</a></li></ul></div>
      <div><h5>Get in touch</h5><ul><li><a href="mailto:{{ config('core.brand.email') }}">{{ config('core.brand.email') }}</a></li><li><span>{{ config('core.brand.phone') }}</span></li><li><a href="{{ route('website.contact') }}">Start a project</a></li></ul></div>
    </div>
    <div class="foot-base"><span>© {{ date('Y') }} {{ $brand }}. All rights reserved.</span><span>Software &amp; Studio · Got the Kick!</span></div>
  </div>
</footer>

<div class="lb" id="lb" role="dialog" aria-modal="true" aria-label="Preview">
  <button class="lb-x" id="lb-x" type="button" aria-label="Close preview">×</button>
  <div class="lb-body">
    <div class="lb-img" id="lb-img"></div>
    <div class="lb-cap"><p class="eyebrow" id="lb-st"></p><h3 id="lb-t"></h3><p id="lb-d"></p><p id="lb-n" style="font-size:13px"></p></div>
  </div>
</div>
</body>
</html>
