<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Lamonte.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body class="login-page">
<main class="login-shell">
    <section class="login-brand-panel" aria-label="Tentang Lamonte">
        <div class="login-brand">
            <img src="{{ asset('images/lamonte-logo-transparent.png') }}" alt="Logo Lamonte">
            <span>LAMONTE.ID</span>
        </div>
        <div class="login-brand-copy">
            <span class="login-eyebrow">LAMONTE MANAGEMENT SYSTEM</span>
            <h2>Semua produk,<br>lebih mudah dikelola.</h2>
            <p>Ruang kerja untuk merapikan katalog dan memantau persediaan Lamonte.</p>
        </div>
        <div class="login-brand-footer"><span class="login-brand-dot"></span> Sistem pengelolaan internal</div>
    </section>

    <section class="login-form-panel" aria-labelledby="login-title">
        <div class="login-form-wrap">
            <p class="page-kicker mb-2">SELAMAT DATANG KEMBALI</p>
            <h1 id="login-title" class="h3 fw-bold mb-2">Masuk ke akun Anda</h1>
            <p class="text-muted mb-4">Masuk dengan email akun Lamonte.</p>

            @if($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif
            @if(session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" placeholder="nama@email.com" required autofocus>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0" for="password">Kata sandi</label>
                        <a class="login-inline-link" href="{{ route('password.request') }}">Lupa password?</a>
                    </div>
                    <div class="login-password-field">
                        <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
                        <button class="login-password-toggle" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" data-password-toggle="password">Tampilkan</button>
                    </div>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-dark w-100 login-submit" type="submit">Masuk <span aria-hidden="true">→</span></button>
            </form>

            @if($needsSetup)
                <p class="small text-muted mt-4 mb-0">Belum ada akun admin? <a class="login-inline-link" href="{{ route('setup') }}">Buat akun pertama</a>.</p>
            @endif
            <a class="login-home-link" href="{{ route('home') }}">← Kembali ke halaman utama</a>
        </div>
    </section>
</main>
<script>
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.textContent = visible ? 'Sembunyikan' : 'Tampilkan';
            button.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            button.setAttribute('aria-pressed', String(visible));
        });
    });
</script>
</body>
</html>
