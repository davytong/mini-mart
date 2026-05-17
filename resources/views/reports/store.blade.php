@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <h1 class="text-2xl font-semibold text-slate-800">
        Store Profit Report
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
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <div class="card">
            <p class="text-sm text-slate-500">Total Sales</p>
            <p class="text-2xl font-bold text-indigo-600">
                ${{ number_format($totalSales,2) }}
            </p>
        </div>

        <div class="card">
            <p class="text-sm text-slate-500">Sales Profit</p>
            <p class="text-2xl font-bold text-green-600">
                ${{ number_format($salesProfit,2) }}
            </p>
        </div>

        <div class="card">
            <p class="text-sm text-slate-500">Purchase Cost</p>
            <p class="text-2xl font-bold text-red-600">
                ${{ number_format($purchaseTotal,2) }}
            </p>
        </div>

        <div class="card">
            <p class="text-sm text-slate-500">Store Profit</p>
            <p class="text-2xl font-bold text-emerald-700">
                ${{ number_format($storeProfit,2) }}
            </p>
        </div>

    </div>

</div>
@endsection