@props([
    'text' => '',
    'type' => 'primary', // primary, secondary, success, info, warning, danger, light, dark
    'size' => 'normal', // sm, normal, lg
    'pill' => false,
    'class' => '',
])

@php
    $badgeClass = "badge badge-{$type}";
    if ($size === 'sm') {
        $badgeClass .= ' badge-sm';
    }
    if ($size === 'lg') {
        $badgeClass .= ' badge-lg';
    }
    if ($pill) {
        $badgeClass .= ' badge-pill';
    }
    if ($class) {
        $badgeClass .= " {$class}";
    }
@endphp

<span class="{{ $badgeClass }}">
    {{ $slot ?? $text }}
</span>
