@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

<h1 class="text-2xl font-semibold">Monthly Profit Report</h1>

<form method="GET" class="flex gap-4 items-end">
    <div>
        <label class="form-label">Month</label>
        <input type="month" name="month" value="{{ $month }}" class="form-input">
    </div>
    <button class="btn btn-primary">View</button>
</form>

<div class="grid grid-cols-3 gap-4">
    <div class="page-card">Sales: <b>${{ number_format($summary['sales'],2) }}</b></div>
    <div class="page-card">Cost: <b>${{ number_format($summary['cost'],2) }}</b></div>
    <div class="page-card text-green-600">
        Profit: <b>${{ number_format($summary['profit'],2) }}</b>
    </div>
</div>

<div class="page-card overflow-x-auto">
<table class="w-full text-sm">
<thead class="table-head">
<tr>
    <th>Invoice</th>
    <th class="text-right">Profit</th>
    <th class="text-right">Date</th>
</tr>
</thead>
<tbody>
@forelse($sales as $s)
@php
    $profit = 0;
    foreach($s->items as $i){
        $profit += ($i->price - $i->product->cost_price) * $i->qty;
    }
@endphp
<tr>
    <td>{{ $s->invoice_no }}</td>
    <td class="text-right">${{ number_format($profit,2) }}</td>
    <td class="text-right">
        {{ \Carbon\Carbon::parse($s->sale_date)->format('d M Y') }}
    </td>
</tr>
@empty
<tr><td colspan="3" class="text-center py-6">No data</td></tr>
@endforelse
</tbody>
</table>
</div>

</div>
@endsection