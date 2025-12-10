@props([
    'label' => null,
    'placeholder' => null,
    'hint' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'rows' => 3,
    'maxlength' => null,
    'showCounter' => false,
    'value' => null,
    'name' => null,
    'id' => null,
])

@php
    $textareaId = $id ?? $name ?? 'textarea-' . uniqid();
    $classes = collect(['form-control']);
    
    if ($error) {
        $classes->push('is-invalid');
    }
    
    $attributes = $attributes->merge([
        'class' => $classes->join(' '),
        'id' => $textareaId,
        'rows' => $rows,
    ]);
    
    if ($name) $attributes = $attributes->merge(['name' => $name]);
    if ($placeholder) $attributes = $attributes->merge(['placeholder' => $placeholder]);
    if ($required) $attributes = $attributes->merge(['required' => true]);
    if ($disabled) $attributes = $attributes->merge(['disabled' => true]);
    if ($readonly) $attributes = $attributes->merge(['readonly' => true]);
    if ($maxlength) $attributes = $attributes->merge(['maxlength' => $maxlength]);
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $textareaId }}" class="form-label {{ $required ? 'required' : '' }}">
            {{ $label }}
            @if($showCounter && $maxlength)
                <span class="form-label-description">
                    <span id="{{ $textareaId }}-counter">{{ strlen($value ?? '') }}</span>/{{ $maxlength }}
                </span>
            @endif
        </label>
    @endif
    
    <textarea {{ $attributes }}>{{ $value ?? $slot }}</textarea>
    
    @if($hint && !$error)
        <div class="form-hint">{{ $hint }}</div>
    @endif
    
    @if($error)
        <div class="invalid-feedback">{{ $error }}</div>
    @endif
</div>

@if($showCounter && $maxlength)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.getElementById('{{ $textareaId }}');
            const counter = document.getElementById('{{ $textareaId }}-counter');
            
            if (textarea && counter) {
                textarea.addEventListener('input', function() {
                    counter.textContent = this.value.length;
                });
            }
        });
    </script>
@endif