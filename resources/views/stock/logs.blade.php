@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h1 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
            <i class="bi bi-clipboard-data text-indigo-600"></i>
            Stock Logs
        </h1>

        <!-- FILTER BUTTONS -->
        <div class="flex gap-2">
            <a href="{{ route('stock.logs') }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold
                      {{ request()->routeIs('stock.logs') ? 'bg-indigo-600 text-white' : 'bg-white border hover:bg-slate-50' }}">
                All
            </a>

            <a href="{{ route('stock.logs.in') }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold
                      {{ request()->routeIs('stock.logs.in') ? 'bg-green-600 text-white' : 'bg-white border hover:bg-slate-50' }}">
                📥 Stock In
            </a>

            <a href="{{ route('stock.logs.out') }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold
                      {{ request()->routeIs('stock.logs.out') ? 'bg-red-600 text-white' : 'bg-white border hover:bg-slate-50' }}">
                📤 Stock Out
            </a>
        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-slate-700">
                <tr>
                    <th class="p-4 text-left">Date</th>
                    <th class="p-4 text-left">Product</th>
                    <th class="p-4 text-center">Type</th>
                    <th class="p-4 text-center">Qty</th>
                </tr>
            </thead>

            <tbody>
            @forelse($logs as $log)
                <tr class="border-t hover:bg-slate-50 transition">
                    <td class="p-4 text-slate-600">
                        {{ $log->created_at->format('d M Y • H:i') }}
                    </td>

                    <td class="p-4 font-semibold text-slate-800">
                        {{ $log->product->name ?? '-' }}
                    </td>

                    <td class="p-4 text-center">
                        @if($log->type === 'IN')
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full
                                         text-green-700 bg-green-100 font-semibold">
                                ⬆ IN
                            </span>
                        @elseif($log->type === 'OUT')
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full
                                         text-red-700 bg-red-100 font-semibold">
                                ⬇ OUT
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full
                                         text-blue-700 bg-blue-100 font-semibold">
                                {{ $log->type }}
                            </span>
                        @endif
                    </td>

                    <td class="p-4 text-center font-bold text-slate-800">
                        {{ $log->qty }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-400">
                        No stock logs found
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="flex justify-center">
        {{ $logs->links() }}
    </div>

</div>
@endsection