{{--
    Figma: Workspace header (14:259) — bar putih 88px, padding 32.
    "Notifikasi" dari Figma dihapus (fitur notifikasi di luar scope proyek).
    Di bawah lg: tombol "Menu" untuk membuka sidebar + logo kecil.
--}}
@props(['role' => 'mahasiswa'])

<header {{ $attributes->class('topbar d-flex align-items-center flex-shrink-0 gap-2 bg-white px-3 px-md-4 px-xl-5') }}>
    <x-menu-button controls="sidebar" class="d-lg-none" />

    <x-brand-logo size="small" :href="route('beranda')" aria-label="StudentGig, ke Beranda" class="min-h-touch d-lg-none" />

    <p class="d-none d-lg-block small fw-medium text-body-secondary">
        Workspace / {{ $role === 'perusahaan' ? 'Perusahaan' : 'Mahasiswa' }}
    </p>

    <a
        href="{{ route('bantuan') }}"
        @if (request()->routeIs('bantuan')) aria-current="page" @endif
        @class([
            'd-inline-flex align-items-center min-h-touch ms-auto small text-nowrap',
            'fw-bold' => request()->routeIs('bantuan'),
            'fw-medium text-body-secondary' => ! request()->routeIs('bantuan'),
        ])
    >
        Pusat bantuan
    </a>
</header>
