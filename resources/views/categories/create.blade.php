@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-slate-800">
            Create Category
        </h1>

        <a href="{{ route('categories.index') }}"
           class="px-4 py-2 rounded-lg border text-sm hover:bg-slate-100">
            Back
        </a>
    </div>

    <!-- FORM CARD -->
    <form method="POST" action="{{ route('categories.store') }}" class="page-card space-y-5">
        @csrf

        <!-- NAME -->
        <div>
            <label class="form-label">Category Name</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="form-input @error('name') border-red-400 @enderror"
                placeholder="Enter category name"
                required
            >

            @error('name')
                <p class="text-sm text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- ACTIONS -->
        <div class="form-actions">
            <a href="{{ route('categories.index') }}"
               class="btn btn-outline">
                Cancel
            </a>

            <button class="btn btn-primary">
                Save Category
            </button>
        </div>
    </form>

</div>
@endsection