@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <h1 class="text-2xl font-semibold text-slate-800">
        Stock Report
    </h1>

    <!-- SUMMARY -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="card">
            <p class="text-sm text-slate-500">Total Products</p>
            <p class="text-2xl font-bold">{{ $summary['total_products'] }}</p>
        </div>

        <div class="card">
            <p class="text-sm text-slate-500">Total Stock</p>
            <p class="text-2xl font-bold text-indigo-600">
                {{ $summary['total_stock'] }}
            </p>
        </div>

        <div class="card">
            <p class="text-sm text-slate-500">Low Stock</p>
            <p class="text-2xl font-bold text-yellow-600">
                {{ $summary['low_stock'] }}
            </p>
        </div>

        <div class="card">
            <p class="text-sm text-slate-500">Out of Stock</p>
            <p class="text-2xl font-bold text-red-600">
                {{ $summary['out_of_stock'] }}
            </p>
        </div>
    </div>

    <!-- TABLE -->
    <div class="page-card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3 text-left">Product</th>
                    <th class="px-5 py-3 text-left">Category</th>
                    <th class="px-5 py-3 text-center">Stock</th>
                    <th class="px-5 py-3 text-right">Cost</th>
                    <th class="px-5 py-3 text-right">Value</th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @foreach($products as $p)
                <tr class="hover:bg-slate-50 transition">

                    <td class="px-5 py-3 font-medium">
                        {{ $p->name }}
                    </td>

                    <td class="px-5 py-3 text-slate-600">
                        {{ $p->category->name ?? '-' }}
                    </td>

                    <td class="px-5 py-3 text-center">
                        @if($p->stock_qty <= 0)
                            <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">
                                OUT
                            </span>
                        @elseif($p->stock_qty <= 5)
                            <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">
                                LOW ({{ $p->stock_qty }})
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                {{ $p->stock_qty }}
                            </span>
                        @endif
                    </td>

                    <td class="px-5 py-3 text-right">
                        ${{ number_format($p->cost_price,2) }}
                    </td>

                    <td class="px-5 py-3 text-right font-semibold text-indigo-600">
                        ${{ number_format($p->cost_price * $p->stock_qty,2) }}
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection