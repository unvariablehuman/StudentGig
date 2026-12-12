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
    <div class="col-xl-10 d-flex flex-column gap-4">
        <header class="d-flex flex-column gap-1">
            <h1>Pusat bantuan</h1>
            <p class="text-body-secondary">Jawaban singkat untuk pertanyaan yang paling sering muncul.</p>
        </header>

        <section class="card card-body border-0 list-rows p-2" aria-label="Pertanyaan yang sering diajukan">
            @foreach ($faqs as $faq)
                <details>
                    <summary class="d-flex align-items-center justify-content-between gap-3 rounded-3 px-3 py-3">
                        <span class="d-flex flex-column gap-0">
                            <span class="small fw-semibold text-primary">{{ $faq['for'] }}</span>
                            <span class="fs-6 fw-bold">{{ $faq['q'] }}</span>
                        </span>
                        <x-icon name="chevron-down" class="text-primary" />
                    </summary>
                    <div class="d-flex text-measure flex-column gap-3 px-3 pt-1 pb-4">
                        @foreach ($faq['a'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </details>
            @endforeach
        </section>
    </div>
@endsection
