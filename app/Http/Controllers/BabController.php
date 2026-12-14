<?php

namespace App\Http\Controllers;

class BabController extends Controller
{
    private array $bab = [
        1 => ['judul'=>'Persiapan Laravel dan Alur Request', 'tujuan'=>'Memahami peta kerja Laravel dan menayangkan halaman pertama.', 'materi'=>['Laravel adalah framework PHP dengan pola MVC.','Route mencocokkan URL dengan tujuan.','View menyimpan file Blade di resources/views.','Controller menyiapkan data untuk view.'], 'praktik'=>'Buka /halo-sport untuk melihat halaman Blade pertama.', 'konsep'=>'Route → Controller → View → HTML di browser.', 'tugas'=>'Buat halaman /tentang yang menampilkan nama, NIM, dan kelas.'],
        2 => ['judul'=>'Dasar Blade', 'tujuan'=>'Menampilkan data dengan aman, memakai kondisi dan perulangan.', 'materi'=>['{{ $variabel }} menampilkan data dengan escape HTML.','{!! $html !!} menampilkan HTML mentah dan hanya untuk konten tepercaya.','Komentar Blade ditulis dengan {{-- komentar --}}.','Kondisi: @if, @elseif, @else, @unless, @isset, @empty, @switch.','Perulangan: @foreach dan @forelse; objek $loop menyediakan index, iteration, count, first, last, even, odd.'], 'praktik'=>'Lihat profil toko dan daftar produk di bagian demo Bab 2.', 'konsep'=>'Gunakan {{ }} untuk keluaran data pengguna agar aman dari XSS.', 'tugas'=>'Tambahkan tiga produk dan label TERLARIS untuk item pertama menggunakan $loop->first.'],
        3 => ['judul'=>'Layout dan Pewarisan Template', 'tujuan'=>'Menulis kerangka sekali dan memakainya di semua halaman.', 'materi'=>['@extends menyatakan layout induk.','@section mengisi bagian yang disediakan layout.','@yield membuat area dinamis pada layout.','@include menyisipkan partial seperti navbar dan footer.','@push dan @stack menambahkan CSS atau JavaScript khusus halaman.'], 'praktik'=>'Periksa resources/views/layouts/app.blade.php dan partials navbar/footer.', 'konsep'=>'Prinsip DRY: Don’t Repeat Yourself; kerangka halaman tidak disalin ke setiap view.', 'tugas'=>'Tambahkan halaman Tentang dan tautkan ke navbar.'],
        4 => ['judul'=>'Bootstrap 5 dan Sistem Grid', 'tujuan'=>'Membuat tata letak responsif dengan grid dan utility class.', 'materi'=>['Bootstrap dapat dipasang melalui CDN atau npm/Vite.','Urutan grid: .container → .row → .col-*.','Satu baris grid memiliki 12 kolom.','Breakpoint: sm 576px, md 768px, lg 992px, xl 1200px, xxl 1400px.','Utility class: m-*, p-*, text-*, bg-*, d-flex, rounded, shadow, dan lainnya.'], 'praktik'=>'Ubah lebar browser dan amati grid kartu produk SPORTZONE.', 'konsep'=>'Mobile first: mulai dari tampilan layar kecil, lalu tambahkan breakpoint untuk layar lebih besar.', 'tugas'=>'Ubah grid kartu menjadi col-6 col-md-4 col-xl-3 dan jelaskan hasilnya.'],
        5 => ['judul'=>'Komponen Bootstrap dan Blade', 'tujuan'=>'Merakit navbar, kartu, tabel, alert, modal, dan komponen Blade.', 'materi'=>['Navbar menyediakan navigasi responsif.','Card menjadi wadah informasi produk.','Button, alert, dan badge memberi aksi serta status.','Table menampilkan data dalam bentuk baris dan kolom.','Modal membutuhkan JavaScript Bootstrap bundle.','Komponen Blade anonim disimpan di resources/views/components dan dipanggil dengan x-nama.'], 'praktik'=>'Lihat kartu produk, tabel stok, modal info pengiriman, dan komponen x-kartu-produk.', 'konsep'=>'Komponen menerima props dan slot sehingga markup dapat dipakai berulang.', 'tugas'=>'Buat komponen x-notifikasi dengan props tipe dan pesan.'],
        6 => ['judul'=>'Form dan Validasi', 'tujuan'=>'Membuat form aman dengan CSRF, validasi, dan pesan galat.', 'materi'=>['@csrf menyisipkan token perlindungan form.','$request->validate() memeriksa data di server.','@error menampilkan pesan galat per field.','old() mengisi ulang nilai sebelumnya.','Flash message menampilkan pesan sekali setelah redirect.','Aturan umum: required, string, email, integer, numeric, min, max, in, nullable.'], 'praktik'=>'Kirim form pemesanan dengan data kosong, email salah, atau jumlah di atas 20.', 'konsep'=>'Validasi server tetap wajib meskipun browser juga melakukan validasi.', 'tugas'=>'Coba semua skenario validasi pada halaman pemesanan dan perhatikan old().'],
    ];

    public function index()
    {
        return view('belajar.index', ['bab' => $this->bab]);
    }

    public function show(int $bab)
    {
        abort_unless(isset($this->bab[$bab]), 404);
        return view('belajar.show', ['nomor' => $bab, 'dataBab' => $this->bab[$bab]]);
    }
}
