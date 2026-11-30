{{-- Figma: Avatar (11:74) — lingkaran 44px, bg aqua, inisial 14 bold. --}}
@props(['initials' => ''])

<span {{ $attributes->class('inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-aqua text-14 font-bold text-ink') }}>
    {{ $initials }}
</span>
