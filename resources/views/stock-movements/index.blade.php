<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Perubahan Stok - Lamonte.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body class="dashboard-page">
<div class="dashboard-layout">
    @include('layouts.dashboard-sidebar')
    <main class="dashboard-main">
    <div class="container py-4 dashboard-content">
    <div class="page-banner history-banner mb-4">
        <div>
            <p class="page-kicker mb-2">AKTIVITAS PERSEDIAAN</p>
            <h1 class="fw-bold mb-2">Riwayat Perubahan Stok</h1>
            <p class="text-muted mb-0">Lacak penambahan dan pengurangan stok produk beserta alasannya.</p>
        </div>
        <div class="history-total"><strong>{{ number_format($movements->total()) }}</strong><span>perubahan tercatat</span></div>
    </div>

    @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif

    <section class="card history-filter-card mb-4"><div class="card-body">
        <div class="filter-heading"><span class="filter-sparkle" aria-hidden="true">⌕</span><div><h2 class="h5 mb-1">Cari aktivitas</h2><p class="text-muted small mb-0">Saring berdasarkan nama produk atau rentang tanggal.</p></div></div>
        <form action="{{ route('stock-movements.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-5"><label class="form-label" for="search">Produk atau SKU</label><input class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Cari nama produk atau SKU"></div>
            <div class="col-md-2"><label class="form-label" for="from">Dari tanggal</label><input class="form-control" id="from" type="date" name="from" value="{{ request('from') }}"></div>
            <div class="col-md-2"><label class="form-label" for="to">Sampai tanggal</label><input class="form-control" id="to" type="date" name="to" value="{{ request('to') }}"></div>
            <div class="col-md-3 d-flex gap-2"><button class="btn btn-dark flex-grow-1" type="submit">Terapkan filter</button><a class="btn btn-outline-secondary" href="{{ route('stock-movements.index') }}">Reset</a></div>
        </form>
    </div></section>

    <section class="card history-table-card"><div class="card-body">
        <div class="history-table-heading"><div><p class="page-kicker mb-1">LOG AKTIVITAS</p><h2 class="h5 mb-0">Perubahan terbaru</h2></div><span class="product-count-pill">{{ $movements->count() }} di halaman ini</span></div>
        <div class="table-responsive"><table class="table table-hover align-middle stock-history-table">
            <thead><tr><th>Waktu</th><th>Produk</th><th>SKU</th><th>Aktivitas</th><th>Stok awal</th><th>Perubahan</th><th>Stok terkini</th><th>Alasan</th><th>Dilakukan oleh</th></tr></thead>
            <tbody>
            @forelse($movements as $movement)
                <tr>
                    <td class="text-nowrap">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $movement->product_name }}</td>
                    <td>{{ $movement->sku }}</td>
                    <td><span class="badge {{ $movement->change > 0 ? 'bg-success' : ($movement->change < 0 ? 'bg-danger' : 'bg-secondary') }}">{{ $movement->change > 0 ? 'Stok bertambah' : ($movement->change < 0 ? 'Stok berkurang' : 'Tidak berubah') }}</span></td>
                    <td>{{ $movement->previous_stock }}</td>
                    <td><span class="badge {{ $movement->change > 0 ? 'bg-success' : ($movement->change < 0 ? 'bg-danger' : 'bg-secondary') }}">{{ $movement->change > 0 ? '+' : '' }}{{ $movement->change }}</span></td>
                    <td><strong>{{ $movement->new_stock }}</strong></td>
                    <td>{{ $movement->note ?: '—' }}</td>
                    <td>{{ $movement->creator?->name ?: 'Sistem' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="py-5 text-center text-muted">Belum ada riwayat perubahan stok.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="mt-3">{{ $movements->links() }}</div>
    </div></section>
</div>
    </main>
</div>
</body>
</html>
