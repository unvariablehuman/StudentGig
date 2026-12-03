{{--
    Pusat bantuan (tidak ada di Figma): 5 tanya-jawab singkat untuk mahasiswa & HR.
    Memakai <details> bawaan browser, jadi bisa dibuka-tutup tanpa JavaScript.
--}}
@extends('layouts.dashboard', ['role' => auth()->user()->role, 'active' => 'bantuan'])

@section('title', 'Pusat bantuan')

@php
    $faqs = [
        [
            'for' => 'Mahasiswa',
            'q' => 'Bagaimana cara melamar lowongan?',
            'a' => [
                'Buka Cari lowongan, pilih lowongan yang cocok, lalu tekan Lamar sekarang di halaman detailnya.',
                'Lamaranmu langsung muncul di Lamaran saya dengan status Terkirim. Satu lowongan hanya bisa dilamar sekali, dan lowongan yang sudah ditutup tidak menerima lamaran baru.',
            ],
        ],
        [
            'for' => 'Mahasiswa',
            'q' => 'Bagaimana cara membatalkan lamaran?',
            'a' => [
                'Buka Lamaran saya, lalu tekan Batalkan pada lamaran yang ingin dibatalkan.',
                'Pembatalan hanya bisa dilakukan selama status lamaran masih Terkirim. Kalau perusahaan sudah meninjaunya, lamaran tidak bisa dibatalkan lagi.',
            ],
        ],
        [
            'for' => 'Mahasiswa & perusahaan',
            'q' => 'Bagaimana cara melengkapi profil?',
            'a' => [
                'Mahasiswa: buka Profil saya, lalu Edit profil. Isi foto, data pendidikan, tentang saya, dan tautan portofolio, lalu tambahkan keahlian dan pengalaman. Persentase kelengkapan profil terlihat di Dashboard.',
                'Perusahaan: buka Profil perusahaan, lalu Edit profil. Isi logo, deskripsi, kota, ukuran tim, dan kontak supaya mahasiswa lebih mengenal perusahaanmu.',
            ],
        ],
        [
            'for' => 'Perusahaan',
            'q' => 'Bagaimana cara membuat dan menutup lowongan?',
            'a' => [
                'Buka Lowongan saya, lalu tekan Buat lowongan. Lowongan berstatus Dibuka langsung tampil di Cari lowongan dan bisa dilamar mahasiswa.',
                'Untuk berhenti menerima lamaran, tekan Tutup di Kelola lowongan. Lowongan yang ditutup bisa dibuka kembali kapan saja. Lowongan yang sudah punya pelamar tidak bisa dihapus, cukup ditutup.',
            ],
        ],
        [
            'for' => 'Perusahaan',
            'q' => 'Bagaimana cara mengubah status pelamar?',
            'a' => [
                'Buka Kelola pelamar, lalu pilih status baru di dropdown Ubah status pada baris pelamar. Bisa juga dari halaman Profil pelamar dengan menekan Simpan status.',
                'Perubahan ke Diterima atau Tidak lanjut perlu dikonfirmasi dulu. Mahasiswa langsung melihat status terbaru di Lamaran saya. Untuk menghubungi kandidat, pakai tombol WhatsApp atau email di profilnya.',
            ],
        ],
    ];
@endphp

@section('content')
    <div class="flex max-w-200 flex-col gap-6">
        <header class="flex flex-col gap-1">
            <h1 class="text-24 font-extrabold text-ink md:text-30">Pusat bantuan</h1>
            <p class="text-15 text-muted">Jawaban singkat untuk pertanyaan yang paling sering muncul.</p>
        </header>

        <section class="flex flex-col divide-y divide-line rounded-16 bg-white p-2" aria-label="Pertanyaan yang sering diajukan">
            @foreach ($faqs as $faq)
                <details class="group">
                    <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-4 rounded-12 px-4 py-4 hover:bg-soft focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark [&::-webkit-details-marker]:hidden">
                        <span class="flex flex-col gap-0.5">
                            <span class="text-13 font-semibold text-dark">{{ $faq['for'] }}</span>
                            <span class="text-16 font-bold text-ink">{{ $faq['q'] }}</span>
                        </span>
                        <x-icon name="chevron-down" class="size-4 shrink-0 text-dark transition-transform duration-160 group-open:rotate-180 motion-reduce:transition-none" />
                    </summary>
                    <div class="flex max-w-170 flex-col gap-3 px-4 pt-1 pb-5">
                        @foreach ($faq['a'] as $paragraph)
                            <p class="text-15 text-ink">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </details>
            @endforeach
        </section>
    </div>
@endsection
