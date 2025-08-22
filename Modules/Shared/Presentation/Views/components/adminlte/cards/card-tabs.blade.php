@props([
    'id' => 'cardTabs',
    'title' => '',
    'icon' => null,
    'type' => 'primary', // primary, secondary, success, info, warning, danger, dark
    'tabs' => [], // Array of tab configurations
    'activeTab' => 0,
    'bodyClass' => '',
    'headerClass' => '',
])

@php
    $cardClass = "card card-{$type} card-outline card-tabs";
@endphp

<div class="{{ $cardClass }}" id="{{ $id }}">
    <div class="card-header p-0 pt-1 {{ $headerClass }}">
        <ul class="nav nav-tabs" id="{{ $id }}Tabs" role="tablist">
            @foreach ($tabs as $index => $tab)
                <li class="nav-item">
                    <a class="nav-link {{ $index === $activeTab ? 'active' : '' }}" 
                       id="{{ $id }}-tab-{{ $index }}" 
                       data-toggle="pill" 
                       href="#{{ $id }}-content-{{ $index }}" 
                       role="tab" 
                       aria-controls="{{ $id }}-content-{{ $index }}" 
                       aria-selected="{{ $index === $activeTab ? 'true' : 'false' }}">
                        @if (isset($tab['icon']))
                            <i class="fas {{ $tab['icon'] }}"></i>
                        @endif
                        {{ $tab['title'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="card-body {{ $bodyClass }}">
        <div class="tab-content" id="{{ $id }}TabContent">
            @foreach ($tabs as $index => $tab)
                <div class="tab-pane fade {{ $index === $activeTab ? 'show active' : '' }}" 
                     id="{{ $id }}-content-{{ $index }}" 
                     role="tabpanel" 
                     aria-labelledby="{{ $id }}-tab-{{ $index }}">
                    {{ $tab['content'] ?? '' }}
                </div>
            @endforeach
        </div>
    </div>
</div>
