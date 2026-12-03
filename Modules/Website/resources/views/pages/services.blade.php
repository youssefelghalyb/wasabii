<x-website::layouts.app title="Services" active="services" description="Software: mobile apps, ERP systems, web platforms and integrations. Studio: podcast sets, rental, filming, sound and post-production.">
<section class="phero" style="padding-bottom:0">
  <div class="wrap">
    <p class="eyebrow">Services</p>
    <h1 class="h1">Build it. Record it. Finish it.</h1>
    <p class="lede">Choose software, the studio, or both. Every engagement comes with a phased plan and your own client dashboard.</p>
  </div>
</section>

<section class="svc" id="services" data-mode="web" style="margin-top:clamp(28px,4vw,56px)">
  <div class="wrap">
    <div class="toggle" role="tablist" aria-label="Choose a service">
      <span class="ind" aria-hidden="true"></span>
      <button type="button" role="tab" data-mode="web" aria-selected="true">Software</button>
      <button type="button" role="tab" data-mode="studio" aria-selected="false">Studio</button>
    </div>
    <div class="slides">
      <div class="slide s-web on" data-slide="web">
        <div class="copy">
          <p class="eyebrow">Build software</p>
          <h2 class="h2">Software that runs the business.</h2>
          <p class="lede">Mobile apps, ERP systems, web platforms and internal tools, designed around the people who use them every day.</p>
          <ul class="chips"><li>Mobile apps</li><li>ERP systems</li><li>Web platforms and portals</li><li>Integrations and support</li></ul>
          <div class="acts"><a class="btn primary" href="{{ route('website.contact') }}" data-pre="web">Plan my software</a><a class="link" href="{{ route('website.projects') }}?type=software">See software work</a></div>
        </div>
        <figure><div class="frame"><div class="ph" data-par><svg class="art" viewBox="0 0 800 560" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Illustrative ERP dashboard with a mobile app"><use href="#scene-erp"/></svg></div></div><figcaption><b>ERP dashboard and mobile app</b><span>Illustrative interface · not a client project</span></figcaption></figure>
      </div>
      <div class="slide s-studio" data-slide="studio">
        <div class="copy">
          <p class="eyebrow">Wassabii Studios</p>
          <h2 class="h2">Make the room part of the story.</h2>
          <p class="lede">From set and sound to filming, photography and the final edit, the production stays connected.</p>
          <ul class="chips"><li>Podcast sets</li><li>Studio rental</li><li>Filming and photography</li><li>Sound, live and post-production</li></ul>
          <div class="acts"><a class="btn primary" href="{{ route('website.contact') }}" data-pre="studio">Check studio availability</a><a class="link" href="{{ route('website.projects') }}?type=studio">See Studio work</a></div>
        </div>
        <figure><div class="frame"><div class="ph photo p-tight" data-par></div><div class="corners"></div><span class="rec"><i></i>Wassabii Studios</span></div><figcaption><b>Wassabii Studios</b><span>Wassabii podcast set · existing public work</span></figcaption></figure>
      </div>
    </div>
  </div>
</section>

<section class="work">
  <div class="wrap">
    <div class="sec-grid r"><p class="eyebrow">In detail</p><div><h2 class="h2">What each service covers.</h2><p class="lede">Scope is always agreed in writing before work begins.</p></div></div>
    <div class="sdetail">
      <article class="r">
        <p class="eyebrow">Software</p><h3>Build software</h3>
        <p>Custom software for teams and customers, planned in phases and delivered in reviewable iterations.</p>
        <ul><li>Mobile apps for iOS and Android, with the backend built to match</li><li>ERP systems: finance, inventory, sales and HR in one place</li><li>Web platforms, customer portals and marketplaces</li><li>Integrations, automation and ongoing support</li></ul>
      </article>
      <div class="sdetail studio" style="display:contents">
      <article class="r">
        <p class="eyebrow">Studio</p><h3>Host and produce</h3>
        <p>A studio for podcasts, courses and filmed content, with the crew to help you make and edit them.</p>
        <ul><li>Podcast sets with the room, crew, sound and finish handled</li><li>Studio rental for courses, interviews and live sessions</li><li>Filming and photography</li><li>Sound, live streaming and post-production editing</li></ul>
      </article>
      </div>
    </div>
  </div>
</section>

<section class="process">
  <div class="wrap">
    <div class="sec-grid r"><p class="eyebrow">Client dashboard</p><div><h2 class="h2">Every client gets a window into the work.</h2><p class="lede">Once we are under contract, we open your account in the client dashboard.</p></div></div>
    <div class="feat">
      <div class="r"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h10M4 18h6"/></svg></span><h4>A plan you can follow</h4><p>Your project broken into phases and tasks, with live progress as each one completes.</p></div>
      <div class="r"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 12a8 8 0 0 1-11.7 7.1L4 20.5l1.4-4.6A8 8 0 1 1 21 12z"/></svg></span><h4>Requests and changes</h4><p>Ask for updates or changes any time and track our answer, estimate and status.</p></div>
      <div class="r"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg></span><h4>Invoices and payments</h4><p>See every invoice, what has been paid and what is still due, with email receipts.</p></div>
      <div class="r"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16v12H8l-4 4z"/></svg></span><h4>Updates in your inbox</h4><p>We post progress updates and email you when something needs your attention.</p></div>
    </div>
  </div>
</section>

<section class="about" style="padding-block:clamp(60px,8vw,120px)">
  <div class="wrap">
    <div class="sec-grid"><p class="eyebrow">Questions</p><h2 class="h2">Good to know.</h2></div>
    <div class="faq" style="margin-left:calc(min(248px,100%) + clamp(16px,3vw,48px))">
      <details><summary>Can I use only the studio, or only software?</summary><p>Yes. Each service stands alone. When a project crosses disciplines — for example an app plus a launch video — we bring both together under one brief.</p></details>
      <details><summary>How does the client dashboard work?</summary><p>When your contract is signed, we create your account and email you a link to set a password. From there you follow phases and tasks, request changes, and see invoices and payments.</p></details>
      <details><summary>How is the work priced?</summary><p>We scope each project in the define stage and agree the plan, timeline and price in writing. Changes after that go through a request so you always see the impact first.</p></details>
      <details><summary>Who owns the work?</summary><p>You do, once it is paid for. We only publish client work in our portfolio with written approval.</p></details>
    </div>
  </div>
</section>

@include('website::partials.cta')
</x-website::layouts.app>
