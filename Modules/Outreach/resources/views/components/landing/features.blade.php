@props(['data'])
<section class="lp-sec"><div class="lp-wrap"><h2>{{ $data['title'] }}</h2>
    <div class="lp-grid">@foreach($data['items'] as $i => $item)
        <div class="lp-card"><span class="n">{{ $i + 1 }}</span><h3>{{ $item['title'] }}</h3>@if(!empty($item['description']))<p>{{ $item['description'] }}</p>@endif</div>
    @endforeach</div>
</div></section>
