@props([
    'title' => null,
    'subtitle' => null,
    'header' => null,
    'footer' => null,
    'actions' => null,
    'status' => null, // top, start, end, bottom
    'statusColor' => 'primary',
    'ribbon' => null,
    'ribbonColor' => 'primary',
    'ribbonPosition' => 'top', // top, bottom
    'stacked' => false,
    'active' => false,
])

@php
    $classes = collect(['card']);
    
    if ($stacked) $classes->push('card-stacked');
    if ($active) $classes->push('card-active');
    
    $attributes = $attributes->merge([
        'class' => $classes->join(' ')
    ]);
@endphp

<div {{ $attributes }}>
    @if($status)
        <div class="card-status-{{ $status }} bg-{{ $statusColor }}"></div>
    @endif
    
    @if($ribbon)
        <div class="card-ribbon card-ribbon-{{ $ribbonPosition }}">
            <div class="bg-{{ $ribbonColor }}">{{ $ribbon }}</div>
        </div>
    @endif
    
    @if($header || $title || $subtitle || $actions)
        <div class="card-header">
            @if($header)
                {{ $header }}
            @else
                <div>
                    @if($title)
                        <h3 class="card-title">{{ $title }}</h3>
                    @endif
                    @if($subtitle)
                        <p class="card-subtitle">{{ $subtitle }}</p>
                    @endif
                </div>
                @if($actions)
                    <div class="card-actions">
                        {{ $actions }}
                    </div>
                @endif
            @endif
        </div>
    @endif
    
    <div class="card-body">
        {{ $slot }}
    </div>
    
    @if($footer)
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>