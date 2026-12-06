@props(['data', 'contactUrl' => '#contact'])
<section class="lp-sec lp-cta"><div class="lp-wrap"><h2>{{ $data['title'] }}</h2>@if(!empty($data['body']))<p>{{ $data['body'] }}</p>@endif<a class="lp-btn" href="{{ $contactUrl }}">{{ $data['button_label'] }}</a></div></section>
