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

<div class="flex flex-col gap-2">
    @if ($label)
        <label for="{{ $id }}" class="text-14 font-semibold text-ink">{{ $label }}</label>
    @endif

    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($hasError) aria-invalid="true" @endif
        {{ $attributes->except('id')->class([
            // field-sizing-content: tinggi mengikuti isi (tanpa scroll di dalam kolom); rows jadi tinggi minimum.
            'field-sizing-content min-h-28 w-full rounded-8 border bg-white px-3 py-3 text-16 text-ink md:text-15',
            'placeholder:text-muted focus-visible:outline-2 focus-visible:outline-offset-0',
            'border-line focus-visible:border-dark focus-visible:outline-dark' => ! $hasError,
            'border-danger focus-visible:outline-danger' => $hasError,
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @if ($hint && ! $hasError)
        <p id="{{ $id }}-hint" class="text-13 text-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="text-13 font-semibold text-danger">{{ $message }}</p>
    @enderror
</div>
