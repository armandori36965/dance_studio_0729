@props([
    'color' => 'info',
    'icon' => 'fa-info',
    'title' => '',
    'value' => '',
    'href' => '#',
    'linkText' => '更多信息',
])

<div class="small-box bg-{{ $color }}">
    <div class="inner">
        <h3>{{ $value }}</h3>
        <p>{{ $title }}</p>
    </div>
    <div class="icon">
        <i class="fas {{ $icon }}"></i>
    </div>
    <a href="{{ $href }}" class="small-box-footer">
        {{ $linkText }} <i class="fas fa-arrow-circle-right"></i>
    </a>
</div>
