@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Customer</h3>
    <table class="table table-striped">
        <tbody>
            <tr>
                <th width="25%">ID</th>
                <th width="10px">:</th>
                <td>{{ $customer->id }}</td>
            </tr>
            <tr>
                <th width="25%">Name</th>
                <th width="10px">:</th>
                <td>{{ $customer->name }}</td>
            </tr>
            <tr>
                <th width="25%">Address</th>
                <th width="10px">:</th>
                <td>{{ $customer->address }}</td>
            </tr>
            <tr>
                <th width="25%">Province</th>
                <th width="10px">:</th>
                <td>{{ $customer->province }}</td>
            </tr>
            <tr>
                <th width="25%">City</th>
                <th width="10px">:</th>
                <td>{{ $customer->city }}</td>
            </tr>
            <tr>
                <th width="25%">Phone</th>
                <th width="10px">:</th>
                <td>{{ $customer->phone ?? '-' }}</td>
            </tr>
            <tr>
                <th width="25%">Email</th>
                <th width="10px">:</th>
                <td>{{ $customer->email ?? '-' }}</td>
            </tr>
            <tr>
                <th width="25%">Created At</th>
                <th width="10px">:</th>
                <td>{{ \Carbon\Carbon::parse($customer->created_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
            </tr>
            <tr>
                <th width="25%">Updated At</th>
                <th width="10px">:</th>
                <td>{{ \Carbon\Carbon::parse($customer->updated_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
            </tr>
        </tbody>
    </table>
    <div class="mt-3">
        <a href="{{ route('customers.index') }}" class="btn btn-primary">Back</a>
        <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-secondary">Edit</a>
    </div>
</div>
@endsection
