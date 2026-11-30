{{--
    Ikon SVG hasil export dari Figma (public/icons/{name}.svg). Warna ikut `currentColor`.
    Pemakaian: <x-icon name="arrow-right" class="size-3.5" />
    Tersedia: arrow-right, arrow-up-right, arrow-left, search, chevron-down, close
--}}
@props(['name'])

@php
    $raw = trim(file_get_contents(public_path("icons/{$name}.svg")));
    $svg = preg_replace('/^<svg /', '<svg aria-hidden="true" focusable="false" class="'.e($attributes->get('class', 'shrink-0')).'" ', $raw);
@endphp

{!! $svg !!}
