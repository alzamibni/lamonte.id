<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Lamonte.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body class="dashboard-page">
<div class="dashboard-layout">
    @include('layouts.dashboard-sidebar')
    <main class="dashboard-main">
        <div class="container py-4 dashboard-content">
            <div class="catalog-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div><p class="page-kicker mb-2">RUANG KERJA LAMONTE</p><h1 class="fw-bold mb-1">Hai, {{ auth()->user()->name }}! <span aria-hidden="true">🌼</span></h1><p class="text-muted mb-0">Ringkasan kondisi produk dan aktivitas terbaru.</p></div>
                <a href="{{ route('products.index') }}" class="btn btn-dark btn-add-product">Buka Katalog <span aria-hidden="true">→</span></a>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3"><section class="card stat-card metric-card metric-orange h-100"><div class="card-body"><p class="text-muted mb-2">Total Produk</p><p class="display-6 fw-bold mb-0">{{ number_format($summary->total_products) }}</p></div></section></div>
                <div class="col-sm-6 col-xl-3"><section class="card stat-card metric-card metric-green h-100"><div class="card-body"><p class="text-muted mb-2">Produk Aktif</p><p class="display-6 fw-bold mb-0">{{ number_format($summary->active_products) }}</p></div></section></div>
                <div class="col-sm-6 col-xl-3"><section class="card stat-card metric-card metric-lilac h-100"><div class="card-body"><p class="text-muted mb-2">Produk Nonaktif</p><p class="display-6 fw-bold mb-0">{{ number_format($summary->inactive_products) }}</p></div></section></div>
                <div class="col-sm-6 col-xl-3"><section class="card stat-card metric-card metric-yellow h-100"><div class="card-body"><p class="text-muted mb-2">Total Stok</p><p class="display-6 fw-bold mb-0">{{ number_format($summary->total_stock) }}</p></div></section></div>
            </div>

            <div class="row g-4">
                <div class="col-12">
                    <section class="card h-100"><div class="card-body">
                        <div class="history-table-heading mb-3"><div><p class="page-kicker mb-1">PERLU DICEK</p><h2 class="h5 mb-0">Stok menipis</h2></div><a class="btn btn-sm btn-outline-secondary" href="{{ route('reports.stock') }}">Laporan stok</a></div>
                        <div class="low-stock-grid">
                            @forelse($lowStockProducts as $product)
                                <article class="low-stock-item">
                                    @if($product->image)<img class="low-stock-image" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">@else<span class="low-stock-image low-stock-placeholder" aria-hidden="true">✿</span>@endif
                                    <div class="low-stock-product-info"><span class="low-stock-sku">{{ $product->sku }}</span><strong>{{ $product->name }}</strong><span class="stock-remaining {{ $product->stock === 0 ? 'is-empty' : '' }}">{{ $product->stock === 0 ? 'Stok habis' : $product->stock . ' tersisa' }}</span></div>
                                    <a class="low-stock-edit" href="{{ auth()->user()->can('manage-products') ? route('products.edit', $product) : route('products.show', $product) }}" aria-label="{{ auth()->user()->can('manage-products') ? 'Atur stok ' : 'Lihat ' }}{{ $product->name }}">↗</a>
                                </article>
                            @empty
                                <p class="text-muted mb-0">Belum ada produk dengan stok 5 atau kurang.</p>
                            @endforelse
                        </div>
                    </div></section>
                </div>
                <div class="col-12">
                    <section class="card h-100"><div class="card-body">
                        <div class="history-table-heading mb-3"><div><p class="page-kicker mb-1">AKTIVITAS TERBARU</p><h2 class="h5 mb-0">Histori Produk</h2></div><a class="btn btn-sm btn-outline-secondary" href="{{ route('product-histories.index') }}">Semua histori</a></div>
                        <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Waktu</th><th>Produk</th><th>Aktivitas</th><th>Dilakukan oleh</th></tr></thead><tbody>
                            @forelse($recentProductHistories as $history)
                                <tr><td class="text-nowrap small">{{ $history->created_at->format('d/m/Y H:i') }}</td><td><strong>{{ $history->product_name }}</strong><br><span class="small text-muted">{{ $history->sku }}</span></td><td>{{ $history->action }}</td><td>{{ $history->editor?->name ?? 'Sistem' }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="py-4 text-center text-muted">Belum ada perubahan produk.</td></tr>
                            @endforelse
                        </tbody></table></div>
                    </div></section>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
