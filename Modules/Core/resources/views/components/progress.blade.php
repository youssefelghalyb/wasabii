@props(['value' => 0, 'lime' => false])
<div {{ $attributes->class(['bar', 'bar-lime' => $lime]) }} role="progressbar" aria-valuenow="{{ (int) $value }}" aria-valuemin="0" aria-valuemax="100"><span style="width:{{ max(0, min(100, (int) $value)) }}%"></span></div>
