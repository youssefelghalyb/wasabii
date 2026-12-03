<x-website::layouts.app active="home">
<section class="hero">
  <div class="wrap" style="width:100%">
    <div class="hero-top">
      <div>
        <p class="eyebrow">One team · Two ways in</p>
        <h1 class="h1" id="h1">What are we making together?</h1>
      </div>
      <div>
        <p>Choose where to begin. If the project crosses disciplines, we will bring the right parts of Wassabii together around one brief.</p>
        <a class="link" href="{{ route('website.contact') }}">Not sure? Tell us about the project</a>
      </div>
    </div>
  </div>
  <div class="split">
    <a class="pane a" href="{{ route('website.services') }}#software">
      <div class="ph" data-pane><svg class="art" viewBox="0 0 1000 590" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><use href="#scene-hero"/></svg></div>
      <div class="txt"><span class="tag">Build</span><h2>Build Software</h2><p>Mobile apps, ERP systems and web platforms designed around how your business works.</p><span class="more">Explore Software <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="square" aria-hidden="true"><path d="M5 19L19 5M8 5h11v11"/></svg></span></div>
    </a>
    <a class="pane b" href="{{ route('website.services') }}#studio">
      <div class="ph photo p-hero" data-pane></div><div class="corners"></div><span class="rec"><i></i>Wassabii Studios</span>
      <div class="txt"><span class="tag">Record</span><h2>Book a Studio</h2><p>The room, crew, sound and finish for a conversation worth keeping.</p><span class="more">Explore Studios <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="square" aria-hidden="true"><path d="M5 19L19 5M8 5h11v11"/></svg></span></div>
    </a>
  </div>
</section>

<section class="work">
  <div class="wrap">
    <div class="sec-grid r">
      <p class="eyebrow">What we do</p>
      <div>
        <h2 class="h2">Software that runs the business. Studios that tell the story.</h2>
        <p class="lede">Two disciplines under one roof, one brief and one approval path — each can stand alone, and they connect when a project needs both.</p>
      </div>
    </div>
    <div class="teasers">
      <a class="teaser r" href="{{ route('website.services') }}#software">
        <div><p class="eyebrow">Wassabii Software</p><h3>Build software</h3><p>Mobile apps, ERP systems, web platforms and internal tools, with a client dashboard to follow every phase.</p></div>
        <span class="more">See software services <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="square"><path d="M5 19L19 5M8 5h11v11"/></svg></span>
      </a>
      <a class="teaser dark r" href="{{ route('website.services') }}#studio">
        <div><p class="eyebrow">Wassabii Studios</p><h3>Make the room part of the story</h3><p>Podcast sets, studio rental, filming and photography, sound and post-production — hosting and editing in one place.</p></div>
        <span class="more">See studio services <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="square"><path d="M5 19L19 5M8 5h11v11"/></svg></span>
      </a>
    </div>
  </div>
</section>

@if($featured->isNotEmpty())
<section class="process" style="padding-bottom:clamp(40px,6vw,80px)">
  <div class="wrap">
    <div class="sec-grid r">
      <p class="eyebrow">Selected work</p>
      <div><h2 class="h2">Shown plainly.</h2><p class="lede">A few examples from the work. Client work is shown only with approval.</p></div>
    </div>
    <div class="pgrid" style="margin-top:clamp(32px,5vw,60px)">
      @foreach($featured as $project)@include('website::partials.project-card', ['project' => $project])@endforeach
    </div>
    <div class="acts r" style="margin-top:36px"><a class="btn" href="{{ route('website.projects') }}">All projects</a></div>
  </div>
</section>
@endif

@include('website::partials.process')

<section class="about" id="about" style="padding-block:clamp(60px,8vw,120px)">
  <div class="wrap">
    <div class="sec-grid">
      <p class="eyebrow">Your dashboard</p>
      <h2 class="h2">Follow every phase, request changes and see your invoices — in one place.</h2>
    </div>
    <div class="cols r"><p>When you work with us, you get a private client dashboard: the plan broken into phases and tasks, live progress, a place to ask for updates or changes, and every invoice and payment.</p></div>
    <div class="partners r"><a class="btn primary" href="{{ route('login') }}">Client login</a><a class="link" href="{{ route('website.about') }}">About Wassabii</a></div>
  </div>
</section>

@include('website::partials.cta')
</x-website::layouts.app>
