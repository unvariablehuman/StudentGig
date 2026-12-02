{{--
    Figma: Sidebar Mahasiswa (14:233) & Perusahaan (16:275) — lebar 248, padding 24, gap 32.
    Desktop (lg+): sidebar tetap di kiri. Di bawah lg: drawer yang dibuka dari tombol "Menu" di header.

    Props:
    - role   : 'mahasiswa' | 'perusahaan'
    - active : key menu aktif
    - name, initials : identitas akun (default dari user login kalau ada)
--}}
@props(['role' => 'mahasiswa', 'active' => 'dashboard', 'name' => null, 'initials' => null])

@php
    $link = fn (string $route) => \Illuminate\Support\Facades\Route::has($route) ? route($route) : '#';

    $config = [
        'mahasiswa' => [
            'label' => 'Ruang mahasiswa',
            'account' => 'Akun mahasiswa',
            'items' => [
                'dashboard' => ['Dashboard', 'mahasiswa.dashboard'],
                'lowongan' => ['Cari lowongan', 'lowongan.index'],
                'profil' => ['Profil saya', 'mahasiswa.profil'],
                'lamaran' => ['Lamaran saya', 'mahasiswa.lamaran'],
            ],
            'support' => [
                'title' => 'Langkah kecil, karier besar.',
                'text' => 'Lengkapi profil agar perusahaan lebih mengenalmu.',
                'cta' => 'Lengkapi profil',
                'route' => 'mahasiswa.profil.edit',
            ],
        ],
        'perusahaan' => [
            'label' => 'Workspace perusahaan',
            'account' => 'Akun perusahaan',
            'items' => [
                'dashboard' => ['Dashboard', 'perusahaan.dashboard'],
                'lowongan' => ['Lowongan saya', 'perusahaan.lowongan.index'],
                'pelamar' => ['Kelola pelamar', 'perusahaan.pelamar.index'],
                'profil' => ['Profil perusahaan', 'perusahaan.profil'],
            ],
            'support' => [
                'title' => 'Talenta muda, ide baru.',
                'text' => 'Temukan mahasiswa yang tepat untuk tim kamu.',
                'cta' => 'Cari kandidat',
                'route' => 'perusahaan.pelamar.index',
            ],
        ],
    ][$role] ?? null;

    $user = auth()->user();
    $name = $name ?? $user?->name ?? '';
    $initials = $initials ?? collect(explode(' ', $name))->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $photo = $role === 'mahasiswa' ? $user?->mahasiswaProfile?->photoUrl() : null;
@endphp

{{-- Overlay drawer (mobile/tablet) --}}
<div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-ink/40 lg:hidden" data-toggle="sidebar" data-toggle-close aria-hidden="true"></div>

<aside
    id="sidebar"
    class="fixed inset-y-0 left-0 z-50 hidden w-62 flex-col gap-8 overflow-y-auto bg-white p-6 lg:sticky lg:top-0 lg:z-auto lg:flex lg:h-screen lg:shrink-0"
    aria-label="Navigasi {{ $config['label'] }}"
>
    <div class="flex items-center justify-between">
        <x-brand-logo :href="$link($role.'.dashboard')" />
        <button
            type="button"
            class="inline-flex h-11 items-center rounded-12 px-3 text-14 font-bold text-ink hover:bg-soft focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark lg:hidden"
            data-toggle="sidebar"
            data-toggle-close
        >Tutup</button>
    </div>

    <nav class="flex flex-col gap-2">
        <p class="text-12 font-bold tracking-wide text-muted uppercase lg:text-11">{{ $config['label'] }}</p>
        @foreach ($config['items'] as $key => [$label, $route])
            @if (\Illuminate\Support\Facades\Route::has($route))
                <a
                    href="{{ route($route) }}"
                    @if ($key === $active) aria-current="page" @endif
                    @class([
                        'flex h-12 items-center rounded-12 px-4 text-14 font-semibold text-ink',
                        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark',
                        'bg-aqua' => $key === $active,
                        'hover:bg-soft active:bg-line' => $key !== $active,
                    ])
                >{{ $label }}</a>
            @else
                {{-- SEMENTARA: halaman belum dibuat, menu tampil nonaktif (bukan link ke #). --}}
                <span aria-disabled="true" title="Halaman ini belum tersedia" class="flex h-12 cursor-not-allowed items-center rounded-12 px-4 text-14 font-semibold text-muted">
                    {{ $label }}
                </span>
            @endif
        @endforeach
    </nav>

    {{-- Kartu ajakan disembunyikan di desktop kalau tinggi layar < 800px, supaya akun & Keluar tetap terlihat tanpa scroll. --}}
    <div class="flex flex-col gap-3 rounded-16 bg-cream p-4 lg:short:hidden">
        <p class="text-16 font-bold text-ink">{{ $config['support']['title'] }}</p>
        <p class="text-13 text-muted">{{ $config['support']['text'] }}</p>
        <x-button
            variant="secondary"
            :href="$link($config['support']['route'])"
            :disabled="! \Illuminate\Support\Facades\Route::has($config['support']['route'])"
            class="w-full"
        >
            {{ $config['support']['cta'] }}
        </x-button>
    </div>

    <div class="flex items-center gap-3">
        <x-avatar :initials="$initials" :src="$photo" />
        <div class="min-w-0">
            <p class="truncate text-14 font-bold text-ink">{{ $name }}</p>
            <p class="text-13 text-muted">{{ $config['account'] }}</p>
        </div>
    </div>

    {{-- Logout di bagian bawah sidebar (desktop & drawer mobile) --}}
    @if (\Illuminate\Support\Facades\Route::has('logout'))
        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button type="submit" class="flex h-12 w-full items-center rounded-12 px-4 text-14 font-semibold text-ink hover:bg-soft active:bg-line focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark">
                Keluar
            </button>
        </form>
    @endif
</aside>
