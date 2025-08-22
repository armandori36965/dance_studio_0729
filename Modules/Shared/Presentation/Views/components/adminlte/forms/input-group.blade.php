@props([
    'label' => '',
    'name' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'readonly' => false,
    'disabled' => false,
    'prependIcon' => null,
    'appendIcon' => null,
    'prependText' => null,
    'appendText' => null,
    'help' => null,
    'error' => null,
    'size' => 'normal', // sm, normal, lg
    'containerClass' => 'form-group',
])

@php
    $inputClass = 'form-control';
    if ($size === 'sm') {
        $inputClass .= ' form-control-sm';
    }
    if ($size === 'lg') {
        $inputClass .= ' form-control-lg';
    }
    if ($error) {
        $inputClass .= ' is-invalid';
    }

    $hasPreppend = $prependIcon || $prependText;
    $hasAppend = $appendIcon || $appendText;
@endphp

<div class="{{ $containerClass }}">
    @if ($label)
        <label for="{{ $name }}" class="form-label">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    @if ($hasPreppend || $hasAppend)
        <div class="input-group">
            @if ($hasPreppend)
                <div class="input-group-prepend">
                    @if ($prependIcon)
                        <span class="input-group-text">
                            <i class="fas {{ $prependIcon }}"></i>
                        </span>
                    @endif
                    @if ($prependText)
                        <span class="input-group-text">{{ $prependText }}</span>
                    @endif
                </div>
            @endif

            <input type="{{ $type }}" class="{{ $inputClass }}" id="{{ $name }}"
                name="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}"
                @if ($required) required @endif @if ($readonly) readonly @endif
                @if ($disabled) disabled @endif>

            @if ($hasAppend)
                <div class="input-group-append">
                    @if ($appendIcon)
                        <span class="input-group-text">
                            <i class="fas {{ $appendIcon }}"></i>
                        </span>
                    @endif
                    @if ($appendText)
                        <span class="input-group-text">{{ $appendText }}</span>
                    @endif
                </div>
            @endif
        </div>
    @else
        <input type="{{ $type }}" class="{{ $inputClass }}" id="{{ $name }}"
            name="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}"
            @if ($required) required @endif @if ($readonly) readonly @endif
            @if ($disabled) disabled @endif>
    @endif

    @if ($help)
        <small class="form-text text-muted">{{ $help }}</small>
    @endif

    @if ($error)
        <div class="invalid-feedback">{{ $error }}</div>
    @elseif($errors->has($name))
        <div class="invalid-feedback">{{ $errors->first($name) }}</div>
    @endif
</div>
