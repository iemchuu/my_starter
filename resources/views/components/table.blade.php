@props([
    'striped' => false,
    'hover' => false,
    'responsive' => true,
    'small' => false,
    'borderless' => false,
])

@php
    $classes = collect(['table']);
    
    if ($striped) $classes->push('table-striped');
    if ($hover) $classes->push('table-hover');
    if ($small) $classes->push('table-sm');
    if ($borderless) $classes->push('table-borderless');
    
    $tableAttributes = $attributes->merge([
        'class' => $classes->join(' ')
    ]);
@endphp

@if($responsive)
    <div class="table-responsive">
        <table {{ $tableAttributes }}>
            {{ $slot }}
        </table>
    </div>
@else
    <table {{ $tableAttributes }}>
        {{ $slot }}
    </table>
@endif