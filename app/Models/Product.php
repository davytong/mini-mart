<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

protected $fillable = [
    'name',
    'category_id',
    'barcode',
    'image',
    'cost_price',
    'sell_price',
    'stock_qty',
];

    // product belongs to category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // product has many sale items
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    // product has many stock logs
    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }
}
