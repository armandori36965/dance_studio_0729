@props([
    'title' => '',
    'icon' => null,
    'type' => 'default', // default, primary, secondary, success, info, warning, danger, dark
    'outline' => false,
    'collapsible' => false,
    'removable' => false,
    'maximizable' => false,
    'tools' => null,
    'footer' => null,
    'bodyClass' => '',
    'headerClass' => '',
])

@php
    $cardClass = $outline ? "card-outline card-{$type}" : "card card-{$type}";
@endphp

<div class="{{ $cardClass }}">
    @if ($title || $icon || $tools || $collapsible || $removable || $maximizable)
        <div class="card-header {{ $headerClass }}">
            <h3 class="card-title">
                @if ($icon)
                    <i class="fas {{ $icon }}"></i>
                @endif
                {{ $title }}
            </h3>

            <div class="card-tools">
                {{ $tools }}

                @if ($collapsible)
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                @endif

                @if ($maximizable)
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                @endif

                @if ($removable)
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                @endif
            </div>
        </div>
    @endif

    <div class="card-body {{ $bodyClass }}">
        {{ $slot }}
    </div>

    @if ($footer)
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>
