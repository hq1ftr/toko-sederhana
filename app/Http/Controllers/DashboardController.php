<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockMovement;
use App\Models\Sale;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard inventaris.
     */
    public function index()
    {
        // Ringkasan data utama
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalSuppliers = Supplier::count();

        // Menghitung seluruh unit stok produk
        $totalStock = Product::sum('stock');

        $totalStockIn = StockMovement::where('type', 'in')
            ->sum('quantity');

        $totalStockOut = StockMovement::where('type', 'out')
            ->sum('quantity');
        
        // Ringkasan pendapatan penjualan hari ini
        $todaySales = Sale::whereDate('sold_at', today());

        $todayRevenue = (clone $todaySales)->sum('total');
        $todayTransactionCount = (clone $todaySales)->count();

        // Rata-rata nilai transaksi hari ini
        $averageTransaction = $todayTransactionCount > 0
            ? $todayRevenue / $todayTransactionCount
            : 0;

        // Ringkasan pendapatan bulan ini
        $monthlyRevenue = Sale::whereMonth('sold_at', now()->month)
            ->whereYear('sold_at', now()->year)
            ->sum('total');

        // Menghitung produk dengan stok menipis
        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->get();

        // Mengambil 5 transaksi stok terbaru
        $recentMovements = StockMovement::with([
            'product',
            'user',
            'supplier',
        ])
            ->latest('occurred_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalSuppliers',
            'totalStock',
            'totalStockIn',
            'totalStockOut',
            'todayRevenue',
            'todayTransactionCount',
            'averageTransaction',
            'monthlyRevenue',
            'lowStockProducts',
            'recentMovements'
        ));
    }
}
