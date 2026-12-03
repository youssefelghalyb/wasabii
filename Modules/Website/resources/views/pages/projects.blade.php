<x-website::layouts.app title="Projects" active="projects" description="Software and studio work from Wassabii, shown plainly.">
<section class="phero" style="padding-bottom:0">
  <div class="wrap">
    <p class="eyebrow">Projects</p>
    <h1 class="h1">Software and studio work, shown plainly.</h1>
    <p class="lede">Interfaces and sets from our work. Client projects are shown only with their approval.</p>
  </div>
</section>

<section class="work" id="work" style="padding-top:clamp(24px,4vw,56px)">
  <div class="wrap">
    <div class="filters">
      <div class="fchips" role="group" aria-label="Filter work">
        <button class="fchip" type="button" data-f="all" aria-pressed="true">All</button>
        <button class="fchip" type="button" data-f="software" aria-pressed="false">Software</button>
        <button class="fchip" type="button" data-f="studio" aria-pressed="false">Studio</button>
      </div>
      <p class="fcount" id="fcount" aria-live="polite">Showing all projects.</p>
    </div>
    <div class="pgrid" id="pgrid">
      @forelse($projects as $project)
        @include('website::partials.project-card', ['project' => $project])
      @empty
        <p class="pempty">Projects are coming soon.</p>
      @endforelse
    </div>
  </div>
</section>
@include('website::partials.cta', ['title' => 'Have something in mind?'])
</x-website::layouts.app>
