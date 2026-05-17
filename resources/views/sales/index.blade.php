@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
            <i class="bi bi-cash-stack text-indigo-600"></i>
            Sales
        </h1>
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-3 text-left">Invoice</th>
                    <th class="px-5 py-3 text-left">Cashier</th>
                    <th class="px-5 py-3 text-center">Payment</th>
                    <th class="px-5 py-3 text-right">Total</th>
                    <th class="px-5 py-3 text-right">Date</th>
                    <th class="px-5 py-3 text-center w-32">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($sales as $sale)
                <tr class="hover:bg-slate-50 transition">

                    <!-- INVOICE -->
                    <td class="px-5 py-3 font-medium text-slate-800">
                        {{ $sale->invoice_no }}
                    </td>

                    <!-- CASHIER -->
                    <td class="px-5 py-3 text-slate-600">
                        {{ $sale->user->name ?? '-' }}
                    </td>

                    <!-- PAYMENT -->
                    <td class="px-5 py-3 text-center">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $sale->payment_type === 'cash' ? 'bg-green-100 text-green-700' : 'bg-indigo-100 text-indigo-700' }}">
                            {{ strtoupper($sale->payment_type) }}
                        </span>
                    </td>

                    <!-- TOTAL -->
                    <td class="px-5 py-3 text-right font-semibold text-indigo-600">
                        ${{ number_format($sale->total_amount,2) }}
                    </td>

                    <!-- DATE -->
                    <td class="px-5 py-3 text-right text-slate-500">
                        {{ $sale->sale_date->format('d M Y H:i') }}
                    </td>

                    <!-- ACTION -->
                    <td class="px-5 py-3 text-center">
                        <a href="{{ route('sales.receipt', $sale) }}"
                           class="px-3 py-1 rounded-lg border text-sm hover:bg-slate-100">
                            View
                        </a>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-14 text-center text-slate-400">
                        No sales records found
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>

</div>
@endsection