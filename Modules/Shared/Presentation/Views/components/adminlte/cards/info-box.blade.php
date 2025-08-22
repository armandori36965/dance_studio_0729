@props([
    'color' => 'info',
    'icon' => 'fa-info',
    'title' => '',
    'value' => '',
    'progress' => null,
    'description' => null,
    'href' => null,
])

@php
    $colorClass = match ($color) {
        'primary' => 'bg-info',
        'secondary' => 'bg-secondary',
        'success' => 'bg-success',
        'danger' => 'bg-danger',
        'warning' => 'bg-warning',
        'info' => 'bg-info',
        'light' => 'bg-light',
        'dark' => 'bg-dark',
        default => 'bg-info',
    };
@endphp

<div class="info-box {{ $progress ? 'mb-3' : '' }}">
    <span class="info-box-icon {{ $colorClass }} elevation-1">
        <i class="fas {{ $icon }}"></i>
    </span>

    <div class="info-box-content">
        <span class="info-box-text">{{ $title }}</span>
        <span class="info-box-number">
            {{ $value }}
            @if ($description)
                <small>{{ $description }}</small>
            @endif
        </span>

        @if ($progress)
            <div class="progress">
                <div class="progress-bar bg-{{ $color }}" style="width: {{ $progress }}%"></div>
            </div>
            <span class="progress-description">{{ $progress }}% 完成</span>
        @endif
    </div>

    @if ($href)
        <a href="{{ $href }}" class="info-box-more">
            更多信息 <i class="fas fa-arrow-circle-right"></i>
        </a>
    @endif
</div>
