<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Akun - Lamonte.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand fw-bold"><img class="brand-logo" src="{{ asset('images/lamonte-logo-transparent.png') }}" alt="" aria-hidden="true"><span>LAMONTE.ID</span></span>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a class="btn-dashboard" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="btn-dashboard" href="{{ route('account.password.edit') }}">Ganti Password</a>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn-logout" type="submit">Keluar</button></form>
            <a class="btn-account-icon is-active" href="{{ route('account.profile.edit') }}" aria-label="Profil akun" title="Profil akun" aria-current="page">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.4-3.4 3.2-5.5 7-5.5s6.6 2.1 7 5.5"/></svg>
            </a>
        </div>
    </div>
</nav>

<main class="container account-shell">
    <div class="account-settings-grid">
    <section class="auth-card card border-0">
        <p class="page-kicker mb-2">LAMONTE.ID · PENGATURAN AKUN</p>
        <h1 class="h3 fw-bold mb-2">Profil akun</h1>
        <p class="text-muted mb-4">Perbarui nama dan email akun ini.</p>

        @if(session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('account.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="name">Nama</label>
                <input class="form-control" id="name" type="text" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="255" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" maxlength="255" required>
                <div class="form-text">Email ini digunakan untuk masuk dan menerima tautan reset password.</div>
            </div>
            <button class="btn btn-dark w-100" type="submit">Simpan profil</button>
        </form>
        <a class="d-inline-block mt-4 text-decoration-none" href="{{ route('dashboard') }}">← Kembali ke dashboard</a>
    </section>

    <section class="account-list-card card border-0" aria-labelledby="account-list-title">
        <div class="card-body">
            <p class="page-kicker mb-2">AKUN PENGGUNA</p>
            <h2 id="account-list-title" class="h4 fw-bold mb-2">Beralih akun</h2>
            <p class="text-muted mb-4">Setiap akun punya nama dan email sendiri, dengan katalog serta stok yang sama.</p>

            <div class="account-list">
                @foreach($accounts as $account)
                    <div class="account-row">
                        <span class="account-avatar" aria-hidden="true">{{ strtoupper(substr($account->name, 0, 1)) }}</span>
                        <div class="account-identity">
                            <strong>{{ $account->name }}</strong>
                            <span>{{ $account->email }} · {{ $account->role === 'viewer' ? 'Hanya melihat' : 'Pengelola' }}</span>
                        </div>
                        @if($account->id === $user->id)
                            <span class="account-current">Sedang dipakai</span>
                        @else
                            <div class="d-flex align-items-center gap-2">
                            <form action="{{ route('account.switch') }}" method="POST">
                                @csrf
                                <input type="hidden" name="email" value="{{ $account->email }}">
                                <button class="btn btn-sm btn-outline-secondary account-switch-button" type="submit">Beralih</button>
                            </form>
                            @can('manage-products')
                            <details class="account-delete-details" @if($errors->has('current_password')) open @endif>
                                <summary>Hapus</summary>
                                <form action="{{ route('account.users.destroy', $account) }}" method="POST" class="account-delete-form" onsubmit="return confirm('Hapus akun ini? Akun tidak dapat dipulihkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <label class="form-label" for="delete-account-password-{{ $account->id }}">Password akun yang sedang digunakan</label>
                                    <input class="form-control form-control-sm @error('current_password') is-invalid @enderror" id="delete-account-password-{{ $account->id }}" type="password" name="current_password" autocomplete="current-password" required>
                                    @error('current_password')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                                    <button class="btn btn-sm btn-danger w-100" type="submit">Konfirmasi hapus</button>
                                </form>
                            </details>
                            @endcan
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @can('manage-products')
            <details class="account-add-details">
                <summary><span>Tambah akun lain</span><span class="account-add-plus" aria-hidden="true">＋</span></summary>
                <form action="{{ route('account.users.store') }}" method="POST" class="account-add-form">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="new-account-name">Nama akun</label>
                        <input class="form-control" id="new-account-name" type="text" name="new_name" value="{{ old('new_name') }}" autocomplete="off" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="new-account-email">Email</label>
                        <input class="form-control" id="new-account-email" type="email" name="new_email" value="{{ old('new_email') }}" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="new-account-role">Hak akses</label>
                        <select class="form-select" id="new-account-role" name="new_role" required>
                            <option value="viewer" @selected(old('new_role', 'viewer') === 'viewer')>Hanya melihat</option>
                            <option value="manager" @selected(old('new_role') === 'manager')>Kelola produk</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="new-account-password">Kata sandi</label>
                        <input class="form-control" id="new-account-password" type="password" name="new_password" minlength="10" autocomplete="new-password" required>
                        <div class="form-text">Minimal 10 karakter.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="new-account-password-confirmation">Ulangi kata sandi</label>
                        <input class="form-control" id="new-account-password-confirmation" type="password" name="new_password_confirmation" minlength="10" autocomplete="new-password" required>
                    </div>
                    <button class="btn btn-dark w-100" type="submit">Buat akun</button>
                </form>
            </details>
            @endcan
        </div>
    </section>
    </div>
</main>
</body>
</html>
