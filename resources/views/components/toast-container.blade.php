@props([
    'position' => 'top-end', // top-start, top-center, top-end, middle-start, middle-center, middle-end, bottom-start, bottom-center, bottom-end
    'spacing' => 3,
])

@php
    $classes = collect(['toast-container', 'position-fixed']);
    
    // Position classes
    $positionClasses = [
        'top-start' => ['top-0', 'start-0'],
        'top-center' => ['top-0', 'start-50', 'translate-middle-x'],
        'top-end' => ['top-0', 'end-0'],
        'middle-start' => ['top-50', 'start-0', 'translate-middle-y'],
        'middle-center' => ['top-50', 'start-50', 'translate-middle'],
        'middle-end' => ['top-50', 'end-0', 'translate-middle-y'],
        'bottom-start' => ['bottom-0', 'start-0'],
        'bottom-center' => ['bottom-0', 'start-50', 'translate-middle-x'],
        'bottom-end' => ['bottom-0', 'end-0'],
    ];
    
    if (isset($positionClasses[$position])) {
        foreach ($positionClasses[$position] as $posClass) {
            $classes->push($posClass);
        }
    }
    
    $classes->push("p-{$spacing}");
    
    $attributes = $attributes->merge([
        'class' => $classes->join(' '),
        'style' => 'z-index: 1055;'
    ]);
@endphp

<div {{ $attributes }}>
    {{ $slot }}
</div>