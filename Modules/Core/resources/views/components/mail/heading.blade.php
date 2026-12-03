@props(['eyebrow' => null])
@if($eyebrow)
<p style="margin:0 0 12px;font-family:Arial,Helvetica,sans-serif;font-size:11.5px;letter-spacing:2.2px;text-transform:uppercase;font-weight:700;color:#4b5f35;">{{ $eyebrow }}</p>
@endif
<h1 class="h1 serif" style="margin:0 0 18px;font-family:Georgia,'Times New Roman',serif;font-weight:400;font-size:36px;line-height:40px;letter-spacing:-0.8px;color:#1f221c;">{{ $slot }}</h1>
