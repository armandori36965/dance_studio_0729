@props([
    'type' => 'info', // success, info, warning, danger
    'icon' => null,
    'title' => null,
    'dismissible' => false,
    'outline' => false,
    'class' => '',
])

@php
    $alertClass = $outline ? "alert alert-{$type} alert-outline" : "alert alert-{$type}";
    if ($dismissible) {
        $alertClass .= ' alert-dismissible';
    }
    if ($class) {
        $alertClass .= " {$class}";
    }

    $defaultIcons = [
        'success' => 'fa-check-circle',
        'info' => 'fa-info-circle',
        'warning' => 'fa-exclamation-triangle',
        'danger' => 'fa-exclamation-circle',
    ];

    $displayIcon = $icon ?? ($defaultIcons[$type] ?? 'fa-info-circle');
@endphp

<div class="{{ $alertClass }}" role="alert">
    @if ($dismissible)
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    @endif

    @if ($title)
        <h5>
            <i class="icon fas {{ $displayIcon }}"></i> {{ $title }}
        </h5>
    @elseif($displayIcon)
        <i class="icon fas {{ $displayIcon }}"></i>
    @endif

    {{ $slot }}
</div>
