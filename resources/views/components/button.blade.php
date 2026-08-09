@props(['variant' => 'primary', 'size' => 'md', 'type' => 'button'])

@php
$variantClass = match($variant) {
    'secondary' => 'btn-secondary',
    'danger' => 'btn-danger',
    default => 'btn-primary'
};

$sizeClass = match($size) {
    'sm' => 'btn-sm',
    'lg' => 'btn-lg',
    default => ''
};
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => "btn {$variantClass} {$sizeClass}"]) }}>
    {{ $slot }}
</button>
