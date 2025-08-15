@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Products</h3>
    <a href="{{ route('products.create') }}" class="btn btn-primary my-3">Add New</a>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Supplier</th>
                <th>Name</th>
                <th>Images</th>
                <th>Stock</th>
                <th>Unit</th>
                <th>Price</th>
                <th>Discount</th>
                <th>Description</th>
                <th width="180">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->supplier?->name ?? '-' }}</td>
                    <td>{{ $product->name }}</td>
                    <td>
                        @if($product->images && file_exists(storage_path('app/public/' . $product->images)))
                            <img src="{{ asset('storage/' . $product->images) }}" alt="Image" width="60" class="img-thumbnail">
                        @else
                            <span class="text-muted">No image</span>
                        @endif
                    </td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->unit }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->discount }}%</td>
                    <td>{{ \Illuminate\Support\Str::limit($product->description, 50) }}</td>
                    <td>
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-eye"></i> Show
                        </a>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">
                            Edit
                        </a>
                        <button type="button" onclick="handleDelete('{{ $product->id }}')" class="btn btn-sm btn-danger">
                            Hapus
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">Products is empty.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<form action="" id="form-delete" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        function handleDelete(id) {
            Swal.fire({
                title: "Apakah kamu yakin?",
                text: "Data yang dihapus tidak bisa dikembalikan.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc3545",
                cancelButtonColor: "#343a40",
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    var form = document.getElementById('form-delete');
                    form.setAttribute('action', '{{ url("/products") }}/' + id);
                    form.submit();
                }
            });  
        }
    </script>
@endpush
