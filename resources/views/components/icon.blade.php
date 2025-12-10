@props([
    'name' => 'home',
    'size' => 24,
    'stroke' => 2,
    'color' => 'currentColor',
])

@php
    $attributes = $attributes->merge([
        'class' => 'icon icon-tabler',
        'width' => $size,
        'height' => $size,
        'viewBox' => '0 0 24 24',
        'stroke-width' => $stroke,
        'stroke' => $color,
        'fill' => 'none',
        'stroke-linecap' => 'round',
        'stroke-linejoin' => 'round',
    ]);
@endphp

<svg {{ $attributes }}>
    <use href="#tabler-{{ $name }}"></use>
</svg>