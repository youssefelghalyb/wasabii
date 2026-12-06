@props(['data'])
<section class="lp-sec"><div class="lp-wrap"><h2>{{ $data['title'] }}</h2>
    <div class="lp-grid">@foreach($data['items'] as $item)
        <blockquote class="lp-card lp-quote" style="margin:0">“{{ $item['quote'] }}”@if(!empty($item['author']))<small>{{ $item['author'] }}</small>@endif</blockquote>
    @endforeach</div>
</div></section>
