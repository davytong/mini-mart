<?php

namespace App\Http\Controllers;

use App\Models\Sale;

class PayWayController extends Controller
{
    /**
     * Show ABA payment screen
     */
    public function show(Sale $sale)
    {
        return view('pos.payway', compact('sale'));
    }

    /**
     * DEMO: simulate ABA paid
     * (Replace with webhook later)
     */
    public function demoPaid(Sale $sale)
    {
        $sale->update([
            'paid_amount' => $sale->total_amount,
            'payment_ref' => 'ABA-DEMO',
        ]);

        return redirect()
            ->route('sales.receipt', $sale->id)
            ->with('print', true);
    }
}