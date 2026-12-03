@props(['title' => 'Tell us what you’re making.', 'text' => 'Share a few lines about the project. We will come back with the right people and one brief.'])
<section class="cta">
  <div class="wrap">
    <div class="cta-in">
      <div class="r"><p class="eyebrow">Start a project</p><h2 class="h2" style="margin-top:16px">{{ $title }}</h2><p class="lede" style="color:rgba(255,255,255,.78);margin-top:18px">{{ $text }}</p></div>
      <a class="btn r" href="{{ route('website.contact') }}">Start a project <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="square"><path d="M5 19L19 5M8 5h11v11"/></svg></a>
    </div>
  </div>
</section>
