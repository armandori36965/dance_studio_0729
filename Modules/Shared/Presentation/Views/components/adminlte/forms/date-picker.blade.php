@props([
    'label' => '',
    'name' => '',
    'value' => '',
    'placeholder' => '請選擇日期',
    'format' => 'YYYY-MM-DD',
    'required' => false,
    'readonly' => false,
    'disabled' => false,
    'help' => null,
    'error' => null,
    'size' => 'normal', // sm, normal, lg
    'containerClass' => 'form-group',
    'prependIcon' => 'fa-calendar',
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
@endphp

@push('styles')
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="{{ asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
@endpush

<div class="{{ $containerClass }}">
    @if ($label)
        <label for="{{ $name }}" class="form-label">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text">
                <i class="fas {{ $prependIcon }}"></i>
            </span>
        </div>

        <input type="text" class="{{ $inputClass }}" id="{{ $name }}" name="{{ $name }}"
            value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" data-inputmask-alias="datetime"
            data-inputmask-inputformat="{{ $format }}" data-mask
            @if ($required) required @endif @if ($readonly) readonly @endif
            @if ($disabled) disabled @endif>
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

@push('scripts')
    <!-- InputMask -->
    <script src="{{ asset('plugins/inputmask/jquery.inputmask.min.js') }}"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#{{ $name }}').datetimepicker({
                format: '{{ $format }}',
                locale: 'zh-tw',
                icons: {
                    time: 'fas fa-clock',
                    date: 'fas fa-calendar',
                    up: 'fas fa-chevron-up',
                    down: 'fas fa-chevron-down',
                    previous: 'fas fa-chevron-left',
                    next: 'fas fa-chevron-right',
                    today: 'fas fa-calendar-check',
                    clear: 'fas fa-trash',
                    close: 'fas fa-times'
                }
            });
        });
    </script>
@endpush
