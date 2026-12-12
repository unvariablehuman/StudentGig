{{--
    Textarea dengan gaya yang sama seperti <x-input>: label 14, old(), pesan error @error + aria-describedby.
    Props: name (wajib), label, value, placeholder, hint, rows, maxlength
--}}
@props(['name', 'label' => null, 'value' => null, 'placeholder' => null, 'hint' => null, 'rows' => 4])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $describedBy = collect([$hint ? $id.'-hint' : null, $hasError ? $id.'-error' : null])->filter()->implode(' ');
@endphp

<div>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    @endif

    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($hasError) aria-invalid="true" @endif
        {{ $attributes->except('id')->class([
            'form-control',
            'is-invalid' => $hasError,
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @if ($hint && ! $hasError)
        <p id="{{ $id }}-hint" class="form-text">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="invalid-feedback d-block fw-semibold">{{ $message }}</p>
    @enderror
</div>
