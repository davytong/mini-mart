@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

<h1 class="text-2xl font-semibold">
    Refund – {{ $sale->invoice_no }}
</h1>

<div class="page-card overflow-x-auto">
<table class="w-full text-sm">
<thead class="table-head">
<tr>
    <th>Product</th>
    <th class="text-center">Qty</th>
    <th class="text-right">Price</th>
    <th class="text-center">Refund</th>
</tr>
</thead>
<tbody>
@foreach($sale->items as $item)
<tr>
    <td>{{ $item->product->name }}</td>
    <td class="text-center">{{ $item->qty }}</td>
    <td class="text-right">${{ number_format($item->price,2) }}</td>
    <td class="text-center">
        <form method="POST" action="{{ route('refunds.store') }}" class="flex gap-2 justify-center">
            @csrf
            <input type="hidden" name="sale_item_id" value="{{ $item->id }}">
            <input type="number" name="qty" min="1" max="{{ $item->qty }}" class="form-input w-20">
            <button class="btn btn-danger btn-sm">Refund</button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>
</div>

</div>
@endsection