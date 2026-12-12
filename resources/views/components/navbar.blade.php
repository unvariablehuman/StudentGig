{{--
    Figma: Role navigation / auth (30:377) & / student (30:456) — bar 88px, padding 64px.
    Ikut warna latar halaman (soft) dengan garis bawah line, bukan blok putih terpisah.
    Di bawah md, aksi di kanan masuk ke panel yang dibuka lewat tombol "Menu".

    Props:
    - identity : teks kecil di samping logo (mis. "Mulai perjalananmu", "Ruang mahasiswa")
    - home     : URL logo
    Slot default: aksi di kanan (x-button, x-avatar, ...)
--}}
@props(['identity' => null, 'home' => '/'])

<header {{ $attributes->class('navbar navbar-expand-md position-relative z-3 border-bottom p-0') }}>
    <div class="container-fluid container-page topbar flex-nowrap gap-4 px-3 px-md-4 px-xl-5">
        <x-brand-logo :href="$home" />

        @if ($identity)
            <p class="navbar-text d-none d-md-block small fw-medium text-body-secondary">{{ $identity }}</p>
        @endif

        @if ($slot->isNotEmpty())
            <x-menu-button controls="navbar-panel" class="ms-auto d-md-none" />

            <div
                id="navbar-panel"
                class="navbar-panel d-none d-md-flex flex-column flex-md-row gap-2 gap-md-4 ms-md-auto"
            >
                {{ $slot }}
            </div>
        @endif
    </div>
</header>
