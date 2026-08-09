@props(['label' => null, 'name' => null, 'required' => false])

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
    <select 
        @if($fieldId) id="{{ $fieldId }}" @endif
        @if($fieldName) name="{{ $fieldName }}" @endif
        {{ $required ? 'required' : '' }}
        {{ $attributes->except(['id', 'name'])->merge(['class' => 'form-control']) }}
    >
        {{ $slot }}
    </select>
    @if($fieldName)
        @error($fieldName)
            <span style="font-size: 0.75rem; color: var(--expense-red); margin-top: 0.25rem; display: block;">{{ $message }}</span>
        @enderror
    @endif
</div>
