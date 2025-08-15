@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Mobil</h3>

    <table class="table table-bordered table-striped">
        <tr>
            <th width="25%">Merek</th>
            <td>{{ $mobil->merek }}</td>
        </tr>
        <tr>
            <th>Tipe</th>
            <td>{{ $mobil->tipe }}</td>
        </tr>
        <tr>
            <th>Warna</th>
            <td>{{ $mobil->warna }}</td>
        </tr>
        <tr>
            <th>Jumlah Roda</th>
            <td>{{ $mobil->jumlah_roda }}</td>
        </tr>
        <tr>
            <th>Nomor Mesin</th>
            <td>{{ $mobil->nomor_mesin }}</td>
        </tr>
        <tr>
            <th>Gambar</th>
            <td>
                @if ($mobil->gambar)
                    <img src="{{ asset('uploads/mobil/' . $mobil->gambar) }}" alt="Gambar Mobil" width="200">
                @else
                    <span class="text-muted">Tidak ada gambar</span>
                @endif
            </td>
        </tr>
        <tr>
            <th>Dibuat pada</th>
            <td>{{ \Carbon\Carbon::parse($mobil->created_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
        </tr>
        <tr>
            <th>Diperbaharui pada</th>
            <td>{{ \Carbon\Carbon::parse($mobil->updated_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
        </tr>
    </table>

    <div class="mt-3">
        <a href="{{ route('mobil.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <a href="{{ route('mobil.edit', $mobil->id) }}" class="btn btn-sm btn-primary">
            <i class="fas fa-edit"></i> Edit
        </a>

        <a href="javascript:void(0);" onclick="handleDelete('{{ $mobil->id }}')" class="btn btn-sm btn-danger">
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
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- SweetAlert -->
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
                    form.setAttribute('action', '{{ url("/mobil") }}/' + id);
                    form.submit();
                }
            });
        }
    </script>
@endpush
