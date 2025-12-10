@props([
    'variant' => 'primary', // primary, secondary, success, warning, danger, info, dark, light
    'outline' => false,
    'pill' => false,
    'size' => '', // xs, sm, md, lg
])

@php
    $classes = collect(['badge']);
    
    if ($outline) {
        $classes->push("badge-outline-{$variant}");
    } else {
        $classes->push("bg-{$variant}");
        
        // Add appropriate text color for contrast
        $lightBackgrounds = ['warning', 'light', 'yellow'];
        if (in_array($variant, $lightBackgrounds)) {
            $classes->push('text-dark');
        } else {
            $classes->push('text-white');
        }
    }
    
    if ($pill) {
        $classes->push('badge-pill');
    }
    
    if ($size) {
        $classes->push("badge-{$size}");
    }
    
    $attributes = $attributes->merge([
        'class' => $classes->join(' ')
    ]);
@endphp

<span {{ $attributes }}>{{ $slot }}</span>