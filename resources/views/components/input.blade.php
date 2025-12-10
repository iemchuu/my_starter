@props([
    'type' => 'text',
    'label' => null,
    'placeholder' => null,
    'hint' => null,
    'error' => null,
    'icon' => null,
    'iconPosition' => 'start', // start, end
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'size' => '', // sm, lg
    'value' => null,
    'name' => null,
    'id' => null,
])

@php
    $inputId = $id ?? $name ?? 'input-' . uniqid();
    $classes = collect(['form-control']);
    
    if ($size) {
        $classes->push("form-control-{$size}");
    }
    
    if ($error) {
        $classes->push('is-invalid');
    }
    
    $attributes = $attributes->merge([
        'type' => $type,
        'class' => $classes->join(' '),
        'id' => $inputId,
    ]);
    
    if ($name) $attributes = $attributes->merge(['name' => $name]);
    if ($placeholder) $attributes = $attributes->merge(['placeholder' => $placeholder]);
    if ($value !== null) $attributes = $attributes->merge(['value' => $value]);
    if ($required) $attributes = $attributes->merge(['required' => true]);
    if ($disabled) $attributes = $attributes->merge(['disabled' => true]);
    if ($readonly) $attributes = $attributes->merge(['readonly' => true]);
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $inputId }}" class="form-label {{ $required ? 'required' : '' }}">
            {{ $label }}
        </label>
    @endif
    
    @if($icon)
        <div class="input-icon">
            @if($iconPosition === 'start')
                <span class="input-icon-addon">
                    <svg class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <use href="#tabler-{{ $icon }}"></use>
                    </svg>
                </span>
            @endif
            
            <input {{ $attributes }} />
            
            @if($iconPosition === 'end')
                <span class="input-icon-addon">
                    <svg class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <use href="#tabler-{{ $icon }}"></use>
                    </svg>
                </span>
            @endif
        </div>
    @else
        <input {{ $attributes }} />
    @endif
    
    @if($hint && !$error)
        <div class="form-hint">{{ $hint }}</div>
    @endif
    
    @if($error)
        <div class="invalid-feedback">{{ $error }}</div>
    @endif
</div>