<?php

namespace App\Http\Controllers;

use App\Models\Supplier;  // Betulkan nama model jadi Supplier (singular)
use Illuminate\Http\Request;

class SuppliersController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();  // Ganti jadi Supplier
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:32',
            'address'   => 'required|string',
            'province'  => 'nullable|string|max:100',
            'city'      => 'nullable|string|max:100',
            'postcode'  => 'required|string|max:20',
            'phone'     => 'required|string|max:20',
            'fax'       => 'nullable|string|max:20',
        ]);

        Supplier::create($request->all());  // Ganti jadi Supplier

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show($id)
    {
        $supplier = Supplier::findOrFail($id);  // Ganti jadi Supplier
        return view('suppliers.show', compact('supplier'));
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);  // Ganti jadi Supplier
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'      => 'required|string|max:32',
            'address'   => 'required|string',
            'province'  => 'nullable|string|max:100',
            'city'      => 'nullable|string|max:100',
            'postcode'  => 'required|string|max:20',
            'phone'     => 'required|string|max:20',
            'fax'       => 'nullable|string|max:20',
        ]);

        $supplier = Supplier::findOrFail($id);  // Ganti jadi Supplier
        $supplier->update($request->all());

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);  // Ganti jadi Supplier
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil dihapus.');
    }
}
