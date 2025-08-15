@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Data Supplier</h3>
    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div class="form-group mb-3">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control" 
                               value="{{ old('name', $supplier->name) }}">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div class="form-group mb-3">
                        <label for="address">Address</label>
                        <input type="text" name="address" id="address" class="form-control" 
                               value="{{ old('address', $supplier->address) }}">
                        @error('address')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Province --}}
                    <div class="form-group mb-3">
                        <label for="province">Province</label>
                        <input type="text" name="province" id="province" class="form-control" 
                               value="{{ old('province', $supplier->province) }}">
                        @error('province')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- City --}}
                    <div class="form-group mb-3">
                        <label for="city">City</label>
                        <input type="text" name="city" id="city" class="form-control" 
                               value="{{ old('city', $supplier->city) }}">
                        @error('city')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Postcode --}}
                    <div class="form-group mb-3">
                        <label for="postcode">Postcode</label>
                        <input type="text" name="postcode" id="postcode" class="form-control" 
                               value="{{ old('postcode', $supplier->postcode) }}">
                        @error('postcode')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="form-group mb-3">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control" 
                               value="{{ old('phone', $supplier->phone) }}">
                        @error('phone')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Fax --}}
                    <div class="form-group mb-3">
                        <label for="fax">Fax</label>
                        <input type="text" name="fax" id="fax" class="form-control" 
                               value="{{ old('fax', $supplier->fax) }}">
                        @error('fax')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
