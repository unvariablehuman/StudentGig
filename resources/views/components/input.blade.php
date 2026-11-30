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

<div class="flex flex-col gap-2">
    @if ($label)
        <label for="{{ $id }}" class="text-13 font-semibold text-ink">{{ $label }}</label>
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
            'h-12 w-full rounded-8 border bg-white px-3 text-16 text-ink md:text-14',
            'placeholder:text-muted',
            'focus-visible:outline-2 focus-visible:outline-offset-0',
            'disabled:cursor-not-allowed disabled:bg-soft disabled:text-muted',
            'border-line focus-visible:border-dark focus-visible:outline-dark' => ! $hasError,
            'border-danger focus-visible:outline-danger' => $hasError,
        ]) }}
    >

    @if ($hint && ! $hasError)
        <p id="{{ $id }}-hint" class="text-12 text-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="text-12 font-semibold text-danger">{{ $message }}</p>
    @enderror
</div>
