<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok - Lamonte.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body class="dashboard-page">
<div class="dashboard-layout">
    @include('layouts.dashboard-sidebar')
    <main class="dashboard-main">
    <div class="container py-4 dashboard-content">
    <div class="page-banner report-banner mb-4">
        <div>
            <p class="page-kicker mb-2">RINGKASAN PERSEDIAAN</p>
            <h1 class="fw-bold mb-2">Laporan Stok</h1>
            <p class="text-muted mb-0">Kenali produk yang perlu diisi ulang dan pantau jumlah stok per kategori.</p>
        </div>
        <a class="btn btn-dark" href="{{ route('products.index') }}">Lihat katalog <span aria-hidden="true">→</span></a>
    </div>

    <div class="row g-3 mb-4 report-metrics">
        <div class="col-6 col-xl-3"><section class="card stat-card metric-card metric-orange h-100"><div class="card-body"><div class="metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3"/></svg></div><p class="text-muted mb-2">Jenis Produk</p><p class="display-6 fw-bold mb-0">{{ number_format($totalProducts) }}</p></div></section></div>
        <div class="col-6 col-xl-3"><section class="card stat-card metric-card metric-green h-100"><div class="card-body"><div class="metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5z"/><path d="M7 9.5 12 12l5-2.5M12 12v6"/></svg></div><p class="text-muted mb-2">Total Unit</p><p class="display-6 fw-bold mb-0">{{ number_format($totalStock) }}</p></div></section></div>
        <div class="col-6 col-xl-3"><section class="card stat-card metric-card metric-yellow h-100"><div class="card-body"><div class="metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3 22 20H2z"/><path d="M12 9v4m0 3h.01"/></svg></div><p class="text-muted mb-2">Stok Menipis</p><p class="display-6 fw-bold mb-0">{{ number_format($lowStock) }}</p></div></section></div>
        <div class="col-6 col-xl-3"><section class="card stat-card metric-card metric-lilac h-100"><div class="card-body"><div class="metric-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="m9 9 6 6m0-6-6 6"/></svg></div><p class="text-muted mb-2">Stok Habis</p><p class="display-6 fw-bold mb-0">{{ number_format($outOfStock) }}</p></div></section></div>
    </div>

    <section class="card stock-out-card mb-4" aria-labelledby="stock-out-title">
        <div class="card-body">
            <div class="report-card-heading">
                <div><p class="page-kicker mb-1">TINDAKAN SEGERA</p><h2 class="h5 mb-0" id="stock-out-title">Produk stok habis</h2><p class="text-muted small mb-0 mt-1">Produk dengan persediaan 0 unit perlu diisi ulang.</p></div>
                <span class="stock-out-count">{{ number_format($outOfStock) }} produk</span>
            </div>
            @if($outOfStockProducts->isEmpty())
                <div class="stock-out-empty"><span aria-hidden="true">✓</span><div><strong>Semua produk masih tersedia</strong><p class="mb-0">Tidak ada produk dengan stok kosong saat ini.</p></div></div>
            @else
                <div class="stock-out-grid">
                    @foreach($outOfStockProducts as $product)
                        <article class="stock-out-item">
                            @if($product->image)<img src="{{ asset('storage/' . $product->image) }}" alt="" class="report-product-thumb">@else<span class="report-product-thumb report-product-fallback" aria-hidden="true">✿</span>@endif
                            <div class="stock-out-product"><strong>{{ $product->name }}</strong><span>{{ $product->sku }} · {{ $product->category }}</span></div>
                            <span class="stock-out-badge">Habis</span>
                            <a class="btn btn-sm btn-outline-secondary report-update-link" href="{{ auth()->user()->can('manage-products') ? route('products.edit', $product) : route('products.show', $product) }}">{{ auth()->user()->can('manage-products') ? 'Isi stok' : 'Lihat produk' }}</a>
                        </article>
                    @endforeach
                </div>
                @if($outOfStock > $outOfStockProducts->count())<p class="small text-muted mt-3 mb-0">Menampilkan {{ $outOfStockProducts->count() }} dari {{ $outOfStock }} produk. Lihat sisanya di katalog.</p>@endif
            @endif
        </div>
    </section>

    <div class="row g-4 report-panels">
        <div class="col-lg-7">
            <section class="card report-card h-100">
                <div class="card-body">
                    <div class="report-card-heading"><div><p class="page-kicker mb-1">PERLU DIPANTAU</p><h2 class="h5 mb-1">Stok Menipis</h2><p class="text-muted small mb-0">Produk dengan 1–5 unit tersisa.</p></div><span class="stock-low-count">{{ number_format($lowStock) }} produk</span></div>
                    @if($lowStockProducts->isEmpty())
                        <div class="stock-low-empty"><span aria-hidden="true">✓</span><div><strong>Stok dalam kondisi aman</strong><p class="mb-0">Belum ada produk dengan stok 1–5 unit.</p></div></div>
                    @else
                        <div class="stock-low-list">
                            @foreach($lowStockProducts as $product)
                                <article class="stock-low-item">
                                    @if($product->image)<img src="{{ asset('storage/' . $product->image) }}" alt="" class="report-product-thumb">@else<span class="report-product-thumb report-product-fallback" aria-hidden="true">✿</span>@endif
                                    <div class="stock-low-product"><strong>{{ $product->name }}</strong><span>{{ $product->sku }} · {{ $product->category }}</span></div>
                                    <span class="stock-low-quantity {{ $product->stock <= 2 ? 'is-critical' : '' }}"><strong>{{ $product->stock }}</strong><small>unit</small></span>
                                    <a class="btn btn-sm btn-outline-secondary report-update-link" href="{{ auth()->user()->can('manage-products') ? route('products.edit', $product) : route('products.show', $product) }}">{{ auth()->user()->can('manage-products') ? 'Atur stok' : 'Lihat produk' }}</a>
                                </article>
                            @endforeach
                        </div>
                        @if($lowStock > $lowStockProducts->count())<p class="small text-muted mt-3 mb-0">Menampilkan {{ $lowStockProducts->count() }} dari {{ $lowStock }} produk.</p>@endif
                    @endif
                </div>
            </section>
        </div>
        <div class="col-lg-5">
            <section class="card report-card h-100">
                <div class="card-body">
                    <div class="report-card-heading"><div><p class="page-kicker mb-1">KOMPOSISI</p><h2 class="h5 mb-0">Stok per kategori</h2></div><span class="report-heading-icon" aria-hidden="true">✿</span></div>
                    @if($categorySummary->isEmpty())
                        <p class="text-muted mb-0">Belum ada data produk.</p>
                    @else
                        <div class="table-responsive"><table class="table align-middle mb-0">
                            <thead><tr><th>Kategori</th><th>Produk</th><th>Unit</th></tr></thead>
                            <tbody>
                            @foreach($categorySummary as $category)
                                <tr><td>{{ $category->category }}</td><td>{{ $category->product_count }}</td><td>{{ number_format($category->stock_total) }}</td></tr>
                            @endforeach
                            </tbody>
                        </table></div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</div>
    </main>
</div>
</body>
</html>
