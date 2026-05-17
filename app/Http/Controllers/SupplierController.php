<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
 public function index()
{
    $suppliers = Supplier::orderBy('name')->paginate(10);
    return view('suppliers.index', compact('suppliers'));
}

    public function create()
    {
        return view('suppliers.create');
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'name'    => 'required|string|max:255',
        'phone'   => 'nullable|string|max:50',
        'email'   => 'nullable|email',
        'company' => 'nullable|string|max:255',
        'address' => 'nullable|string',
        'note'    => 'nullable|string',
    ]);

    Supplier::create($data);

    return redirect()
        ->route('suppliers.index')
        ->with('success', 'Supplier created successfully');
}

    // ✅ ONLY ONE show()
    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    // ✅ ONLY ONE edit()
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    // ✅ ONLY ONE update()
    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
        ]);

        $supplier->update($request->all());

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier updated successfully');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully');
    }
}