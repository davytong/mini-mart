<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\PurchaseItem;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
public function index()
{
    $purchases = PurchaseOrder::with('supplier')
        ->withCount('items')
        ->latest()
        ->get();

    return view('purchase.index', compact('purchases'));
}

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products  = Product::orderBy('name')->get();

        return view('purchase.create', compact('suppliers', 'products'));
    }public function store(Request $request)
{
    $request->validate([
        'supplier_id' => 'required|exists:suppliers,id',
        'product_id'  => 'required|array',
        'qty'         => 'required|array',
        'cost_price'  => 'nullable|array',
    ]);

    DB::transaction(function () use ($request) {

        // 1️⃣ Create Purchase Order
        $order = PurchaseOrder::create([
            'supplier_id'   => $request->supplier_id,
            'user_id'       => auth()->id(),
            'purchase_date' => now(),
            'total_amount'  => 0,
        ]);

        $total = 0;

        // 2️⃣ Loop products
        foreach ($request->product_id as $i => $productId) {

            $qty = (int) ($request->qty[$i] ?? 0);
            if ($qty <= 0) continue; // ⛔ skip empty rows

            $product = Product::lockForUpdate()->findOrFail($productId);

            // ✅ KEY FIX: fallback to product cost price
            $cost = $request->cost_price[$i] ?? null;
            if (!$cost || $cost <= 0) {
                $cost = $product->cost_price;
            }

            $subtotal = $qty * $cost;
            $total += $subtotal;

            // 3️⃣ Save purchase item
            PurchaseItem::create([
                'purchase_order_id' => $order->id,
                'product_id'        => $product->id,
                'qty'               => $qty,
                'cost_price'        => $cost,
                'subtotal'          => $subtotal,
            ]);

            // 4️⃣ Update product stock
            $product->increment('stock_qty', $qty);

            // 5️⃣ Stock log
            StockLog::create([
                'product_id' => $product->id,
                'type'       => 'IN',
                'qty'        => $qty,
                'remark'     => 'Purchase #' . $order->id,
            ]);
        }

        // 6️⃣ Update order total
        $order->update([
            'total_amount' => $total,
        ]);
    });

    return redirect()
        ->route('purchase.index')
        ->with('success', 'Purchase saved successfully');
}
}