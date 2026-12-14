<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SPORTZONE') | Praktikum Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --sport-dark:#101820; --sport-accent:#e63946; }
        body { background:#f5f7fa; color:#20252b; }
        .navbar-sport { background:var(--sport-dark); }
        .brand-mark { color:#ffca3a; }
        .hero-sport { background:linear-gradient(120deg,#101820,#263746); color:white; }
        .btn-sport { background:var(--sport-accent); color:white; border-color:var(--sport-accent); }
        .btn-sport:hover { background:#c92f3b; color:white; }
        .product-icon { min-height:150px; display:grid; place-items:center; background:#edf1f5; font-size:4rem; }
        .footer-sport { background:#101820; color:#dce3ea; }
    </style>
    @stack('styles')
</head>
<body>
    @include('partials.navbar')
    <main class="container py-4 py-lg-5">
        @include('partials.flash')
        @yield('content')
    </main>
    @include('partials.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
