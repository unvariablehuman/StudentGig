# StudentGig

**Demo:** https://studentgig-kelompok2.azurewebsites.net

> Situs demo memakai paket gratis Azure. Setelah lama tidak dikunjungi, server tidur, jadi kunjungan pertama bisa butuh sekitar 30 detik. Akun untuk mencoba ada di bagian [Akun Demo](#akun-demo).

StudentGig adalah web lowongan kerja yang mempertemukan mahasiswa dengan pekerjaan part-time dan freelance dari perusahaan, UMKM, dan startup. Mahasiswa bisa mencari lowongan yang cocok dengan jadwal kuliah, melamar, dan memantau status lamarannya. Perusahaan bisa membuka lowongan, meninjau pelamar, lalu menghubungi kandidat langsung lewat WhatsApp atau email.

Proyek ini dibuat untuk mata kuliah Web Programming (COMP6821001) di Universitas Bina Nusantara.

- **Kelas / Kelompok:** LC01 - Kelompok 2
- **Fokus SDG:** SDG 8 - Decent Work and Economic Growth (Pekerjaan Layak dan Pertumbuhan Ekonomi). StudentGig membuka akses kerja yang layak dan fleksibel bagi mahasiswa, supaya mereka bisa mendapat pengalaman, membangun portofolio, dan memperoleh penghasilan selama kuliah.

---

## Anggota Kelompok

| Nama | NIM |
|---|---|
| Maureen Calista Surjo | 2802536392 |
| Jessica Eileen Handakara | 2802479426 |
| Sabrina Arfanindia Devi | 2802448755 |
| Savero Aurelio Armanto | 2802479754 |
| Muadz Arfan | 2802522424 |

---

## Fitur

### Mahasiswa

- **Dashboard:** ringkasan lamaran (terkirim, dalam proses, wawancara, diterima), lamaran terbaru, dan kelengkapan profil.
- **Cari Lowongan:** pencarian kata kunci, filter jenis kerja, sistem kerja, bidang, dan lokasi, serta urutan hasil.
- **Detail Lowongan:** deskripsi, tanggung jawab, persyaratan, keahlian, kompensasi, info perusahaan, dan tombol lamar.
- **Lamaran saya:** daftar lamaran dengan tab status. Lamaran yang belum diproses bisa dibatalkan.
- **Profil:** foto, data pendidikan, tentang saya, portofolio, serta kelola keahlian dan pengalaman.
- **Profil perusahaan publik:** informasi perusahaan dan lowongan yang sedang dibuka.

### Perusahaan / HR

- **Dashboard:** lowongan dibuka, total pelamar, pelamar baru, dan wawancara, plus pelamar terbaru dan lowongan aktif.
- **Kelola lowongan:** buat, ubah, tutup/buka kembali, dan hapus lowongan (lowongan yang sudah punya pelamar cukup ditutup).
- **Kelola pelamar:** filter per lowongan, cari nama, tab status, dan ubah status lamaran.
- **Profil pelamar:** profil lengkap mahasiswa yang melamar beserta tombol hubungi via WhatsApp atau email.
- **Profil perusahaan:** logo, deskripsi, informasi, dan kontak perusahaan.

Status lamaran: **Terkirim** (di sisi HR: Baru) → **Ditinjau** → **Shortlist** → **Wawancara** → **Diterima** / **Tidak lanjut**.

### Catatan cakupan

StudentGig tidak memiliki chat internal, payment gateway, rating, bookmark, atau notifikasi. Negosiasi, pembayaran, dan kesepakatan kerja dilakukan langsung antara mahasiswa dan perusahaan di luar platform.

---

## Teknologi

- **Laravel 12** (PHP 8.2+), pola MVC
- **Blade** dengan komponen yang dipakai ulang (`resources/views/components`)
- **Bootstrap 5** lewat **Vite**, dengan tema warna StudentGig di `resources/css/app.css`
- **MySQL** (database `studentgig`)
- **laravel/ui** untuk autentikasi (login dan registrasi per peran)

---

## Instalasi dari Nol

Yang perlu disiapkan: PHP 8.2+, Composer, Node.js + npm, dan XAMPP (MySQL).

1. **Clone repositori**

   ```bash
   git clone https://github.com/unvariablehuman/StudentGig.git
   cd StudentGig
   ```

2. **Install dependensi**

   ```bash
   composer install
   npm install
   ```

3. **Siapkan file `.env`**

   ```bash
   cp .env.example .env
   ```

   Pengaturan database bawaan sudah sesuai XAMPP:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=studentgig
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Buat database `studentgig`**

   Jalankan Apache dan MySQL di XAMPP Control Panel, buka `http://localhost/phpmyadmin`, lalu buat database baru bernama `studentgig` (collation `utf8mb4_unicode_ci`).

5. **Buat application key**

   ```bash
   php artisan key:generate
   ```

6. **Buat tabel dan isi data contoh**

   ```bash
   php artisan migrate --seed
   ```

7. **Hubungkan folder upload (foto profil dan logo)**

   ```bash
   php artisan storage:link
   ```

8. **Jalankan Vite** (biarkan terminal ini tetap terbuka)

   ```bash
   npm run dev
   ```

9. **Jalankan server Laravel** di terminal lain

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`.

---

## Akun Demo

Dibuat oleh seeder. Kata sandi semua akun: `password`.

| Peran | Email |
|---|---|
| Mahasiswa | `jane@studentgig.test` |
| Perusahaan (Kreasi Studio) | `hr@kreasi.test` |

Mahasiswa lain yang melamar ke Kreasi Studio juga tersedia: `raka@studentgig.test`, `dina@studentgig.test`, `farhan@studentgig.test`.

Masuk lewat halaman yang sesuai peran (**Masuk / Daftar** di Beranda, lalu pilih peran). Akun mahasiswa tidak bisa masuk lewat halaman perusahaan, dan sebaliknya.

---

## Menjalankan Tes

Tes memakai SQLite in-memory, jadi tidak menyentuh data di MySQL. Pastikan ekstensi `pdo_sqlite` aktif di PHP (cek dengan `php -m`).

```bash
php artisan test
```

Untuk mengecek build aset produksi:

```bash
npm run build
```

---

## Deploy

Situs di-deploy ke Azure App Service (paket gratis Azure for Students) lewat GitHub Actions setiap ada push ke `main`. Langkah membuat resource, App Settings, menjalankan seeder, dan menghapus resource ada di [docs/deploy-azure.md](docs/deploy-azure.md).
