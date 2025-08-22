@props([
    'label' => '',
    'name' => '',
    'accept' => null,
    'multiple' => false,
    'required' => false,
    'disabled' => false,
    'help' => null,
    'error' => null,
    'size' => 'normal', // sm, normal, lg
    'containerClass' => 'form-group',
    'preview' => false,
])

@php
    $inputClass = 'custom-file-input';
    if ($size === 'sm') {
        $inputClass .= ' custom-file-input-sm';
    }
    if ($size === 'lg') {
        $inputClass .= ' custom-file-input-lg';
    }
    if ($error) {
        $inputClass .= ' is-invalid';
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

    <div class="custom-file">
        <input type="file" class="{{ $inputClass }}" id="{{ $name }}"
            name="{{ $name }}{{ $multiple ? '[]' : '' }}"
            @if ($accept) accept="{{ $accept }}" @endif
            @if ($multiple) multiple @endif @if ($required) required @endif
            @if ($disabled) disabled @endif>

        <label class="custom-file-label" for="{{ $name }}">
            選擇文件...
        </label>
    </div>

    @if ($preview)
        <div class="mt-2" id="{{ $name }}Preview"></div>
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

@if ($preview)
    @push('scripts')
        <script>
            document.getElementById('{{ $name }}').addEventListener('change', function(e) {
                const preview = document.getElementById('{{ $name }}Preview');
                preview.innerHTML = '';

                if (this.files && this.files.length > 0) {
                    for (let i = 0; i < this.files.length; i++) {
                        const file = this.files[i];
                        const fileDiv = document.createElement('div');
                        fileDiv.className = 'mb-1';
                        fileDiv.innerHTML = `
                        <i class="fas fa-file"></i>
                        ${file.name} (${(file.size / 1024).toFixed(2)} KB)
                    `;
                        preview.appendChild(fileDiv);
                    }
                }
            });
        </script>
    @endpush
@endif
