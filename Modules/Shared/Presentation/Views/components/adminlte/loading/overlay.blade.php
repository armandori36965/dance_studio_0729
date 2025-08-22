@props([
    'icon' => 'fa-sync-alt',
    'size' => '2x',
    'spinner' => true,
    'text' => null,
    'class' => '',
])

<div class="overlay {{ $class }}">
    <i class="fas fa-{{ $size }} {{ $icon }} {{ $spinner ? 'fa-spin' : '' }}"></i>
    @if ($text)
        <div class="mt-2">{{ $text }}</div>
    @endif
</div>
