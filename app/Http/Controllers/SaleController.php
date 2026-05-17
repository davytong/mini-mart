<?php

namespace App\Http\Controllers;

use App\Models\{Product, Sale, SaleItem, StockLog};
use App\Services\KHQRService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SaleController extends Controller
{
    /* =========================
     * SALES LIST
     * ========================= */
    public function index()
    {
        $sales = Sale::with('user')->latest()->paginate(20);
        return view('sales.index', compact('sales'));
    }

    /* =========================
     * POS SCREEN
     * ========================= */
    public function create()
    {
        session()->forget('open_customer');

        if (request('clear_cart')) {
            session()->forget('cart');
            return redirect()->route('pos.create');
        }

        $products = Product::where('stock_qty', '>', 0)->get();
        return view('pos.create', compact('products'));
    }

    /* =========================
     * CART
     * ========================= */
    public function addToCart(Request $request)
    {
        $product = $request->barcode
            ? Product::where('barcode', $request->barcode)->first()
            : Product::find($request->product_id);

        if (!$product || $product->stock_qty <= 0) return back();

        $cart = session('cart', []);

        if (!isset($cart[$product->id])) {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->sell_price,
                'qty' => 0,
            ];
        }

        if ($cart[$product->id]['qty'] < $product->stock_qty) {
            $cart[$product->id]['qty']++;
        }

        session(['cart' => $cart]);
        return back();
    }

    public function increaseQty($id)
    {
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            $product = Product::find($id);
            if ($product && $cart[$id]['qty'] < $product->stock_qty) {
                $cart[$id]['qty']++;
            }
        }
        session(['cart' => $cart]);
        return back();
    }

    public function decreaseQty($id)
    {
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['qty']--;
            if ($cart[$id]['qty'] <= 0) unset($cart[$id]);
        }
        session(['cart' => $cart]);
        return back();
    }

    /* =========================
     * CHECKOUT
     * ========================= */
    public function checkout(Request $request)
    {
        $request->validate([
            'payment_type' => 'required|in:cash,qr,aba',
            'paid_amount'  => 'required_if:payment_type,cash|numeric|min:0',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) return back();

        $sale = DB::transaction(function () use ($cart, $request) {

            $total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);

            if ($request->payment_type === 'cash' && $request->paid_amount < $total) {
                abort(400, 'Not enough cash');
            }

            $sale = Sale::create([
                'invoice_no' => 'INV-' . now()->format('Ymd-His'),
                'user_id' => auth()->id(),
                'subtotal' => $total,
                'total_amount' => $total,
                'paid_amount' => $request->payment_type === 'cash'
                    ? $request->paid_amount
                    : 0,
                'payment_type' => $request->payment_type,
                'sale_date' => now(),
            ]);

            foreach ($cart as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['qty'] * $item['price'],
                ]);

                $product->decrement('stock_qty', $item['qty']);

                StockLog::create([
                    'product_id' => $product->id,
                    'type' => 'OUT',
                    'qty' => $item['qty'],
                    'remark' => 'POS Sale ' . $sale->invoice_no,
                ]);
            }

            return $sale;
        });

        session()->forget('cart');

        if ($request->payment_type === 'cash') {
            return redirect()
                ->route('sales.receipt', $sale)
                ->with('print', true);
        }

        session(['open_customer' => $sale->id]);
        return redirect()->route('pos.create');
    }

    /* =========================
     * CUSTOMER DISPLAY
     * ========================= */
    public function customerScreen(Sale $sale)
    {
        if ($sale->paid_amount < $sale->total_amount) {
            $payload = KHQRService::generate($sale->total_amount, $sale->invoice_no);

            $dir = storage_path('app/public/khqr');
            if (!is_dir($dir)) mkdir($dir, 0755, true);

            $path = "{$dir}/{$sale->id}.png";

            if (!file_exists($path)) {
                file_put_contents(
                    $path,
                    QrCode::format('png')->size(260)->generate($payload)
                );
            }
        }

        return view('pos.customer', compact('sale'));
    }

    public function confirm(Sale $sale)
    {
        if ($sale->paid_amount >= $sale->total_amount) {
            return back()->with('info', 'Already paid');
        }

        $sale->update([
            'paid_amount' => $sale->total_amount,
        ]);

        return redirect()
            ->route('sales.receipt', $sale)
            ->with('success', 'Payment confirmed');
    }

    public function receipt(Sale $sale)
    {
        $sale->load('items.product', 'user');
        return view('sales.receipt', compact('sale'));
    }
}