@props(['type' => 'neutral'])

@php
$badgeClass = match($type) {
    'income', 'confirmed', 'paid', 'active' => 'badge-income',
    'expense', 'cancelled', 'overdue', 'inactive' => 'badge-expense',
    'warning', 'partial', 'pending' => 'badge-warning',
    'info', 'draft' => 'badge-info',
    default => 'badge-neutral'
};
@endphp

<span {{ $attributes->merge(['class' => "badge {$badgeClass}"]) }}>
    {{ $slot }}
</span>
