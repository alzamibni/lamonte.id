<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductHistory;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $summary = Product::query()->selectRaw(
            'COUNT(*) AS total_products,
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS active_products,
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS inactive_products,
            COALESCE(SUM(stock), 0) AS total_stock',
            ['Aktif', 'Nonaktif']
        )->first();

        $lowStockProducts = Product::query()->where('status', 'Aktif')->where('stock', '<=', 5)
            ->orderBy('stock')->orderBy('name')->limit(6)->get();
        $recentProductHistories = ProductHistory::query()->with('editor')->latest()->limit(8)->get();

        return view('dashboard', compact('summary', 'lowStockProducts', 'recentProductHistories'));
    }
}
