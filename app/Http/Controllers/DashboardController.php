<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the main inventory dashboard with analytics and alerts.
     */
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalStockUnits = Product::sum('stock');
        $totalInventoryValue = Product::selectRaw('SUM(price * stock) as total_val')->value('total_val') ?? 0;

        // Low stock products alert (Business rule dari P4)
        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock', 'asc')
            ->take(6)
            ->get();

        // Out of stock count
        $outOfStockCount = Product::where('stock', '<=', 0)->count();

        // Recent stock transactions
        $recentMovements = StockMovement::with(['product', 'supplier'])
            ->latest()
            ->take(8)
            ->get();

        // Categories breakdown
        $categoriesStats = Category::withCount('products')->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalStockUnits',
            'totalInventoryValue',
            'lowStockProducts',
            'outOfStockCount',
            'recentMovements',
            'categoriesStats'
        ));
    }
}
