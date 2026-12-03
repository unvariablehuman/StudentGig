# Perubahan dari Figma

Daftar semua perbedaan antara aplikasi StudentGig dan file Figma `StudentGig_WebProg`, supaya Figma bisa disamakan dan bisa dipakai di laporan. Setiap poin menyebut apa yang berubah dan alasannya.

Figma dipakai sebagai acuan, bukan cetakan. Perubahan dibuat supaya tampilan lebih rapi, mudah dibaca, lolos kontras WCAG AA, responsif, dan sesuai cakupan proyek (tanpa chat, notifikasi, bookmark, rating, verifikasi, dan pembayaran).

---

## 1. Token desain

| Token | Figma | Aplikasi | Alasan |
|---|---|---|---|
| `muted` | `#647B78` | `#5C726F` | `#647B78` gagal kontras AA untuk teks kecil di latar cream dan soft. `#5C726F` lolos AA di putih, cream, dan soft. |
| `danger` | (tidak ada) | `#B3402F` | Warna baru untuk pesan error form dan aksi hapus. Kontras AA di latar putih. |

Token lain sama dengan Figma: ink `#163D3A`, dark `#246A61`, mint `#80CBC4`, aqua `#B4EBE6`, soft `#EEF7F4`, cream `#FBF8EF`, amber `#FFB433`, line `#DFE9E5`, white `#FFFFFF`.

**Ukuran font** di luar skala dibulatkan: 21→20, 23→22, 25/27/28/29→24 atau 30, 34→32, 38→32, 43,2→48.

**Aturan kontras:** teks muted di atas latar aqua atau mint gagal AA, jadi teks di atas aqua/mint memakai ink (kartu peran saat hover, kartu kelengkapan profil, ringkasan profil).

---

## 2. Status

### Status lowongan

| Status | Badge |
|---|---|
| Dibuka | soft / dark |
| Ditutup | line / ink |

"Simpan draft" di Figma tidak dibuat. Lowongan yang belum siap disimpan dengan status **Ditutup**.

### Status lamaran (baru: alur lengkap)

Figma hanya punya Baru, Ditinjau, Shortlist, dan Wawancara. Aplikasi menambah dua status akhir.

| Status | Label HR | Label mahasiswa | Badge | Kontras |
|---|---|---|---|---|
| baru | Baru | Terkirim | amber / ink | 6,71 : 1 |
| ditinjau | Ditinjau | Ditinjau | soft / dark | 5,82 : 1 |
| shortlist | Shortlist | Shortlist | dark / putih | 6,35 : 1 |
| wawancara | Wawancara | Wawancara | mint / ink | 6,39 : 1 |
| **diterima** (baru) | Diterima | Diterima | aqua / ink | 9,06 : 1 |
| **tidak_lanjut** (baru) | Tidak lanjut | Tidak lanjut | line / ink | 9,60 : 1 |

Urutan: Terkirim → Ditinjau → Shortlist → Wawancara → Diterima / Tidak lanjut. HR harus mengonfirmasi dulu sebelum mengubah ke Diterima atau Tidak lanjut.

---

## 3. Komponen dan elemen global

| Elemen | Figma | Aplikasi | Alasan |
|---|---|---|---|
| Latar halaman publik (Beranda, Pilih Peran, Masuk/Daftar, halaman error) | Cream | Soft | Lebih segar dengan warna teal dan konsisten dengan dashboard; kontras teks tetap AA (muted 4,70:1, dark 5,82:1, ink 10,92:1) |
| Navbar publik | Blok putih | Ikut latar halaman dengan garis bawah line | Blok putih di atas latar lain terlihat seperti sambungan |
| Kartu peran (Pilih Peran) | Transparan, terisi aqua/mint saat hover | Putih, terisi aqua/mint saat hover | Kartu tetap putih di atas latar soft |
| Tombol ghost & Menu | Hover soft | Hover ink 5%, aktif ink 10% | Hover tetap terlihat di latar putih maupun soft |
| Hero Beranda | Polos | Pola grid tipis (garis line, 44px) yang memudar ke bawah | Mengingatkan pada tabel jadwal kuliah; CSS saja, lebih tipis di HP |
| Warna kulit ilustrasi hero | (tidak ada di Figma) | `#f1cdb3`, satu-satunya warna di luar token | Pengecualian khusus ilustrasi: kulit berwarna token (aqua) terlihat tidak wajar; warna ini tidak dipakai di elemen UI |
| Header dashboard | "Pusat bantuan" + "Notifikasi •" | "Notifikasi" dihapus | Fitur notifikasi di luar cakupan |
| Dropdown | Teks "… ⌄" | Komponen pill dengan border line dan chevron yang berputar saat dibuka | Terlihat bisa diklik; bisa dipakai dengan keyboard |
| Ikon | Campuran karakter (↗, ←, ⌕) | SVG bergaya garis (stroke 1,75, ujung membulat) | Konsisten dan tajam di semua ukuran |
| Footer | Tidak ada | Satu baris (logo kecil + © 2026 StudentGig) dengan garis atas line, hanya di Beranda | Minimalis; dashboard tanpa footer |
| Favicon | Tidak ada | Simbol logo (Brand / Logo 11:56, diekspor sebagai SVG): kotak ink + huruf "s" mint; huruf diperbesar 1,3x dan sedikit ditebalkan; .ico 16/32/48 dan apple-touch-icon 180px; theme-color soft | Terbaca di tab browser 16px; tanpa aset luar |
| Tombol Keluar | Tidak ada | Di bawah sidebar semua dashboard | Logout wajib ada |
| Navigasi mobile | Tidak ada frame mobile | Tombol "Menu" (ikon garis tiga) membuka panel/drawer | Versi mobile dibuat sendiri |
| Tab filter | Badge kecil | Pill dengan jumlah di dalamnya | Area sentuh minimal 44px |
| Teks Inggris | "01 / Find your gig", "02 / Hire potential", "For students", "For companies" | "01 / Temukan peluangmu", "02 / Rekrut talenta muda", "Untuk mahasiswa", "Untuk perusahaan" | Seluruh UI berbahasa Indonesia |
| Halaman error | Tidak ada | 403, 404, 419 (sesi habis), 500 | Pesan jelas dan tombol kembali |

---

## 4. Per halaman

### Beranda (1:2)

- Figma hanya berisi logo besar dan tombol "Masuk / Daftar" dengan efek *mint spotlight*. Beranda dikembangkan menjadi landing page singkat dengan isi dari database:
  - judul, dua tombol peran ("Saya mahasiswa" dan "Saya perusahaan", ke halaman daftar per peran), dan link "Sudah punya akun? Masuk";
  - angka lowongan dibuka dan perusahaan bergabung, di bawah tombol;
  - ilustrasi di sisi kanan hero (unDraw "Working remotely", warnanya diganti ke token; sumber dan lisensi di `docs/kredit-aset.md`);
  - 3 lowongan dibuka terbaru, section "Untuk mahasiswa" dan "Untuk perusahaan", cara kerja 3 langkah, dan satu baris tentang SDG 8.
- Efek *mint spotlight* tidak dipakai lagi di Beranda karena halaman kini berisi banyak konten; efek ini tetap ada di panel halaman Masuk / Daftar.
- Kartu lowongan memakai komponen job card yang sama. Tamu diarahkan ke halaman masuk mahasiswa, mahasiswa yang sudah masuk langsung ke detail lowongan, dan perusahaan ke dashboard-nya. Di tablet (2 kolom) hanya 2 kartu yang tampil supaya tidak ada kartu sendirian di baris kedua.
- Satu-satunya blok berwarna adalah "Cara kerja" (aqua dengan kartu putih), pola yang sama dengan kartu langkah di Dashboard HR.
- Kalau belum ada lowongan dibuka, bagian lowongan dan angkanya disembunyikan.
- Beranda bisa dibuka saat sudah masuk: tombol peran diganti tombol "Buka dashboard". Logo di sidebar dan di header dashboard (HP) mengarah ke Beranda.
- Ilustrasi disembunyikan di HP supaya hero tidak terlalu panjang; di tablet tampil di bawah teks, mulai 1024px di sisi kanan.

### Pilih Peran (11:105)
- Teks eyebrow kartu peran diganti ke bahasa Indonesia (lihat tabel di atas).
- Saat hover, teks deskripsi kartu memakai ink (bukan muted) agar lolos kontras di atas aqua.

### Masuk / Daftar (frame Masuk)
- Halaman dipisah per peran: `/masuk/{peran}` dan `/daftar/{peran}`. Tampilan daftar mengikuti frame Masuk.
- Form daftar mahasiswa menambah nama, kata sandi, dan konfirmasi kata sandi.
- Reset password dan verifikasi email tidak dibuat (belum ada layanan email).

### Dashboard Mahasiswa (11:110)
- Emoji 👋 di sapaan dihapus.
- Kartu "Lowongan disimpan" (bookmark) dihapus. Stat sekarang: Lamaran terkirim, Dalam proses (ditinjau + shortlist), Wawancara, Diterima.
- Blok "Catatan karier" memakai latar cream (bukan gelap) supaya hanya ada satu blok mencolok per layar.

### Cari Lowongan (11:108) dan Detail Lowongan (11:109)
- Memakai layout dashboard dengan sidebar (Figma memakai navbar atas), sama seperti halaman mahasiswa lain.
- Judul "gig" diganti "role": "Cari role yang cocok dengan kamu."
- Di mobile, filter dibuka lewat tombol "Filter" (panel), bukan sidebar.
- Detail: satu blok gelap untuk "Lamar & hubungi"; kontak lewat WhatsApp (wa.me) dan email (mailto), tanpa chat.
- Ada kartu "Tentang perusahaan" (bidang, alamat, NIB) dan link ke profil perusahaan publik.
- Tanda ✓ "terverifikasi" dihapus (tidak ada fitur verifikasi).

### Lamaran saya (tidak ada di Figma)
- Halaman baru: tab status (Semua, Terkirim, Ditinjau, Shortlist, Wawancara, Diterima, Tidak lanjut) dengan jumlah, gaya tabel sama dengan Dashboard, pagination 10 per halaman.
- Lamaran berstatus Terkirim bisa dibatalkan.

### Profil Mahasiswa (11:111) dan Edit Profil (33:551)
- Susunan: kiri lebar = Tentang saya + Pengalaman; kanan sempit = Keahlian, Kontak, Portofolio.
- Pengalaman tampil sebagai daftar, bukan carousel ←/→.
- Badge "Siap bekerja" tidak dibuat (tidak ada datanya).
- Teks isi (bio, deskripsi) memakai ink; muted hanya untuk teks sekunder.

### Profil Perusahaan (11:112)
- Kartu ringkasan aqua (Figma: ink) supaya konsisten dengan profil mahasiswa.
- Kartu "Ruang untuk talenta muda" putih (Figma: aqua).
- Logo berbentuk kotak membulat dengan inisial kalau belum diunggah.
- Ada versi publik untuk mahasiswa yang menampilkan lowongan yang sedang dibuka.

### Dashboard HR (11:113)
- Stat: Lowongan dibuka (Figma: "Lowongan aktif"), Total pelamar, Pelamar baru (Figma: "Perlu ditinjau"), Wawancara (Figma: "Masuk shortlist").
- "Kandidat terbaru" (3 kartu) diganti tabel "Pelamar terbaru" (5 baris + status + tanggal), sama dengan Dashboard mahasiswa.
- "Lowongan aktif" menjadi kartu di samping, tanpa badge "Aktif" dan tombol per baris; jumlah pelamar menjadi link ke Kelola Pelamar.
- Perusahaan baru (belum punya lowongan) melihat kartu "Mulai merekrut dalam dua langkah": lengkapi profil, lalu buat lowongan pertama.

### Buat / Ubah Lowongan (11:114)
- Satu form untuk buat dan ubah.
- "Simpan draft" + "Publikasikan lowongan" diganti pilihan status Dibuka/Ditutup + tombol "Simpan lowongan".
- Kompensasi dipecah: Gaji minimum, Gaji maksimum, dan Periode (per jam / bulan / proyek). Figma memakai satu kolom teks.
- Field baru **Bidang** (dipakai filter Cari Lowongan).
- Kotak isian cream diganti textarea standar; judul bagian "01 · Informasi pekerjaan", "02 · Deskripsi & persyaratan", "03 · Status".

### Kelola lowongan (tidak ada di Figma)
- Halaman baru: tab Semua/Dibuka/Ditutup, aksi Lihat, Lihat pelamar, Ubah, Tutup/Buka kembali, Hapus.
- Lowongan yang sudah punya pelamar tidak bisa dihapus, hanya ditutup.
- Halaman pratinjau lowongan untuk HR memakai isi yang sama dengan Detail Lowongan mahasiswa.

### Kelola Pelamar (11:115)
- Satu daftar penuh, tanpa panel "kandidat terpilih" di kanan (detail ada di Profil Pelamar).
- Filter status berupa tab dengan jumlah untuk semua status (Figma: dropdown + 3 tab).
- "24 pelamar" di bar filter dihapus (jumlah ada di tab "Semua").
- "Ditinjau ⌄ · Pindahkan ke shortlist" diganti dropdown "Ubah status" per baris.
- Subjudul "…lalu mulai percakapan." menjadi "…lalu hubungi kandidat yang cocok." (tidak ada chat).

### Profil Pelamar (33:435)
- Ditambah kartu lamaran di atas: lowongan, tanggal, status, dan form ubah status.
- Ringkasan aqua (Figma: mint), sama dengan profil mahasiswa.
- "Portofolio pilihan" (2 kartu proyek) menjadi satu tautan portofolio, sesuai data yang ada.
- Pengalaman berupa daftar (Figma: carousel).
- "Hubungi mahasiswa" menjadi dua tombol: Hubungi via WhatsApp dan Kirim email.

---

## 5. Responsif (tidak ada frame mobile di Figma)

Semua versi mobile dan tablet dibuat sendiri dan dicek di lebar 375, 768, 1280, dan 1512px.

- Padding halaman: 20px (mobile), 32px (tablet), 64px mulai 1280px. Dashboard desktop 40px.
- Heading 48/54 turun ke 30/32 di mobile; teks minimal 12px; input 16px (iOS tidak zoom).
- Tombol dan link minimal 44px tinggi area sentuh; tombol form selebar layar di mobile.
- Grid kartu 4/3 kolom → 2 → 1. Tabel menjadi daftar kartu di mobile (tanpa scroll ke samping).
- Sidebar dashboard menjadi drawer yang dibuka tombol "Menu".
