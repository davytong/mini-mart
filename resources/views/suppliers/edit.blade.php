@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <h1 class="text-2xl font-semibold text-slate-800">
        Edit Supplier
    </h1>

    <form method="POST"
          action="{{ route('suppliers.update',$supplier) }}"
          class="page-card space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="form-label">Supplier Name</label>
            <input type="text"
                   name="name"
                   value="{{ $supplier->name }}"
                   class="form-input"
                   required>
        </div>

        <div>
            <label class="form-label">Phone</label>
            <input type="text"
                   name="phone"
                   value="{{ $supplier->phone }}"
                   class="form-input">
        </div>

        <div>
            <label class="form-label">Email</label>
            <input type="email"
                   name="email"
                   value="{{ $supplier->email }}"
                   class="form-input">
        </div>

        <div>
            <label class="form-label">Address</label>
            <textarea name="address" rows="3"
                      class="form-input">{{ $supplier->address }}</textarea>
        </div>

        <div class="form-actions">
            <a href="{{ route('suppliers.index') }}" class="btn btn-outline">
                Cancel
            </a>
            <button class="btn btn-primary">
                Update Supplier
            </button>
        </div>
    </form>

</div>
@endsection