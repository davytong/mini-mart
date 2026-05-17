@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
            <i class="bi bi-folder2-open text-indigo-600"></i>
            Categories
        </h1>

        <a href="{{ route('categories.create') }}"
           class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
            Add Category
        </a>
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-3 text-left">Category</th>
                    <th class="px-5 py-3 text-center">Products</th>
                    <th class="px-5 py-3 text-right">Created</th>
                    <th class="px-5 py-3 text-center w-40">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @forelse($categories as $c)
                <tr class="hover:bg-slate-50 transition">

                    <!-- NAME -->
                    <td class="px-5 py-3">
                        <p class="font-medium text-slate-800">
                            {{ $c->name }}
                        </p>
                        <p class="text-xs text-slate-500">
                            ID #{{ $c->id }}
                        </p>
                    </td>

                    <!-- PRODUCT COUNT -->
                    <td class="px-5 py-3 text-center">
                        <span class="px-2 py-1 rounded-full text-xs bg-indigo-50 text-indigo-700">
                            {{ $c->products_count ?? 0 }}
                        </span>
                    </td>

                    <!-- DATE -->
                    <td class="px-5 py-3 text-right text-slate-500">
                        {{ $c->created_at->format('d M Y') }}
                    </td>

                    <!-- ACTIONS -->
                    <td class="px-5 py-3 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('categories.edit', $c) }}"
                               class="px-3 py-1 rounded-lg border text-sm hover:bg-slate-100">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('categories.destroy', $c) }}"
                                  onsubmit="return confirm('Delete this category?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="px-3 py-1 rounded-lg border border-red-300 text-red-600 text-sm hover:bg-red-50">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-14 text-center text-slate-400">
                        No categories found
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>

</div>
@endsection