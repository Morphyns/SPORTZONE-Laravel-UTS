@extends('layouts.app')
@section('title', 'Katalog Produk')
@section('content')
<div class="mb-4">
    <span class="text-danger fw-semibold">KATALOG SPORTZONE</span>
    <h1 class="h2 fw-bold">Semua perlengkapan olahraga</h1>
    <p class="text-secondary">Pilih perlengkapan yang mendukung aktivitas dan target latihanmu.</p>
</div>
<div class="d-flex flex-wrap gap-2 mb-4">
    <a class="btn btn-sm {{ !$kategori ? 'btn-dark' : 'btn-outline-dark' }}" href="{{ route('produk.index') }}">Semua</a>
    @foreach (['Sepatu','Bola','Pakaian','Raket','Fitness'] as $jenis)
        <a class="btn btn-sm {{ $kategori === $jenis ? 'btn-dark' : 'btn-outline-dark' }}" href="{{ route('produk.index', ['kategori'=>$jenis]) }}">{{ $jenis }}</a>
    @endforeach
</div>
<div class="row g-4">
    @forelse ($daftarProduk as $produk)
        <div class="col-12 col-md-6 col-lg-4">
            <x-kartu-produk :produk="$produk" :href="route('produk.show', $produk['id'])" />
        </div>
    @empty
        <div class="col-12"><div class="alert alert-warning">Belum ada produk pada kategori ini.</div></div>
    @endforelse
</div>
<div class="mt-4 text-secondary small">Menampilkan {{ count($daftarProduk) }} produk.</div>
@endsection
