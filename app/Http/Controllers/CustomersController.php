<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomersController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'address'  => 'required|string|max:255',
            'province' => 'required|string|max:100',
            'city'     => 'required|string|max:100',
            'phone'    => 'required|string|max:20',
            'email'    => 'required|email|max:100|unique:customers,email',
        ]);

        Customer::create($request->only([
            'name', 'address', 'province', 'city', 'phone', 'email'
        ]));

        return redirect()->route('customers.index')->with('success', 'Data customer berhasil ditambahkan');
    }

    public function show($id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.show', compact('customer'));
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:100',
            'address'  => 'required|string|max:255',
            'province' => 'required|string|max:100',
            'city'     => 'required|string|max:100',
            'phone'    => 'required|string|max:20',
            'email'    => 'required|email|max:100|unique:customers,email,' . $id,
        ]);

        $customer->update($request->only([
            'name', 'address', 'province', 'city', 'phone', 'email'
        ]));

        return redirect()->route('customers.index')->with('success', 'Data customer berhasil diupdate');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Data customer berhasil dihapus');
    }
}
