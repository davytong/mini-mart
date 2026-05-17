@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
            <i class="bi bi-truck text-indigo-600"></i>
            Suppliers
        </h1>

        <a href="{{ route('suppliers.create') }}"
           class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700">
            Add Supplier
        </a>
    </div>

    <!-- TABLE -->
    <div class="page-card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3 text-left">Name</th>
                    <th class="px-5 py-3 text-left">Phone</th>
                    <th class="px-5 py-3 text-left">Email</th>
                    <th class="px-5 py-3 text-left">Address</th>
                    <th class="px-5 py-3 text-center w-40">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($suppliers as $s)
                <tr class="table-row">
                    <td class="px-5 py-3 font-medium">{{ $s->name }}</td>
                    <td class="px-5 py-3">{{ $s->phone ?? '-' }}</td>
                    <td class="px-5 py-3">{{ $s->email ?? '-' }}</td>
                    <td class="px-5 py-3 text-slate-500">{{ $s->address ?? '-' }}</td>

                    <td class="px-5 py-3 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('suppliers.edit',$s) }}"
                               class="px-3 py-1 rounded-lg border text-sm hover:bg-slate-100">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('suppliers.destroy',$s) }}"
                                  onsubmit="return confirm('Delete supplier?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 rounded-lg border border-red-300 text-red-600 text-sm hover:bg-red-50">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-14 text-center text-slate-400">
                        No suppliers found
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $suppliers->links() }}

</div>
@endsection