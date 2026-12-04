<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Lamonte.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body class="dashboard-page">
<div class="dashboard-layout">
    @include('layouts.dashboard-sidebar')
    <main class="dashboard-main">
        <div class="container py-4 dashboard-content product-detail-page">
            <div class="product-detail-heading mb-4">
                <div>
                    <p class="page-kicker mb-2">KATALOG PRODUK · DETAIL</p>
                    <h1 class="fw-bold mb-1">{{ $product->name }}</h1>
                    <p class="text-muted mb-0">Informasi lengkap dan histori perubahan produk.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">← Katalog</a>
                    @can('manage-products')<a href="{{ route('products.edit', $product) }}" class="btn btn-dark">Edit produk</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Hapus</button>
                    </form>
                    @endcan
                </div>
            </div>

            <div class="row g-4 align-items-start">
                <div class="col-xl-5">
                    <section class="card product-gallery-card">
                        <div class="card-body">
                            @if($product->images->isNotEmpty())
                                <div class="product-gallery">
                                    <div class="product-gallery-stage">
                                        <img id="product-main-image" src="{{ asset('storage/' . $product->images->first()->path) }}" alt="Foto {{ $product->name }}">
                                        <span class="gallery-count">{{ $product->images->count() }} foto</span>
                                    </div>
                                    @if($product->images->count() > 1)
                                        <div class="product-gallery-thumbnails" aria-label="Pilih foto produk">
                                            @foreach($product->images as $productImage)
                                                <button class="product-gallery-thumb {{ $loop->first ? 'is-active' : '' }}" type="button" data-image-src="{{ asset('storage/' . $productImage->path) }}" aria-label="Tampilkan foto {{ $loop->iteration }}">
                                                    <img src="{{ asset('storage/' . $productImage->path) }}" alt="">
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @elseif($product->image)
                                <div class="product-gallery-stage"><img id="product-main-image" src="{{ asset('storage/' . $product->image) }}" alt="Foto {{ $product->name }}"></div>
                            @else
                                <div class="product-gallery-empty"><span aria-hidden="true">✿</span><strong>Belum ada foto</strong>@can('manage-products')<a href="{{ route('products.edit', $product) }}">Tambahkan foto produk</a>@endcan</div>
                            @endif
                        </div>
                    </section>

                    <section class="card product-description-card mt-4">
                        <div class="card-body">
                            <p class="page-kicker mb-1">TENTANG PRODUK</p>
                            <h2 class="h5 fw-bold mb-2">Deskripsi</h2>
                            <p class="text-muted mb-0 product-description-text">{{ $product->description ?: 'Belum ada deskripsi untuk produk ini.' }}</p>
                        </div>
                    </section>
                </div>

                <div class="col-xl-7">
                    <section class="card product-overview-card">
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                                <div><p class="page-kicker mb-1">RINGKASAN PRODUK</p><h2 class="h3 fw-bold mb-0">{{ $product->name }}</h2></div>
                                <span class="badge product-status-badge {{ $product->status === 'Aktif' ? 'is-active' : 'is-inactive' }}">{{ $product->status }}</span>
                            </div>

                            <div class="product-identity-grid mb-4">
                                <div><span>SKU</span><strong>{{ $product->sku }}</strong></div>
                                <div><span>Kategori</span><strong>{{ $product->category }}</strong></div>
                                <div><span>Ukuran</span><strong>{{ $product->size }}</strong></div>
                                <div><span>Stok tersedia</span><strong class="product-stock-value {{ $product->stock <= 5 ? 'is-low' : '' }}">{{ number_format($product->stock) }} pcs</strong></div>
                            </div>

                            <div class="product-pricing-panel">
                                <div class="d-flex justify-content-between align-items-center mb-3"><div><p class="page-kicker mb-1">DAFTAR HARGA</p><h3 class="h5 fw-bold mb-0">Harga satuan & paket</h3></div><span class="product-price-unit">per produk</span></div>
                                <div class="product-price-grid">
                                    <article class="product-price-card is-featured"><span>1 pcs</span><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong><small>Harga satuan</small></article>
                                    <article class="product-price-card"><span>3 pcs</span><strong>{{ $product->price_3 !== null ? 'Rp ' . number_format($product->price_3, 0, ',', '.') : '—' }}</strong><small>Harga paket</small></article>
                                    <article class="product-price-card"><span>6 pcs</span><strong>{{ $product->price_6 !== null ? 'Rp ' . number_format($product->price_6, 0, ',', '.') : '—' }}</strong><small>Harga paket</small></article>
                                    <article class="product-price-card"><span>12 pcs</span><strong>{{ $product->price_12 !== null ? 'Rp ' . number_format($product->price_12, 0, ',', '.') : '—' }}</strong><small>Harga paket</small></article>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <section class="card product-history-card mt-4">
                <div class="card-body">
                    <div class="history-table-heading mb-3">
                        <div><p class="page-kicker mb-1">JEJAK PERUBAHAN</p><h2 class="h5 fw-bold mb-0">Histori Produk</h2></div>
                        <a href="{{ route('product-histories.index', ['search' => $product->sku]) }}" class="btn btn-sm btn-outline-secondary">Lihat semua histori</a>
                    </div>
                    <div class="table-responsive"><table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Waktu</th><th>Aktivitas</th><th>Dilakukan oleh</th><th>Data berubah</th></tr></thead>
                        <tbody>
                        @forelse($product->histories->take(8) as $history)
                            <tr>
                                <td class="text-nowrap">{{ $history->created_at->format('d/m/Y H:i') }}</td>
                                <td><span class="badge {{ $history->action === 'Dibuat' ? 'bg-success' : 'bg-primary' }}">{{ $history->action }}</span></td>
                                <td>{{ $history->editor?->name ?? 'Sistem' }}</td>
                                <td class="small">@foreach($history->changes ?? [] as $field => $change){{ ['sku' => 'SKU', 'name' => 'Nama', 'category' => 'Kategori', 'price' => 'Harga satuan', 'price_3' => 'Harga paket 3 pcs', 'price_6' => 'Harga paket 6 pcs', 'price_12' => 'Harga paket 12 pcs', 'size' => 'Ukuran', 'stock' => 'Stok', 'status' => 'Status', 'description' => 'Deskripsi', 'image' => 'Foto', 'images' => 'Galeri foto'][$field] ?? $field }}@if(!$loop->last), @endif @endforeach</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada histori produk.</td></tr>
                        @endforelse
                        </tbody>
                    </table></div>
                </div>
            </section>

            <section class="card product-history-card mt-4">
                <div class="card-body">
                    <div class="history-table-heading mb-3">
                        <div><p class="page-kicker mb-1">PERUBAHAN PERSEDIAAN</p><h2 class="h5 fw-bold mb-0">Riwayat Perubahan Stok</h2></div>
                        <a href="{{ route('stock-movements.index', ['search' => $product->sku]) }}" class="btn btn-sm btn-outline-secondary">Lihat semua perubahan</a>
                    </div>
                    <div class="table-responsive"><table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Waktu</th><th>Stok awal</th><th>Perubahan</th><th>Stok terkini</th><th>Alasan</th><th>Dilakukan oleh</th></tr></thead>
                        <tbody>
                        @forelse($product->stockMovements->take(8) as $movement)
                            <tr>
                                <td class="text-nowrap">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $movement->previous_stock }} pcs</td>
                                <td><span class="badge {{ $movement->change > 0 ? 'bg-success' : ($movement->change < 0 ? 'bg-danger' : 'bg-secondary') }}">{{ $movement->change > 0 ? '+' : '' }}{{ $movement->change }} pcs</span></td>
                                <td><strong>{{ $movement->new_stock }} pcs</strong></td>
                                <td>{{ $movement->note ?: '—' }}</td>
                                <td>{{ $movement->creator?->name ?: 'Sistem' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat perubahan stok.</td></tr>
                        @endforelse
                        </tbody>
                    </table></div>
                </div>
            </section>
        </div>
    </main>
</div>
<script>
    const mainProductImage = document.getElementById('product-main-image');
    document.querySelectorAll('.product-gallery-thumb').forEach((button) => {
        button.addEventListener('click', () => {
            mainProductImage.src = button.dataset.imageSrc;
            document.querySelectorAll('.product-gallery-thumb').forEach((item) => item.classList.remove('is-active'));
            button.classList.add('is-active');
        });
    });
</script>
</body>
</html>
