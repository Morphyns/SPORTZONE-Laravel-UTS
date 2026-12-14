@extends('layouts.app')
@section('title', $produk['nama'])
@section('content')
<nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
    <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Produk</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $produk['nama'] }}</li>
</ol></nav>
<div class="row g-4 align-items-center">
    <div class="col-md-5"><div class="product-icon rounded-4 shadow-sm" style="min-height:300px;font-size:8rem">{{ $produk['ikon'] }}</div></div>
    <div class="col-md-7">
        <span class="badge text-bg-dark mb-2">{{ $produk['kategori'] }}</span>
        <h1 class="h2 fw-bold">{{ $produk['nama'] }}</h1>
        <p class="fs-3 fw-bold text-danger">Rp {{ number_format($produk['harga'], 0, ',', '.') }}</p>
        <p class="text-secondary">{{ $produk['deskripsi'] }}</p>
        <p>Stok: <strong>{{ $produk['stok'] }}</strong></p>
        @if ($produk['tersedia'])
            <a class="btn btn-sport btn-lg" href="{{ route('pesanan.create', ['produk'=>$produk['nama']]) }}">Pesan Sekarang</a>
        @else
            <button class="btn btn-secondary btn-lg" disabled>Stok Habis</button>
        @endif
        <a class="btn btn-outline-dark btn-lg ms-2" href="{{ route('produk.index') }}">Kembali</a>
    </div>
</div>
@endsection
