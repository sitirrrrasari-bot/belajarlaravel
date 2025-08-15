@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Data Customers</h3>
    <a href="{{ route('customers.create') }}" class="btn btn-primary my-3">Tambah Customer</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Address</th>
                <th>Province</th>
                <th>City</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($customers as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->address }}</td>
                    <td>{{ $item->province }}</td>
                    <td>{{ $item->city }}</td>
                    <td>{{ $item->phone ?? '-' }}</td>
                    <td>{{ $item->email ?? '-' }}</td>
                    <td>
                        <a href="{{ route('customers.show', $item->id) }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                        <a href="{{ route('customers.edit', $item->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="javascript:void(0);" onclick="handleDelete('{{ $item->id }}')" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data customer.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Form Hapus --}}
<form action="" id="form-delete" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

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
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                var form = document.getElementById('form-delete');
                form.setAttribute('action', '{{ route("customers.destroy", ":id") }}'.replace(':id', id));
                form.submit();
            }
        });
    }
</script>
@endpush
