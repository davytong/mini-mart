<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $drink = Category::where('name', 'Drinks')->first();
        $snack = Category::where('name', 'Snacks')->first();

        Product::create([
            'category_id' => $drink->id,
            'name' => 'Coca Cola Can',
            'barcode' => '111111',
            'cost_price' => 0.40,
            'sell_price' => 0.60,
            'stock_qty' => 100
        ]);

        Product::create([
            'category_id' => $drink->id,
            'name' => 'Pepsi Bottle',
            'barcode' => '222222',
            'cost_price' => 0.50,
            'sell_price' => 0.80,
            'stock_qty' => 80
        ]);

        Product::create([
            'category_id' => $snack->id,
            'name' => 'Potato Chips',
            'barcode' => '333333',
            'cost_price' => 0.30,
            'sell_price' => 0.50,
            'stock_qty' => 120
        ]);
    }
}
