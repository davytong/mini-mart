@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6 space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
            <i class="bi bi-box-arrow-in-down text-green-600"></i>
            Stock In
        </h1>

        <a href="{{ route('stock.logs') }}"
           class="px-4 py-2 text-sm rounded-lg border bg-white hover:bg-slate-50 font-semibold">
            ← Back to Logs
        </a>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-green-50 text-green-800">
                <tr>
                    <th class="p-4 text-left">Product</th>
                    <th class="p-4 text-center">Qty</th>
                    <th class="p-4 text-left">Note</th>
                    <th class="p-4 text-right">Date</th>
                </tr>
            </thead>

            <tbody>
            @forelse($logs as $log)
                <tr class="border-t hover:bg-slate-50 transition">
                    <td class="p-4 font-semibold text-slate-800">
                        {{ $log->product->name ?? '-' }}
                    </td>

                    <td class="p-4 text-center">
                        <span class="px-3 py-1 rounded-full text-green-700 bg-green-100 font-bold">
                            + {{ $log->qty }}
                        </span>
                    </td>

                    <td class="p-4 text-slate-600">
                        {{ $log->note ?? '-' }}
                    </td>

                    <td class="p-4 text-right text-slate-500">
                        {{ $log->created_at->format('d M Y • H:i') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-400">
                        No stock in records
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection