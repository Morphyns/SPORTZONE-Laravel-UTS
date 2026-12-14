@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<section class="hero-sport rounded-4 p-4 p-md-5 mb-5 shadow-sm">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge text-bg-warning mb-3">GEAR UP. MOVE FORWARD.</span>
            <h1 class="display-4 fw-bold">Perlengkapan tepat untuk <span class="brand-mark">performa hebat.</span></h1>
            <p class="lead text-white-50">Temukan perlengkapan olahraga untuk latihan, pertandingan, dan aktivitas sehari-hari.</p>
            <a href="{{ route('produk.index') }}" class="btn btn-sport btn-lg">Jelajahi Produk</a>
        </div>
        <div class="col-lg-4 text-center"><div class="display-1">🏆⚽🏀</div><p class="mb-0 text-white-50">SPORTZONE — your sport, your zone.</p></div>
    </div>
</section>
<div class="d-flex justify-content-between align-items-end mb-3">
    <div><span class="text-danger fw-semibold">PILIHAN TOKO</span><h2 class="h3 mb-0">Produk unggulan</h2></div>
    <a href="{{ route('produk.index') }}" class="link-dark">Lihat semua</a>
</div>
<div class="row g-4">
    @foreach ($produkUnggulan as $produk)
        <div class="col-12 col-md-6 col-lg-4">
            <x-kartu-produk :produk="$produk" :href="route('produk.show', $produk['id'])" />
        </div>
    @endforeach
</div>
@endsection
