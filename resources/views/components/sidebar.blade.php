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
                'cta' => 'Buat lowongan',
                'route' => 'perusahaan.lowongan.create',
            ],
        ],
    ][$role] ?? null;

    $user = auth()->user();

    // Mahasiswa dengan profil lengkap: ajakan "Lengkapi profil" diganti "Cari lowongan".
    if ($role === 'mahasiswa' && $user?->role === 'mahasiswa' && $user->profileCompleteness() >= 100) {
        $config['support'] = [
            'title' => 'Profilmu sudah lengkap.',
            'text' => 'Saatnya cari peluang yang cocok dengan jadwal kuliahmu.',
            'cta' => 'Cari lowongan',
            'route' => 'lowongan.index',
        ];
    }
    $name = $name ?? $user?->name ?? '';
    $initials = $initials ?? collect(explode(' ', $name))->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $photo = $role === 'mahasiswa' ? $user?->mahasiswaProfile?->photoUrl() : null;
@endphp

{{-- Overlay drawer (mobile/tablet) --}}
<div id="sidebar-overlay" class="sidebar-overlay position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-none d-lg-none" data-toggle="sidebar" data-toggle-close aria-hidden="true"></div>

<aside
    id="sidebar"
    class="sidebar d-none d-lg-flex flex-column gap-4 bg-white p-4"
    aria-label="Navigasi {{ $config['label'] }}"
>
    <div class="d-flex align-items-center justify-content-between">
        <x-brand-logo :href="route('beranda')" aria-label="StudentGig, ke Beranda" />
        <button
            type="button"
            class="btn btn-sm btn-link px-0 d-lg-none"
            data-toggle="sidebar"
            data-toggle-close
        >Tutup</button>
    </div>

    <nav class="nav nav-pills flex-column gap-2">
        <p class="small fw-bold text-body-secondary text-uppercase">{{ $config['label'] }}</p>
        @foreach ($config['items'] as $key => [$label, $route])
            <a
                href="{{ route($route) }}"
                @if ($key === $active) aria-current="page" @endif
                @class([
                    'nav-link d-flex align-items-center min-h-touch',
                    'active' => $key === $active,
                ])
            >{{ $label }}</a>
        @endforeach
    </nav>

    {{-- Kartu ajakan disembunyikan di desktop kalau tinggi layar < 800px, supaya akun & Keluar tetap terlihat tanpa scroll. --}}
    <div class="card card-body sidebar-support flex-grow-0 border-0 bg-warning-subtle gap-2">
        <p class="fs-6 fw-bold">{{ $config['support']['title'] }}</p>
        <p class="small text-body-secondary">{{ $config['support']['text'] }}</p>
        <x-button
            variant="secondary"
            :href="route($config['support']['route'])"
            class="w-100"
        >
            {{ $config['support']['cta'] }}
        </x-button>
    </div>

    <div class="d-flex align-items-center gap-2">
        <x-avatar :initials="$initials" :src="$photo" />
        <div class="min-w-0">
            <p class="text-truncate fw-bold">{{ $name }}</p>
            <p class="small text-body-secondary">{{ $config['account'] }}</p>
        </div>
    </div>

    {{-- Logout di bagian bawah sidebar (desktop & drawer mobile) --}}
    <form method="POST" action="{{ route('logout') }}" class="nav nav-pills mt-auto">
        @csrf
        <button type="submit" class="nav-link d-flex align-items-center w-100 min-h-touch">
            Keluar
        </button>
    </form>
</aside>
