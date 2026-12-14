@extends('layouts.app')
@section('title', 'Materi Praktikum')
@section('content')
<h1 class="h2 fw-bold">Materi praktikum Bab 1–6</h1>
<p class="text-secondary">Ringkasan konsep, tujuan, praktik, dan tugas setiap bab. Proyek mini integrasi seluruh materi ada di halaman SPORTZONE.</p>
<div class="row g-3">
@foreach ($bab as $nomor => $materi)
    <div class="col-12 col-md-6">
        <a href="{{ route('belajar.bab', $nomor) }}" class="text-decoration-none text-dark">
            <div class="card h-100 border-0 shadow-sm"><div class="card-body">
                <span class="badge text-bg-danger mb-2">BAB {{ $nomor }}</span>
                <h2 class="h5">{{ $materi['judul'] }}</h2>
                <p class="text-secondary mb-0">{{ $materi['tujuan'] }}</p>
            </div></div>
        </a>
    </div>
@endforeach
</div>
@endsection
