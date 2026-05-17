<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockLog;
use Exception;

class StockService
{
    public static function stockIn(Product $product, int $qty, string $type = 'IN')
    {
        $product->increment('stock_qty', $qty);

        StockLog::create([
            'product_id' => $product->id,
            'type' => $type,
            'qty' => $qty,
        ]);
    }

    public static function stockOut(Product $product, int $qty)
    {
        if ($product->stock_qty < $qty) {
            throw new Exception('Not enough stock');
        }

        $product->decrement('stock_qty', $qty);

        StockLog::create([
            'product_id' => $product->id,
            'type' => 'OUT',
            'qty' => $qty,
        ]);
    }

    public static function stockRefund(Product $product, int $qty)
    {
        self::stockIn($product, $qty, 'REFUND');
    }
}
