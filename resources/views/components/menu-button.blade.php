{{-- Tombol "Menu" (ikon garis tiga + teks) untuk membuka navbar mobile / drawer sidebar. --}}
@props(['controls'])

<button
    type="button"
    aria-controls="{{ $controls }}"
    aria-expanded="false"
    data-toggle="{{ $controls }}"
    {{ $attributes->class('btn btn-sm btn-link px-2') }}
>
    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" aria-hidden="true" focusable="false">
        <path d="M1 1h16M1 7h16M1 13h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
    </svg>
    Menu
</button>
