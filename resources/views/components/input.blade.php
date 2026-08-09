@props(['label' => null, 'name' => null, 'type' => 'text', 'value' => null, 'placeholder' => null, 'required' => false])

@php
$fieldId = $attributes->get('id') ?? $name;
$fieldName = $name ?? $attributes->get('id');
@endphp

<div class="form-group">
    @if($label)
        <label @if($fieldId) for="{{ $fieldId }}" @endif class="form-label">
            {{ $label }}
            @if($required)<span style="color: var(--expense-red);">*</span>@endif
        </label>
    @endif
    <input 
        type="{{ $type }}" 
        @if($fieldId) id="{{ $fieldId }}" @endif
        @if($fieldName) name="{{ $fieldName }}" @endif
        value="{{ $fieldName ? old($fieldName, $value) : $value }}" 
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->except(['id', 'name'])->merge(['class' => 'form-control']) }}
    >
    @if($fieldName)
        @error($fieldName)
            <span style="font-size: 0.75rem; color: var(--expense-red); margin-top: 0.25rem; display: block;">{{ $message }}</span>
        @enderror
    @endif
</div>
