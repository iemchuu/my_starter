@props([
    'id' => null,
    'title' => null,
    'size' => '', // xs, sm, md, lg, xl, fullscreen
    'position' => 'center', // center, left, right, top, bottom
    'centered' => false,
    'scrollable' => false,
    'backdrop' => 'true', // true, false, static
    'keyboard' => 'true',
    'focus' => 'true',
    'show' => false,
    'type' => null, // danger, success, warning, info (for styling)
    'icon' => null,
    'closable' => true,
    'animation' => true, // Enable/disable fade animation
    'blurIntensity' => 'medium', // light, medium, strong
    'persistent' => false, // Prevent closing via backdrop/ESC
])

@php
    $modalId = $id ?? 'modal-' . uniqid();
    $classes = collect(['modal']);
    
    if ($animation) {
        $classes->push('fade');
    }
    
    if ($show) {
        $classes->push('show');
    }
    
    // Add blur intensity class
    $blurClass = match($blurIntensity) {
        'light' => 'modal-blur-light',
        'strong' => 'modal-blur-strong',
        default => 'modal-blur-medium'
    };
    $classes->push($blurClass);
    
    $dialogClasses = collect(['modal-dialog']);
    
    // Handle size variations
    if ($size) {
        if ($size === 'xs') {
            $dialogClasses->push('modal-xs');
        } elseif ($size === 'md') {
            // md is default, no class needed
        } else {
            $dialogClasses->push("modal-{$size}");
        }
    }
    
    // Handle positioning
    switch ($position) {
        case 'left':
            $dialogClasses->push('modal-dialog-start');
            break;
        case 'right':
            $dialogClasses->push('modal-dialog-end');
            break;
        case 'top':
            $dialogClasses->push('modal-dialog-top');
            break;
        case 'bottom':
            $dialogClasses->push('modal-dialog-bottom');
            break;
        case 'center':
        default:
            if ($centered) {
                $dialogClasses->push('modal-dialog-centered');
            }
            break;
    }
    
    if ($scrollable) {
        $dialogClasses->push('modal-dialog-scrollable');
    }
    
    // Handle persistent modal settings
    if ($persistent) {
        $backdrop = 'static';
        $keyboard = 'false';
    }
    
    $attributes = $attributes->merge([
        'class' => $classes->join(' '),
        'id' => $modalId,
        'tabindex' => '-1',
        'data-bs-backdrop' => $backdrop,
        'data-bs-keyboard' => $keyboard,
        'data-bs-focus' => $focus,
    ]);
    
    if ($show) {
        $attributes = $attributes->merge([
            'style' => 'display: block;',
            'aria-modal' => 'true',
            'role' => 'dialog',
        ]);
    }
@endphp

<div {{ $attributes }}>
    <div class="{{ $dialogClasses->join(' ') }}">
        <div class="modal-content">
            @if($title || $icon || $closable)
                <div class="modal-header">
                    <h5 class="modal-title d-flex align-items-center">
                        @if($icon)
                            <svg class="icon me-2 {{ $type ? 'text-' . $type : '' }}" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <use href="#tabler-{{ $icon }}"></use>
                            </svg>
                        @endif
                        {{ $title }}
                    </h5>
                    @if($closable)
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    @endif
                </div>
            @endif
            
            <div class="modal-body">
                {{ $slot }}
            </div>
            
            @isset($footer)
                <div class="modal-footer">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>

@if($show)
    <div class="modal-backdrop fade show"></div>
@endif