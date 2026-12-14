<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\BabController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->whereNumber('id')->name('produk.show');
Route::get('/pemesanan', [PesananController::class, 'create'])->name('pesanan.create');
Route::post('/pemesanan', [PesananController::class, 'store'])->name('pesanan.store');
Route::view('/kontak', 'pages.kontak')->name('kontak');
Route::view('/tentang', 'pages.tentang')->name('tentang');

/* Area belajar Bab 1-6: tiap halaman memperagakan konsep bab tersebut. */
Route::get('/belajar', [BabController::class, 'index'])->name('belajar.index');
Route::get('/belajar/bab/{bab}', [BabController::class, 'show'])
    ->whereNumber('bab')->name('belajar.bab');

Route::get('/halo-sport', function () {
    return view('contoh.halo');
})->name('contoh.halo');

Route::get('/demo-blade', function () {
    $profil = ['nama'=>'SPORTZONE', 'pemilik'=>'Tim SPORTZONE', 'buka'=>true, 'jam'=>'09.00–21.00'];
    $produk = \App\Support\DataProduk::semua();
    return view('contoh.blade', $profil + ['daftarProduk'=>$produk]);
})->name('contoh.blade');
