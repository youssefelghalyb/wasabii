@props(['campaign', 'action', 'class' => 'btn-soft', 'confirm' => null])
<form method="POST" action="{{ route('admin.outreach.campaigns.action', [$campaign, $action]) }}" @if($confirm) data-confirm="{{ $confirm }}" @endif>@csrf<button class="btn btn-sm {{ $class }}">{{ $slot }}</button></form>
