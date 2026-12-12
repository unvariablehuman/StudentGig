{{--
    Figma: Input (11:70) — label 13 semibold, field 48px, border line, radius 8.
    Otomatis mengisi old() dan menampilkan pesan error validasi (@error) untuk field `name`.
    Error: border danger + pesan teks danger, terhubung lewat aria-describedby.

    Props: name (wajib), label, type, value, placeholder, hint
    Atribut lain (required, autocomplete, dll.) diteruskan ke <input>.
--}}
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'hint' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $describedBy = collect([$hint ? $id.'-hint' : null, $hasError ? $id.'-error' : null])->filter()->implode(' ');
    $inputValue = $type === 'password' ? null : old($name, $value);
@endphp

<div>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    @endif

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if (! is_null($inputValue)) value="{{ $inputValue }}" @endif
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($hasError) aria-invalid="true" @endif
        {{ $attributes->except('id')->class([
            'form-control',
            'is-invalid' => $hasError,
        ]) }}
    >

    @if ($hint && ! $hasError)
        <p id="{{ $id }}-hint" class="form-text">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="invalid-feedback d-block fw-semibold">{{ $message }}</p>
    @enderror
</div>
