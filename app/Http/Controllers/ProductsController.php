<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        return view('products.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'suppliers_id' => 'required|exists:suppliers,id',
            'images'       => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'stock'        => 'required|integer|min:0',
            'unit'         => 'required|string|max:50',
            'price'        => 'required|numeric|min:0',
            'discount'     => 'nullable|numeric|min:0|max:100',
            'description'  => 'nullable|string',
        ]);

        $data = $request->except('_token');

        if ($request->hasFile('images')) {
            $data['images'] = $request->file('images')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $suppliers = Supplier::all();
        return view('products.edit', compact('product', 'suppliers'));
    }

    public function update(Request $request, $id)
    {
        // Validasi tanpa images terlebih dahulu
        $rules = [
            'name'         => 'required|string|max:255',
            'suppliers_id' => 'required|exists:suppliers,id',
            'stock'        => 'required|integer|min:0',
            'unit'         => 'required|string|max:50',
            'price'        => 'required|numeric|min:0',
            'discount'     => 'nullable|numeric|min:0|max:100',
            'description'  => 'nullable|string',
        ];

        // Hanya tambahkan validasi images jika user upload gambar baru
        if ($request->hasFile('images')) {
            $rules['images'] = 'image|mimes:jpg,jpeg,png|max:2048';
        }

        $request->validate($rules);

        $product = Product::findOrFail($id);
        $data = $request->except(['_token', '_method']);

        if ($request->hasFile('images')) {
            // Hapus gambar lama jika ada
            if ($product->images && Storage::disk('public')->exists($product->images)) {
                Storage::disk('public')->delete($product->images);
            }
            // Simpan gambar baru
            $data['images'] = $request->file('images')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->images && Storage::disk('public')->exists($product->images)) {
            Storage::disk('public')->delete($product->images);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }
}
