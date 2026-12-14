@props(['produk', 'href' => '#'])
<div class="card h-100 border-0 shadow-sm">
    <div class="product-icon rounded-top">{{ $produk['ikon'] }}</div>
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <span class="badge text-bg-dark">{{ $produk['kategori'] }}</span>
            <span class="badge text-bg-{{ $produk['tersedia'] ? 'success' : 'secondary' }}">{{ $produk['tersedia'] ? 'Tersedia' : 'Habis' }}</span>
        </div>
        <h5 class="card-title">{{ $produk['nama'] }}</h5>
        <p class="fw-bold text-danger mb-2">Rp {{ number_format($produk['harga'], 0, ',', '.') }}</p>
        <p class="card-text text-secondary">{{ $produk['deskripsi'] }}</p>
        <a href="{{ $href }}" class="btn btn-outline-dark mt-auto">Lihat Detail</a>
    </div>
</div>
