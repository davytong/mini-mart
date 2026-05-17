<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    // Show all products
// App\Http\Controllers\ProductController.php
public function index()
{
    $products = Product::with('category')
        ->orderBy('name')
        ->paginate(10); // ✅ REQUIRED for links()

    return view('products.index', compact('products'));
}

    // Show create form
    public function create()
    {

if (Category::count() === 0) {
    return redirect()
        ->route('categories.index')
        ->with('error', 'Please create a category before adding products.');
}

        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // Store product
public function store(Request $request)
{
    $data = $request->validate([
        'name'        => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'cost_price'  => 'required|numeric|min:0',
        'sell_price'  => 'required|numeric|min:0',
        'stock_qty'   => 'nullable|integer|min:0',
        'barcode'     => 'nullable|string|unique:products,barcode',
        'image'       => 'nullable|image|max:2048',
    ]);

    // 🔑 AUTO-GENERATE BARCODE IF EMPTY
    if (empty($data['barcode'])) {
        $data['barcode'] = 'BC-' . time() . rand(100, 999);
    }

    // IMAGE UPLOAD
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')
            ->store('products', 'public');
    }

    // DEFAULT STOCK
    $data['stock_qty'] = $data['stock_qty'] ?? 0;

    Product::create($data);

    return redirect()
        ->route('products.index')
        ->with('success', 'Product created successfully');
}
    // Show edit form
   public function edit(Product $product)
{
    $categories = Category::orderBy('name')->get();
    return view('products.edit', compact('product','categories'));
}

    // Update product
  public function update(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required',
        'category_id' => 'required',
        'cost_price' => 'required|numeric',
        'sell_price' => 'required|numeric',
        'stock_qty' => 'required|integer|min:0',
    ]);

    $product->update([
        'name' => $request->name,
        'category_id' => $request->category_id,
        'cost_price' => $request->cost_price,
        'sell_price' => $request->sell_price,
        'stock_qty' => $request->stock_qty,
    ]);

    return redirect()->route('products.index')
        ->with('success', 'Product updated successfully');
}


    // Delete product
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully');
    }
}
