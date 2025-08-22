@props([
    'label' => '',
    'name' => '',
    'value' => '',
    'options' => [],
    'placeholder' => '請選擇...',
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'help' => null,
    'error' => null,
    'size' => 'normal', // sm, normal, lg
    'containerClass' => 'form-group',
    'select2' => false,
])

@php
    $selectClass = 'form-control';
    if ($size === 'sm') {
        $selectClass .= ' form-control-sm';
    }
    if ($size === 'lg') {
        $selectClass .= ' form-control-lg';
    }
    if ($error) {
        $selectClass .= ' is-invalid';
    }
    if ($select2) {
        $selectClass .= ' select2';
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

    <select class="{{ $selectClass }}" id="{{ $name }}" name="{{ $name }}{{ $multiple ? '[]' : '' }}"
        @if ($required) required @endif @if ($disabled) disabled @endif
        @if ($multiple) multiple @endif
        @if ($select2) data-widget="select2" @endif>
        @if (!$multiple && $placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $optionValue => $optionLabel)
            @if (is_array($optionLabel))
                <optgroup label="{{ $optionValue }}">
                    @foreach ($optionLabel as $subValue => $subLabel)
                        <option value="{{ $subValue }}"
                            @if ($multiple && is_array($value) && in_array($subValue, $value)) selected
                            @elseif(!$multiple && $subValue == old($name, $value)) selected @endif>
                            {{ $subLabel }}
                        </option>
                    @endforeach
                </optgroup>
            @else
                <option value="{{ $optionValue }}"
                    @if ($multiple && is_array($value) && in_array($optionValue, $value)) selected
                    @elseif(!$multiple && $optionValue == old($name, $value)) selected @endif>
                    {{ $optionLabel }}
                </option>
            @endif
        @endforeach
    </select>

    @if ($help)
        <small class="form-text text-muted">{{ $help }}</small>
    @endif

    @if ($error)
        <div class="invalid-feedback">{{ $error }}</div>
    @elseif($errors->has($name))
        <div class="invalid-feedback">{{ $errors->first($name) }}</div>
    @endif
</div>
