@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
            <i class="bi bi-box-seam text-indigo-600"></i>
            Products
        </h1>

        <a href="{{ route('products.create') }}"
           class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
            ➕ Add Product
        </a>
    </div>

    <!-- TABLE CARD -->
    <div class="page-card overflow-hidden">

        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3 text-left">Product</th>
                    <th class="px-5 py-3 text-left">Category</th>
                    <th class="px-5 py-3 text-center">Stock</th>
                    <th class="px-5 py-3 text-right">Price</th>
                    <th class="px-5 py-3 text-center w-40">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($products as $p)
                <tr class="table-row">

                    <!-- PRODUCT -->
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center">
                                @if($p->image)
                                    <img src="{{ asset('storage/'.$p->image) }}"
                                         class="w-8 h-8 object-contain">
                                @else
                                    📦
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">
                                    {{ $p->name }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    ID #{{ $p->id }}
                                </p>
                            </div>
                        </div>
                    </td>

                    <!-- CATEGORY -->
                    <td class="px-5 py-3 text-slate-600">
                        {{ $p->category->name ?? '-' }}
                    </td>

                    <!-- STOCK -->
                    <td class="px-5 py-3 text-center">
                        @if($p->stock_qty <= 0)
                            <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                OUT
                            </span>
                        @elseif($p->stock_qty <= 5)
                            <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">
                                LOW ({{ $p->stock_qty }})
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                {{ $p->stock_qty }}
                            </span>
                        @endif
                    </td>

                    <!-- PRICE -->
                    <td class="px-5 py-3 text-right font-semibold text-indigo-600">
                        ${{ number_format($p->sell_price,2) }}
                    </td>

                    <!-- ACTIONS -->
                    <td class="px-5 py-3 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('products.edit',$p) }}"
                               class="px-3 py-1 rounded-lg border text-sm hover:bg-slate-100">
                                ✏️ Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('products.destroy',$p) }}"
                                  onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 rounded-lg border border-red-300 text-red-600 text-sm hover:bg-red-50">
                                    🗑 Delete
                                </button>
                            </form>
                        </div>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-14 text-center text-slate-400">
                        No products found
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>

    <!-- PAGINATION -->
    <div>
        {{ $products->links() }}
    </div>

</div>
@endsection