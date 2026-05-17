<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use App\Services\StockService;
use Illuminate\Http\Request;

class StockLogController extends Controller
{
    public function index()
    {
        $logs = \App\Models\StockLog::with('product')
            ->latest()
            ->paginate(20);

        return view('stock.logs', compact('logs'));
    }

    public function adjustForm()
    {
        $products = Product::orderBy('name')->get();
        return view('stock.adjust', compact('products'));
    }

    public function adjustStore(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:IN,OUT',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->type === 'IN') {
            StockService::stockIn($product, $request->qty, 'ADJUST_IN');
        }

        if ($request->type === 'OUT') {
            StockService::stockOut($product, $request->qty);
        }

        return redirect()
            ->route('stock.logs')
            ->with('success', 'Stock adjusted successfully');
    }
      public function stockIn()
    {
        $logs = StockLog::with('product')
            ->where('type', 'IN')
            ->latest()
            ->get();

        return view('stock_logs.in', compact('logs'));
    }

    /* =========================
     * STOCK OUT (SALE / DAMAGE)
     * ========================= */
    public function stockOut()
    {
        $logs = StockLog::with('product')
            ->where('type', 'OUT')
            ->latest()
            ->get();

        return view('stock_logs.out', compact('logs'));
    }
}
