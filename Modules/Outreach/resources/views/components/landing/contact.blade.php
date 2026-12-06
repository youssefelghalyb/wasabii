@props(['data', 'contactEmail' => null])
<section class="lp-sec" id="contact"><div class="lp-wrap"><h2>{{ $data['title'] }}</h2><p class="lp-lead">{{ $data['body'] }}</p>
    @if($contactEmail)<p style="margin-top:22px"><a class="lp-btn alt" href="mailto:{{ $contactEmail }}?subject={{ rawurlencode('Website concept enquiry') }}">Contact {{ config('core.brand.name') }}</a></p>@endif
</div></section>
