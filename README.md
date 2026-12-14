# SPORTZONE — Proyek Praktikum Laravel Bab 1–7

Paket ini adalah **proyek Laravel 12 lengkap** dengan tema toko perlengkapan olahraga. Struktur dan konsep mengikuti modul praktikum Blade.php & Bootstrap 5: persiapan Laravel, dasar Blade, layout, Bootstrap grid, komponen, form/validasi, dan proyek mini.

## Tampilan Aplikasi

### Beranda

![Halaman Beranda SPORTZONE](https://i.ibb.co/FLvJ7rTG/Whats-App-Image-2026-12-14-at-14-17-43.jpg)

### Produk

![Halaman Produk SPORTZONE](https://i.ibb.co/MDvBZvc8/Produk.jpg)

### Pemesanan

![Halaman Pemesanan SPORTZONE](https://i.ibb.co/cKBSSxC6/Pemesanan.jpg)

### Kontak

![Halaman Kontak SPORTZONE](https://i.ibb.co/Fq00v4X7/kontak.jpg)

### Materi Bab 1–6

![Halaman Materi Bab 1-6 SPORTZONE](https://i.ibb.co/1YXHMssg/Materi-1-6.jpg)

## Penting: ini bukan ZIP overlay
Ekstrak ZIP ini, buka folder `SPORTZONE_Laravel_Bab1-7` di VS Code, lalu jalankan `composer install`. File `artisan` sudah tersedia di folder utama. Jangan jalankan perintah dari folder di dalam `app` atau `resources`.

## Persyaratan
- PHP 8.2 atau lebih baru
- Composer
- Browser
- Koneksi internet untuk mengunduh dependency Composer dan Bootstrap CDN

Periksa instalasi:
```bash
php -v
composer -V
```

## Menjalankan di Windows / VS Code
1. Ekstrak ZIP.
2. VS Code → File → Open Folder → pilih folder `SPORTZONE_Laravel_Bab1-7` (folder yang berisi `artisan` dan `composer.json`).
3. Buka Terminal → New Terminal. Pastikan terminal berada di folder proyek.
4. Jalankan:
```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```
5. Buka `http://127.0.0.1:8000`.

Jika PowerShell menolak `copy` karena file sudah ada, lanjutkan saja. Jika `composer install` selesai tetapi key belum dibuat, jalankan `php artisan key:generate`.

## Halaman yang tersedia
| URL | Isi |
|---|---|
| `/` | Beranda SPORTZONE |
| `/produk` | Katalog produk dengan filter kategori |
| `/produk/1` | Detail produk; ID tidak ada menghasilkan 404 |
| `/pemesanan` | Form dengan validasi Laravel |
| `/kontak` | Kontak dan modal Bootstrap |
| `/tentang` | Tentang toko |
| `/belajar` | Ringkasan materi Bab 1–6 |
| `/belajar/bab/1` sampai `/belajar/bab/6` | Materi dan tugas ringkas per bab |
| `/halo-sport` | Contoh route ke view Bab 1 |
| `/demo-blade` | Contoh echo, kondisi, @forelse, dan $loop Bab 2 |

## Peta materi ke kode
- **Bab 1:** `routes/web.php`, `resources/views/contoh/halo.blade.php`, struktur proyek Laravel.
- **Bab 2:** `resources/views/contoh/blade.blade.php`, penggunaan `{{ }}`, `@if`, `@forelse`, `$loop`.
- **Bab 3:** `resources/views/layouts/app.blade.php`, `resources/views/partials/*`, `@extends`, `@yield`, `@include`, `@stack`.
- **Bab 4:** Bootstrap 5 CDN dan grid responsif pada halaman beranda dan katalog.
- **Bab 5:** navbar, card, badge, button, alert, tabel (dapat dikembangkan), modal, komponen `x-kartu-produk`.
- **Bab 6:** `PesananController`, `resources/views/pesanan/create.blade.php`, `@csrf`, validasi, `@error`, `old()`, `@checked`.
- **Bab 7:** `HomeController`, `ProdukController`, `PesananController`, `DataProduk`, katalog, detail, pemesanan, kontak.

## Uji yang disarankan
- Buka `/produk/99` — harus menampilkan 404.
- Buka detail produk yang stoknya habis (contoh `/produk/4`) — tombol pesan nonaktif.
- Kirim form pemesanan dalam keadaan kosong — pesan validasi muncul.
- Isi email salah — pesan email muncul.
- Isi jumlah 25 — validasi batas jumlah muncul.
- Isi semua data dengan benar — flash message sukses tampil.
- Uji tampilan di lebar HP, tablet, dan desktop melalui DevTools.

## Catatan
- Data produk disimpan dalam array PHP, sesuai pendekatan awal modul; belum menggunakan database/Eloquent.
- Form pemesanan adalah simulasi: validasi dilakukan, tetapi pesanan belum disimpan ke database dan tidak ada pembayaran sungguhan.
- Bootstrap dimuat melalui CDN, sehingga perlu internet.
- Kontak dan identitas toko merupakan data contoh.
