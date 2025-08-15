@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Order</h3>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-body">
                <form action="{{ route('orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Customers --}}
                    <div class="form-group mb-3">
                        <label for="customers_id">Customer</label>
                        <select name="customers_id" id="customers_id" class="form-select" required>
                            <option value="">-- Pilih Customer --</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ old('customers_id', $order->customers_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('customers_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tax --}}
                    <div class="form-group mb-3">
                        <label for="tax">Pajak (%)</label>
                        <input type="number" name="tax" id="tax" class="form-control" step="0.01"
                               value="{{ old('tax', $order->tax) }}" required>
                        @error('tax')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Discount --}}
                    <div class="form-group mb-3">
                        <label for="discount">Diskon (%)</label>
                        <input type="number" name="discount" id="discount" class="form-control" step="0.01"
                               value="{{ old('discount', $order->discount) }}">
                        @error('discount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div class="form-group mb-3">
                        <label for="amount">Total Amount</label>
                        <input type="number" name="amount" id="amount" class="form-control" step="0.01"
                               value="{{ old('amount', $order->amount) }}" required>
                        @error('amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-danger">Cancel</a>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
