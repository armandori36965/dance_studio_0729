@props([
    'value' => 0,
    'max' => 100,
    'color' => 'primary', // primary, secondary, success, info, warning, danger, light, dark
    'striped' => false,
    'animated' => false,
    'size' => 'normal', // xs, sm, normal, lg
    'label' => null,
    'showPercent' => false,
    'class' => '',
])

@php
    $percentage = $max > 0 ? round(($value / $max) * 100, 1) : 0;

    $progressClass = 'progress';
    if ($size !== 'normal') {
        $progressClass .= " progress-{$size}";
    }
    if ($class) {
        $progressClass .= " {$class}";
    }

    $barClass = "progress-bar bg-{$color}";
    if ($striped) {
        $barClass .= ' progress-bar-striped';
    }
    if ($animated) {
        $barClass .= ' progress-bar-animated';
    }
@endphp

<div class="{{ $progressClass }}">
    <div class="{{ $barClass }}" role="progressbar" style="width: {{ $percentage }}%"
        aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="{{ $max }}">
        @if ($label)
            {{ $label }}
        @elseif($showPercent)
            {{ $percentage }}%
        @endif
    </div>
</div>
