@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
            <i class="bi bi-box-seam text-indigo-600"></i>
            Edit Product
        </h1>

        <a href="{{ route('products.index') }}"
           class="px-4 py-2 rounded-lg border text-sm hover:bg-slate-100">
            Back
        </a>
    </div>

    <!-- FORM CARD -->
    <form method="POST"
          action="{{ route('products.update', $product) }}"
          enctype="multipart/form-data"
          class="page-card space-y-6">
        @csrf
        @method('PUT')

        <!-- PRODUCT NAME -->
        <div>
            <label class="form-label">Product Name</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $product->name) }}"
                   class="form-input"
                   required>
        </div>

        <!-- CATEGORY -->
        <div>
            <label class="form-label">Category</label>
            <select name="category_id" class="form-input" required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}"
                        {{ $product->category_id == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- PRICES -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Cost Price</label>
                <input type="number"
                       step="0.01"
                       name="cost_price"
                       value="{{ old('cost_price', $product->cost_price) }}"
                       class="form-input"
                       required>
            </div>

            <div>
                <label class="form-label">Sell Price</label>
                <input type="number"
                       step="0.01"
                       name="sell_price"
                       value="{{ old('sell_price', $product->sell_price) }}"
                       class="form-input"
                       required>
            </div>
        </div>

        <!-- STOCK -->
        <div>
            <label class="form-label">Stock Quantity</label>
            <input type="number"
                   name="stock_qty"
                   value="{{ old('stock_qty', $product->stock_qty) }}"
                   class="form-input"
                   required>
        </div>

        <!-- IMAGE -->
        <div>
            <label class="form-label">Product Image</label>

            @if($product->image)
                <div class="mb-3 flex items-center gap-3">
                    <img src="{{ asset('storage/'.$product->image) }}"
                         class="w-16 h-16 rounded-lg border object-contain">
                    <span class="text-sm text-slate-500">
                        Current image
                    </span>
                </div>
            @endif

            <input type="file"
                   name="image"
                   class="form-input file:bg-slate-100 file:border-0
                          file:px-4 file:py-2 file:rounded-lg">
        </div>

        <!-- ACTIONS -->
        <div class="form-actions">
            <a href="{{ route('products.index') }}"
               class="btn btn-outline">
                Cancel
            </a>

            <button class="btn btn-primary">
                Update Product
            </button>
        </div>

    </form>

</div>
@endsection