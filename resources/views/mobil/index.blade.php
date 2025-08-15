@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Data Mobil</h3>
    <a href="{{ route('mobil.create') }}" class="btn btn-primary my-3">Tambah Mobil</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Merek</th>
                <th>Tipe</th>
                <th>Warna</th>
                <th>Jumlah Roda</th>
                <th>Nomor Mesin</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mobil as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->merek }}</td>
                    <td>{{ $item->tipe }}</td>
                    <td>{{ $item->warna }}</td>
                    <td>{{ $item->jumlah_roda }}</td>
                    <td>{{ $item->nomor_mesin }}</td>
                    <td>
                        @if ($item->gambar)
                            <img src="{{ asset('uploads/mobil/' . $item->gambar) }}" alt="Gambar Mobil" width="80">
                        @else
                            <span class="text-muted">Tidak ada gambar</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('mobil.show', $item->id) }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                        <a href="{{ route('mobil.edit', $item->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="javascript:void(0);" onclick="handleDelete('{{ $item->id }}')" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data mobil</td>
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
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- SweetAlert2 -->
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
                    form.setAttribute('action', '{{ url("/mobil") }}/' + id);
                    form.submit();
                }
            });
        }
    </script>
@endpush
