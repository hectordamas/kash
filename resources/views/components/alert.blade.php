@props(['type' => 'info', 'message' => null])

@php
$bg = match($type) {
    'success' => 'var(--income-bg)',
    'error', 'danger' => 'var(--expense-bg)',
    'warning' => 'var(--warning-bg)',
    default => 'var(--info-bg)'
};

$color = match($type) {
    'success' => 'var(--income-green)',
    'error', 'danger' => 'var(--expense-red)',
    'warning' => 'var(--warning-amber)',
    default => 'var(--info-blue)'
};
@endphp

<div {{ $attributes->merge(['style' => "background: {$bg}; color: {$color}; border: 1px solid {$color}; padding: 0.85rem 1.25rem; border-radius: var(--radius-md); font-size: 0.875rem; margin-bottom: 1.25rem; display: flex; align-items: center; justify-content: space-between;"]) }}>
    <div>{{ $message ?? $slot }}</div>
    <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; color: inherit; cursor:pointer;">&times;</button>
</div>
