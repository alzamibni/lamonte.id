<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - Lamonte.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body class="dashboard-page">
<div class="dashboard-layout">
    @include('layouts.dashboard-sidebar')
    <main class="dashboard-main">
        <div class="container py-4 dashboard-content">
            <div class="catalog-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <p class="page-kicker mb-2">DATA PRODUK LAMONTE</p>
                    <h1 class="fw-bold mb-1">Katalog Produk</h1>
                    <p class="text-muted mb-0">Cari, cek harga, dan kelola semua produk dalam satu tempat.</p>
                </div>
                @can('manage-products')<a href="{{ route('products.create') }}" class="btn btn-dark btn-add-product">Tambah Produk <span aria-hidden="true">＋</span></a>@endcan
            </div>

            @cannot('manage-products')
                <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center gap-2" role="status">
                    <span>Akun ini hanya bisa melihat katalog. Untuk menambah atau mengedit produk, beralih ke akun pengelola.</span>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('account.profile.edit') }}">Beralih akun</a>
                </div>
            @endcannot

            @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif

            <section class="card catalog-filter-card mb-4">
                <div class="card-body">
                    <div class="filter-heading"><span class="filter-sparkle" aria-hidden="true">⌕</span><div><h2 class="h5 mb-1">Cari dan saring produk</h2><p class="text-muted small mb-0">Temukan berdasarkan nama, SKU, kategori, atau status.</p></div></div>
                    <form action="{{ route('products.index') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-3"><label class="form-label" for="product-search">Nama atau SKU</label><input class="form-control" id="product-search" name="search" value="{{ request('search') }}" placeholder="Contoh: LMT-001"></div>
                        <div class="col-md-2"><label class="form-label" for="category">Kategori</label><select class="form-select" id="category" name="category"><option value="">Semua kategori</option>@foreach(['Dress Anak','Setelan Anak','Atasan','Bawahan','Bayi','Remaja'] as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select></div>
                        <div class="col-md-2"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">Semua</option><option value="Aktif" @selected(request('status') === 'Aktif')>Aktif</option><option value="Nonaktif" @selected(request('status') === 'Nonaktif')>Nonaktif</option></select></div>
                        <div class="col-md-3"><label class="form-label" for="sort">Urutkan</label><select class="form-select" id="sort" name="sort"><option value="newest" @selected(request('sort', 'newest') === 'newest')>Terbaru</option><option value="price_desc" @selected(request('sort') === 'price_desc')>Harga tertinggi</option><option value="price_asc" @selected(request('sort') === 'price_asc')>Harga terendah</option><option value="stock_desc" @selected(request('sort') === 'stock_desc')>Stok terbanyak</option><option value="stock_asc" @selected(request('sort') === 'stock_asc')>Stok tersedikit</option></select></div>
                        <div class="col-md-2 d-flex gap-2"><button class="btn btn-dark flex-grow-1" type="submit">Terapkan</button><a class="btn btn-outline-secondary" href="{{ route('products.index') }}">Reset</a></div>
                    </form>
                </div>
            </section>

            <section class="card catalog-table-card">
                <div class="card-body">
                    <div class="history-table-heading mb-3"><div><p class="page-kicker mb-1">KATALOG</p><h2 class="h5 mb-0">Daftar Produk</h2></div><span class="product-count-pill">{{ number_format($products->total()) }} produk</span></div>
                    <div class="table-responsive"><table class="table table-hover align-middle">
                        <thead><tr><th>Foto</th><th>SKU</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>Ukuran</th><th>Stok</th><th>Status</th><th>Dibuat oleh</th><th>@can('manage-products')Aksi @else Detail @endcan</th></tr></thead>
                        <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>@if($product->image)<img class="product-thumbnail" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">@else<span class="text-muted">—</span>@endif</td>
                                <td class="text-nowrap">{{ $product->sku }}</td>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>{{ $product->category }}</td>
                                <td class="small text-nowrap"><strong>Satuan: Rp {{ number_format($product->price, 0, ',', '.') }}</strong><br><span class="text-muted">3 pcs: {{ $product->price_3 !== null ? 'Rp ' . number_format($product->price_3, 0, ',', '.') : '—' }}</span><br><span class="text-muted">6 pcs: {{ $product->price_6 !== null ? 'Rp ' . number_format($product->price_6, 0, ',', '.') : '—' }}</span><br><span class="text-muted">12 pcs: {{ $product->price_12 !== null ? 'Rp ' . number_format($product->price_12, 0, ',', '.') : '—' }}</span></td>
                                <td>{{ $product->size }}</td>
                                <td>{{ number_format($product->stock) }}</td>
                                <td><span class="badge {{ $product->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">{{ $product->status }}</span></td>
                                <td class="small">{{ $product->createdHistory?->editor?->name ?? 'Sistem' }}@if($product->createdHistory)<br><span class="text-muted">{{ $product->createdHistory->created_at->format('d/m/Y H:i') }}</span>@endif</td>
                                <td><div class="d-flex gap-1 flex-wrap"><a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary">Detail</a>@can('manage-products')<a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Edit</a><form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form>@endcan</div></td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center py-5 text-muted">Produk tidak ditemukan. Coba ubah kata pencarian atau tambahkan produk baru.</td></tr>
                        @endforelse
                        </tbody>
                    </table></div>
                    <div class="mt-3">{{ $products->links() }}</div>
                </div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
