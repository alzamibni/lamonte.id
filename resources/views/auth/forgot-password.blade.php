<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Lamonte.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body>
<main class="container auth-shell">
    <div class="auth-card card border-0">
        <p class="page-kicker mb-2">LAMONTE.ID · PEMULIHAN AKUN</p>
        <h1 class="h3 fw-bold mb-2">Lupa password?</h1>
        <p class="text-muted mb-4">Masukkan email akun Anda untuk menerima tautan reset password.</p>

        @if(session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="form-label" for="email">Email akun</label>
                <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            </div>
            <button class="btn btn-dark w-100" type="submit">Kirim tautan reset</button>
        </form>
        <a class="d-inline-block mt-4 text-decoration-none" href="{{ route('login') }}">← Kembali ke halaman masuk</a>
    </div>
</main>
</body>
</html>
