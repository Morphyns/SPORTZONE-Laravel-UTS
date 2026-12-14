<nav class="navbar navbar-expand-lg navbar-dark navbar-sport">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><span class="brand-mark">SPORT</span>ZONE</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navSport" aria-controls="navSport" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navSport">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">Produk</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}" href="{{ route('pesanan.create') }}">Pemesanan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('belajar.*') ? 'active' : '' }}" href="{{ route('belajar.index') }}">Materi Bab 1–6</a></li>
            </ul>
        </div>
    </div>
</nav>
