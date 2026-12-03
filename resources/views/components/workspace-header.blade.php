{{--
    Figma: Workspace header (14:259) — bar putih 88px, padding 32.
    "Notifikasi" dari Figma dihapus (fitur notifikasi di luar scope proyek).
    Di bawah lg: tombol "Menu" untuk membuka sidebar + logo kecil.
--}}
@props(['role' => 'mahasiswa'])

<header {{ $attributes->class('flex h-22 shrink-0 items-center gap-4 bg-white px-5 md:px-8') }}>
    <x-menu-button controls="sidebar" class="-ml-3 lg:hidden" />

    <x-brand-logo size="small" :href="route('beranda')" aria-label="StudentGig, ke Beranda" class="min-h-11 lg:hidden" />

    <p class="hidden text-13 font-medium text-muted lg:block">
        Workspace / {{ $role === 'perusahaan' ? 'Perusahaan' : 'Mahasiswa' }}
    </p>

    <a
        href="{{ route('bantuan') }}"
        @if (request()->routeIs('bantuan')) aria-current="page" @endif
        class="ml-auto inline-flex min-h-11 items-center rounded-8 text-13 whitespace-nowrap font-medium text-muted hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark aria-[current=page]:font-bold aria-[current=page]:text-dark"
    >
        Pusat bantuan
    </a>
</header>
