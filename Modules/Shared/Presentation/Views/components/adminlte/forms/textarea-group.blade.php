@props([
    'label' => '',
    'name' => '',
    'value' => '',
    'placeholder' => '',
    'rows' => 3,
    'cols' => null,
    'required' => false,
    'readonly' => false,
    'disabled' => false,
    'help' => null,
    'error' => null,
    'size' => 'normal', // sm, normal, lg
    'containerClass' => 'form-group',
])

@php
    $textareaClass = 'form-control';
    if ($size === 'sm') {
        $textareaClass .= ' form-control-sm';
    }
    if ($size === 'lg') {
        $textareaClass .= ' form-control-lg';
    }
    if ($error) {
        $textareaClass .= ' is-invalid';
    }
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

    <textarea class="{{ $textareaClass }}" 
              id="{{ $name }}" 
              name="{{ $name }}" 
              rows="{{ $rows }}"
              @if ($cols) cols="{{ $cols }}" @endif
              placeholder="{{ $placeholder }}"
              @if ($required) required @endif
              @if ($readonly) readonly @endif
              @if ($disabled) disabled @endif>{{ old($name, $value) }}</textarea>

    @if ($help)
        <small class="form-text text-muted">{{ $help }}</small>
    @endif

    @if ($error)
        <div class="invalid-feedback">{{ $error }}</div>
    @elseif($errors->has($name))
        <div class="invalid-feedback">{{ $errors->first($name) }}</div>
    @endif
</div>
