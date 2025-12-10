@props([
    'label' => null,
    'placeholder' => null,
    'hint' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'size' => '', // sm, lg
    'options' => [],
    'value' => null,
    'name' => null,
    'id' => null,
])

@php
    $selectId = $id ?? $name ?? 'select-' . uniqid();
    $classes = collect(['form-select']);
    
    if ($size) {
        $classes->push("form-select-{$size}");
    }
    
    if ($error) {
        $classes->push('is-invalid');
    }
    
    $attributes = $attributes->merge([
        'class' => $classes->join(' '),
        'id' => $selectId,
    ]);
    
    if ($name) $attributes = $attributes->merge(['name' => $name]);
    if ($required) $attributes = $attributes->merge(['required' => true]);
    if ($disabled) $attributes = $attributes->merge(['disabled' => true]);
    if ($multiple) $attributes = $attributes->merge(['multiple' => true]);
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $selectId }}" class="form-label {{ $required ? 'required' : '' }}">
            {{ $label }}
        </label>
    @endif
    
    <select {{ $attributes }}>
        @if($placeholder && !$multiple)
            <option value="" disabled {{ is_null($value) ? 'selected' : '' }}>
                {{ $placeholder }}
            </option>
        @endif
        
        @if($options)
            @foreach($options as $optionValue => $optionLabel)
                <option 
                    value="{{ $optionValue }}" 
                    {{ (string) $optionValue === (string) $value ? 'selected' : '' }}
                >
                    {{ $optionLabel }}
                </option>
            @endforeach
        @endif
        
        {{ $slot }}
    </select>
    
    @if($hint && !$error)
        <div class="form-hint">{{ $hint }}</div>
    @endif
    
    @if($error)
        <div class="invalid-feedback">{{ $error }}</div>
    @endif
</div>