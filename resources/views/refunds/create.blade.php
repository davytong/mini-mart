@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

<h2 class="text-xl font-bold mb-4">
    Refund Invoice {{ $sale->invoice_no }}
</h2>

<form method="POST" action="{{ route('refunds.store') }}">
@csrf
<input type="hidden" name="sale_id" value="{{ $sale->id }}">

@foreach($sale->items as $item)
<div class="flex justify-between mb-2">
    <span>{{ $item->product->name }}</span>
    <input type="number"
           name="items[{{ $item->product_id }}]"
           min="0"
           max="{{ $item->qty }}"
           value="0"
           class="w-16 border px-2">
</div>
@endforeach

<textarea name="reason"
          placeholder="Reason"
          class="w-full border mt-3 p-2"></textarea>

<button class="w-full bg-red-600 text-white py-2 mt-3 rounded">
    Confirm Refund
</button>
</form>

</div>
@endsection
