@props(['label' => null, 'name', 'hint' => null])
<div {{ $attributes->only('class') }}>
    @if($label)<label class="label" for="{{ $attributes->get('for', $name) }}">{{ $label }}</label>@endif
    {{ $slot }}
    @if($hint)<p class="hint">{{ $hint }}</p>@endif
    @error($name)<p class="error">{{ $message }}</p>@enderror
</div>
