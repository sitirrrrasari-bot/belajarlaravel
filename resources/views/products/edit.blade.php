@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Produk</h3>
    <a href="{{ route('products.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Supplier --}}
                    <div class="mb-3">
                        <label for="suppliers_id" class="form-label">Supplier</label>
                        <select name="suppliers_id" id="suppliers_id" class="form-control">
                            <option value="">-- Pilih Supplier --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ old('suppliers_id', $product->suppliers_id) == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('suppliers_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Name --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input required type="text" name="name" id="name"
                               value="{{ old('name', $product->name) }}"
                               class="form-control" />
                        @error('name') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Images --}}
                    <div class="mb-3">
                        <label for="images" class="form-label">Images</label>
                        <input type="file" name="images" id="images" class="form-control" />

                        @if($product->images)
                            <div class="mt-2">
                                <img src="{{ asset('storage/'. $product->images) }}" alt="Current Image" width="100">
                            </div>
                        @endif
                        
                        @error('images') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Stock --}}
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock</label>
                        <input type="number" name="stock" id="stock"
                               value="{{ old('stock', $product->stock) }}"
                               class="form-control" />
                        @error('stock') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Unit --}}
                    <div class="mb-3">
                        <label for="unit" class="form-label">Unit</label>
                        <input type="text" name="unit" id="unit"
                               value="{{ old('unit', $product->unit) }}"
                               class="form-control" />
                        @error('unit') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" id="price"
                               value="{{ old('price', $product->price) }}"
                               class="form-control" />
                        @error('price') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Discount --}}
                    <div class="mb-3">
                        <label for="discount" class="form-label">Discount</label>
                        <input type="number" step="0.01" name="discount" id="discount"
                               value="{{ old('discount', $product->discount) }}"
                               class="form-control" />
                        @error('discount') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control">{{ old('description', $product->description) }}</textarea>
                        @error('description') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
