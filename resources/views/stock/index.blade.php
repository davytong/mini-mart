@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto p-4">

<h2 class="text-xl font-bold mb-4">📦 Stock History</h2>

<table class="w-full text-sm border">
<tr class="bg-gray-100">
    <th class="p-2">Date</th>
    <th>Product</th>
    <th>Type</th>
    <th>Qty</th>
    <th>User</th>
    <th>Remark</th>
</tr>

@foreach($logs as $log)
<tr class="border-t">
    <td class="p-2">{{ $log->created_at }}</td>
    <td>{{ $log->product->name }}</td>
    <td class="font-bold">{{ strtoupper($log->type) }}</td>
    <td>{{ $log->qty }}</td>
    <td>{{ $log->user->name }}</td>
    <td>{{ $log->remark }}</td>
</tr>
@endforeach
</table>

<div class="mt-4">
    {{ $logs->links() }}
</div>

</div>
@endsection
