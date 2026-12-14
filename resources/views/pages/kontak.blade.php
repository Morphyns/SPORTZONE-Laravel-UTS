@extends('layouts.app')
@section('title', 'Kontak')
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <span class="text-danger fw-semibold">HUBUNGI KAMI</span>
        <h1 class="h2 fw-bold">Kami siap membantu kebutuhan olahragamu.</h1>
        <p class="text-secondary">Email: halo@sportzone.test<br>WhatsApp: 0812-3456-7890<br>Jam layanan: Senin–Sabtu, 09.00–17.00.</p>
        <button class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#modalInfo">Syarat & Ketentuan</button>
    </div>
    <div class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body"><h2 class="h5">Lokasi toko</h2><p class="mb-0">Jl. Semangat Olahraga No. 10<br>Indonesia</p></div></div></div>
</div>
<div class="modal fade" id="modalInfo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Syarat & Ketentuan</h5><button class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body">Halaman ini merupakan simulasi praktikum. Pemesanan belum terhubung dengan pembayaran atau database.</div>
        <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Mengerti</button></div>
    </div></div>
</div>
@endsection
@push('scripts')
<script>console.log('Halaman kontak SPORTZONE dimuat');</script>
@endpush
