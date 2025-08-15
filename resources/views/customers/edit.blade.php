@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Customer</h3>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input required type="text" name="name" id="name"
                               value="{{ old('name', $customer->name) }}"
                               class="form-control" />
                        @error('name') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" name="address" id="address"
                               value="{{ old('address', $customer->address) }}"
                               class="form-control" />
                        @error('address') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Province --}}
                    <div class="mb-3">
                        <label for="province" class="form-label">Province</label>
                        <input type="text" name="province" id="province"
                               value="{{ old('province', $customer->province) }}"
                               class="form-control" />
                        @error('province') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- City --}}
                    <div class="mb-3">
                        <label for="city" class="form-label">City</label>
                        <input type="text" name="city" id="city"
                               value="{{ old('city', $customer->city) }}"
                               class="form-control" />
                        @error('city') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" name="phone" id="phone"
                               value="{{ old('phone', $customer->phone) }}"
                               class="form-control" />
                        @error('phone') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" name="email" id="email"
                               value="{{ old('email', $customer->email) }}"
                               class="form-control" />
                        @error('email') 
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
