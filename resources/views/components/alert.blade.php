@props([
    'type' => 'info', // success, info, warning, danger
    'title' => null,
    'dismissible' => false,
    'icon' => null,
    'important' => false,
])

@php
    $classes = collect(['alert']);
    $classes->push("alert-{$type}");
    
    if ($important) {
        $classes->push('alert-important');
    }
    
    if ($dismissible) {
        $classes->push('alert-dismissible');
    }
    
    $attributes = $attributes->merge([
        'class' => $classes->join(' ')
    ]);
    
    $defaultIcons = [
        'success' => 'check',
        'info' => 'info-circle',
        'warning' => 'alert-triangle',
        'danger' => 'alert-circle',
    ];
    
    $alertIcon = $icon ?? $defaultIcons[$type] ?? null;
@endphp

<div {{ $attributes }}>
    @if($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif
    
    @if($alertIcon || $title)
        <h4 class="alert-title">
            @if($alertIcon)
                <svg class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <use href="#tabler-{{ $alertIcon }}"></use>
                </svg>
            @endif
            {{ $title }}
        </h4>
    @endif
    
    <div class="text-secondary">
        {{ $slot }}
    </div>
</div>