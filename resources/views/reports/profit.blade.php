@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <h1 class="text-2xl font-semibold text-slate-800">
        Profit Report
    </h1>

    <!-- FILTER -->
    <form method="GET" class="flex gap-4 items-end">
        <div>
            <label class="form-label">From</label>
            <input type="date" name="from" value="{{ $from }}" class="form-input">
        </div>

        <div>
            <label class="form-label">To</label>
            <input type="date" name="to" value="{{ $to }}" class="form-input">
        </div>

        <button class="btn btn-primary">Filter</button>
    </form>

    <!-- SUMMARY -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="page-card">
            <p class="text-sm text-slate-500">Total Sales</p>
            <p class="text-2xl font-bold text-indigo-600">
                ${{ number_format($summary['sales'], 2) }}
            </p>
        </div>

        <div class="page-card">
            <p class="text-sm text-slate-500">Total Cost</p>
            <p class="text-2xl font-bold text-red-600">
                ${{ number_format($summary['cost'], 2) }}
            </p>
        </div>

        <div class="page-card">
            <p class="text-sm text-slate-500">Total Profit</p>
            <p class="text-2xl font-bold text-green-600">
                ${{ number_format($summary['profit'], 2) }}
            </p>
        </div>
    </div>

    <!-- TABLE -->
    <div class="page-card overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3">Invoice</th>
                    <th class="px-5 py-3 text-right">Sales</th>
                    <th class="px-5 py-3 text-right">Cost</th>
                    <th class="px-5 py-3 text-right">Profit</th>
                    <th class="px-5 py-3 text-right">Date</th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($sales as $sale)
                @php
                    $saleTotal = 0;
                    $costTotal = 0;

                    foreach($sale->items as $i){
                        $saleTotal += $i->qty * $i->price;
                        $costTotal += $i->qty * $i->product->cost_price;
                    }
                @endphp

                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3 font-medium">
                        {{ $sale->invoice_no }}
                    </td>

                    <td class="px-5 py-3 text-right text-indigo-600">
                        ${{ number_format($saleTotal,2) }}
                    </td>

                    <td class="px-5 py-3 text-right text-red-600">
                        ${{ number_format($costTotal,2) }}
                    </td>

                    <td class="px-5 py-3 text-right font-semibold text-green-600">
                        ${{ number_format($saleTotal - $costTotal,2) }}
                    </td>

                    <td class="px-5 py-3 text-right text-slate-500">
                        {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-12 text-center text-slate-400">
                        No data found
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection