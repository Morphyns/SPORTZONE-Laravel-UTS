@extends('layouts.app')
@section('title', 'Form Pemesanan')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <span class="text-danger fw-semibold">CHECKOUT</span>
        <h1 class="h2 fw-bold mb-3">Form pemesanan SPORTZONE</h1>
        <p class="text-secondary">Isi data berikut untuk simulasi pemesanan. Data belum disimpan ke database.</p>
        <form action="{{ route('pesanan.store') }}" method="POST" novalidate class="card border-0 shadow-sm p-3 p-md-4">
            @csrf
            <div class="mb-3">
                <label for="nama" class="form-label">Nama lengkap</label>
                <input id="nama" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="telepon" class="form-label">Nomor telepon (10–13 digit)</label>
                    <input id="telepon" name="telepon" value="{{ old('telepon') }}" class="form-control @error('telepon') is-invalid @enderror">
                    @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="produk" class="form-label">Produk</label>
                    <select id="produk" name="produk" class="form-select @error('produk') is-invalid @enderror">
                        <option value="">-- Pilih produk --</option>
                        @foreach ($daftarProduk as $item)
                            <option value="{{ $item['nama'] }}" @selected(old('produk', request('produk')) === $item['nama'])>{{ $item['nama'] }}</option>
                        @endforeach
                    </select>
                    @error('produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" min="1" max="20" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" class="form-control @error('jumlah') is-invalid @enderror">
                    @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat pengiriman</label>
                <textarea id="alamat" name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <fieldset class="mb-3">
                <legend class="form-label">Metode pembayaran</legend>
                @foreach (['Transfer Bank','COD','E-Wallet'] as $metode)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="metode_bayar" id="bayar{{ $loop->index }}" value="{{ $metode }}" @checked(old('metode_bayar') === $metode)>
                        <label class="form-check-label" for="bayar{{ $loop->index }}">{{ $metode }}</label>
                    </div>
                @endforeach
                @error('metode_bayar')<div class="text-danger small">{{ $message }}</div>@enderror
            </fieldset>
            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan (opsional)</label>
                <textarea id="catatan" name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea>
            </div>
            <button type="submit" class="btn btn-sport btn-lg">Kirim Pesanan</button>
        </form>
    </div>
</div>
@endsection
