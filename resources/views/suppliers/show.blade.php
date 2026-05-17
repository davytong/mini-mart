@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">
            👁 Supplier Details
        </h1>
        <p class="text-sm text-gray-500">
            Full supplier information
        </p>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl shadow p-6 space-y-4">

        <div>
            <p class="label">Name</p>
            <p class="value">{{ $supplier->name }}</p>
        </div>

        <div>
            <p class="label">Company</p>
            <p class="value">{{ $supplier->company ?? '-' }}</p>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="label">Phone</p>
                <p class="value">{{ $supplier->phone ?? '-' }}</p>
            </div>

            <div>
                <p class="label">Email</p>
                <p class="value">{{ $supplier->email ?? '-' }}</p>
            </div>
        </div>

        <div>
            <p class="label">Address</p>
            <p class="value">{{ $supplier->address ?? '-' }}</p>
        </div>

        <div>
            <p class="label">Note</p>
            <p class="value">{{ $supplier->note ?? '-' }}</p>
        </div>

        <div class="text-xs text-gray-400">
            Created: {{ $supplier->created_at->format('d M Y') }}
        </div>
    </div>

    <!-- ACTIONS -->
    <div class="flex gap-3">
        <a href="{{ route('suppliers.edit', $supplier) }}"
           class="px-4 py-2 rounded-xl border text-indigo-600 hover:bg-indigo-50">
            ✏️ Edit
        </a>

        <a href="{{ route('suppliers.index') }}"
           class="px-4 py-2 rounded-xl border hover:bg-gray-100">
            ← Back
        </a>
    </div>

</div>

<style>
.label { font-size: 12px; color: #6b7280; }
.value { font-weight: 500; color: #111827; }
.input { padding: 10px; border-radius: 12px; border: 1px solid #e5e7eb; }
</style>
@endsection
