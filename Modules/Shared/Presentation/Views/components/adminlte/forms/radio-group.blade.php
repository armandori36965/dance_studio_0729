@props([
    'label' => '',
    'name' => '',
    'value' => '',
    'checked' => false,
    'required' => false,
    'disabled' => false,
    'help' => null,
    'error' => null,
    'containerClass' => 'form-group',
    'inline' => false,
])

@php
    $radioClass = 'form-check-input';
    if ($error) {
        $radioClass .= ' is-invalid';
    }

    $containerClass .= $inline ? ' form-check-inline' : '';
    $isChecked = $checked || old($name) === $value;
@endphp

<div class="{{ $containerClass }}">
    <div class="form-check">
        <input type="radio" class="{{ $radioClass }}" id="{{ $name }}_{{ $value }}"
            name="{{ $name }}" value="{{ $value }}" @if ($isChecked) checked @endif
            @if ($required) required @endif @if ($disabled) disabled @endif>

        <label class="form-check-label" for="{{ $name }}_{{ $value }}">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    </div>

    @if ($help)
        <small class="form-text text-muted">{{ $help }}</small>
    @endif

    @if ($error)
        <div class="invalid-feedback">{{ $error }}</div>
    @elseif($errors->has($name))
        <div class="invalid-feedback">{{ $errors->first($name) }}</div>
    @endif
</div>
