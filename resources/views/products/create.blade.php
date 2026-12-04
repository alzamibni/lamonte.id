<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk - Lamonte</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand fw-bold"><img class="brand-logo" src="{{ asset('images/lamonte-logo-transparent.png') }}" alt="" aria-hidden="true"><span>LAMONTE.ID</span></span>
        <div class="d-flex align-items-center gap-2">
            <a class="btn-dashboard" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="btn-dashboard" href="{{ route('reports.stock') }}">Laporan Stok</a>
            <a class="btn-dashboard" href="{{ route('stock-movements.index') }}">Riwayat Stok</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn-logout" type="submit">Keluar</button>
            </form>
            <a class="btn-account-icon" href="{{ route('account.profile.edit') }}" aria-label="Profil akun" title="Profil akun">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.4-3.4 3.2-5.5 7-5.5s6.6 2.1 7 5.5"/></svg>
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">


    <div class="mb-4">
        <h2 class="fw-bold">
            Tambah Produk
        </h2>

        <p class="text-muted">
            Tambahkan data produk baru ke database Lamonte.
        </p>
    </div>

    @if($errors->any())

        <div class="alert alert-danger">

            <strong>Data belum benar.</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form
                action="{{ route('products.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                <div class="row g-3">

                    <!-- SKU -->
                    <div class="col-md-6">

                        <label class="form-label">
                            SKU
                        </label>

                        <input
                            type="text"
                            name="sku"
                            class="form-control"
                            value="{{ old('sku') }}"
                            placeholder="Contoh: LMT-001"
                            required
                        >

                    </div>

                    <!-- Nama -->
                    <div class="col-md-6">

                        <label class="form-label">
                            Nama Produk
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Nama produk"
                            required
                        >

                    </div>

                    <!-- Kategori -->
                    <div class="col-md-6">

                        <label class="form-label">
                            Kategori
                        </label>

                        <select
                            name="category"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Pilih kategori
                            </option>

                            @foreach(['Dress Anak', 'Setelan Anak', 'Atasan', 'Bawahan', 'Bayi', 'Remaja'] as $category)
                                <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                            @endforeach

                        </select>

                    </div>

                    <!-- Harga -->
                    <div class="col-md-6">

                        <label class="form-label">
                            Harga satuan
                        </label>

                        <input
                            type="text"
                            inputmode="numeric"
                            name="price"
                            id="product-price"
                            class="form-control price-input"
                            value="{{ old('price') }}"
                            placeholder="Contoh: 125,000"
                            required
                        >

                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="product-price-3">Harga paket 3 pcs</label>
                        <input class="form-control price-input" id="product-price-3" type="text" inputmode="numeric" name="price_3" value="{{ old('price_3') }}" placeholder="Contoh: 300,000">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="product-price-6">Harga paket 6 pcs</label>
                        <input class="form-control price-input" id="product-price-6" type="text" inputmode="numeric" name="price_6" value="{{ old('price_6') }}" placeholder="Contoh: 570,000">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="product-price-12">Harga paket 12 pcs</label>
                        <input class="form-control price-input" id="product-price-12" type="text" inputmode="numeric" name="price_12" value="{{ old('price_12') }}" placeholder="Contoh: 1,080,000">
                    </div>

                    <!-- Ukuran -->
                    <div class="col-md-6">

                        <label class="form-label">
                            Ukuran
                        </label>

                        <input
                            type="text"
                            name="size"
                            class="form-control"
                            value="{{ old('size') }}"
                            placeholder="Contoh: S, M, L, XL"
                            required
                        >

                    </div>

                    <!-- Stok -->
                    <div class="col-md-6">

                        <label class="form-label">
                            Stok
                        </label>

                        <input
                            type="number"
                            name="stock"
                            class="form-control"
                            value="{{ old('stock', 0) }}"
                            min="0"
                            required
                        >

                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="stock_note">Catatan stok awal <span class="text-muted fw-normal">(opsional)</span></label>
                        <input class="form-control" id="stock_note" type="text" name="stock_note" value="{{ old('stock_note') }}" maxlength="255" placeholder="Contoh: Stok awal koleksi baru">
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-select"
                            required
                        >

                            <option value="Aktif">
                                Aktif
                            </option>

                            <option value="Nonaktif">
                                Nonaktif
                            </option>

                        </select>

                    </div>

                    <div class="col-12">
                        <div class="image-upload-panel">
                            <div class="image-upload-controls">
                                <label class="form-label" for="product-image-input">Foto Produk <span class="text-muted fw-normal">(bisa pilih beberapa)</span></label>
                                <p class="text-muted small mb-3">Tambahkan beberapa sudut atau variasi foto produk.</p>
                                <input id="product-image-input" type="file" name="images[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
                                <small class="form-text">JPG, PNG, atau WEBP · Maksimal 2 MB per foto · Maksimal 10 foto.</small>
                            </div>
                            <div id="product-image-previews" class="multi-image-previews"><span class="image-preview-placeholder">Pratinjau foto akan muncul di sini.</span></div>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="col-12">

                        <label class="form-label">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Masukkan deskripsi produk..."
                        >{{ old('description') }}</textarea>

                    </div>

                </div>

                <div class="mt-4 d-flex gap-2 product-form-actions">

                    <a
                        href="{{ route('products.index') }}"
                        class="btn btn-secondary"
                    >
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="btn btn-dark"
                    >
                        Simpan Produk
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
    const priceInputs = document.querySelectorAll('.price-input');
    const productForm = priceInputs[0].closest('form');
    priceInputs.forEach((priceInput) => {
        const formatPrice = () => {
            const digits = priceInput.value.replace(/\D/g, '').slice(0, 13);
            priceInput.value = digits.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        };
        formatPrice();
        priceInput.addEventListener('input', formatPrice);
    });
    productForm.addEventListener('submit', () => {
        priceInputs.forEach((priceInput) => {
            priceInput.value = priceInput.value.replace(/,/g, '');
        });
    });

    const imageInput = document.getElementById('product-image-input');
    imageInput.addEventListener('change', () => {
        const previews = document.getElementById('product-image-previews');
        previews.replaceChildren();
        [...imageInput.files].forEach((file) => {
            const image = document.createElement('img');
            image.className = 'multi-image-thumbnail';
            image.src = URL.createObjectURL(file);
            image.alt = file.name;
            previews.append(image);
        });
        if (!imageInput.files.length) previews.innerHTML = '<span class="image-preview-placeholder">Pratinjau foto akan muncul di sini.</span>';
    });
</script>
</body>
</html>
