<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Produk - Lamonte.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body class="dashboard-page">
<div class="dashboard-layout">
    @include('layouts.dashboard-sidebar')
    <main class="dashboard-main">
        <div class="container py-4 dashboard-content">
            <div class="page-banner history-banner mb-4"><div><p class="page-kicker mb-2">AUDIT PRODUK</p><h1 class="fw-bold mb-2">Histori Produk</h1><p class="text-muted mb-0">Lihat siapa yang menambah, mengedit, atau menghapus produk beserta perubahannya.</p></div><div class="history-total"><strong>{{ number_format($histories->total()) }}</strong><span>aktivitas</span></div></div>
            @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
            <section class="card history-filter-card mb-4"><div class="card-body"><form action="{{ route('product-histories.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5"><label class="form-label" for="search">Nama produk atau SKU</label><input class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Cari histori"></div>
                <div class="col-md-2"><label class="form-label" for="from">Dari tanggal</label><input class="form-control" id="from" type="date" name="from" value="{{ request('from') }}"></div>
                <div class="col-md-2"><label class="form-label" for="to">Sampai tanggal</label><input class="form-control" id="to" type="date" name="to" value="{{ request('to') }}"></div>
                <div class="col-md-3 d-flex gap-2"><button class="btn btn-dark flex-grow-1" type="submit">Filter</button><a class="btn btn-outline-secondary" href="{{ route('product-histories.index') }}">Reset</a></div>
            </form></div></section>
            <section class="card history-table-card"><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Waktu</th><th>Produk</th><th>Aksi</th><th>Perubahan</th><th>Dilakukan oleh</th></tr></thead><tbody>
                @forelse($histories as $history)
                    <tr>
                        <td class="text-nowrap">{{ $history->created_at->format('d/m/Y H:i') }}</td>
                        <td><strong>{{ $history->product_name }}</strong><br><span class="small text-muted">{{ $history->sku }}</span></td>
                        <td><span class="badge {{ $history->action === 'Dihapus' ? 'bg-danger' : ($history->action === 'Dibuat' ? 'bg-success' : 'bg-primary') }}">{{ $history->action }}</span></td>
                        <td><details><summary class="history-change-summary">{{ count($history->changes ?? []) }} data</summary><div class="small mt-2">@foreach($history->changes ?? [] as $field => $change)<div><strong>{{ ['sku' => 'SKU', 'name' => 'Nama', 'category' => 'Kategori', 'price' => 'Harga satuan', 'price_3' => 'Harga paket 3 pcs', 'price_6' => 'Harga paket 6 pcs', 'price_12' => 'Harga paket 12 pcs', 'size' => 'Ukuran', 'stock' => 'Stok', 'status' => 'Status', 'description' => 'Deskripsi', 'image' => 'Foto utama', 'images' => 'Galeri foto'][$field] ?? $field }}:</strong> {{ $history->formatChangeValue($change['sebelum'] ?? null) }} → {{ $history->formatChangeValue($change['sesudah'] ?? null) }}</div>@endforeach</div></details></td>
                        <td>{{ $history->editor?->name ?? 'Sistem' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-5 text-center text-muted">Belum ada histori produk untuk filter ini.</td></tr>
                @endforelse
            </tbody></table></div><div class="mt-3">{{ $histories->links() }}</div></div></section>
        </div>
    </main>
</div>
</body>
</html>
