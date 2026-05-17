<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // TODAY SALES
        $todaySales = Sale::whereDate('sale_date', today())
            ->sum('total_amount');

        // MONTHLY SALES
        $monthlySales = Sale::whereYear('sale_date', now()->year)
            ->whereMonth('sale_date', now()->month)
            ->sum('total_amount');

        // PRODUCTS
        $totalProducts = Product::count();

        // LOW STOCK
        $lowStockCount = Product::where('stock_qty', '<=', 5)->count();
        $lowStockProducts = Product::where('stock_qty', '<=', 5)->get();

        // TOP SELLING PRODUCTS
        $topProducts = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->select(
                'products.name',
                DB::raw('SUM(sale_items.qty * sale_items.price) as total')
            )
            ->groupBy('products.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // CHART DATA (last 7 days)
        $chartRaw = Sale::selectRaw('DATE(sale_date) as date, SUM(total_amount) as total')
            ->where('sale_date', '>=', now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $chartLabels = $chartRaw->pluck('date');
        $chartData   = $chartRaw->pluck('total');
        
return view('dashboard', compact(
    'todaySales',
    'monthlySales',
    'totalProducts',
    'lowStockCount',
    'lowStockProducts',
    'topProducts',
    'chartLabels',
    'chartData'
));


    }
}
