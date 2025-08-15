@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Orders</h3>

    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops!</strong> Ada kesalahan pada input data.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        {{-- Customers ID --}}
        <div class="mb-3">
            <label for="customers_id" class="form-label">Customer</label>
            <select name="customers_id" class="form-control" required>
                <option value="">-- Pilih Customer --</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" {{ old('customers_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tax --}}
        <div class="mb-3">
            <label for="tax" class="form-label">Pajak (%)</label>
            <input type="number" name="tax" class="form-control" step="0.01" value="{{ old('tax') }}" required>
        </div>

        {{-- Discount --}}
        <div class="mb-3">
            <label for="discount" class="form-label">Diskon (%)</label>
            <input type="number" name="discount" class="form-control" step="0.01" value="{{ old('discount') }}">
        </div>

        {{-- Amount --}}
        <div class="mb-3">
            <label for="amount" class="form-label">Total Amount</label>
            <input type="number" name="amount" class="form-control" step="0.01" value="{{ old('amount') }}" required>
        </div>

        {{-- Tombol --}}
        <div class="d-flex justify-content-between mt-4">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i> Simpan
            </button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
