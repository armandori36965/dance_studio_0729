@props([
    'type' => 'info', // success, info, warning, danger
    'title' => null,
    'class' => '',
])

@php
    $calloutClass = "callout callout-{$type}";
    if ($class) {
        $calloutClass .= " {$class}";
    }
@endphp

<div class="{{ $calloutClass }}">
    @if ($title)
        <h5>{{ $title }}</h5>
    @endif

    {{ $slot }}
</div>
