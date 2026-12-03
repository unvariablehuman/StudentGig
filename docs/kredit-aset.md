# Kredit aset

Daftar aset dari luar proyek yang dipakai StudentGig, beserta sumber dan lisensinya. Aset lain (ikon, logo StudentGig, logo dan avatar data demo) dibuat sendiri oleh tim atau diekspor dari file Figma proyek.

## Ilustrasi hero Beranda

| | |
|---|---|
| File | `public/images/beranda-kerja-fleksibel.svg` |
| Judul asli | Working remotely |
| Sumber | unDraw, https://undraw.co (dicari lewat https://undraw.co/search/working-remotely) |
| File asli | https://cdn.undraw.co/illustrations/working-remotely_ivtz.svg |
| Pembuat | Katerina Limpitsouni (unDraw) |
| Lisensi | Lisensi unDraw, https://undraw.co/license |
| Diunduh | 3 Desember 2026 |

**Ringkasan lisensi:** boleh dipakai gratis untuk proyek nonkomersial maupun komersial, boleh diubah, dan **tidak wajib mencantumkan kredit**. Yang dilarang: menyusun aset unDraw menjadi layanan tiruan atau pesaing, mendistribusikannya dalam bentuk paket (*pack*), membuat integrasi untuk unDraw, dan memakai asetnya untuk melatih AI atau machine learning. Karena tidak wajib atribusi, tidak ada kredit di footer; sumbernya dicatat di sini dan di komentar dalam file SVG.

**Perubahan dari file asli:**

- Warna diganti ke token StudentGig: `#6c63ff` → mint `#80cbc4`; `#3f3d56` → ink `#163d3a`; `#2f2e41` → dark `#246a61`; `#ffb6b6` (kulit) → `#f1cdb3`, warna kulit netral yang lembut (pengecualian khusus ilustrasi ini, bukan token; tidak dipakai di UI); `#e6e6e6` → line `#dfe9e5`; `#fff` → putih.
- Dibersihkan dengan whitelist: hanya elemen bentuk dasar (`svg`, `g`, `path`, `circle`, `rect`, `polygon`) dan atribut geometri/warna yang dipertahankan. File asli tidak berisi `<script>`, event handler, maupun link eksternal; atribut `id` serta `width`/`height` dibuang (ukuran diatur lewat atribut `<img>` dan CSS).
