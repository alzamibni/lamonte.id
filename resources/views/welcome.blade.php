<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lamonte.id - Fashion Anak</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>

<body class="welcome-page">

    <div class="welcome-card">
        <img class="welcome-logo" src="{{ asset('images/lamonte-logo-transparent.png') }}" alt="Logo Lamonte">
        <h1 class="welcome-title">
            LAMONTE.ID
        </h1>

        <p class="welcome-text">
            Fashion anak pilihan dengan sentuhan lembut dan nyaman.
            Selamat datang di ruang pengelolaan Lamonte.
        </p>

        <a href="{{ route('dashboard') }}"
           class="btn btn-dark btn-product">
            Masuk ke Katalog Produk
        </a>

    </div>

</body>
</html>
