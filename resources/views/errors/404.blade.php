<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman tidak ditemukan - Lamonte.id</title>
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body class="dashboard-page">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <section class="card border-0 shadow-sm text-center p-4 p-md-5" style="max-width: 540px">
            <p class="page-kicker mb-2">404 · TIDAK DITEMUKAN</p>
            <h1 class="display-5 fw-bold">Halaman ini tidak tersedia</h1>
            <p class="text-muted mb-4">Tautan mungkin sudah berubah atau alamat yang dibuka tidak tepat. Kembali ke halaman yang tersedia.</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                @auth
                    <a class="btn btn-dark" href="{{ route('dashboard') }}">Ke dashboard</a>
                    <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">Buka katalog</a>
                @else
                    <a class="btn btn-dark" href="{{ route('home') }}">Halaman utama</a>
                    <a class="btn btn-outline-secondary" href="{{ route('login') }}">Masuk</a>
                @endauth
            </div>
        </section>
    </main>
</body>
</html>
