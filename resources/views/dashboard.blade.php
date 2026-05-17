@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">

    <!-- HEADER -->
    <h1 class="text-2xl font-bold text-gray-800">
        📊 Dashboard Overview
    </h1>

    <!-- KPI CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        <div class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white p-5 rounded-2xl shadow">
            <p class="text-sm opacity-80">Today Sales</p>
            <h2 class="text-3xl font-bold mt-2">
                ${{ number_format($todaySales,2) }}
            </h2>
        </div>

        <div class="bg-gradient-to-r from-green-400 to-green-600 text-white p-5 rounded-2xl shadow">
            <p class="text-sm opacity-80">Monthly Sales</p>
            <h2 class="text-3xl font-bold mt-2">
                ${{ number_format($monthlySales,2) }}
            </h2>
        </div>

        <div class="bg-gradient-to-r from-orange-400 to-orange-600 text-white p-5 rounded-2xl shadow">
            <p class="text-sm opacity-80">Products</p>
            <h2 class="text-3xl font-bold mt-2">
                {{ $totalProducts }}
            </h2>
        </div>

        <div class="bg-gradient-to-r from-red-400 to-red-600 text-white p-5 rounded-2xl shadow">
            <p class="text-sm opacity-80">Low Stock</p>
            <h2 class="text-3xl font-bold mt-2">
                {{ $lowStockCount }}
            </h2>
        </div>
    </div>

    <!-- LOW STOCK TABLE -->
    @if($lowStockProducts->count())
    <div class="bg-red-50 border border-red-200 rounded-xl p-5">
        <h3 class="font-bold text-red-700 mb-3">
            ⚠ Low Stock Alert
        </h3>

        <table class="w-full text-sm">
            @foreach($lowStockProducts as $p)
                <tr class="border-t">
                    <td class="py-2 font-semibold">{{ $p->name }}</td>
                    <td class="py-2 text-right">
                        <span class="px-2 py-1 rounded bg-red-600 text-white text-xs">
                            {{ $p->stock_qty }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
    @endif

    <!-- CHART + TOP PRODUCTS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- SALES CHART -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow">
            <h3 class="font-bold text-gray-700 mb-4">
                Sales Overview
            </h3>
            <canvas id="salesChart" height="120"></canvas>
        </div>

        <!-- TOP PRODUCTS -->
        <div class="bg-white p-6 rounded-2xl shadow">
            <h3 class="font-bold text-gray-700 mb-4">
                Top Selling Products
            </h3>

            @if($topProducts->count())
                <ul class="space-y-3 text-sm">
                    @foreach($topProducts as $p)
                        <li class="flex justify-between">
                            <span>{{ $p->name }}</span>
                            <span class="font-semibold">
                                ${{ number_format($p->total,2) }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-400 text-sm">No sales yet</p>
            @endif
        </div>

    </div>

</div>

<!-- CHART -->
<script>
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            data: @json($chartData),
            backgroundColor: '#6366f1',
            borderRadius: 8
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
@endsection
