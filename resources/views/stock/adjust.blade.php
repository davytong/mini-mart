@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white rounded-2xl shadow">

    <h2 class="text-xl font-bold mb-4 text-gray-800">
        🧮 Manual Stock Adjustment
    </h2>

    <form method="POST" action="{{ route('stock.adjust.store') }}">
        @csrf

        <!-- PRODUCT -->
        <div class="mb-3">
            <label class="text-sm font-semibold">Product</label>
            <select name="product_id" required class="w-full p-3 rounded-xl border">
                @foreach($products as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->name }} (Stock: {{ $p->stock_qty }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- TYPE -->
        <div class="mb-3">
            <label class="text-sm font-semibold">Adjustment Type</label>
            <select name="type" required class="w-full p-3 rounded-xl border">
                <option value="IN">➕ Add Stock</option>
                <option value="OUT">➖ Remove Stock</option>
            </select>
        </div>

        <!-- QTY -->
        <div class="mb-4">
            <label class="text-sm font-semibold">Quantity</label>
            <input type="number" min="1" name="qty"
                   class="w-full p-3 rounded-xl border"
                   required>
        </div>

        <button class="w-full bg-black text-white py-3 rounded-xl font-bold">
            ✅ Save Adjustment
        </button>
    </form>
</div>
@endsection
