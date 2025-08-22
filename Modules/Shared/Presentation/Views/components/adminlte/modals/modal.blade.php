@props([
    'id' => 'modal',
    'title' => '彈跳視窗',
    'size' => 'modal-lg', // modal-sm, modal-lg, modal-xl
    'centered' => false,
    'scrollable' => false,
    'backdrop' => true, // true, false, 'static'
    'keyboard' => true,
    'show' => false,
    'headerClass' => '',
    'bodyClass' => '',
    'footerClass' => '',
    'showHeader' => true,
    'showFooter' => true,
    'closeButton' => true,
    'footerButtons' => null,
])

@php
    $modalClass = 'modal fade';
    $dialogClass = "modal-dialog {$size}";
    if ($centered) {
        $dialogClass .= ' modal-dialog-centered';
    }
    if ($scrollable) {
        $dialogClass .= ' modal-dialog-scrollable';
    }

    $backdropAttr = $backdrop === 'static' ? 'static' : ($backdrop ? 'true' : 'false');
@endphp

<div class="{{ $modalClass }}" id="{{ $id }}" tabindex="-1" role="dialog"
    aria-labelledby="{{ $id }}Label" aria-hidden="true" data-backdrop="{{ $backdropAttr }}"
    data-keyboard="{{ $keyboard ? 'true' : 'false' }}" @if ($show) data-show="true" @endif>
    <div class="{{ $dialogClass }}" role="document">
        <div class="modal-content">
            @if ($showHeader)
                <div class="modal-header {{ $headerClass }}">
                    <h4 class="modal-title" id="{{ $id }}Label">
                        {{ $title }}
                    </h4>
                    @if ($closeButton)
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    @endif
                </div>
            @endif

            <div class="modal-body {{ $bodyClass }}">
                {{ $slot }}
            </div>

            @if ($showFooter)
                <div class="modal-footer {{ $footerClass }}">
                    @if ($footerButtons)
                        @foreach ($footerButtons as $button)
                            @if ($button['type'] === 'link')
                                <a href="{{ $button['href'] ?? '#' }}"
                                    class="btn btn-{{ $button['color'] ?? 'secondary' }} {{ $button['class'] ?? '' }}">
                                    @if (isset($button['icon']))
                                        <i class="fas {{ $button['icon'] }}"></i>
                                    @endif
                                    {{ $button['text'] }}
                                </a>
                            @else
                                <button type="{{ $button['buttonType'] ?? 'button' }}"
                                    class="btn btn-{{ $button['color'] ?? 'secondary' }} {{ $button['class'] ?? '' }}"
                                    @if (isset($button['onclick'])) onclick="{{ $button['onclick'] }}" @endif
                                    @if (isset($button['data'])) @foreach ($button['data'] as $key => $value)
                                                data-{{ $key }}="{{ $value }}"
                                            @endforeach @endif>
                                    @if (isset($button['icon']))
                                        <i class="fas {{ $button['icon'] }}"></i>
                                    @endif
                                    {{ $button['text'] }}
                                </button>
                            @endif
                        @endforeach
                    @else
                        <button type="button" class="btn btn-default" data-dismiss="modal">取消</button>
                        <button type="button" class="btn btn-primary">確定</button>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

@if ($show)
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#{{ $id }}').modal('show');
            });
        </script>
    @endpush
@endif
