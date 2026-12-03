# Deploy StudentGig ke Azure (paket gratis Azure for Students)

Panduan ini memasang StudentGig di Azure memakai layanan yang gratis untuk akun **Azure for Students**:

| Layanan | Pilihan | Catatan biaya |
|---|---|---|
| App Service (Linux, PHP 8.3) | Plan **Free F1** | Gratis selamanya. Batas: 60 menit CPU per hari, storage 1 GB, tanpa Always On. |
| Azure Database for MySQL – Flexible Server | **Burstable B1ms**, storage **32 GB** | Gratis 750 jam/bulan selama 12 bulan, cukup untuk **satu** server menyala 24 jam. |

Deploy berjalan otomatis lewat GitHub Actions setiap ada push ke branch `main` (file `.github/workflows/deploy-azure.yml`).

> Semua resource dibuat di **satu resource group** (misalnya `rg-studentgig`) dan di **region yang sama**, supaya mudah dipantau dan dihapus setelah penilaian.

> **Region yang diizinkan.** Langganan Azure for Students kampus ini dibatasi policy *Allowed resource deployment regions*: hanya `eastasia`, `koreacentral`, `japaneast`, `australiaeast`, dan `indonesiacentral`. Region lain (termasuk Southeast Asia) akan ditolak. StudentGig memakai **Indonesia Central** (`indonesiacentral`); F1 Linux dan MySQL B1ms tersedia di sana. Cek daftar region yang diizinkan dengan `az policy assignment list --query "[].parameters.listOfAllowedLocations.value"`.

---

## 1. Cara kerja deploy

1. GitHub Actions memasang dependensi, mem-build aset Vite, lalu menjalankan semua tes. Kalau tes gagal, deploy dibatalkan.
2. Dependensi PHP dipasang ulang tanpa paket dev (`composer install --no-dev`). Paket zip dibuat **tanpa** `node_modules`, `tests`, `.git`, dan `.env`.
3. Paket dikirim ke App Service, lalu App Service restart.
4. Saat start, App Service menjalankan `deploy/azure/startup.sh`:
   - memasang konfigurasi nginx (`deploy/azure/nginx.conf`) dengan document root ke `/public`;
   - menjalankan `migrate --force`, `storage:link`, `config:cache`, `route:cache`, dan `view:cache`.
5. Seeder data demo **tidak** dijalankan otomatis. Seeder dijalankan sekali secara manual (langkah 6).

Foto profil dan logo yang diunggah pengguna disimpan di `/home/data/studentgig/public`. Folder ini persisten dan berada di luar folder aplikasi, jadi tidak terhapus saat deploy berikutnya.

---

## 2. Membuat database MySQL

1. Di [portal.azure.com](https://portal.azure.com), cari **Azure Database for MySQL flexible servers**, lalu klik **Create**.
2. Tab **Basics**:
   - **Subscription:** Azure for Students.
   - **Resource group:** buat baru, misalnya `rg-studentgig`.
   - **Server name:** misalnya `studentgig-db` (menjadi `studentgig-db.mysql.database.azure.com`).
   - **Region:** **Indonesia Central** (lihat catatan region yang diizinkan di atas).
   - **MySQL version:** **8.4** (LTS). Jangan pilih 8.0: dukungan standarnya sudah berakhir (April 2026), sehingga server 8.0 berisiko masuk *extended support* yang berbayar.
   - **Workload type:** *For development or hobby projects*.
   - **Compute + storage** → klik **Configure server**:
     - Compute tier **Burstable**, compute size **Standard_B1ms**.
     - Storage size **32 GB**.
     - **Storage autogrowth: matikan.** Kalau menyala, storage bisa melewati 32 GB dan mulai berbayar.
     - IOPS: biarkan *Pre-provisioned* bawaan, **Auto scale IOPS** dimatikan.
     - **High availability: Disabled.**
     - Backup retention **7 hari**, **Geo-redundancy: Disabled.**
   - **Authentication:** *MySQL authentication only*. Isi admin username dan password yang kuat. Simpan di password manager, **jangan** tulis di repo atau grup chat.
3. Tab **Networking**:
   - **Connectivity method:** *Public access (allowed IP addresses)*.
   - Centang **Allow public access from any Azure service within Azure to this server**. App Service F1 tidak mendukung VNet, jadi pilihan ini yang dipakai.
   - Opsional: **Add current client IP address** kalau ingin melihat data dari laptop (MySQL Workbench). Hapus aturan ini setelah selesai.
4. **Review + create**, periksa ringkasan biaya, lalu **Create**. Proses ini memakan beberapa menit.
5. Setelah jadi, buka server tersebut → **Databases** → **Add**:
   - Name `studentgig`, charset `utf8mb4`, collation `utf8mb4_unicode_ci`.
6. Biarkan server parameter `require_secure_transport` tetap **ON** (bawaan). Koneksi dari aplikasi memakai SSL.

---

## 3. Membuat App Service

1. Cari **App Services** → **Create** → **Web App**.
2. Tab **Basics**:
   - **Resource group:** `rg-studentgig` (yang sama).
   - **Name:** misalnya `studentgig-kelompok2`. Alamatnya akan menjadi `https://<nama>.azurewebsites.net`. Kalau portal menawarkan nama dengan akhiran acak, catat alamat lengkapnya.
   - **Publish:** Code.
   - **Runtime stack:** PHP 8.3.
   - **Operating System:** Linux.
   - **Region:** Indonesia Central (sama dengan database).
   - **Linux Plan:** buat baru.
   - **Pricing plan:** klik **Explore pricing plans**, lalu pilih **Free F1**. Portal sering memilih Basic atau Premium secara otomatis, jadi pastikan yang terpilih **F1**.
3. Tab **Deployment**: **jangan** aktifkan *Continuous deployment*. Repo ini sudah punya workflow sendiri; opsi portal akan membuat file workflow tambahan di repo.
   - **Basic authentication: Enable.** Ini dibutuhkan untuk publish profile.
4. Tab **Monitoring**: **Application Insights: No**. Application Insights bisa memunculkan biaya.
5. **Review + create** → **Create**.

### Pengaturan umum

Buka App Service → **Settings** → **Configuration** → **General settings**:

- **Startup Command:** `bash /home/site/wwwroot/deploy/azure/startup.sh`
- **SCM Basic Auth Publishing Credentials:** On
- **FTP basic auth publishing:** Off (tidak dipakai)
- **HTTPS Only:** On

Klik **Save**.

### App Settings (environment variables)

Buka **Settings** → **Environment variables** → tab **App settings**. Tambahkan nilai berikut, lalu **Apply**. Nilai bertanda **rahasia** hanya diisi di portal, **tidak boleh** ditulis di file mana pun di repo.

| Nama | Nilai |
|---|---|
| `APP_NAME` | `StudentGig` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | **rahasia**. Buat di laptop dengan `php artisan key:generate --show`, lalu salin hasilnya (diawali `base64:`). |
| `APP_URL` | `https://<nama-app>.azurewebsites.net` |
| `APP_LOCALE` | `id` |
| `APP_FALLBACK_LOCALE` | `en` |
| `APP_FAKER_LOCALE` | `id_ID` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `<nama-server>.mysql.database.azure.com` |
| `DB_PORT` | `3306` |
| `DB_DATABASE` | `studentgig` |
| `DB_USERNAME` | admin username MySQL |
| `DB_PASSWORD` | **rahasia**: password admin MySQL |
| `MYSQL_ATTR_SSL_CA` | `/etc/ssl/certs/ca-certificates.crt` |
| `SESSION_DRIVER` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `sync` |
| `MAIL_MAILER` | `log` |
| `LOG_CHANNEL` | `stack` |
| `LOG_STACK` | `daily` |
| `LOG_DAILY_DAYS` | `7` |
| `LOG_LEVEL` | `error` |
| `PUBLIC_STORAGE_PATH` | `/home/data/studentgig/public` |
| `TRUSTED_PROXIES` | `*` |
| `SCM_DO_BUILD_DURING_DEPLOYMENT` | `false` |

Keterangan:

- `MYSQL_ATTR_SSL_CA` menunjuk ke kumpulan sertifikat root bawaan container Linux. Kumpulan ini berisi root CA yang dipakai Azure MySQL, jadi tidak ada file sertifikat yang perlu disimpan di repo.
- `TRUSTED_PROXIES=*` membuat Laravel tahu bahwa request aslinya HTTPS (HTTPS diterima load balancer Azure). Tanpa ini, URL CSS dan form bisa menjadi `http://` dan diblokir browser.
- `PUBLIC_STORAGE_PATH` memindahkan upload foto dan logo ke folder persisten di `/home`.
- `SCM_DO_BUILD_DURING_DEPLOYMENT=false` mencegah Azure mem-build ulang. Build sudah dilakukan di GitHub Actions, jadi kuota CPU F1 tidak terpakai untuk build.
- Setiap kali App Settings diubah, App Service restart dan `startup.sh` membuat ulang cache konfigurasi secara otomatis.

---

## 4. Menghubungkan GitHub Actions

1. Di App Service → **Overview** → **Download publish profile**. Buka file tersebut dengan Notepad dan salin **seluruh** isinya.
2. Di GitHub, buka repo → **Settings** → **Secrets and variables** → **Actions**.
   - Tab **Secrets** → **New repository secret**: nama `AZURE_WEBAPP_PUBLISH_PROFILE`, isi dengan isi file publish profile.
   - Tab **Variables** → **New repository variable**: nama `AZURE_WEBAPP_NAME`, isi dengan nama App Service (misalnya `studentgig-kelompok2`).
3. Hapus file publish profile dari laptop setelah disalin. File itu berisi kredensial deploy.

Selama variable `AZURE_WEBAPP_NAME` belum diisi, workflow tetap menjalankan build dan tes, tetapi langkah deploy dilewati.

---

## 5. Deploy pertama

1. Push ke branch `main`, atau buka tab **Actions** → **Deploy ke Azure** → **Run workflow**.
2. Tunggu sampai workflow hijau (sekitar 3–5 menit).
3. Di App Service → **Monitoring** → **Log stream**, pastikan muncul `[startup] selesai` dan tidak ada pesan `migrate gagal`.
4. Buka `https://<nama-app>.azurewebsites.net`. Beranda harus tampil, tetapi belum ada data lowongan.

Kalau `migrate gagal`, periksa `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`, dan pastikan pilihan *Allow public access from any Azure service* di database sudah dicentang.

---

## 6. Menjalankan seeder data demo (sekali saja)

1. App Service → **Development Tools** → **SSH** → **Go**.
2. Jalankan:

   ```bash
   cd /home/site/wwwroot
   php artisan db:seed --force
   ```

3. Setelah selesai, akun demo bisa dipakai (kata sandi `password`): `jane@studentgig.test` (mahasiswa) dan `hr@kreasi.test` (perusahaan).

Catatan:

- Seeder aman dijalankan ulang (tidak membuat data atau file ganda). Namun data dan gambar akun demo akan kembali ke kondisi awal.
- **Jangan** menjalankan `migrate:fresh` atau `migrate:refresh` di server, karena semua data akan terhapus.
- Perintah `artisan` di SSH memakai cache konfigurasi yang dibuat saat start. Kalau muncul error koneksi ke `127.0.0.1`, restart App Service (Overview → Restart), lalu ulangi.

---

## 7. Memastikan tidak ada biaya

1. **Cek Free services.** Cari **Free services** di kotak pencarian portal. Pastikan pemakaian *Azure Database for MySQL Flexible Server* (jam B1ms dan storage) masih di bawah batas gratis.
2. **Pasang budget alert $1:**
   - Cari **Cost Management + Billing** → **Cost Management** → **Budgets** → **Add**.
   - Scope: langganan Azure for Students.
   - Name `studentgig-1usd`, reset period **Monthly**, amount **1** (USD).
   - Alert conditions: **Actual 100%** (opsional tambah **Forecasted 100%**), lalu isi email anggota kelompok.
   - **Create.**
3. **Cek Cost analysis** sehari atau dua hari setelah deploy (Cost Management → **Cost analysis**, filter resource group `rg-studentgig`). Biaya harus $0,00.
4. Hal yang membuat biaya muncul, jadi **hindari**:
   - plan App Service selain F1 (Basic, Standard, Premium);
   - MySQL selain B1ms, storage lebih dari 32 GB, *storage autogrowth* atau *auto scale IOPS* menyala, *high availability*, *geo-redundant backup*;
   - lebih dari satu server MySQL (jatah 750 jam hanya cukup untuk satu server);
   - Application Insights, Key Vault, atau resource tambahan lain;
   - masa gratis MySQL 12 bulan sudah habis.

### Batasan F1 yang perlu diketahui

- Aplikasi tidur setelah sekitar 20 menit tanpa pengunjung. Kunjungan pertama setelahnya lebih lambat beberapa detik (container start dan menjalankan `startup.sh`). Buka situs beberapa menit sebelum presentasi.
- Kuota CPU 60 menit per hari. Kalau habis, situs berhenti sampai kuota direset keesokan harinya.
- Storage 1 GB untuk aplikasi dan upload. Paket deploy hanya berisi file produksi (tanpa `node_modules` dan tes), dan upload dibatasi 2 MB per gambar.

---

## 8. Menghapus resource setelah penilaian

1. Portal → **Resource groups** → `rg-studentgig` → **Delete resource group**.
2. Ketik nama resource group untuk konfirmasi, lalu **Delete**. App Service, App Service plan, dan server MySQL ikut terhapus. Data tidak bisa dikembalikan, jadi ekspor dulu kalau masih dibutuhkan.
3. Di GitHub, hapus secret `AZURE_WEBAPP_PUBLISH_PROFILE` dan variable `AZURE_WEBAPP_NAME`. Workflow akan tetap menjalankan tes tanpa deploy.
4. Opsional: hapus budget `studentgig-1usd` di Cost Management.

Kalau hanya ingin menjeda sementara, server MySQL bisa di-**Stop** dari halaman Overview. Server yang di-stop otomatis menyala lagi setelah 30 hari.
