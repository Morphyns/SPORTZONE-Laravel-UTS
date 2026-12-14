@extends('layouts.app')
@section('title', 'Demo Blade')
@section('content')
<h1 class="h2">Demo Dasar Blade — Bab 2</h1>
<h2 class="h5 mt-4">{{ $nama }}</h2><p>Pemilik: {{ $pemilik }}</p>
@if ($buka)
    <p class="text-success">Status: BUKA ({{ $jam }})</p>
@else
    <p class="text-danger">Status: TUTUP</p>
@endif
{{-- Komentar ini tidak tampil pada HTML browser --}}
<p>Slogan: {{ $slogan ?? 'Gear up. Move forward.' }}</p>
<h2 class="h5 mt-4">Daftar produk</h2>
<ul>
@forelse ($daftarProduk as $item)
    <li class="{{ $loop->even ? 'text-secondary' : '' }}">
        {{ $loop->iteration }}. {{ $item['nama'] }} — Rp {{ number_format($item['harga'],0,',','.') }}
        @if ($item['stok'] === 0)<strong>(HABIS)</strong>@elseif ($item['stok'] < 10)<em>(stok terbatas)</em>@endif
        @if ($loop->first)<span class="badge text-bg-warning">TERLARIS</span>@endif
    </li>
@empty
    <li>Belum ada produk.</li>
@endforelse
</ul>
<p>Total produk: {{ count($daftarProduk) }}</p>
@endsection
