<?php

namespace App\Http\Controllers;

use App\Models\{Sale, SaleItem, StockLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RefundController extends Controller
{
    /* =========================
     * SEARCH PAGE
     * ========================= */
    public function create()
    {
        return view('refunds.search');
    }

    /* =========================
     * SHOW SALE BY INVOICE
     * ========================= */
    public function show(Request $request)
    {
        $request->validate([
            'invoice_no' => 'required'
        ]);

        $sale = Sale::with('items.product')
            ->where('invoice_no', $request->invoice_no)
            ->firstOrFail();

        return view('refunds.items', compact('sale'));
    }

    /* =========================
     * PROCESS REFUND
     * ========================= */
    public function store(Request $request)
    {
        $request->validate([
            'sale_item_id' => 'required|exists:sale_items,id',
            'qty'          => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            $item = SaleItem::with('product', 'sale')
                ->lockForUpdate()
                ->findOrFail($request->sale_item_id);

            if ($request->qty > $item->qty) {
                abort(400, 'Refund quantity exceeds sold quantity');
            }

            // 1️⃣ Return stock
            $item->product->increment('stock_qty', $request->qty);

            StockLog::create([
                'product_id' => $item->product_id,
                'type'       => 'IN',
                'qty'        => $request->qty,
                'remark'     => 'Refund '.$item->sale->invoice_no,
            ]);

            // 2️⃣ Adjust sale totals
            $refundAmount = $request->qty * $item->price;

            $item->sale->decrement('subtotal', $refundAmount);
            $item->sale->decrement('total_amount', $refundAmount);

            // 3️⃣ Adjust sale item
            $item->decrement('qty', $request->qty);
            $item->decrement('subtotal', $refundAmount);

            if ($item->qty <= 0) {
                $item->delete();
            }
        });

        return redirect()
            ->route('pos.create')
            ->with('success', 'Refund completed successfully');
    }
}