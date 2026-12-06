@props(['data'])
<section class="lp-sec" id="about"><div class="lp-wrap"><h2>{{ $data['title'] }}</h2>@if(!empty($data['body']))<p class="lp-lead">{{ $data['body'] }}</p>@endif</div></section>
