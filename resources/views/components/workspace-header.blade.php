{{--
    Figma: Workspace header (14:259) — bar putih 88px, padding 32.
    "Notifikasi" dari Figma dihapus (fitur notifikasi di luar scope proyek).
    Di bawah lg: tombol "Menu" untuk membuka sidebar + logo kecil.
--}}
@props(['role' => 'mahasiswa'])

<header {{ $attributes->class('flex h-22 shrink-0 items-center gap-4 bg-white px-5 md:px-8') }}>
    <x-menu-button controls="sidebar" class="-ml-3 lg:hidden" />

    <x-brand-logo size="small" class="lg:hidden" />

    <p class="hidden text-13 font-medium text-muted lg:block">
        Workspace / {{ $role === 'perusahaan' ? 'Perusahaan' : 'Mahasiswa' }}
    </p>

    <a href="#" class="ml-auto hidden rounded-8 py-3 text-13 font-medium text-muted hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark sm:inline-flex">
        Pusat bantuan
    </a>
</header>
