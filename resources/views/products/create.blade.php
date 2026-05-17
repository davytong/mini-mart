@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-slate-800">
            Create Product
        </h1>

        <a href="{{ route('products.index') }}"
           class="px-4 py-2 rounded-lg border text-sm hover:bg-slate-100">
            Back
        </a>
    </div>

    <!-- FORM CARD -->
    <div class="page-card">
        <form method="POST"
              action="{{ route('products.store') }}"
              enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf

            <!-- PRODUCT NAME -->
            <div>
                <label class="form-label">Product Name</label>
                <input name="name"
                       value="{{ old('name') }}"
                       class="form-input"
                       required>
            </div>

            <!-- CATEGORY -->
            <div>
                <label class="form-label">Category</label>
                <select name="category_id" class="form-input" required>
                    <option value="">Select category</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- COST PRICE -->
            <div>
                <label class="form-label">Cost Price</label>
                <input type="number" step="0.01"
                       name="cost_price"
                       class="form-input"
                       required>
            </div>

            <!-- SELL PRICE -->
            <div>
                <label class="form-label">Sell Price</label>
                <input type="number" step="0.01"
                       name="sell_price"
                       class="form-input"
                       required>
            </div>

            <!-- STOCK -->
            <div>
                <label class="form-label">Stock Quantity</label>
                <input type="number"
                       name="stock_qty"
                       value="0"
                       class="form-input">
            </div>

            <!-- BARCODE (OPTIONAL) -->
            <div>
                <label class="form-label">
                    Barcode <span class="text-slate-400 text-xs">(optional)</span>
                </label>
                <input
    type="text"
    name="barcode"
    class="form-input"
/>
            </div>

            <!-- IMAGE -->
            <div class="md:col-span-2">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" class="form-input">
            </div>

            <!-- ACTIONS -->
            <div class="md:col-span-2 flex justify-end gap-3">
                <a href="{{ route('products.index') }}"
                   class="px-4 py-2 rounded-lg border">
                    Cancel
                </a>
                <button class="px-5 py-2 rounded-lg bg-indigo-600 text-white">
                    Save Product
                </button>
            </div>
        </form>
    </div>

</div>
@endsection