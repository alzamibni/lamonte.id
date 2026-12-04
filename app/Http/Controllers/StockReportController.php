<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class StockReportController extends Controller
{
    private const LOW_STOCK_THRESHOLD = 5;

    public function index(): View
    {
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $outOfStock = Product::where('stock', 0)->count();
        $lowStock = Product::whereBetween('stock', [1, self::LOW_STOCK_THRESHOLD])->count();
        $outOfStockProducts = Product::where('stock', 0)
            ->orderBy('name')
            ->limit(20)
            ->get();
        $lowStockProducts = Product::whereBetween('stock', [1, self::LOW_STOCK_THRESHOLD])
            ->orderBy('stock')
            ->orderBy('name')
            ->limit(20)
            ->get();
        $categorySummary = Product::query()
            ->selectRaw('category, COUNT(*) as product_count, SUM(stock) as stock_total')
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        return view('reports.stock', compact(
            'totalProducts',
            'totalStock',
            'outOfStock',
            'lowStock',
            'lowStockProducts',
            'outOfStockProducts',
            'categorySummary'
        ));
    }
}
