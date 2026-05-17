@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
            <i class="bi bi-cart-plus text-indigo-600"></i>
            Purchases
        </h1>

        <a href="{{ route('purchase.create') }}"
           class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
            Add Purchase
        </a>
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-3 text-left">Supplier</th>
                    <th class="px-5 py-3 text-center">Items</th>
                    <th class="px-5 py-3 text-right">Total Cost</th>
                    <th class="px-5 py-3 text-right">Date</th>
                </tr>
            </thead>

            <tbody>
@forelse($purchases as $p)
<tr>
    <td class="px-5 py-3">
        {{ $p->supplier->name }}
    </td>

    <td class="px-5 py-3 text-center">
        {{ $p->items_count }}
    </td>

    <td class="px-5 py-3 text-right font-semibold text-indigo-600">
        ${{ number_format($p->total_amount, 2) }}
    </td>

    <td class="px-5 py-3 text-right text-slate-500">
        {{ $p->purchase_date->format('d M Y') }}
    </td>
</tr>
@empty
<tr>
    <td colspan="4" class="py-14 text-center text-slate-400">
        No purchases found
    </td>
</tr>
@endforelse
</tbody>
        </table>

    </div>

</div>
@endsection