@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Add New Customers</h3>
    <div class="row">
        <div class="col-md-6">
            <form action ="{{ route('customers.store') }}" method="POST">
                @csrf
                <div class="card card-body">

                    <div class="form-group mb-3">
                        <label for="name"class="form-label">Name</label>
                        <input type="text"name="name" id="name" class="form-control">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                    </div>

                         <div class="form-group mb-3">
                            <label for="address"class="form-label">Address</label>
                            <input type="text"name="address" id="address" class="form-control">
                            @error('address')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>

                         <div class="form-group mb-3">
                            <label for="province"class="form-label">Province</label>
                            <input type="text"name="province" id="province" class="form-control">
                            @error('province')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                         </div>

                         <div class="form-group mb-3">
                            <label for="city"class="form-label">City</label>
                            <input type="text"name="city" id="city" class="form-control">
                            @error('city')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>

                         <div class="form-group mb-3">
                            <label for="phone"class="form-label">Phone</label>
                            <input type="text"name="phone" id="phone" class="form-control">
                            @error('phone')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                         </div>

                            <div class="form-group mb-3">
                            <label for="email"class="form-label">Email</label>
                            <input type="text"name="email" id="email" class="form-control">
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                         </div>

                         <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

                            




                        