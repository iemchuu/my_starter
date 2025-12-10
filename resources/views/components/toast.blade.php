@props([
    'id' => null,
    'title' => null,
    'avatar' => null,
    'timestamp' => null,
    'autohide' => true,
    'delay' => 5000,
    'show' => false,
    'translucent' => false,
    'dismissible' => true,
    'type' => null, // success, warning, danger, info
])

@php
    $toastId = $id ?? 'toast-' . uniqid();
    $classes = collect(['toast']);
    
    if ($show) {
        $classes->push('show');
    }
    
    if ($translucent) {
        $classes->push('toast-translucent');
    }
    
    // Add type-based styling
    if ($type) {
        $classes->push("toast-{$type}");
    }
    
    $attributes = $attributes->merge([
        'class' => $classes->join(' '),
        'id' => $toastId,
        'role' => 'alert',
        'aria-live' => 'assertive',
        'aria-atomic' => 'true',
        'data-bs-autohide' => $autohide ? 'true' : 'false',
        'data-bs-delay' => $delay,
    ]);
@endphp

<div {{ $attributes }}>
    @if($title || $avatar || $timestamp || $dismissible)
        <div class="toast-header">
            @if($avatar)
                <span class="avatar avatar-xs me-2" style="background-image: url({{ $avatar }})"></span>
            @endif
            
            @if($title)
                <strong class="me-auto">{{ $title }}</strong>
            @endif
            
            @if($timestamp)
                <small>{{ $timestamp }}</small>
            @endif
            
            @if($dismissible)
                <button 
                    type="button" 
                    class="ms-2 btn-close" 
                    data-bs-dismiss="toast" 
                    aria-label="Close"
                ></button>
            @endif
        </div>
    @endif
    
    <div class="toast-body">
        {{ $slot }}
    </div>
</div>