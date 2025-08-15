@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Supplier</h3>

    <table class="table table-bordered table-striped">
        <tr>
            <th width="25%">Name</th>
            <td>{{ $supplier->name }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td>{{ $supplier->address }}</td>
        </tr>
        <tr>
            <th>Province</th>
            <td>{{ $supplier->province }}</td>
        </tr>
        <tr>
            <th>City</th>
            <td>{{ $supplier->city }}</td>
        </tr>
        <tr>
            <th>Postcode</th>
            <td>{{ $supplier->postcode }}</td>
        </tr>
        <tr>
            <th>Phone</th>
            <td>{{ $supplier->phone }}</td>
        </tr>
        <tr>
            <th>Fax</th>
            <td>{{ $supplier->fax }}</td>
        </tr>
        <tr>
            <th>Dibuat pada</th>
            <td>{{ $supplier->created_at->isoFormat('DD/MM/Y HH:mm') }}</td>
        </tr>
        <tr>
            <th>Diperbaharui pada</th>
            <td>{{ $supplier->updated_at->isoFormat('DD/MM/Y HH:mm') }}</td>
        </tr>
    </table>

    <div class="mt-3">
        <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-sm btn-primary">
            <i class="fas fa-edit"></i> Edit
        </a>

        <a href="javascript:void(0);" onclick="handleDelete('{{ $supplier->id }}')" class="btn btn-sm btn-danger">
            <i class="fas fa-trash"></i> Hapus
        </a>
    </div>

    <form action="" id="form-delete" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection

@push('script')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function handleDelete(id) {
            Swal.fire({
                title: "Apakah kamu yakin?",
                text: "Data yang dihapus tidak bisa dikembalikan.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc3545",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.getElementById('form-delete');
                    form.setAttribute('action', '{{ url("/suppliers") }}/' + id);
                    form.submit();
                }
            });
        }
    </script>
@endpush
