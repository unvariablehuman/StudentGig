{{--
    Ikon SVG hasil export dari Figma (public/icons/{name}.svg). Warna ikut `currentColor`.
    Pemakaian: <x-icon name="arrow-right" class="text-primary" />
    Tersedia: arrow-right, arrow-up-right, arrow-left, search, chevron-down, close
--}}
@props(['name'])

@php
    $raw = trim(file_get_contents(public_path("icons/{$name}.svg")));
    $svg = preg_replace('/^<svg /', '<svg aria-hidden="true" focusable="false" class="'.e(trim("icon icon-{$name} ".$attributes->get('class'))).'" ', $raw);
@endphp

{!! $svg !!}
