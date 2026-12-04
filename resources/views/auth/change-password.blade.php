<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - Lamonte.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body>
<main class="container auth-shell">
    <div class="auth-card card border-0">
        <p class="page-kicker mb-2">LAMONTE.ID · KEAMANAN</p>
        <h1 class="h3 fw-bold mb-2">Ganti password akun</h1>
        <p class="text-muted mb-4">Konfirmasi password saat ini sebelum menyimpan yang baru.</p>

        @if(session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('account.password.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="current_password">Password saat ini</label>
                <input class="form-control" id="current_password" type="password" name="current_password" autocomplete="current-password" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password baru</label>
                <input class="form-control" id="password" type="password" name="password" minlength="10" autocomplete="new-password" required>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password_confirmation">Ulangi password baru</label>
                <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" minlength="10" autocomplete="new-password" required>
            </div>
            <button class="btn btn-dark w-100" type="submit">Perbarui password</button>
        </form>
        <a class="d-inline-block mt-4 text-decoration-none" href="{{ route('dashboard') }}">← Kembali ke dashboard</a>
    </div>
</main>
</body>
</html>
