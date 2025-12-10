@props([
    'type' => 'button',
    'variant' => 'primary', // primary, secondary, success, warning, danger, info, dark, light
    'size' => '', // sm, lg, xl
    'outline' => false,
    'ghost' => false,
    'pill' => false,
    'square' => false,
    'disabled' => false,
    'block' => false,
    'icon' => null,
    'iconPosition' => 'start', // start, end
    'href' => null,
    'loading' => false,
])

@php
    $classes = collect(['btn']);
    
    // Variant classes
    if ($ghost) {
        $classes->push("btn-ghost-{$variant}");
    } elseif ($outline) {
        $classes->push("btn-outline-{$variant}");
    } else {
        $classes->push("btn-{$variant}");
    }
    
    // Size classes
    if ($size) {
        $classes->push("btn-{$size}");
    }
    
    // Style modifiers
    if ($pill) $classes->push('btn-pill');
    if ($square) $classes->push('btn-square');
    if ($block) $classes->push('btn-block');
    if ($disabled) $classes->push('disabled');
    if ($loading) $classes->push('btn-loading');
    
    $tag = $href ? 'a' : 'button';
    $attributes = $attributes->merge([
        'class' => $classes->join(' ')
    ]);
    
    if ($href) {
        $attributes = $attributes->merge(['href' => $href]);
    } else {
        $attributes = $attributes->merge(['type' => $type]);
    }
    
    if ($disabled && !$href) {
        $attributes = $attributes->merge(['disabled' => true]);
    }
@endphp

<{{ $tag }} {{ $attributes }}>
    @if($icon && $iconPosition === 'start')
        <svg class="icon icon-tabler me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <use href="#tabler-{{ $icon }}"></use>
        </svg>
    @endif
    
    {{ $slot }}
    
    @if($icon && $iconPosition === 'end')
        <svg class="icon icon-tabler ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <use href="#tabler-{{ $icon }}"></use>
        </svg>
    @endif
</{{ $tag }}>