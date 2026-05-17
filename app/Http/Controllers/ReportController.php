<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use Illuminate\Http\Request;


class ReportController extends Controller
{
    // =======================
    // PROFIT (DATE RANGE)
    // =======================
    public function profit(Request $request)
    {
        // ✅ DEFAULT DATE RANGE
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to   = $request->to   ?? now()->toDateString();

        $sales = Sale::with('items.product')
            ->whereBetween('sale_date', [$from, $to])
            ->get();

        $summary = [
            'sales'  => 0,
            'cost'   => 0,
            'profit' => 0,
        ];

        foreach ($sales as $sale) {
            foreach ($sale->items as $item) {
                $saleTotal = $item->qty * $item->price;
                $costTotal = $item->qty * $item->product->cost_price;

                $summary['sales']  += $saleTotal;
                $summary['cost']   += $costTotal;
                $summary['profit'] += ($saleTotal - $costTotal);
            }
        }

        return view('reports.profit', compact(
            'sales',
            'summary',
            'from',
            'to'
        ));
    }

    // =======================
    // DAILY REPORT
    // =======================
    public function daily(Request $request)
    {
        $date = $request->date ?? now()->toDateString();

        $sales = Sale::with('items.product')
            ->whereDate('sale_date', $date)
            ->get();

        $summary = [
            'sales'  => 0,
            'cost'   => 0,
            'profit' => 0,
        ];

        foreach ($sales as $sale) {
            foreach ($sale->items as $item) {
                $saleTotal = $item->qty * $item->price;
                $costTotal = $item->qty * $item->product->cost_price;

                $summary['sales']  += $saleTotal;
                $summary['cost']   += $costTotal;
                $summary['profit'] += ($saleTotal - $costTotal);
            }
        }

        return view('reports.daily', compact(
            'sales',
            'summary',
            'date'
        ));
    }

    // =======================
    // MONTHLY REPORT
    // =======================
    public function monthly(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');

        $sales = Sale::with('items.product')
            ->whereYear('sale_date', substr($month, 0, 4))
            ->whereMonth('sale_date', substr($month, 5, 2))
            ->get();

        $summary = [
            'sales'  => 0,
            'cost'   => 0,
            'profit' => 0,
        ];

        foreach ($sales as $sale) {
            foreach ($sale->items as $item) {
                $saleTotal = $item->qty * $item->price;
                $costTotal = $item->qty * $item->product->cost_price;

                $summary['sales']  += $saleTotal;
                $summary['cost']   += $costTotal;
                $summary['profit'] += ($saleTotal - $costTotal);
            }
        }

        return view('reports.monthly', compact(
            'sales',
            'summary',
            'month'
        ));
    }
   public function storeProfit(Request $request)
{
    $from = $request->from ?? now()->startOfMonth()->toDateString();
    $to   = $request->to   ?? now()->toDateString();

    // ================= SALES =================
    $sales = Sale::with('items.product')
        ->whereBetween('sale_date', [$from, $to])
        ->get();

    $totalSales = 0;
    $salesCost  = 0;

    foreach ($sales as $sale) {
        foreach ($sale->items as $item) {
            $totalSales += $item->qty * $item->price;
            $salesCost  += $item->qty * $item->product->cost_price;
        }
    }

    $salesProfit = $totalSales - $salesCost;

    // ================= PURCHASES =================
    // (Accounting-safe placeholder, UI expects it)
    $purchaseTotal = 0;

    // ================= STORE PROFIT =================
    $storeProfit = $salesProfit;

    return view('reports.store', compact(
        'from',
        'to',
        'totalSales',
        'salesProfit',
        'purchaseTotal',
        'storeProfit'
    ));
}
    public function stock()
{
    $products = Product::with('category')
        ->orderBy('name')
        ->get();

    $summary = [
        'total_products' => $products->count(),
        'total_stock'    => $products->sum('stock_qty'),
        'out_of_stock'   => $products->where('stock_qty', '<=', 0)->count(),
        'low_stock'      => $products->where('stock_qty', '>', 0)
                                      ->where('stock_qty', '<=', 5)
                                      ->count(),
    ];

    return view('reports.stock', compact('products','summary'));
}
}