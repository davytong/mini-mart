@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

<h1 class="text-2xl font-semibold"><i class="bi bi-arrow-counterclockwise"></i>Refund Sale</h1>

<div class="page-card">
    <form method="GET" action="{{ route('refunds.show') }}" class="flex gap-4">
        <input
            name="invoice_no"
            placeholder="Invoice No (INV-...)"
            class="form-input flex-1"
            required
        >
        <button class="btn btn-primary">
            Search
        </button>
    </form>
</div>

</div>
@endsection