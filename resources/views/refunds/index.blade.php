@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto p-6">

<h1 class="text-2xl font-bold mb-4">
    🔄 Refund History
</h1>

<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3 text-left">#</th>
            <th class="p-3 text-left">Invoice</th>
            <th class="p-3 text-left">Date</th>
            <th class="p-3 text-right">Amount</th>
            <th class="p-3 text-left">Reason</th>
        </tr>
    </thead>

    <tbody>
    @foreach($refunds as $r)
        <tr class="border-t">
            <td class="p-3">{{ $loop->iteration }}</td>

            <td class="p-3">
                {{ $r->sale->invoice_no }}
            </td>

            <td class="p-3">
                {{ \Carbon\Carbon::parse($r->refund_date)->format('d-m-Y') }}
            </td>

            <td class="p-3 text-right text-red-600 font-semibold">
                $
                {{ number_format(
                    $r->items->sum('amount'),
                    2
                ) }}
            </td>

            <td class="p-3">
                {{ $r->reason ?? '-' }}
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>

</div>
@endsection
