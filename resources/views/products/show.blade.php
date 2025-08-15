@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Product</h3>
    <table class="table table-striped">
        <tbody>
            <tr>
                <th width="25%">ID</th>
                <th width="10px">:</th>
                <td>{{ $product->id }}</td>
            </tr>
            <tr>
                <th>Name</th>
                <th>:</th>
                <td>{{ $product->name }}</td>
            </tr>
            <tr>
                <th>Images</th>
                <th>:</th>
                <td>
                    @if($product->images && file_exists(storage_path('app/public/' . $product->images)))
                        <img src="{{ asset('storage/' . $product->images) }}"  width="150">
                    @else
                        <em>No image</em>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Stock</th>
                <th>:</th>
                <td>{{ $product->stock }}</td>
            </tr>
            <tr>
                <th>Unit</th>
                <th>:</th>
                <td>{{ $product->unit }}</td>
            </tr>
            <tr>
                <th>Price</th>
                <th>:</th>
                <td>Rp {{ number_format($product->price, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Discount</th>
                <th>:</th>
                <td>{{ $product->discount }}%</td>
            </tr>
            <tr>
                <th>Description</th>
                <th>:</th>
                <td>{{ $product->description }}</td>
            </tr>
            @if($product->supplier)
            <tr>
                <th>Supplier</th>
                <th>:</th>
                <td>{{ $product->supplier->name }}</td>
            </tr>
            @endif
            <tr>
                <th>Created At</th>
                <th>:</th>
                <td>{{ optional($product->created_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
            </tr>
            <tr>
                <th>Updated At</th>
                <th>:</th>
                <td>{{ optional($product->updated_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
            </tr>
        </tbody>
    </table>
    <div class="mt-3">
        <a href="{{ route('products.index') }}" class="btn btn-primary">Back</a>
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-secondary">Edit</a>
    </div>
</div>
@endsection
