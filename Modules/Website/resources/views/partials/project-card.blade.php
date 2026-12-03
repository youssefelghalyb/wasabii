@php
    $isSoftware = $project->category === 'software';
    $label = $isSoftware ? 'Software' : 'Studio';
@endphp
<article class="pcard" data-cat="{{ $project->category }}" data-scene="{{ $project->scene }}" data-image="{{ $project->image_url }}" data-title="{{ $project->title }}" data-status="{{ $project->client_name ? $project->client_name.' · ' : '' }}{{ $label }}" data-description="{{ $project->summary }}" data-disclaimer="{{ $project->disclaimer }}">
  <div class="pm">
    @if($project->image_url)
      <div class="ph img" style="background-image:url('{{ $project->image_url }}')"></div>
    @elseif($project->scene === 'studio')
      <div class="ph photo p-wide"></div><div class="corners"></div><span class="rec"><i></i>Wassabii Studios</span>
    @elseif($project->scene)
      <div class="ph"><svg class="art" viewBox="0 0 800 560" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Illustration of {{ $project->title }}"><use href="#scene-{{ $project->scene }}"/></svg></div>
    @endif
  </div>
  <div class="pbody">
    <div class="pmeta"><b>{{ $label }}</b><span>{{ $project->client_name ?: 'Concept' }}</span></div>
    <h3>{{ $project->title }}</h3>
    <p>{{ $project->summary }}</p>
    @if($project->tags)<div class="tags">@foreach($project->tags as $tag)<span>{{ $tag }}</span>@endforeach</div>@endif
    @if($project->disclaimer)
    <details><summary>Scope and guardrails</summary><p>{{ $project->disclaimer }}</p></details>
    @endif
    <div class="pfoot"><button class="link" type="button" data-open>View {{ $project->scene === 'studio' ? 'example' : 'project' }}</button>@if($project->url)<a class="link" href="{{ $project->url }}" target="_blank" rel="noopener">Visit site</a>@endif</div>
  </div>
</article>
