@props([
    'actions' => [], // Array of action configurations
    'size' => 'sm', // xs, sm, normal, lg
    'orientation' => 'horizontal', // horizontal, vertical
    'alignment' => 'left', // left, center, right
])

@php
    $sizeClass = $size !== 'normal' ? "btn-{$size}" : '';
    $groupClass = $orientation === 'vertical' ? 'btn-group-vertical' : 'btn-group';

    $alignmentClass = match ($alignment) {
        'center' => 'text-center',
        'right' => 'text-right',
        default => 'text-left',
    };
@endphp

<div class="btn-toolbar {{ $alignmentClass }}" role="toolbar">
    <div class="{{ $groupClass }}" role="group">
        @foreach ($actions as $action)
            @php
                $btnClass = "btn btn-{$action['type']} {$sizeClass}";
                if (isset($action['class'])) {
                    $btnClass .= " {$action['class']}";
                }
            @endphp

            @if ($action['type'] === 'dropdown')
                <div class="btn-group" role="group">
                    <button type="button" class="{{ $btnClass }} dropdown-toggle" data-toggle="dropdown"
                        aria-expanded="false" @if (isset($action['id'])) id="{{ $action['id'] }}" @endif
                        @if (isset($action['disabled']) && $action['disabled']) disabled @endif>
                        @if (isset($action['icon']))
                            <i class="fas {{ $action['icon'] }}"></i>
                        @endif
                        {{ $action['text'] ?? $action['label'] ?? '' }}
                    </button>
                    <div class="dropdown-menu">
                        @foreach ($action['items'] as $item)
                            @if ($item === 'divider')
                                <div class="dropdown-divider"></div>
                            @else
                                <a class="dropdown-item" href="{{ $item['href'] ?? '#' }}"
                                    @if (isset($item['onclick'])) onclick="{{ $item['onclick'] }}" @endif>
                                    @if (isset($item['icon']))
                                        <i class="fas {{ $item['icon'] }}"></i>
                                    @endif
                                    {{ $item['text'] ?? $item['label'] ?? '' }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @else
                @if (isset($action['href']))
                    <a href="{{ $action['href'] }}" class="{{ $btnClass }}"
                        @if (isset($action['id'])) id="{{ $action['id'] }}" @endif
                        @if (isset($action['target'])) target="{{ $action['target'] }}" @endif
                        @if (isset($action['title'])) title="{{ $action['title'] }}" @endif>
                        @if (isset($action['icon']))
                            <i class="fas {{ $action['icon'] }}"></i>
                        @endif
                        @if (isset($action['text']) || isset($action['label']))
                            @if (isset($action['icon']))
                            @endif
                            {{ $action['text'] ?? $action['label'] ?? '' }}
                        @endif
                    </a>
                @else
                    <button type="{{ $action['buttonType'] ?? 'button' }}" class="{{ $btnClass }}"
                        @if (isset($action['id'])) id="{{ $action['id'] }}" @endif
                        @if (isset($action['onclick'])) onclick="{{ $action['onclick'] }}" @endif
                        @if (isset($action['disabled']) && $action['disabled']) disabled @endif
                        @if (isset($action['title'])) title="{{ $action['title'] }}" @endif
                        @if (isset($action['data'])) @foreach ($action['data'] as $key => $value)
                                    data-{{ $key }}="{{ $value }}"
                                @endforeach @endif>
                        @if (isset($action['icon']))
                            <i class="fas {{ $action['icon'] }}"></i>
                        @endif
                        @if (isset($action['text']) || isset($action['label']))
                            @if (isset($action['icon']))
                            @endif
                            {{ $action['text'] ?? $action['label'] ?? '' }}
                        @endif
                    </button>
                @endif
            @endif
        @endforeach
    </div>
</div>
