{{--
    Figma: Role navigation / auth (30:377) & / student (30:456) — bar putih 88px, padding 64px.
    Di bawah md, aksi di kanan masuk ke panel yang dibuka lewat tombol "Menu".

    Props:
    - identity : teks kecil di samping logo (mis. "Mulai perjalananmu", "Ruang mahasiswa")
    - home     : URL logo
    Slot default: aksi di kanan (x-button, x-avatar, ...)
--}}
@props(['identity' => null, 'home' => '/'])

<header {{ $attributes->class('relative z-30 bg-white') }}>
    <div class="mx-auto flex h-22 max-w-page items-center gap-6 px-5 md:px-8 xl:px-16">
        <x-brand-logo :href="$home" />

        @if ($identity)
            <p class="hidden text-13 font-medium text-muted md:block">{{ $identity }}</p>
        @endif

        @if ($slot->isNotEmpty())
            <x-menu-button controls="navbar-panel" class="-mr-3 ml-auto md:hidden" />

            <div
                id="navbar-panel"
                class="absolute inset-x-0 top-full hidden flex-col items-stretch gap-2 border-b border-line bg-white px-5 pb-6 md:static md:ml-auto md:flex md:flex-row md:items-center md:gap-6 md:border-0 md:p-0"
            >
                {{ $slot }}
            </div>
        @endif
    </div>
</header>
