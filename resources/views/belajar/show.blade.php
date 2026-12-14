@extends('layouts.app')
@section('title', 'Bab '.$nomor)
@section('content')
<a href="{{ route('belajar.index') }}" class="link-secondary">← Semua bab</a>
<div class="mt-3 mb-4"><span class="badge text-bg-danger">BAB {{ $nomor }}</span><h1 class="h2 fw-bold mt-2">{{ $dataBab['judul'] }}</h1><p class="lead text-secondary">{{ $dataBab['tujuan'] }}</p></div>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4"><div class="card-body">
            <h2 class="h5">Materi inti</h2>
            <ul>@foreach ($dataBab['materi'] as $materi)<li class="mb-2">{{ $materi }}</li>@endforeach</ul>
        </div></div>
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h2 class="h5">Praktikum SPORTZONE</h2><p>{{ $dataBab['praktik'] }}</p>
            <h3 class="h6">Tugas mandiri</h3><p class="mb-0">{{ $dataBab['tugas'] }}</p>
        </div></div>
    </div>
    <aside class="col-lg-4"><div class="alert alert-info"><strong>Konsep kunci</strong><p class="mb-0 mt-2">{{ $dataBab['konsep'] }}</p></div></aside>
</div>
@endsection
