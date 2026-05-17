@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

<h1 class="text-2xl font-semibold">New Purchase</h1>

<form method="POST" action="{{ route('purchase.store') }}" class="page-card space-y-5">
@csrf

<!-- SUPPLIER -->
<div>
    <label class="form-label">Supplier</label>
    <select name="supplier_id" class="form-input" required>
        <option value="">Select supplier</option>
        @foreach($suppliers as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
        @endforeach
    </select>
</div>

<!-- PRODUCTS -->
<table class="w-full text-sm">
<thead class="table-head">
<tr>
    <th class="px-4 py-2">Product</th>
    <th class="px-4 py-2 text-center">Qty</th>
    <th class="px-4 py-2 text-right">Cost</th>
</tr>
</thead>

<tbody>
@foreach($products as $p)
<tr class="border-b">
    <td class="px-4 py-2">
        {{ $p->name }}
        <input type="hidden" name="product_id[]" value="{{ $p->id }}">
    </td>

    <td class="px-4 py-2 text-center">
        <input type="number"
               name="qty[]"
               min="0"
               value="0"
               class="form-input w-20 text-center" >
    </td>

    <td class="px-4 py-2 text-right">
        <input type="number"
               name="cost_price[]"
               step="0.01"
               min="0"
               class="form-input w-24 text-right" >
    </td>
</tr>
@endforeach
</tbody>
</table>

<!-- ACTIONS -->
<div class="flex justify-end gap-3">
    <a href="{{ route('purchase.index') }}" class="btn btn-outline">Cancel</a>
    <button class="btn btn-primary">Save Purchase</button>
</div>

</form>
</div>
@endsection