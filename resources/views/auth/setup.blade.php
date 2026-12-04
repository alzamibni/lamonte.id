<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siapkan Admin - Lamonte.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body>
<main class="container auth-shell">
    <div class="auth-card card border-0">
        <p class="page-kicker mb-2">LAMONTE.ID · PENGATURAN AWAL</p>
        <h1 class="h3 fw-bold mb-2">Buat akun admin</h1>
        <p class="text-muted mb-4">Pengaturan ini hanya tersedia sebelum akun pertama dibuat.</p>

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('setup.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="name">Nama</label>
                <input class="form-control" id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email admin</label>
                <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Kata sandi</label>
                <input class="form-control" id="password" type="password" name="password" minlength="10" autocomplete="new-password" required>
                <div class="form-text">Minimal 10 karakter.</div>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password_confirmation">Ulangi kata sandi</label>
                <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" minlength="10" autocomplete="new-password" required>
            </div>
            <button class="btn btn-dark w-100" type="submit">Buat akun admin</button>
        </form>
    </div>
</main>
</body>
</html>
