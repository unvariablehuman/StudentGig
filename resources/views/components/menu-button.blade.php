{{-- Tombol "Menu" (ikon garis tiga + teks) untuk membuka navbar mobile / drawer sidebar. --}}
@props(['controls'])

<button
    type="button"
    aria-controls="{{ $controls }}"
    aria-expanded="false"
    data-toggle="{{ $controls }}"
    {{ $attributes->class('inline-flex h-11 items-center gap-2 rounded-12 px-3 text-14 font-bold text-ink hover:bg-ink/5 active:bg-ink/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark') }}
>
    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" aria-hidden="true" focusable="false">
        <path d="M1 1h16M1 7h16M1 13h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
    </svg>
    Menu
</button>
