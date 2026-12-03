@props(['tone' => 'olive'])
@php
    $map = ['olive' => ['#e4ecd6', '#3a4a28'], 'lime' => ['#dcffbd', '#2b4a10'], 'amber' => ['#fbefcf', '#7a5a0b'], 'red' => ['#f8dcd6', '#8a2b1c'], 'blue' => ['#dbe7f5', '#25507f'], 'neutral' => ['#e8e4dc', '#4a4d44']];
    [$bg, $fg] = $map[$tone] ?? $map['neutral'];
@endphp
<span style="display:inline-block;padding:4px 11px;border-radius:999px;background:{{ $bg }};color:{{ $fg }};font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:700;letter-spacing:.4px;">{{ $slot }}</span>
